<?php
require __DIR__ . '/../../vendor/autoload.php';

use App\Currency;
use App\RatesClient;

header('Content-Type: application/json');

$euros = (float) ($_GET['euros'] ?? 1);
$currency = $_GET['currency'] ?? 'USD';

try {
    $raw = (new RatesClient())->get();
    echo json_encode(['result' => Currency::convert($euros, $currency, $raw), 'currency' => $currency]);
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}
