<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::all();
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return redirect()->route('admin.tables.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:available,occupied',
        ]);
        Table::create($request->all());
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan!');
    }

    public function edit(Table $table)
    {
        return redirect()->route('admin.tables.index');
    }

    public function update(Request $request, Table $table)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:available,occupied',
        ]);
        $table->update($request->all());
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil diperbarui!');
    }

    public function destroy(Table $table)
    {
        $table->delete();
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil dihapus!');
    }
}
