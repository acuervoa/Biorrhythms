<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

echo json_encode(\Biorrhythms\AppStatus::build(new DateTimeImmutable('now', new DateTimeZone('UTC'))));
