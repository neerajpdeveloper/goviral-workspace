<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index() {
        $totalEmployees = User::count();
        return view('dashboard', compact('totalEmployees'));
    }

public function getHolidays($year)
{
    // 2026 ke exact Indian festivals aur public holidays ki list
    $holidays = [
        ['title' => '🎉 Republic Day', 'start' => "2026-01-26", 'allDay' => true, 'color' => '#ef4444'],
        ['title' => '🪔 Maha Shivaratri', 'start' => "2026-02-15", 'allDay' => true, 'color' => '#8b5cf6'],
        ['title' => '🎨 Holi', 'start' => "2026-03-03", 'allDay' => true, 'color' => '#ec4899'],
        ['title' => '🌙 Eid-ul-Fitr', 'start' => "2026-03-21", 'allDay' => true, 'color' => '#10b981'],
        ['title' => '🌾 Ram Navami', 'start' => "2026-03-27", 'allDay' => true, 'color' => '#f59e0b'],
        ['title' => '✝️ Good Friday', 'start' => "2026-04-03", 'allDay' => true, 'color' => '#6366f1'],
        ['title' => '🌙 Eid al-Adha (Bakrid)', 'start' => "2026-05-28", 'allDay' => true, 'color' => '#10b981'],
        ['title' => '🇮🇳 Independence Day', 'start' => "2026-08-15", 'allDay' => true, 'color' => '#ef4444'],
        ['title' => '🪔 Raksha Bandhan', 'start' => "2026-08-28", 'allDay' => true, 'color' => '#8b5cf6'],
        ['title' => '🎉 Janmashtami', 'start' => "2026-09-04", 'allDay' => true, 'color' => '#3b82f6'],
        ['title' => '🪔 Mahatma Gandhi Jayanti', 'start' => "2026-10-02", 'allDay' => true, 'color' => '#ef4444'],
        ['title' => '🪔 Diwali', 'start' => "2026-11-08", 'allDay' => true, 'color' => '#f59e0b'],
        ['title' => '🎄 Christmas', 'start' => "2026-12-25", 'allDay' => true, 'color' => '#ef4444'],
    ];

    return response()->json($holidays);
}

}