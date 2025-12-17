<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Materi Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
                            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.courses.modules.store', $course->id) }}" method="POST" enctype="multipart/form-data">>
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Judul Materi</label>
                            <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Tipe Materi</label>
                            <select name="type" id="typeSelector" class="w-full border rounded px-3 py-2">
                                <option value="text">Bacaan (Teks)</option>
                                <option value="video">Video (YouTube)</option>
                            </select>
                        </div>

                        <div id="videoInput" class="mb-4 hidden">
                            <label class="block text-gray-700 font-bold mb-2">Upload Video (MP4)</label>
                            <input type="file" name="video_file" accept="video/mp4,video/x-m4v,video/*" class="w-full border rounded px-3 py-2">
                            <p class="text-xs text-gray-500 mt-1">Format: MP4. Pastikan ukuran file di bawah 500MB (sesuai config PHP).</p>
                        </div>

                        <div id="textInput" class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Isi Materi</label>
                            <textarea name="content" rows="6" class="w-full border rounded px-3 py-2"></textarea>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Simpan Materi
                        </button>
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