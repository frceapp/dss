<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DssStudy extends Model
{
    protected $table = 'dss_studies';

    protected $fillable = [
        'code',
        'title',
        'subject_label',
        'author_note',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function criteria(): HasMany
    {
        return $this->hasMany(DssCriterion::class, 'study_id')
            ->orderBy('sort_seq')
            ->orderBy('id');
    }

    public function alternatives(): HasMany
    {
        return $this->hasMany(DssAlternative::class, 'study_id')
            ->orderBy('sort_seq')
            ->orderBy('id');
    }
}
