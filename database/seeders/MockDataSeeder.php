<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductModifier;
use App\Models\ModifierOption;
use App\Models\ProductTier;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemModifier;
use App\Models\Shift;
use App\Models\InventoryTransaction;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MockDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // 1. Roles & Users
            $cashierRole = Role::firstOrCreate(['name' => 'cashier', 'guard_name' => 'web']);
            
            $cashier = User::firstOrCreate(
                ['email' => 'kasir@example.com'],
                [
                    'name' => 'Budi Kasir',
                    'email' => 'kasir@example.com',
                    'password' => bcrypt('password123'),
                    'email_verified_at' => now(),
                ]
            );
            $cashier->assignRole($cashierRole);

            // 2. Tables (Cafe Mode)
            $tablesData = [
                ['name' => 'Meja 01', 'status' => 'available'],
                ['name' => 'Meja 02', 'status' => 'available'],
                ['name' => 'Meja 03', 'status' => 'available'],
                ['name' => 'Meja 04', 'status' => 'available'],
                ['name' => 'Meja 05', 'status' => 'available'],
                ['name' => 'Meja 06', 'status' => 'available'],
            ];

            foreach ($tablesData as $t) {
                Table::firstOrCreate(['name' => $t['name']], $t);
            }

            // 3. Categories
            $catCoffee = Category::firstOrCreate(['name' => 'Kopi']);
            $catNonCoffee = Category::firstOrCreate(['name' => 'Non-Kopi']);
            $catPastry = Category::firstOrCreate(['name' => 'Camilan & Roti']);
            $catRetail = Category::firstOrCreate(['name' => 'Minuman Kemasan']);

            // 4. Products & Modifiers & Tiers
            // Product 1: Kopi Susu Aren
            $pKopiSusu = Product::firstOrCreate(
                ['name' => 'Kopi Susu Aren'],
                [
                    'category_id' => $catCoffee->id,
                    'sku' => 'CF-001',
                    'price' => 18000,
                    'stock' => 100,
                ]
            );

            // Modifiers for Kopi Susu Aren
            $modIce = ProductModifier::firstOrCreate(
                ['product_id' => $pKopiSusu->id, 'name' => 'Level Es'],
                ['is_multiple' => false]
            );
            $optIceNormal = ModifierOption::firstOrCreate(
                ['product_modifier_id' => $modIce->id, 'name' => 'Normal Ice'],
                ['price_adjustment' => 0]
            );
            $optIceLess = ModifierOption::firstOrCreate(
                ['product_modifier_id' => $modIce->id, 'name' => 'Less Ice'],
                ['price_adjustment' => 0]
            );

            $modSugar = ProductModifier::firstOrCreate(
                ['product_id' => $pKopiSusu->id, 'name' => 'Kemanisan'],
                ['is_multiple' => false]
            );
            $optSugarNormal = ModifierOption::firstOrCreate(
                ['product_modifier_id' => $modSugar->id, 'name' => 'Normal Sugar'],
                ['price_adjustment' => 0]
            );
            $optSugarLess = ModifierOption::firstOrCreate(
                ['product_modifier_id' => $modSugar->id, 'name' => 'Less Sugar'],
                ['price_adjustment' => 0]
            );

            $modTopping = ProductModifier::firstOrCreate(
                ['product_id' => $pKopiSusu->id, 'name' => 'Topping Tambahan'],
                ['is_multiple' => true]
            );
            $optTopEspresso = ModifierOption::firstOrCreate(
                ['product_modifier_id' => $modTopping->id, 'name' => 'Ekstra Shot Espresso'],
                ['price_adjustment' => 5000]
            );
            $optTopCaramel = ModifierOption::firstOrCreate(
                ['product_modifier_id' => $modTopping->id, 'name' => 'Saus Karamel'],
                ['price_adjustment' => 3000]
            );

            // Product 2: Croissant Cokelat
            $pCroissant = Product::firstOrCreate(
                ['name' => 'Croissant Cokelat'],
                [
                    'category_id' => $catPastry->id,
                    'sku' => 'PT-001',
                    'price' => 22000,
                    'stock' => 15, // Low stock warning test
                ]
            );

            // Product 3: Matcha Latte
            $pMatcha = Product::firstOrCreate(
                ['name' => 'Matcha Latte'],
                [
                    'category_id' => $catNonCoffee->id,
                    'sku' => 'NC-001',
                    'price' => 20000,
                    'stock' => 80,
                ]
            );

            // Product 4: Air Mineral Aqua (Retail / Grosir Tier test)
            $pAqua = Product::firstOrCreate(
                ['name' => 'Aqua 600ml'],
                [
                    'category_id' => $catRetail->id,
                    'sku' => 'RT-001',
                    'price' => 4000,
                    'stock' => 200,
                ]
            );
            // Tiered Pricing for Aqua (min qty 10 -> price 3000)
            ProductTier::firstOrCreate(
                ['product_id' => $pAqua->id, 'min_quantity' => 10],
                ['price' => 3000]
            );

            // Product 5: Coca Cola (Retail / Grosir Tier test)
            $pCola = Product::firstOrCreate(
                ['name' => 'Coca Cola Can'],
                [
                    'category_id' => $catRetail->id,
                    'sku' => 'RT-002',
                    'price' => 7000,
                    'stock' => 120,
                ]
            );
            ProductTier::firstOrCreate(
                ['product_id' => $pCola->id, 'min_quantity' => 5],
                ['price' => 6000]
            );

            // 5. Historical Shift & Order Data (7 Days)
            $tables = Table::all();
            $methods = ['cash', 'qris', 'card'];

            for ($day = 6; $day >= 0; $day--) {
                $date = Carbon::now()->subDays($day);
                
                // Define shift times
                $shiftStart = (clone $date)->setTime(8, 0, 0); // 08:00 AM
                $shiftEnd = (clone $date)->setTime(16, 0, 0);  // 04:00 PM
                
                // 1. Create a cashier shift record
                $startingCash = 100000;
                
                $shift = Shift::create([
                    'user_id' => $cashier->id,
                    'start_time' => $shiftStart,
                    'end_time' => $shiftEnd,
                    'starting_cash' => $startingCash,
                    'expected_cash' => $startingCash, // will calculate below
                    'ending_cash' => $startingCash,   // will calculate below
                ]);

                // 2. Create orders inside this shift
                $shiftCashSales = 0;
                $shiftTotalSales = 0;
                
                // Seed 2-4 orders per day
                $numOrders = rand(2, 4);
                for ($ordNum = 1; $ordNum <= $numOrders; $ordNum++) {
                    $orderTime = (clone $shiftStart)->addMinutes(rand(10, 400));
                    $paymentMethod = $methods[rand(0, 2)];
                    $table = $tables->random();
                    $receiptNumber = 'INV-' . $orderTime->format('Ymd') . '-' . str_pad(($day * 10) + $ordNum, 4, '0', STR_PAD_LEFT);
                    
                    // Add items
                    $items = [];
                    $totalOrderAmount = 0;

                    // Add Kopi Susu Aren
                    $qtyKopi = rand(1, 3);
                    $priceKopi = $pKopiSusu->price;
                    $subtotalKopi = $priceKopi * $qtyKopi;
                    
                    // Modifiers price
                    $modifierPrice = 0;
                    // Add topping randomly
                    $hasTopping = rand(0, 1) === 1;
                    $toppingId = $hasTopping ? $optTopEspresso->id : null;
                    if ($hasTopping) {
                        $modifierPrice += ($optTopEspresso->price_adjustment * $qtyKopi);
                    }

                    $totalOrderAmount += ($subtotalKopi + $modifierPrice);

                    $items[] = [
                        'product' => $pKopiSusu,
                        'price' => $priceKopi,
                        'quantity' => $qtyKopi,
                        'subtotal' => ($subtotalKopi + $modifierPrice),
                        'modifiers' => $toppingId ? [$toppingId] : [],
                    ];

                    // Randomly add a retail or snack item
                    if (rand(0, 1) === 1) {
                        $qtyAqua = rand(2, 12);
                        // Tiered pricing check
                        $priceAqua = ($qtyAqua >= 10) ? 3000 : $pAqua->price;
                        $subtotalAqua = $priceAqua * $qtyAqua;
                        
                        $totalOrderAmount += $subtotalAqua;
                        $items[] = [
                            'product' => $pAqua,
                            'price' => $priceAqua,
                            'quantity' => $qtyAqua,
                            'subtotal' => $subtotalAqua,
                            'modifiers' => [],
                        ];
                    } else {
                        $qtyCros = rand(1, 2);
                        $priceCros = $pCroissant->price;
                        $subtotalCros = $priceCros * $qtyCros;

                        $totalOrderAmount += $subtotalCros;
                        $items[] = [
                            'product' => $pCroissant,
                            'price' => $priceCros,
                            'quantity' => $qtyCros,
                            'subtotal' => $subtotalCros,
                            'modifiers' => [],
                        ];
                    }

                    // Save order
                    $order = Order::create([
                        'receipt_number' => $receiptNumber,
                        'total_amount' => $totalOrderAmount,
                        'payment_method' => $paymentMethod,
                        'table_id' => $table->id,
                        'status' => 'completed',
                        'user_id' => $cashier->id,
                        'shift_id' => $shift->id,
                        'created_at' => $orderTime,
                        'updated_at' => $orderTime,
                    ]);

                    foreach ($items as $itemData) {
                        $orderItem = OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $itemData['product']->id,
                            'price' => $itemData['price'],
                            'quantity' => $itemData['quantity'],
                            'subtotal' => $itemData['subtotal'],
                            'created_at' => $orderTime,
                            'updated_at' => $orderTime,
                        ]);

                        foreach ($itemData['modifiers'] as $moId) {
                            OrderItemModifier::create([
                                'order_item_id' => $orderItem->id,
                                'modifier_option_id' => $moId,
                            ]);
                        }

                        // Stock transaction logs
                        InventoryTransaction::create([
                            'product_id' => $itemData['product']->id,
                            'type' => 'out',
                            'quantity' => $itemData['quantity'],
                            'remarks' => 'Penjualan ' . $receiptNumber,
                            'created_at' => $orderTime,
                            'updated_at' => $orderTime,
                        ]);
                    }

                    $shiftTotalSales += $totalOrderAmount;
                    if ($paymentMethod === 'cash') {
                        $shiftCashSales += $totalOrderAmount;
                    }
                }

                // Expected drawer cash: starting_cash + cash sales
                $expectedCash = $startingCash + $shiftCashSales;
                
                // Introduce a tiny random discrepancy in 2 of the days for realistic reports
                $discrepancy = 0;
                if ($day == 2) {
                    $discrepancy = -5000; // shortage Rp 5.000
                } elseif ($day == 5) {
                    $discrepancy = 2000;  // overage Rp 2.000
                }
                
                $shift->update([
                    'expected_cash' => $expectedCash,
                    'ending_cash' => $expectedCash + $discrepancy,
                ]);
            }

            DB::commit();
            $this->command->info('Mock data seeded successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error seeding mock data: ' . $e->getMessage());
            throw $e;
        }
    }
}
