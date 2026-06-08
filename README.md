# PHP Coupon Discount Engine

A composable PHP discount engine for applying percent and fixed promotions with eligibility thresholds and audit-friendly discount explanations.

## Stack

PHP 8, pricing rules, ecommerce discounts

## Problem

Promotion logic often becomes unmaintainable when every campaign is implemented as nested conditionals. This project keeps pricing rules explicit and testable.

## Architecture

- DiscountRule defines code, type, value, and minimum subtotal.
- DiscountEngine applies rules in order and returns detailed discount breakdowns.
- The test script verifies stacked discount behavior.

## Implemented Production Readiness

- CI executes the PHP discount test script.
- Unknown discount types fail fast.
- Discount results include remaining subtotal after each rule.

## Run And Test

```powershell
php tests\DiscountEngineTest.php
```

## Quality Gates

- Project-specific GitHub Actions workflow included under .github/workflows/ci.yml.
- Generated build outputs and dependency folders are excluded through .gitignore.
- Tests and validation commands are intentionally small enough to run during code review.

## Production Extension Points

- Add database-backed promotion configuration.
- Add customer and SKU eligibility rules.
- Expose engine through checkout pricing APIs.

## Repository Hygiene

This repository contains original portfolio code only. It does not include employer source code, private resumes, generated binaries, local credentials, or large media files.

