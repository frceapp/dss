<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DssEvaluation extends Model
{
    protected $table = 'dss_evaluations';

    protected $fillable = [
        'alternative_id',
        'criterion_id',
        'raw_number',
        'raw_text',
        'score_val',
        'is_manual',
    ];

    protected $casts = [
        'raw_number' => 'float',
        'score_val' => 'integer',
        'is_manual' => 'boolean',
    ];

    public function alternative(): BelongsTo
    {
        return $this->belongsTo(DssAlternative::class, 'alternative_id');
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(DssCriterion::class, 'criterion_id');
    }
}
