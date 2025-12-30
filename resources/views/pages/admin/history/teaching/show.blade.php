@extends('pages.layouts.admin')

@section('title', 'Detail Riwayat Mengajar')
@section('description', 'Berikut adalah data riwayat mengajar yang telah tercatat.')

@section('content')
<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                Riwayat Mengajar {{ $teacher->name }}
            </h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTeachingModal">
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

            @if($teacher->teachingHistories && $teacher->teachingHistories->count() > 0)
                <div class="row">
                    @foreach($teacher->teachingHistories as $teaching)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title text-primary mb-0">{{ $teaching->subject }}</h5>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal" 
                                                   data-bs-target="#editTeachingModal{{ $teaching->id }}">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#" 
                                                   onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin menghapus riwayat mengajar ini?')) document.getElementById('delete-form-{{ $teaching->id }}').submit();">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                                <form id="delete-form-{{ $teaching->id }}" 
                                                      action="{{ route('admin.teaching-history.destroy', $teaching->id) }}" 
                                                      method="POST" class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    @if($teaching->grade_level)
                                        <span class="badge bg-info text-dark mb-2">{{ $teaching->grade_level }}</span>
                                    @endif
                                </div>

                                <p class="card-text">
                                    <i class="bi bi-calendar-event"></i> 
                                    <strong>Masa Mengajar:</strong> {{ $teaching->start_year }} - {{ $teaching->end_year }}
                                </p>

                                <div class="mt-3 text-muted small">
                                    <i class="bi bi-clock"></i> Diperbarui: {{ $teaching->updated_at->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editTeachingModal{{ $teaching->id }}" tabindex="-1" aria-labelledby="editTeachingModalLabel{{ $teaching->id }}" aria-hidden="true" data-bs-backdrop="false">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{ route('admin.teaching-history.update', $teaching->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-white" id="editTeachingModalLabel{{ $teaching->id }}">Edit Riwayat Pekerjaan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_company_name{{ $teaching->id }}" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                                <select class="form-select @error('subject') is-invalid @enderror" 
                                                        id="edit_subject{{ $teaching->id }}" name="subject" required>
                                                    <option value="">Pilih Mata Pelajaran</option>
                                                    @foreach(\App\Enums\Subject::cases() as $subject)
                                                        <option value="{{ $subject->value }}" 
                                                            {{ old('subject', $teaching->subject) == $subject->value ? 'selected' : '' }}>
                                                            {{ $subject->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('subject')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_position{{ $teaching->id }}" class="form-label">Tingkatan <span class="text-danger">*</span></label>
                                                <select class="form-select @error('grade_level') is-invalid @enderror" 
                                                        id="edit_grade_level{{ $teaching->id }}" name="grade_level" required>
                                                    <option value="">Pilih Tingkatan</option>
                                                    @foreach(\App\Enums\GradeLevel::cases() as $gradeLevel)
                                                        <option value="{{ $gradeLevel->value }}" 
                                                            {{ old('grade_level', $teaching->grade_level) == $gradeLevel->value ? 'selected' : '' }}>
                                                            {{ $gradeLevel->label() }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('grade_level')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_start_year{{ $teaching->id }}" class="form-label">Tahun Mulai <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('start_year') is-invalid @enderror" 
                                                    id="edit_start_year{{ $teaching->id }}" name="start_year" 
                                                    value="{{ old('start_year', $teaching->start_year) }}" 
                                                    min="1900" max="{{ date('Y') }}" required>
                                                @error('start_year')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_end_year{{ $teaching->id }}" class="form-label">Tahun Selesai <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('end_year') is-invalid @enderror" 
                                                       id="edit_end_year{{ $teaching->id }}" name="end_year" 
                                                        value="{{ old('end_year', $teaching->end_year) }}" min="1900" max="{{ date('Y') }}" required>
                                                @error('end_year')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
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
                    <h5 class="mt-3 text-muted">Belum Ada Riwayat Mengajar</h5>
                    <p class="text-muted">Silakan tambahkan riwayat mengajar dengan menekan tombol "Tambah Riwayat"</p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Add Modal -->
<div class="modal fade" id="addTeachingModal" tabindex="-1" aria-labelledby="addTeachingModalLabel" aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.teaching-history.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="addTeachingModalLabel">Tambah Riwayat Mengajar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="subject" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select class="form-select @error('subject') is-invalid @enderror" 
                                    id="subject" name="subject" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @foreach(\App\Enums\Subject::cases() as $subject)
                                    <option value="{{ $subject->value }}" 
                                        {{ old('subject') == $subject->value ? 'selected' : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="grade_level" class="form-label">Tingkatan <span class="text-danger">*</span></label>
                            <select class="form-select @error('grade_level') is-invalid @enderror" 
                                    id="grade_level{{ $teacher->id }}" name="grade_level" required>
                                <option value="">Pilih Tingkatan</option>
                                @foreach(\App\Enums\GradeLevel::cases() as $gradeLevel)
                                    <option value="{{ $gradeLevel->value }}" 
                                        {{ old('grade_level') == $gradeLevel->value ? 'selected' : '' }}>
                                        {{ $gradeLevel->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('grade_level')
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
        var addModal = new bootstrap.Modal(document.getElementById('addTeachingModal'));
        addModal.show();
    });
</script>
@endif

@endsection