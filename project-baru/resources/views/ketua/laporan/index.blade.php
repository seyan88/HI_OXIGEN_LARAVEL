@extends('layouts.app')

@section('title', 'Generate Laporan')

@section('content')
<div class="content-header">
    <h1>Generate Laporan Absensi</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2>Parameter Laporan</h2>
    </div>
    <div class="card-body">
        <form action="#" class="form-horizontal">
            <div class="form-group">
                <label for="period_id">Periode <span class="required">*</span></label>
                <select id="period_id" name="period_id" class="form-control" required>
                    <option value="">-- Pilih Periode --</option>
                    <option value="1">Semester Ganjil 2026 (01/02/2026 - 30/06/2026)</option>
                    <option value="2">Semester Genap 2025 (01/08/2025 - 30/12/2025)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="angkatan_id">Angkatan (Opsional)</label>
                <select id="angkatan_id" name="angkatan_id" class="form-control">
                    <option value="">Semua Angkatan</option>
                    <option value="2024">2024</option>
                    <option value="2023">2023</option>
                    <option value="2022">2022</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="month">Bulan (Opsional)</label>
                <select id="month" name="month" class="form-control">
                    <option value="">Semua Bulan</option>
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06" selected>Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="year">Tahun (Opsional)</label>
                <select id="year" name="year" class="form-control">
                    <option value="">Semua Tahun</option>
                    <option value="2026" selected>2026</option>
                    <option value="2025">2025</option>
                    <option value="2024">2024</option>
                    <option value="2023">2023</option>
                </select>
            </div>
            
            <div class="alert alert-info" style="margin-top: 15px;">
                <strong>Catatan:</strong> Laporan akan menampilkan data absensi yang sudah diapprove.
                Jika memilih bulan dan tahun, hanya pertemuan pada bulan/tahun tersebut yang akan ditampilkan.
            </div>
            
            <div class="form-actions" style="margin-top: 20px;">
                <button type="button" class="btn btn-primary btn-lg" onclick="alert('Demo UI: Memproses data absensi...\n\nMen-generate file PDF...\n\nLaporan berhasil diunduh!')">
                    📄 Generate PDF
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2>Petunjuk</h2>
    </div>
    <div class="card-body">
        <ol style="padding-left: 20px; line-height: 1.6;">
            <li>Pilih periode yang akan dilaporkan</li>
            <li>Pilih angkatan jika ingin laporan per angkatan (opsional)</li>
            <li>Pilih bulan dan tahun jika ingin laporan bulanan (opsional)</li>
            <li>Klik "Generate PDF" untuk membuat laporan</li>
            <li>PDF akan terbuka di tab baru dan dapat didownload atau dicetak</li>
        </ol>
    </div>
</div>
@endsection