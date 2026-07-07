<?php

namespace App\Services;

use App\Contracts\WeightingMethod;
use App\Services\Weighting\EntropyService;
use App\Services\Weighting\MerecService;

class WeightingFactory
{
    private array $map = [
        'entropy' => EntropyService::class,
        'merec'   => MerecService::class,
    ];

    /**
     * Create an instance of the requested weighting method.
     *
     * @param string $method
     * @return WeightingMethod
     * @throws \Exception
     */
    public function make(string $method): WeightingMethod
    {
        if (!array_key_exists($method, $this->map)) {
            throw new \Exception("Metode pembobotan '{$method}' tidak ditemukan.");
        }

        return app($this->map[$method]);
    }
}
