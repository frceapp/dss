<?php

namespace App\Services;

use App\Models\DssAlternative;
use App\Models\DssCriterion;
use App\Models\DssStudy;

class TopsisService
{
    /**
     * Hitung lengkap 7 langkah metode TOPSIS untuk studi aktif.
     *
     * @return array<string, mixed>
     */
    public function calculate(DssStudy $study): array
    {
        $study->loadMissing([
            'criteria.scoreRules',
            'alternatives.evaluations',
        ]);

        $criteria = $study->criteria->sortBy(['sort_seq', 'id'])->values();
        $alternatives = $study->alternatives->sortBy(['sort_seq', 'id'])->values();

        $totalWeight = round((float) $criteria->sum('weight'), 6);
        $weightDiff = round(1.0 - $totalWeight, 4);
        $weightValid = $criteria->isNotEmpty() && abs($totalWeight - 1.0) <= 0.0001;

        // Indeks cepat evaluasi: [alternative_id][criterion_id] => DssEvaluation
        $evalLookup = [];
        foreach ($alternatives as $alt) {
            $evalLookup[$alt->id] = [];
            foreach ($alt->evaluations as $eval) {
                $evalLookup[$alt->id][$eval->criterion_id] = $eval;
            }
        }

        // Langkah 1: Matriks Keputusan (X) & deteksi nilai kosong
        $matrixX = [];
        $missingPairs = 0;

        foreach ($alternatives as $alt) {
            $matrixX[$alt->id] = [];
            foreach ($criteria as $crit) {
                $eval = $evalLookup[$alt->id][$crit->id] ?? null;
                $isMissing = $eval === null;
                if ($isMissing) {
                    $missingPairs++;
                }

                $score = $eval ? (int) $eval->score_val : 0;
                $matrixX[$alt->id][$crit->id] = [
                    'score' => $score,
                    'raw_number' => $eval?->raw_number,
                    'raw_text' => $eval?->raw_text,
                    'is_manual' => (bool) ($eval?->is_manual ?? false),
                    'missing' => $isMissing,
                ];
            }
        }

        // Langkah 2: Kuadrat Elemen (Xij^2) dan Pembagi Normalisasi sqrt(sum(Xij^2))
        $squaredX = [];
        $denominators = [];

        foreach ($criteria as $crit) {
            $sumSquares = 0.0;
            foreach ($alternatives as $alt) {
                $x = (float) ($matrixX[$alt->id][$crit->id]['score'] ?? 0);
                $sq = $x * $x;
                $squaredX[$alt->id][$crit->id] = $sq;
                $sumSquares += $sq;
            }
            $divisor = $sumSquares > 0.0 ? sqrt($sumSquares) : 0.0;
            $denominators[$crit->id] = [
                'sum_squares' => $sumSquares,
                'divisor' => $divisor,
            ];
        }

        // Langkah 3: Matriks Ternormalisasi (R) -> Rij = Xij / sqrt(sum(Xij^2))
        $matrixR = [];
        foreach ($alternatives as $alt) {
            $matrixR[$alt->id] = [];
            foreach ($criteria as $crit) {
                $x = (float) ($matrixX[$alt->id][$crit->id]['score'] ?? 0);
                $div = $denominators[$crit->id]['divisor'];
                $matrixR[$alt->id][$crit->id] = $div > 0.0 ? ($x / $div) : 0.0;
            }
        }

        // Langkah 4: Matriks Ternormalisasi Terbobot (Y) -> Yij = Wj * Rij
        $matrixY = [];
        foreach ($alternatives as $alt) {
            $matrixY[$alt->id] = [];
            foreach ($criteria as $crit) {
                $r = $matrixR[$alt->id][$crit->id];
                $matrixY[$alt->id][$crit->id] = (float) $crit->weight * $r;
            }
        }

        // Langkah 5: Solusi Ideal Positif (A+) dan Solusi Ideal Negatif (A-)
        $idealPlus = [];
        $idealMinus = [];

        foreach ($criteria as $crit) {
            $colValues = [];
            foreach ($alternatives as $alt) {
                $colValues[] = $matrixY[$alt->id][$crit->id];
            }

            if (empty($colValues)) {
                $idealPlus[$crit->id] = 0.0;
                $idealMinus[$crit->id] = 0.0;
                continue;
            }

            $maxVal = max($colValues);
            $minVal = min($colValues);

            if ($crit->isCost()) {
                // Cost: semakin kecil semakin baik -> A+ = MIN(y), A- = MAX(y)
                $idealPlus[$crit->id] = $minVal;
                $idealMinus[$crit->id] = $maxVal;
            } else {
                // Benefit: semakin besar semakin baik -> A+ = MAX(y), A- = MIN(y)
                $idealPlus[$crit->id] = $maxVal;
                $idealMinus[$crit->id] = $minVal;
            }
        }

        // Langkah 6: Jarak ke Solusi Ideal Positif (Di+) dan Negatif (Di-)
        $distances = [];
        foreach ($alternatives as $alt) {
            $plusTerms = [];
            $minusTerms = [];
            $sumPlusSq = 0.0;
            $sumMinusSq = 0.0;

            foreach ($criteria as $crit) {
                $y = $matrixY[$alt->id][$crit->id];
                $dPlusDiff = $y - $idealPlus[$crit->id];
                $dMinusDiff = $y - $idealMinus[$crit->id];

                $pSq = $dPlusDiff * $dPlusDiff;
                $mSq = $dMinusDiff * $dMinusDiff;

                $plusTerms[$crit->id] = $pSq;
                $minusTerms[$crit->id] = $mSq;

                $sumPlusSq += $pSq;
                $sumMinusSq += $mSq;
            }

            $distances[$alt->id] = [
                'plus_terms' => $plusTerms,
                'plus_sum_sq' => $sumPlusSq,
                'd_plus' => sqrt($sumPlusSq),
                'minus_terms' => $minusTerms,
                'minus_sum_sq' => $sumMinusSq,
                'd_minus' => sqrt($sumMinusSq),
            ];
        }

        // Langkah 7: Nilai Preferensi (Vi = Di- / (Di- + Di+)) & Perangkingan
        $unsortedResults = [];
        foreach ($alternatives as $alt) {
            $dPlus = $distances[$alt->id]['d_plus'];
            $dMinus = $distances[$alt->id]['d_minus'];
            $denom = $dMinus + $dPlus;
            $vi = $denom > 0.0 ? ($dMinus / $denom) : 0.0;

            $unsortedResults[] = [
                'alternative' => $alt,
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'd_sum' => $denom,
                'vi' => $vi,
                'percentage' => $vi * 100.0,
                'scores' => $matrixX[$alt->id],
            ];
        }

        usort($unsortedResults, function (array $a, array $b): int {
            $cmp = $b['vi'] <=> $a['vi'];
            if ($cmp !== 0) {
                return $cmp;
            }
            $seqCmp = $a['alternative']->sort_seq <=> $b['alternative']->sort_seq;
            if ($seqCmp !== 0) {
                return $seqCmp;
            }

            return $a['alternative']->id <=> $b['alternative']->id;
        });

        $ranking = [];
        foreach ($unsortedResults as $index => $row) {
            $rank = $index + 1;
            $row['rank'] = $rank;
            $row['is_winner'] = $rank === 1 && $alternatives->isNotEmpty() && $criteria->isNotEmpty();
            $row['status_label'] = $rank === 1 ? 'REKOMENDASI TERBAIK' : "Alternatif Peringkat {$rank}";
            $ranking[] = $row;
        }

        $winner = $ranking[0] ?? null;
        $runnerUp = $ranking[1] ?? null;

        $conclusion = $this->buildConclusion($study, $criteria->count(), $alternatives->count(), $winner, $runnerUp, $weightValid, $missingPairs);

        return [
            'study' => $study,
            'criteria' => $criteria,
            'alternatives' => $alternatives,
            'total_weight' => $totalWeight,
            'weight_percent' => round($totalWeight * 100, 2),
            'weight_diff' => $weightDiff,
            'weight_valid' => $weightValid,
            'missing_pairs' => $missingPairs,
            'matrix_x' => $matrixX,
            'squared_x' => $squaredX,
            'denominators' => $denominators,
            'matrix_r' => $matrixR,
            'matrix_y' => $matrixY,
            'ideal_plus' => $idealPlus,
            'ideal_minus' => $idealMinus,
            'distances' => $distances,
            'ranking' => $ranking,
            'winner' => $winner,
            'runner_up' => $runnerUp,
            'conclusion' => $conclusion,
            'has_ready_data' => $criteria->isNotEmpty() && $alternatives->isNotEmpty(),
        ];
    }

    /**
     * Resolve score (1-5) for a criterion from numeric raw input or manual fallback.
     *
     * @return array{score: int, rule_label: ?string}
     */
    public function resolveScore(DssCriterion $criterion, ?float $rawNumber, ?int $manualScore = null, bool $forceManual = false): array
    {
        if ($forceManual && $manualScore !== null) {
            $clamped = max(1, min(5, $manualScore));
            $rule = $criterion->scoreRules->firstWhere('score_val', $clamped);

            return [
                'score' => $clamped,
                'rule_label' => $rule?->qual_label,
            ];
        }

        if ($criterion->input_mode === 'numeric_rule' && $rawNumber !== null) {
            $matched = $criterion->matchScoreRule($rawNumber);
            if ($matched !== null) {
                return [
                    'score' => $matched->score_val,
                    'rule_label' => $matched->qual_label,
                ];
            }
        }

        $fallback = max(1, min(5, $manualScore ?? 3));
        $rule = $criterion->scoreRules->firstWhere('score_val', $fallback);

        return [
            'score' => $fallback,
            'rule_label' => $rule?->qual_label,
        ];
    }

    private function buildConclusion(
        DssStudy $study,
        int $criteriaCount,
        int $altCount,
        ?array $winner,
        ?array $runnerUp,
        bool $weightValid,
        int $missingPairs
    ): string {
        if ($criteriaCount === 0 || $altCount === 0) {
            return 'Tambahkan minimal satu kriteria dan satu alternatif untuk melihat hasil perhitungan dan peringkat TOPSIS.';
        }

        if ($winner === null) {
            return 'Belum ada alternatif yang dapat diperingkatkan.';
        }

        /** @var DssAlternative $winAlt */
        $winAlt = $winner['alternative'];
        $viText = number_format($winner['vi'], 4, '.', '');
        $pctText = number_format($winner['percentage'], 2, '.', '');

        $text = sprintf(
            'Berdasarkan perhitungan TOPSIS terhadap %d %s dan %d kriteria, rekomendasi terbaik (Peringkat 1) adalah %s (%s) dengan nilai preferensi Vi = %s (%s%%)',
            $altCount,
            $study->subject_label ?: 'alternatif',
            $criteriaCount,
            $winAlt->name,
            $winAlt->code,
            $viText,
            $pctText
        );

        if ($runnerUp !== null) {
            /** @var DssAlternative $secondAlt */
            $secondAlt = $runnerUp['alternative'];
            $text .= sprintf(
                ', diikuti oleh %s (%s) dengan Vi = %s.',
                $secondAlt->name,
                $secondAlt->code,
                number_format($runnerUp['vi'], 4, '.', '')
            );
        } else {
            $text .= '.';
        }

        if (! $weightValid) {
            $text .= ' Perhatian: Total bobot kriteria saat ini belum tepat 1.00 (100%); sesuaikan bobot pada menu Kriteria agar hasil sesuai kaidah TOPSIS.';
        }

        if ($missingPairs > 0) {
            $text .= sprintf(' Terdapat %d sel penilaian yang belum dilengkapi.', $missingPairs);
        }

        return $text;
    }
}
