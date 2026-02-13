<?php

namespace App\Services;

use App\Models\Criteria;
use App\Models\Application;
use App\Models\Result;

class SawService
{
    /**
     * Hitung ranking menggunakan metode SAW
     */
    public function calculateRanking($periodId)
    {
        $applications = Application::where('period_id', $periodId)
            ->with(['assessments.criteria', 'student'])
            ->get();
        
        $criteria = Criteria::where('is_active', true)->get();
        
        // Normalisasi matriks keputusan
        $normalizedMatrix = $this->normalizeMatrix($applications, $criteria);
        
        // Hitung nilai preferensi
        $results = [];
        
        foreach ($applications as $index => $application) {
            $score = 0;
            $details = [];
            
            foreach ($criteria as $criterion) {
                $normalizedValue = $normalizedMatrix[$index][$criterion->id] ?? 0;
                $weightedValue = $normalizedValue * $criterion->weight;
                $score += $weightedValue;
                
                $details[$criterion->code] = [
                    'original_value' => $application->assessments
                        ->where('criteria_id', $criterion->id)
                        ->first()?->value ?? 0,
                    'normalized_value' => $normalizedValue,
                    'weight' => $criterion->weight,
                    'weighted_value' => $weightedValue
                ];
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
                    'method' => 'saw'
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

    /**
     * Normalisasi matriks keputusan
     */
    private function normalizeMatrix($applications, $criteria)
    {
        $normalized = [];
        
        foreach ($criteria as $criterion) {
            // Ambil semua nilai untuk kriteria ini
            $values = [];
            foreach ($applications as $application) {
                $assessment = $application->assessments
                    ->where('criteria_id', $criterion->id)
                    ->first();
                $values[] = $assessment ? $assessment->value : 0;
            }
            
            // Tentukan max/min berdasarkan tipe kriteria
            if ($criterion->type === 'benefit') {
                $maxValue = max($values);
                
                foreach ($applications as $index => $application) {
                    $value = $values[$index];
                    $normalized[$index][$criterion->id] = $maxValue > 0 
                        ? $value / $maxValue 
                        : 0;
                }
            } else { // cost
                $minValue = min(array_filter($values, fn($v) => $v > 0));
                
                foreach ($applications as $index => $application) {
                    $value = $values[$index];
                    $normalized[$index][$criterion->id] = $value > 0 
                        ? $minValue / $value 
                        : 0;
                }
            }
        }
        
        return $normalized;
    }
}
