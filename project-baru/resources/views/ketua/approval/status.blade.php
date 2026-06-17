@extends('layouts.app')

@section('title', 'Approval Status Keanggotaan')

@section('content')
<div class="content-header">
    <h1>Approval Status Keanggotaan</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2>Perubahan Status Menunggu Approval</h2>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Angkatan</th>
                        <th>Status Saat Ini</th>
                        <th>Mulai Sejak</th>
                        <th>Durasi</th>
                        <th>Status Baru</th>
                        <th>Diajukan Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>23552011342</td>
                        <td>Sulastian Setiadi</td>
                        <td>2023</td>
                        <td><span class="badge badge-secondary">Belum ada</span></td>
                        <td>01/03/2026</td>
                        <td>1 bulan, 17 hari</td>
                        <td><span class="badge badge-info">Calon Anggota</span></td>
                        <td>Staff HRD</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-success" onclick="alert('Demo: Status di-approve!')">
                                ✓ Approve
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="alert('Demo: Status ditolak!')">
                                ✗ Tolak
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>22552011999</td>
                        <td>Andi Wijaya</td>
                        <td>2022</td>
                        <td><span class="badge badge-info">Calon Anggota</span></td>
                        <td>15/10/2025</td>
                        <td>8 bulan, 2 hari</td>
                        <td><span class="badge badge-success">Anggota Aktif</span></td>
                        <td>Staff HRD</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-success" onclick="alert('Demo: Status di-approve!')">
                                ✓ Approve
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="alert('Demo: Status ditolak!')">
                                ✗ Tolak
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection