<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemModifier;
use App\Models\InventoryTransaction;
use App\Models\Table;
use App\Models\Setting;
use App\Models\Shift;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($validated)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.'
            ], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('pos_token')->plainTextToken;

        // Check if cashier has an active shift
        $activeShift = Shift::where('user_id', $user->id)
            ->whereNull('end_time')
            ->first();

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->hasRole('admin') ? 'admin' : 'cashier',
            ],
            'active_shift' => $activeShift
        ]);
    }

    public function getSettings()
    {
        return response()->json(Setting::all()->pluck('value', 'key'));
    }

    public function getCategories()
    {
        return response()->json(Category::all());
    }

    public function getProducts()
    {
        return response()->json(Product::with(['category', 'modifiers.options', 'tiers'])->get());
    }

    public function getTables()
    {
        return response()->json(Table::all());
    }

    public function submitOrder(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'nullable|string',
            'table_id' => 'nullable|exists:tables,id',
            'status' => 'nullable|string', // pending, completed
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.modifiers' => 'nullable|array',
            'items.*.modifiers.*.modifier_option_id' => 'exists:modifier_options,id',
        ]);

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok untuk {$product->name} tidak mencukupi.");
                }

                // Tiered Pricing Logic
                $itemPrice = $product->price;
                $tier = $product->tiers()
                    ->where('min_quantity', '<=', $item['quantity'])
                    ->orderBy('min_quantity', 'desc')
                    ->first();
                
                if ($tier) {
                    $itemPrice = $tier->price;
                }

                $subtotal = $itemPrice * $item['quantity'];
                
                // Calculate Modifiers
                $modifierAdjustments = 0;
                if (!empty($item['modifiers'])) {
                    foreach ($item['modifiers'] as $mod) {
                        $option = \App\Models\ModifierOption::find($mod['modifier_option_id']);
                        $modifierAdjustments += ($option->price_adjustment * $item['quantity']);
                    }
                }

                $totalAmount += ($subtotal + $modifierAdjustments);
                
                $itemsData[] = [
                    'product' => $product,
                    'price' => $itemPrice,
                    'quantity' => $item['quantity'],
                    'subtotal' => ($subtotal + $modifierAdjustments),
                    'modifiers' => $item['modifiers'] ?? [],
                ];

                // Deduct stock
                $product->stock -= $item['quantity'];
                $product->save();

                // Log inventory
                InventoryTransaction::create([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'remarks' => 'Penjualan sistem',
                ]);
            }

            // Generate receipt number
            $date = date('Ymd');
            $latestOrder = Order::whereDate('created_at', date('Y-m-d'))->orderBy('id', 'desc')->first();
            $sequence = $latestOrder ? (int) substr($latestOrder->receipt_number, -4) + 1 : 1;
            $receiptNumber = 'INV-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            // Get active user and their active shift
            $user = $request->user();
            $activeShift = $user ? Shift::where('user_id', $user->id)->whereNull('end_time')->first() : null;

            $order = Order::create([
                'receipt_number' => $receiptNumber,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'] ?? 'cash',
                'table_id' => $validated['table_id'] ?? null,
                'status' => $validated['status'] ?? 'completed',
                'user_id' => $user ? $user->id : null,
                'shift_id' => $activeShift ? $activeShift->id : null,
            ]);

            // Update table status if assigned
            if ($order->table_id && $order->status === 'pending') {
                Table::where('id', $order->table_id)->update(['status' => 'occupied']);
            }

            foreach ($itemsData as $data) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $data['product']->id,
                    'price' => $data['price'],
                    'quantity' => $data['quantity'],
                    'subtotal' => $data['subtotal'],
                ]);

                foreach ($data['modifiers'] as $mod) {
                    OrderItemModifier::create([
                        'order_item_id' => $orderItem->id,
                        'modifier_option_id' => $mod['modifier_option_id'],
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat',
                'order' => $order->load(['orderItems.product', 'orderItems.modifiers'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function startShift(Request $request)
    {
        $validated = $request->validate([
            'starting_cash' => 'required|numeric',
        ]);

        $user = $request->user();
        
        // Prevent starting shift if there is already an active one
        $activeShift = Shift::where('user_id', $user->id)
            ->whereNull('end_time')
            ->first();

        if ($activeShift) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki shift aktif.',
                'shift' => $activeShift
            ], 400);
        }

        $shift = Shift::create([
            'user_id' => $user->id,
            'start_time' => now(),
            'starting_cash' => $validated['starting_cash'],
        ]);

        return response()->json(['success' => true, 'shift' => $shift]);
    }

    public function endShift(Request $request, $id)
    {
        $validated = $request->validate([
            'ending_cash' => 'required|numeric',
        ]);

        $user = $request->user();
        $shift = Shift::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        
        if ($shift->end_time) {
            return response()->json([
                'success' => false,
                'message' => 'Shift ini sudah ditutup.'
            ], 400);
        }

        // Calculate cash sales: starting cash + completed cash orders during this shift
        $cashSales = Order::where('shift_id', $shift->id)
            ->where('status', 'completed')
            ->where('payment_method', 'cash')
            ->sum('total_amount');

        $expectedCash = $shift->starting_cash + $cashSales;

        $shift->update([
            'end_time' => now(),
            'expected_cash' => $expectedCash,
            'ending_cash' => $validated['ending_cash'],
        ]);

        return response()->json(['success' => true, 'shift' => $shift]);
    }
}
