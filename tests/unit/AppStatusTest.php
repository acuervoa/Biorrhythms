<?php

declare(strict_types=1);

use Biorrhythms\AppStatus;
use PHPUnit\Framework\TestCase;

/** Contrato común GET /status (PERS-Lab v1). */
class AppStatusTest extends TestCase
{
    public function testOkWhenTheModelProducesAReading(): void
    {
        $status = AppStatus::build(new DateTimeImmutable('2026-12-13T10:00:00+00:00'));

        self::assertSame('OK', $status['status']);
        self::assertSame([['name' => 'model', 'status' => 'OK', 'detail' => 'available']], $status['checks']);
        self::assertSame('2026-12-13T10:00:00+00:00', $status['ts']);
    }

    public function testCriticalWithoutLeakingTheError(): void
    {
        $status = AppStatus::build(
            new DateTimeImmutable('2026-12-13T10:00:00+00:00'),
            static function (): array {
                throw new RuntimeException('/app/src/secreto.php');
            }
        );

        self::assertSame('CRITICAL', $status['status']);
        self::assertSame('unavailable', $status['checks'][0]['detail']);
        self::assertStringNotContainsString('secreto', (string) json_encode($status));
    }
}
