@extends('layouts.main')
@section('title', 'Edit Berita')

@section('content')
<div class="container mx-auto py-12 px-6">
    <div class="w-full max-w-2xl bg-white rounded-lg shadow-lg overflow-hidden">

        <form action="{{ route('home.update', $news->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Gambar Preview -->
            <div class="w-full h-48 sm:h-56 md:h-64 bg-gray-300 relative flex items-center justify-center">
                <label for="imageUpload" class="absolute inset-0 flex items-center justify-center cursor-pointer">
                    <img id="imagePreview" src="{{ asset(str_replace('public/', 'storage/', $news->photo)) }}"
                        class="w-full h-full object-cover" />
                    <span id="uploadText" class="hidden text-gray-600 font-medium">Klik untuk unggah gambar</span>
                </label>
                <input type="file" id="imageUpload" name="photo" accept="image/*" class="hidden" />
            </div>

            <div class="p-4 sm:p-6">
                <div class="flex items-center mb-4">
                    <div class="h-5 w-1 bg-blue-600 mr-2"></div>
                    <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Edit Berita</span>
                </div>

                <!-- Tanggal -->
                <div class="mb-4">
                    <label for="date" class="block text-gray-700 text-sm font-medium mb-1">Tanggal</label>
                    <input type="date" id="date" name="date" value="{{ $news->date }}"
                        class="w-full p-2 border border-gray-300 rounded-lg" required />
                </div>

                <!-- Judul -->
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 text-sm font-medium mb-1">Judul Berita</label>
                    <input type="text" id="title" name="title" value="{{ $news->title }}"
                        class="w-full p-2 border border-gray-300 rounded-lg" required />
                </div>

                <!-- Deskripsi (TinyMCE) -->
                <div class="mb-4">
                    <label for="deskripsi" class="block text-gray-700 text-sm font-medium mb-1">Deskripsi Berita</label>
                    <textarea id="deskripsi" name="description" rows="10"
                        class="w-full p-3 border border-gray-300 rounded-lg"
                        required>{{ $news->description }}</textarea>
                </div>

                <div class="flex justify-between">
                    <button type="button" onclick="showPreview()" class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-md text-sm">
                        Pratinjau
                    </button>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-300 text-sm">
                        Update Berita
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Preview -->
<div id="previewModal" onclick="handleOutsideClick(event)" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white w-11/12 max-w-3xl rounded-lg shadow-lg p-6 relative">
        <button onclick="closePreview()" class="absolute top-2 right-2 text-gray-600 hover:text-gray-800 text-xl">&times;</button>
        <h2 class="text-lg font-bold mb-4">Pratinjau Deskripsi</h2>
        <div id="previewContent" class="prose max-w-none"></div>
    </div>
</div>
@endsection

@push('script')
<!-- TinyMCE dari lokal -->
<script src="{{ asset('js/tinymce_7.7.2/tinymce/js/tinymce/tinymce.min.js') }}"></script>
<script>
    tinymce.init({
        selector: '#deskripsi',
        height: 500,
        menubar: true,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | ' +
            'bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | help',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
    });

    function showPreview() {
        const content = tinymce.get("deskripsi").getContent();
        document.getElementById("previewContent").innerHTML = content;
        document.getElementById("previewModal").classList.remove("hidden");
    }

    function closePreview() {
        document.getElementById("previewModal").classList.add("hidden");
    }

    function handleOutsideClick(event) {
        if (event.target.id === 'previewModal') {
            closePreview();
        }
    }
</script>

<!-- Preview gambar baru -->
<script>
    document.getElementById('imageUpload').addEventListener('change', function (event) {
        let file = event.target.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                let imagePreview = document.getElementById('imagePreview');
                imagePreview.src = e.target.result;

                let uploadText = document.getElementById('uploadText');
                if (uploadText) uploadText.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
