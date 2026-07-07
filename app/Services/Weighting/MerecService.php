<?php

namespace App\Services\Weighting;

use App\Contracts\WeightingMethod;

class MerecService implements WeightingMethod
{
    public function calculate(array $matrix, array $types = []): array
    {
        $m = count($matrix); // jumlah alternatif
        if ($m == 0) return [];
        $n = count($matrix[0]); // jumlah kriteria

        if (empty($types)) {
            $types = array_fill(0, $n, 'benefit');
        }

        // Cari min dan max tiap kriteria
        $min_x = [];
        $max_x = [];
        for ($j = 0; $j < $n; $j++) {
            $column    = array_column($matrix, $j);
            $min_x[$j] = min($column);
            $max_x[$j] = max($column);
        }

        // 1. Normalisasi (n_ij)
        // Benefit : n_ij = min x_j / x_ij
        // Cost    : n_ij = x_ij / max x_j
        $norm = [];
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $x_ij = $matrix[$i][$j];
                if (strtolower($types[$j]) === 'cost') {
                    $norm[$i][$j] = $max_x[$j] == 0 ? 0 : $x_ij / $max_x[$j];
                } else {
                    $norm[$i][$j] = $x_ij == 0 ? 0 : $min_x[$j] / $x_ij;
                }
            }
        }

        // 2. Perhitungan Nilai Awal Performa (S_i)
        // S_i = ln(1 + (1/n) * Σ|ln(n_ij)|)
        $S = [];
        for ($i = 0; $i < $m; $i++) {
            $sum = 0;
            for ($j = 0; $j < $n; $j++) {
                $val = $norm[$i][$j];
                if ($val > 0) {
                    $sum += abs(log($val));
                }
            }
            $S[$i] = log(1 + (1 / $n) * $sum);
        }

        // 3. Perhitungan Performa Alternatif tanpa kriteria-j (S'_ij)
        // S'_ij = ln(1 + (1/n) * Σ_{k≠j}|ln(n_ik)|)
        // n (penyebut) tetap menggunakan jumlah kriteria awal
        $S_prime = [];
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $sum = 0;
                for ($k = 0; $k < $n; $k++) {
                    if ($k === $j) continue; // hilangkan kriteria-j
                    $val = $norm[$i][$k];
                    if ($val > 0) {
                        $sum += abs(log($val));
                    }
                }
                $S_prime[$i][$j] = log(1 + (1 / $n) * $sum);
            }
        }

        // 4. Perhitungan Jumlah Deviasi Absolut (E_j)
        // E_j = Σ_i |S'_ij - S_i|
        $E = [];
        for ($j = 0; $j < $n; $j++) {
            $sum = 0;
            for ($i = 0; $i < $m; $i++) {
                $sum += abs($S_prime[$i][$j] - $S[$i]);
            }
            $E[$j] = $sum;
        }

        // 5. Perhitungan Bobot Akhir Kriteria (w_j)
        // w_j = E_j / Σ_k E_k
        $sum_E   = array_sum($E);
        $weights = [];
        for ($j = 0; $j < $n; $j++) {
            $weights[$j] = $sum_E == 0 ? 0 : $E[$j] / $sum_E;
        }

        return $weights;
    }
}
