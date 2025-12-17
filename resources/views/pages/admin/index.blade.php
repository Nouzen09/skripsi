@extends('pages.layouts.admin')

@section('title', 'Dashboard')
@section('deskription', '')

@section('content')
<section class="row">
    <div class="col-12">
        <div class="row">
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                <div class="stats-icon purple mb-2">
                                    <i class="iconly-boldShow"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Surat</h6>
                                <h6 class="font-extrabold mb-0">{{ $overview['totalSurat'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                <div class="stats-icon green mb-2">
                                    <i class="iconly-boldAdd-User"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Surat Masuk</h6>
                                <h6 class="font-extrabold mb-0">{{ $overview['totalSuratMasuk'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                <div class="stats-icon red mb-2">
                                    <i class="iconly-boldBookmark"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Surat Keluar</h6>
                                <h6 class="font-extrabold mb-0">{{ $overview['totalSuratKeluar'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xl">
                                <img src="/assets/compiled/jpg/2.jpg" alt="Face 1">
                            </div>
                            <div class="ms-3 name">
                                <h5 class="font-bold">Admin</h5>
                                <h6 class="text-muted mb-0">admin</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Surat Terbaru</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-lg">
                        <thead>
                            <tr>
                                <th>Kategori Surat</th>
                                <th>Nomor Surat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tableLetters as $letter)
                                <tr>
                                    <td class="col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-md">
                                                <img src="/images/{{ $letter->direction === 'incoming' ? 'incoming-letter.png' : 'outgoing-letter.png' }}" alt="Surat Icon">
                                            </div>
                                            <p class="font-bold ms-3 mb-0">{{ $letter->direction === 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}</p>
                                        </div>
                                    </td>
                                    <td class="col-auto">
                                        <p class="mb-0">{{ $letter->letter_number }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection