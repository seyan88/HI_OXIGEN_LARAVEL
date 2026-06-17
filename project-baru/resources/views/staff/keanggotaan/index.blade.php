@extends('layouts.app')

@section('title', 'Status Keanggotaan')

@section('content')
<div class="content-header">
    <h1>Status Keanggotaan</h1>
    <a href="{{ url('staff/keanggotaan/ajukan') }}" class="btn btn-primary">Ajukan Perubahan Status</a>
</div>

<div class="card">
    <div class="card-header">
        <h2>Daftar Status Keanggotaan Mahasiswa</h2>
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
                        <th>Approval</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>23552011342</td>
                        <td>Sulastian Setiadi</td>
                        <td>2023</td>
                        <td><span class="badge badge-info">Calon Anggota</span></td>
                        <td>01/03/2026</td>
                        <td>3 bulan, 16 hari</td>
                        <td><span class="badge badge-success">✓ Approved</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>22552011999</td>
                        <td>Andi Wijaya</td>
                        <td>2022</td>
                        <td><span class="badge badge-warning">Pasif Tahap 1</span></td>
                        <td>01/10/2025</td>
                        <td>8 bulan, 2 hari ⚠️ Melebihi batas waktu!</td>
                        <td><span class="badge badge-success">✓ Approved</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>23552011222</td>
                        <td>Siti Aminah</td>
                        <td>2023</td>
                        <td><span class="badge badge-success">Anggota Aktif</span></td>
                        <td>15/06/2026</td>
                        <td>-</td>
                        <td><span class="badge badge-warning">Pending</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2>Keterangan Status Keanggotaan</h2>
    </div>
    <div class="card-body">
        <ul class="status-legend" style="list-style: none; padding-left: 0; line-height: 1.8;">
            <li><span class="badge badge-info" style="display:inline-block; width:40px; text-align:center;">CA</span> Calon Anggota - Untuk angkatan baru yang baru mendaftar</li>
            <li><span class="badge badge-success" style="display:inline-block; width:40px; text-align:center;">AK</span> Anggota Aktif - Anggota yang menjadi BPH</li>
            <li><span class="badge badge-warning" style="display:inline-block; width:40px; text-align:center;">P1</span> Pasif Tahap 1 - Maksimal 6 bulan</li>
            <li><span class="badge badge-orange" style="display:inline-block; width:40px; text-align:center;">P2</span> Pasif Tahap 2 - Maksimal 3 bulan (setelah P1)</li>
            <li><span class="badge badge-danger" style="display:inline-block; width:40px; text-align:center;">CO</span> Cut Off - Status akhir jika tetap pasif</li>
        </ul>
    </div>
</div>
@endsection