<?php

namespace App\Http\Controllers;

use App\Models\DssCriterion;
use App\Models\DssEvaluation;
use App\Models\DssScoreRule;
use App\Services\StudyContext;
use App\Services\TopsisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CriterionController extends Controller
{
    public function __construct(
        private readonly StudyContext $studyContext,
        private readonly TopsisService $topsis
    ) {}

    public function index(): View
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);

        $nextNumber = $study->criteria->count() + 1;
        $suggestedCode = 'C'.$nextNumber;
        while ($study->criteria->contains('code', $suggestedCode)) {
            $nextNumber++;
            $suggestedCode = 'C'.$nextNumber;
        }

        return view('dss.criteria', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            [
                'calc' => $calc,
                'criteria' => $calc['criteria'],
                'suggestedCode' => $suggestedCode,
            ]
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $study = $this->studyContext->active();

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:16',
                Rule::unique('dss_criteria', 'code')->where('study_id', $study->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'attr_kind' => ['required', 'in:cost,benefit'],
            'weight' => ['required', 'numeric', 'min:0.0001', 'max:1'],
            'unit_label' => ['nullable', 'string', 'max:60'],
            'input_mode' => ['required', 'in:numeric_rule,direct_score'],
            'direction_note' => ['nullable', 'string', 'max:500'],
        ], [
            'code.unique' => 'Kode kriteria sudah dipakai pada studi kasus ini.',
        ]);

        $nextSeq = ((int) $study->criteria->max('sort_seq')) + 1;

        DB::transaction(function () use ($study, $data, $nextSeq): void {
            $criterion = DssCriterion::create([
                'study_id' => $study->id,
                'code' => strtoupper(trim($data['code'])),
                'name' => trim($data['name']),
                'attr_kind' => $data['attr_kind'],
                'weight' => round((float) $data['weight'], 4),
                'unit_label' => ! empty($data['unit_label']) ? trim((string) $data['unit_label']) : null,
                'input_mode' => $data['input_mode'],
                'direction_note' => ! empty($data['direction_note'])
                    ? trim((string) $data['direction_note'])
                    : ($data['attr_kind'] === 'cost'
                        ? 'Semakin kecil nilai semakin baik (Skor 1 = Terbaik, Skor 5 = Terburuk).'
                        : 'Semakin besar nilai semakin baik (Skor 5 = Terbaik, Skor 1 = Terburuk).'),
                'sort_seq' => $nextSeq,
            ]);

            $defaultLabels = $data['attr_kind'] === 'cost'
                ? [
                    1 => ['range' => 'Sangat Baik (Skor 1)', 'qual' => 'Sangat Rendah / Cepat', 'min' => null, 'max' => 20, 'min_inc' => true, 'max_inc' => false],
                    2 => ['range' => 'Baik (Skor 2)', 'qual' => 'Rendah / Cepat', 'min' => 20, 'max' => 40, 'min_inc' => true, 'max_inc' => true],
                    3 => ['range' => 'Cukup (Skor 3)', 'qual' => 'Cukup', 'min' => 40, 'max' => 60, 'min_inc' => false, 'max_inc' => true],
                    4 => ['range' => 'Kurang (Skor 4)', 'qual' => 'Tinggi / Lambat', 'min' => 60, 'max' => 80, 'min_inc' => false, 'max_inc' => true],
                    5 => ['range' => 'Buruk (Skor 5)', 'qual' => 'Sangat Tinggi / Lambat', 'min' => 80, 'max' => null, 'min_inc' => false, 'max_inc' => true],
                ]
                : [
                    1 => ['range' => 'Sangat Rendah (Skor 1)', 'qual' => 'Sangat Rendah', 'min' => null, 'max' => 20, 'min_inc' => true, 'max_inc' => false],
                    2 => ['range' => 'Rendah (Skor 2)', 'qual' => 'Rendah', 'min' => 20, 'max' => 40, 'min_inc' => true, 'max_inc' => false],
                    3 => ['range' => 'Cukup (Skor 3)', 'qual' => 'Cukup', 'min' => 40, 'max' => 60, 'min_inc' => true, 'max_inc' => false],
                    4 => ['range' => 'Tinggi (Skor 4)', 'qual' => 'Tinggi', 'min' => 60, 'max' => 80, 'min_inc' => true, 'max_inc' => false],
                    5 => ['range' => 'Sangat Tinggi (Skor 5)', 'qual' => 'Sangat Tinggi', 'min' => 80, 'max' => null, 'min_inc' => true, 'max_inc' => true],
                ];

            foreach ($defaultLabels as $score => $band) {
                DssScoreRule::create([
                    'criterion_id' => $criterion->id,
                    'score_val' => $score,
                    'range_label' => $band['range'],
                    'qual_label' => $band['qual'],
                    'min_num' => $data['input_mode'] === 'numeric_rule' ? $band['min'] : null,
                    'max_num' => $data['input_mode'] === 'numeric_rule' ? $band['max'] : null,
                    'min_inclusive' => $band['min_inc'],
                    'max_inclusive' => $band['max_inc'],
                ]);
            }
        });

        return redirect()
            ->route('dss.criteria.index')
            ->with('status', "Kriteria {$data['code']} ({$data['name']}) ditambahkan. Sesuaikan rubrik rentang skor atau bobot jika diperlukan.");
    }

    public function edit(DssCriterion $criterion): View
    {
        $study = $this->studyContext->active();
        if ($criterion->study_id !== $study->id) {
            $this->studyContext->activate($criterion->study);
            $study = $this->studyContext->active();
        }

        $criterion->load('scoreRules');
        $calc = $this->topsis->calculate($study);

        return view('dss.criterion-edit', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            [
                'calc' => $calc,
                'criterion' => $criterion,
            ]
        ));
    }

    public function update(Request $request, DssCriterion $criterion): RedirectResponse
    {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:16',
                Rule::unique('dss_criteria', 'code')
                    ->where('study_id', $criterion->study_id)
                    ->ignore($criterion->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'attr_kind' => ['required', 'in:cost,benefit'],
            'weight' => ['required', 'numeric', 'min:0.0001', 'max:1'],
            'unit_label' => ['nullable', 'string', 'max:60'],
            'input_mode' => ['required', 'in:numeric_rule,direct_score'],
            'direction_note' => ['nullable', 'string', 'max:500'],
            'sort_seq' => ['required', 'integer', 'min:1', 'max:999'],
            'rules' => ['nullable', 'array'],
            'rules.*.range_label' => ['required_with:rules', 'string', 'max:120'],
            'rules.*.qual_label' => ['required_with:rules', 'string', 'max:60'],
            'rules.*.min_num' => ['nullable', 'numeric'],
            'rules.*.max_num' => ['nullable', 'numeric'],
            'rules.*.min_inclusive' => ['nullable', 'boolean'],
            'rules.*.max_inclusive' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($criterion, $data): void {
            $criterion->update([
                'code' => strtoupper(trim($data['code'])),
                'name' => trim($data['name']),
                'attr_kind' => $data['attr_kind'],
                'weight' => round((float) $data['weight'], 4),
                'unit_label' => ! empty($data['unit_label']) ? trim((string) $data['unit_label']) : null,
                'input_mode' => $data['input_mode'],
                'direction_note' => ! empty($data['direction_note']) ? trim((string) $data['direction_note']) : null,
                'sort_seq' => (int) $data['sort_seq'],
            ]);

            if (! empty($data['rules'])) {
                foreach ($data['rules'] as $scoreVal => $ruleInput) {
                    $scoreInt = max(1, min(5, (int) $scoreVal));
                    DssScoreRule::updateOrCreate(
                        ['criterion_id' => $criterion->id, 'score_val' => $scoreInt],
                        [
                            'range_label' => trim($ruleInput['range_label']),
                            'qual_label' => trim($ruleInput['qual_label']),
                            'min_num' => $ruleInput['min_num'] !== '' && $ruleInput['min_num'] !== null ? (float) $ruleInput['min_num'] : null,
                            'max_num' => $ruleInput['max_num'] !== '' && $ruleInput['max_num'] !== null ? (float) $ruleInput['max_num'] : null,
                            'min_inclusive' => isset($ruleInput['min_inclusive']) && (bool) $ruleInput['min_inclusive'],
                            'max_inclusive' => isset($ruleInput['max_inclusive']) && (bool) $ruleInput['max_inclusive'],
                        ]
                    );
                }
            }

            // Sinkronisasi ulang skor evaluasi otomatis bila rubrik berubah
            if ($criterion->input_mode === 'numeric_rule') {
                $criterion->load('scoreRules');
                $evaluations = DssEvaluation::where('criterion_id', $criterion->id)
                    ->where('is_manual', false)
                    ->whereNotNull('raw_number')
                    ->get();

                foreach ($evaluations as $eval) {
                    $matched = $criterion->matchScoreRule((float) $eval->raw_number);
                    if ($matched) {
                        $eval->update(['score_val' => $matched->score_val]);
                    }
                }
            }
        });

        return redirect()
            ->route('dss.criteria.index')
            ->with('status', "Kriteria {$data['code']} dan rubrik skoring berhasil diperbarui.");
    }

    public function updateQuickWeights(Request $request): RedirectResponse
    {
        $study = $this->studyContext->active();
        $data = $request->validate([
            'weights' => ['required', 'array'],
            'weights.*' => ['required', 'numeric', 'min:0.0001', 'max:1'],
        ]);

        DB::transaction(function () use ($study, $data): void {
            foreach ($study->criteria as $criterion) {
                if (isset($data['weights'][$criterion->id])) {
                    $criterion->update([
                        'weight' => round((float) $data['weights'][$criterion->id], 4),
                    ]);
                }
            }
        });

        return redirect()
            ->route('dss.criteria.index')
            ->with('status', 'Bobot kriteria berhasil diperbarui dan peringkat dihitung ulang.');
    }

    public function normalizeWeights(): RedirectResponse
    {
        $study = $this->studyContext->active();
        $criteria = $study->criteria;

        if ($criteria->isEmpty()) {
            return redirect()->route('dss.criteria.index')->with('error', 'Belum ada kriteria untuk dinormalisasi.');
        }

        $sum = (float) $criteria->sum('weight');
        if ($sum <= 0.0) {
            return redirect()->route('dss.criteria.index')->with('error', 'Jumlah bobot tidak boleh nol.');
        }

        DB::transaction(function () use ($criteria, $sum): void {
            $normalized = [];
            $running = 0.0;
            $largestId = $criteria->sortByDesc('weight')->first()->id;

            foreach ($criteria as $crit) {
                $val = round(((float) $crit->weight) / $sum, 4);
                $normalized[$crit->id] = $val;
                $running += $val;
            }

            $residual = round(1.0 - $running, 4);
            $normalized[$largestId] = round($normalized[$largestId] + $residual, 4);

            foreach ($criteria as $crit) {
                $crit->update(['weight' => $normalized[$crit->id]]);
            }
        });

        return redirect()
            ->route('dss.criteria.index')
            ->with('status', 'Bobot seluruh kriteria telah dinormalisasi agar totalnya tepat 1.0000 (100%).');
    }

    public function destroy(DssCriterion $criterion): RedirectResponse
    {
        $code = $criterion->code;
        $name = $criterion->name;
        $criterion->delete();

        return redirect()
            ->route('dss.criteria.index')
            ->with('status', "Kriteria {$code} ({$name}) beserta seluruh penilaiannya telah dihapus.");
    }
}
