<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\AhpComparison;
use App\Models\Period;
use App\Services\AhpService;
use Illuminate\Http\Request;

class AhpController extends Controller
{
    protected $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    public function comparison()
    {
        $criteria = Criteria::where('is_active', true)->get();
        $comparisons = AhpComparison::all()->keyBy(function($item) {
            return $item->criteria_1_id . '-' . $item->criteria_2_id;
        });
        
        return view('ahp.comparison', compact('criteria', 'comparisons'));
    }

    public function storeComparison(Request $request)
    {
        $criteria = Criteria::where('is_active', true)->get();
        
        foreach ($criteria as $i => $crit1) {
            foreach ($criteria as $j => $crit2) {
                if ($i < $j) {
                    $key = $crit1->id . '_' . $crit2->id;
                    $value = $request->input('comparison.' . $key);
                    
                    if ($value !== null) {
                        AhpComparison::updateOrCreate(
                            [
                                'criteria_1_id' => $crit1->id,
                                'criteria_2_id' => $crit2->id,
                            ],
                            ['value' => $value]
                        );
                    }
                }
            }
        }

        return redirect()->route('ahp.comparison')
            ->with('success', 'Perbandingan berpasangan berhasil disimpan');
    }

    public function calculateWeights()
    {
        $result = $this->ahpService->calculateCriteriaWeights();
        
        return redirect()->route('ahp.comparison')
            ->with('success', 'Bobot kriteria berhasil dihitung')
            ->with('weights', $result);
    }

    public function ranking(Request $request)
    {
        $periods = Period::all();
        $selectedPeriod = $request->input('period_id');
        $results = null;
        
        if ($selectedPeriod) {
            $results = $this->ahpService->calculateRanking($selectedPeriod);
        }
        
        return view('ahp.ranking', compact('periods', 'selectedPeriod', 'results'));
    }
}
