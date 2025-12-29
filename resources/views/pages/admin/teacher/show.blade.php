@extends('pages.layouts.admin')

@section('title', 'Detail Data Guru')
@section('description', 'Berikut adalah informasi lengkap mengenai data guru yang telah tercatat.')

@section('content')
<section class="section">
    <!-- Card Informasi Guru -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0 fw-bold text-navy">
                <i class="bi bi-person-fill me-2"></i>Detail Data Guru
            </h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.teacher.document.upload', $teacher->id) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-cloud-upload me-1"></i>Upload Dokumen
                </a>
                <a href="{{ route('admin.teacher.edit', $teacher->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square me-1"></i>Edit
                </a>
                <button onclick="window.history.back()" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </button>
            </div>
        </div>
        <div class="card-body p-4">
            <!-- Status Badge -->
            <div class="mb-4">
                @if($teacher->is_active)
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>Guru Aktif
                    </span>
                @else
                    <span class="badge bg-secondary fs-6 px-3 py-2">
                        <i class="bi bi-x-circle me-1"></i>Tidak Aktif
                    </span>
                @endif
            </div>

            <div class="row g-4">
                <!-- Kolom Kiri -->
                <div class="col-md-6">
                    <!-- NIP -->
                    <div class="mb-4">
                        <label class="text-muted small mb-1">NIP</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-card-text text-primary me-2 fs-5 d-flex"></i>
                            <h6 class="mb-0 fw-semibold d-flex">{{ $teacher->nip }}</h6>
                        </div>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="mb-4">
                        <label class="text-muted small mb-1">Nama Lengkap</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-badge text-primary me-2 fs-5 d-flex"></i>
                            <h6 class="mb-0 fw-semibold d-flex">{{ $teacher->name }}</h6>
                        </div>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="mb-4">
                        <label class="text-muted small mb-1">Tanggal Lahir</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-event text-primary me-2 fs-5 d-flex"></i>
                            <h6 class="mb-0 fw-semibold d-flex">
                                {{ \Carbon\Carbon::parse($teacher->birthdate)->format('d F Y') }}
                                <span class="text-muted small">({{ \Carbon\Carbon::parse($teacher->birthdate)->age }} tahun)</span>
                            </h6>
                        </div>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="mb-4">
                        <label class="text-muted small mb-1">Jenis Kelamin</label>
                        <div class="d-flex align-items-center">
                            <i class="bi {{ $teacher->gender == 'male' ? 'bi-gender-male' : 'bi-gender-female' }} text-primary me-2 fs-5 d-flex"></i>
                            <h6 class="mb-0 fw-semibold d-flex">
                                {{ $teacher->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                            </h6>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-md-6">
                    <!-- Mata Pelajaran -->
                    <div class="mb-4">
                        <label class="text-muted small mb-1">Mata Pelajaran</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-book text-primary me-2 fs-5 d-flex"></i>
                            <h6 class="mb-0 fw-semibold d-flex">{{ $teacher->subject }}</h6>
                        </div>
                    </div>

                    <!-- Pendidikan Terakhir -->
                    <div class="mb-4">
                        <label class="text-muted small mb-1">Pendidikan Terakhir</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-mortarboard text-primary me-2 fs-5 d-flex"></i>
                            <h6 class="mb-0 fw-semibold d-flex">{{ $teacher->last_education }}</h6>
                        </div>
                    </div>

                    <!-- Tanggal Dibuat -->
                    <div class="mb-4">
                        <label class="text-muted small mb-1">Terdaftar Sejak</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-clock-history text-primary me-2 fs-5 d-flex"></i>
                            <h6 class="mb-0 fw-semibold d-flex">
                                {{ $teacher->created_at->format('d F Y, H:i') }} WIB
                            </h6>
                        </div>
                    </div>

                    <!-- Terakhir Diupdate -->
                    <div class="mb-4">
                        <label class="text-muted small mb-1">Terakhir Diupdate</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-arrow-repeat text-primary me-2 fs-5 d-flex"></i>
                            <h6 class="mb-0 fw-semibold d-flex">
                                {{ $teacher->updated_at->format('d F Y, H:i') }} WIB
                            </h6>
                        </div>
                    </div>
                </div>

                <!-- Alamat (Full Width) -->
                <div class="col-md-12">
                    <div class="border-top pt-4">
                        <label class="text-muted small mb-1">Alamat Lengkap</label>
                        <div class="d-flex align-items-start">
                            <i class="bi bi-geo-alt text-primary me-2 fs-5 d-flex"></i>
                            <p class="mb-0 fw-semibold d-flex">
                                {{ $teacher->address ?? 'Alamat belum diisi' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Dokumen Guru -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0 fw-bold text-navy">
                <i class="bi bi-file-earmark-text-fill me-2"></i>Dokumen Guru
            </h5>
            <span class="badge bg-primary">{{ $teacher->files->count() }} Dokumen</span>
        </div>
        <div class="card-body p-4">
            @if($teacher->files->count() > 0)
                <div class="row g-3">
                    @foreach($teacher->files as $document)
                        <div class="col-md-6 col-lg-4">
                            <div class="card border h-100 shadow-sm">
                                <div class="card-body">
                                    <!-- Icon berdasarkan tipe file -->
                                    <div class="text-center mb-3">
                                        @php
                                            $extension = pathinfo($document->filepath, PATHINFO_EXTENSION);
                                            $iconClass = 'bi-file-earmark';
                                            $iconColor = 'text-secondary';
                                            
                                            if(in_array($extension, ['pdf'])) {
                                                $iconClass = 'bi-file-earmark-pdf';
                                                $iconColor = 'text-danger';
                                            } elseif(in_array($extension, ['doc', 'docx'])) {
                                                $iconClass = 'bi-file-earmark-word';
                                                $iconColor = 'text-primary';
                                            } elseif(in_array($extension, ['jpg', 'jpeg', 'png'])) {
                                                $iconClass = 'bi-file-earmark-image';
                                                $iconColor = 'text-success';
                                            }
                                        @endphp
                                        <i class="bi {{ $iconClass }} {{ $iconColor }}" style="font-size: 3rem;"></i>
                                    </div>

                                   <!-- Jenis Dokumen -->
                                    <h6 class="fw-bold text-center mb-2 text-capitalize">
                                        {{  $document->document_type }}
                                    </h6>

                                    <!-- Info File -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block">
                                            <i class="bi bi-file-earmark me-1"></i>
                                            {{ strtoupper($extension) }} File
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $document->created_at->format('d M Y') }}
                                        </small>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-flex gap-2">
                                        <a href="{{ Storage::url($document->filepath) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary flex-fill">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                         <a href="{{ Storage::url($document->filepath) }}" 
                                            download="{{ $document->filename }}"
                                           class="btn btn-sm btn-outline-success flex-fill">
                                            <i class="bi bi-download"></i>
                                        </a>
                                       <form action="{{ route('admin.teacher.document.destroy', ['teacher' => $teacher->id, 'file' => $document->id]) }}"
                                              method="POST" 
                                              class="flex-fill"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <i class="bi bi-folder2-open text-muted" style="font-size: 4rem;"></i>
                    <h5 class="text-muted mt-3 mb-2">Belum Ada Dokumen</h5>
                    <p class="text-muted mb-4">Dokumen guru belum diupload.</p>
                    <a href="{{ route('admin.teacher.document.upload', $teacher->id) }}" class="btn btn-primary">
                        <i class="bi bi-cloud-upload me-2"></i>Upload Dokumen Sekarang
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Custom Style -->
<style>
.text-navy {
    color: #1e3a8a;
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.badge {
    font-weight: 500;
}
</style>

<!-- Sweet Alert untuk konfirmasi hapus (Optional) -->
@push('scripts')
<script>
    // Optional: Tambahkan animasi smooth scroll
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll untuk anchor links
        const links = document.querySelectorAll('a[href^="#"]');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    });
</script>
@endpush
@endsection