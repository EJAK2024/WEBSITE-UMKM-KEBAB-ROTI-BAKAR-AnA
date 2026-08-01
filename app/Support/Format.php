<?php

namespace App\Support;

class Format
{
    public static function rupiah($nilai): string
    {
        $nilai = (float) $nilai;

        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }

    public static function tanggal($tanggal): string
    {
        if (empty($tanggal)) {
            return '-';
        }

        $t = is_string($tanggal) ? strtotime($tanggal) : ($tanggal instanceof \DateTimeInterface ? $tanggal->getTimestamp() : $tanggal);

        return date('d/m/Y H:i', $t);
    }
}
