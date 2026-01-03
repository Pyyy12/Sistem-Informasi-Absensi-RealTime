<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">Presensi Siswa Digital</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex flex-col items-center">
            <div id="my_camera" class="w-full h-64 bg-gray-200 rounded-lg overflow-hidden border-4 border-indigo-500"></div>
            <button onclick="take_snapshot()" class="mt-4 px-6 py-2 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition">
                Ambil Foto & Absen
            </button>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Pilih Siswa</label>
                <select wire:model="student_id" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Pilih Nama --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->name }}</option>
                    @endforeach
                </select>
            </div>
            
            @if (session()->has('message'))
                <div class="p-3 bg-green-100 text-green-700 rounded-lg">
                    {{ session('message') }}
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
    <script>
        Webcam.set({
            width: 400,
            height: 300,
            image_format: 'jpeg',
            jpeg_quality: 90
        });
        Webcam.attach('#my_camera');

        function take_snapshot() {
            Webcam.snap(function(data_uri) {
                @this.set('photo', data_uri);
                @this.call('saveAttendance');
            });
        }
    </script>
</div>