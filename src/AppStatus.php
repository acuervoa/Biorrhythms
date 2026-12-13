<?php

declare(strict_types=1);

namespace Biorrhythms;

/** Contrato común GET /status (PERS-Lab v1). Sin estado en servidor: solo se comprueba el modelo. */
class AppStatus
{
    /** @return array{status: string, checks: list<array<string, string>>, ts: string} */
    public static function build(\DateTimeImmutable $now, ?callable $reading = null): array
    {
        // Fecha sintética: ejercita el cálculo completo sin datos de nadie.
        $reading ??= static function () use ($now): array {
            $today = $now->setTime(0, 0);
            $birth = $today->modify('-1000 days');

            return DailyReading::forDate($birth, $today, Timeline::window(new Biorrhythms(), $birth, $today, 6));
        };

        try {
            $reading();
            [$state, $detail] = ['OK', 'available'];
        } catch (\Throwable) {
            [$state, $detail] = ['CRITICAL', 'unavailable'];
        }

        return [
            'status' => $state,
            'checks' => [['name' => 'model', 'status' => $state, 'detail' => $detail]],
            'ts' => $now->format(\DateTimeInterface::ATOM),
        ];
    }
}
