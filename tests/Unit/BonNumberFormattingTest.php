<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class BonNumberFormattingTest extends TestCase
{
    public function test_bc_numbers_do_not_get_a_zero_before_the_prefix(): void
    {
        self::assertSame('BC0001', formaterUnNumeroDeBon('BC0001'));
        self::assertSame('BC0001', formaterUnNumeroDeBon('0BC0001'));
        self::assertSame('BC0001A', formaterUnNumeroDeBon('0BC0001A'));
    }

    public function test_legacy_numeric_bon_numbers_keep_their_padding(): void
    {
        self::assertSame('0000123', formaterUnNumeroDeBon('123'));
    }
}
