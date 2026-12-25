<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <title>Laporan e-JPICT</title>
    <style>
        :root { --navy: #0b2447; --gold: #c8a44d; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', Georgia, serif; color: #000; background: #f2f5fa; padding: 24px; }
        .kertas { max-width: 900px; margin: 0 auto; background: #fff; padding: 48px 56px; box-shadow: 0 8px 30px rgba(0,0,0,.12); }

        .kepala { text-align: center; border-bottom: 3px double #000; padding-bottom: 14px; margin-bottom: 8px; }
        .kepala img { height: 64px; }
        .kepala .baris-logo { display: flex; justify-content: center; gap: 16px; margin-bottom: 8px; }
        .kepala h2 { font-size: 15pt; letter-spacing: .5px; }
        .kepala h3 { font-size: 12pt; font-weight: normal; margin-top: 2px; }
        .kepala .alamat { font-size: 9.5pt; margin-top: 4px; }

        .tajuk-laporan { text-align: center; margin: 22px 0 18px; }
        .tajuk-laporan h4 { font-size: 12.5pt; text-transform: uppercase; text-decoration: underline; }
        .tajuk-laporan p { font-size: 10pt; margin-top: 4px; }

        table.maklumat { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 10.5pt; }
        table.maklumat td { padding: 4px 6px; vertical-align: top; }
        table.maklumat td.label { width: 200px; font-weight: bold; }

        table.kandungan { width: 100%; border-collapse: collapse; font-size: 10pt; margin-bottom: 8px; }
        table.kandungan th, table.kandungan td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
        table.kandungan th { background: #e9eef7; text-transform: uppercase; font-size: 8.5pt; letter-spacing: .03em; }
        table.kandungan td.bil { text-align: center; width: 40px; }
        table.kandungan tr.itung td { background: #f4f6fa; font-weight: bold; }

        .pengesahan { margin-top: 36px; width: 380px; margin-left: auto; font-size: 10.5pt; }
        .pengesahan .p-jawatan { margin-bottom: 56px; }
        .pengesahan .p-baris { display: flex; justify-content: space-between; }
        .pengesahan .p-nama { font-weight: bold; text-decoration: underline; }

        .nota-aksi { margin-top: 24px; text-align: center; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        .nota-aksi button, .nota-aksi a { font-family: Arial, sans-serif; font-size: 12px; padding: 8px 16px; border-radius: 6px; border: none; cursor: pointer; text-decoration: none; }
        .btn-cetak { background: #0b2447; color: #fff; }
        .btn-excel { background: #1f8a5a; color: #fff; }
        .btn-tutup { background: #e6ebf3; color: #1d2733; }

        @media print {
            body { background: #fff; padding: 0; }
            .kertas { box-shadow: none; padding: 0; max-width: 100%; }
            .nota-aksi { display: none; }
        }
    </style>
</head>
<body>
<div class="kertas">

    <div class="kepala">
        <div class="baris-logo">
            <img src="{{ asset('assets/images/jata-negara.svg') }}" alt="Jata Negara">
            <img src="{{ asset('assets/images/kdn-logo.svg') }}" alt="KDN">
        </div>
        <h2>KEMENTERIAN DALAM NEGERI<br>MALAYSIA</h2>
        <div class="alamat">Bahagian Pengurusan Maklumat, Kompleks Kementerian Dalam Negeri, 62502 Putrajaya</div>
    </div>

    @php
        $tajuk = [
            'senarai-kehadiran' => 'Senarai Kehadiran Mesyuarat',
            'individu'          => 'Laporan Kehadiran Individu',
            'tahunan'           => 'Laporan Kehadiran Tahunan',
            'bahagian'          => 'Laporan Kehadiran Mengikut Jabatan dan Agensi',
            'perbandingan'      => 'Laporan Perbandingan Kehadiran Antara Mesyuarat',
            'tidak-hadir'       => 'Senarai Ahli Tidak Hadir',
        ][$jenis] ?? 'Laporan Kehadiran';
    @endphp

    <div class="tajuk-laporan">
        <h4>{{ $tajuk }}</h4>
        <p>e-Kehadiran JPICT KDN (e-JPICT) &mdash; Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table class="maklumat">
        <tr><td class="label">Nama Mesyuarat</td><td>: {{ $mesyuarat['nama'] }}</td></tr>
        <tr><td class="label">Bilangan / Tahun</td><td>: {{ $mesyuarat['bilangan'] }} / {{ $mesyuarat['tahun'] }}</td></tr>
        <tr><td class="label">Tarikh dan Masa</td><td>: {{ $mesyuarat['tarikh'] }}, {{ $mesyuarat['masa'] }}</td></tr>
        <tr><td class="label">Tempat</td><td>: {{ $mesyuarat['tempat'] }}</td></tr>
        <tr><td class="label">Pengerusi</td><td>: {{ $mesyuarat['pengerusi'] }}</td></tr>
    </table>

    @if ($jenis === 'senarai-kehadiran')
        <table class="kandungan table-export">
            <thead><tr><th>Bil.</th><th>Nama</th><th>Jawatan</th><th>Bahagian / Agensi</th><th>Status</th><th>Masa Pengesahan</th></tr></thead>
            <tbody>
                @foreach ($rekod as $r)
                    <tr>
                        <td class="bil">{{ $loop->iteration }}</td>
                        <td>{{ $r['nama'] }}</td>
                        <td>{{ $r['jawatan'] }}</td>
                        <td>{{ $r['bahagian'] }}</td>
                        <td>{{ $r['status'] }}</td>
                        <td>{{ $r['masa'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif ($jenis === 'individu' || $jenis === 'tahunan')
        <table class="kandungan table-export">
            <thead><tr><th>Bil.</th><th>Nama</th><th>Jawatan</th><th>Bahagian / Agensi</th><th>Kehadiran</th><th>Peratus (%)</th></tr></thead>
            <tbody>
                @foreach ($senaraiAhli as $a)
                    <tr>
                        <td class="bil">{{ $loop->iteration }}</td>
                        <td>{{ $a['nama'] }}</td>
                        <td>{{ $a['jawatan'] }}</td>
                        <td>{{ $a['bahagian'] }}</td>
                        <td>{{ $a['hadir'] }} / {{ $a['jumlah'] }}</td>
                        <td>{{ round($a['hadir'] / $a['jumlah'] * 100, 1) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif ($jenis === 'bahagian')
        <table class="kandungan table-export">
            <thead><tr><th>Bil.</th><th>Bahagian / Jabatan / Agensi</th><th>Jumlah Hadir</th></tr></thead>
            <tbody>
                @foreach ($statBahagian as $nama => $jum)
                    <tr>
                        <td class="bil">{{ $loop->iteration }}</td>
                        <td>{{ $nama }}</td>
                        <td>{{ $jum }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif ($jenis === 'perbandingan')
        <table class="kandungan table-export">
            <thead><tr><th>Bil.</th><th>Bilangan Mesyuarat</th><th>Tarikh</th><th>Jumlah Ahli</th><th>Hadir</th><th>Peratus (%)</th></tr></thead>
            <tbody>
                @foreach ($senaraiMesyuarat as $m)
                    <tr>
                        <td class="bil">{{ $loop->iteration }}</td>
                        <td>{{ $m['bilangan'] }}</td>
                        <td>{{ $m['tarikh'] }}</td>
                        <td>{{ $m['jumlah'] }}</td>
                        <td>{{ $m['hadir'] }}</td>
                        <td>{{ round($m['hadir'] / $m['jumlah'] * 100, 1) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif ($jenis === 'tidak-hadir')
        <table class="kandungan table-export">
            <thead><tr><th>Bil.</th><th>Nama</th><th>Jawatan</th><th>Bahagian / Agensi</th><th>Sebab</th></tr></thead>
            <tbody>
                @foreach ($rekod->where('status', 'Tidak hadir') as $r)
                    <tr>
                        <td class="bil">{{ $loop->iteration }}</td>
                        <td>{{ $r['nama'] }}</td>
                        <td>{{ $r['jawatan'] }}</td>
                        <td>{{ $r['bahagian'] }}</td>
                        <td>{{ $r['sebab'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="pengesahan">
        <div class="p-jawatan">Disedikan oleh:<br><strong>Urus Setia JPICT KDN</strong><br>Bahagian Pengurusan Maklumat<br>Kementerian Dalam Negeri</div>
        <div class="p-baris">
            <span>Tarikh: {{ now()->format('d/m/Y') }}</span>
            <span class="p-nama">..................................</span>
        </div>
        <div style="margin-top:10px;">Disemak dan disahkan oleh,<br><strong>Ketua Urus Setia JPICT KDN</strong></div>
    </div>

    <div class="nota-aksi">
        <button type="button" class="btn-cetak" onclick="window.print();"><strong>Cetak / Simpan PDF</strong></button>
        <button type="button" class="btn-excel" onclick="muatTurun('e-JPICT-{{ $jenis }}');"><strong>Eksport Excel (CSV)</strong></button>
        <a href="{{ route('laporan.index') }}" class="btn-tutup">Kembali</a>
    </div>
</div>

<script>
    function muatTurun(namaFail) {
        var baris = [];
        document.querySelectorAll('.table-export thead th').forEach(function (th) { baris.push(th.innerText.trim()); });
        var csv = [baris.join(',')];
        document.querySelectorAll('.table-export tbody tr').forEach(function (tr) {
            var sel = [];
            tr.querySelectorAll('td').forEach(function (td) { sel.push('"' + td.innerText.trim().replace(/"/g, '""') + '"'); });
            csv.push(sel.join(','));
        });
        var blob = new Blob(['\ufeff' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        var a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = namaFail + '.csv';
        a.click();
    }
    @if ($bentuk === 'pdf')
    window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });
    @endif
</script>
</body>
</html>
