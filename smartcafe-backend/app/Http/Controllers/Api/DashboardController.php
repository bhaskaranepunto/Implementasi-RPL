<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Transaction;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard/stats â€” Statistik ringkasan untuk owner dashboard
     */
    public function stats()
    {
        // Pendapatan hari ini
        $todayRevenue = Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total');

        // Total order hari ini
        $todayOrders = Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->count();

        // Total staff on-shift sekarang
        $onShiftCount = Employee::where('status', 'on_shift')->count();
        $totalStaff   = Employee::count();

        // Tingkat kehadiran (hari ini yang hadir / total staff)
        $presentToday = Attendance::whereDate('work_date', today())->count();
        $attendanceRate = $totalStaff > 0
            ? round(($presentToday / $totalStaff) * 100, 1)
            : 0;

        // Grafik penjualan 7 hari terakhir
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dayLabel = now()->subDays($i)->format('D'); // Mon, Tue, ...
            $revenue = Transaction::whereDate('created_at', $date)
                ->where('status', 'completed')
                ->sum('total');
            $weeklyData[] = [
                'day'     => $dayLabel,
                'date'    => $date,
                'revenue' => $revenue,
            ];
        }

        // Transaksi terbaru
        $recentTransactions = Transaction::with(['items', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($t) {
                $itemNames = $t->items->pluck('menu_name')->take(2)->join(' & ');
                return [
                    'id'             => $t->id,
                    'label'          => '#' . str_pad($t->id, 5, '0', STR_PAD_LEFT) . ' - ' . $itemNames,
                    'time'           => $t->created_at->format('h:i A'),
                    'payment_method' => ucfirst($t->payment_method),
                    'total'          => $t->total,
                ];
            });

        return response()->json([
            'today_revenue'       => $todayRevenue,
            'today_orders'        => $todayOrders,
            'attendance_rate'     => $attendanceRate,
            'on_shift_count'      => $onShiftCount,
            'total_staff'         => $totalStaff,
            'weekly_chart'        => $weeklyData,
            'recent_transactions' => $recentTransactions,
        ]);
    }
}

