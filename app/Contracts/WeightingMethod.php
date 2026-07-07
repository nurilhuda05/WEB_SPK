<?php

namespace App\Contracts;

interface WeightingMethod
{
    /**
     * Calculate the weights for the given decision matrix.
     *
     * @param array $matrix The decision matrix (alternatives x criteria).
     * @param array $types The types of each criteria ('cost' or 'benefit').
     * @return array The calculated weights.
     */
    public function calculate(array $matrix, array $types = []): array;
}
