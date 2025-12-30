@extends('pages.layouts.admin')

@section('title', 'Ubah Data Guru')
@section('description', 'Berikut adalah formulir untuk mengubah data guru yang telah tercatat.')

@section('content')
<section class="section">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0 fw-bold text-navy">
                <i class="bi bi-person-plus-fill me-2"></i>Ubah Data Guru
            </h5>
            <button onclick="window.history.back()" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </button>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.teacher.update', $teacher->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- NIP -->
                    <div class="col-md-6">
                        <label for="nip" class="form-label fw-semibold">
                            NIP <span class="text-danger">*</span>
                        </label>
                        <input type="number" 
                               class="form-control @error('nip') is-invalid @enderror" 
                               id="nip" 
                               name="nip" 
                               value="{{ old('nip', $teacher->nip) }}"
                               placeholder="Masukkan NIP"
                               required>
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Contoh: 198501012010011001</small>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $teacher->name) }}"
                               placeholder="Masukkan nama lengkap"
                                oninput="capitalizeWords(this)"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="col-md-6">
                        <label for="birthdate" class="form-label fw-semibold">
                            Tanggal Lahir <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               class="form-control @error('birthdate') is-invalid @enderror" 
                               id="birthdate" 
                               name="birthdate" 
                               value="{{ old('birthdate', $teacher->birthdate?->format('Y-m-d')) }}"
                               required>
                        @error('birthdate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="col-md-6">
                        <label for="gender" class="form-label fw-semibold">
                            Jenis Kelamin <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('gender') is-invalid @enderror" 
                                id="gender" 
                                name="gender" 
                                required>
                            <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                            <option value="male" {{ old('gender', $teacher->gender) == 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ old('gender', $teacher->gender) == 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mata Pelajaran -->
                    <div class="col-md-6">
                        <label for="subject" class="form-label fw-semibold">
                            Mata Pelajaran <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('subject') is-invalid @enderror" 
                                id="subject" 
                                name="subject" 
                                required>
                            <option value="" selected disabled>-- Pilih Mata Pelajaran --</option>
                           @foreach(\App\Enums\Subject::cases() as $subject)
                                <option value="{{ $subject->value }}"
                                        @selected(old('subject', $teacher->subject?->value) === $subject->value)>
                                    {{ $subject->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pendidikan Terakhir -->
                    <div class="col-md-6">
                        <label for="last_education" class="form-label fw-semibold">
                            Pendidikan Terakhir <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('last_education') is-invalid @enderror" 
                                id="last_education" 
                                name="last_education" 
                                required>
                            <option value="" selected disabled>-- Pilih Pendidikan Terakhir --</option>
                            @foreach(\App\Enums\Education::cases() as $education)
                                <option value="{{ $education->value }}"
                                        @selected(old('last_education', $teacher->last_education?->value) === $education->value)>
                                    {{ $education->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('last_education')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Aktif -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Status Aktif</label>
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   role="switch" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', $teacher->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Aktif mengajar
                            </label>
                        </div>
                        <small class="text-muted">Centang jika guru masih aktif mengajar</small>
                    </div>

                    <!-- Alamat -->
                    <div class="col-md-12">
                        <label for="address" class="form-label fw-semibold">
                            Alamat
                        </label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" 
                                  name="address" 
                                  rows="4"
                                  placeholder="Masukkan alamat lengkap">{{ old('address', $teacher->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.teacher.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </a>
                    <button type="reset" class="btn btn-outline-warning">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Custom Style untuk warna navy -->
<style>
.text-navy {
    color: #1e3a8a;
}
</style>
@endsection