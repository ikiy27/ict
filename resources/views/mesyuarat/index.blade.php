@extends('layouts.app')

@section('header-title', 'Pengurusan Mesyuarat')
@section('header-sub', 'Wujud, kemas kini dan arkib mesyuarat Jawatankuasa Pemandu ICT')

@section('content')
<div class="card card-accent-top">
                <div class="card-header">
                    <h6 class="card-title"><i class="bi bi-calendar2-week mr-2 text-gold"></i>Senarai Mesyuarat</h6>
                    <a href="{{ route('mesyuarat.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg mr-1"></i>Mesyuarat Baharu</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Bil. / Tahun</th><th>Tarikh</th><th>Masa</th><th>Tempat</th><th>Pengerusi</th><th>Kehadiran</th><th>Status</th><th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($senarai as $m)
                                    <tr>
                                        <td class="font-weight-600">{{ $m['bilangan'] }}</td>
                                        <td>{{ $m['tarikh'] }}</td>
                                        <td>{{ $m['masa'] }}</td>
                                        <td>{{ $m['tempat'] }}</td>
                                        <td>{{ $m['pengerusi'] }}</td>
                                        <td>{{ $m['hadir'] }} / {{ $m['jumlah'] }}</td>
                                        <td>
                                            @if ($m['status'] === 'Aktif')<span class="badge badge-hadir">Sesi Dibuka</span>
                                            @elseif ($m['status'] === 'Tutup')<span class="badge badge-belum">Sesi Ditutup</span>
                                            @else<span class="badge badge-wakil">Arkib</span>@endif
                                        </td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('mesyuarat.show', $m['id']) }}" class="btn btn-outline-navy btn-sm"><i class="bi bi-eye mr-1"></i>Lihat</a>
                                            <a href="{{ route('mesyuarat.create') }}" class="btn btn-secondary btn-sm"><i class="bi bi-pencil mr-1"></i>Kemas Kini</a>
                                            @if ($m['status'] !== 'Arkib')
                                                <button type="button" class="btn btn-warning btn-sm btn-arkib" data-bil="{{ $m['bilangan'] }}"><i class="bi bi-archive mr-1"></i>Arkib</button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-arkib').forEach(function (b) {
        b.addEventListener('click', function () {
            Swal.fire({
                title: 'Arkib mesyuarat?',
                text: 'Rekod kehadiran mesyuarat Bil. ' + b.dataset.bil + ' akan dikekalkan untuk sejarah.',
                icon: 'question', showCancelButton: true,
                confirmButtonText: 'Ya, arkibkan', cancelButtonText: 'Batal',
                confirmButtonColor: '#0b2447'
            }).then(function (r) { if (r.isConfirmed) Swal.fire('Diarkibkan', 'Mesyuarat telah dipindahkan ke arkib.', 'success'); });
        });
    });
</script>
@endpush
