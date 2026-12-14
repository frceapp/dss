<?php

namespace App\Http\Controllers;

use App\Models\DssCriterion;
use App\Models\DssScoreRule;
use App\Models\DssStudy;
use App\Services\StudyContext;
use App\Services\TopsisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DssDashboardController extends Controller
{
    public function __construct(
        private readonly StudyContext $studyContext,
        private readonly TopsisService $topsis
    ) {}

    public function index(): View
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);

        return view('dss.dashboard', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            ['calc' => $calc]
        ));
    }

    public function studies(): View
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);
        $studiesList = DssStudy::withCount(['criteria', 'alternatives'])
            ->orderByDesc('is_active')
            ->orderBy('id')
            ->get();

        return view('dss.studies', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            [
                'calc' => $calc,
                'studiesList' => $studiesList,
            ]
        ));
    }

    public function guide(): View
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);

        return view('dss.guide', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            ['calc' => $calc]
        ));
    }

    public function storeStudy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'code' => ['nullable', 'string', 'max:32'],
            'subject_label' => ['nullable', 'string', 'max:160'],
            'author_note' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'template_mode' => ['nullable', 'in:blank,copy_criteria'],
        ]);

        $rawCode = trim((string) ($data['code'] ?? ''));
        $baseCode = $rawCode !== ''
            ? Str::upper(Str::slug($rawCode, '-'))
            : 'CASE-'.Str::upper(Str::random(5));

        $code = substr($baseCode, 0, 28);
        $suffix = 1;
        while (DssStudy::where('code', $code)->exists()) {
            $code = substr($baseCode, 0, 24).'-'.$suffix;
            $suffix++;
        }

        $currentActive = $this->studyContext->active();

        $created = DB::transaction(function () use ($data, $code, $currentActive): DssStudy {
            DssStudy::query()->update(['is_active' => false]);

            $study = DssStudy::create([
                'code' => $code,
                'title' => $data['title'],
                'subject_label' => ($data['subject_label'] ?? null) ?: 'Alternatif Keputusan',
                'author_note' => ($data['author_note'] ?? null) ?: null,
                'description' => ($data['description'] ?? null) ?: null,
                'is_active' => true,
            ]);

            if (($data['template_mode'] ?? 'blank') === 'copy_criteria') {
                foreach ($currentActive->criteria as $crit) {
                    $newCrit = DssCriterion::create([
                        'study_id' => $study->id,
                        'code' => $crit->code,
                        'name' => $crit->name,
                        'attr_kind' => $crit->attr_kind,
                        'weight' => $crit->weight,
                        'unit_label' => $crit->unit_label,
                        'input_mode' => $crit->input_mode,
                        'direction_note' => $crit->direction_note,
                        'sort_seq' => $crit->sort_seq,
                    ]);

                    foreach ($crit->scoreRules as $rule) {
                        DssScoreRule::create([
                            'criterion_id' => $newCrit->id,
                            'score_val' => $rule->score_val,
                            'range_label' => $rule->range_label,
                            'qual_label' => $rule->qual_label,
                            'min_num' => $rule->min_num,
                            'max_num' => $rule->max_num,
                            'min_inclusive' => $rule->min_inclusive,
                            'max_inclusive' => $rule->max_inclusive,
                        ]);
                    }
                }
            }

            return $study;
        });

        return redirect()
            ->route('dss.studies.index')
            ->with('status', "Studi kasus baru \"{$created->title}\" ({$created->code}) berhasil dibuat dan diaktifkan.");
    }

    public function updateStudy(Request $request, DssStudy $study): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subject_label' => ['nullable', 'string', 'max:160'],
            'author_note' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $study->update($data);

        return redirect()
            ->route('dss.studies.index')
            ->with('status', 'Informasi studi kasus berhasil diperbarui.');
    }

    public function activateStudy(DssStudy $study): RedirectResponse
    {
        $this->studyContext->activate($study);

        return redirect()
            ->back()
            ->with('status', "Studi kasus aktif dialihkan ke \"{$study->title}\".");
    }

    public function destroyStudy(DssStudy $study): RedirectResponse
    {
        if (DssStudy::count() <= 1) {
            return redirect()
                ->route('dss.studies.index')
                ->with('error', 'Minimal harus ada satu studi kasus tersisa di sistem.');
        }

        $title = $study->title;
        $wasActive = (bool) $study->is_active;

        DB::transaction(function () use ($study, $wasActive): void {
            $study->delete();
            if ($wasActive) {
                $next = DssStudy::orderBy('id')->first();
                if ($next) {
                    $next->update(['is_active' => true]);
                }
            }
        });

        return redirect()
            ->route('dss.studies.index')
            ->with('status', "Studi kasus \"{$title}\" berhasil dihapus.");
    }
}
