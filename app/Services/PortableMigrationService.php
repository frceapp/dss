<?php

namespace App\Services;

use App\Models\DssAlternative;
use App\Models\DssCriterion;
use App\Models\DssEvaluation;
use App\Models\DssScoreRule;
use App\Models\DssStudy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class PortableMigrationService
{
    /**
     * Ekspor seluruh data studi kasus (atau satu studi tertentu) ke format JSON portabel lintas database.
     *
     * @return array<string, mixed>
     */
    public function exportPayload(?DssStudy $onlyStudy = null): array
    {
        $query = DssStudy::with([
            'criteria.scoreRules',
            'alternatives.evaluations.criterion',
        ])->orderBy('id');

        if ($onlyStudy !== null) {
            $query->where('id', $onlyStudy->id);
        }

        $studies = $query->get()->map(function (DssStudy $study): array {
            return [
                'code' => $study->code,
                'title' => $study->title,
                'subject_label' => $study->subject_label,
                'author_note' => $study->author_note,
                'description' => $study->description,
                'is_active' => (bool) $study->is_active,
                'criteria' => $study->criteria->map(function (DssCriterion $crit): array {
                    return [
                        'code' => $crit->code,
                        'name' => $crit->name,
                        'attr_kind' => $crit->attr_kind,
                        'weight' => (float) $crit->weight,
                        'unit_label' => $crit->unit_label,
                        'input_mode' => $crit->input_mode,
                        'direction_note' => $crit->direction_note,
                        'sort_seq' => (int) $crit->sort_seq,
                        'score_rules' => $crit->scoreRules->map(function (DssScoreRule $rule): array {
                            return [
                                'score_val' => (int) $rule->score_val,
                                'range_label' => $rule->range_label,
                                'qual_label' => $rule->qual_label,
                                'min_num' => $rule->min_num,
                                'max_num' => $rule->max_num,
                                'min_inclusive' => (bool) $rule->min_inclusive,
                                'max_inclusive' => (bool) $rule->max_inclusive,
                            ];
                        })->values()->all(),
                    ];
                })->values()->all(),
                'alternatives' => $study->alternatives->map(function (DssAlternative $alt): array {
                    return [
                        'code' => $alt->code,
                        'name' => $alt->name,
                        'spec_summary' => $alt->spec_summary,
                        'notes' => $alt->notes,
                        'sort_seq' => (int) $alt->sort_seq,
                        'evaluations' => $alt->evaluations->map(function (DssEvaluation $eval): ?array {
                            if (! $eval->criterion) {
                                return null;
                            }

                            return [
                                'criterion_code' => $eval->criterion->code,
                                'raw_number' => $eval->raw_number,
                                'raw_text' => $eval->raw_text,
                                'score_val' => (int) $eval->score_val,
                                'is_manual' => (bool) $eval->is_manual,
                            ];
                        })->filter()->values()->all(),
                    ];
                })->values()->all(),
            ];
        })->values()->all();

        return [
            'format' => 'dss-topsis-portable-json',
            'format_version' => '1.0',
            'exported_at' => now()->toIso8601String(),
            'source_driver' => DB::connection()->getDriverName(),
            'studies' => $studies,
        ];
    }

    /**
     * Impor payload JSON portabel ke database aktif saat ini (MySQL, PostgreSQL, Oracle, atau SQLite).
     * Menggunakan kode alami (study.code, criterion.code, alternative.code) sehingga bebas ID auto-increment.
     *
     * @param  array<string, mixed>  $payload
     * @return array{studies_imported: int, criteria_imported: int, alternatives_imported: int, active_study_id: ?int}
     */
    public function importPayload(array $payload, bool $replaceAll = false): array
    {
        $studiesData = $payload['studies'] ?? [];
        if (! is_array($studiesData) || empty($studiesData)) {
            throw new \InvalidArgumentException('Berkas JSON tidak memuat daftar "studies" yang valid.');
        }

        return DB::transaction(function () use ($studiesData, $replaceAll): array {
            if ($replaceAll) {
                DssEvaluation::query()->delete();
                DssScoreRule::query()->delete();
                DssAlternative::query()->delete();
                DssCriterion::query()->delete();
                DssStudy::query()->delete();
            }

            $studiesCount = 0;
            $criteriaCount = 0;
            $alternativesCount = 0;
            $activeStudyId = null;

            foreach ($studiesData as $sIndex => $sRow) {
                $studyCode = trim((string) ($sRow['code'] ?? 'STUDY-'.($sIndex + 1)));
                $existing = DssStudy::where('code', $studyCode)->first();
                if ($existing) {
                    $existing->delete();
                }

                $isActive = (bool) ($sRow['is_active'] ?? ($sIndex === 0));
                if ($isActive) {
                    DssStudy::query()->update(['is_active' => false]);
                }

                $study = DssStudy::create([
                    'code' => substr($studyCode, 0, 32),
                    'title' => substr((string) ($sRow['title'] ?? 'Studi TOPSIS'), 0, 180),
                    'subject_label' => isset($sRow['subject_label']) ? substr((string) $sRow['subject_label'], 0, 160) : null,
                    'author_note' => isset($sRow['author_note']) ? substr((string) $sRow['author_note'], 0, 180) : null,
                    'description' => $sRow['description'] ?? null,
                    'is_active' => $isActive,
                ]);
                $studiesCount++;
                if ($isActive || $activeStudyId === null) {
                    $activeStudyId = $study->id;
                }

                $criteriaByCode = [];
                foreach (($sRow['criteria'] ?? []) as $cIdx => $cRow) {
                    $cCode = trim((string) ($cRow['code'] ?? 'C'.($cIdx + 1)));
                    $attrKind = strtolower((string) ($cRow['attr_kind'] ?? 'benefit'));
                    if (! in_array($attrKind, ['cost', 'benefit'], true)) {
                        $attrKind = 'benefit';
                    }

                    $criterion = DssCriterion::create([
                        'study_id' => $study->id,
                        'code' => substr($cCode, 0, 16),
                        'name' => substr((string) ($cRow['name'] ?? $cCode), 0, 150),
                        'attr_kind' => $attrKind,
                        'weight' => (float) ($cRow['weight'] ?? 0.1),
                        'unit_label' => isset($cRow['unit_label']) ? substr((string) $cRow['unit_label'], 0, 60) : null,
                        'input_mode' => in_array(($cRow['input_mode'] ?? ''), ['numeric_rule', 'direct_score'], true)
                            ? $cRow['input_mode']
                            : 'numeric_rule',
                        'direction_note' => $cRow['direction_note'] ?? null,
                        'sort_seq' => (int) ($cRow['sort_seq'] ?? ($cIdx + 1)),
                    ]);
                    $criteriaCount++;

                    foreach (($cRow['score_rules'] ?? []) as $ruleRow) {
                        DssScoreRule::create([
                            'criterion_id' => $criterion->id,
                            'score_val' => max(1, min(5, (int) ($ruleRow['score_val'] ?? 1))),
                            'range_label' => substr((string) ($ruleRow['range_label'] ?? '-'), 0, 120),
                            'qual_label' => substr((string) ($ruleRow['qual_label'] ?? '-'), 0, 60),
                            'min_num' => $ruleRow['min_num'] ?? null,
                            'max_num' => $ruleRow['max_num'] ?? null,
                            'min_inclusive' => (bool) ($ruleRow['min_inclusive'] ?? true),
                            'max_inclusive' => (bool) ($ruleRow['max_inclusive'] ?? true),
                        ]);
                    }

                    $criteriaByCode[$criterion->code] = $criterion;
                }

                foreach (($sRow['alternatives'] ?? []) as $aIdx => $aRow) {
                    $aCode = trim((string) ($aRow['code'] ?? 'A'.($aIdx + 1)));
                    $alternative = DssAlternative::create([
                        'study_id' => $study->id,
                        'code' => substr($aCode, 0, 16),
                        'name' => substr((string) ($aRow['name'] ?? $aCode), 0, 160),
                        'spec_summary' => isset($aRow['spec_summary']) ? substr((string) $aRow['spec_summary'], 0, 200) : null,
                        'notes' => $aRow['notes'] ?? null,
                        'sort_seq' => (int) ($aRow['sort_seq'] ?? ($aIdx + 1)),
                    ]);
                    $alternativesCount++;

                    foreach (($aRow['evaluations'] ?? []) as $evalRow) {
                        $targetCode = (string) ($evalRow['criterion_code'] ?? '');
                        $criterion = $criteriaByCode[$targetCode] ?? null;
                        if (! $criterion) {
                            continue;
                        }

                        DssEvaluation::create([
                            'alternative_id' => $alternative->id,
                            'criterion_id' => $criterion->id,
                            'raw_number' => $evalRow['raw_number'] ?? null,
                            'raw_text' => isset($evalRow['raw_text']) ? substr((string) $evalRow['raw_text'], 0, 120) : null,
                            'score_val' => max(1, min(5, (int) ($evalRow['score_val'] ?? 1))),
                            'is_manual' => (bool) ($evalRow['is_manual'] ?? false),
                        ]);
                    }
                }
            }

            if ($activeStudyId !== null && ! DssStudy::where('is_active', true)->exists()) {
                DssStudy::where('id', $activeStudyId)->update(['is_active' => true]);
            }

            return [
                'studies_imported' => $studiesCount,
                'criteria_imported' => $criteriaCount,
                'alternatives_imported' => $alternativesCount,
                'active_study_id' => $activeStudyId,
            ];
        });
    }

    /**
     * Hasilkan skrip INSERT ANSI SQL portabel (tanpa backtick MySQL) untuk dokumentasi atau pemindahan manual.
     */
    public function exportPortableSql(DssStudy $study): string
    {
        $study->loadMissing(['criteria.scoreRules', 'alternatives.evaluations.criterion']);

        $lines = [
            '-- ============================================================',
            '-- Ekspor Data Portabel SPK TOPSIS (ANSI SQL)',
            '-- Studi: '.$study->code.' - '.$study->title,
            '-- Diekspor pada: '.now()->toDateTimeString(),
            '-- Catatan: Gunakan fitur Impor JSON di menu Backup & Pulihkan Data',
            '-- untuk memindahkan seluruh studi kasus secara otomatis tanpa bentrok ID.',
            '-- ============================================================',
            '',
        ];

        $q = fn (?string $val): string => $val === null ? 'NULL' : "'".str_replace("'", "''", $val)."'";
        $n = fn ($val): string => $val === null ? 'NULL' : (string) $val;
        $b = fn (bool $val): string => $val ? '1' : '0';

        $lines[] = sprintf(
            'INSERT INTO dss_studies (id, code, title, subject_label, author_note, description, is_active) VALUES (%d, %s, %s, %s, %s, %s, %s);',
            $study->id,
            $q($study->code),
            $q($study->title),
            $q($study->subject_label),
            $q($study->author_note),
            $q($study->description),
            $b((bool) $study->is_active)
        );
        $lines[] = '';

        foreach ($study->criteria as $crit) {
            $lines[] = sprintf(
                'INSERT INTO dss_criteria (id, study_id, code, name, attr_kind, weight, unit_label, input_mode, direction_note, sort_seq) VALUES (%d, %d, %s, %s, %s, %s, %s, %s, %s, %d);',
                $crit->id,
                $study->id,
                $q($crit->code),
                $q($crit->name),
                $q($crit->attr_kind),
                number_format((float) $crit->weight, 4, '.', ''),
                $q($crit->unit_label),
                $q($crit->input_mode),
                $q($crit->direction_note),
                (int) $crit->sort_seq
            );
            foreach ($crit->scoreRules as $rule) {
                $lines[] = sprintf(
                    'INSERT INTO dss_score_rules (id, criterion_id, score_val, range_label, qual_label, min_num, max_num, min_inclusive, max_inclusive) VALUES (%d, %d, %d, %s, %s, %s, %s, %s, %s);',
                    $rule->id,
                    $crit->id,
                    (int) $rule->score_val,
                    $q($rule->range_label),
                    $q($rule->qual_label),
                    $n($rule->min_num),
                    $n($rule->max_num),
                    $b((bool) $rule->min_inclusive),
                    $b((bool) $rule->max_inclusive)
                );
            }
        }
        $lines[] = '';

        foreach ($study->alternatives as $alt) {
            $lines[] = sprintf(
                'INSERT INTO dss_alternatives (id, study_id, code, name, spec_summary, notes, sort_seq) VALUES (%d, %d, %s, %s, %s, %s, %d);',
                $alt->id,
                $study->id,
                $q($alt->code),
                $q($alt->name),
                $q($alt->spec_summary),
                $q($alt->notes),
                (int) $alt->sort_seq
            );
            foreach ($alt->evaluations as $eval) {
                $lines[] = sprintf(
                    'INSERT INTO dss_evaluations (id, alternative_id, criterion_id, raw_number, raw_text, score_val, is_manual) VALUES (%d, %d, %d, %s, %s, %d, %s);',
                    $eval->id,
                    $alt->id,
                    $eval->criterion_id,
                    $n($eval->raw_number),
                    $q($eval->raw_text),
                    (int) $eval->score_val,
                    $b((bool) $eval->is_manual)
                );
            }
        }

        return implode("\n", $lines)."\n";
    }

    /**
     * Kumpulkan status koneksi database & driver PHP untuk panel diagnostik migrasi.
     *
     * @return array<string, mixed>
     */
    public function diagnostics(): array
    {
        $connName = (string) config('database.default');
        $driver = DB::connection()->getDriverName();
        $dbName = (string) config("database.connections.{$connName}.database");
        $host = (string) config("database.connections.{$connName}.host");
        $port = (string) config("database.connections.{$connName}.port");
        $username = (string) config("database.connections.{$connName}.username");

        $serverVersion = 'Tidak terhubung';
        $connected = false;
        try {
            $pdo = DB::connection()->getPdo();
            $connected = true;
            $serverVersion = (string) $pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);
        } catch (Throwable $e) {
            $serverVersion = $e->getMessage();
        }

        $tablesReady = Schema::hasTable('dss_studies')
            && Schema::hasTable('dss_criteria')
            && Schema::hasTable('dss_score_rules')
            && Schema::hasTable('dss_alternatives')
            && Schema::hasTable('dss_evaluations');

        return [
            'connection_name' => $connName,
            'driver' => $driver,
            'host' => $host,
            'port' => $port,
            'database' => $dbName,
            'username' => $username,
            'connected' => $connected,
            'server_version' => $serverVersion,
            'php_version' => PHP_VERSION,
            'tables_ready' => $tablesReady,
            'extensions' => [
                'pdo_mysql' => extension_loaded('pdo_mysql'),
                'pdo_pgsql' => extension_loaded('pdo_pgsql'),
                'pgsql' => extension_loaded('pgsql'),
                'oci8' => extension_loaded('oci8'),
                'pdo_sqlite' => extension_loaded('pdo_sqlite'),
            ],
            'counts' => $tablesReady ? [
                'studies' => DssStudy::count(),
                'criteria' => DssCriterion::count(),
                'score_rules' => DssScoreRule::count(),
                'alternatives' => DssAlternative::count(),
                'evaluations' => DssEvaluation::count(),
            ] : [],
        ];
    }
}
