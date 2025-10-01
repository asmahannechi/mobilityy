<?php

namespace App\Http\Controllers;
use App\Models\Offer;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Application;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{

   







    public function welcome()
    {
        try {
            $stats = [
                'total_offers' => Offer::count(),
                'total_schools' => User::where('type', 'school')->count(),
                'total_students' => User::where('type', 'student')->count(),
                'recent_offers' => Offer::with('user')->latest()->take(3)->get()
            ];
        } catch (\Exception $e) {
            $stats = [
                'total_offers' => 0,
                'total_schools' => 0,
                'total_students' => 0,
                'recent_offers' => collect()
            ];
        }

        return view('welcome', compact('stats'));
    }

    public function index()
    {
        try {
            $offers = Offer::latest()->take(5)->get();
        } catch (\Exception $e) {
            $offers = collect();
        }
        
        return view('home', compact('offers'));
    }
    

  

    public function dashboard()
    {
        // --- KPI ---
        $totalOffres = Offer::count();
       
        $totalCandidatures = Application::count();
        $candidaturesAcceptees = Application::where('status', 'accepted')->count();
        $candidaturesRefusees = Application::where('status', 'rejected')->count();

        // --- Offres par mois (12 derniers mois) ---
        $offresParMois = Offer::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->mapWithKeys(function ($item) {
                $monthName = Carbon::create()->month($item->month)->locale('fr')->monthName;
                $key = substr($monthName, 0, 3) . ' ' . $item->year;
                return [$key => $item->count];
            })
            ->toArray(); // convertir en tableau

        // --- Offres par type ---
       

        // Retourner la vue avec toutes les données
        return view('dashboard', compact(
            'totalOffres',
           
            'totalCandidatures',
            'candidaturesAcceptees',
            'candidaturesRefusees',
            'offresParMois'
          
        ));
    }
}

    //

