@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="content-header">
    <h1>Data Mahasiswa</h1>
    <a href="{{ url('staff/mahasiswa/create') }}" class="btn btn-primary">+ Tambah Mahasiswa</a>
</div>

<div class="card">
    <div class="card-header">
        <h2>Filter & Pencarian</h2>
    </div>
    <div class="card-body">
        <form action="#" method="GET" class="filter-form">
            <div class="form-row" style="display: flex; gap: 15px; align-items: flex-end;">
                <div class="form-group" style="flex: 1;">
                    <label>Angkatan</label>
                    <select name="angkatan" class="form-control">
                        <option value="">Semua Angkatan</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                    </select>
                </div>
                
                <div class="form-group" style="flex: 2;">
                    <label>Pencarian (NIM/Nama)</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari...">
                </div>
                
                <div class="form-group">
                    <button type="button" class="btn btn-primary" onclick="alert('Demo: Filter data diterapkan')">Filter</button>
                    <a href="{{ url('staff/mahasiswa') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Daftar Mahasiswa</h2>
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
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>No. WA</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>23552011342</td>
                        <td>Sulastian Setiadi</td>
                        <td>2023</td>
                        <td>sulastian@example.com</td>
                        <td>081234567890</td>
                        <td>081234567890</td>
                        <td><span class="badge badge-info">Calon Anggota</span></td>
                        <td>
                            <a href="{{ url('staff/mahasiswa/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="#" class="btn btn-sm btn-danger" onclick="return confirm('Demo: Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>22552011999</td>
                        <td>Andi Wijaya</td>
                        <td>2022</td>
                        <td>andi@example.com</td>
                        <td>082198765432</td>
                        <td>082198765432</td>
                        <td><span class="badge badge-success">Anggota Aktif</span></td>
                        <td>
                            <a href="{{ url('staff/mahasiswa/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="#" class="btn btn-sm btn-danger" onclick="return confirm('Demo: Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection