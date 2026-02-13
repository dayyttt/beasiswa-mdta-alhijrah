<?php

namespace App\Services;

use App\Models\AhpComparison;
use App\Models\Criteria;
use App\Models\Application;
use App\Models\Result;

class AhpService
{
    /**
     * Hitung bobot kriteria menggunakan metode AHP
     */
    public function calculateCriteriaWeights()
    {
        $criteria = Criteria::where('is_active', true)->get();
        $n = $criteria->count();
        
        if ($n < 2) {
            return [];
        }

        // Buat matriks perbandingan berpasangan
        $matrix = $this->buildComparisonMatrix($criteria);
        
        // Normalisasi matriks
        $normalizedMatrix = $this->normalizeMatrix($matrix, $n);
        
        // Hitung bobot (rata-rata baris)
        $weights = $this->calculateWeights($normalizedMatrix, $n);
        
        // Hitung Consistency Ratio
        $cr = $this->calculateConsistencyRatio($matrix, $weights, $n);
        
        // Update bobot kriteria
        foreach ($criteria as $index => $criterion) {
            $criterion->update(['weight' => $weights[$index]]);
        }
        
        return [
            'weights' => $weights,
            'consistency_ratio' => $cr,
            'is_consistent' => $cr < 0.1
        ];
    }

    /**
     * Bangun matriks perbandingan berpasangan
     */
    private function buildComparisonMatrix($criteria)
    {
        $n = $criteria->count();
        $matrix = array_fill(0, $n, array_fill(0, $n, 1));
        
        foreach ($criteria as $i => $crit1) {
            foreach ($criteria as $j => $crit2) {
                if ($i === $j) {
                    $matrix[$i][$j] = 1;
                } elseif ($i < $j) {
                    $comparison = AhpComparison::where('criteria_1_id', $crit1->id)
                        ->where('criteria_2_id', $crit2->id)
                        ->first();
                    
                    $matrix[$i][$j] = $comparison ? $comparison->value : 1;
                    $matrix[$j][$i] = $comparison ? 1 / $comparison->value : 1;
                }
            }
        }
        
        return $matrix;
    }

    /**
     * Normalisasi matriks
     */
    private function normalizeMatrix($matrix, $n)
    {
        $normalized = array_fill(0, $n, array_fill(0, $n, 0));
        
        // Hitung jumlah setiap kolom
        $columnSums = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $columnSums[$j] += $matrix[$i][$j];
            }
        }
        
        // Normalisasi
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $matrix[$i][$j] / $columnSums[$j];
            }
        }
        
        return $normalized;
    }

    /**
     * Hitung bobot (rata-rata baris)
     */
    private function calculateWeights($normalizedMatrix, $n)
    {
        $weights = [];
        
        for ($i = 0; $i < $n; $i++) {
            $sum = 0;
            for ($j = 0; $j < $n; $j++) {
                $sum += $normalizedMatrix[$i][$j];
            }
            $weights[$i] = $sum / $n;
        }
        
        return $weights;
    }

    /**
     * Hitung Consistency Ratio
     */
    private function calculateConsistencyRatio($matrix, $weights, $n)
    {
        // Random Index (RI) values
        $ri = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
        
        if ($n < 3 || $n > 10) {
            return 0;
        }
        
        // Hitung λmax
        $lambdaMax = 0;
        for ($j = 0; $j < $n; $j++) {
            $columnSum = 0;
            for ($i = 0; $i < $n; $i++) {
                $columnSum += $matrix[$i][$j] * $weights[$i];
            }
            $lambdaMax += $columnSum / $weights[$j];
        }
        $lambdaMax /= $n;
        
        // Hitung CI
        $ci = ($lambdaMax - $n) / ($n - 1);
        
        // Hitung CR
        $cr = $ci / $ri[$n - 1];
        
        return $cr;
    }

    /**
     * Hitung ranking menggunakan AHP
     */
    public function calculateRanking($periodId)
    {
        $applications = Application::where('period_id', $periodId)
            ->with(['assessments.criteria', 'student'])
            ->get();
        
        $criteria = Criteria::where('is_active', true)->get();
        
        $results = [];
        
        foreach ($applications as $application) {
            $score = 0;
            $details = [];
            
            foreach ($criteria as $criterion) {
                $assessment = $application->assessments
                    ->where('criteria_id', $criterion->id)
                    ->first();
                
                if ($assessment) {
                    $value = $assessment->value * $criterion->weight;
                    $score += $value;
                    $details[$criterion->code] = [
                        'value' => $assessment->value,
                        'weight' => $criterion->weight,
                        'weighted_value' => $value
                    ];
                }
            }
            
            $results[] = [
                'application_id' => $application->id,
                'score' => $score,
                'details' => $details
            ];
        }
        
        // Sort by score descending
        usort($results, fn($a, $b) => $b['score'] <=> $a['score']);
        
        // Save results with ranking
        foreach ($results as $rank => $result) {
            Result::updateOrCreate(
                [
                    'application_id' => $result['application_id'],
                    'method' => 'ahp'
                ],
                [
                    'score' => $result['score'],
                    'rank' => $rank + 1,
                    'calculation_details' => $result['details']
                ]
            );
        }
        
        return $results;
    }
}
