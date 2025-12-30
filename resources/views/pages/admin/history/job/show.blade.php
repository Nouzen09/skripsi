@extends('pages.layouts.admin')

@section('title', 'Detail Riwayat Pekerjaan')
@section('description', 'Berikut adalah data riwayat pekerjaan yang telah tercatat.')

@section('content')
<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                Riwayat Pekerjaan {{ $teacher->name }}
            </h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addJobModal">
                <i class="bi bi-plus-circle"></i> Tambah Riwayat
            </button>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" id="alert-static-custom" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" id="alert-static-custom" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($teacher->jobHistories && $teacher->jobHistories->count() > 0)
                <div class="row">
                    @foreach($teacher->jobHistories as $job)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title text-primary mb-0">{{ $job->company_name }}</h5>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal" 
                                                   data-bs-target="#editJobModal{{ $job->id }}">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#" 
                                                   onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin menghapus riwayat pekerjaan ini?')) document.getElementById('delete-form-{{ $job->id }}').submit();">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                                <form id="delete-form-{{ $job->id }}" 
                                                      action="{{ route('admin.job-history.destroy', $job->id) }}" 
                                                      method="POST" class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    @if($job->position)
                                        <span class="badge bg-info text-dark mb-2">{{ $job->position }}</span>
                                    @endif
                                </div>

                                <p class="card-text">
                                    <i class="bi bi-calendar-event"></i> 
                                    <strong>Masa Kerja:</strong> {{ $job->start_year }} - {{ $job->end_year }}
                                </p>

                                @if($job->file_path)
                                <div class="mt-3">
                                    <a href="{{ Storage::url($job->file_path) }}" 
                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                                    </a>
                                </div>
                                @endif

                                <div class="mt-3 text-muted small">
                                    <i class="bi bi-clock"></i> Diperbarui: {{ $job->updated_at->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editJobModal{{ $job->id }}" tabindex="-1" aria-labelledby="editJobModalLabel{{ $job->id }}" aria-hidden="true" data-bs-backdrop="false">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{ route('admin.job-history.update', $job->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-white" id="editJobModalLabel{{ $job->id }}">Edit Riwayat Pekerjaan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_company_name{{ $job->id }}" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                                    id="edit_company_name{{ $job->id }}" name="company_name" 
                                                    value="{{ old('company_name', $job->company_name) }}" placeholder="Masukkan nama perusahaan" oninput="uppercaseWords(this)" required>
                                                @error('company_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_position{{ $job->id }}" class="form-label">Jabatan <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('position') is-invalid @enderror" 
                                                       id="edit_position{{ $job->id }}" name="position" 
                                                        value="{{ old('position', $job->position) }}" placeholder="Masukkan jabatan" oninput="capitalizeWords(this)" required>
                                                @error('position')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_start_year{{ $job->id }}" class="form-label">Tahun Mulai <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('start_year') is-invalid @enderror" 
                                                    id="edit_start_year{{ $job->id }}" name="start_year" 
                                                    value="{{ old('start_year', $job->start_year) }}" 
                                                    min="1900" max="{{ date('Y') }}" required>
                                                @error('start_year')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_end_year{{ $job->id }}" class="form-label">Tahun Selesai <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('end_year') is-invalid @enderror" 
                                                       id="edit_end_year{{ $job->id }}" name="end_year" 
                                                        value="{{ old('end_year', $job->end_year) }}" min="1900" max="{{ date('Y') }}" required>
                                                @error('end_year')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="edit_file_path{{ $job->id }}" class="form-label">Upload Dokumen (PDF)</label>
                                            @if($job->file_path)
                                                <div class="alert alert-info alert-sm mb-2">
                                                    File saat ini: <a href="{{ Storage::url($job->file_path) }}" target="_blank">Lihat Dokumen</a>
                                                </div>
                                            @endif
                                            <input type="file" class="form-control @error('file_path') is-invalid @enderror" 
                                                   id="edit_file_path{{ $job->id }}" name="file_path" accept=".pdf">
                                            <div class="form-text">Kosongkan jika tidak ingin mengubah dokumen. Max: 2MB</div>
                                            @error('file_path')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 4rem; color: #ddd;"></i>
                    <h5 class="mt-3 text-muted">Belum Ada Riwayat Pekerjaan</h5>
                    <p class="text-muted">Silakan tambahkan riwayat pekerjaan dengan menekan tombol "Tambah Riwayat"</p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Add Modal -->
<div class="modal fade" id="addJobModal" tabindex="-1" aria-labelledby="addJobModalLabel" aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.job-history.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="addJobModalLabel">Tambah Riwayat Pekerjaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="company_name" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                id="company_name" name="company_name" value="{{ old('company_name') }}" 
                                placeholder="Contoh: PT. Contoh Perusahaan" oninput="uppercaseWords(this)" required>
                            @error('company_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                             <label for="position" class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('position') is-invalid @enderror" 
                                id="position" name="position" value="{{ old('position') }}" 
                                placeholder="Contoh: Manajer" oninput="capitalizeWords(this)" required>
                            @error('position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_year" class="form-label">Tahun Mulai <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('start_year') is-invalid @enderror" 
                                   id="start_year" name="start_year" value="{{ old('start_year') }}" 
                                   min="1950" max="{{ date('Y') }}" placeholder="{{ date('Y') }}" required>
                            @error('start_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_year" class="form-label">Tahun Selesai <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('end_year') is-invalid @enderror" 
                                   id="end_year" name="end_year" value="{{ old('end_year') }}" 
                                   min="1950" max="{{ date('Y') }}" placeholder="{{ date('Y') }}" required>
                            @error('end_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="file_path" class="form-label">Upload Dokumen (PDF)</label>
                        <input type="file" class="form-control @error('file_path') is-invalid @enderror" 
                               id="file_path" name="file_path" accept=".pdf">
                        <div class="form-text">Format: PDF, Maksimal ukuran: 2MB</div>
                        @error('file_path')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var addModal = new bootstrap.Modal(document.getElementById('addJobModal'));
        addModal.show();
    });
</script>
@endif

@endsection