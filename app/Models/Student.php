<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar data siswa bisa disimpan
    protected $fillable = [
        'name',
        'student_id',
        'class'
    ];

    // Relasi ke tabel Attendance (Satu siswa punya banyak absensi)
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}