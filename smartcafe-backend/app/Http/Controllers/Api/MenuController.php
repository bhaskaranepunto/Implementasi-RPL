<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * GET /api/menus — Ambil semua menu (bisa filter kategori & search)
     */
    public function index(Request $request)
    {
        $query = Menu::where('is_active', true);

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category && $request->category !== 'All Items') {
            $query->where('category', $request->category);
        }

        $menus = $query->orderBy('created_at', 'desc')->get();

        return response()->json($menus);
    }

    /**
     * POST /api/menus — Tambah menu baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string',
            'price'        => 'required|integer|min:0',
            'category'     => 'required|in:Beverages,Food,Seasonal,Merchandise',
            'stock_status' => 'required|in:in_stock,low_stock,out_of_stock',
            'image_class'  => 'nullable|string',
            'tags'         => 'nullable|string',
        ]);

        $menu = Menu::create($validated);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan.',
            'menu'    => $menu,
        ], 201);
    }

    /**
     * GET /api/menus/{id} — Detail menu
     */
    public function show($id)
    {
        $menu = Menu::findOrFail($id);
        return response()->json($menu);
    }

    /**
     * PUT /api/menus/{id} — Edit menu
     */
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'name'         => 'sometimes|string|max:255',
            'description'  => 'nullable|string',
            'price'        => 'sometimes|integer|min:0',
            'category'     => 'sometimes|in:Beverages,Food,Seasonal,Merchandise',
            'stock_status' => 'sometimes|in:in_stock,low_stock,out_of_stock',
            'image_class'  => 'nullable|string',
            'tags'         => 'nullable|string',
        ]);

        $menu->update($validated);

        return response()->json([
            'message' => 'Menu berhasil diperbarui.',
            'menu'    => $menu,
        ]);
    }

    /**
     * DELETE /api/menus/{id} — Hapus menu (soft delete = set is_active=false)
     */
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['is_active' => false]);

        return response()->json(['message' => 'Menu berhasil dihapus.']);
    }
}
