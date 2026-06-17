@extends('layouts.app')

@section('title', 'Dashboard Ketua')

@section('content')
<div class="content-header">
    <h1>Dashboard Ketua Divisi</h1>
    <p>Selamat datang, Sulastian Setiadi!</p>
</div>

<div class="stats-grid">
    <div class="stat-card stat-blue">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
            <h3>124</h3> <p>Total Mahasiswa</p>
        </div>
    </div>
    
    <div class="stat-card stat-warning">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
            <h3>8</h3> <p>Absensi Pending</p>
            <a href="{{ url('ketua/approval/absensi') }}" class="stat-link">Lihat →</a>
        </div>
    </div>
    
    <div class="stat-card stat-orange">
        <div class="stat-icon">📋</div>
        <div class="stat-info">
            <h3>3</h3> <p>Status Pending</p>
            <a href="{{ url('ketua/approval/status') }}" class="stat-link">Lihat →</a>
        </div>
    </div>
    
    <div class="stat-card stat-purple">
        <div class="stat-icon">📅</div>
        <div class="stat-info">
            <h3>2</h3> <p>Total Periode</p>
            <a href="{{ url('ketua/periode') }}" class="stat-link">Kelola →</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Absensi Menunggu Approval</h2>
        <a href="{{ url('ketua/approval/absensi') }}" class="btn btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Pertemuan</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Diinput Oleh</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Semester Ganjil 2026</td>
                    <td>Pertemuan 3</td>
                    <td>23552011342</td>
                    <td>Sulastian Setiadi</td>
                    <td><span class="badge badge-success">Hadir</span></td>
                    <td>Staff Admin</td>
                </tr>
                <tr>
                    <td>Semester Ganjil 2026</td>
                    <td>Pertemuan 3</td>
                    <td>23552011111</td>
                    <td>Budi Santoso</td>
                    <td><span class="badge badge-danger">Alpha</span></td>
                    <td>Staff Admin</td>
                </tr>
                <tr>
                    <td>Semester Ganjil 2026</td>
                    <td>Pertemuan 3</td>
                    <td>23552011222</td>
                    <td>Siti Aminah</td>
                    <td><span class="badge badge-warning">Izin</span></td>
                    <td>Staff Admin</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Perubahan Status Menunggu Approval</h2>
        <a href="{{ url('ketua/approval/status') }}" class="btn btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Angkatan</th>
                    <th>Status Baru</th>
                    <th>Diajukan Oleh</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>23552011342</td>
                    <td>Sulastian Setiadi</td>
                    <td>2023</td>
                    <td><span class="badge badge-info">Calon Anggota</span></td>
                    <td>Staff HRD</td>
                </tr>
                <tr>
                    <td>22552011999</td>
                    <td>Andi Wijaya</td>
                    <td>2022</td>
                    <td><span class="badge badge-success">Anggota Aktif</span></td>
                    <td>Staff HRD</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection