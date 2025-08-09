<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Breaking News',
                'description' => 'Berita terkini dan mendesak',
                'icon' => 'fas fa-bolt',
                'color' => '#dc2626',
                'sort_order' => 1,
            ],
            [
                'name' => 'Politik & Pemerintahan',
                'description' => 'Berita politik dan kebijakan pemerintah',
                'icon' => 'fas fa-balance-scale',
                'color' => '#1e40af',
                'sort_order' => 2,
            ],
            [
                'name' => 'Ekonomi & Bisnis',
                'description' => 'Perkembangan ekonomi dan dunia usaha',
                'icon' => 'fas fa-chart-line',
                'color' => '#059669',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sosial & Kemasyarakatan',
                'description' => 'Isu-isu sosial dan kehidupan masyarakat',
                'icon' => 'fas fa-users',
                'color' => '#7c3aed',
                'sort_order' => 4,
            ],
            [
                'name' => 'Olahraga',
                'description' => 'Berita olahraga dan prestasi atlet',
                'icon' => 'fas fa-futbol',
                'color' => '#ea580c',
                'sort_order' => 5,
            ],
            [
                'name' => 'Budaya & Pariwisata',
                'description' => 'Warisan budaya dan destinasi wisata',
                'icon' => 'fas fa-theater-masks',
                'color' => '#be185d',
                'sort_order' => 6,
            ],
            [
                'name' => 'Lingkungan',
                'description' => 'Isu lingkungan dan keberlanjutan',
                'icon' => 'fas fa-leaf',
                'color' => '#16a34a',
                'sort_order' => 7,
            ],
            [
                'name' => 'Kesehatan',
                'description' => 'Informasi kesehatan dan pelayanan medis',
                'icon' => 'fas fa-heartbeat',
                'color' => '#dc2626',
                'sort_order' => 8,
            ],
            [
                'name' => 'Pendidikan',
                'description' => 'Perkembangan dunia pendidikan',
                'icon' => 'fas fa-graduation-cap',
                'color' => '#2563eb',
                'sort_order' => 9,
            ],
            [
                'name' => 'Teknologi & Inovasi',
                'description' => 'Perkembangan teknologi dan inovasi',
                'icon' => 'fas fa-microchip',
                'color' => '#6366f1',
                'sort_order' => 10,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
