<?php

namespace Tests\Unit;

use App\Models\EvaluationCriterion;
use App\Services\EvaluationService;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class EvaluationServiceTest extends TestCase
{
    public function test_it_calculates_weighted_score_correctly(): void
    {
        $service = new EvaluationService();

        $score = $service->calculateWeightedScore([
            ['score' => 90, 'weight' => 30],
            ['score' => 88, 'weight' => 40],
            ['score' => 85, 'weight' => 30],
        ]);

        $this->assertSame(87.7, $score);
    }

    public function test_it_determines_grades_a_b_c_d_correctly(): void
    {
        $service = new EvaluationService();

        $this->assertSame('A', $service->determineGrade(85.0));
        $this->assertSame('A', $service->determineGrade(95.5));
        $this->assertSame('B', $service->determineGrade(75.0));
        $this->assertSame('B', $service->determineGrade(84.99));
        $this->assertSame('C', $service->determineGrade(60.0));
        $this->assertSame('C', $service->determineGrade(74.99));
        $this->assertSame('D', $service->determineGrade(59.99));
        $this->assertSame('D', $service->determineGrade(0.0));
    }

    public function test_it_evaluates_criteria_collection_and_builds_pivot_payload(): void
    {
        $service = new EvaluationService();

        $c1 = new EvaluationCriterion(['name' => 'Kedisiplinan', 'weight' => 30]);
        $c1->id = 1;
        $c2 = new EvaluationCriterion(['name' => 'Kualitas Kerja', 'weight' => 40]);
        $c2->id = 2;
        $c3 = new EvaluationCriterion(['name' => 'Kerjasama', 'weight' => 30]);
        $c3->id = 3;

        $result = $service->evaluate(new Collection([$c1, $c2, $c3]), [
            1 => ['score' => 80, 'notes' => 'Bagus'],
            2 => ['score' => 90, 'notes' => ''],
            3 => ['score' => 70, 'notes' => 'Cukup'],
        ]);

        // (80*30 + 90*40 + 70*30) / 100 = (2400 + 3600 + 2100) / 100 = 81.0
        $this->assertSame(81.0, $result['total_score']);
        $this->assertSame('B', $result['grade']);
        $this->assertSame([
            1 => ['score' => 80, 'notes' => 'Bagus'],
            2 => ['score' => 90, 'notes' => null],
            3 => ['score' => 70, 'notes' => 'Cukup'],
        ], $result['pivot_data']);
    }
}
