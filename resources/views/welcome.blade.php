<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Katalog Kelas</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-800">

    <nav class="absolute top-0 w-full z-20 px-6 py-4 flex justify-between items-center text-white">
        <div class="text-2xl font-bold tracking-wider uppercase flex items-center gap-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            MiniCourse
        </div>
        <div class="flex gap-4">
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg backdrop-blur-sm transition font-medium">Dashboard Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg backdrop-blur-sm transition font-medium">Dashboard Saya</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-gray-100 hover:text-white font-medium">Masuk</a>
                <a href="{{ route('register') }}" class="px-5 py-2 bg-white text-blue-900 rounded-full font-bold shadow hover:bg-gray-100 transition transform hover:scale-105">Daftar Gratis</a>
            @endauth
        </div>
    </nav>

    <header class="relative bg-gradient-to-br from-blue-900 to-indigo-800 h-[500px] flex flex-col justify-center items-center text-center px-4 overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/10 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl"></div>

        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 leading-tight relative z-10">
            Tingkatkan Skill,<br>Mulai Karir Impianmu.
        </h1>
        <p class="text-blue-100 text-lg mb-8 max-w-2xl relative z-10">
            Pelajari ribuan materi dari mentor ahli. Mulai dari coding, desain, hingga bisnis.
        </p>

        <form action="{{ route('home') }}" method="GET" class="w-full max-w-2xl relative z-10">
            <div class="relative group">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="w-full py-4 pl-6 pr-16 rounded-full text-gray-800 shadow-2xl focus:outline-none focus:ring-4 focus:ring-blue-500/30 text-lg transition-all"
                       placeholder="Apa yang ingin kamu pelajari hari ini?">
                <button type="submit" class="absolute right-2 top-2 h-10 w-10 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>
        </form>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="{{ route('home') }}" 
               class="px-6 py-2 rounded-full border transition font-medium {{ !request('access_type') ? 'bg-blue-600 text-white border-blue-600 shadow-md' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400 hover:text-blue-600' }}">
               Semua Kelas
            </a>
            <a href="{{ route('home', ['access_type' => 'premium']) }}" 
               class="px-6 py-2 rounded-full border transition font-medium {{ request('access_type') == 'premium' ? 'bg-blue-600 text-white border-blue-600 shadow-md' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400 hover:text-blue-600' }}">
            Premium
            </a>
            <a href="{{ route('home', ['access_type' => 'free']) }}" 
               class="px-6 py-2 rounded-full border transition font-medium {{ request('access_type') == 'free' ? 'bg-blue-600 text-white border-blue-600 shadow-md' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400 hover:text-blue-600' }}">
               Gratis
            </a>
        </div>

        @if($courses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($courses as $course)
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100 overflow-hidden flex flex-col h-full">
                    
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ Storage::url($course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-lg text-xs font-bold text-white shadow-sm uppercase tracking-wider 
                                {{ $course->access_type == 'premium' ? 'bg-orange-500' : 'bg-green-500' }}">
                                {{ $course->access_type }}
                            </span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition leading-tight">
                            {{ Str::limit($course->title, 50) }}
                        </h3>
                        
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2 flex-1">
                            {{ $course->description }}
                        </p>

                        <div class="flex items-center justify-between border-t border-gray-100 pt-4 mt-auto">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                                    {{ substr($course->teacher->name ?? 'A', 0, 1) }}
                                </div>
                                <div class="text-xs">
                                    <p class="text-gray-400">Mentor</p>
                                    <p class="font-bold text-gray-700">{{ explode(' ', $course->teacher->name ?? 'Admin')[0] }}</p>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                @if($course->access_type == 'premium')
                                    <p class="text-xs text-gray-400 line-through">Rp {{ number_format($course->price * 1.5, 0, ',', '.') }}</p>
                                    <p class="text-lg font-extrabold text-blue-700">Rp {{ number_format($course->price, 0, ',', '.') }}</p>
                                @else
                                    <p class="text-lg font-extrabold text-green-600">GRATIS</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-12 flex justify-center">
                @if ($courses->hasPages())
                    <div class="bg-white p-2 rounded-full shadow-sm border">
                        {{ $courses->links() }} 
                    </div>
                @endif
            </div>

        @else
            <div class="text-center py-20">
                <div class="bg-gray-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Yah, tidak ada kelas ditemukan.</h3>
                <p class="text-gray-500 mt-2">Coba kata kunci lain atau reset filter kamu.</p>
                <a href="{{ route('home') }}" class="mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-700 transition">Reset Filter</a>
            </div>
        @endif

        <div class="mt-24 mb-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Kenapa Belajar di MiniCourse?</h2>
                <p class="text-gray-500 mt-2">Platform belajar terbaik untuk meningkatkan karirmu.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Akses Seumur Hidup</h3>
                    <p class="text-gray-500">Bayar sekali saja, materi kelas bisa kamu akses selamanya kapanpun kamu mau.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6 text-purple-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Sertifikat Kompetensi</h3>
                    <p class="text-gray-500">Dapatkan sertifikat resmi setelah menyelesaikan kelas untuk portofoliomu.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6 text-orange-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Komunitas Diskusi</h3>
                    <p class="text-gray-500">Bergabung dengan grup diskusi eksklusif bersama mentor dan siswa lainnya.</p>
                </div>
            </div>
        </div>

        <div class="relative bg-gradient-to-r from-blue-900 to-indigo-900 rounded-3xl p-12 overflow-hidden text-center text-white">
            <div class="absolute top-0 left-0 w-64 h-64 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-2xl"></div>
            
            <div class="relative z-10">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-4">Siap Memulai Perjalananmu?</h2>
                <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                    Bergabunglah dengan ribuan siswa lainnya dan tingkatkan skill coding, desain, dan bisnismu hari ini.
                </p>
                
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-block bg-white text-blue-900 px-8 py-4 rounded-full font-bold shadow-lg hover:bg-gray-100 transition transform hover:scale-105">
                        Lanjut Belajar
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block bg-white text-blue-900 px-8 py-4 rounded-full font-bold shadow-lg hover:bg-gray-100 transition transform hover:scale-105">
                        Daftar Akun Gratis
                    </a>
                @endauth
            </div>
        </div>

    </main>

    <footer class="bg-white border-t py-8 text-center text-gray-500 text-sm">
        <p>&copy; {{ date('Y') }} MiniCourse. All rights reserved.</p>
    </footer>

</body>
</html>