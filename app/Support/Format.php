<?php

namespace App\Support;

class Format
{
    /**
     * Format nominal ke Rupiah, contoh: Rp 1.250.000
     */
    public static function rupiah(float|int|string|null $value): string
    {
        $number = (float) ($value ?? 0);
        $decimals = fmod($number, 1.0) === 0.0 ? 0 : 2;
        $formatted = number_format(abs($number), $decimals, ',', '.');

        return ($number < 0 ? '-Rp ' : 'Rp ').$formatted;
    }

    /**
     * Format tanggal Indonesia singkat, contoh: 11 Nov 2026
     */
    public static function tanggal(\DateTimeInterface|string|null $date): string
    {
        if ($date === null || $date === '') {
            return '-';
        }

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $date = $date instanceof \DateTimeInterface ? $date : new \DateTimeImmutable($date);

        return $date->format('j').' '.$months[(int) $date->format('n') - 1].' '.$date->format('Y');
    }

    public static function bulan(string $period): string
    {
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        [$year, $month] = array_map('intval', explode('-', $period));

        return $months[$month - 1].' '.$year;
    }
}
