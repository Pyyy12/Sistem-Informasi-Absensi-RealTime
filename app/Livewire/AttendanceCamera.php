<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceCamera extends Component
{
    public $photo; // Menyimpan data base64 dari webcam
    public $student_id;

    /**
     * Menampilkan daftar siswa di form
     */
    public function render()
    {
        return view('livewire.attendance-camera', [
            'students' => Student::orderBy('name', 'asc')->get()
        ]);
    }

    /**
     * Proses simpan absensi dan foto
     */
    public function saveAttendance()
    {
        // 1. Validasi Input
        $this->validate([
            'student_id' => 'required|exists:students,id',
            'photo' => 'required'
        ], [
            'student_id.required' => 'Pilih nama siswa terlebih dahulu.',
            'photo.required' => 'Kamera gagal menangkap gambar. Silakan coba lagi.'
        ]);

        try {
            // 2. Proses Decode Base64
            $img = $this->photo;
            $image_parts = explode(";base64,", $img);
            
            if (count($image_parts) < 2) {
                $this->dispatch('swal:modal', [
                    'title' => 'Gagal!',
                    'text' => 'Format gambar tidak valid atau kamera belum siap.',
                    'icon' => 'error'
                ]);
                return;
            }

            $image_base64 = base64_decode($image_parts[1]);
            
            // 3. Penentuan Nama File
            $fileName = 'absensi_' . time() . '_' . Str::random(10) . '.png';
            
            // 4. Simpan File menggunakan Disk Public (storage/app/public/absensi)
            // Menggunakan Disk 'public' memastikan file masuk ke folder yang benar untuk symlink
            Storage::disk('public')->put('absensi/' . $fileName, $image_base64);

            // 5. Simpan ke Database
            Attendance::create([
                'student_id' => $this->student_id,
                'check_in' => now(),
                'photo' => $fileName
            ]);

            // 6. Reset input setelah berhasil
            $this->reset(['student_id', 'photo']);
            
            // 7. Picu notifikasi sukses ke frontend
            $this->dispatch('swal:modal', [
                'title' => 'Berhasil!',
                'text' => 'Presensi Anda telah tercatat. Terima kasih!',
                'icon' => 'success'
            ]);

        } catch (\Exception $e) {
            // Log error jika terjadi kegagalan sistem (misal: folder tidak bisa ditulisi)
            $this->dispatch('swal:modal', [
                'title' => 'Sistem Error',
                'text' => 'Gagal menyimpan: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }
}