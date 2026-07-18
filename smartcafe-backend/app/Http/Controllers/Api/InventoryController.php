<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return response()->json(Inventory::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'category' => 'required|string',
            'qty'      => 'required|integer|min:0',
            'unit'     => 'nullable|string'
        ]);

        $item = Inventory::create($request->all());
        return response()->json(['message' => 'Barang berhasil ditambahkan', 'item' => $item], 201);
    }

    public function update(Request $request, $id)
    {
        $item = Inventory::find($id);
        if (!$item) return response()->json(['message' => 'Barang tidak ditemukan'], 404);

        $request->validate([
            'name'     => 'sometimes|string',
            'category' => 'sometimes|string',
            'qty'      => 'sometimes|integer|min:0',
            'unit'     => 'nullable|string'
        ]);

        $item->update($request->all());
        return response()->json(['message' => 'Stok berhasil diupdate', 'item' => $item]);
    }

    public function destroy($id)
    {
        $item = Inventory::find($id);
        if (!$item) return response()->json(['message' => 'Barang tidak ditemukan'], 404);

        $item->delete();
        return response()->json(['message' => 'Barang berhasil dihapus']);
    }
}
