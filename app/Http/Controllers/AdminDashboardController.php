<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Batik;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalBatik = Batik::count();
        $totalUser = User::count();
        $totalVisit = 1234; // Dummy
        $recentActivities = [
            ['desc' => 'User baru: budi@example.com', 'time' => '1 menit lalu'],
            ['desc' => 'Batik baru: Batik Mega Mendung', 'time' => '5 menit lalu'],
            ['desc' => 'User baru: siti@example.com', 'time' => '10 menit lalu'],
        ];
        $batiks = Batik::with('category')->latest()->take(5)->get();
        return view('admin.dashboard', compact('totalBatik', 'totalUser', 'totalVisit', 'recentActivities', 'batiks'));
    }
}
