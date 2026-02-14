<?php
// Utility helpers for INR amounts stored as strings/numbers in DB.
// Goal: consistently render values like 10000 -> 10K, 55000 -> 55.5K, 16000000 -> 1.6Cr.

declare(strict_types=1);

/**
 * Parse a string/number into rupees (float) if possible.
 * Supports:
 * - "1,60,00,000" (commas)
 * - "16000000"
 * - "1.6 Cr", "1.6Cr", "50L", "10k"
 * - "1Cr - 4Cr" / "50L-1Cr" (range parsing is handled by formatter)
 */
function parse_inr_rupees(string $raw): ?float
{
    $s = trim($raw);
    if ($s === '') {
        return null;
    }

    $s = strtolower($s);
    $s = str_replace(['₹', 'rs.', 'rs', 'inr'], '', $s);
    $s = trim($s);

    // Remove common separators/spaces.
    $s = str_replace([',', ' '], '', $s);

    // Normalize words to suffixes.
    $s = str_replace(['lakhs', 'lakh', 'lac'], 'l', $s);
    $s = str_replace(['crores', 'crore'], 'cr', $s);

    if (preg_match('/^(-?\d+(?:\.\d+)?)(k|l|cr)$/', $s, $m)) {
        $n = (float) $m[1];
        $unit = $m[2];

        return match ($unit) {
            'k' => $n * 1000.0,
            'l' => $n * 100000.0,
            'cr' => $n * 10000000.0,
            default => null,
        };
    }

    if (preg_match('/^-?\d+(?:\.\d+)?$/', $s)) {
        return (float) $s;
    }

    return null;
}

function format_inr_compact_rupees(float $rupees): string
{
    $neg = $rupees < 0;
    $rupees = abs($rupees);

    if ($rupees < 1000) {
        $out = (string) (int) round($rupees, 0);
        return $neg ? ('-' . $out) : $out;
    }

    $div = 1000.0;
    $suffix = 'K';

    if ($rupees >= 10000000) {
        $div = 10000000.0;
        $suffix = 'Cr';
    } elseif ($rupees >= 100000) {
        $div = 100000.0;
        $suffix = 'L';
    }

    $v = $rupees / $div;

    // Keep readable precision: 2 decimals for < 10, 1 for < 100, else 0.
    $decimals = 0;
    if ($v < 10) {
        $decimals = 2;
    } elseif ($v < 100) {
        $decimals = 1;
    }

    $s = number_format($v, $decimals, '.', '');
    $s = rtrim(rtrim($s, '0'), '.');

    $out = $s . $suffix;
    return $neg ? ('-' . $out) : $out;
}

/**
 * Format DB value into compact INR string.
 * If the value is a range like "1Cr - 4Cr", formats as "1Cr - 4Cr".
 * If it can't be parsed, returns the original trimmed string.
 */
function format_inr_compact(mixed $value): string
{
    if ($value === null) {
        return '';
    }

    $raw = trim((string) $value);
    if ($raw === '') {
        return '';
    }

    // Range handling: "a - b" or "a to b".
    if (preg_match('/\d/', $raw) && (str_contains($raw, '-') || stripos($raw, ' to ') !== false)) {
        $parts = preg_split('/\s*(?:-|\bto\b)\s*/i', $raw);
        if (is_array($parts) && count($parts) === 2) {
            $a = parse_inr_rupees($parts[0]);
            $b = parse_inr_rupees($parts[1]);
            if ($a !== null && $b !== null) {
                return format_inr_compact_rupees($a) . ' - ' . format_inr_compact_rupees($b);
            }
        }
    }

    $n = parse_inr_rupees($raw);
    if ($n === null) {
        return $raw;
    }

    return format_inr_compact_rupees($n);
}

