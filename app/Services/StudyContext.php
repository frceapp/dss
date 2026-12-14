<?php

namespace App\Services;

use App\Models\DssStudy;
use Database\Seeders\TopsisExcelSeeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudyContext
{
    public function active(): DssStudy
    {
        $study = DssStudy::where('is_active', true)->orderBy('id')->first();

        if (! $study) {
            $study = DssStudy::orderBy('id')->first();
            if ($study) {
                $study->update(['is_active' => true]);
            }
        }

        if (! $study) {
            $study = TopsisExcelSeeder::seedDefaultStudy(false);
        }

        return $study->load([
            'criteria.scoreRules',
            'alternatives.evaluations',
        ]);
    }

    /**
     * @return Collection<int, DssStudy>
     */
    public function allStudies(): Collection
    {
        return DssStudy::orderByDesc('is_active')->orderBy('id')->get();
    }

    public function activate(DssStudy $study): void
    {
        DB::transaction(function () use ($study): void {
            DssStudy::query()->update(['is_active' => false]);
            $study->update(['is_active' => true]);
        });
    }

    /**
     * Data ringkas untuk shell navigasi di semua halaman.
     *
     * @param  array<string, mixed>  $calc
     * @return array<string, mixed>
     */
    public function layoutMeta(DssStudy $study, array $calc): array
    {
        return [
            'activeStudy' => $study,
            'allStudies' => $this->allStudies(),
            'studiesCount' => DssStudy::count(),
            'criteriaCount' => $study->criteria->count(),
            'alternativesCount' => $study->alternatives->count(),
            'totalWeight' => $calc['total_weight'],
            'weightPercent' => $calc['weight_percent'],
            'weightValid' => $calc['weight_valid'],
            'missingPairs' => $calc['missing_pairs'],
        ];
    }
}
