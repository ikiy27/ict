<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use App\Helpers\AccessHelper;

class SiteController extends Controller
{
    /* ---------------- Sesi & log masuk (antara muka sahaja) ---------------- */

    public function loginForm()
    {
        return view('auth.login', ['peranan' => DemoData::peranan()]);
    }

    public function login(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'peranan' => 'required|in:superadmin,urussetia,ahli,pengurusan',
        ]);

        session([
            'peranan' => $data['peranan'],
            'nama' => DemoData::namaPeranan($data['peranan']),
            'ahli_id' => $data['peranan'] === 'ahli' ? 3 : 4,
        ]);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('login');
    }

    /* ---------------- Dashboard ---------------- */

    public function dashboard()
    {
        $m = DemoData::mesyuaratAktif();
        $stat = DemoData::statStatus($m['id']);
        $hadir = $stat['fizikal'] + $stat['online'] + $stat['wakil'];
        $ahliAktif = count(array_filter(DemoData::senaraiAhli(), fn ($a) => $a['aktif']));

        $kehadiran = collect(DemoData::kehadiranMesyuarat($m['id']))
            ->map(function ($r) {
                $ahli = collect(DemoData::senaraiAhli())->firstWhere('id', $r['ahli']);

                return $r + ['nama' => $ahli['nama'] ?? '-', 'bahagian' => $ahli['bahagian'] ?? '-'];
            })->values();

        return view('dashboard', [
            'mesyuarat' => $m,
            'stat' => $stat,
            'jumlahAhli' => $ahliAktif,
            'jumlahHadir' => $hadir,
            'tidakHadir' => $stat['tidak'],
            'wakil' => $stat['wakil'],
            'online' => $stat['online'],
            'belum' => $stat['belum'],
            'peratus' => $ahliAktif ? round($hadir / $ahliAktif * 100, 1) : 0,
            'statBahagian' => DemoData::statBahagian($m['id']),
            'trend' => DemoData::trend(),
            'senaraiNyata' => $kehadiran,
        ]);
    }

    /* ---------------- Pendaftaran kehadiran ---------------- */

    public function daftarKehadiran()
    {
        return view('kehadiran.daftar', [
            'mesyuarat' => DemoData::mesyuaratAktif(),
            'ahli' => array_values(array_filter(DemoData::senaraiAhli(), fn ($a) => $a['aktif'])),
        ]);
    }

    /* ---------------- Sejarah kehadiran ---------------- */

    public function sejarah(\Illuminate\Http\Request $request)
    {
        $ahliId = session('ahli_id', 3);
        $senarai = DemoData::sejarahAhli($ahliId);

        if ($request->filled('tahun')) {
            $senarai = array_values(array_filter($senarai, fn ($r) => $r['tahun'] === $request->tahun));
        }
        if ($request->filled('bilangan')) {
            $senarai = array_values(array_filter($senarai, fn ($r) => $r['bilangan'] === $request->bilangan));
        }

        $jumlahMesyuarat = count(DemoData::sejarahAhli($ahliId));
        $hadir = count(array_filter($senarai, fn ($r) => $r['status'] !== 'Tidak hadir' && $r['status'] !== 'Belum mengesahkan'));

        return view('sejarah', [
            'ahli' => collect(DemoData::senaraiAhli())->firstWhere('id', $ahliId),
            'rekod' => $senarai,
            'jumlahMesyuarat' => $jumlahMesyuarat,
            'jumlahHadir' => $hadir,
            'peratus' => $jumlahMesyuarat ? round($hadir / $jumlahMesyuarat * 100, 1) : 0,
            'tahun' => ['2024', '2025'],
            'bilangan' => ['1/2025', '2/2025', '3/2025', '4/2024'],
            'filterTahun' => $request->tahun,
            'filterBil' => $request->bilangan,
        ]);
    }

    /* ---------------- Pengurusan mesyuarat ---------------- */

    public function mesyuaratIndex()
    {
        return view('mesyuarat.index', ['senarai' => DemoData::senaraiMesyuarat()]);
    }

    public function mesyuaratCreate()
    {
        $ahli = DemoData::senaraiAhli();

        return view('mesyuarat.create', [
            'pengerusi' => array_values(array_filter($ahli, fn ($a) => in_array($a['kategori'], ['Pengerusi', 'Pengerusi Ganti']))),
            'terdahulu' => DemoData::senaraiMesyuarat(),
        ]);
    }

    public function mesyuaratShow($id)
    {
        $m = collect(DemoData::senaraiMesyuarat())->firstWhere('id', (int) $id) ?? DemoData::senaraiMesyuarat()[0];
        $ahli = collect(DemoData::senaraiAhli())->keyBy('id');

        $rekod = collect(DemoData::kehadiranMesyuarat($m['id']))->map(function ($r) use ($ahli) {
            return $r + [
                'nama' => $ahli[$r['ahli']]['nama'] ?? '-',
                'jawatan' => $ahli[$r['ahli']]['jawatan'] ?? '-',
                'bahagian' => $ahli[$r['ahli']]['bahagian'] ?? '-',
                'kategori' => $ahli[$r['ahli']]['kategori'] ?? '-',
            ];
        });

        $stat = DemoData::statStatus($m['id']);

        return view('mesyuarat.show', [
            'mesyuarat' => $m,
            'rekod' => $rekod,
            'stat' => $stat,
            'pautan' => url('/kehadiran/daftar?mesyuarat=' . $m['id']),
        ]);
    }

    /* ---------------- Pengurusan ahli ---------------- */

    public function ahliIndex(\Illuminate\Http\Request $request)
    {
        $senarai = DemoData::senaraiAhli();

        if ($request->filled('q')) {
            $q = strtolower($request->q);
            $senarai = array_values(array_filter($senarai, fn ($a) => str_contains(strtolower($a['nama'] . ' ' . $a['jawatan'] . ' ' . $a['bahagian']), $q)));
        }
        if ($request->filled('kategori')) {
            $senarai = array_values(array_filter($senarai, fn ($a) => $a['kategori'] === $request->kategori));
        }

        return view('ahli.index', [
            'senarai' => $senarai,
            'kategori' => array_column(DemoData::kategoriKeahlian(), 'nama'),
            'filterKategori' => $request->kategori,
        ]);
    }

    public function ahliCreate()
    {
        return view('ahli.create', [
            'kategori' => DemoData::kategoriKeahlian(),
            'bahagian' => DemoData::senaraiBahagian(),
        ]);
    }

    public function ahliParameter()
    {
        return view('ahli.parameter', [
            'kategori' => DemoData::kategoriKeahlian(),
            'bahagian' => DemoData::senaraiBahagian(),
        ]);
    }

    /* ---------------- Laporan ---------------- */

    public function laporanIndex()
    {
        return view('laporan.index', [
            'senarai' => DemoData::senaraiMesyuarat(),
        ]);
    }

    public function laporanCetak(\Illuminate\Http\Request $request)
    {
        $jenis = $request->input('jenis', 'senarai-kehadiran');
        $bentuk = $request->input('bentuk', 'pdf');
        $m = DemoData::mesyuaratAktif();
        $ahli = collect(DemoData::senaraiAhli())->keyBy('id');

        $rekod = collect(DemoData::kehadiranMesyuarat($m['id']))->map(function ($r) use ($ahli) {
            return $r + [
                'nama' => $ahli[$r['ahli']]['nama'] ?? '-',
                'jawatan' => $ahli[$r['ahli']]['jawatan'] ?? '-',
                'bahagian' => $ahli[$r['ahli']]['bahagian'] ?? '-',
                'kategori' => $ahli[$r['ahli']]['kategori'] ?? '-',
            ];
        });

        $senaraiAhli = collect(DemoData::senaraiAhli())->map(function ($a) {
            $sejarah = DemoData::sejarahAhli($a['id']);
            $hadir = count(array_filter($sejarah, fn ($r) => $r['status'] !== 'Tidak hadir' && $r['status'] !== 'Belum mengesahkan'));

            return $a + ['hadir' => $hadir, 'jumlah' => max(count($sejarah), 1)];
        });

        return view('laporan.cetak', [
            'jenis' => $jenis,
            'bentuk' => $bentuk,
            'mesyuarat' => $m,
            'rekod' => $rekod,
            'senaraiAhli' => $senaraiAhli,
            'senaraiMesyuarat' => DemoData::senaraiMesyuarat(),
            'statBahagian' => DemoData::statBahagian($m['id']),
        ]);
    }

    /* ---------------- Pentadbiran (Super Admin) ---------------- */

    public function pentadbiran($bahagian)
    {
        $tajuk = [
            'pengguna' => 'Pengurusan Pengguna',
            'konfigurasi' => 'Konfigurasi Sistem',
            'audit' => 'Log Audit',
        ][$bahagian] ?? 'Pentadbiran';

        return view('pentadbiran', ['tajuk' => $tajuk, 'peranan' => DemoData::peranan()]);
    }
}
