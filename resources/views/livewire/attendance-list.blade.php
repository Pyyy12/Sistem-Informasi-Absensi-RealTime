<div class="max-w-7xl mx-auto mt-10 p-6 bg-white rounded-xl shadow-lg">
    <h2 class="text-3xl font-bold text-center text-indigo-700 mb-8">Laporan Presensi Siswa</h2>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="relative w-full md:w-1/3">
            <input wire:model.live.debounce.300ms="search" type="text" 
                   placeholder="Cari nama atau NIS..." 
                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            <div class="absolute left-3 top-2.5 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
        
        <div class="flex items-center space-x-2">
            <label class="text-sm font-medium text-gray-600">Tampilkan:</label>
            <select wire:model.live="perPage" class="border border-gray-300 rounded-lg py-1.5 px-3 focus:ring-indigo-500">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
            </select>
        </div>
    </div>

    @if($attendances->isEmpty())
        <div class="p-12 text-center bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
            <div class="text-gray-400 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-gray-500 font-medium">Data absensi tidak ditemukan.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Bukti Foto</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Identitas Siswa</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu Masuk</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($attendances as $attendance)
                        <tr class="hover:bg-indigo-50/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="relative h-14 w-14 group">
                                    <img src="{{ asset('storage/absensi/' . $attendance->photo) }}" 
                                         alt="Foto {{ $attendance->student->name }}" 
                                         class="h-14 w-14 object-cover rounded-lg border border-gray-200 shadow-sm transition group-hover:scale-110"
                                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($attendance->student->name) }}&color=7F9CF5&background=EBF4FF'">
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">{{ $attendance->student->name }}</div>
                                <div class="text-xs text-gray-500">NIS: {{ $attendance->student->student_id }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $attendance->student->class }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-mono">
                                {{ $attendance->check_in->format('d/m/Y') }}
                                <span class="text-indigo-600 font-bold ml-1">{{ $attendance->check_in->format('H:i') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $attendances->links() }}
        </div>
    @endif
</div>