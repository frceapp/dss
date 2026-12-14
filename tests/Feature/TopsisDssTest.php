<?php

namespace Tests\Feature;

use App\Models\DssAlternative;
use App\Models\DssCriterion;
use App\Models\DssStudy;
use App\Services\PortableMigrationService;
use App\Services\TopsisService;
use Database\Seeders\TopsisExcelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TopsisDssTest extends TestCase
{
    use RefreshDatabase;

    public function test_excel_seeded_topsis_calculation_matches_reference_values(): void
    {
        $study = TopsisExcelSeeder::seedDefaultStudy(true);
        $calc = app(TopsisService::class)->calculate($study);

        $this->assertTrue($calc['weight_valid']);
        $this->assertEqualsWithDelta(1.0, $calc['total_weight'], 0.0001);
        $this->assertCount(6, $calc['criteria']);
        $this->assertCount(6, $calc['alternatives']);

        $ranking = $calc['ranking'];
        $this->assertSame('A2', $ranking[0]['alternative']->code);
        $this->assertEqualsWithDelta(0.6236094, $ranking[0]['vi'], 0.0001);
        $this->assertSame('A4', $ranking[1]['alternative']->code);
        $this->assertEqualsWithDelta(0.5568092, $ranking[1]['vi'], 0.0001);
        $this->assertSame('A3', $ranking[2]['alternative']->code);
        $this->assertEqualsWithDelta(0.5303512, $ranking[2]['vi'], 0.0001);
        $this->assertSame('A6', $ranking[3]['alternative']->code);
        $this->assertEqualsWithDelta(0.5272023, $ranking[3]['vi'], 0.0001);
        $this->assertSame('A1', $ranking[4]['alternative']->code);
        $this->assertEqualsWithDelta(0.4500170, $ranking[4]['vi'], 0.0001);
        $this->assertSame('A5', $ranking[5]['alternative']->code);
        $this->assertEqualsWithDelta(0.4390054, $ranking[5]['vi'], 0.0001);
    }

    public function test_all_primary_pages_render_cleanly(): void
    {
        TopsisExcelSeeder::seedDefaultStudy(true);

        $pages = [
            '/' => 'Vultr (High Frequency SG)',
            '/studies' => 'LAPTOP-DEV',
            '/criteria' => 'Biaya Sewa Bulanan',
            '/alternatives' => 'DigitalOcean (Droplet SG)',
            '/alternatives/create' => 'Tambah Alternatif Baru',
            '/calculations' => 'Langkah 7',
            '/guide' => 'Panduan Metode TOPSIS',
            '/backup' => 'Backup, Ekspor & Pemulihan Data',
        ];

        foreach ($pages as $url => $expectedText) {
            $resp = $this->get($url)->assertOk()->assertSee($expectedText);
            $body = strtolower($resp->getContent());
            $this->assertStringNotContainsString('postgres', $body);
            $this->assertStringNotContainsString('oracle', $body);
            $this->assertStringNotContainsString('mysql', $body);
        }

        $this->get('/migration')->assertRedirect('/backup');
    }

    public function test_criterion_crud_and_weight_normalization_flow(): void
    {
        $study = TopsisExcelSeeder::seedDefaultStudy(true);

        $this->post('/criteria', [
            'code' => 'C7',
            'name' => 'Backup Otomatis',
            'attr_kind' => 'benefit',
            'weight' => '0.15',
            'unit_label' => 'Skor',
            'input_mode' => 'direct_score',
        ])->assertRedirect('/criteria');

        $c7 = DssCriterion::where('study_id', $study->id)->where('code', 'C7')->firstOrFail();

        $this->put("/criteria/{$c7->id}", [
            'code' => 'C7',
            'name' => 'Backup Mingguan',
            'attr_kind' => 'benefit',
            'weight' => '0.20',
            'unit_label' => 'Skor',
            'input_mode' => 'direct_score',
            'sort_seq' => 7,
        ])->assertRedirect('/criteria');

        $this->assertSame('Backup Mingguan', $c7->fresh()->name);

        $this->post('/criteria/normalize')->assertRedirect('/criteria');
        $sumAfterNormalize = (float) DssCriterion::where('study_id', $study->id)->sum('weight');
        $this->assertEqualsWithDelta(1.0, $sumAfterNormalize, 0.0001);

        $this->delete("/criteria/{$c7->id}")->assertRedirect('/criteria');
        $this->assertDatabaseMissing('dss_criteria', ['id' => $c7->id]);
    }

    public function test_alternative_crud_auto_scores_and_updates_ranking(): void
    {
        $study = TopsisExcelSeeder::seedDefaultStudy(true);
        $criteria = $study->criteria->keyBy('code');

        $evalPayload = [
            $criteria['C1']->id => ['raw_number' => 140000],
            $criteria['C2']->id => ['raw_number' => 16],
            $criteria['C3']->id => ['raw_number' => 99.99],
            $criteria['C4']->id => ['raw_number' => 15],
            $criteria['C5']->id => ['raw_number' => 250],
            $criteria['C6']->id => ['raw_number' => 10],
        ];

        $this->post('/alternatives', [
            'code' => 'A7',
            'name' => 'Hetzner Optimal SG',
            'spec_summary' => '8 vCPU / 16 GB RAM',
            'eval' => $evalPayload,
        ])->assertRedirect('/alternatives');

        $a7 = DssAlternative::where('study_id', $study->id)->where('code', 'A7')->firstOrFail();
        $this->assertDatabaseHas('dss_evaluations', [
            'alternative_id' => $a7->id,
            'criterion_id' => $criteria['C1']->id,
            'raw_text' => 'Rp 140.000',
            'score_val' => 1,
        ]);

        // A7 sempurna di semua kriteria -> otomatis peringkat 1
        $calc = app(TopsisService::class)->calculate($study->fresh());
        $this->assertSame('A7', $calc['ranking'][0]['alternative']->code);

        $this->put("/alternatives/{$a7->id}", [
            'code' => 'A7',
            'name' => 'Hetzner Revised SG',
            'spec_summary' => '8 vCPU / 16 GB RAM',
            'sort_seq' => 7,
            'eval' => $evalPayload,
        ])->assertRedirect('/alternatives');

        $this->assertSame('Hetzner Revised SG', $a7->fresh()->name);

        $this->delete("/alternatives/{$a7->id}")->assertRedirect('/alternatives');
        $this->assertDatabaseMissing('dss_alternatives', ['id' => $a7->id]);
    }

    public function test_portable_json_export_import_and_ansi_sql_export(): void
    {
        TopsisExcelSeeder::seedDefaultStudy(true);

        $exportResponse = $this->get('/backup/export-json?scope=all')->assertOk();
        $jsonContent = $exportResponse->getContent();
        $decoded = json_decode($jsonContent, true);
        $this->assertSame('dss-topsis-portable-json', $decoded['format']);
        $this->assertCount(2, $decoded['studies']);

        // Hapus lalu impor kembali lewat endpoint upload
        DssStudy::query()->delete();
        $this->assertSame(0, DssStudy::count());

        $upload = UploadedFile::fake()->createWithContent('backup.json', $jsonContent);
        $this->post('/backup/import-json', [
            'json_file' => $upload,
            'import_mode' => 'replace_all',
        ])->assertRedirect('/backup');

        $this->assertSame(2, DssStudy::count());
        $this->assertSame(11, DssCriterion::count());
        $this->assertSame(11, DssAlternative::count());

        $sql = app(PortableMigrationService::class)->exportPortableSql(DssStudy::where('code', 'CLOUD-TOPSIS')->firstOrFail());
        $this->assertStringContainsString('INSERT INTO dss_studies', $sql);
        $this->assertStringNotContainsString('`', $sql);
    }
}
