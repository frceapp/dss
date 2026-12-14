<?php

namespace App\Http\Controllers;

use App\Models\DssAlternative;
use App\Models\DssEvaluation;
use App\Services\StudyContext;
use App\Services\TopsisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlternativeController extends Controller
{
    public function __construct(
        private readonly StudyContext $studyContext,
        private readonly TopsisService $topsis
    ) {}

    public function index(Request $request): View
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);
        $search = trim((string) $request->query('q', ''));

        $rankingByAltId = [];
        foreach ($calc['ranking'] as $row) {
            $rankingByAltId[$row['alternative']->id] = $row;
        }

        $alternatives = $calc['alternatives']->filter(function (DssAlternative $alt) use ($search): bool {
            if ($search === '') {
                return true;
            }
            $haystack = strtolower($alt->code.' '.$alt->name.' '.$alt->spec_summary);

            return str_contains($haystack, strtolower($search));
        })->values();

        return view('dss.alternatives', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            [
                'calc' => $calc,
                'criteria' => $calc['criteria'],
                'alternatives' => $alternatives,
                'rankingByAltId' => $rankingByAltId,
                'search' => $search,
            ]
        ));
    }

    public function create(): View
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);

        $nextNum = $study->alternatives->count() + 1;
        $suggestedCode = 'A'.$nextNum;
        while ($study->alternatives->contains('code', $suggestedCode)) {
            $nextNum++;
            $suggestedCode = 'A'.$nextNum;
        }

        return view('dss.alternative-form', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            [
                'calc' => $calc,
                'criteria' => $calc['criteria'],
                'alternative' => null,
                'evaluationsMap' => [],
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
                Rule::unique('dss_alternatives', 'code')->where('study_id', $study->id),
            ],
            'name' => ['required', 'string', 'max:160'],
            'spec_summary' => ['nullable', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'eval' => ['nullable', 'array'],
            'eval.*.raw_number' => ['nullable', 'numeric'],
            'eval.*.raw_text' => ['nullable', 'string', 'max:120'],
            'eval.*.manual_score' => ['nullable', 'integer', 'min:1', 'max:5'],
            'eval.*.is_manual' => ['nullable', 'boolean'],
        ], [
            'code.unique' => 'Kode alternatif sudah dipakai pada studi kasus ini.',
        ]);

        $nextSeq = ((int) $study->alternatives->max('sort_seq')) + 1;

        DB::transaction(function () use ($study, $data, $nextSeq): void {
            $alternative = DssAlternative::create([
                'study_id' => $study->id,
                'code' => strtoupper(trim($data['code'])),
                'name' => trim($data['name']),
                'spec_summary' => ! empty($data['spec_summary']) ? trim((string) $data['spec_summary']) : null,
                'notes' => ! empty($data['notes']) ? trim((string) $data['notes']) : null,
                'sort_seq' => $nextSeq,
            ]);

            $this->syncEvaluations($alternative, $study->criteria, $data['eval'] ?? []);
        });

        return redirect()
            ->route('dss.alternatives.index')
            ->with('status', "Alternatif {$data['code']} ({$data['name']}) berhasil ditambahkan dan ranking diperbarui.");
    }

    public function edit(DssAlternative $alternative): View
    {
        $study = $this->studyContext->active();
        if ($alternative->study_id !== $study->id) {
            $this->studyContext->activate($alternative->study);
            $study = $this->studyContext->active();
        }

        $alternative->load('evaluations');
        $calc = $this->topsis->calculate($study);

        $evaluationsMap = [];
        foreach ($alternative->evaluations as $eval) {
            $evaluationsMap[$eval->criterion_id] = $eval;
        }

        return view('dss.alternative-form', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            [
                'calc' => $calc,
                'criteria' => $calc['criteria'],
                'alternative' => $alternative,
                'evaluationsMap' => $evaluationsMap,
                'suggestedCode' => $alternative->code,
            ]
        ));
    }

    public function update(Request $request, DssAlternative $alternative): RedirectResponse
    {
        $study = $alternative->study()->with('criteria.scoreRules')->firstOrFail();

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:16',
                Rule::unique('dss_alternatives', 'code')
                    ->where('study_id', $alternative->study_id)
                    ->ignore($alternative->id),
            ],
            'name' => ['required', 'string', 'max:160'],
            'spec_summary' => ['nullable', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'sort_seq' => ['nullable', 'integer', 'min:1', 'max:999'],
            'eval' => ['nullable', 'array'],
            'eval.*.raw_number' => ['nullable', 'numeric'],
            'eval.*.raw_text' => ['nullable', 'string', 'max:120'],
            'eval.*.manual_score' => ['nullable', 'integer', 'min:1', 'max:5'],
            'eval.*.is_manual' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($alternative, $study, $data): void {
            $alternative->update([
                'code' => strtoupper(trim($data['code'])),
                'name' => trim($data['name']),
                'spec_summary' => ! empty($data['spec_summary']) ? trim((string) $data['spec_summary']) : null,
                'notes' => ! empty($data['notes']) ? trim((string) $data['notes']) : null,
                'sort_seq' => (int) ($data['sort_seq'] ?? $alternative->sort_seq),
            ]);

            $this->syncEvaluations($alternative, $study->criteria, $data['eval'] ?? []);
        });

        return redirect()
            ->route('dss.alternatives.index')
            ->with('status', "Data alternatif {$data['code']} ({$data['name']}) berhasil diperbarui.");
    }

    public function destroy(DssAlternative $alternative): RedirectResponse
    {
        $code = $alternative->code;
        $name = $alternative->name;
        $alternative->delete();

        return redirect()
            ->route('dss.alternatives.index')
            ->with('status', "Alternatif {$code} ({$name}) berhasil dihapus.");
    }

    /**
     * @param  iterable<int, \App\Models\DssCriterion>  $criteria
     * @param  array<int|string, array<string, mixed>>  $evalInputs
     */
    private function syncEvaluations(DssAlternative $alternative, iterable $criteria, array $evalInputs): void
    {
        foreach ($criteria as $criterion) {
            $input = $evalInputs[$criterion->id] ?? [];
            $rawNumber = isset($input['raw_number']) && $input['raw_number'] !== ''
                ? (float) $input['raw_number']
                : null;
            $rawText = isset($input['raw_text']) && trim((string) $input['raw_text']) !== ''
                ? trim((string) $input['raw_text'])
                : null;
            $manualScore = isset($input['manual_score']) && $input['manual_score'] !== ''
                ? (int) $input['manual_score']
                : null;
            $forceManual = $criterion->input_mode === 'direct_score'
                || (isset($input['is_manual']) && (bool) $input['is_manual']);

            if ($rawNumber === null && $manualScore === null) {
                continue;
            }

            $resolved = $this->topsis->resolveScore($criterion, $rawNumber, $manualScore, $forceManual);

            if ($rawText === null && $rawNumber !== null) {
                $unit = (string) ($criterion->unit_label ?? '');
                if (stripos($unit, 'Rp') !== false) {
                    $rawText = 'Rp '.number_format($rawNumber, 0, ',', '.');
                } elseif (str_contains($unit, '%')) {
                    $rawText = str_replace('.', ',', rtrim(rtrim(number_format($rawNumber, 2, '.', ''), '0'), '.')).'%';
                } else {
                    $formatted = rtrim(rtrim(number_format($rawNumber, 2, '.', ''), '0'), '.');
                    $rawText = $unit !== '' ? $formatted.' '.$unit : $formatted;
                }
            }

            DssEvaluation::updateOrCreate(
                [
                    'alternative_id' => $alternative->id,
                    'criterion_id' => $criterion->id,
                ],
                [
                    'raw_number' => $rawNumber,
                    'raw_text' => $rawText,
                    'score_val' => $resolved['score'],
                    'is_manual' => $forceManual,
                ]
            );
        }
    }
}
