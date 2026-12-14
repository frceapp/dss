<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DssAlternative extends Model
{
    protected $table = 'dss_alternatives';

    protected $fillable = [
        'study_id',
        'code',
        'name',
        'spec_summary',
        'notes',
        'sort_seq',
    ];

    protected $casts = [
        'sort_seq' => 'integer',
    ];

    public function study(): BelongsTo
    {
        return $this->belongsTo(DssStudy::class, 'study_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(DssEvaluation::class, 'alternative_id');
    }
}
