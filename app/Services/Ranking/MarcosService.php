<?php

namespace App\Services\Ranking;

use App\Contracts\RankingMethod;

class MarcosService implements RankingMethod
{
    public function calculate(array $matrix, array $weights, array $types): array
    {
        $m = count($matrix); // jumlah alternatif
        if ($m == 0) return [];
        $n = count($matrix[0]); // jumlah kriteria

        if (empty($types)) {
            $types = array_fill(0, $n, 'benefit');
        }

        // 1. Penentuan AI (Ideal) dan AAI (Anti-Ideal)
        $AI  = [];
        $AAI = [];
        for ($j = 0; $j < $n; $j++) {
            $column = array_column($matrix, $j);
            if (strtolower($types[$j]) === 'cost') {
                $AI[$j]  = min($column); // Cost: AI = min
                $AAI[$j] = max($column); // Cost: AAI = max
            } else {
                $AI[$j]  = max($column); // Benefit: AI = max
                $AAI[$j] = min($column); // Benefit: AAI = min
            }
        }

        // 2. Normalisasi Data
        // Benefit : n_ij = x_ij / AI_j
        // Cost    : n_ij = AI_j / x_ij
        $norm = [];
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $x_ij = $matrix[$i][$j];
                if (strtolower($types[$j]) === 'cost') {
                    $norm[$i][$j] = $x_ij == 0 ? 0 : $AI[$j] / $x_ij;
                } else {
                    $norm[$i][$j] = $AI[$j] == 0 ? 0 : $x_ij / $AI[$j];
                }
            }
        }

        // Normalisasi untuk AI dan AAI
        // AI  : n_ij = 1 (selalu), sehingga S_ai = Σ w_j = jumlah bobot
        // AAI : n_ij = AAI_j / AI_j (benefit) atau AI_j / AAI_j (cost)
        $norm_AAI = [];
        for ($j = 0; $j < $n; $j++) {
            if (strtolower($types[$j]) === 'cost') {
                $norm_AAI[$j] = $AAI[$j] == 0 ? 0 : $AI[$j] / $AAI[$j];
            } else {
                $norm_AAI[$j] = $AI[$j] == 0 ? 0 : $AAI[$j] / $AI[$j];
            }
        }

        // 3. Matriks Normalisasi Terbobot dan S_i
        // v_ij = w_j * n_ij
        // S_i  = Σ v_ij
        $S = [];
        for ($i = 0; $i < $m; $i++) {
            $sum = 0;
            for ($j = 0; $j < $n; $j++) {
                $sum += $weights[$j] * $norm[$i][$j];
            }
            $S[$i] = $sum;
        }

        // S untuk AI dan AAI
        $S_ai  = array_sum($weights); // S_ai = Σ w_j (karena n_ij = 1 untuk semua j)
        $S_aai = 0;
        for ($j = 0; $j < $n; $j++) {
            $S_aai += $weights[$j] * $norm_AAI[$j];
        }

        // 4. Perhitungan Ki- dan Ki+
        // K_i⁻ = S_i / S_aai
        // K_i⁺ = S_i / S_ai
        $scores = [];
        for ($i = 0; $i < $m; $i++) {
            $Ki_minus = $S_aai == 0 ? 0 : $S[$i] / $S_aai;
            $Ki_plus  = $S_ai  == 0 ? 0 : $S[$i] / $S_ai;

            // 5. Perhitungan f(Ki+) dan f(Ki-)
            $sum_K = $Ki_plus + $Ki_minus;

            $f_Ki_plus  = $sum_K == 0 ? 0 : $Ki_plus  / $sum_K;
            $f_Ki_minus = $sum_K == 0 ? 0 : $Ki_minus / $sum_K;

            // 6. Perhitungan f(Ki) — utilitas akhir
            // f(Ki) = (Ki+ + Ki-) / (1 + (1 - f(Ki+))/f(Ki+) + (1 - f(Ki-))/f(Ki-))
            $denominator = 1;
            if ($f_Ki_plus  > 0) $denominator += (1 - $f_Ki_plus)  / $f_Ki_plus;
            if ($f_Ki_minus > 0) $denominator += (1 - $f_Ki_minus) / $f_Ki_minus;

            $scores[$i] = $denominator == 0 ? 0 : $sum_K / $denominator;
        }

        return $scores;
    }
}
