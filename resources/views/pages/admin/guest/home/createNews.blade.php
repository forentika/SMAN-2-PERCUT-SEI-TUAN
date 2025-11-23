@extends('layouts.main')
@section('title', 'Tambah Berita')

@section('content')
<div class="container mx-auto py-12 px-6">
    <div class="w-full max-w-2xl bg-white rounded-lg shadow-lg overflow-hidden">

        <!-- Form mulai di sini -->
        <form action="{{ route('home.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Token CSRF untuk keamanan -->

            <!-- Kotak abu-abu untuk upload gambar -->
            <div class="w-full h-48 sm:h-56 md:h-64 bg-gray-300 relative flex items-center justify-center">
                <label for="imageUpload" class="absolute inset-0 flex items-center justify-center cursor-pointer">
                    <img id="imagePreview" class="hidden w-full h-full object-cover" />
                    <span id="uploadText" class="text-gray-600 font-medium">Klik untuk unggah gambar</span>
                </label>
                <input type="file" id="imageUpload" name="photo" accept="image/*" class="hidden" required />
            </div>

            <div class="p-4 sm:p-6">
                <!-- Teks Pembuka -->
                <div class="flex items-center mb-4">
                    <div class="h-5 w-1 bg-blue-600 mr-2"></div>
                    <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">BERITA TERKINI</span>
                </div>

                <!-- Input Tanggal -->
                <div class="mb-4">
                    <label for="date" class="block text-gray-700 text-sm font-medium mb-1">Tanggal</label>
                    <input type="date" id="date" name="date" class="w-full p-2 border border-gray-300 rounded-lg"
                        required />
                </div>

                <!-- Input Judul Berita -->
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 text-sm font-medium mb-1">Judul Berita</label>
                    <input type="text" id="title" name="title" class="w-full p-2 border border-gray-300 rounded-lg"
                        placeholder="Masukkan Judul Berita" required />
                </div>

                <!-- Input Deskripsi Berita -->
                <div class="mb-6">
                    <label for="description" class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                    <textarea name="description" id="description" rows="15"
                        class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
                </div>
                <div class="flex justify-between">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
        <!-- Form berakhir di sini -->
    </div>
</div>

<!-- JavaScript untuk preview gambar -->
<script>
    document.getElementById('imageUpload').addEventListener('change', function(event) {
    let file = event.target.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function(e) {
            let imagePreview = document.getElementById('imagePreview');
            let uploadText = document.getElementById('uploadText');
            imagePreview.src = e.target.result;
            imagePreview.classList.remove('hidden');
            uploadText.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
{{-- Modal Preview (jika tetap ingin dipakai) --}}
<div id="previewModal" onclick="handleOutsideClick(event)"
    class="fixed inset-0 z-[9999] bg-black bg-opacity-70 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-4xl max-h-[100vh] overflow-y-auto p-6 relative"
        onclick="event.stopPropagation()">
        <h3 class="text-xl font-bold mb-4">Preview Deskripsi</h3>
        <div id="previewContent" class="prose max-h-[60vh] overflow-y-auto border p-4 rounded"></div>
        <button onclick="closePreview()"
            class="absolute top-2 right-2 text-gray-500 hover:text-black text-2xl font-bold">&times;</button>
    </div>
</div>

@endsection
@push('script')
<!-- TinyMCE dari lokal -->
<script src="{{ asset('js/tinymce_7.7.2/tinymce/js/tinymce/tinymce.min.js') }}"></script>
<script>
    tinymce.init({
        selector: '#deskription',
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
        const content = tinymce.get("description").getContent();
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
@endpush