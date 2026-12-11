<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EvaluationCriterion extends Model
{
    use HasFactory;

    protected $table = 'evaluation_criteria';

    protected $fillable = [
        'name',
        'weight',
        'description',
    ];

    protected $casts = [
        'weight' => 'integer',
    ];

    public function performanceEvaluations(): BelongsToMany
    {
        return $this->belongsToMany(
            PerformanceEvaluation::class,
            'evaluation_scores',
            'evaluation_criterion_id',
            'performance_evaluation_id'
        )
            ->using(EvaluationScore::class)
            ->withPivot(['id', 'score', 'notes'])
            ->withTimestamps();
    }

    public function evaluationScores(): HasMany
    {
        return $this->hasMany(EvaluationScore::class, 'evaluation_criterion_id');
    }
}
