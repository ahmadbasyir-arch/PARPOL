@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'KIR '.$inspection->document_number)
@section('heading', 'Pemeriksaan KIR')

@section('header-actions')
    <div class="d-flex gap-2 no-print">
        <a href="{{ route('umpeg.management.kir') }}" class="btn btn-outline-secondary">Kembali</a>
        <button class="btn btn-primary" type="button" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak KIR</button>
    </div>
@endsection

@push('styles')
    <style>
        .kir-document { color:#111; }
        .kir-document .table th,.kir-document .table td { border:1px solid #333; font-size:11px; vertical-align:middle; }
        .kir-check { width:20px; height:20px; }
        @media print {
            @page { size:A4 landscape; margin:12mm; }
            .kir-document { font-size:10pt; }
            .kir-document .table th,.kir-document .table td { font-size:9pt; padding:4px; }
            .kir-document .form-select,.kir-document textarea { border:0; appearance:none; padding:0; background:none; color:#111; }
            .kir-document input[type=checkbox] { appearance:none; width:15px; height:15px; border:1px solid #111; margin:0; }
            .kir-document input[type=checkbox]:checked::after { content:"✓"; display:block; font-size:14px; line-height:13px; text-align:center; }
            .kir-document tr { break-inside:avoid; }
        }
    </style>
@endpush

@section('content')
    <section class="panel kir-document">
        <div class="text-center mb-4">
            <div class="fw-bold">PEMERINTAH KABUPATEN TANAH LAUT</div>
            <div class="fw-bold">BADAN KESATUAN BANGSA DAN POLITIK</div>
            <h2 class="h5 fw-bold text-decoration-underline mt-3 mb-1">KARTU INVENTARIS RUANGAN (KIR)</h2>
            <div>Nomor: {{ $inspection->document_number }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6"><strong>Ruangan:</strong> {{ $inspection->room->name }} ({{ $inspection->room->code }})</div>
            <div class="col-md-6"><strong>Gedung / Lantai:</strong> {{ $inspection->room->building ?: '—' }} / {{ $inspection->room->floor ?: '—' }}</div>
            <div class="col-md-6"><strong>Tanggal pemeriksaan:</strong> {{ $inspection->inspection_date->format('d-m-Y') }}</div>
            <div class="col-md-6"><strong>Pemeriksa:</strong> {{ $inspection->inspector?->name ?: '—' }}</div>
        </div>

        <form method="POST" action="{{ route('umpeg.management.kir.update', $inspection) }}">
            @csrf @method('PUT')
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr><th>No.</th><th>Kode / Register</th><th>Nama Barang</th><th>Merk / Tipe</th><th>Kondisi di KIB</th><th>Sudah Dicek</th><th>Ditemukan</th><th>Kondisi Saat Cek</th><th>Catatan</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($inspection->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}<input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}"></td>
                            <td>{{ $item->asset_code ?: '—' }}<div class="small text-muted">{{ $item->register_number ?: '' }}</div></td>
                            <td>{{ $item->asset_name }}</td>
                            <td>{{ $item->brand ?: '—' }}</td>
                            <td>{{ $item->condition_before ?: '—' }}</td>
                            <td class="text-center">
                                <input type="hidden" name="items[{{ $index }}][is_checked]" value="0">
                                <input class="form-check-input kir-check" type="checkbox" name="items[{{ $index }}][is_checked]" value="1" @checked($item->is_checked) aria-label="Barang {{ $item->asset_name }} sudah diperiksa">
                            </td>
                            <td class="text-center">
                                <input type="hidden" name="items[{{ $index }}][is_found]" value="0">
                                <input class="form-check-input kir-check" type="checkbox" name="items[{{ $index }}][is_found]" value="1" @checked($item->is_found) aria-label="Barang {{ $item->asset_name }} ditemukan">
                            </td>
                            <td>
                                <select name="items[{{ $index }}][condition_after]" class="form-select form-select-sm">
                                    <option value="">Pilih kondisi</option>
                                    @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat', 'Tidak Diketahui'] as $condition)
                                        <option value="{{ $condition }}" @selected($item->condition_after === $condition)>{{ $condition }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input name="items[{{ $index }}][notes]" class="form-control form-control-sm" value="{{ $item->notes }}" maxlength="1000" aria-label="Catatan {{ $item->asset_name }}"></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mb-3">
                <label class="form-label" for="inspection_notes">Catatan pemeriksaan</label>
                <textarea id="inspection_notes" name="notes" rows="2" class="form-control">{{ $inspection->notes }}</textarea>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
                <small class="muted">{{ $inspection->items->where('is_checked', true)->count() }} dari {{ $inspection->items->count() }} barang sudah dicek. Simpan hasil sebelum mencetak.</small>
                <button class="btn btn-success" type="submit"><i class="bi bi-check2-circle me-1"></i>Simpan Hasil Pemeriksaan</button>
            </div>
        </form>

        <div class="row text-center mt-5 pt-4">
            <div class="col-6"><div>Mengetahui,</div><div>Pengelola Barang</div><div style="height:70px"></div><div>(........................................)</div></div>
            <div class="col-6"><div>{{ $inspection->room->name }}, {{ $inspection->inspection_date->format('d-m-Y') }}</div><div>Pemeriksa</div><div style="height:70px"></div><div><strong>{{ $inspection->inspector?->name ?: '........................................' }}</strong></div></div>
        </div>
    </section>
@endsection
