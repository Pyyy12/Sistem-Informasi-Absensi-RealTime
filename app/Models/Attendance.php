<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar data absensi bisa disimpan
    protected $fillable = [
        'student_id',
        'check_in',
        'photo'
    ];

    // Agar kolom check_in otomatis terbaca sebagai objek Carbon (tanggal/waktu)
    protected $casts = [
        'check_in' => 'datetime',
    ];

    // Relasi balik ke Student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}   