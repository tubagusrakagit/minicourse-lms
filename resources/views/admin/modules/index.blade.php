<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Materi: {{ $course->title }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.courses.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
                <a href="{{ route('admin.courses.modules.create', $course->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Tambah Materi
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if($modules->isEmpty())
                        <p class="text-gray-500 text-center">Belum ada materi di kelas ini.</p>
                    @else
                        <ul class="space-y-4">
                            @foreach($modules as $module)
                                <li class="flex items-start justify-between bg-gray-50 p-4 rounded-lg border border-gray-200 shadow-sm">
                                    
                                    <div class="flex gap-4 w-full">
                                        
                                        <div class="flex-shrink-0 mt-1">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $module->type == 'video' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }}">
                                                @if($module->type == 'video') 
                                                    📹 Video
                                                @else 
                                                    📝 Teks
                                                @endif
                                            </span>
                                        </div>
                                        
                                        <div class="flex-grow">
                                            <h3 class="font-bold text-lg text-gray-800 leading-tight">{{ $module->title }}</h3>
                                            <p class="text-xs text-gray-500 mb-3">Tipe: {{ ucfirst($module->type) }}</p>

                                            @if($module->type == 'video' && $module->video_url)
                                                <div class="mt-2 w-48 max-w-full">
                                                    <video controls class="w-full rounded-lg shadow-sm border border-gray-300 bg-black">
                                                        <source src="{{ Storage::url($module->video_url) }}" type="video/mp4">
                                                        Browser Anda tidak mendukung tag video.
                                                    </video>
                                                </div>
                                            @elseif($module->type == 'text')
                                                <p class="text-sm text-gray-600 bg-white p-2 rounded border border-gray-100 italic">
                                                    "{{ Str::limit($module->content, 80) }}"
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col sm:flex-row items-start gap-2 flex-shrink-0 ml-4">
    
                                    <a href="{{ route('admin.modules.edit', $module->id) }}" 
                                    class="text-blue-600 hover:text-blue-800 font-bold bg-white border border-blue-200 px-3 py-1 rounded-md text-sm hover:bg-blue-50 transition h-fit">
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('admin.modules.destroy', $module->id) }}" method="POST" onsubmit="return confirm('Hapus materi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800 font-bold bg-white border border-red-200 px-3 py-1 rounded-md text-sm hover:bg-red-50 transition h-fit">
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                                </li>
                            @endforeach
                        </ul>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>