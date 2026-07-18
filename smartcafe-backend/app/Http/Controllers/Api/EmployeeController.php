<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * GET /api/employees — Ambil semua karyawan (bisa filter role)
     */
    public function index(Request $request)
    {
        $query = Employee::query();

        if ($request->has('role') && $request->role && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        $employees = $query->orderBy('name')->get();

        return response()->json($employees);
    }

    /**
     * POST /api/employees — Tambah karyawan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:employees,email',
            'role'   => 'required|in:barista,kasir,inventory,management',
            'status' => 'nullable|in:on_shift,off_shift,on_break',
        ]);

        $validated['status'] = $validated['status'] ?? 'off_shift';
        $employee = Employee::create($validated);

        return response()->json([
            'message'  => 'Karyawan berhasil ditambahkan.',
            'employee' => $employee,
        ], 201);
    }

    /**
     * PUT /api/employees/{id} — Update status karyawan
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'name'   => 'sometimes|string|max:255',
            'email'  => 'sometimes|email|unique:employees,email,' . $id,
            'role'   => 'sometimes|in:barista,kasir,inventory,management',
            'status' => 'sometimes|in:on_shift,off_shift,on_break',
        ]);

        $employee->update($validated);

        return response()->json([
            'message'  => 'Karyawan berhasil diperbarui.',
            'employee' => $employee,
        ]);
    }

    /**
     * DELETE /api/employees/{id} — Hapus karyawan
     */
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return response()->json(['message' => 'Karyawan berhasil dihapus.']);
    }
}
