<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sitemap:generate {--url=}', function () {
    $xml = \App\Services\SitemapGenerator::generate($this->option('url') ?: null);
    $this->info('Generated public/sitemap.xml (' . strlen($xml) . ' bytes)');
})->purpose('Generate static public/sitemap.xml for Nginx & Google Search Console');
