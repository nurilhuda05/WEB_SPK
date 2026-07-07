<?php

namespace App\Services\Weighting;

use App\Contracts\WeightingMethod;

class EntropyService implements WeightingMethod
{
    public function calculate(array $matrix, array $types = []): array
    {
        $m = count($matrix); // jumlah alternatif
        if ($m == 0) return [];
        $n = count($matrix[0]); // jumlah kriteria

        if (empty($types)) {
            // Default ke benefit jika tidak ada type yang dilempar
            $types = array_fill(0, $n, 'benefit');
        }

        // 1. Normalisasi Matrik Entropy (r_ij)
        $normalized_r = [];
        
        // Cari min dan max untuk tiap kriteria
        $min_x = [];
        $max_x = [];
        for ($j = 0; $j < $n; $j++) {
            $column = array_column($matrix, $j);
            $min_x[$j] = min($column);
            $max_x[$j] = max($column);
        }
        
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $x_ij = $matrix[$i][$j];
                if (strtolower($types[$j]) === 'cost') {
                    $normalized_r[$i][$j] = $x_ij == 0 ? 0 : $min_x[$j] / $x_ij;
                } else {
                    $normalized_r[$i][$j] = $max_x[$j] == 0 ? 0 : $x_ij / $max_x[$j];
                }
            }
        }

        // 2. Perhitungan Nilai Matriks Kriteria (a_ij)
        $a_matrix = [];
        $columnSums_k = [];

        // Total nilai normalisasi pada kriteria
        for ($j = 0; $j < $n; $j++) {
            $sum = 0;
            for ($i = 0; $i < $m; $i++) {
                $sum += $normalized_r[$i][$j];
            }
            $columnSums_k[$j] = $sum;
        }

        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $k_ij = $normalized_r[$i][$j];
                $a_matrix[$i][$j] = $columnSums_k[$j] == 0 ? 0 : $k_ij / $columnSums_k[$j];
            }
        }

        // 3. Perhitungan Nilai Entropy (E_j)
        $e = [];
        $k_constant = $m > 1 ? -1 / log($m) : 0; // Guard against log(1) == 0 or m=1

        for ($j = 0; $j < $n; $j++) {
            $sum_e = 0;
            for ($i = 0; $i < $m; $i++) {
                $a_ij = $a_matrix[$i][$j];
                if ($a_ij > 0) {
                    $sum_e += $a_ij * log($a_ij);
                }
            }
            $e[$j] = $k_constant * $sum_e;
        }

        // 4. Perhitungan Nilai Dispersi (D_j)
        $d = [];
        for ($j = 0; $j < $n; $j++) {
            $d[$j] = 1 - $e[$j];
        }

        // 5. Perhitungan Bobot Entropy Weight (W_j)
        $sum_D = array_sum($d);
        $weights = [];
        for ($j = 0; $j < $n; $j++) {
            $weights[$j] = $sum_D == 0 ? 0 : $d[$j] / $sum_D;
        }

        return $weights;
    }
}