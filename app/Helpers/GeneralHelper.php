<?php

declare(strict_types=1);

if (! function_exists('site_config')) {
    function site_config(string $key, mixed $default = null): mixed
    {
        return config("site.{$key}", $default);
    }
}

if (! function_exists('seo_meta')) {
    function seo_meta(?string $title = null, ?string $description = null, ?string $keywords = null, ?string $image = null): array
    {
        $config = config('site.seo', []);
        $appName = config('app.name', 'NusaLocal — Jelajah Lokal Nusantara');
        $suffix  = $config['title_suffix'] ?? '';

        $finalTitle = $title ? trim("{$title}{$suffix}") : ($config['title'] ?? $appName);

        return [
            'title'       => $finalTitle,
            'description' => $description ?? ($config['description'] ?? null),
            'keywords'    => $keywords ?? ($config['keywords'] ?? null),
            'author'      => $config['author'] ?? null,
            'image'       => $image ?? asset('og-image.jpg'),
            'url'         => url()->current(),
        ];
    }
}

if (! function_exists('format_number_id')) {
    function format_number_id(int|string|float|null $number, int $decimals = 0): string
    {
        if (is_string($number)) {
            $clean = preg_replace('/[^0-9.]/', '', $number);
            $number = is_numeric($clean) ? (float) $clean : 0;
        }
        $number = (float) ($number ?? 0);

        return number_format((float) $number, $decimals, ',', '.');
    }
}

if (! function_exists('format_currency_id')) {
    function format_currency_id(int|float $amount, string $currency = 'Rp'): string
    {
        return $currency . ' ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('format_date_id')) {
    function format_date_id(\DateTimeInterface|string $date, string $format = 'DD MMMM YYYY'): string
    {
        if (is_string($date)) {
            $date = new \Carbon\Carbon($date);
        }

        return \Carbon\Carbon::parse($date)->isoFormat($format);
    }
}

if (! function_exists('truncate_words')) {
    function truncate_words(string $text, int $words = 25, string $suffix = '...'): string
    {
        return \Illuminate\Support\Str::words(strip_tags($text), $words, $suffix);
    }
}

if (! function_exists('svg_icon')) {
    function svg_icon(string $name, string $class = 'w-5 h-5'): string
    {
        return sprintf('<span class="inline-flex" aria-hidden="true">%s</span>', $name);
    }
}
