<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Publication;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques
        $stats = [
            'total_users' => User::count(),
            'total_vendeurs' => User::where('role', 'vendeur')->count(),
            'total_gestionnaires' => User::where('role', 'gestionnaire')->count(),
            'total_publications' => Publication::count(),
            'publications_pending' => Publication::pending()->count(),
            'publications_validated' => Publication::validated()->count(),
            'publications_rejected' => Publication::rejected()->count(),
            'publications_today' => Publication::whereDate('created_at', today())->count(),
            'payments_pending' => Payment::pending()->count(),
            'payments_validated' => Payment::validated()->count(),
            'total_revenue' => Payment::validated()->sum('amount'),
            'revenue_today' => Payment::validated()->whereDate('created_at', today())->sum('amount'),
        ];

        // Statistiques 7 derniers jours
        $stats['last_7_days_publications'] = [];
        $stats['last_7_days_revenue'] = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $stats['last_7_days_publications'][$i] = Publication::whereDate('created_at', $date)->count();
            $stats['last_7_days_revenue'][$i] = Payment::validated()->whereDate('created_at', $date)->sum('amount');
        }

        // Activités récentes
        $recent_users = User::latest()->take(8)->get(['id', 'name', 'email', 'role', 'created_at']);
        $recent_publications = Publication::with(['user', 'category'])->latest()->take(8)->get();
        $recent_payments = Payment::with(['user', 'publication'])->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_publications', 'recent_payments'));
    }
}
