@extends('layouts.app')

@section('title', 'Input Absensi')

@section('content')
<div class="content-header">
    <h1>Input Absensi</h1>
    <a href="{{ url('staff/absensi') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="alert alert-info" style="margin-bottom: 20px;">
    <strong>Periode:</strong> Semester Ganjil 2026<br>
    <strong>Pertemuan:</strong> Pertemuan 3<br>
    <strong>Tanggal:</strong> 19/02/2026
</div>

<form action="#" class="form-horizontal">
    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Daftar Mahasiswa</h2>
            <div class="quick-actions">
                <button type="button" class="btn btn-sm btn-success" onclick="setAllStatus(1)">Semua Hadir</button>
                <button type="button" class="btn btn-sm btn-warning" onclick="setAllStatus(2)">Semua Izin</button>
                <button type="button" class="btn btn-sm btn-danger" onclick="setAllStatus(3)">Semua Alpha</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Angkatan</th>
                            <th width="200">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>23552011342</td>
                            <td>Sulastian Setiadi</td>
                            <td>2023</td>
                            <td>
                                <select class="form-control attendance-select">
                                    <option value="0">-- Pilih --</option>
                                    <option value="1">Hadir</option>
                                    <option value="2">Izin</option>
                                    <option value="3">Alpha</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>22552011999</td>
                            <td>Andi Wijaya</td>
                            <td>2022</td>
                            <td>
                                <select class="form-control attendance-select">
                                    <option value="0">-- Pilih --</option>
                                    <option value="1">Hadir</option>
                                    <option value="2">Izin</option>
                                    <option value="3">Alpha</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>23552011222</td>
                            <td>Siti Aminah</td>
                            <td>2023</td>
                            <td>
                                <select class="form-control attendance-select">
                                    <option value="0">-- Pilih --</option>
                                    <option value="1">Hadir</option>
                                    <option value="2">Izin</option>
                                    <option value="3">Alpha</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="form-actions" style="margin-top: 20px;">
        <button type="button" class="btn btn-primary btn-lg" onclick="alert('Demo: Data absensi berhasil disimpan!'); window.location.href='{{ url('staff/absensi') }}'">💾 Simpan Absensi</button>
        <a href="{{ url('staff/absensi') }}" class="btn btn-secondary btn-lg">Batal</a>
    </div>
</form>

@push('scripts')
<script>
// Fungsi JavaScript untuk mengubah semua select box secara massal
function setAllStatus(statusId) {
    const selects = document.querySelectorAll('.attendance-select');
    selects.forEach(select => {
        select.value = statusId;
    });
}
</script>
@endpush
@endsection