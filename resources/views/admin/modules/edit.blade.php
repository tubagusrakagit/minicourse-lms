<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Materi: {{ $module->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('admin.modules.update', $module->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Judul Materi</label>
                            <input type="text" name="title" value="{{ old('title', $module->title) }}" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Tipe Materi</label>
                            <select name="type" id="typeSelector" class="w-full border rounded px-3 py-2">
                                <option value="text" {{ $module->type == 'text' ? 'selected' : '' }}>Bacaan (Teks)</option>
                                <option value="video" {{ $module->type == 'video' ? 'selected' : '' }}>Video (Upload MP4)</option>
                            </select>
                        </div>

                        <div id="videoInput" class="mb-4 {{ $module->type == 'video' ? '' : 'hidden' }}">
                            <label class="block text-gray-700 font-bold mb-2">Ganti Video (MP4)</label>
                            
                            @if($module->type == 'video' && $module->video_url)
                                <div class="mb-2 p-2 bg-gray-100 rounded text-sm text-gray-600">
                                    Video saat ini: <a href="{{ Storage::url($module->video_url) }}" target="_blank" class="text-blue-600 underline">Lihat Video</a>
                                </div>
                            @endif

                            <input type="file" name="video_file" accept="video/mp4,video/x-m4v,video/*" class="w-full border rounded px-3 py-2">
                            <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti video.</p>
                        </div>

                        <div id="textInput" class="mb-4 {{ $module->type == 'text' ? '' : 'hidden' }}">
                            <label class="block text-gray-700 font-bold mb-2">Isi Materi</label>
                            <textarea name="content" rows="8" class="w-full border rounded px-3 py-2">{{ old('content', $module->content) }}</textarea>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('admin.courses.modules.index', $course->id) }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Update Materi
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const typeSelector = document.getElementById('typeSelector');
        const videoInput = document.getElementById('videoInput');
        const textInput = document.getElementById('textInput');

        typeSelector.addEventListener('change', function() {
            if (this.value === 'video') {
                videoInput.classList.remove('hidden');
                textInput.classList.add('hidden');
            } else {
                videoInput.classList.add('hidden');
                textInput.classList.remove('hidden');
            }
        });
    </script>
</x-app-layout>