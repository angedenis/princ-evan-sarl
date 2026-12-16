<?php

namespace App\Support;

use InvalidArgumentException;
use OverflowException;

final class RequestNumber
{
    private const LEGACY_ONLY_PREFIXES = ['ARM', 'FM'];

    private const PREFIXES = [
        'HO' => 'HOS',
        'MA' => 'MAT',
        'OP' => 'OPTIQ',
        'CH' => 'CHIR',
        'MO' => 'MEO',
        'SI' => 'SOIN',
        'RE' => 'REED',
        'SD' => 'DENT',
        'ANA' => 'ANA',
        'RAD' => 'RADIO',
    ];

    public static function prefixForRadical(string $radical): string
    {
        $radical = self::radicalFromNumber($radical);

        return self::PREFIXES[$radical] ?? strtoupper($radical);
    }

    public static function radicalFromNumber(string $value): string
    {
        $value = strtoupper(trim($value));

        foreach (self::PREFIXES as $radical => $prefix) {
            if (
                $value === $prefix
                || preg_match('/^' . preg_quote($prefix, '/') . '\d{7}$/D', $value)
            ) {
                return $radical;
            }
        }

        return explode('/', $value, 2)[0];
    }

    public static function routeParts(string $value): array
    {
        $value = strtoupper(trim($value));

        foreach (self::PREFIXES as $prefix) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '(\d{7})$/D', $value, $matches)) {
                return ['radical' => $prefix, 'numero' => $matches[1]];
            }
        }

        if (strpos($value, '/') !== false) {
            [$radical, $numero] = explode('/', $value, 2);

            return ['radical' => $radical, 'numero' => $numero];
        }

        return ['radical' => $value, 'numero' => ''];
    }

    public static function isRequestNumber(string $value): bool
    {
        $value = strtoupper(trim($value));

        if (self::isNewRequestNumber($value)) {
            return true;
        }

        foreach (self::PREFIXES as $radical => $prefix) {
            if (preg_match('/^' . preg_quote($radical, '/') . '\/.+$/D', $value)) {
                return true;
            }
        }

        foreach (self::LEGACY_ONLY_PREFIXES as $prefix) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '\/.+$/D', $value)) {
                return true;
            }
        }

        return false;
    }

    public static function isNewRequestNumber(string $value): bool
    {
        $value = strtoupper(trim($value));

        foreach (self::PREFIXES as $prefix) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '\d{7}$/D', $value)) {
                return true;
            }
        }

        return false;
    }

    public static function fromRouteParts(string $radical, ?string $numero = null): string
    {
        $radical = strtoupper(trim($radical));
        $numero = $numero === null ? null : trim($numero);

        if ($numero === null || $numero === '') {
            return $radical;
        }

        if (in_array($radical, self::PREFIXES, true) && preg_match('/^\d{7}$/D', $numero)) {
            return $radical . $numero;
        }

        return $radical . '/' . $numero;
    }

    public static function next(string $radical, array $existingNumbers, string $year): string
    {
        if (!preg_match('/^\d{4}$/D', $year)) {
            throw new InvalidArgumentException('L’année du numéro de demande doit contenir quatre chiffres.');
        }

        $prefix = self::prefixForRadical($radical);
        $maxSequence = 0;
        $pattern = '/^' . preg_quote($prefix, '/') . '(\d+)\d{4}$/D';

        foreach ($existingNumbers as $number) {
            if (preg_match($pattern, strtoupper(trim((string) $number)), $matches)) {
                $maxSequence = max($maxSequence, (int) $matches[1]);
            }
        }

        if ($maxSequence >= 999) {
            throw new OverflowException("Le compteur {$prefix} a atteint sa limite de 999 demandes.");
        }

        return $prefix . str_pad((string) ($maxSequence + 1), 3, '0', STR_PAD_LEFT) . $year;
    }

    public static function searchPatterns(string $radical): array
    {
        $radical = self::radicalFromNumber($radical);

        return [
            self::prefixForRadical($radical) . '%',
            $radical . '/%',
        ];
    }
}
