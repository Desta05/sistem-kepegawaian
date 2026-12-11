<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PerformanceEvaluation extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_REVISION = 'revision';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_SUBMITTED,
        self::STATUS_REVIEWED,
        self::STATUS_REVISION,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
    ];

    protected $fillable = [
        'employee_id',
        'evaluator_id',
        'hr_verifier_id',
        'period',
        'evaluation_date',
        'self_assessment',
        'evidence_file',
        'manager_notes',
        'hr_notes',
        'total_score',
        'grade',
        'status',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'total_score' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function hrVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_verifier_id');
    }

    public function criteria(): BelongsToMany
    {
        return $this->belongsToMany(
            EvaluationCriterion::class,
            'evaluation_scores',
            'performance_evaluation_id',
            'evaluation_criterion_id'
        )
            ->using(EvaluationScore::class)
            ->withPivot(['id', 'score', 'notes'])
            ->withTimestamps();
    }

    public function scores(): HasMany
    {
        return $this->hasMany(EvaluationScore::class, 'performance_evaluation_id');
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_SUBMITTED => 'Diajukan',
            self::STATUS_REVIEWED => 'Sudah Dinilai Manajer',
            self::STATUS_REVISION => 'Perlu Revisi',
            self::STATUS_APPROVED => 'Disetujui HR',
            self::STATUS_REJECTED => 'Ditolak HR',
        ];
    }

    public function statusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_SUBMITTED => 'bg-sky-50 text-sky-800 border border-sky-200',
            self::STATUS_REVIEWED => 'bg-indigo-50 text-indigo-800 border border-indigo-200',
            self::STATUS_REVISION => 'bg-amber-50 text-amber-800 border border-amber-200',
            self::STATUS_APPROVED => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
            self::STATUS_REJECTED => 'bg-rose-50 text-rose-800 border border-rose-200',
            default => 'bg-slate-100 text-slate-700 border border-slate-200',
        };
    }

    public function gradeBadgeClass(): string
    {
        return match ($this->grade) {
            'A' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
            'B' => 'bg-teal-100 text-teal-800 border border-teal-200',
            'C' => 'bg-amber-100 text-amber-800 border border-amber-200',
            'D' => 'bg-rose-100 text-rose-800 border border-rose-200',
            default => 'bg-slate-100 text-slate-600 border border-slate-200',
        };
    }
}
