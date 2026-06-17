@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="content-header">
    <h1>Edit Data Mahasiswa</h1>
    <a href="{{ url('staff/mahasiswa') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <div class="card-header">
        <h2>Form Edit Mahasiswa</h2>
    </div>
    <div class="card-body">
        <form action="#" class="form-horizontal">
            <div class="form-group">
                <label for="nim">NIM <span class="required">*</span></label>
                <input type="text" id="nim" name="nim" class="form-control" required value="23552011342">
            </div>
            
            <div class="form-group">
                <label for="nama">Nama Lengkap <span class="required">*</span></label>
                <input type="text" id="nama" name="nama" class="form-control" required value="Sulastian Setiadi">
            </div>
            
            <div class="form-group">
                <label for="angkatan_id">Angkatan <span class="required">*</span></label>
                <select id="angkatan_id" name="angkatan_id" class="form-control" required>
                    <option value="">Pilih Angkatan</option>
                    <option value="2024">2024</option>
                    <option value="2023" selected>2023</option>
                    <option value="2022">2022</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" class="form-control" required value="sulastian.setiadi@example.com">
            </div>
            
            <div class="form-group">
                <label for="no_telp">No. Telepon <span class="required">*</span></label>
                <input type="tel" id="no_telp" name="no_telp" class="form-control" required value="081234567890">
            </div>
            
            <div class="form-group">
                <label for="no_wa">No. WhatsApp <span class="required">*</span></label>
                <input type="tel" id="no_wa" name="no_wa" class="form-control" required value="081234567890">
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-primary" onclick="alert('Demo: Data mahasiswa berhasil diperbarui!'); window.location.href='{{ url('staff/mahasiswa') }}'">Update</button>
                <a href="{{ url('staff/mahasiswa') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection