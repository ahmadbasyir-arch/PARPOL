<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Realisasi Pemeliharaan dari Excel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f3f5f8; color:#263445; font-family:Arial,sans-serif; }
        .page { max-width:1600px; margin:30px auto; padding:0 18px; }
        .panel { background:#fff; border:1px solid #e8edf2; border-radius:12px; padding:22px; margin-bottom:18px; }
        .table { font-size:12px; }
        @media print { .no-print { display:none !important; } body { background:white; } .page { max-width:none; margin:0; padding:0; } .panel { border:0; padding:0; } }
    </style>
</head>
<body>
<main class="page">
    <header class="d-flex justify-content-between align-items-center gap-3 mb-3 no-print">
        <div>
            <h1 class="h3 fw-bold mb-1">Realisasi Pemeliharaan dari Excel</h1>
            <div class="text-secondary">Dikelola oleh {{ $admin->name }}</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('umpeg.pemeliharaan.admin.dashboard') }}">Kembali</a>
            <button type="button" class="btn btn-outline-primary" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </header>

    @if ($import)
        <section class="panel">
            <div class="fw-semibold">{{ $import->source_filename }}</div>
            <div class="text-secondary small">
                Diimpor {{ \Illuminate\Support\Carbon::parse($import->imported_at)->format('d-m-Y H:i') }}
                · {{ number_format($import->maintenance_entry_count) }} baris pemeliharaan
                · {{ number_format($import->source_row_count) }} baris sumber tersimpan
            </div>
            @if ($archiveSheetCount > 0)
                <div class="alert alert-info mt-3 mb-0">
                    {{ $archiveSheetCount }} sheet non-pemeliharaan tetap tersimpan sebagai arsip sumber dan tidak dicampurkan ke laporan ini.
                </div>
            @endif
        </section>
    @else
        <section class="panel"><div class="alert alert-warning mb-0">Belum ada workbook pemeliharaan yang diimpor.</div></section>
    @endif

    <section class="panel no-print">
        <form method="GET" action="{{ route('umpeg.pemeliharaan.admin.workbook') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="sheet_id" class="form-label">Sub kegiatan</label>
                <select id="sheet_id" name="sheet_id" class="form-select">
                    <option value="">Semua sub kegiatan</option>
                    @foreach ($sheets as $sheet)
                        <option value="{{ $sheet->id }}" @selected((string) ($filters['sheet_id'] ?? '') === (string) $sheet->id)>
                            {{ $sheet->sheet_name }} · {{ $sheet->sub_activity_code }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="row_type" class="form-label">Jenis baris</label>
                <select id="row_type" name="row_type" class="form-select">
                    <option value="">Semua</option>
                    <option value="detail" @selected(($filters['row_type'] ?? '') === 'detail')>Rincian</option>
                    <option value="summary" @selected(($filters['row_type'] ?? '') === 'summary')>Ringkasan</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary">Terapkan</button>
                <a class="btn btn-outline-secondary" href="{{ route('umpeg.pemeliharaan.admin.workbook') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="text-secondary small mb-3">Baris {{ $entries->firstItem() ?? 0 }}–{{ $entries->lastItem() ?? 0 }} dari {{ $entries->total() }} baris. Nilai pagu dan realisasi ditampilkan per baris; baris ringkasan tidak dijumlahkan ulang.</div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Sheet / baris</th>
                        <th>Kode rekening / uraian</th>
                        <th>Aset / spesifikasi</th>
                        <th>DPA</th>
                        <th>Realisasi</th>
                        <th>Jenis / penyedia</th>
                        <th>Bukti & administrasi</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr>
                            <td>{{ $entry->sheet_name }} · {{ $entry->source_row }}<br><span class="badge text-bg-secondary">{{ $entry->row_type === 'detail' ? 'Rincian' : 'Ringkasan' }}</span></td>
                            <td>{{ $entry->account_code ?: '—' }}<br>{{ $entry->description ?: '—' }}</td>
                            <td>
                                {{ $entry->asset_name ?: '—' }}
                                @if ($entry->asset_code || $entry->asset_register_number)
                                    <br><small>{{ $entry->asset_code ?: '—' }} / {{ $entry->asset_register_number ?: '—' }}</small>
                                @endif
                                @if ($entry->asset_location || $entry->asset_brand || $entry->asset_specification)
                                    <br><small>{{ collect([$entry->asset_location, $entry->asset_brand, $entry->asset_specification])->filter()->implode(' · ') }}</small>
                                @endif
                            </td>
                            <td>
                                @if ($entry->dpa_amount !== null)
                                    Rp {{ number_format((float) $entry->dpa_amount, 0, ',', '.') }}
                                    @if ($entry->dpa_volume !== null)
                                        <br><small>{{ $entry->dpa_volume }} {{ $entry->dpa_unit }}</small>
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($entry->realized_amount !== null)
                                    Rp {{ number_format((float) $entry->realized_amount, 0, ',', '.') }}
                                    @if ($entry->realized_volume !== null)
                                        <br><small>{{ $entry->realized_volume }} {{ $entry->realized_unit }}</small>
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $entry->maintenance_type ?: '—' }}<br><small>{{ $entry->service_provider ?: '—' }}</small></td>
                            <td>
                                Nota/SPK: {{ $entry->receipt_spk_number ?: '—' }} {{ $entry->receipt_spk_date ?: '' }}<br>
                                BKU: {{ $entry->bku_receipt_number ?: '—' }} {{ $entry->bku_receipt_date ?: '' }}<br>
                                SPM: {{ $entry->spm_number ?: '—' }} {{ $entry->spm_date ?: '' }}<br>
                                SP2D: {{ $entry->sp2d_number ?: '—' }} {{ $entry->sp2d_date ?: '' }}
                            </td>
                            <td>{{ $entry->notes ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada data sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="no-print">{{ $entries->links() }}</div>
    </section>
</main>
</body>
</html>
