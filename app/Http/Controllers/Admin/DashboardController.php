<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Donation;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $stats = [
            'total_articles' => Article::count(),
            'total_donations' => Donation::count(),
            'pending_donations' => Donation::where('status', 'en_attente')->count(),
            'confirmed_donations' => Donation::where('status', 'confirme')->count(),
            'total_amount' => Donation::where('status', 'confirme')->sum('total_amount'),
            'total_users' => User::count()
        ];

        $recentDonations = Donation::with('items.article')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentDonations'));
    }
}
