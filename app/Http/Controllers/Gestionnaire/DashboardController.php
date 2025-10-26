<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard Gestionnaire avec statistiques de modération
     */
    public function index()
    {
        $gestionnaire = Auth::user();

        // Statistiques globales de modération
        $stats = [
            // Publications en attente de validation
            'pending' => Publication::where('status', 'pending')->count(),
            
            // Publications validées aujourd'hui
            'validated_today' => Publication::where('status', 'validated')
                ->whereDate('updated_at', today())
                ->count(),
            
            // Publications validées hier (pour comparaison)
            'validated_yesterday' => Publication::where('status', 'validated')
                ->whereDate('updated_at', today()->subDay())
                ->count(),
            
            // Publications rejetées aujourd'hui
            'rejected_today' => Publication::where('status', 'rejected')
                ->whereDate('updated_at', today())
                ->count(),
            
            // Total publications
            'total' => Publication::count(),
            
            // Total publications validées
            'validated' => Publication::where('status', 'validated')->count(),
            
            // Total publications rejetées
            'rejected' => Publication::where('status', 'rejected')->count(),
            
            // Total vendeurs actifs
            'vendeurs' => User::where('role', 'vendeur')
                ->where('is_active', true)
                ->count(),
        ];

        // Statistiques des 7 derniers jours pour les graphiques mini
        $stats['last_7_days_validated'] = [];
        $stats['last_7_days_rejected'] = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            
            $stats['last_7_days_validated'][$i] = Publication::where('status', 'validated')
                ->whereDate('updated_at', $date)
                ->count();
                
            $stats['last_7_days_rejected'][$i] = Publication::where('status', 'rejected')
                ->whereDate('updated_at', $date)
                ->count();
        }

        // Publications en attente (5 dernières)
        $pendingPublications = Publication::with(['user', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Activité récente du gestionnaire (dernières validations/rejets - 7 jours)
        $recentActivity = Publication::with(['user', 'category'])
            ->whereIn('status', ['validated', 'rejected'])
            ->whereDate('updated_at', '>=', now()->subDays(7))
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('gestionnaire.dashboard', compact(
            'stats',
            'pendingPublications',
            'recentActivity',
            'gestionnaire'
        ));
    }
}
