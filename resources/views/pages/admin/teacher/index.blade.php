@extends('pages.layouts.admin')

@section('title', 'Data Guru')
@section('description', 'Berikut adalah semua data guru yang telah tercatat.')

@section('content')
<section class="section">
    @session('success')
        <div class="alert alert-light-success color-success" id="alert-static-custom"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
    @endsession
    @session('error')
        <div class="alert alert-light-danger color-danger" id="alert-static-custom"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
    @endsession
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">
                Semua Guru
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Mata Pelajaran</th>
                            <th>Status Aktif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@push('scripts')
<script type="text/javascript">
    $(function() {
        var route = "{{ route('admin.teacher.index') }}";
        var selector = ".data-table";
        var columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                className: 'w-8 text-center text-sm',
                orderable: false,
                searchable: false
            },
            {
                data: 'nip',
                name: 'nip',
                orderable: true,
                searchable: true
            },
            {
                data: 'name',
                name: 'name',
                orderable: true,
                searchable: true
            },
            {
                data: 'subject',
                name: 'subject',
                orderable: true,
                searchable: true
            },
            {
                data: 'is_active',
                name: 'is_active',
                orderable: true,
                searchable: true
            },
            {
                data: 'action',
                name: 'action',
                className: 'w-20 text-center',
                orderable: false,
                searchable: false
            }
        ];
        var table = initializeDataTable(selector, route, columns);

        $(document).on('click', '#delete', function() {
            var id = $(this).data('id');
            var route = "{{ route('admin.teacher.destroy', ':id') }}";
            route = route.replace(':id', id);
            deleteDataAjax(route, table);
        });

        $(document).on('change', '.status-change', function() {
            var id = $(this).data('id');
            var status = $(this).data('status');
            var route = "{{ route('admin.teacher.status', ':id') }}";
            route = route.replace(':id', id);
            updateStatusAjax(route, table, status);
        });
    })
</script>
@endpush
@endsection