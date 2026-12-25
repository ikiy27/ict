<?php

namespace App\Support;

/**
 * Data contoh untuk antara muka e-JPICT (mod demonstrasi tanpa pangkalan data).
 * Struktur medan menurut spesifikasi sistem supaya mudah digantikan dengan
 * model Eloquent kelak.
 */
class DemoData
{
    /** @var array<string,string> Kod peranan => label paparan */
    public static function peranan()
    {
        return [
            'superadmin' => 'Super Admin',
            'urussetia'  => 'Urus Setia JPICT',
            'ahli'       => 'Ahli Mesyuarat',
            'pengurusan' => 'Pengurusan',
        ];
    }

    /** Nama contoh bagi setiap peranan untuk sesi demonstrasi */
    public static function namaPeranan($kod)
    {
        $map = [
            'superadmin' => 'Pentadbir Sistem e-JPICT',
            'urussetia'  => 'Nurul Izzah binti Hamid',
            'ahli'       => 'Ahmad Faizal bin Osman',
            'pengurusan' => 'Dato’ Sri Hj. Zamani bin Abdul Rahman',
        ];

        return $map[$kod] ?? 'Pengguna e-JPICT';
    }

    /** Maklumat mesyuarat semasa (sesi pendaftaran kehadiran) */
    public static function mesyuaratAktif()
    {
        return [
            'id'        => 4,
            'nama'      => 'Mesyuarat Jawatankuasa Pemandu ICT (JPICT) Kementerian Dalam Negeri',
            'bilangan'  => '3/2025',
            'tahun'     => '2025',
            'tarikh'    => '12 Ogos 2025 (Selasa)',
            'masa'      => '9:30 pagi',
            'tempat'    => 'Dewan Persidangan Utama, Aras 5, Kompleks KDN, Putrajaya',
            'pengerusi' => 'YBrs. Dato’ Sri Hj. Zamani bin Abdul Rahman',
            'status'    => 'Aktif',
            'pendaftaran_buka'  => '05 Ogos 2025 8:00 pagi',
            'pendaftaran_tutup' => '12 Ogos 2025 9:00 pagi',
        ];
    }

    /** Senarai mesyuarat bagi modul pengurusan mesyuarat */
    public static function senaraiMesyuarat()
    {
        return [
            ['id' => 4, 'bilangan' => '3/2025', 'tahun' => '2025', 'tarikh' => '12 Ogos 2025', 'masa' => '9:30 pagi', 'tempat' => 'Dewan Persidangan Utama, KDN Putrajaya', 'pengerusi' => 'YBrs. Dato’ Sri Hj. Zamani bin Abdul Rahman', 'status' => 'Aktif', 'hadir' => 34, 'jumlah' => 42],
            ['id' => 3, 'bilangan' => '2/2025', 'tahun' => '2025', 'tarikh' => '13 Mei 2025', 'masa' => '9:30 pagi', 'tempat' => 'Bilik Mesyuarat Cendekia, KDN Putrajaya', 'pengerusi' => 'YBrs. Dato’ Sri Hj. Zamani bin Abdul Rahman', 'status' => 'Tutup', 'hadir' => 38, 'jumlah' => 42],
            ['id' => 2, 'bilangan' => '1/2025', 'tahun' => '2025', 'tarikh' => '18 Februari 2025', 'masa' => '10:00 pagi', 'tempat' => 'Bilik Mesyuarat Cendekia, KDN Putrajaya', 'pengerusi' => 'YBrs. Dato’ Sri Hj. Zamani bin Abdul Rahman', 'status' => 'Tutup', 'hadir' => 36, 'jumlah' => 41],
            ['id' => 1, 'bilangan' => '4/2024', 'tahun' => '2024', 'tarikh' => '12 November 2024', 'masa' => '9:30 pagi', 'tempat' => 'Dewan Persidangan Utama, KDN Putrajaya', 'pengerusi' => 'YBrs. Dato’ Sri Hj. Zamani bin Abdul Rahman', 'status' => 'Arkib', 'hadir' => 33, 'jumlah' => 40],
        ];
    }

    /** Senarai ahli JPICT (medan mengikut spesifikasi modul keahlian) */
    public static function senaraiAhli()
    {
        return [
            ['id' => 1,  'nama' => 'YBrs. Dato’ Sri Hj. Zamani bin Abdul Rahman', 'gelaran' => 'YBrs. Dato’ Sri', 'jawatan' => 'Ketua Setiausaha', 'gred' => 'Jusa A', 'bahagian' => 'Bahagian Pengurusan Maklumat (BPM)', 'email' => 'zamani@moha.gov.my', 'kategori' => 'Pengerusi', 'aktif' => true],
            ['id' => 2,  'nama' => 'YBhg. Datuk Hjh. Rosnah binti Abdullah', 'gelaran' => 'YBhg. Datuk', 'jawatan' => 'Timbalan Ketua Setiausaha (Teknologi Maklumat)', 'gred' => 'Jusa B', 'bahagian' => 'Bahagian Pengurusan Maklumat (BPM)', 'email' => 'rosnah@moha.gov.my', 'kategori' => 'Pengerusi Ganti', 'aktif' => true],
            ['id' => 3,  'nama' => 'Ahmad Faizal bin Osman', 'gelaran' => 'Tuan', 'jawatan' => 'Ketua Penolong Setiausaha', 'gred' => 'Khas C', 'bahagian' => 'Bahagian Pengurusan Maklumat (BPM)', 'email' => 'faizal@moha.gov.my', 'kategori' => 'Ahli Jawatankuasa', 'aktif' => true],
            ['id' => 4,  'nama' => 'Nurul Izzah binti Hamid', 'gelaran' => 'Puan', 'jawatan' => 'Pegawai Tadbir (ICT)', 'gred' => 'N41', 'bahagian' => 'Bahagian Pengurusan Maklumat (BPM)', 'email' => 'izzah@moha.gov.my', 'kategori' => 'Urus Setia', 'aktif' => true],
            ['id' => 5,  'nama' => 'Mohd Rizal bin Kamarudin', 'gelaran' => 'Encik', 'jawatan' => 'Ketua Penolong Pengarah ICT', 'gred' => 'Khas B', 'bahagian' => 'Bahagian Keselamatan dan Ketenteraman Awam (BKKA)', 'email' => 'rizal@moha.gov.my', 'kategori' => 'Ahli Jawatankuasa', 'aktif' => true],
            ['id' => 6,  'nama' => 'Siti Aminah binti Yusof', 'gelaran' => 'Puan', 'jawatan' => 'Pegawai ICT Kanan', 'gred' => 'F44', 'bahagian' => 'Jabatan Pendaftaran Negara (JPN)', 'email' => 'aminah@jpn.gov.my', 'kategori' => 'Ahli Jawatankuasa', 'aktif' => true],
            ['id' => 7,  'nama' => 'Lim Wei Chong', 'gelaran' => 'Encik', 'jawatan' => 'Pegawai Teknologi Maklumat', 'gred' => 'F41', 'bahagian' => 'Jabatan Imigresen Malaysia (JIM)', 'email' => 'weichong@imi.gov.my', 'kategori' => 'Ahli Jemputan', 'aktif' => true],
            ['id' => 8,  'nama' => 'Hafiz bin Salleh', 'gelaran' => 'Encik', 'jawatan' => 'Pegawai ICT', 'gred' => 'F41', 'bahagian' => 'Jabatan Penjara Malaysia (JPM)', 'email' => 'hafiz@prison.gov.my', 'kategori' => 'Ahli Jemputan', 'aktif' => true],
            ['id' => 9,  'nama' => 'Norhayati binti Mohd Noor', 'gelaran' => 'Puan', 'jawatan' => 'Ketua Penolong Pengarah (Dasar ICT)', 'gred' => 'Khas B', 'bahagian' => 'Bahagian Dasar dan Strategi KDN', 'email' => 'hayati@moha.gov.my', 'kategori' => 'Pembentang', 'aktif' => true],
            ['id' => 10, 'nama' => 'Kavitha a/p Raman', 'gelaran' => 'Cik', 'jawatan' => 'Pegawai Sistem Maklumat', 'gred' => 'F41', 'bahagian' => 'Majlis Keselamatan Negara (MKN)', 'email' => 'kavitha@mkn.gov.my', 'kategori' => 'Wakil', 'aktif' => true],
            ['id' => 11, 'nama' => 'Zulhilmi bin Anuar', 'gelaran' => 'Encik', 'jawatan' => 'Pegawai Tadbir', 'gred' => 'N44', 'bahagian' => 'Bahagian Kewangan KDN', 'email' => 'zulhilmi@moha.gov.my', 'kategori' => 'Ahli Jawatankuasa', 'aktif' => false],
            ['id' => 12, 'nama' => 'Farah Adibah binti Zainal', 'gelaran' => 'Puan', 'jawatan' => 'Pegawai ICT', 'gred' => 'F41', 'bahagian' => 'Jabatan Sukarelawan Malaysia (RELA)', 'email' => 'farah@rela.gov.my', 'kategori' => 'Wakil', 'aktif' => true],
        ];
    }

    /** Rekod kehadiran bagi sesuatu mesyuarat (id mesyuarat => senarai) */
    public static function kehadiranMesyuarat($id)
    {
        $rekod = [
            4 => [
                ['ahli' => 1,  'status' => 'Hadir secara fizikal',  'masa' => '12/08/2025 09:02'],
                ['ahli' => 2,  'status' => 'Hadir secara dalam talian', 'masa' => '12/08/2025 09:12'],
                ['ahli' => 3,  'status' => 'Hadir secara fizikal',  'masa' => '12/08/2025 08:47'],
                ['ahli' => 4,  'status' => 'Hadir secara fizikal',  'masa' => '12/08/2025 08:15'],
                ['ahli' => 5,  'status' => 'Hadir melalui wakil',   'masa' => '12/08/2025 08:55', 'wakil' => ['nama' => 'Aina Sofea binti Rosli', 'jawatan' => 'Pegawai ICT', 'email' => 'aina@moha.gov.my']],
                ['ahli' => 6,  'status' => 'Hadir secara fizikal',  'masa' => '12/08/2025 09:05'],
                ['ahli' => 7,  'status' => 'Hadir secara dalam talian', 'masa' => '12/08/2025 09:20'],
                ['ahli' => 8,  'status' => 'Tidak hadir',           'masa' => '12/08/2025 07:40', 'sebab' => 'Kursus di luar ibu negara'],
                ['ahli' => 9,  'status' => 'Hadir secara fizikal',  'masa' => '12/08/2025 08:59'],
                ['ahli' => 10, 'status' => 'Belum mengesahkan',     'masa' => '-'],
                ['ahli' => 12, 'status' => 'Hadir secara fizikal',  'masa' => '12/08/2025 09:08'],
            ],
            3 => [
                ['ahli' => 1,  'status' => 'Hadir secara fizikal',  'masa' => '13/05/2025 09:00'],
                ['ahli' => 2,  'status' => 'Hadir secara fizikal',  'masa' => '13/05/2025 08:44'],
                ['ahli' => 3,  'status' => 'Hadir secara fizikal',  'masa' => '13/05/2025 08:52'],
                ['ahli' => 4,  'status' => 'Hadir secara fizikal',  'masa' => '13/05/2025 08:20'],
                ['ahli' => 5,  'status' => 'Hadir melalui wakil',   'masa' => '13/05/2025 08:35', 'wakil' => ['nama' => 'Shahrul Nizam bin Hassan', 'jawatan' => 'Pegawai Sistem Maklumat', 'email' => 'shahrul@moha.gov.my']],
                ['ahli' => 6,  'status' => 'Hadir secara dalam talian', 'masa' => '13/05/2025 09:15'],
                ['ahli' => 7,  'status' => 'Hadir secara fizikal',  'masa' => '13/05/2025 08:58'],
                ['ahli' => 8,  'status' => 'Hadir secara fizikal',  'masa' => '13/05/2025 09:01'],
                ['ahli' => 9,  'status' => 'Hadir secara fizikal',  'masa' => '13/05/2025 08:49'],
                ['ahli' => 10, 'status' => 'Hadir secara fizikal',  'masa' => '13/05/2025 09:10'],
                ['ahli' => 12, 'status' => 'Hadir secara dalam talian', 'masa' => '13/05/2025 09:22'],
            ],
            2 => [
                ['ahli' => 1,  'status' => 'Hadir secara fizikal',  'masa' => '18/02/2025 09:48'],
                ['ahli' => 2,  'status' => 'Hadir secara fizikal',  'masa' => '18/02/2025 09:31'],
                ['ahli' => 3,  'status' => 'Hadir secara fizikal',  'masa' => '18/02/2025 09:40'],
                ['ahli' => 4,  'status' => 'Hadir secara fizikal',  'masa' => '18/02/2025 09:05'],
                ['ahli' => 5,  'status' => 'Hadir secara fizikal',  'masa' => '18/02/2025 09:52'],
                ['ahli' => 6,  'status' => 'Hadir melalui wakil',   'masa' => '18/02/2025 09:20', 'wakil' => ['nama' => 'Irfan Hakimi bin Lokman', 'jawatan' => 'Pegawai ICT', 'email' => 'irfan@jpn.gov.my']],
                ['ahli' => 7,  'status' => 'Tidak hadir',           'masa' => '18/02/2025 08:30', 'sebab' => 'Tugas rasmi luar daerah'],
                ['ahli' => 9,  'status' => 'Hadir secara fizikal',  'masa' => '18/02/2025 09:44'],
                ['ahli' => 10, 'status' => 'Hadir secara fizikal',  'masa' => '18/02/2025 09:56'],
                ['ahli' => 12, 'status' => 'Hadir secara fizikal',  'masa' => '18/02/2025 09:12'],
            ],
            1 => [
                ['ahli' => 1,  'status' => 'Hadir secara fizikal',  'masa' => '12/11/2024 09:03'],
                ['ahli' => 2,  'status' => 'Hadir secara dalam talian', 'masa' => '12/11/2024 09:18'],
                ['ahli' => 3,  'status' => 'Hadir secara fizikal',  'masa' => '12/11/2024 08:55'],
                ['ahli' => 4,  'status' => 'Hadir secara fizikal',  'masa' => '12/11/2024 08:12'],
                ['ahli' => 5,  'status' => 'Hadir secara fizikal',  'masa' => '12/11/2024 09:06'],
                ['ahli' => 6,  'status' => 'Hadir secara fizikal',  'masa' => '12/11/2024 09:21'],
                ['ahli' => 8,  'status' => 'Hadir secara fizikal',  'masa' => '12/11/2024 08:49'],
                ['ahli' => 9,  'status' => 'Tidak hadir',           'masa' => '12/11/2024 07:55', 'sebab' => 'Cuti sakit'],
                ['ahli' => 10, 'status' => 'Hadir secara fizikal',  'masa' => '12/11/2024 09:15'],
            ],
        ];

        return $rekod[$id] ?? [];
    }

    /** Sejarah kehadiran seorang ahli merentas semua mesyuarat */
    public static function sejarahAhli($ahliId)
    {
        $senarai = [];
        foreach (array_reverse(self::senaraiMesyuarat()) as $m) {
            foreach (self::kehadiranMesyuarat($m['id']) as $r) {
                if ($r['ahli'] === (int) $ahliId) {
                    $r['bilangan'] = $m['bilangan'];
                    $r['tahun'] = $m['tahun'];
                    $r['tarikh'] = $m['tarikh'];
                    $senarai[] = $r;
                }
            }
        }

        return $senarai;
    }

    /** Status kategori bagi donut chart dashboard */
    public static function statStatus($id)
    {
        $c = ['fizikal' => 0, 'online' => 0, 'wakil' => 0, 'tidak' => 0, 'belum' => 0];
        $jumlahAhli = count(array_filter(self::senaraiAhli(), fn ($a) => $a['aktif']));
        foreach (self::kehadiranMesyuarat($id) as $r) {
            match ($r['status']) {
                'Hadir secara fizikal' => $c['fizikal']++,
                'Hadir secara dalam talian' => $c['online']++,
                'Hadir melalui wakil' => $c['wakil']++,
                'Tidak hadir' => $c['tidak']++,
                default => $c['belum']++,
            };
        }
        $c['belum'] = max(0, $jumlahAhli - array_sum($c));

        return $c;
    }

    /** Statistik hadir mengikut bahagian / jabatan / agensi */
    public static function statBahagian($id)
    {
        $ahli = array_column(self::senaraiAhli(), null, 'id');
        $stat = [];
        foreach (self::kehadiranMesyuarat($id) as $r) {
            if (! isset($ahli[$r['ahli']]) || $r['status'] === 'Tidak hadir' || $r['status'] === 'Belum mengesahkan') {
                continue;
            }
            $b = $ahli[$r['ahli']]['bahagian'];
            $stat[$b] = ($stat[$b] ?? 0) + 1;
        }
        arsort($stat);

        return $stat;
    }

    /** Trend kehadiran mengikut mesyuarat (untuk line chart) */
    public static function trend()
    {
        $labels = [];
        $hadir = [];
        $jumlah = [];
        foreach (self::senaraiMesyuarat() as $m) {
            $labels[] = 'Bil. ' . $m['bilangan'];
            $jumlah[] = $m['jumlah'];
            $hadir[] = $m['hadir'];
        }

        return ['labels' => array_reverse($labels), 'hadir' => array_reverse($hadir), 'jumlah' => array_reverse($jumlah)];
    }

    /** Kategori keahlian boleh konfigurasi */
    public static function kategoriKeahlian()
    {
        return [
            ['id' => 1, 'nama' => 'Pengerusi', 'deskripsi' => 'Pengerusi mesyuarat JPICT', 'aktif' => true],
            ['id' => 2, 'nama' => 'Pengerusi Ganti', 'deskripsi' => 'Pengganti pengerusi semasa ketiadaan', 'aktif' => true],
            ['id' => 3, 'nama' => 'Ahli Jawatankuasa', 'deskripsi' => 'Ahli tetap JPICT', 'aktif' => true],
            ['id' => 4, 'nama' => 'Ahli Jemputan', 'deskripsi' => 'Dijemput bagi perkara khusus', 'aktif' => true],
            ['id' => 5, 'nama' => 'Urus Setia', 'deskripsi' => 'Urus Setia JPICT KDN', 'aktif' => true],
            ['id' => 6, 'nama' => 'Pembentang', 'deskripsi' => 'Membentang kertas ICT', 'aktif' => true],
            ['id' => 7, 'nama' => 'Wakil', 'deskripsi' => 'Wakil bagi ahli yang tidak hadir', 'aktif' => true],
        ];
    }

    /** Senarai bahagian / jabatan / agensi */
    public static function senaraiBahagian()
    {
        return [
            ['id' => 1, 'nama' => 'Bahagian Pengurusan Maklumat (BPM)', 'jenis' => 'Bahagian', 'aktif' => true],
            ['id' => 2, 'nama' => 'Bahagian Keselamatan dan Ketenteraman Awam (BKKA)', 'jenis' => 'Bahagian', 'aktif' => true],
            ['id' => 3, 'nama' => 'Bahagian Dasar dan Strategi KDN', 'jenis' => 'Bahagian', 'aktif' => true],
            ['id' => 4, 'nama' => 'Bahagian Kewangan KDN', 'jenis' => 'Bahagian', 'aktif' => true],
            ['id' => 5, 'nama' => 'Jabatan Pendaftaran Negara (JPN)', 'jenis' => 'Jabatan', 'aktif' => true],
            ['id' => 6, 'nama' => 'Jabatan Imigresen Malaysia (JIM)', 'jenis' => 'Jabatan', 'aktif' => true],
            ['id' => 7, 'nama' => 'Jabatan Penjara Malaysia (JPM)', 'jenis' => 'Jabatan', 'aktif' => true],
            ['id' => 8, 'nama' => 'Jabatan Sukarelawan Malaysia (RELA)', 'jenis' => 'Jabatan', 'aktif' => true],
            ['id' => 9, 'nama' => 'Majlis Keselamatan Negara (MKN)', 'jenis' => 'Agensi', 'aktif' => true],
        ];
    }
}

