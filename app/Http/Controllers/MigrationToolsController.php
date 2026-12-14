<?php

namespace App\Http\Controllers;

use App\Services\PortableMigrationService;
use App\Services\StudyContext;
use App\Services\TopsisService;
use Database\Seeders\TopsisExcelSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Throwable;

class MigrationToolsController extends Controller
{
    public function __construct(
        private readonly StudyContext $studyContext,
        private readonly TopsisService $topsis,
        private readonly PortableMigrationService $migrationService
    ) {}

    public function index(): View
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);
        $diagnostics = $this->migrationService->diagnostics();

        return view('dss.migration', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            [
                'calc' => $calc,
                'diagnostics' => $diagnostics,
            ]
        ));
    }

    public function exportJson(Request $request): Response
    {
        $scope = $request->query('scope', 'all');
        $study = $scope === 'active' ? $this->studyContext->active() : null;

        $payload = $this->migrationService->exportPayload($study);
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $suffix = $study ? strtolower($study->code) : 'semua-studi';
        $filename = "dss-topsis-backup-{$suffix}-".date('Ymd-His').'.json';

        return response($json ?: '{}', 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function importJson(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'json_file' => ['required', 'file', 'max:5120'],
            'import_mode' => ['required', 'in:merge,replace_all'],
        ], [
            'json_file.required' => 'Pilih berkas JSON hasil ekspor terlebih dahulu.',
            'json_file.max' => 'Ukuran berkas JSON maksimal 5 MB.',
        ]);

        try {
            $raw = file_get_contents($request->file('json_file')->getRealPath());
            $decoded = json_decode($raw ?: '', true, 512, JSON_THROW_ON_ERROR);

            if (! is_array($decoded)) {
                throw new \InvalidArgumentException('Format JSON tidak dikenali.');
            }

            $summary = $this->migrationService->importPayload(
                $decoded,
                $data['import_mode'] === 'replace_all'
            );

            return redirect()
                ->route('dss.migration.index')
                ->with(
                    'status',
                    sprintf(
                        'Impor cadangan selesai: %d studi kasus, %d kriteria, dan %d alternatif berhasil dimuat.',
                        $summary['studies_imported'],
                        $summary['criteria_imported'],
                        $summary['alternatives_imported']
                    )
                );
        } catch (Throwable $e) {
            return redirect()
                ->route('dss.migration.index')
                ->with('error', 'Gagal mengimpor berkas JSON: '.$e->getMessage());
        }
    }

    public function exportSql(): Response
    {
        $study = $this->studyContext->active();
        $sql = $this->migrationService->exportPortableSql($study);
        $filename = 'dss-topsis-ansi-'.strtolower($study->code).'-'.date('Ymd-His').'.sql';

        return response($sql, 200, [
            'Content-Type' => 'application/sql; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function reseedExcel(): RedirectResponse
    {
        $study = TopsisExcelSeeder::seedDefaultStudy(true);
        $this->studyContext->activate($study);

        return redirect()
            ->route('dss.dashboard')
            ->with('status', 'Data awal bawaan (Studi Cloud Server & Laptop Engineering) berhasil dipulihkan.');
    }
}
