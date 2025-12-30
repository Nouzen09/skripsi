@extends('pages.layouts.admin')

@section('title', 'Laporan Data Guru')
@section('description', 'Berikut adalah laporan data guru yang telah tercatat.')

@section('content')

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">{{ $teacher->name }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.report.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.report.download', $teacher->id) }}" target="_blank" class="btn btn-primary btn-sm">
                    <i class="bi bi-download"></i> Unduh PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-primary">
                        <div class="card-header bg-primary">
                            <h6 class="mb-0 d-flex align-items-center text-light"><i class="bi bi-person-circle d-flex me-2"></i>Data Guru</h6>
                        </div>
                        <div class="card-body">
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="180"><strong>NIP</strong></td>
                                            <td>: {{ $teacher->nip }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nama Lengkap</strong></td>
                                            <td>: {{ $teacher->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Lahir</strong></td>
                                            <td>: {{ \Carbon\Carbon::parse($teacher->date_of_birth)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Jenis Kelamin</strong></td>
                                            <td>: {{ $teacher->gender_label }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="180"><strong>Mata Pelajaran</strong></td>
                                            <td>: {{ $teacher->subject }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Pendidikan Terakhir</strong></td>
                                            <td>: {{ $teacher->last_education }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status</strong></td>
                                            <td>: 
                                                @if($teacher->is_active)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-danger">Tidak Aktif</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Alamat</strong></td>
                                            <td>: {{ $teacher->address }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-info">
                        <div class="card-header bg-info">
                            <h6 class="mb-0 d-flex align-items-center text-dark"><i class="bi bi-file-earmark-text me-2 d-flex"></i> Dokumen Guru</h6>
                        </div>
                        <div class="card-body">
                            @forelse($teacher->files as $file)
                                @if($loop->first)
                                    <div class="table-responsive mt-4">
                                        <table class="table table-striped table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Tipe Dokumen</th>
                                                    <th>Nama File</th>
                                                    <th>Ukuran & Tipe</th>
                                                    <th>Deskripsi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                @endif
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $file->document_type }}</td>
                                                    <td><i class="bi bi-file-earmark"></i> {{ $file->filename }}</td>
                                                    <td>{{ $file->filesize }} KB | {{ strtoupper($file->filetype) }}</td>
                                                    <td>{{ $file->description ?? '-' }}</td>
                                                    <td>
                                                        <a href="{{ Storage::url($file->filepath) }}" 
                                                        target="_blank" 
                                                        class="btn btn-sm btn-outline-primary flex-fill">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ Storage::url($file->filepath) }}" 
                                                            download="{{ $file->file_name }}"
                                                        class="btn btn-sm btn-outline-success flex-fill">
                                                            <i class="bi bi-download"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                @if($loop->last)
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            @empty
                                <div class="alert alert-warning mb-0 mt-4">
                                    <i class="bi bi-exclamation-triangle"></i> Tidak ada data dokumen.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-success">
                        <div class="card-header bg-success">
                            <h6 class="mb-0 d-flex align-items-center text-light"><i class="bi bi-mortarboard me-2 d-flex"></i> Riwayat Pendidikan</h6>
                        </div>
                        <div class="card-body">
                            @forelse($teacher->educationHistories as $education)
                                @if($loop->first)
                                    <div class="table-responsive mt-4">
                                        <table class="table table-striped table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Institusi</th>
                                                    <th>Pendidikan</th>
                                                    <th>Gelar</th>
                                                    <th>Tahun Lulus</th>
                                                    <th>Dokumen</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                @endif
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $education->institution_name }}</td>
                                                    <td>{{ $education->education }}</td>
                                                    <td>{{ $education->degree_obtained ?? '-' }}</td>
                                                    <td>{{ $education->graduation_year }}</td>
                                                    <td>
                                                        @if($education->file_path)
                                                            <a href="{{ Storage::url($education->file_path) }}" 
                                                            target="_blank" 
                                                            class="btn btn-sm btn-outline-primary flex-fill">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ Storage::url($education->file_path) }}" 
                                                                download="{{ $teacher->name }}-{{ $education->education }}-{{ $education->graduation_year }}.{{ pathinfo($education->file_path, PATHINFO_EXTENSION) }}"
                                                            class="btn btn-sm btn-outline-success flex-fill">
                                                                <i class="bi bi-download"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                @if($loop->last)
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            @empty
                                <div class="alert alert-warning mb-0 mt-4">
                                    <i class="bi bi-exclamation-triangle"></i> Tidak ada data riwayat pendidikan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0 d-flex align-items-center"><i class="bi bi-briefcase me-2 d-flex"></i> Riwayat Pekerjaan</h6>
                        </div>
                        <div class="card-body">
                            @forelse($teacher->jobHistories as $job)
                                @if($loop->first)
                                    <div class="table-responsive mt-4">
                                        <table class="table table-striped table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Perusahaan</th>
                                                    <th>Jabatan</th>
                                                    <th>Tahun Mulai</th>
                                                    <th>Tahun Selesai</th>
                                                    <th>Dokumen</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                @endif
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $job->company_name }}</td>
                                                    <td>{{ $job->position }}</td>
                                                    <td>{{ $job->start_year }}</td>
                                                    <td>{{ $job->end_year ?? 'Sekarang' }}</td>
                                                    <td>
                                                        @if($job->file_path)
                                                            <a href="{{ Storage::url($job->file_path) }}" 
                                                            target="_blank" 
                                                            class="btn btn-sm btn-outline-primary flex-fill">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ Storage::url($job->file_path) }}" 
                                                                download="{{ $teacher->name }}-{{ $job->company_name }}-{{ $job->position }}.{{ pathinfo($job->file_path, PATHINFO_EXTENSION) }}"
                                                            class="btn btn-sm btn-outline-success flex-fill">
                                                                <i class="bi bi-download"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                @if($loop->last)
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            @empty
                                <div class="alert alert-warning mb-0 mt-4">
                                    <i class="bi bi-exclamation-triangle"></i> Tidak ada data riwayat pekerjaan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-secondary">
                        <div class="card-header bg-secondary">
                            <h6 class="mb-0 d-flex align-items-center text-light"><i class="bi bi-book me-2 d-flex"></i> Riwayat Mengajar</h6>
                        </div>
                        <div class="card-body">
                            @forelse($teacher->teachingHistories as $teaching)
                                @if($loop->first)
                                    <div class="table-responsive mt-4">
                                        <table class="table table-striped table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Mata Pelajaran</th>
                                                    <th>Jenjang</th>
                                                    <th>Tahun Mulai</th>
                                                    <th>Tahun Selesai</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                @endif
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $teaching->subject }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ strtoupper($teaching->grade_level) }}</span>
                                                    </td>
                                                    <td>{{ $teaching->start_year }}</td>
                                                    <td>{{ $teaching->end_year ?? 'Sekarang' }}</td>
                                                </tr>
                                @if($loop->last)
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            @empty
                                <div class="alert alert-warning mb-0 mt-4">
                                    <i class="bi bi-exclamation-triangle"></i> Tidak ada data riwayat mengajar.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection