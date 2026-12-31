<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\NagerClient;

header('Content-Type: application/json');

$country = $_GET['country'] ?? 'BA';
$year = filter_var($_GET['year'] ?? date('Y'), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 2000, 'max_range' => 2100],
]);

if (!is_string($country) || !preg_match('/^[A-Za-z]{2}$/', $country) || $year === false) {
    http_response_code(400);
    echo json_encode(['error' => 'Use a two-letter country code and a year from 2000 to 2100.']);
    exit;
}

$country = strtoupper($country);

try {
    $holidays = Holidays::summarize((new NagerClient())->fetchHolidays($year, $country));
} catch (RuntimeException $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

echo json_encode([
    'country' => $country,
    'year' => $year,
    'next' => Holidays::next($holidays, date('Y-m-d')),
    'holidays' => $holidays,
]);
