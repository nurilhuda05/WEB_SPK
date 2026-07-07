<?php

namespace App\Services\Ranking;

use App\Contracts\RankingMethod;

class SmartService implements RankingMethod
{
    public function calculate(array $matrix, array $weights, array $types): array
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
            $column = array_column($matrix, $j);
            $min_x[$j] = min($column);
            $max_x[$j] = max($column);
        }

        // 1. Perhitungan Nilai Utility (u_i)
        $utility = [];
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $x_ij   = $matrix[$i][$j];
                $max_xj = $max_x[$j];
                $min_xj = $min_x[$j];
                $range  = $max_xj - $min_xj;

                if ($range == 0) {
                    // Semua nilai sama → utility = 1
                    $utility[$i][$j] = 1;
                } elseif (strtolower($types[$j]) === 'cost') {
                    // Cost: u_i(a_i) = (max x_ij - x_ij) / (max x_ij - min x_ij)
                    $utility[$i][$j] = ($max_xj - $x_ij) / $range;
                } else {
                    // Benefit: u_i(a_i) = (x_ij - min x_ij) / (max x_ij - min x_ij)
                    $utility[$i][$j] = ($x_ij - $min_xj) / $range;
                }
            }
        }

        // 2. Perhitungan Nilai Akhir SMART
        // u(a_i) = Σ(j=1..n) w_j * u_i(a_i)
        $scores = [];
        for ($i = 0; $i < $m; $i++) {
            $total = 0;
            for ($j = 0; $j < $n; $j++) {
                $total += $weights[$j] * $utility[$i][$j];
            }
            $scores[$i] = $total;
        }

        return $scores;
    }
}