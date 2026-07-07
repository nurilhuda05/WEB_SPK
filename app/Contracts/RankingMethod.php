<?php

namespace App\Contracts;

interface RankingMethod
{
    /**
     * Calculate the final scores for each alternative.
     *
     * @param array $matrix The decision matrix (alternatives x criteria).
     * @param array $weights The weights of each criteria.
     * @param array $types The types of each criteria ('cost' or 'benefit').
     * @return array The calculated scores for each alternative.
     */
    public function calculate(array $matrix, array $weights, array $types): array;
}
