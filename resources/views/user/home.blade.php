@extends('layouts.app')

@section('title', 'Portal Citizen Journalism Tulungagung')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-transparent"></div>
    
    <!-- Decorative Elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-indigo-300/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="text-center" data-aos="fade-up">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                Suara Masyarakat, <br>
                <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
                    Berita Terpercaya
                </span>
            </h1>
            <p class="text-xl lg:text-2xl mb-8 max-w-4xl mx-auto text-blue-100 leading-relaxed">
                Bergabunglah dengan gerakan jurnalisme warga profesional di Tulungagung. 
                Laporkan kejadian di sekitar Anda dengan standar jurnalistik yang tinggi dan 
                berkontribusi untuk informasi yang akurat serta terpercaya.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                @auth
                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('user.submissions.create') }}" class="btn btn-primary">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Kirim Laporan Berita
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Laporan Berita
                    </a>
                @endauth
                <a href="#panduan" class="btn btn-secondary">
                    <i class="fas fa-book-open mr-2"></i>
                    Panduan Jurnalistik
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="relative -mt-16 z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-2xl p-8 border border-gray-100" data-aos="fade-up">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent mb-2">
                        {{ number_format($stats['total_submissions']) }}
                    </div>
                    <div class="text-sm font-medium text-gray-600 uppercase tracking-wide">Total Laporan Masuk</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold bg-gradient-to-r from-green-600 to-green-700 bg-clip-text text-transparent mb-2">
                        {{ number_format($stats['published_news']) }}
                    </div>
                    <div class="text-sm font-medium text-gray-600 uppercase tracking-wide">Berita Dipublikasi</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-purple-700 bg-clip-text text-transparent mb-2">
                        {{ number_format($stats['active_contributors']) }}
                    </div>
                    <div class="text-sm font-medium text-gray-600 uppercase tracking-wide">Kontributor Aktif</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-orange-700 bg-clip-text text-transparent mb-2">
                        {{ $stats['average_response_time'] }}
                    </div>
                    <div class="text-sm font-medium text-gray-600 uppercase tracking-wide">Jam Respons Rata-rata</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Breaking News -->
@if($breakingNews->count() > 0)
<section class="py-16 bg-red-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-8" data-aos="fade-right">
            <div class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold text-sm uppercase tracking-wide mr-4">
                <i class="fas fa-bolt mr-2"></i>Breaking News
            </div>
            <div class="h-px bg-red-200 flex-1"></div>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($breakingNews as $news)
                <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="aspect-w-16 aspect-h-10">
                        <img src="{{ $news->first_image }}" alt="{{ $news->title }}" class="w-full h-48 object-cover">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs font-medium mr-3">
                                {{ $news->category->name }}
                            </span>
                            <span>{{ $news->published_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2 text-gray-900 line-clamp-2">
                            <a href="{{ $news->url }}" class="hover:text-blue-600 transition-colors">
                                {{ $news->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ $news->excerpt }}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-eye mr-1"></i>
                                {{ number_format($news->views_count) }}
                            </div>
                            <a href="{{ $news->url }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                                Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Recent Submissions & Contributors -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Recent Submissions -->
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-8" data-aos="fade-right">
                    <h2 class="text-3xl font-bold text-gray-900">Laporan Terbaru</h2>
                    <a href="{{ route('news.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="space-y-6">
                    @foreach($recentSubmissions as $submission)
                        <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="flex gap-4">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="{{ $submission->category->icon }} text-white text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="bg-{{ $submission->category->color }}-100 text-{{ $submission->category->color }}-700 px-2 py-1 rounded-full text-xs font-medium">
                                            {{ $submission->category->name }}
                                        </span>
                                        <span class="text-sm text-gray-500">{{ $submission->created_at->diffForHumans() }}</span>
                                    </div>
                                    <h3 class="font-semibold text-lg text-gray-900 mb-2 line-clamp-2">
                                        @if($submission->status === 'published')
                                            <a href="{{ $submission->url }}" class="hover:text-blue-600 transition-colors">
                                                {{ $submission->title }}
                                            </a>
                                        @else
                                            {{ $submission->title }}
                                        @endif
                                    </h3>
                                    <div class="flex items-center justify-between text-sm text-gray-500">
                                        <div class="flex items-center gap-4">
                                            <span><i class="fas fa-user mr-1"></i>{{ $submission->user->name }}</span>
                                            <span><i class="fas fa-map-marker-alt mr-1"></i>{{ Str::limit($submission->location, 20) }}</span>
                                        </div>
                                        <span class="submission-status {{ $submission->status_badge['class'] }}">
                                            {{ $submission->status_badge['text'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Top Contributors -->
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-8" data-aos="fade-left">Kontributor Terbaik</h2>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="space-y-4">
                        @foreach($topContributors as $contributor)
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ $loop->iteration }}
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $contributor->name }}</h4>
                                    <div class="text-sm text-gray-500">
                                        {{ $contributor->submission_stats['published'] }} berita • 
                                        {{ $contributor->submission_stats['accuracy_rate'] }}% akurasi
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-blue-600">{{ number_format($contributor->total_points) }}</div>
                                    <div class="text-xs text-gray-500">poin</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Kategori Berita Profesional</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Pilih kategori yang tepat untuk memastikan laporan Anda sampai ke desk redaksi yang sesuai 
                dan mendapat penanganan editorial yang optimal
            </p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @foreach($categories as $category)
                <a href="{{ route('news.index', $category->slug) }}" 
                   class="category-card bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all hover:-translate-y-2 border border-gray-100"
                   data-aos="fade-up" 
                   data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center hover:from-blue-500 hover:to-blue-600 hover:text-white transition-all group">
                        <i class="{{ $category->icon }} text-2xl text-gray-600 group-hover:text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $category->active_submission_count }} laporan aktif</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .btn {
        @apply px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300 inline-flex items-center justify-center;
    }
    
    .btn-primary {
        @apply bg-white text-blue-600 hover:bg-gray-50 hover:shadow-lg hover:-translate-y-1;
    }
    
    .btn-secondary {
        @apply bg-white/10 text-white border-2 border-white/30 backdrop-blur-sm hover:bg-white/20 hover:border-white/40;
    }
    
    .nav-link {
        @apply px-4 py-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-colors font-medium;
    }
    
    .nav-link.active {
        @apply text-blue-600 bg-blue-50;
    }
    
    .mobile-nav-link {
        @apply block px-4 py-3 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors;
    }
    
    .submission-status {
        @apply px-2 py-1 rounded-full text-xs font-medium;
    }
    
    .status-pending {
        @apply bg-yellow-100 text-yellow-700;
    }
    
    .status-approved {
        @apply bg-green-100 text-green-700;
    }
    
    .status-published {
        @apply bg-blue-100 text-blue-700;
    }
    
    .status-rejected {
        @apply bg-red-100 text-red-700;
    }
    
    .toast {
        @apply bg-white rounded-lg shadow-lg border border-gray-200 p-4 min-w-80 transition-transform duration-300;
    }
    
    .toast-success {
        @apply border-l-4 border-green-500;
    }
    
    .toast-error {
        @apply border-l-4 border-red-500;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush="sidebar-section-title">Manajemen Berita</h3>
                <a href="{{ route('admin.news.index') }}" class="sidebar-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                    <i class="fas fa-newspaper"></i>
                    <span>Semua Berita</span>
                    @if($pendingCount = \App\Models\NewsSubmission::where('status', 'pending')->count())
                        <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.news.index', ['status' => 'pending']) }}" class="sidebar-link">
                    <i class="fas fa-clock"></i>
                    <span>Menunggu Review</span>
                </a>
                <a href="{{ route('admin.news.index', ['status' => 'published']) }}" class="sidebar-link">
                    <i class="fas fa-check-circle"></i>
                    <span>Dipublikasi</span>
                </a>
            </div>

            <div class="sidebar-section">
                <h3 class="sidebar-section-title">Manajemen Pengguna</h3>
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Semua Pengguna</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>
                    <span>Kategori</span>
                </a>
            </div>

            <div class="sidebar-section">
                <h3 class
="sidebar-section-title">Pengaturan Sistem</h3>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan Umum</span>
                </a>
                <a href="{{ route('admin.analytics.index') }}" class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Analitik</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
            </div>

            <div class="sidebar-section">
                <h3 class="sidebar-section-title">Moderasi</h3>
                <a href="{{ route('admin.moderation.index') }}" class="sidebar-link {{ request()->routeIs('admin.moderation.*') ? 'active' : '' }}">
                    <i class="fas fa-shield-alt"></i>
                    <span>Moderasi Konten</span>
                    @if($flaggedCount = \App\Models\NewsSubmission::where('is_flagged', true)->count())
                        <span class="ml-auto bg-orange-500 text-white text-xs px-2 py-1 rounded-full">{{ $flaggedCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.comments.index') }}" class="sidebar-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                    <i class="fas fa-comments"></i>
                    <span>Komentar</span>
                </a>
            </div>

            <!-- User Actions -->
            <div class="sidebar-section mt-auto">
                <a href="{{ route('home') }}" class="sidebar-link">
                    <i class="fas fa-home"></i>
                    <span>Kembali ke Beranda</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="sidebar-link w-full text-left hover:bg-red-50 hover:text-red-600">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content">
        <!-- Header -->
        <header class="main-header">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-bars text-gray-600"></i>
                    </button>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard Admin')</h1>
                        <p class="text-gray-600">@yield('page-description', 'Kelola sistem citizen journalism Tulungagung')</p>
                    </div>
                </div>
                
                <!-- Header Actions -->
                <div class="flex items-center gap-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button class="p-2 rounded-lg hover:bg-gray-100 relative">
                            <i class="fas fa-bell text-gray-600"></i>
                            @if($notificationCount = auth()->user()->unreadNotifications->count())
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                                    {{ $notificationCount > 9 ? '9+' : $notificationCount }}
                                </span>
                            @endif
                        </button>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100">
                            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" 
                                 alt="{{ auth()->user()->name }}" 
                                 class="w-8 h-8 rounded-full object-cover">
                            <div class="text-left hidden sm:block">
                                <div class="font-medium text-gray-900">{{ auth()->user()->name }}</div>
                                <div class="text-sm text-gray-500">{{ ucfirst(auth()->user()->role) }}</div>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </button>

                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                            
                            <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-user-edit mr-2"></i>Edit Profil
                            </a>
                            <a href="{{ route('admin.settings.account') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-cog mr-2"></i>Pengaturan Akun
                            </a>
                            <hr class="my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="content-area">
            @yield('content')
        </div>
    </main>
</div>

@push('styles')
<style>
    .admin-layout {
        @apply min-h-screen bg-gray-50 flex;
    }
    
    .sidebar {
        @apply w-64 bg-white shadow-lg border-r border-gray-200 flex flex-col fixed lg:static h-full lg:h-screen z-40;
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
    }
    
    .sidebar.open {
        transform: translateX(0);
    }
    
    @screen lg {
        .sidebar {
            transform: translateX(0);
        }
    }
    
    .sidebar-header {
        @apply p-6 border-b border-gray-200;
    }
    
    .sidebar-nav {
        @apply flex-1 overflow-y-auto py-4;
    }
    
    .sidebar-section {
        @apply mb-6 px-4;
    }
    
    .sidebar-section-title {
        @apply text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3;
    }
    
    .sidebar-link {
        @apply flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors mb-1;
    }
    
    .sidebar-link.active {
        @apply bg-blue-50 text-blue-600;
    }
    
    .main-content {
        @apply flex-1 flex flex-col lg:ml-0;
    }
    
    .main-header {
        @apply bg-white border-b border-gray-200 px-6 py-4 sticky top-0 z-30;
    }
    
    .content-area {
        @apply flex-1 p-6;
    }
    
    .sidebar-overlay {
        @apply fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    
    sidebarToggle?.addEventListener('click', function() {
        sidebar.classList.toggle('open');
        if (sidebar.classList.contains('open')) {
            document.body.appendChild(overlay);
        } else {
            overlay.remove();
        }
    });
    
    overlay.addEventListener('click', function() {
        sidebar.classList.remove('open');
        overlay.remove();
    });
});
</script>
@endpush