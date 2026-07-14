<?php

declare(strict_types=1);

namespace App\Core\Ports;

interface AIEnginePort
{
    /**
     * Menganalisis keluhan keluhan pasien.
     *
     * @param string $message
     * @param array $context Konteks klinis pasien (alergi, BMI, umur, dll.)
     * @return array|null
     */
    public function analyze(string $message, array $context = []): ?array;
}
