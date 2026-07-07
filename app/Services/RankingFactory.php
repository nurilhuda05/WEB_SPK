<?php

namespace App\Services;

use App\Contracts\RankingMethod;
use App\Services\Ranking\SmartService;
use App\Services\Ranking\MarcosService;

class RankingFactory
{
    private array $map = [
        'smart'  => SmartService::class,
        'marcos' => MarcosService::class,
    ];

    /**
     * Create an instance of the requested ranking method.
     *
     * @param string $method
     * @return RankingMethod
     * @throws \Exception
     */
    public function make(string $method): RankingMethod
    {
        if (!array_key_exists($method, $this->map)) {
            throw new \Exception("Metode perankingan '{$method}' tidak ditemukan.");
        }

        return app($this->map[$method]);
    }
}
