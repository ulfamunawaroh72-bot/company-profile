<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Message;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Menghitung statistik dari database
        $stats = [
            'total_categories' => Category::count(),
            'total_services' => Service::count(),
            'total_portfolios' => Portfolio::count(),
            'unread_messages' => Message::where('is_read', false)->count(),
        ];

        // Mengambil 5 pesan terbaru
        $recentMessages = Message::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages'));
    }
}
