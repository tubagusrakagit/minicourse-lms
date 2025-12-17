<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Overview') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Siswa</p>
                        <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ $totalStudents }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Kelas</p>
                        <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ $totalCourses }}</p>
                    </div>
                    <div class="p-3 bg-indigo-100 rounded-full text-indigo-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Materi</p>
                        <p class="mt-1 text-3xl font-extrabold text-gray-900">{{ $totalModules }}</p>
                    </div>
                    <div class="p-3 bg-emerald-100 rounded-full text-emerald-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                </div>

            </div>


            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-lg text-gray-800">Siswa Terbaru</h3>
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    
                    <div class="space-y-4">
                        @forelse($recentUsers as $student)
                            <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ $student->name }}</p>
                                    <p class="text-xs text-gray-500">Mendaftar {{ $student->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Belum ada siswa mendaftar.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-lg text-gray-800">Kelas Terbaru</h3>
                        <a href="{{ route('admin.courses.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    
                    <div class="space-y-4">
                        @forelse($recentCourses as $course)
                            <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-lg transition">
                                <img src="{{ Storage::url($course->thumbnail) }}" class="w-16 h-10 object-cover rounded shadow-sm">
                                
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-gray-900 line-clamp-1">{{ $course->title }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $course->access_type == 'premium' ? 'Rp '.number_format($course->price) : 'Gratis' }}
                                    </p>
                                </div>

                                <a href="{{ route('admin.courses.edit', $course->id) }}" class="p-2 text-gray-400 hover:text-blue-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </a>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Belum ada kelas dibuat.</p>
                        @endforelse

                        <a href="{{ route('admin.courses.create') }}" class="block text-center mt-4 w-full py-2 border-2 border-dashed border-gray-300 text-gray-500 rounded-lg hover:border-blue-500 hover:text-blue-600 transition font-bold text-sm">
                            + Buat Kelas Baru
                        </a>
                    </div>
                </div>

            </div>
            
        </div>
    </div>
</x-app-layout>