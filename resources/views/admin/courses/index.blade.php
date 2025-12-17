<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                {{ __('Manage Courses') }}
            </h2>
            <a href="{{ route('admin.courses.create') }}" class="bg-blue-800 text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-lg hover:bg-blue-900 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Kelas Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase font-bold">Total Courses</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $courses->total() }}</p>
                </div>
                
                <div class="md:col-span-3 bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center">
                    <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Cari kursus..." class="w-full border-none focus:ring-0 text-gray-600 placeholder-gray-400">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($courses as $course)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300 group relative">
                    
                    <div class="relative h-48 w-full bg-gray-200">
                        <img src="{{ Storage::url($course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-60"></div>

                        <div class="absolute bottom-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold text-white uppercase tracking-wide
                                {{ $course->access_type == 'free' ? 'bg-green-500' : 'bg-orange-500' }}">
                                {{ $course->access_type }}
                            </span>
                        </div>

                        <div x-data="{ open: false }" class="absolute top-3 right-3">
                            <button @click="open = !open" class="p-2 bg-white/90 backdrop-blur-sm text-gray-700 hover:text-blue-600 rounded-full shadow-sm hover:bg-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                            </button>

                            <div x-show="open" @click.away="open = false" 
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl py-1 z-20 border border-gray-100" 
                                 style="display: none;">
                                <a href="{{ route('admin.courses.edit', $course->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Edit Kelas</a>
                                <a href="{{ route('admin.courses.modules.index', $course->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 font-bold text-blue-600">Kelola Materi</a>
                                <div class="border-t my-1"></div>
                                <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Hapus Kelas</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 leading-tight mb-2 group-hover:text-blue-600 transition">
                            {{ Str::limit($course->title, 40) }}
                        </h3>
                        <p class="text-sm text-gray-500 line-clamp-2 mb-4">
                            {{ $course->description }}
                        </p>
                        
                        <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                                    {{ substr($course->teacher->name ?? 'A', 0, 1) }}
                                </div>
                                <span class="text-xs text-gray-500 font-medium">{{ $course->teacher->name ?? 'Admin' }}</span>
                            </div>

                            <div class="text-right">
                                @if($course->access_type == 'premium')
                                    <span class="text-lg font-bold text-blue-800">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-lg font-bold text-green-600">Gratis</span>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $courses->links() }}
            </div>

        </div>
    </div>
</x-app-layout>