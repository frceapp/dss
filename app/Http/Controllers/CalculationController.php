<?php

namespace App\Http\Controllers;

use App\Services\StudyContext;
use App\Services\TopsisService;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CalculationController extends Controller
{
    public function __construct(
        private readonly StudyContext $studyContext,
        private readonly TopsisService $topsis
    ) {}

    public function index(): View
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);

        return view('dss.calculations', array_merge(
            $this->studyContext->layoutMeta($study, $calc),
            ['calc' => $calc]
        ));
    }

    public function exportCsv(): Response
    {
        $study = $this->studyContext->active();
        $calc = $this->topsis->calculate($study);

        $rows = [];
        $rows[] = ['Peringkat', 'Kode', 'Alternatif', 'Jarak Di+', 'Jarak Di-', 'Di- + Di+', 'Nilai Preferensi (Vi)', 'Persentase (%)', 'Status Rekomendasi'];

        foreach ($calc['ranking'] as $row) {
            $rows[] = [
                $row['rank'],
                $row['alternative']->code,
                $row['alternative']->name,
                number_format($row['d_plus'], 6, '.', ''),
                number_format($row['d_minus'], 6, '.', ''),
                number_format($row['d_sum'], 6, '.', ''),
                number_format($row['vi'], 6, '.', ''),
                number_format($row['percentage'], 2, '.', '').'%',
                $row['status_label'],
            ];
        }

        $stream = fopen('php://temp', 'r+');
        foreach ($rows as $csvRow) {
            fputcsv($stream, $csvRow);
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        $filename = 'topsis-ranking-'.strtolower($study->code).'-'.date('Ymd-His').'.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
