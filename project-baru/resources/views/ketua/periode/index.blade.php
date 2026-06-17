@extends('layouts.app')

@section('title', 'Kelola Periode')

@section('content')
<div class="content-header">
    <h1>Kelola Periode</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2>Tambah Periode Baru</h2>
    </div>
    <div class="card-body">
        <form action="#" class="form-horizontal">
            <div class="form-row" style="display: flex; gap: 15px; align-items: flex-end;">
                <div class="form-group" style="flex: 2;">
                    <label for="period_name">Nama Periode</label>
                    <input type="text" id="period_name" name="period_name" class="form-control" 
                        placeholder="Contoh: Semester Genap 2025/2026" required>
                </div>
                
                <div class="form-group" style="flex: 1;">
                    <label for="start_date">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" required>
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="end_date">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <button type="button" class="btn btn-primary" onclick="alert('Demo: Periode baru berhasil ditambahkan!')">Tambah Periode</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Daftar Periode</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Periode</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Jumlah Pertemuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Semester Ganjil 2026</strong></td>
                        <td>01/02/2026</td>
                        <td>30/06/2026</td>
                        <td>14 pertemuan</td>
                        <td>
                            <a href="{{ url('ketua/periode/meeting') }}" class="btn btn-sm btn-primary">
                                Kelola Pertemuan
                            </a>
                            <a href="#" class="btn btn-sm btn-danger" onclick="return confirm('Demo: Yakin ingin menghapus periode ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Semester Genap 2025</strong></td>
                        <td>01/08/2025</td>
                        <td>30/12/2025</td>
                        <td>16 pertemuan</td>
                        <td>
                            <a href="{{ url('ketua/periode/meeting') }}" class="btn btn-sm btn-primary">
                                Kelola Pertemuan
                            </a>
                            <a href="#" class="btn btn-sm btn-danger" onclick="return confirm('Demo: Yakin ingin menghapus periode ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection