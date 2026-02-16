<?php // routes/breadcrumbs.php

// Note: Laravel will automatically resolve `Breadcrumbs::` without
// this import. This is nice for IDE syntax and refactoring.
use Diglactic\Breadcrumbs\Breadcrumbs;

// This import is also not required, and you could replace `BreadcrumbTrail $trail`
//  with `$trail`. This is nice for IDE type checking and completion.
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// start siswa
// siswa > dashboard
Breadcrumbs::for('student.dashboard', function (BreadcrumbTrail $trail) {
    $trail->push('Dashboard', route('student.dashboard'));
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

// start admin
// admin > dashboard
Breadcrumbs::for('admin.dashboard', function (BreadcrumbTrail $trail) {
    $trail->push('Dashboard', route('admin.dashboard'));
});

Breadcrumbs::for('admin.book.index', function (BreadcrumbTrail $trail) {
    $trail->push('Data Buku', route('admin.book.index'));
});

Breadcrumbs::for('admin.book.create', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.book.index');
    $trail->push('Tambah', route('admin.book.create'));
});

Breadcrumbs::for('admin.book.edit', function (BreadcrumbTrail $trail, $bookId) {
    $trail->parent('admin.book.index');
    $trail->push('Ubah', route('admin.book.edit', $bookId));
});

Breadcrumbs::for('admin.book.show', function (BreadcrumbTrail $trail, $bookId) {
    $trail->parent('admin.book.index');
    $trail->push('Detail', route('admin.book.show', $bookId));
});