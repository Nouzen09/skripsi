@extends('pages.layouts.admin')

@section('title', 'Detail Riwayat Pendidikan')
@section('description', 'Berikut adalah data riwayat pendidikan yang telah tercatat.')

@section('content')
<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                Riwayat Pendidikan {{ $teacher->name }}
            </h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEducationModal">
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

            @if($teacher->educationHistories && $teacher->educationHistories->count() > 0)
                <div class="row">
                    @foreach($teacher->educationHistories as $education)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title text-primary mb-0">{{ $education->institution_name }}</h5>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal" 
                                                   data-bs-target="#editEducationModal{{ $education->id }}">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#" 
                                                   onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin menghapus riwayat pendidikan ini?')) document.getElementById('delete-form-{{ $education->id }}').submit();">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                                <form id="delete-form-{{ $education->id }}" 
                                                      action="{{ route('admin.education-history.destroy', $education->id) }}" 
                                                      method="POST" class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    @if($education->education)
                                        <span class="badge bg-info text-dark mb-2">{{ $education->education }}</span>
                                    @endif
                                    @if($education->degree_obtained)
                                        <span class="badge bg-success mb-2">{{ $education->degree_obtained }}</span>
                                    @endif
                                </div>

                                <p class="card-text">
                                    <i class="bi bi-calendar-event"></i> 
                                    <strong>Tahun Lulus:</strong> {{ $education->graduation_year }}
                                </p>

                                @if($education->file_path)
                                <div class="mt-3">
                                    <a href="{{ Storage::url($education->file_path) }}" 
                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                                    </a>
                                </div>
                                @endif

                                <div class="mt-3 text-muted small">
                                    <i class="bi bi-clock"></i> Diperbarui: {{ $education->updated_at->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editEducationModal{{ $education->id }}" tabindex="-1" aria-labelledby="editEducationModalLabel{{ $education->id }}" aria-hidden="true" data-bs-backdrop="false">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{ route('admin.education-history.update', $education->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title text-white" id="editEducationModalLabel{{ $education->id }}">Edit Riwayat Pendidikan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="edit_institution_name{{ $education->id }}" class="form-label">Nama Institusi <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('institution_name') is-invalid @enderror" 
                                                   id="edit_institution_name{{ $education->id }}" name="institution_name" 
                                                   value="{{ old('institution_name', $education->institution_name) }}" required>
                                            @error('institution_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="edit_education{{ $education->id }}" class="form-label">Jenjang Pendidikan</label>
                                                <select class="form-select @error('education') is-invalid @enderror" 
                                                        id="edit_education{{ $education->id }}" name="education">
                                                    <option value="">Pilih Jenjang</option>
                                                    <option value="SD" {{ old('education', $education->education) == 'SD' ? 'selected' : '' }}>SD</option>
                                                    <option value="SMP" {{ old('education', $education->education) == 'SMP' ? 'selected' : '' }}>SMP</option>
                                                    <option value="SMA" {{ old('education', $education->education) == 'SMA' ? 'selected' : '' }}>SMA</option>
                                                    <option value="D3" {{ old('education', $education->education) == 'D3' ? 'selected' : '' }}>D3</option>
                                                    <option value="S1" {{ old('education', $education->education) == 'S1' ? 'selected' : '' }}>S1</option>
                                                    <option value="S2" {{ old('education', $education->education) == 'S2' ? 'selected' : '' }}>S2</option>
                                                    <option value="S3" {{ old('education', $education->education) == 'S3' ? 'selected' : '' }}>S3</option>
                                                </select>
                                                @error('education')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="edit_graduation_year{{ $education->id }}" class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('graduation_year') is-invalid @enderror" 
                                                       id="edit_graduation_year{{ $education->id }}" name="graduation_year" 
                                                       value="{{ old('graduation_year', $education->graduation_year) }}" 
                                                       min="1950" max="{{ date('Y') }}" required>
                                                @error('graduation_year')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="edit_degree_obtained{{ $education->id }}" class="form-label">Gelar yang Diperoleh</label>
                                            <input type="text" class="form-control @error('degree_obtained') is-invalid @enderror" 
                                                   id="edit_degree_obtained{{ $education->id }}" name="degree_obtained" 
                                                   value="{{ old('degree_obtained', $education->degree_obtained) }}" 
                                                   placeholder="Contoh: S.Pd, M.Pd">
                                            @error('degree_obtained')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="edit_file{{ $education->id }}" class="form-label">Upload Dokumen (PDF)</label>
                                            @if($education->file_path)
                                                <div class="alert alert-info alert-sm mb-2">
                                                    File saat ini: <a href="{{ Storage::url($education->file_path) }}" target="_blank">Lihat Dokumen</a>
                                                </div>
                                            @endif
                                            <input type="file" class="form-control @error('file_path') is-invalid @enderror" 
                                                   id="edit_file{{ $education->id }}" name="file_path" accept=".pdf">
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
                    <h5 class="mt-3 text-muted">Belum Ada Riwayat Pendidikan</h5>
                    <p class="text-muted">Silakan tambahkan riwayat pendidikan dengan menekan tombol "Tambah Riwayat"</p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Add Modal -->
<div class="modal fade" id="addEducationModal" tabindex="-1" aria-labelledby="addEducationModalLabel" aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.education-history.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="addEducationModalLabel">Tambah Riwayat Pendidikan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="institution_name" class="form-label">Nama Institusi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('institution_name') is-invalid @enderror" 
                               id="institution_name" name="institution_name" value="{{ old('institution_name') }}" 
                               placeholder="Contoh: Universitas Indonesia" required>
                        @error('institution_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="education" class="form-label">Jenjang Pendidikan</label>
                            <select class="form-select @error('education') is-invalid @enderror" id="education" name="education">
                                <option value="">Pilih Jenjang</option>
                                @foreach(\App\Enums\Education::cases() as $education)
                                <option value="{{ $education->value }}" {{ old('education') == $education->value ? 'selected' : '' }}>
                                    {{ $education->label() }}
                                </option>
                            @endforeach
                            </select>
                            @error('education')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="graduation_year" class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('graduation_year') is-invalid @enderror" 
                                   id="graduation_year" name="graduation_year" value="{{ old('graduation_year') }}" 
                                   min="1950" max="{{ date('Y') }}" placeholder="{{ date('Y') }}" required>
                            @error('graduation_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="degree_obtained" class="form-label">Gelar yang Diperoleh</label>
                        <input type="text" class="form-control @error('degree_obtained') is-invalid @enderror" 
                               id="degree_obtained" name="degree_obtained" value="{{ old('degree_obtained') }}" 
                               placeholder="Contoh: S.Pd, M.Pd">
                        @error('degree_obtained')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
        var addModal = new bootstrap.Modal(document.getElementById('addEducationModal'));
        addModal.show();
    });
</script>
@endif

@endsection