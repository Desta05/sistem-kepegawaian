<?php

namespace App\Services;

use App\Models\EvaluationCriterion;
use Illuminate\Support\Collection;

class EvaluationService
{
    /**
     * Menghitung total skor berbobot berdasarkan daftar kriteria dan skor masing-masing.
     *
     * @param  iterable<int, array{score: int|float, weight: int|float}|object>  $items
     */
    public function calculateWeightedScore(iterable $items): float
    {
        $weightedSum = 0.0;
        $totalWeight = 0.0;

        foreach ($items as $item) {
            if (is_array($item)) {
                $score = (float) ($item['score'] ?? 0);
                $weight = (float) ($item['weight'] ?? 0);
            } else {
                $score = (float) ($item->score ?? 0);
                $weight = (float) ($item->weight ?? 0);
            }

            if ($weight <= 0) {
                continue;
            }

            $weightedSum += $score * $weight;
            $totalWeight += $weight;
        }

        if ($totalWeight <= 0) {
            return 0.0;
        }

        return round($weightedSum / $totalWeight, 2);
    }

    /**
     * Menentukan grade (A/B/C/D) berdasarkan total skor akhir.
     */
    public function determineGrade(float $totalScore): string
    {
        return match (true) {
            $totalScore >= 85 => 'A',
            $totalScore >= 75 => 'B',
            $totalScore >= 60 => 'C',
            default => 'D',
        };
    }

    /**
     * Mengembalikan label predikat dari grade.
     */
    public function gradeLabel(?string $grade): string
    {
        return match ($grade) {
            'A' => 'Sangat Baik',
            'B' => 'Baik',
            'C' => 'Cukup',
            'D' => 'Kurang',
            default => '-',
        };
    }

    /**
     * Menghitung total skor, grade, dan menyiapkan payload sync untuk tabel pivot evaluation_scores.
     *
     * @param  Collection<int, EvaluationCriterion>  $criteria
     * @param  array<int|string, array{score?: int|string|null, notes?: string|null}>  $scoreInputs
     * @return array{total_score: float, grade: string, pivot_data: array<int, array{score: int, notes: string|null}>}
     */
    public function evaluate(Collection $criteria, array $scoreInputs): array
    {
        $weightedItems = [];
        $pivotData = [];

        foreach ($criteria as $criterion) {
            $input = $scoreInputs[$criterion->id] ?? null;

            if ($input === null || ! isset($input['score']) || $input['score'] === '') {
                continue;
            }

            $score = (int) $input['score'];
            $notes = isset($input['notes']) && trim((string) $input['notes']) !== ''
                ? trim((string) $input['notes'])
                : null;

            $weightedItems[] = [
                'score' => $score,
                'weight' => $criterion->weight,
            ];

            $pivotData[$criterion->id] = [
                'score' => $score,
                'notes' => $notes,
            ];
        }

        $totalScore = $this->calculateWeightedScore($weightedItems);
        $grade = $this->determineGrade($totalScore);

        return [
            'total_score' => $totalScore,
            'grade' => $grade,
            'pivot_data' => $pivotData,
        ];
    }
}
