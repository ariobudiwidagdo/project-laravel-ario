<?php

declare(strict_types=1);

return [
    'name' => 'NusantaraLocal - Jelajah Lokal Nusantara',
    'tagline' => 'Platform Jelajah Lokal & UMKM Unggulan Nusantara',
    'description' => 'Temukan pengalaman lokal terbaik, UMKM unggulan, dan destinasi tersembunyi di seluruh Nusantara. Dukung produk lokal bersama kami.',
    'brand' => [
        'name_short' => 'NusantaraLocal',
        'logo_text'  => 'NusaLocal',
        'emoji'      => '🪶',
        'icon_svg'   => '🪶',
        'color_accent' => '#8b5cf6',
        'color_gold'   => '#f59e0b',
    ],
    'pagination' => [
        'per_page_public' => 12,
        'per_page_admin'  => 20,
        'per_page_api'    => 15,
    ],
    'media' => [
        'thumbnail_width'  => 1200,
        'thumbnail_height' => 800,
        'gallery_max'      => 12,
    ],
    'seo' => [
        'title_suffix'  => ' · NusantaraLocal — Jelajah Lokal Nusantara',
        'title'         => 'NusantaraLocal — Jelajah Lokal Nusantara: UMKM Unggulan, Wisata Tersembunyi, Cerita Lokal',
        'description'   => 'Temukan pengalaman lokal terbaik, UMKM unggulan, dan destinasi tersembunyi di seluruh Nusantara. Jelajah cerita inspiratif dari ujung Sabang sampai Merauke. Dukung #BanggaBuatanLokal bersama kami.',
        'author'        => 'Tim NusantaraLocal',
        'keywords'      => 'nusantara lokal, umkm indonesia, wisata lokal, oleh-oleh khas, destinasi tersembunyi, desa wisata, produk lokal unggulan, cerita budaya',
        'image_default' => '/og-default.svg',
        'type_default'  => 'website',
    ],
    'contact' => [
        'address'   => 'Jl. Raya Nusantara No. 88, Jakarta Selatan 12560',
        'email'     => 'hello@nusantaralocal.id',
        'phone'     => '+62 21 8899 0011',
        'whatsapp'  => '+62 811 2345 6789',
    ],
    'socials' => [
        'instagram' => 'https://instagram.com/nusantaralocal.id',
        'facebook'  => 'https://facebook.com/nusantaralocal',
        'twitter'   => 'https://twitter.com/nusantaralocal',
        'youtube'   => 'https://youtube.com/@nusantaralocal',
        'tiktok'    => 'https://tiktok.com/@nusantaralocal',
    ],
    'featured_limits' => [
        'home_umkm'      => 6,
        'home_tourism'   => 6,
        'home_articles'  => 4,
        'related_limit'  => 4,
    ],
    'districts' => [
        'Sangatta',
        'Teluk Pandan',
        'Batu Ampar',
        'Telen',
        'Kaubun',
        'Kongbeng',
        'Muara Bengalon',
        'Muara Wahau',
        'Sandaran',
        'Singa Gatah',
    ],
];
