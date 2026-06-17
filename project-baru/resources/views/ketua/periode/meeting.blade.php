@extends('layouts.app')

@section('title', 'Kelola Pertemuan')

@section('content')
<div class="content-header">
    <h1>Kelola Pertemuan</h1>
    <a href="{{ url('ketua/periode') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="alert alert-info" style="margin-bottom: 20px;">
    <strong>Periode:</strong> Semester Ganjil 2026<br>
    <strong>Durasi:</strong> 01/02/2026 - 30/06/2026
</div>

<div class="card">
    <div class="card-header">
        <h2>Generate Pertemuan</h2>
    </div>
    <div class="card-body">
        <form action="#" class="form-horizontal" style="display: flex; gap: 15px; align-items: flex-end;">
            <div class="form-group">
                <label>Jumlah Pertemuan (1-20)</label>
                <input type="number" class="form-control" name="total_meetings" min="1" max="20" value="14" required>
            </div>
            <div class="form-group">
                <button type="button" class="btn btn-primary" onclick="if(confirm('Generate ulang akan menghapus pertemuan lama. Lanjutkan?')) alert('Demo: Pertemuan berhasil digenerate!')">
                    Generate Pertemuan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Daftar Pertemuan</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="150">Pertemuan</th>
                        <th>Tanggal</th>
                        <th width="200">Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Pertemuan 1</strong></td>
                        <td>
                            <form action="#" style="display:inline-flex;gap:10px;">
                                <input type="date" class="form-control" value="2026-02-05">
                                <button type="button" class="btn btn-sm btn-primary" onclick="alert('Demo: Tanggal pertemuan 1 disimpan!')">Simpan</button>
                            </form>
                        </td>
                        <td>
                            <span class="badge badge-info">120 mahasiswa</span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Pertemuan 2</strong></td>
                        <td>
                            <form action="#" style="display:inline-flex;gap:10px;">
                                <input type="date" class="form-control" value="2026-02-12">
                                <button type="button" class="btn btn-sm btn-primary" onclick="alert('Demo: Tanggal pertemuan 2 disimpan!')">Simpan</button>
                            </form>
                        </td>
                        <td>
                            <span class="badge badge-info">118 mahasiswa</span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Pertemuan 3</strong></td>
                        <td>
                            <form action="#" style="display:inline-flex;gap:10px;">
                                <input type="date" class="form-control" value="2026-02-19">
                                <button type="button" class="btn btn-sm btn-primary" onclick="alert('Demo: Tanggal pertemuan 3 disimpan!')">Simpan</button>
                            </form>
                        </td>
                        <td>
                            <span class="badge badge-secondary">Belum ada absen</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection