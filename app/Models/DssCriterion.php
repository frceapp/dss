<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DssCriterion extends Model
{
    protected $table = 'dss_criteria';

    protected $fillable = [
        'study_id',
        'code',
        'name',
        'attr_kind',
        'weight',
        'unit_label',
        'input_mode',
        'direction_note',
        'sort_seq',
    ];

    protected $casts = [
        'weight' => 'float',
        'sort_seq' => 'integer',
    ];

    public function study(): BelongsTo
    {
        return $this->belongsTo(DssStudy::class, 'study_id');
    }

    public function scoreRules(): HasMany
    {
        return $this->hasMany(DssScoreRule::class, 'criterion_id')
            ->orderBy('score_val');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(DssEvaluation::class, 'criterion_id');
    }

    /**
     * Resolve numeric input value into a 1-5 score rule when matching range exists.
     */
    public function matchScoreRule(float $value): ?DssScoreRule
    {
        $rules = $this->relationLoaded('scoreRules')
            ? $this->scoreRules
            : $this->scoreRules()->get();

        foreach ($rules as $rule) {
            if ($rule->matches($value)) {
                return $rule;
            }
        }

        return null;
    }

    public function isCost(): bool
    {
        return strtolower($this->attr_kind) === 'cost';
    }
}
