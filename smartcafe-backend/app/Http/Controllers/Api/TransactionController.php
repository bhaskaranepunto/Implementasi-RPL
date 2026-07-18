<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * GET /api/transactions — Riwayat transaksi
     */
    public function index(Request $request)
    {
        $transactions = Transaction::with(['items', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return response()->json($transactions);
    }

    /**
     * POST /api/transactions — Simpan transaksi baru dari kasir
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.name'   => 'required|string',
            'items.*.price'  => 'required|integer|min:0',
            'items.*.qty'    => 'required|integer|min:1',
            'payment_method' => 'required|in:tunai,qris',
            'amount_paid'    => 'required_if:payment_method,tunai|integer|min:0',
        ]);

        // Hitung subtotal
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }

        $tax    = (int) round($subtotal * 0.11);
        $total  = $subtotal + $tax;
        $paid   = (int) ($validated['amount_paid'] ?? $total);
        $change = $paid - $total;

        // Simpan transaksi
        $transaction = Transaction::create([
            'user_id'        => $request->user()->id,
            'subtotal'       => $subtotal,
            'tax'            => $tax,
            'total'          => $total,
            'payment_method' => $validated['payment_method'],
            'amount_paid'    => $paid,
            'change_amount'  => max(0, $change),
            'status'         => 'completed',
        ]);

        // Simpan item-item transaksi
        foreach ($validated['items'] as $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'menu_name'      => $item['name'],
                'price'          => $item['price'],
                'quantity'       => $item['qty'],
                'subtotal'       => $item['price'] * $item['qty'],
            ]);
        }

        return response()->json([
            'message'     => 'Transaksi berhasil disimpan.',
            'transaction' => $transaction->load('items'),
        ], 201);
    }
}
