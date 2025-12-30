<?php // routes/breadcrumbs.php

// Note: Laravel will automatically resolve `Breadcrumbs::` without
// this import. This is nice for IDE syntax and refactoring.
use Diglactic\Breadcrumbs\Breadcrumbs;

// This import is also not required, and you could replace `BreadcrumbTrail $trail`
//  with `$trail`. This is nice for IDE type checking and completion.
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// start admin
// admin > dashboard
Breadcrumbs::for('admin.dashboard', function (BreadcrumbTrail $trail) {
    $trail->push('Dashboard', route('admin.dashboard'));
});

Breadcrumbs::for('admin.teacher.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Guru', route('admin.teacher.index'));
});

Breadcrumbs::for('admin.teacher.create', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.teacher.index');
    $trail->push('Tambah', route('admin.teacher.create'));
});
Breadcrumbs::for('admin.teacher.edit', function (BreadcrumbTrail $trail, $teacherId) {
    $trail->parent('admin.teacher.index');
    $trail->push('Ubah', route('admin.teacher.edit', $teacherId));
});

Breadcrumbs::for('admin.teacher.document.upload', function (BreadcrumbTrail $trail, $teacherId) {
    $trail->parent('admin.teacher.index');
    $trail->push('Upload Dokumen', route('admin.teacher.document.upload', $teacherId));
});
Breadcrumbs::for('admin.teacher.show', function (BreadcrumbTrail $trail, $teacherId) {
    $trail->parent('admin.teacher.index');
    $trail->push('Detail', route('admin.teacher.show', $teacherId));
});

Breadcrumbs::for('admin.education-history.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Riwayat Pendidikan', route('admin.education-history.index'));
});

Breadcrumbs::for('admin.education-history.show', function (BreadcrumbTrail $trail, $teacherId) {
    $trail->parent('admin.education-history.index');
    $trail->push('Detail', route('admin.education-history.show', $teacherId));
});

Breadcrumbs::for('admin.job-history.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Riwayat Pekerjaan', route('admin.job-history.index'));
});

Breadcrumbs::for('admin.job-history.show', function (BreadcrumbTrail $trail, $teacherId) {
    $trail->parent('admin.job-history.index');
    $trail->push('Detail', route('admin.job-history.show', $teacherId));
});

Breadcrumbs::for('admin.teaching-history.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Riwayat Mengajar', route('admin.teaching-history.index'));
});

Breadcrumbs::for('admin.teaching-history.show', function (BreadcrumbTrail $trail, $teacherId) {
    $trail->parent('admin.teaching-history.index');
    $trail->push('Detail', route('admin.teaching-history.show', $teacherId));
});

Breadcrumbs::for('admin.report.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Laporan', route('admin.report.index'));
});

Breadcrumbs::for('admin.report.show', function (BreadcrumbTrail $trail, $reportId) {
    $trail->parent('admin.report.index');
    $trail->push('Laporan', route('admin.report.show', $reportId));
});

Breadcrumbs::for('admin.user.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('User', route('admin.user.index'));
});





// end siswa