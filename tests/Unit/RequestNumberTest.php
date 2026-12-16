<?php

namespace Tests\Unit;

use App\Support\RequestNumber;
use OverflowException;
use PHPUnit\Framework\TestCase;

class RequestNumberTest extends TestCase
{
    public function test_generates_persistent_three_digit_sequence_with_current_year(): void
    {
        self::assertSame(
            'HOS0102026',
            RequestNumber::next('HO', ['HOS0092025', 'HO/00000099'], '2026')
        );
    }

    public function test_uses_confirmed_prefixes_and_recognizes_legacy_identifiers(): void
    {
        self::assertSame('RADIO', RequestNumber::prefixForRadical('RAD'));
        self::assertSame('MO', RequestNumber::radicalFromNumber('MEO0012026'));
        self::assertSame('RAD', RequestNumber::radicalFromNumber('RAD/00000001'));
        self::assertTrue(RequestNumber::isRequestNumber('HOS0012026'));
        self::assertTrue(RequestNumber::isRequestNumber('HO/00000001'));
        self::assertFalse(RequestNumber::isRequestNumber('BC0001'));
    }

    public function test_splits_and_reassembles_new_and_legacy_route_numbers(): void
    {
        $newParts = RequestNumber::routeParts('OPTIQ0012026');
        $legacyParts = RequestNumber::routeParts('OP/00000001');

        self::assertSame('OPTIQ0012026', RequestNumber::fromRouteParts($newParts['radical'], $newParts['numero']));
        self::assertSame('OP/00000001', RequestNumber::fromRouteParts($legacyParts['radical'], $legacyParts['numero']));
    }

    public function test_does_not_wrap_the_three_digit_sequence(): void
    {
        $this->expectException(OverflowException::class);
        RequestNumber::next('HO', ['HOS9992026'], '2026');
    }
}
