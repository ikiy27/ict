<?php

namespace App\Helpers;

/**
 * Helper capaian peranan untuk mod antara muka e-JPICT.
 * Menggunakan sesi (tanpa pangkalan data).
 */
class AccessHelper
{
    /** Modul yang boleh diakses mengikut peranan */
    public static function aksesPeranan($peranan)
    {
        $semua = [
            'dashboard', 'kehadiran', 'sejarah', 'mesyuarat', 'ahli',
            'laporan', 'pentadbiran',
        ];

        return match ($peranan) {
            'superadmin' => $semua,
            'urussetia' => ['dashboard', 'kehadiran', 'sejarah', 'mesyuarat', 'ahli', 'laporan'],
            'ahli' => ['dashboard', 'kehadiran', 'sejarah'],
            'pengurusan' => ['dashboard', 'laporan'],
            default => ['dashboard'],
        };
    }

    public static function boleh($peranan, $modul)
    {
        return in_array($modul, self::aksesPeranan($peranan), true);
    }
}
