<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kelas: {{ $course->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Judul Kelas</label>
                            <input type="text" name="title" value="{{ old('title', $course->title) }}" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Thumbnail</label>
                            
                            <div class="mb-2">
                                <img src="{{ Storage::url($course->thumbnail) }}" alt="Current Thumbnail" class="w-32 h-20 object-cover rounded border">
                                <p class="text-xs text-gray-500">Gambar saat ini</p>
                            </div>

                            <input type="file" name="thumbnail" class="w-full border rounded px-3 py-2">
                            <p class="text-xs text-gray-500 mt-1">*Kosongkan jika tidak ingin mengubah gambar</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Tipe Akses</label>
                                <select name="access_type" class="w-full border rounded px-3 py-2">
                                    <option value="free" {{ $course->access_type == 'free' ? 'selected' : '' }}>Free (Gratis)</option>
                                    <option value="premium" {{ $course->access_type == 'premium' ? 'selected' : '' }}>Premium (Berbayar)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                                <input type="number" name="price" value="{{ old('price', $course->price) }}" class="w-full border rounded px-3 py-2">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $course->description) }}</textarea>
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.courses.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Update Kelas
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>