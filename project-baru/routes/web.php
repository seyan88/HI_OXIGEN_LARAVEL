<?php

use Illuminate\Support\Facades\Route;

// Rute awal, diarahkan langsung ke halaman login
Route::get('/', function () {
    return redirect('/login');
});

// Rute untuk menampilkan halaman Login
Route::get('/login', function () {
    return view('login');
});

// Rute untuk menampilkan Dashboard Ketua
Route::get('/ketua/dashboard', function () {
    // Tanda titik (.) digunakan untuk masuk ke dalam folder 'ketua'
    // Mengirimkan variabel role sebagai 'ketua'
    return view('ketua.dashboard', ['role' => 'ketua']);
});

Route::get('/ketua/approval/absensi', function () {
    return view('ketua.approval.absensi', ['role' => 'ketua']);
});

Route::get('/ketua/approval/status', function () {
    return view('ketua.approval.status', ['role' => 'ketua']);
});

Route::get('/ketua/laporan', function () {
    return view('ketua.laporan.index', ['role' => 'ketua']);
});

Route::get('/ketua/periode', function () {
    return view('ketua.periode.index', ['role' => 'ketua']);
});

Route::get('/ketua/periode/meeting', function () {
    return view('ketua.periode.meeting', ['role' => 'ketua']);
});

// Rute untuk menampilkan Dashboard Staff
Route::get('/staff/dashboard', function () {
    // Mengirimkan variabel role sebagai 'staff' agar sidebar berubah
    return view('staff.dashboard', ['role' => 'staff']);
});

Route::get('/staff/mahasiswa', function () {
    return view('staff.mahasiswa.index', ['role' => 'staff']);
});

// Rute sementara untuk halaman Create dan Edit agar tombol tidak error (404)
Route::get('/staff/mahasiswa/create', function () {
    // Nanti akan kita buatkan file view-nya
    return view('staff.mahasiswa.create', ['role' => 'staff']);
});

Route::get('/staff/mahasiswa/edit', function () {
    // Nanti akan kita buatkan file view-nya
    return view('staff.mahasiswa.edit', ['role' => 'staff']);
});

Route::get('/staff/absensi', function () {
    return view('staff.absensi.index', ['role' => 'staff']);
});

Route::get('/staff/absensi/input', function () {
    return view('staff.absensi.input', ['role' => 'staff']);
});

Route::get('/staff/keanggotaan', function () {
    return view('staff.keanggotaan.index', ['role' => 'staff']);
});

Route::get('/staff/keanggotaan/ajukan', function () {
    return view('staff.keanggotaan.ajukan_status', ['role' => 'staff']);
});
