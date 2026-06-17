@extends('layouts.app')

@section('title', 'Ajukan Perubahan Status')

@section('content')
<div class="content-header">
    <h1>Ajukan Perubahan Status Keanggotaan</h1>
    <a href="{{ url('staff/keanggotaan') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <div class="card-header">
        <h2>Form Pengajuan</h2>
    </div>
    <div class="card-body">
        <form action="#" class="form-horizontal">
            <div class="form-group">
                <label for="student_id">Pilih Mahasiswa <span class="required">*</span></label>
                <select id="student_id" name="student_id" class="form-control" required onchange="showCurrentStatus()">
                    <option value="">-- Pilih Mahasiswa --</option>
                    <option value="1" data-status="Calon Anggota">23552011342 - Sulastian Setiadi (2023)</option>
                    <option value="2" data-status="Pasif Tahap 1">22552011999 - Andi Wijaya (2022)</option>
                    <option value="3" data-status="Anggota Aktif">23552011222 - Siti Aminah (2023)</option>
                </select>
            </div>
            
            <div id="current-status-info" class="alert alert-info" style="display: none; margin: 15px 0;">
                <strong>Status Saat Ini:</strong> <span id="current-status-text"></span>
            </div>
            
            <div class="form-group">
                <label for="status_id">Status Baru <span class="required">*</span></label>
                <select id="status_id" name="status_id" class="form-control" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="CA">Calon Anggota (CA)</option>
                    <option value="AK">Anggota Aktif (AK)</option>
                    <option value="P1">Pasif Tahap 1 (P1) - Maks. 6 bulan</option>
                    <option value="P2">Pasif Tahap 2 (P2) - Maks. 3 bulan</option>
                    <option value="CO">Cut Off (CO)</option>
                </select>
            </div>
            
            <div class="alert alert-warning" style="margin: 15px 0;">
                <strong>Catatan:</strong> Perubahan status memerlukan approval dari Ketua Divisi.
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-primary" onclick="alert('Demo: Perubahan status berhasil diajukan! Menunggu approval dari Ketua.'); window.location.href='{{ url('staff/keanggotaan') }}'">Ajukan Perubahan</button>
                <a href="{{ url('staff/keanggotaan') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showCurrentStatus() {
    const select = document.getElementById('student_id');
    const option = select.options[select.selectedIndex];
    const statusInfo = document.getElementById('current-status-info');
    const statusText = document.getElementById('current-status-text');
    
    if (option.value) {
        statusText.textContent = option.getAttribute('data-status');
        statusInfo.style.display = 'block';
    } else {
        statusInfo.style.display = 'none';
    }
}
</script>
@endpush
@endsection