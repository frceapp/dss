<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DssScoreRule extends Model
{
    protected $table = 'dss_score_rules';

    protected $fillable = [
        'criterion_id',
        'score_val',
        'range_label',
        'qual_label',
        'min_num',
        'max_num',
        'min_inclusive',
        'max_inclusive',
    ];

    protected $casts = [
        'score_val' => 'integer',
        'min_num' => 'float',
        'max_num' => 'float',
        'min_inclusive' => 'boolean',
        'max_inclusive' => 'boolean',
    ];

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(DssCriterion::class, 'criterion_id');
    }

    public function matches(float $value): bool
    {
        if ($this->min_num !== null) {
            if ($this->min_inclusive && $value < $this->min_num) {
                return false;
            }
            if (! $this->min_inclusive && $value <= $this->min_num) {
                return false;
            }
        }

        if ($this->max_num !== null) {
            if ($this->max_inclusive && $value > $this->max_num) {
                return false;
            }
            if (! $this->max_inclusive && $value >= $this->max_num) {
                return false;
            }
        }

        return true;
    }
}
