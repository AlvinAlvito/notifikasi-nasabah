<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNasabah = Nasabah::count();

        // Jatuh tempo 7 hari ke depan (indikator cepat)
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $next7 = (clone $today)->addDays(7)->endOfDay();
        $dueSoon = Nasabah::whereBetween('tanggal_jatuh_tempo', [$today, $next7])->count();

        // Reminder terkirim
        $remindersSent = Nasabah::whereNotNull('reminder_sent_at')->count();

        // Terbaru
        $latestNasabah = Nasabah::orderByDesc('created_at')->limit(8)->get();

        return view('admin.dashboard', [
            'totalNasabah'   => $totalNasabah,
            'dueSoon'        => $dueSoon,
            'remindersSent'  => $remindersSent,
            'latestNasabah'  => $latestNasabah,
        ]);
    }
}
