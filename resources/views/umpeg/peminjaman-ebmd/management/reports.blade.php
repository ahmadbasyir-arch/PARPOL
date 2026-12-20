@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Laporan')
@section('heading', 'Laporan E-BMD')

@section('header-actions')
    <button type="button" class="btn btn-primary no-print" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
@endsection

@section('content')
    <section class="panel mb-4 no-print">
        <form method="GET" action="{{ route('umpeg.management.reports') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label" for="report_type">Jenis laporan</label>
                <select id="report_type" name="type" class="form-select">
                    <option value="assets" @selected($type === 'assets')>Daftar barang</option>
                    <option value="employees" @selected($type === 'employees')>Barang per ASN</option>
                    <option value="rooms" @selected($type === 'rooms')>Barang per ruangan</option>
                    <option value="activities" @selected($type === 'activities')>Riwayat aktivitas</option>
                </select>
            </div>
            @if (in_array($type, ['assets', 'employees'], true))
                <div class="col-md-3">
                    <label class="form-label" for="report_employee">ASN</label>
                    <select id="report_employee" name="employee_id" class="form-select">
                        <option value="">Semua ASN</option>
                        @foreach ($employeesForFilter as $employee)
                            <option value="{{ $employee->id }}" @selected((string) $employeeId === (string) $employee->id)>{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            @if (in_array($type, ['assets', 'rooms'], true))
                <div class="col-md-3">
                    <label class="form-label" for="report_room">Ruangan</label>
                    <select id="report_room" name="room_id" class="form-select">
                        <option value="">Semua ruangan</option>
                        @foreach ($roomsForFilter as $room)
                            <option value="{{ $room->id }}" @selected((string) $roomId === (string) $room->id)>{{ $room->code }} — {{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            @if ($type === 'activities')
                <div class="col-md-3"><label class="form-label" for="report_from">Dari tanggal</label><input id="report_from" name="from" type="date" class="form-control" value="{{ $from }}"></div>
                <div class="col-md-3"><label class="form-label" for="report_to">Sampai tanggal</label><input id="report_to" name="to" type="date" class="form-control" value="{{ $to }}"></div>
            @endif
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Tampilkan</button>
                <a href="{{ route('umpeg.management.reports', ['type' => $type]) }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="text-center mb-4">
            <h2 class="panel-title mb-1">
                @switch($type)
                    @case('employees') Daftar Barang per ASN @break
                    @case('rooms') Daftar Barang per Ruangan @break
                    @case('activities') Riwayat Aktivitas Pengelolaan @break
                    @default Daftar Inventaris Barang
                @endswitch
            </h2>
            <div class="muted">E-BMD Bakesbangpol Kabupaten Tanah Laut</div>
        </div>

        @if ($type === 'assets')
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead><tr><th>No.</th><th>Kode</th><th>Nama barang</th><th>Kategori</th><th>Kondisi</th><th>Penanggung jawab</th><th>Ruangan</th></tr></thead>
                    <tbody>
                        @forelse ($assets as $index => $asset)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $asset->asset_code ?: '—' }}</td>
                                <td>{{ $asset->name }}</td>
                                <td>{{ ucfirst($asset->category) }}</td>
                                <td>{{ $asset->condition_status ?: '—' }}</td>
                                <td>{{ $asset->responsibility?->employee?->name ?: 'Belum ditetapkan' }}</td>
                                <td>{{ $asset->room?->name ?: 'Belum ditentukan' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-4">Tidak ada data barang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="small text-end">Jumlah barang: <strong>{{ $assets->count() }}</strong></div>
        @elseif ($type === 'employees')
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead><tr><th>No.</th><th>NIP</th><th>Nama / Jabatan</th><th>Ruangan</th><th>Barang tanggung jawab</th></tr></thead>
                    <tbody>
                        @forelse ($employees as $index => $employee)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $employee->employee_number ?: '—' }}</td>
                                <td>{{ $employee->name }}<div class="small text-muted">{{ $employee->position ?: '—' }}</div></td>
                                <td>{{ $employee->room?->name ?: '—' }}</td>
                                <td>
                                    @forelse ($employee->assetResponsibilities as $responsibility)
                                        <div>{{ $responsibility->asset->name }} <span class="text-muted">({{ $responsibility->asset->room?->name ?: 'Tanpa ruangan' }})</span></div>
                                    @empty
                                        —
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4">Tidak ada data ASN.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="small text-end">Jumlah ASN: <strong>{{ $employees->count() }}</strong></div>
        @elseif ($type === 'rooms')
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead><tr><th>No.</th><th>Ruangan</th><th>Lokasi</th><th>Barang</th></tr></thead>
                    <tbody>
                        @forelse ($rooms as $index => $room)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $room->code }} — {{ $room->name }}</td>
                                <td>{{ $room->building ?: '—' }}{{ $room->floor ? ' · '.$room->floor : '' }}</td>
                                <td>
                                    @forelse ($room->assets as $asset)
                                        <div>{{ $asset->name }} <span class="text-muted">— {{ $asset->responsibility?->employee?->name ?: 'Belum ada penanggung jawab' }}</span></div>
                                    @empty
                                        —
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4">Tidak ada data ruangan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="small text-end">Jumlah ruangan: <strong>{{ $rooms->count() }}</strong></div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th></tr></thead>
                    <tbody>
                        @forelse ($activities as $activity)
                            <tr>
                                <td class="text-nowrap">{{ $activity->created_at->format('d-m-Y H:i:s') }}</td>
                                <td>{{ $activity->user?->name ?: 'Pengguna tidak diketahui' }}</td>
                                <td>{{ $activity->description }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4">Belum ada aktivitas pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="small text-end">Aktivitas ditampilkan (maksimal 500 terbaru): <strong>{{ $activities->count() }}</strong></div>
        @endif
    </section>
@endsection
