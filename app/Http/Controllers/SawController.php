<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Services\SawService;
use Illuminate\Http\Request;

class SawController extends Controller
{
    protected $sawService;

    public function __construct(SawService $sawService)
    {
        $this->sawService = $sawService;
    }

    public function ranking(Request $request)
    {
        $periods = Period::all();
        $selectedPeriod = $request->input('period_id');
        $results = null;
        
        if ($selectedPeriod) {
            $results = $this->sawService->calculateRanking($selectedPeriod);
        }
        
        return view('saw.ranking', compact('periods', 'selectedPeriod', 'results'));
    }
}
