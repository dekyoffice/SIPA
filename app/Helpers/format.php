<?php

if (!function_exists('format_persen')) {
    /**
     * Format angka desimal ke standar persentase Indonesia (koma sebagai pemisah desimal, 2 digit)
     *
     * @param float|int|null $nilai
     * @param int $desimal
     * @param bool $denganSimbol
     * @return string
     */
    function format_persen($nilai, int $desimal = 2, bool $denganSimbol = true): string
    {
        if ($nilai === null || $nilai === '') {
            return '-';
        }

        $formatted = number_format((float) $nilai, $desimal, ',', '.');
        return $denganSimbol ? "{$formatted}%" : $formatted;
    }
}

if (!function_exists('format_rupiah')) {
    /**
     * Format angka ke format Rupiah Indonesia
     *
     * @param float|int|null $nilai
     * @param bool $denganSimbol
     * @return string
     */
    function format_rupiah($nilai, bool $denganSimbol = true): string
    {
        if ($nilai === null || $nilai === '') {
            return $denganSimbol ? 'Rp 0' : '0';
        }

        $formatted = number_format((float) $nilai, 0, ',', '.');
        return $denganSimbol ? "Rp {$formatted}" : $formatted;
    }
}

if (!function_exists('format_nip')) {
    /**
     * Format NIP standar 18 digit: YYYYMMDD YYYYMM D NNN
     */
    function format_nip($nip): string
    {
        if (empty($nip)) {
            return '';
        }
        $clean = preg_replace('/\D/', '', (string) $nip);
        if (strlen($clean) === 18) {
            return substr($clean, 0, 8) . ' ' . substr($clean, 8, 6) . ' ' . substr($clean, 14, 1) . ' ' . substr($clean, 15, 3);
        }
        return (string) $nip;
    }
}
