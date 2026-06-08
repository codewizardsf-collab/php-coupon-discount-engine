<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/DiscountEngine.php';

$engine = new DiscountEngine();
$result = $engine->apply(200.00, [
    new DiscountRule('WELCOME10', 'percent', 10, 100),
    new DiscountRule('VIP25', 'fixed', 25, 150),
]);

assertSameFloat(20.00, $result['discounts'][0]['amount'], 'first discount should be 10 percent');
assertSameFloat(25.00, $result['discounts'][1]['amount'], 'second discount should apply after first');
assertSameFloat(155.00, $result['total'], 'total should subtract stacked discounts');

echo "PASS discount engine\n";

function assertSameFloat(float $expected, float $actual, string $message): void
{
    if (abs($expected - $actual) > 0.0001) {
        throw new RuntimeException($message . " Expected {$expected}, got {$actual}");
    }
}
