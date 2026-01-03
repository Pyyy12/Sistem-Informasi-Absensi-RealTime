<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Attendance;
use Livewire\WithPagination; // Untuk pagination

class AttendanceList extends Component
{
    use WithPagination; // Mengaktifkan fitur pagination

    public $search = '';
    public $perPage = 10; // Jumlah item per halaman

    public function render()
    {
        $attendances = Attendance::with('student') // Ambil data siswa juga
            ->when($this->search, function ($query) {
                $query->whereHas('student', function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                             ->orWhere('student_id', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('check_in', 'desc')
            ->paginate($this->perPage);

        return view('livewire.attendance-list', [
            'attendances' => $attendances,
        ]);
    }

    // Reset halaman ketika search berubah
    public function updatedSearch()
    {
        $this->resetPage();
    }
}