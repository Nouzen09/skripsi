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

Breadcrumbs::for('admin.letter-type.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Jenis Surat', route('admin.letter-type.index'));
});

Breadcrumbs::for('admin.classification.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Klasifikasi Surat', route('admin.classification.index'));
});

Breadcrumbs::for('admin.incoming-letter.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Surat Masuk', route('admin.incoming-letter.index'));
});

Breadcrumbs::for('admin.incoming-letter.create', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.incoming-letter.index');
    $trail->push('Tambah', route('admin.incoming-letter.create'));
});

Breadcrumbs::for('admin.incoming-letter.edit', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.incoming-letter.index');
    $trail->push('Ubah', route('admin.incoming-letter.edit', 'incoming_letter'));
});

Breadcrumbs::for('admin.incoming-letter.show', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.incoming-letter.index');
    $trail->push('Detail', route('admin.incoming-letter.show', 'incoming_letter'));
});

Breadcrumbs::for('admin.incoming-letter.upload-file', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.incoming-letter.edit', 'incoming_letter');
    $trail->push('Unggah Dokumen', route('admin.incoming-letter.upload-file', 'incoming_letter'));
});

Breadcrumbs::for('admin.outgoing-letter.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Surat Keluar', route('admin.outgoing-letter.index'));
});

Breadcrumbs::for('admin.outgoing-letter.create', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.outgoing-letter.index');
    $trail->push('Tambah', route('admin.outgoing-letter.create'));
});

Breadcrumbs::for('admin.outgoing-letter.edit', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.outgoing-letter.index');
    $trail->push('Ubah', route('admin.outgoing-letter.edit', 'outgoing_letter'));
});

Breadcrumbs::for('admin.outgoing-letter.show', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.outgoing-letter.index');
    $trail->push('Detail', route('admin.outgoing-letter.show', 'outgoing_letter'));
});

Breadcrumbs::for('admin.outgoing-letter.upload-file', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.outgoing-letter.edit', 'outgoing_letter');
    $trail->push('Unggah Dokumen', route('admin.outgoing-letter.upload-file', 'outgoing_letter'));
});

Breadcrumbs::for('admin.letters.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Arsip Surat', route('admin.letters.index'));
});



// end siswa