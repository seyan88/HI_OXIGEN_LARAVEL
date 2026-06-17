@extends('layouts.app')

@section('title', 'Dashboard Staff')

@section('content')
<div class="content-header">
    <h1>Dashboard Staff</h1>
    <p>Selamat datang, Staff Admin!</p>
</div>

<div class="stats-grid">
    <div class="stat-card stat-blue">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
            <h3>124</h3> <p>Total Mahasiswa</p>
        </div>
    </div>
    
    <div class="stat-card stat-green">
        <div class="stat-icon">🆕</div>
        <div class="stat-info">
            <h3>45</h3> <p>Calon Anggota</p>
        </div>
    </div>
    
    <div class="stat-card stat-purple">
        <div class="stat-icon">⭐</div>
        <div class="stat-info">
            <h3>79</h3> <p>Anggota Aktif</p>
        </div>
    </div>
    
    <div class="stat-card stat-orange">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
            <h3>8</h3> <p>Absensi Pending</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Mahasiswa Terbaru</h2>
        {{-- <a href="{{ url('staff/mahasiswa') }}" class="btn btn-primary">Lihat Semua</a> --}}
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Angkatan</th>
                    <th>Email</th>
                    <th>No. WA</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>23552011342</td>
                    <td>Sulastian Setiadi</td>
                    <td>2023</td>
                    <td>sulastian@example.com</td>
                    <td>081234567890</td>
                </tr>
                <tr>
                    <td>23552011111</td>
                    <td>Budi Santoso</td>
                    <td>2023</td>
                    <td>budi@example.com</td>
                    <td>082198765432</td>
                </tr>
                <tr>
                    <td>23552011222</td>
                    <td>Siti Aminah</td>
                    <td>2023</td>
                    <td>siti.a@example.com</td>
                    <td>085311223344</td>
                </tr>
                 <tr>
                    <td>24552011001</td>
                    <td>Mahasiswa Baru Satu</td>
                    <td>2024</td>
                    <td>maba1@example.com</td>
                    <td>089912312312</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection