<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AttendanceCamera; // Import komponen kamera
use App\Livewire\AttendanceList;   // Import komponen dashboard admin

// Halaman utama untuk Siswa melakukan Absensi
Route::get('/', AttendanceCamera::class)->name('attendance.index');

// Halaman Dashboard Admin untuk melihat rekap absensi
Route::get('/admin/dashboard', AttendanceList::class)->name('admin.dashboard');