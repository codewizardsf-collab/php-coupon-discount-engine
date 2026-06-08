<?php

declare(strict_types=1);

final class DiscountRule
{
    public function __construct(
        public readonly string $code,
        public readonly string $type,
        public readonly float $value,
        public readonly float $minimumSubtotal = 0.0
    ) {
    }
}

final class DiscountEngine
{
    /**
     * @param DiscountRule[] $rules
     */
    public function apply(float $subtotal, array $rules): array
    {
        $discounts = [];
        $runningSubtotal = $subtotal;

        foreach ($rules as $rule) {
            if ($runningSubtotal < $rule->minimumSubtotal) {
                continue;
            }

            $amount = match ($rule->type) {
                'percent' => round($runningSubtotal * ($rule->value / 100), 2),
                'fixed' => min($runningSubtotal, round($rule->value, 2)),
                default => throw new InvalidArgumentException("Unknown discount type {$rule->type}")
            };

            $runningSubtotal = round($runningSubtotal - $amount, 2);
            $discounts[] = [
                'code' => $rule->code,
                'amount' => $amount,
                'remainingSubtotal' => $runningSubtotal,
            ];
        }

        return [
            'subtotal' => round($subtotal, 2),
            'discounts' => $discounts,
            'total' => max(0, $runningSubtotal),
        ];
    }
}
