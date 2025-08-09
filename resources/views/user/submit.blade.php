@extends('layouts.app')

@section('title', 'Kirim Laporan Berita')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12" data-aos="fade-up">
            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-edit text-white text-2xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Kirim Laporan Berita Profesional</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Laporkan kejadian di sekitar Anda dengan standar jurnalistik profesional. 
                Tim redaksi akan melakukan verifikasi dalam 1-2 jam.
            </p>
        </div>

        <!-- Guidelines Alert -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-8" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-info-circle text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">Standar Jurnalistik Profesional</h3>
                    <p class="text-blue-800 mb-4">
                        Pastikan laporan Anda memenuhi prinsip 5W+1H, objektif, akurat, dan dapat diverifikasi. 
                        Tim redaksi kami akan melakukan fact-checking sebelum publikasi.
                    </p>
                    <div class="grid md:grid-cols-2 gap-4 text-sm">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-blue-800">Informasi akurat & terverifikasi</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-blue-800">Dokumentasi visual berkualitas</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-blue-800">Objektif & tidak memihak</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-blue-800">Menerapkan prinsip 5W+1H</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('user.submissions.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
            @csrf
            
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-newspaper mr-3"></i>
                    Form Laporan Berita
                </h2>
            </div>

            <div class="p-8 space-y-8">
                <!-- Basic Information -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="title" class="form-label required">Judul Berita</label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-input @error('title') border-red-500 @enderror" 
                               placeholder="Tulis judul yang informatif dan menarik (10-100 karakter)"
                               value="{{ old('title') }}"
                               maxlength="100"
                               required>
                        <div class="flex justify-between items-center mt-1">
                            @error('title')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @else
                                <span class="text-gray-500 text-sm">Minimal 10 karakter</span>
                            @enderror
                            <span class="text-gray-400 text-sm" id="title-counter">0/100</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label required">Kategori Berita</label>
                        <select id="category_id" 
                                name="category_id" 
                                class="form-select @error('category_id') border-red-500 @enderror" 
                                required>
                            <option value="">Pilih Kategori yang Sesuai</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="location" class="form-label required">Lokasi Kejadian</label>
                    <input type="text" 
                           id="location" 
                           name="location" 
                           class="form-input @error('location') border-red-500 @enderror" 
                           placeholder="Alamat lengkap: Jl. Contoh, Kecamatan, Tulungagung"
                           value="{{ old('location') }}"
                           required>
                    @error('location')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label required">Deskripsi Kejadian Lengkap</label>
                    <textarea id="description" 
                              name="description" 
                              rows="10" 
                              class="form-textarea @error('description') border-red-500 @enderror"
                              placeholder="Jelaskan kejadian secara detail dengan prinsip 5W+1H:&#10;&#10;• WHAT (Apa yang terjadi?)&#10;• WHEN (Kapan terjadinya? - tanggal dan waktu spesifik)&#10;• WHERE (Di mana lokasinya?)&#10;• WHO (Siapa yang terlibat?)&#10;• WHY (Mengapa hal ini terjadi?)&#10;• HOW (Bagaimana kronologi kejadiannya?)&#10;&#10;Sertakan dampak, reaksi masyarakat, dan tindakan yang diambil jika ada."
                              required>{{ old('description') }}</textarea>
                    <div class="flex justify-between items-center mt-1">
                        @error('description')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @else
                            <span class="text-gray-500 text-sm">Minimal 100 karakter</span>
                        @enderror
                        <span class="text-gray-400 text-sm" id="description-counter">0 karakter</span>
                    </div>
                </div>

                <!-- Media Upload -->
                <div class="form-group">
                    <label class="form-label">Dokumentasi Visual (Foto/Video)</label>
                    <div class="media-upload-area border-2 border-dashed border-blue-300 rounded-xl p-8 text-center hover:border-blue-400 transition-colors cursor-pointer bg-blue-50/50"
                         ondrop="handleDrop(event)" 
                         ondragover="handleDragOver(event)" 
                         ondragleave="handleDragLeave(event)"
                         onclick="document.getElementById('media').click()">
                        <input type="file" 
                               id="media" 
                               name="media[]" 
                               multiple 
                               accept="image/*,video/*" 
                               class="hidden"
                               onchange="handleFileSelect(event)">
                        <div class="upload-placeholder">
                            <i class="fas fa-cloud-upload-alt text-5xl text-blue-500 mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Upload Foto atau Video</h3>
                            <p class="text-gray-600 mb-4">
                                Klik untuk memilih file atau drag & drop di sini<br>
                                <span class="text-sm">Format: JPG, PNG, MP4, MOV | Maksimal 15MB per file</span>
                            </p>
                        </div>
                    </div>
                    <div id="file-preview" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4"></div>
                    @error('media.*')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Reporter Information -->
                <div class="bg-gray-50 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-user-edit mr-2 text-blue-600"></i>
                        Informasi Pelapor
                    </h3>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label for="reporter_name" class="form-label required">Nama Lengkap Pelapor</label>
                            <input type="text" 
                                   id="reporter_name" 
                                   name="reporter_name" 
                                   class="form-input @error('reporter_name') border-red-500 @enderror" 
                                   placeholder="Nama lengkap sesuai identitas"
                                   value="{{ old('reporter_name', auth()->user()->name) }}"
                                   required>
                            @error('reporter_name')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="contact" class="form-label required">Nomor WhatsApp</label>
                            <input type="tel" 
                                   id="contact" 
                                   name="contact" 
                                   class="form-input @error('contact') border-red-500 @enderror" 
                                   placeholder="08123456789"
                                   value="{{ old('contact', auth()->user()->phone) }}"
                                   pattern="^(\+62|62|0)8[1-9][0-9]{6,11}$"
                                   required>
                            @error('contact')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email (Opsional)</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   class="form-input @error('email') border-red-500 @enderror" 
                                   placeholder="email@domain.com"
                                   value="{{ old('email', auth()->user()->email) }}">
                            @error('email')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="sources" class="form-label">Narasumber/Saksi</label>
                            <input type="text" 
                                   id="sources" 
                                   name="sources" 
                                   class="form-input @error('sources') border-red-500 @enderror" 
                                   placeholder="Nama narasumber yang dapat dihubungi"
                                   value="{{ old('sources') }}">
                            @error('sources')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Terms Agreement -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                    <label class="flex items-start gap-4 cursor-pointer">
                        <input type="checkbox" 
                               name="terms_agreement" 
                               class="mt-1.5 w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                               required>
                        <div class="text-sm">
                            <p class="font-semibold text-gray-900 mb-2">Pernyataan Tanggung Jawab:</p>
                            <p class="text-gray-700 leading-relaxed">
                                Saya menyatakan bahwa seluruh informasi yang saya berikan adalah benar, akurat, 
                                dan dapat dipertanggungjawabkan secara hukum. Saya memahami bahwa penyebaran 
                                berita palsu atau tidak akurat dapat berakibat hukum sesuai peraturan 
                                perundang-undangan yang berlaku.
                            </p>
                        </div>
                    </label>
                    @error('terms_agreement')
                        <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-6">
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 px-8 rounded-xl font-semibold text-lg hover:from-blue-700 hover:to-blue-800 transition-all transform hover:-translate-y-1 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                            id="submit-btn">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Laporan Berita
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-label {
        @apply block text-sm font-semibold text-gray-700 mb-2;
    }
    
    .form-label.required::after {
        content: " *";
        @apply text-red-500;
    }
    
    .form-input, .form-select, .form-textarea {
        @apply w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors;
    }
    
    .form-group {
        @apply space-y-1;
    }
    
    .media-upload-area.dragover {
        @apply border-blue-500 bg-blue-100;
    }
    
    .file-preview-item {
        @apply relative bg-gray-100 rounded-lg overflow-hidden;
    }
    
    .file-preview-remove {
        @apply absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs cursor-pointer hover:bg-red-600;
    }
</style>
@endpush

@push('scripts')
<script>
    // Character counters
    const titleInput = document.getElementById('title');
    const titleCounter = document.getElementById('title-counter');
    const descriptionInput = document.getElementById('description');
    const descriptionCounter = document.getElementById('description-counter');

    titleInput.addEventListener('input', function() {
        titleCounter.textContent = `${this.value.length}/100`;
    });

    descriptionInput.addEventListener('input', function() {
        descriptionCounter.textContent = `${this.value.length} karakter`;
    });

    // File upload handling
    let selectedFiles = [];

    function handleDragOver(event) {
        event.preventDefault();
        event.currentTarget.classList.add('dragover');
    }

    function handleDragLeave(event) {
        event.currentTarget.classList.remove('dragover');
    }

    function handleDrop(event) {
        event.preventDefault();
        event.currentTarget.classList.remove('dragover');
        const files = Array.from(event.dataTransfer.files);
        addFiles(files);
    }

    function handleFileSelect(event) {
        const files = Array.from(event.target.files);
        addFiles(files);
    }

    function addFiles(files) {
        files.forEach(file => {
            if (selectedFiles.length < 5) { // Max 5 files
                selectedFiles.push(file);
            }
        });
        updateFilePreview();
        updateFileInput();
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        updateFilePreview();
        updateFileInput();
    }

    function updateFilePreview() {
        const preview = document.getElementById('file-preview');
        preview.innerHTML = '';

        selectedFiles.forEach((file, index) => {
            const div = document.createElement('div');
            div.className = 'file-preview-item aspect-square';
            
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'w-full h-full object-cover';
                div.appendChild(img);
            } else {
                div.innerHTML = `
                    <div class="w-full h-full flex flex-col items-center justify-center bg-gray-200">
                        <i class="fas fa-video text-2xl text-gray-500 mb-2"></i>
                        <span class="text-xs text-gray-600 text-center px-2">${file.name}</span>
                    </div>
                `;
            }

            const removeBtn = document.createElement('div');
            removeBtn.className = 'file-preview-remove';
            removeBtn.innerHTML = '<i class="fas fa-times"></i>';
            removeBtn.onclick = () => removeFile(index);
            div.appendChild(removeBtn);

            preview.appendChild(div);
        });
    }

    function updateFileInput() {
        const dt = new DataTransfer();
        selectedFiles.forEach(file => dt.items.add(file));
        document.getElementById('media').files = dt.files;
    }

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
    });

    // Initialize counters
    titleCounter.textContent = `${titleInput.value.length}/100`;
    descriptionCounter.textContent = `${descriptionInput.value.length} karakter`;
</script>
@endpush
