<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Stats du vendeur
        $stats = [
            'total_publications' => Publication::where('user_id', $user->id)->count(),
            'publications_validated' => Publication::where('user_id', $user->id)->where('status', 'validated')->count(),
            'publications_pending' => Publication::where('user_id', $user->id)->where('status', 'pending')->count(),
            'publications_rejected' => Publication::where('user_id', $user->id)->where('status', 'rejected')->count(),
            'publications_today' => Publication::where('user_id', $user->id)->whereDate('created_at', today())->count(),
            'free_publications_count' => $user->free_publications_count ?? 1,
            'total_payments' => Payment::where('user_id', $user->id)->count(),
            'payments_validated' => Payment::where('user_id', $user->id)->where('status', 'validated')->count(),
            'payments_pending' => Payment::where('user_id', $user->id)->where('status', 'pending')->count(),
        ];
        
        // Statistiques 7 derniers jours
        $stats['last_7_days_publications'] = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $stats['last_7_days_publications'][$i] = Publication::where('user_id', $user->id)
                ->whereDate('created_at', $date)
                ->count();
        }
        
        // Publications récentes (avec eager loading pour éviter N+1)
        $recent_publications = Publication::where('user_id', $user->id)
            ->with(['category', 'subcategory'])
            ->select('id', 'user_id', 'category_id', 'subcategory_id', 'title', 'status', 'price', 'images', 'created_at')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();
        
        // Paiements récents (avec eager loading)
        $recent_payments = Payment::where('user_id', $user->id)
            ->with(['publication' => function($query) {
                $query->select('id', 'title', 'price');
            }])
            ->select('id', 'user_id', 'publication_id', 'amount', 'status', 'created_at')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        return view('vendeur.dashboard', compact('stats', 'recent_publications', 'recent_payments'));
    }
}
