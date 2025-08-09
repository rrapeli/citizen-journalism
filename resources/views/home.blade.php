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
            <h1 class="text-4xl font-bold text-gray-
            <h3 class="text-lg font-semibold text-gray-900">Kontributor Terbaik</h3>
        </div>
        <div class="space-y-4 p-6">
            @forelse($topContributors as $contributor)
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <img src="{{ $contributor->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($contributor->name) }}" 
                             alt="{{ $contributor->name }}" 
                             class="w-12 h-12 rounded-full object-cover">
                        <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-yellow-400 rounded-full flex items-center justify-center text-xs font-bold text-gray-900">
                            {{ $loop->iteration }}
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-semibold text-gray-900 truncate">{{ $contributor->name }}</h4>
                        <div class="text-sm text-gray-500">
                            {{ $contributor->submission_stats['published'] }} berita dipublikasi
                        </div>
                        <div class="flex items-center gap-2 text-xs text-gray-400">
                            <span>{{ $contributor->submission_stats['accuracy_rate'] }}% akurasi</span>
                            <span>•</span>
                            <span>{{ number_format($contributor->total_points) }} poin</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-500 py-8">
                    <i class="fas fa-users text-3xl mb-2"></i>
                    <p>Belum ada kontributor aktif</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .stats-card {
        @apply p-6 rounded-xl shadow-sm border border-gray-100;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Submission Trends Chart
    const ctx = document.getElementById('submissionChart').getContext('2d');
    const submissionChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['labels']),
            datasets: [{
                label: 'Laporan Masuk',
                data: @json($chartData['data']),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
@endpush

<!-- User Submit Form - resources/views/user/submit.blade.php -->
<!-- Melanjutkan dari bagian yang terputus -->

            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                Kirim Laporan Berita
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Sampaikan informasi terpercaya dari lapangan dengan mengikuti standar jurnalistik profesional
            </p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-center">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">1</div>
                        <span class="ml-2 text-sm font-medium text-gray-900">Informasi Dasar</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-200 rounded"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center text-sm font-medium">2</div>
                        <span class="ml-2 text-sm font-medium text-gray-500">Konten & Media</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-200 rounded"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center text-sm font-medium">3</div>
                        <span class="ml-2 text-sm font-medium text-gray-500">Verifikasi</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
            <form action="{{ route('user.submissions.store') }}" method="POST" enctype="multipart/form-data" id="submissionForm">
                @csrf
                
                <!-- Step 1: Basic Information -->
                <div class="step-content p-8" id="step1">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-info-circle text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Informasi Dasar</h2>
                            <p class="text-gray-600">Berikan informasi dasar tentang berita yang akan Anda laporkan</p>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Title -->
                        <div class="md:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Judul Berita <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   class="form-input w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-300 @enderror"
                                   placeholder="Tulis judul yang jelas, singkat, dan menarik..."
                                   value="{{ old('title') }}"
                                   required>
                            @error('title')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <div class="text-right text-sm text-gray-500 mt-1">
                                <span id="titleCounter">0</span>/100 karakter
                            </div>
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id" 
                                    id="category_id" 
                                    class="form-select w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('category_id') border-red-300 @enderror"
                                    required>
                                <option value="">Pilih kategori berita...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Priority -->
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">
                                Prioritas <span class="text-red-500">*</span>
                            </label>
                            <select name="priority" 
                                    id="priority" 
                                    class="form-select w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('priority') border-red-300 @enderror"
                                    required>
                                <option value="">Pilih tingkat prioritas...</option>
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Rendah - Berita umum</option>
                                <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Sedang - Berita penting</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Tinggi - Berita mendesak</option>
                                <option value="breaking" {{ old('priority') == 'breaking' ? 'selected' : '' }}>Breaking News - Sangat mendesak</option>
                            </select>
                            @error('priority')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div class="md:col-span-2">
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                                Lokasi Kejadian <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="location" 
                                       id="location" 
                                       class="form-input w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 pl-10 @error('location') border-red-300 @enderror"
                                       placeholder="Contoh: Jl. Raya Tulungagung, Kedungwaru, Tulungagung"
                                       value="{{ old('location') }}"
                                       required>
                                <i class="fas fa-map-marker-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                            @error('location')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Event Date -->
                        <div>
                            <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Kejadian <span class="text-red-500">*</span>
                            </label>
                            <input type="datetime-local" 
                                   name="event_date" 
                                   id="event_date" 
                                   class="form-input w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('event_date') border-red-300 @enderror"
                                   value="{{ old('event_date') }}"
                                   max="{{ date('Y-m-d\TH:i') }}"
                                   required>
                            @error('event_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Source Type -->
                        <div>
                            <label for="source_type" class="block text-sm font-medium text-gray-700 mb-2">
                                Status Pelapor
                            </label>
                            <select name="source_type" 
                                    id="source_type" 
                                    class="form-select w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="witness" {{ old('source_type') == 'witness' ? 'selected' : '' }}>Saksi Mata</option>
                                <option value="victim" {{ old('source_type') == 'victim' ? 'selected' : '' }}>Korban</option>
                                <option value="participant" {{ old('source_type') == 'participant' ? 'selected' : '' }}>Peserta/Pelaku</option>
                                <option value="informant" {{ old('source_type') == 'informant' ? 'selected' : '' }}>Informan</option>
                                <option value="other" {{ old('source_type') == 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-end mt-8">
                        <button type="button" 
                                class="btn btn-primary px-8 py-3 rounded-lg"
                                onclick="nextStep(1)">
                            Selanjutnya <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Content & Media -->
                <div class="step-content p-8 hidden" id="step2">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-file-alt text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Konten & Media</h2>
                            <p class="text-gray-600">Tulis laporan lengkap dan lampirkan media pendukung</p>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="mb-6">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Isi Berita <span class="text-red-500">*</span>
                        </label>
                        <textarea name="content" 
                                  id="content" 
                                  rows="12"
                                  class="form-textarea w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('content') border-red-300 @enderror"
                                  placeholder="Tulis laporan berita dengan 5W+1H (What, Who, When, Where, Why, How)..."
                                  required>{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <div class="text-right text-sm text-gray-500 mt-1">
                            <span id="contentCounter">0</span> karakter
                        </div>
                    </div>

                    <!-- Media Upload -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Media Pendukung
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 mb-2">Drag & drop file atau klik untuk memilih</p>
                            <p class="text-sm text-gray-500 mb-4">Mendukung: JPG, PNG, GIF, MP4, PDF (Max: 10MB per file)</p>
                            <input type="file" 
                                   name="media[]" 
                                   id="media" 
                                   class="hidden"
                                   multiple
                                   accept="image/*,video/mp4,application/pdf">
                            <button type="button" 
                                    class="btn btn-secondary"
                                    onclick="document.getElementById('media').click()">
                                Pilih File
                            </button>
                        </div>
                        <div id="mediaPreview" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 hidden"></div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-between mt-8">
                        <button type="button" 
                                class="btn btn-secondary px-8 py-3 rounded-lg"
                                onclick="previousStep(2)">
                            <i class="fas fa-arrow-left mr-2"></i> Sebelumnya
                        </button>
                        <button type="button" 
                                class="btn btn-primary px-8 py-3 rounded-lg"
                                onclick="nextStep(2)">
                            Selanjutnya <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Verification -->
                <div class="step-content p-8 hidden" id="step3">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-check-shield text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Verifikasi & Kirim</h2>
                            <p class="text-gray-600">Pastikan informasi akurat sebelum mengirim laporan</p>
                        </div>
                    </div>

                    <!-- Preview -->
                    <div class="bg-gray-50 rounded-xl p-6 mb-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Ringkasan Laporan</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Judul:</span>
                                <span class="font-medium" id="previewTitle">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Kategori:</span>
                                <span class="font-medium" id="previewCategory">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Lokasi:</span>
                                <span class="font-medium" id="previewLocation">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Prioritas:</span>
                                <span class="font-medium" id="previewPriority">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Verification Checklist -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-6">
                        <h3 class="font-semibold text-blue-900 mb-4">
                            <i class="fas fa-clipboard-check mr-2"></i>
                            Checklist Verifikasi
                        </h3>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3" required>
                                <span class="text-sm text-blue-900">Saya menyatakan bahwa informasi yang saya berikan adalah benar dan akurat</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3" required>
                                <span class="text-sm text-blue-900">Saya memahami tanggung jawab atas kebenaran informasi yang dilaporkan</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3" required>
                                <span class="text-sm text-blue-900">Saya setuju dengan <a href="#" class="text-blue-600 underline">syarat dan ketentuan</a> citizen journalism</span>
                            </label>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-between mt-8">
                        <button type="button" 
                                class="btn btn-secondary px-8 py-3 rounded-lg"
                                onclick="previousStep(3)">
                            <i class="fas fa-arrow-left mr-2"></i> Sebelumnya
                        </button>
                        <button type="submit" 
                                class="btn btn-primary px-8 py-3 rounded-lg bg-green-600 hover:bg-green-700">
                            <i class="fas fa-paper-plane mr-2"></i> Kirim Laporan
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Help Section -->
        <div class="mt-12 bg-white rounded-xl shadow-sm border border-gray-100 p-8" data-aos="fade-up">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Panduan Penulisan Berita</h2>
                <p class="text-gray-600">Tips untuk membuat laporan berita yang berkualitas dan profesional</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-search text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">5W + 1H</h3>
                    <p class="text-sm text-gray-600">Pastikan laporan menjawab What, Who, When, Where, Why, dan How</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-check text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Akurat & Faktual</h3>
                    <p class="text-sm text-gray-600">Sampaikan hanya fakta yang dapat diverifikasi dan hindari opini pribadi</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-camera text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Media Pendukung</h3>
                    <p class="text-sm text-gray-600">Lampirkan foto, video, atau dokumen yang mendukung kebenaran laporan</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .btn {
        @apply px-6 py-3 rounded-lg font-semibold transition-all duration-300 inline-flex items-center justify-center;
    }
    
    .btn-primary {
        @apply bg-blue-600 text-white hover:bg-blue-700 hover:shadow-lg;
    }
    
    .btn-secondary {
        @apply bg-gray-200 text-gray-700 hover:bg-gray-300;
    }

    .form-input, .form-select, .form-textarea {
        @apply block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500;
    }
</style>
@endpush

@push('scripts')
<script>
let currentStep = 1;
const totalSteps = 3;

// Step Navigation
function nextStep(step) {
    if (validateStep(step)) {
        document.getElementById(`step${step}`).classList.add('hidden');
        document.getElementById(`step${step + 1}`).classList.remove('hidden');
        currentStep = step + 1;
        updateStepIndicators();
        updatePreview();
    }
}

function previousStep(step) {
    document.getElementById(`step${step}`).classList.add('hidden');
    document.getElementById(`step${step - 1}`).classList.remove('hidden');
    currentStep = step - 1;
    updateStepIndicators();
}

function updateStepIndicators() {
    for (let i = 1; i <= totalSteps; i++) {
        const indicator = document.querySelector(`.step-${i}`);
        if (indicator) {
            if (i <= currentStep) {
                indicator.classList.remove('bg-gray-200', 'text-gray-500');
                indicator.classList.add('bg-blue-600', 'text-white');
            } else {
                indicator.classList.remove('bg-blue-600', 'text-white');
                indicator.classList.add('bg-gray-200', 'text-gray-500');
            }
        }
    }
}

function validateStep(step) {
    const stepElement = document.getElementById(`step${step}`);
    const requiredInputs = stepElement.querySelectorAll('[required]');
    let isValid = true;

    requiredInputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('border-red-300');
            isValid = false;
        } else {
            input.classList.remove('border-red-300');
        }
    });

    if (!isValid) {
        alert('Mohon lengkapi semua field yang wajib diisi');
    }

    return isValid;
}

function updatePreview() {
    document.getElementById('previewTitle').textContent = 
        document.getElementById('title').value || '-';
    
    const categorySelect = document.getElementById('category_id');
    document.getElementById('previewCategory').textContent = 
        categorySelect.options[categorySelect.selectedIndex].text || '-';
    
    document.getElementById('previewLocation').textContent = 
        document.getElementById('location').value || '-';
    
    const prioritySelect = document.getElementById('priority');
    document.getElementById('previewPriority').textContent = 
        prioritySelect.options[prioritySelect.selectedIndex].text || '-';
}

// Character counters
document.getElementById('title').addEventListener('input', function() {
    document.getElementById('titleCounter').textContent = this.value.length;
});

document.getElementById('content').addEventListener('input', function() {
    document.getElementById('contentCounter').textContent = this.value.length;
});

// Media upload preview
document.getElementById('media').addEventListener('change', function() {
    const preview = document.getElementById('mediaPreview');
    preview.innerHTML = '';
    preview.classList.remove('hidden');

    Array.from(this.files).forEach((file, index) => {
        const div = document.createElement('div');
        div.className = 'relative bg-gray-100 rounded-lg p-4 text-center';
        
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'w-full h-20 object-cover rounded mb-2';
            div.appendChild(img);
        } else {
            const icon = document.createElement('i');
            icon.className = 'fas fa-file text-2xl text-gray-500 mb-2';
            div.appendChild(icon);
        }
        
        const name = document.createElement('p');
        name.className = 'text-xs text-gray-600 truncate';
        name.textContent = file.name;
        div.appendChild(name);
        
        preview.appendChild(div);
    });
});
</script>
@endpush