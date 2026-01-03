<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Sekolah</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-poppins { font-family: 'Poppins', sans-serif; }
        
        /* Animasi halusnya */
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    @livewireStyles
</head>
<body class="bg-[#f8fafc] text-slate-900">
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200 shadow-sm">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-violet-500 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 group-hover:rotate-6 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A10.003 10.003 0 0112 3v1m0 16v1m0-1a10.003 10.003 0 01-9.357-6.557l-.056-.108a9.963 9.963 0 011.059-8.359l.067-.101M12 11h.01" />
                    </svg>
                </div>
                <span class="font-poppins font-bold text-xl tracking-tight text-slate-800">E-Absensi</span>
            </a>

            <div class="flex items-center space-x-1">
                <a href="{{ route('attendance.index') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ request()->routeIs('attendance.index') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }}">
                   Beranda
                </a>
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }}">
                   Laporan Admin
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8 fade-in">
        {{ $slot }}
    </main>

    @livewireScripts
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Perbaikan Listener untuk Livewire v3 (Laravel 11)
        window.addEventListener('swal:modal', event => {
            // Livewire v3 membungkus detail di dalam array/object berbeda
            const data = event.detail[0] || event.detail; 
            
            Swal.fire({
                title: data.title,
                text: data.text,
                icon: data.icon,
                confirmButtonColor: '#4f46e5',
                borderRadius: '15px',
                showConfirmButton: false,
                timer: 2500, // Menutup otomatis agar user tidak perlu klik OK
                timerProgressBar: true
            });
        });
    </script>
</body>
</html>