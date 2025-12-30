<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Guru</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #000;
        }

        h1, h2, h3 {
            margin-bottom: 6px;
        }

        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 14px;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        table th {
            background-color: #f2f2f2;
            text-align: left;
        }

        .no-border td {
            border: none;
            padding: 4px 6px;
        }

        .label {
            width: 30%;
            font-weight: bold;
        }

        .section {
            page-break-inside: avoid;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            padding: 2px 6px;
            border: 1px solid #000;
            border-radius: 4px;
            font-size: 11px;
        }
    </style>
</head>
<body>

<h1>LAPORAN DATA GURU</h1>

<!-- ================= DATA GURU ================= -->
<div class="section">
    <h2>1. Data Guru</h2>
    <table class="no-border">
        <tr>
            <td class="label">NIP</td>
            <td>{{ $teacher->nip }}</td>
        </tr>
        <tr>
            <td class="label">Nama</td>
            <td>{{ $teacher->name }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Lahir</td>
            <td>{{ \Carbon\Carbon::parse($teacher->birthdate)->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td class="label">Jenis Kelamin</td>
            <td>{{ $teacher->gender_label }}</td>
        </tr>
        <tr>
            <td class="label">Mata Pelajaran</td>
            <td>{{ $teacher->subject ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Pendidikan Terakhir</td>
            <td>{{ $teacher->last_education }}</td>
        </tr>
        <tr>
            <td class="label">Status Aktif</td>
            <td>
                <span class="badge">
                    {{ $teacher->is_active ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td>{{ $teacher->address ?? '-' }}</td>
        </tr>
    </table>
</div>

<!-- ================= RIWAYAT PENDIDIKAN ================= -->
<div class="section">
    <h2>2. Riwayat Pendidikan</h2>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Institusi</th>
                <th>Pendidikan</th>
                <th>Gelar</th>
                <th>Tahun Lulus</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teacher->educationHistories as $index => $edu)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $edu->institution_name }}</td>
                    <td>{{ $edu->education }}</td>
                    <td>{{ $edu->degree_obtained }}</td>
                    <td class="text-center">{{ $edu->graduation_year }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada riwayat pendidikan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ================= RIWAYAT PEKERJAAN ================= -->
<div class="section">
    <h2>3. Riwayat Pekerjaan</h2>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Perusahaan</th>
                <th>Jabatan</th>
                <th>Tahun Mulai</th>
                <th>Tahun Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teacher->jobHistories as $index => $work)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $work->company_name }}</td>
                    <td>{{ $work->position }}</td>
                    <td class="text-center">{{ $work->start_year }}</td>
                    <td class="text-center">{{ $work->end_year ?? 'Sekarang' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada riwayat pekerjaan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ================= RIWAYAT MENGAJAR ================= -->
<div class="section">
    <h2>4. Riwayat Mengajar</h2>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Mata Pelajaran</th>
                <th>Jenjang</th>
                <th>Tahun Mulai</th>
                <th>Tahun Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teacher->teachingHistories as $index => $teach)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $teach->subject }}</td>
                    <td>{{ strtoupper($teach->grade_level) }}</td>
                    <td class="text-center">{{ $teach->start_year }}</td>
                    <td class="text-center">{{ $teach->end_year ?? 'Sekarang' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada riwayat mengajar</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
