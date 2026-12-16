<?php

function formatPrice($value)
{
    $crore = floor($value / 10000000);
    $remainingAfterCrore = $value % 10000000;
    $lakh = floor($remainingAfterCrore / 100000);

    $parts = [];

    if ($crore > 0) {
        $parts[] = $crore . ' CRORE';
    }

    if ($lakh > 0) {
        $parts[] = $lakh . ' LAKH';
    }

    if (empty($parts)) {
        return number_format($value);
    }

    return implode(' ', $parts);
}

function parsePrice($value)
{
    $parts = explode(' ', strtoupper($value));
    $total = 0;

    for ($i = 0; $i < count($parts); $i += 2) {
        $number = intval($parts[$i]);
        $unit = $parts[$i + 1] ?? '';

        switch ($unit) {
            case 'CRORE':
                $total += $number * 10000000;
                break;
            case 'LAKH':
                $total += $number * 100000;
                break;
        }
    }

    return $total;
}
