@extends('pages.layouts.admin')

@section('title', 'Dashboard')
@section('description', 'Sistem Informasi Data Guru - Dashboard Admin')

@section('content')
<section class="row">
    <div class="col-12">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-primary text-white">
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4 class="mb-2 text-light">Selamat Datang di Sistem Informasi Data Guru</h4>
                                <p class="mb-0">Kelola data guru, dokumen, dan riwayat pendidikan dengan mudah dan efisien</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <i class="bi bi-speedometer2" style="font-size: 4rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="card border-start border-primary border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Guru</h6>
                                <h2 class="mb-0 fw-bold">{{ $dataTotal['teachers'] }}</h2>
                            </div>
                            <div class="avatar bg-primary text-white rounded-3 p-3">
                                <i class="bi bi-people-fill d-flex align-items-center justify-content-center" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="card border-start border-success border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Guru Aktif</h6>
                                <h2 class="mb-0 fw-bold text-success">{{ $dataTotal['activeTeachers'] }}</h2>
                            </div>
                            <div class="avatar bg-success text-white rounded-3 p-3">
                                <i class="bi bi-person-check-fill d-flex align-items-center justify-content-center" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="card border-start border-danger border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Guru Tidak Aktif</h6>
                                <h2 class="mb-0 fw-bold text-danger">{{ $dataTotal['inactiveTeachers'] }}</h2>
                            </div>
                            <div class="avatar bg-danger text-white rounded-3 p-3">
                                <i class="bi bi-person-x-fill d-flex align-items-center justify-content-center" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="card border-start border-info border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Dokumen</h6>
                                <h2 class="mb-0 fw-bold text-info">{{ $dataTotal['documents'] }}</h2>
                            </div>
                            <div class="avatar bg-info text-white rounded-3 p-3">
                                <i class="bi bi-file-earmark-text-fill d-flex align-items-center justify-content-center" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-4 col-md-6 col-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Riwayat Pendidikan</h6>
                                <h3 class="mb-0 fw-bold">{{ $dataTotal['educationHistories'] }}</h3>
                            </div>
                            <div class="avatar bg-warning text-white rounded-3 p-3">
                                <i class="bi bi-mortarboard-fill d-flex align-items-center justify-content-center" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 col-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Riwayat Pekerjaan</h6>
                                <h3 class="mb-0 fw-bold">{{ $dataTotal['jobHistories'] }}</h3>
                            </div>
                            <div class="avatar bg-secondary text-white rounded-3 p-3">
                                <i class="bi bi-briefcase-fill d-flex align-items-center justify-content-center" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 col-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Riwayat Mengajar</h6>
                                <h3 class="mb-0 fw-bold">{{ $dataTotal['teachingHistories'] }}</h3>
                            </div>
                            <div class="avatar bg-dark text-white rounded-3 p-3">
                                <i class="bi bi-book-fill d-flex align-items-center justify-content-center" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-8 col-12 mb-3">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="bi bi-person-lines-fill"></i> Guru Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentTeachers as $teacher)
                                        <tr>
                                            <td>{{ $teacher->nip }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar bg-light-primary text-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                        <i class="bi bi-person-fill"></i>
                                                    </div>
                                                    <span class="fw-semibold">{{ $teacher->name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $teacher->subject }}</td>
                                            <td>
                                                @if($teacher->is_active)
                                                    <span class="badge bg-success">{{ $teacher->status_label_short }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ $teacher->status_label_short }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.teacher.show', $teacher->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                                <p class="text-muted mb-0">Belum ada data guru</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-12 mb-3">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="bi bi-bar-chart-fill"></i> Guru per Mata Pelajaran</h5>
                    </div>
                    <div class="card-body">
                        @forelse($teachersBySubject as $subject)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold">{{ $subject->subject }}</span>
                                    <span class="badge bg-primary">{{ $subject->total }}</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($subject->total / $dataTotal['teachers']) * 100 }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="text-muted mb-0">Belum ada data</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-12 col-12 mb-3">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="bi bi-clipboard-data-fill"></i> Kelengkapan Data Guru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Guru</th>
                                        <th>NIP</th>
                                        <th class="text-center">Dokumen</th>
                                        <th class="text-center">Pendidikan</th>
                                        <th class="text-center">Pekerjaan</th>
                                        <th class="text-center">Mengajar</th>
                                        <th class="text-center">Kelengkapan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($teachersCompleteness as $teacher)
                                        @php
                                            $hasDocuments = $teacher->files_count > 0;
                                            $hasEducation = $teacher->education_histories_count > 0;
                                            $hasJob = $teacher->job_histories_count > 0;
                                            $hasTeaching = $teacher->teaching_histories_count > 0;
                                            
                                            $completed = collect([$hasDocuments, $hasEducation, $hasJob, $hasTeaching])->filter()->count();
                                            $percentage = ($completed / 4) * 100;
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar bg-light-primary text-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                        <i class="bi bi-person-fill"></i>
                                                    </div>
                                                    <span class="fw-semibold">{{ $teacher->name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $teacher->nip }}</td>
                                            <td class="text-center">
                                                @if($hasDocuments)
                                                    <i class="bi bi-check-circle-fill text-success"></i>
                                                @else
                                                    <i class="bi bi-x-circle-fill text-danger"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($hasEducation)
                                                    <i class="bi bi-check-circle-fill text-success"></i>
                                                @else
                                                    <i class="bi bi-x-circle-fill text-danger"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($hasJob)
                                                    <i class="bi bi-check-circle-fill text-success"></i>
                                                @else
                                                    <i class="bi bi-x-circle-fill text-danger"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($hasTeaching)
                                                    <i class="bi bi-check-circle-fill text-success"></i>
                                                @else
                                                    <i class="bi bi-x-circle-fill text-danger"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <span class="me-2 fw-semibold">{{ number_format($percentage, 0) }}%</span>
                                                    <div class="progress" style="width: 100px; height: 8px;">
                                                        <div class="progress-bar 
                                                            @if($percentage >= 75) bg-success
                                                            @elseif($percentage >= 50) bg-warning
                                                            @else bg-danger
                                                            @endif" 
                                                            role="progressbar" 
                                                            style="width: {{ $percentage }}%">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                                <p class="text-muted mb-0">Belum ada data guru</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $teachersCompleteness->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection