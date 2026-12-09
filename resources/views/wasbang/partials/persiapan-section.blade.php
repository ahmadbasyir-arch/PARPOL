<!-- Administrasi Pra-Keberangkatan Dinas Luar: SPPD & Surat Pemberitahuan ke Sekolah -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5" id="persiapan-berangkat" style="border-top: 4px solid #0f766e !important;">
    <div class="p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="p-3 rounded-circle bg-success-subtle text-success fs-3 shadow-sm">
                <i class="bi bi-envelope-paper-fill"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <span class="badge bg-success-subtle text-success fw-bold px-3 py-1 rounded-pill text-uppercase" style="font-size: 0.72rem;">
                        <i class="bi bi-briefcase-fill me-1"></i> Persiapan Pra-Keberangkatan Dinas Luar
                    </span>
                    @if(($persiapanPendingCount ?? 0) > 0)
                        <span class="badge bg-warning text-dark fw-bold px-2 py-1 rounded-pill">
                            <i class="bi bi-clock-history me-1"></i> {{ $persiapanPendingCount }} Menunggu Pengesahan
                        </span>
                    @endif
                    @if(($persiapanSiapCount ?? 0) > 0)
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 rounded-pill">
                            <i class="bi bi-send-check-fill me-1"></i> {{ $persiapanSiapCount }} Siap Berangkat
                        </span>
                    @endif
                </div>
                <h4 class="fw-bold text-dark m-0">SPPD &amp; Surat Pemberitahuan ke Sekolah (Penjaringan Paskibraka / Dinas Luar)</h4>
                <p class="text-muted small m-0 mt-1" style="max-width: 820px;">
                    Sebelum tim Bakesbangpol berangkat melaksanakan <strong>Penjaringan Calon Paskibraka</strong> maupun kunjungan dinas ke sekolah/pesantren, staf menyiapkan <strong>SPPD</strong> dan <strong>Surat Pemberitahuan Resmi ke Sekolah Tujuan</strong> untuk disahkan dan dicetak terlebih dahulu.
                </p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-success px-3 py-2 fw-bold rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPersiapan">
                <i class="bi bi-plus-circle-fill me-1"></i> Buat SPPD &amp; Surat Sekolah
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 4%;" class="text-center">No</th>
                    <th style="width: 24%;">Sekolah Tujuan &amp; Jadwal</th>
                    <th style="width: 22%;">Nomor SPPD &amp; Surat Sekolah</th>
                    <th style="width: 20%;">Tim Petugas &amp; Maksud</th>
                    <th style="width: 12%;" class="text-center">Status</th>
                    <th style="width: 18%;" class="text-center">Cetak &amp; Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPersiapan ?? [] as $idx => $p)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $idx + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark" style="font-size: 0.94rem;">
                                <i class="bi bi-building-fill text-danger me-1"></i> {{ $p->sekolah_tujuan }}
                            </div>
                            <div class="small text-muted mb-1">{{ $p->alamat_tujuan ?: 'Kabupaten Tanah Laut' }}</div>
                            <span class="badge bg-light text-dark border fw-semibold" style="font-size: 0.74rem;">
                                <i class="bi bi-calendar-event text-primary me-1"></i> {{ $p->tanggal_berangkat_formatted }}
                                @if($p->waktu_kunjungan) &bull; {{ $p->waktu_kunjungan }} @endif
                            </span>
                            <div class="small text-success fw-semibold mt-1" style="font-size: 0.74rem;">
                                {{ $p->jenis_kegiatan }}
                            </div>
                        </td>
                        <td>
                            <div class="mb-1">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">No. SPPD:</small>
                                <code class="text-danger fw-bold" style="font-size: 0.76rem;">{{ $p->nomor_sppd }}</code>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.7rem;">No. Surat Pemberitahuan:</small>
                                <code class="text-primary fw-bold" style="font-size: 0.76rem;">{{ $p->nomor_surat_pemberitahuan }}</code>
                            </div>
                            @if($p->file_sppd || $p->file_surat_pemberitahuan)
                                <div class="mt-1 d-flex flex-wrap gap-1">
                                    @if($p->file_sppd)
                                        <a href="{{ route('wasbang.persiapan.download', ['id' => $p->id, 'jenis' => 'sppd']) }}" class="badge bg-danger-subtle text-danger text-decoration-none border border-danger-subtle">
                                            <i class="bi bi-download me-1"></i>Scan SPPD
                                        </a>
                                    @endif
                                    @if($p->file_surat_pemberitahuan)
                                        <a href="{{ route('wasbang.persiapan.download', ['id' => $p->id, 'jenis' => 'pemberitahuan']) }}" class="badge bg-primary-subtle text-primary text-decoration-none border border-primary-subtle">
                                            <i class="bi bi-download me-1"></i>Scan Surat
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="small text-dark fw-semibold mb-1" style="white-space: pre-line; font-size: 0.78rem; line-height: 1.35;">{{ Str::limit($p->petugas_berangkat, 100) }}</div>
                            <div class="small text-muted" style="font-size: 0.74rem;">
                                <i class="bi bi-car-front-fill me-1"></i>{{ $p->alat_angkut }} ({{ $p->lama_hari }} Hari)
                            </div>
                        </td>
                        <td class="text-center">
                            @if($p->isPersiapan())
                                <span class="badge bg-warning text-dark fw-bold px-2 py-1 rounded-pill mb-1">
                                    <i class="bi bi-hourglass-split me-1"></i> Persiapan
                                </span>
                                <small class="d-block text-muted" style="font-size: 0.7rem;">Menunggu Kabid/Kaban</small>
                            @elseif($p->isSiapBerangkat())
                                <span class="badge bg-success fw-bold px-2 py-1 rounded-pill mb-1">
                                    <i class="bi bi-check-circle-fill me-1"></i> Siap Berangkat
                                </span>
                                @if($p->approver)
                                    <small class="d-block text-muted" style="font-size: 0.7rem;">Sah: {{ Str::limit($p->approver->name, 20) }}</small>
                                @endif
                            @else
                                <span class="badge bg-secondary fw-bold px-2 py-1 rounded-pill mb-1">
                                    <i class="bi bi-flag-fill me-1"></i> Terlaksana
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1 flex-wrap mb-1">
                                <a href="{{ route('wasbang.persiapan.cetak_sppd', $p->id) }}" target="_blank" class="btn btn-danger btn-sm px-2 py-1 fw-semibold" title="Cetak Lembar Resmi SPPD (A4)">
                                    <i class="bi bi-printer-fill me-1"></i> SPPD
                                </a>
                                <a href="{{ route('wasbang.persiapan.cetak_pemberitahuan', $p->id) }}" target="_blank" class="btn btn-primary btn-sm px-2 py-1 fw-semibold" title="Cetak Surat Pemberitahuan ke Sekolah (A4)">
                                    <i class="bi bi-envelope-check-fill me-1"></i> Surat Sekolah
                                </a>
                            </div>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                @if((auth()->user()->isKabidWasbang() || auth()->user()->isKaban() || auth()->user()->isAdmin()) && $p->isPersiapan())
                                    <form action="{{ route('wasbang.persiapan.setujui', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm px-2 py-0" title="Sahkan Siap Berangkat" style="font-size: 0.74rem;">
                                            <i class="bi bi-patch-check-fill me-1"></i> Sahkan
                                        </button>
                                    </form>
                                @endif

                                @if($p->isSiapBerangkat())
                                    <form action="{{ route('wasbang.persiapan.selesai', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-secondary btn-sm px-2 py-0" title="Tandai Kunjungan Sudah Terlaksana" style="font-size: 0.74rem;">
                                            <i class="bi bi-check2-all me-1"></i> Selesai
                                        </button>
                                    </form>
                                @endif

                                <button type="button" class="btn btn-outline-success btn-sm px-2 py-0" data-bs-toggle="modal" data-bs-target="#modalEditPersiapan{{ $p->id }}" title="Edit / Upload Scan SPPD &amp; Surat" style="font-size: 0.74rem;">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                @if(auth()->user()->isStafWasbang() || auth()->user()->isAdmin())
                                    <form action="{{ route('wasbang.persiapan.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data persiapan SPPD & Surat Pemberitahuan ke {{ $p->sekolah_tujuan }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-2 py-0" title="Hapus" style="font-size: 0.74rem;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-envelope-paper fs-2 d-block mb-1 text-secondary"></i>
                            Belum ada data persiapan SPPD &amp; Surat Pemberitahuan ke sekolah. Klik <strong>Buat SPPD &amp; Surat Sekolah</strong> sebelum keberangkatan dinas luar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Persiapan SPPD & Surat Pemberitahuan ke Sekolah -->
<div class="modal fade" id="modalTambahPersiapan" tabindex="-1" aria-labelledby="modalTambahPersiapanLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-success text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-envelope-paper-fill fs-3"></i>
                    <div>
                        <h5 class="modal-title fw-bold m-0" id="modalTambahPersiapanLabel">Buat Persiapan Pra-Keberangkatan (SPPD &amp; Surat Pemberitahuan Sekolah)</h5>
                        <small class="text-white-50">Lengkapi data keberangkatan sebelum tim Bakesbangpol turun ke sekolah untuk Penjaringan Paskibraka / kegiatan Wasbang.</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('wasbang.persiapan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4" style="max-height: 75vh; overflow-y: auto;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Nomor SPPD <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_sppd" class="form-control rounded-3" value="{{ old('nomor_sppd', $nextNomorSppd ?? '094 / 001 / SPPD-WASBANG / BAKESBANGPOL / ' . date('Y')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Nomor Surat Pemberitahuan ke Sekolah <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_surat_pemberitahuan" class="form-control rounded-3" value="{{ old('nomor_surat_pemberitahuan', $nextNomorPemberitahuan ?? '200.1 / 001 / WASBANG-BAKESBANGPOL / ' . date('Y')) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Jenis / Kategori Kegiatan <span class="text-danger">*</span></label>
                            <select name="jenis_kegiatan" class="form-select rounded-3" required>
                                @foreach($kategoriList ?? [] as $kat)
                                    <option value="{{ $kat }}" {{ $kat === 'Penjaringan & Seleksi Paskibraka (SMA/SMK/Pesantren)' ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Kaitkan dengan Arsip Kegiatan (Opsional)</label>
                            <select name="wasbang_kegiatan_id" class="form-select rounded-3">
                                <option value="">-- Belum Ada / Jadwal Baru Sebelum Berangkat --</option>
                                @foreach($kegiatans ?? [] as $kg)
                                    <option value="{{ $kg->id }}">{{ $kg->nama_kegiatan }} ({{ \Carbon\Carbon::parse($kg->tanggal)->format('d/m/Y') }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Nama Sekolah / Instansi Tujuan <span class="text-danger">*</span></label>
                            <input type="text" name="sekolah_tujuan" class="form-control rounded-3" placeholder="Contoh: SMAN 1 Kintap / SMKN 1 Pelaihari / MA Darussalam" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Kepada Yth. (Penerima Surat Pemberitahuan)</label>
                            <input type="text" name="kepada_yth" class="form-control rounded-3" placeholder="Contoh: Kepala SMAN 1 Kintap (Kosongkan untuk otomatis: Kepala [Nama Sekolah])">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small">Alamat Lengkap Sekolah / Lokasi Tujuan</label>
                            <input type="text" name="alamat_tujuan" class="form-control rounded-3" placeholder="Contoh: Jl. Ahmad Yani, Kec. Kintap, Kab. Tanah Laut">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small">Tanggal Surat Dibuat <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_surat" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small">Tanggal Berangkat <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_berangkat" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small">Tanggal Kembali <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_kembali" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark small">Waktu Kunjungan</label>
                            <input type="text" name="waktu_kunjungan" class="form-control rounded-3" value="08:30 - 12:30 WITA">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small">Maksud Perjalanan Dinas <span class="text-danger">*</span></label>
                            <textarea name="maksud_perjalanan" rows="2" class="form-control rounded-3" required>Melaksanakan sosialisasi dan penjaringan calon Pasukan Pengibar Bendera Pusaka (Paskibraka) Kabupaten Tanah Laut Tahun {{ date('Y') }} beserta pembekalan wawasan kebangsaan.</textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small">Daftar Nama / NIP Petugas &amp; Tim yang Berangkat <span class="text-danger">*</span></label>
                            <textarea name="petugas_berangkat" rows="3" class="form-control rounded-3" required>1. Auranti Muraya Purihaningrum, S.STP. (Kabid Wasbang / NIP. 198605022004122001)
2. Staf Pelaksana Bidang Wasbang (NIP. 19951015 202203 1 002)
3. Tim Pamong &amp; Pelatih Paskibraka Kabupaten Tanah Laut</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small">Alat Angkut</label>
                            <input type="text" name="alat_angkut" class="form-control rounded-3" value="Kendaraan Dinas Roda Empat">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small">Sasaran / Perkiraan Peserta di Sekolah</label>
                            <input type="text" name="perkiraan_peserta" class="form-control rounded-3" value="Siswa-Siswi Kelas X SMA/SMK/MA">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small">Mata Anggaran (DPA)</label>
                            <input type="text" name="mata_anggaran" class="form-control rounded-3" value="DPA Bakesbangpol Kab. Tanah Laut TA {{ date('Y') }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark small">Catatan Persiapan untuk Sekolah Tujuan</label>
                            <textarea name="catatan_persiapan" rows="2" class="form-control rounded-3" placeholder="Contoh: Mohon pihak sekolah menyiapkan aula/lapangan dan mengoordinasikan siswa kelas X berpakaian olahraga.">Mohon pihak sekolah menyiapkan aula atau lapangan sekolah serta mengoordinasikan siswa-siswi kelas X yang berminat mengikuti seleksi Paskibraka agar mengenakan pakaian olahraga sekolah.</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small"><i class="bi bi-file-earmark-pdf text-danger me-1"></i> Unggah Scan SPPD Bertanda Tangan (Opsional)</label>
                            <input type="file" name="file_sppd" class="form-control rounded-3" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small"><i class="bi bi-file-earmark-pdf text-primary me-1"></i> Unggah Scan Surat Pemberitahuan Stempel (Opsional)</label>
                            <input type="file" name="file_surat_pemberitahuan" class="form-control rounded-3" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4 fw-bold shadow">
                        <i class="bi bi-save-fill me-1"></i> Simpan &amp; Siapkan Cetak SPPD + Surat Sekolah
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals Edit Persiapan -->
@foreach($daftarPersiapan ?? [] as $p)
    <div class="modal fade" id="modalEditPersiapan{{ $p->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header bg-dark text-white p-4">
                    <div>
                        <h5 class="modal-title fw-bold m-0">Edit Persiapan SPPD &amp; Surat Pemberitahuan</h5>
                        <small class="text-white-50">Tujuan: {{ $p->sekolah_tujuan }}</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('wasbang.persiapan.update', $p->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4" style="max-height: 75vh; overflow-y: auto;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">Nomor SPPD <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_sppd" class="form-control rounded-3" value="{{ $p->nomor_sppd }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">Nomor Surat Pemberitahuan <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_surat_pemberitahuan" class="form-control rounded-3" value="{{ $p->nomor_surat_pemberitahuan }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">Jenis / Kategori Kegiatan <span class="text-danger">*</span></label>
                                <select name="jenis_kegiatan" class="form-select rounded-3" required>
                                    @foreach($kategoriList ?? [] as $kat)
                                        <option value="{{ $kat }}" {{ $p->jenis_kegiatan === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">Kaitkan dengan Arsip Kegiatan (Opsional)</label>
                                <select name="wasbang_kegiatan_id" class="form-select rounded-3">
                                    <option value="">-- Belum Ada --</option>
                                    @foreach($kegiatans ?? [] as $kg)
                                        <option value="{{ $kg->id }}" {{ $p->wasbang_kegiatan_id == $kg->id ? 'selected' : '' }}>{{ $kg->nama_kegiatan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">Nama Sekolah Tujuan <span class="text-danger">*</span></label>
                                <input type="text" name="sekolah_tujuan" class="form-control rounded-3" value="{{ $p->sekolah_tujuan }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">Kepada Yth.</label>
                                <input type="text" name="kepada_yth" class="form-control rounded-3" value="{{ $p->kepada_yth }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark small">Alamat Sekolah Tujuan</label>
                                <input type="text" name="alamat_tujuan" class="form-control rounded-3" value="{{ $p->alamat_tujuan }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-dark small">Tanggal Surat</label>
                                <input type="date" name="tanggal_surat" class="form-control rounded-3" value="{{ optional($p->tanggal_surat)->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-dark small">Tanggal Berangkat</label>
                                <input type="date" name="tanggal_berangkat" class="form-control rounded-3" value="{{ optional($p->tanggal_berangkat)->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-dark small">Tanggal Kembali</label>
                                <input type="date" name="tanggal_kembali" class="form-control rounded-3" value="{{ optional($p->tanggal_kembali)->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-dark small">Waktu Kunjungan</label>
                                <input type="text" name="waktu_kunjungan" class="form-control rounded-3" value="{{ $p->waktu_kunjungan }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark small">Maksud Perjalanan Dinas</label>
                                <textarea name="maksud_perjalanan" rows="2" class="form-control rounded-3" required>{{ $p->maksud_perjalanan }}</textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark small">Petugas yang Berangkat</label>
                                <textarea name="petugas_berangkat" rows="3" class="form-control rounded-3" required>{{ $p->petugas_berangkat }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small">Alat Angkut</label>
                                <input type="text" name="alat_angkut" class="form-control rounded-3" value="{{ $p->alat_angkut }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small">Sasaran / Perkiraan Peserta</label>
                                <input type="text" name="perkiraan_peserta" class="form-control rounded-3" value="{{ $p->perkiraan_peserta }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small">Mata Anggaran</label>
                                <input type="text" name="mata_anggaran" class="form-control rounded-3" value="{{ $p->mata_anggaran }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark small">Catatan Persiapan untuk Sekolah</label>
                                <textarea name="catatan_persiapan" rows="2" class="form-control rounded-3">{{ $p->catatan_persiapan }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">Ganti / Unggah Scan SPPD (PDF/Word/Gambar)</label>
                                <input type="file" name="file_sppd" class="form-control rounded-3" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">Ganti / Unggah Scan Surat Pemberitahuan</label>
                                <input type="file" name="file_surat_pemberitahuan" class="form-control rounded-3" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success px-4 fw-bold">
                            <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
