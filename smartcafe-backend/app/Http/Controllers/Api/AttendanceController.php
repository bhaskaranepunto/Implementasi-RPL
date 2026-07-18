<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * POST /api/attendance/check-in — Absen masuk
     */
    public function checkIn(Request $request)
    {
        $user    = $request->user();
        $today   = today();

        // Cek sudah absen hari ini?
        $existing = Attendance::where('user_id', $user->id)
            ->where('work_date', $today)
            ->first();

        if ($existing && $existing->check_in) {
            return response()->json([
                'message'    => 'Anda sudah absen masuk hari ini.',
                'attendance' => $existing,
            ], 409);
        }

        // Tentukan status: jam 9 pagi adalah batas tepat waktu
        $shiftStart = now()->setTime(9, 0, 0);
        $status     = now()->lte($shiftStart) ? 'ontime' : 'late';

        $attendance = Attendance::updateOrCreate(
            ['user_id' => $user->id, 'work_date' => $today],
            ['check_in' => now(), 'status' => $status]
        );

        return response()->json([
            'message'    => 'Absen masuk berhasil dicatat.',
            'attendance' => $attendance,
            'status'     => $status,
        ], 201);
    }

    /**
     * POST /api/attendance/check-out — Absen keluar
     */
    public function checkOut(Request $request)
    {
        $user  = $request->user();
        $today = today();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('work_date', $today)
            ->whereNotNull('check_in')
            ->first();

        if (!$attendance) {
            return response()->json([
                'message' => 'Anda belum melakukan absen masuk hari ini.',
            ], 404);
        }

        if ($attendance->check_out) {
            return response()->json([
                'message'    => 'Anda sudah absen keluar hari ini.',
                'attendance' => $attendance,
            ], 409);
        }

        $attendance->update(['check_out' => now()]);

        return response()->json([
            'message'    => 'Absen keluar berhasil dicatat.',
            'attendance' => $attendance,
        ]);
    }

    /**
     * GET /api/attendance/history — Riwayat absensi user yang login
     */
    public function history(Request $request)
    {
        $history = Attendance::where('user_id', $request->user()->id)
            ->orderBy('work_date', 'desc')
            ->limit(30)
            ->get()
            ->map(function ($a) {
                $checkIn  = $a->check_in  ? $a->check_in->format('h:i A')  : '-';
                $checkOut = $a->check_out ? $a->check_out->format('h:i A') : '-';

                $duration = '-';
                if ($a->check_in && $a->check_out) {
                    $minutes  = $a->check_in->diffInMinutes($a->check_out);
                    $hours    = intdiv($minutes, 60);
                    $mins     = $minutes % 60;
                    $duration = "{$hours}h {$mins}m";
                }

                return [
                    'id'         => $a->id,
                    'date'       => $a->work_date->format('M d, Y'),
                    'day'        => $a->work_date->day,
                    'time_range' => "$checkIn - $checkOut",
                    'duration'   => $duration,
                    'status'     => $a->status,
                ];
            });

        return response()->json($history);
    }

    /**
     * POST /api/attendance/rating — Kirim rating bintang
     */
    public function submitRating(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $attendance = Attendance::where('user_id', $request->user()->id)
            ->where('work_date', today())
            ->first();

        if (!$attendance) {
            return response()->json(['message' => 'Belum ada data absensi hari ini.'], 404);
        }

        $attendance->update(['rating' => $request->rating]);

        return response()->json(['message' => 'Rating berhasil dikirim.', 'rating' => $request->rating]);
    }

    /**
     * GET /api/attendance/today — Status absen hari ini
     */
    public function today(Request $request)
    {
        $attendance = Attendance::where('user_id', $request->user()->id)
            ->where('work_date', today())
            ->first();

        return response()->json([
            'has_checked_in'  => $attendance && $attendance->check_in  ? true : false,
            'has_checked_out' => $attendance && $attendance->check_out ? true : false,
            'attendance'      => $attendance,
        ]);
    }
}
