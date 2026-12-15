@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Dokumen')
@section('heading', 'Dokumen E-BMD')

@section('content')
    <section class="panel mb-4">
        <h2 class="panel-title">Unggah Dokumen</h2>
        <p class="muted">Format: PDF, JPG, PNG, DOC, DOCX, XLS, XLSX. Maksimal ukuran 20 MB. File disimpan privat dan unduhan memerlukan login UMPEG.</p>
        <form method="POST" action="{{ route('umpeg.management.documents.store') }}" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-md-4"><label class="form-label" for="document_title">Nama dokumen</label><input id="document_title" name="title" class="form-control" value="{{ old('title') }}" required maxlength="255"></div>
            <div class="col-md-3"><label class="form-label" for="document_type">Jenis dokumen</label><input id="document_type" name="document_type" class="form-control" value="{{ old('document_type') }}" placeholder="Contoh: Berita acara" required maxlength="80"></div>
            <div class="col-md-5"><label class="form-label" for="document_file">Pilih file</label><input id="document_file" name="file" type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" required></div>
            <div class="col-md-6"><label class="form-label" for="document_loan">Transaksi peminjaman (opsional)</label><select id="document_loan" name="loan_id" class="form-select"><option value="">Tidak terkait transaksi</option>@foreach ($loans as $loan)<option value="{{ $loan->id }}" @selected(old('loan_id', request('loan_id')) == $loan->id)>#{{ $loan->id }} · {{ $loan->employee->name }} · {{ $loan->asset->name }} · {{ $loan->borrowed_at->format('d-m-Y') }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label" for="document_asset">Barang (wajib bila tidak memilih transaksi)</label><select id="document_asset" name="asset_id" class="form-select"><option value="">Pilih barang</option>@foreach ($assets as $asset)<option value="{{ $asset->id }}" @selected(old('asset_id') == $asset->id)>{{ $asset->name }}{{ $asset->asset_code ? ' — '.$asset->asset_code : '' }}</option>@endforeach</select></div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-upload me-1"></i>Unggah Dokumen</button></div>
        </form>
    </section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="panel-title mb-0">Dokumen Tersimpan</h2><span class="badge text-bg-primary">{{ number_format($documents->total()) }} file</span></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Dokumen</th><th>Jenis</th><th>Barang</th><th>Transaksi</th><th>Ukuran</th><th>Diunggah</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($documents as $document)
                    <tr>
                        <td><strong>{{ $document->title }}</strong><div class="small text-muted">{{ $document->original_name }}</div></td>
                        <td>{{ $document->document_type }}</td>
                        <td>{{ $document->asset?->name ?: '—' }}</td>
                        <td>{{ $document->loan ? '#'.$document->loan->id.' · '.$document->loan->employee->name : '—' }}</td>
                        <td>{{ number_format($document->file_size / 1024, 1) }} KB</td>
                        <td>{{ $document->created_at->format('d-m-Y H:i') }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('umpeg.management.documents.download', $document) }}"><i class="bi bi-download"></i><span class="visually-hidden">Unduh {{ $document->title }}</span></a>
                            <form method="POST" action="{{ route('umpeg.management.documents.destroy', $document) }}" class="d-inline" onsubmit="return confirm('Hapus dokumen ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada dokumen yang diunggah.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $documents->links() }}
    </section>
@endsection
