@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
<div class="content-header">
    <h1>Input Absensi</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2>Pilih Periode & Pertemuan</h2>
    </div>
    <div class="card-body">
        <div class="periode-list">
            
            <div class="periode-card" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                <h3>Semester Ganjil 2026</h3>
                <p class="periode-date" style="color: #666; margin-bottom: 15px;">
                    01/02/2026 - 30/06/2026
                </p>
                
                <div class="meeting-grid" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ url('staff/absensi/input') }}" class="meeting-btn" style="flex: 1; min-width: 200px; padding: 15px; border: 1px solid #007bff; border-radius: 8px; text-decoration: none; color: #333; background-color: #f8fbff; transition: 0.3s;">
                        <div class="meeting-number" style="font-weight: bold; font-size: 1.1em; color: #007bff;">Pertemuan 1</div>
                        <div class="meeting-date" style="font-size: 0.9em; margin: 5px 0;">05/02/2026</div>
                        <div class="meeting-stats" style="font-size: 0.85em; color: #28a745;">124 mahasiswa sudah absen</div>
                    </a>
                    
                    <a href="{{ url('staff/absensi/input') }}" class="meeting-btn" style="flex: 1; min-width: 200px; padding: 15px; border: 1px solid #007bff; border-radius: 8px; text-decoration: none; color: #333; background-color: #f8fbff; transition: 0.3s;">
                        <div class="meeting-number" style="font-weight: bold; font-size: 1.1em; color: #007bff;">Pertemuan 2</div>
                        <div class="meeting-date" style="font-size: 0.9em; margin: 5px 0;">12/02/2026</div>
                        <div class="meeting-stats" style="font-size: 0.85em; color: #ffc107;">120 mahasiswa sudah absen</div>
                    </a>

                    <a href="{{ url('staff/absensi/input') }}" class="meeting-btn" style="flex: 1; min-width: 200px; padding: 15px; border: 1px dashed #6c757d; border-radius: 8px; text-decoration: none; color: #333; background-color: #fff; transition: 0.3s;">
                        <div class="meeting-number" style="font-weight: bold; font-size: 1.1em;">Pertemuan 3</div>
                        <div class="meeting-date" style="font-size: 0.9em; margin: 5px 0;">19/02/2026</div>
                        <div class="meeting-stats" style="font-size: 0.85em; color: #dc3545;">0 mahasiswa sudah absen</div>
                    </a>
                </div>
            </div>

            <div class="periode-card" style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
                <h3>Semester Genap 2025</h3>
                <p class="periode-date" style="color: #666;">
                    01/08/2025 - 30/12/2025
                </p>
                <p class="text-muted" style="font-style: italic;">Periode telah berakhir. Seluruh absensi sudah direkap.</p>
            </div>

        </div>
    </div>
</div>
@endsection