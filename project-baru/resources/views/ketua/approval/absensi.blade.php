@extends('layouts.app')

@section('title', 'Approval Absensi')

@section('content')
<div class="content-header">
    <h1>Approval Absensi</h1>
</div>

{{-- 
<div class="alert alert-success">Pesan sukses mockup</div>
<div class="alert alert-error">Pesan error mockup</div> 
--}}

<form action="#" method="GET">
    <input type="hidden" name="action" id="actionInput">
    <div class="card">
        <div class="card-header">
            <h2>Absensi Menunggu Approval</h2>
            <div class="btn-group">
                <button type="button" class="btn btn-success" onclick="alert('Demo: Tombol Approve Terpilih ditekan')">
                    ✓ Approve Terpilih
                </button>
                <button type="button" class="btn btn-danger" onclick="alert('Demo: Tombol Tolak Terpilih ditekan')">
                    ✗ Tolak Terpilih
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="checkAll" onchange="toggleAll(this)">
                            </th>
                            <th>Periode</th>
                            <th>Pertemuan</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Angkatan</th>
                            <th>Status</th>
                            <th>Diinput Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="checkbox" class="attendance-checkbox"></td>
                            <td>Semester Ganjil 2026</td>
                            <td>Pertemuan 3</td>
                            <td>23552011342</td>
                            <td>Sulastian Setiadi</td>
                            <td>2023</td>
                            <td><span class="badge badge-success">Hadir</span></td>
                            <td>Staff Admin</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="attendance-checkbox"></td>
                            <td>Semester Ganjil 2026</td>
                            <td>Pertemuan 3</td>
                            <td>23552011111</td>
                            <td>Budi Santoso</td>
                            <td>2023</td>
                            <td><span class="badge badge-danger">Alpha</span></td>
                            <td>Staff Admin</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="attendance-checkbox"></td>
                            <td>Semester Ganjil 2026</td>
                            <td>Pertemuan 3</td>
                            <td>23552011222</td>
                            <td>Siti Aminah</td>
                            <td>2023</td>
                            <td><span class="badge badge-warning">Izin</span></td>
                            <td>Staff Admin</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function toggleAll(source) {
    document.querySelectorAll('.attendance-checkbox')
        .forEach(cb => cb.checked = source.checked);
}
</script>
@endpush
@endsection