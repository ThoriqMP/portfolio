<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Testimonial;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    /**
     * Display the public portfolio homepage.
     */
    public function index()
    {
        // Fetch the first user (the administrator) along with sorted relationships
        $user = User::with([
            'projects.images', // Eager load project mockups to avoid N+1 queries
            'projects.badges', // Eager load project badges
            'badges',
            'socialLinks',
            'educations' => function ($query) {
                $query->orderBy('start_year', 'desc');
            },
            'experiences' => function ($query) {
                $query->orderBy('start_date', 'desc');
            }
        ])->first();

        // If no user exists, default to empty objects to prevent crashes
        if (!$user) {
            abort(404, 'Portfolio owner not found. Please run the database seeder.');
        }

        // Fetch approved testimonials safely
        $testimonials = collect();
        try {
            if (Schema::hasTable('testimonials')) {
                $testimonials = Testimonial::where('is_approved', true)
                    ->latest()
                    ->get();
            }
        } catch (\Throwable $e) {
            $testimonials = collect();
        }

        $theme = ThemeManager::current();

        // Self-healing static sitemap.xml for Nginx servers that handle .xml directly
        if (!file_exists(public_path('sitemap.xml'))) {
            \App\Services\SitemapGenerator::generate();
        }

        if ($theme === 'editorial') {
            return view('public.themes.editorial.index', compact('user', 'testimonials'));
        }

        // Build dynamic 3D Sticker Canvas JSON payload (zero DB schema changes)
        $canvasItems = $this->buildCanvasItems($user, $testimonials);

        return view('public.themes.sticker3d.index', compact('user', 'testimonials', 'canvasItems'));
    }

    /**
     * Public read-only CV PDF download (reuses DomPDF ATS generator without altering CMS).
     */
    public function downloadCv(Request $request)
    {
        return app(\App\Http\Controllers\Admin\ProfileController::class)->downloadCv($request);
    }

    /**
     * Transform Eloquent models into structured 3D sticker items for Three.js & GSAP.
     */
    protected function buildCanvasItems(User $user, $testimonials): array
    {
        $items = [];

        // 1. Profile / Avatar Die-Cut Sticker (Centerpiece)
        $avatarUrl = ($user->avatar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar_path))
            ? asset('storage/' . $user->avatar_path)
            : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=80';

        $items[] = [
            'id' => 'profile-main',
            'type' => 'profile',
            'category' => 'profile',
            'preset' => 'die-cut',
            'title' => $user->name ?? 'Thoriq Muhammad Pasya',
            'subtitle' => $user->title ?? 'Fullstack Web Developer & Designer',
            'accent' => '#637544',
            'year' => date('Y'),
            'image' => $avatarUrl,
            'gallery' => [],
            'badges' => $user->badges ? $user->badges->pluck('name')->values()->all() : [],
            'summary' => \Illuminate\Support\Str::limit(strip_tags($user->bio ?? ''), 120),
            'description' => $user->bio ?? 'Fullstack Web Developer & UI/UX Designer.',
            'link' => null,
            'detail_url' => null,
            'meta' => [
                'email' => $user->email_contact ?: ($user->email ?: 'thoriqpasya860@gmail.com'),
                'domicile' => 'Kota Bogor, Jawa Barat, Indonesia',
                'cv_url' => url('/cv/download'),
                'socials' => $user->socialLinks ? $user->socialLinks->map(fn ($s) => [
                    'name' => $s->name,
                    'url' => $s->link,
                ])->values()->all() : [],
                'experiences' => $user->experiences ? $user->experiences->map(fn ($e) => [
                    'position' => $e->position,
                    'company' => $e->company_name,
                    'period' => ($e->start_date ? $e->start_date->format('Y') : '2023') . ' — ' . ($e->end_date ? $e->end_date->format('Y') : 'Present'),
                    'description' => $e->description,
                    'points' => $e->has_bullet_points ? $e->points : [],
                ])->values()->all() : [],
                'educations' => $user->educations ? $user->educations->map(fn ($ed) => [
                    'degree' => $ed->degree . (!empty($ed->major) ? ' • ' . $ed->major : ''),
                    'institution' => $ed->institution_name,
                    'period' => $ed->start_year . ' — ' . ($ed->end_year ?? 'Present'),
                    'description' => $ed->description,
                ])->values()->all() : [],
            ],
        ];

        // 2. Project Postage-Stamp Stickers
        $presetImages = [
            'https://images.unsplash.com/photo-1555774698-0b77e0d5fac6?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=900&q=80',
        ];
        $stampAccents = ['#637544', '#9BA685', '#637544', '#455230', '#455230', '#637544'];

        if ($user->projects && $user->projects->count() > 0) {
            foreach ($user->projects as $idx => $project) {
                $imgSrc = ($project->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($project->image_path))
                    ? asset('storage/' . $project->image_path)
                    : $presetImages[$idx % count($presetImages)];

                $slides = collect($project->carousel_slides ?? [])
                    ->filter(function ($s) {
                        $url = $s['url'] ?? '';
                        if (empty($url)) return false;
                        // Filter out local storage URLs whose file does not exist on disk
                        if (str_contains($url, '/storage/')) {
                            $rel = ltrim(substr($url, strpos($url, '/storage/') + 9), '/');
                            return \Illuminate\Support\Facades\Storage::disk('public')->exists($rel);
                        }
                        return true;
                    })
                    ->map(fn ($s) => [
                        'url' => $s['url'],
                        'badge' => !empty($s['is_cover']) ? 'Cover' : 'Gallery',
                        'title' => $project->title,
                    ])->values()->all();

                if (empty($slides)) {
                    $slides[] = ['url' => $imgSrc, 'badge' => 'Cover', 'title' => $project->title];
                }

                $items[] = [
                    'id' => 'project-' . $project->id,
                    'type' => 'project',
                    'category' => 'projects',
                    'preset' => 'postage-stamp',
                    'title' => $project->title,
                    'subtitle' => $project->badges && $project->badges->count() > 0
                        ? $project->badges->take(2)->pluck('name')->implode(' / ')
                        : 'Featured Project',
                    'accent' => $stampAccents[$idx % count($stampAccents)],
                    'year' => $project->created_at ? $project->created_at->format('Y') : date('Y'),
                    'image' => $imgSrc,
                    'gallery' => $slides,
                    'badges' => $project->badges ? $project->badges->pluck('name')->values()->all() : [],
                    'summary' => \Illuminate\Support\Str::limit(strip_tags($project->cv_description ?: $project->description), 130),
                    'description' => $project->description,
                    'link' => $project->project_link,
                    'detail_url' => route('projects.show', $project->id),
                    'meta' => [
                        'author' => $user->name,
                    ],
                ];
            }
        }

        // 3. Experience Retro Typographic Stamps (All)
        $typoAccents = ['#637544', '#455230', '#455230', '#637544'];
        if ($user->experiences && $user->experiences->count() > 0) {
            foreach ($user->experiences as $eIdx => $exp) {
                $period = ($exp->start_date ? $exp->start_date->format('Y') : '2024')
                    . '–' . ($exp->end_date ? $exp->end_date->format('Y') : 'NOW');
                $items[] = [
                    'id' => 'exp-' . $exp->id,
                    'type' => 'experience',
                    'category' => 'experience',
                    'preset' => 'typo-stamp',
                    'title' => $exp->position,
                    'subtitle' => $exp->company_name,
                    'accent' => $typoAccents[$eIdx % count($typoAccents)],
                    'year' => $period,
                    'image' => null,
                    'gallery' => [],
                    'badges' => ['EXPERIENCE', $period],
                    'summary' => \Illuminate\Support\Str::limit(strip_tags($exp->description ?? $exp->company_name), 130),
                    'description' => $exp->description ?? '',
                    'link' => null,
                    'detail_url' => null,
                    'meta' => [
                        'company' => $exp->company_name,
                        'period' => $period,
                        'points' => $exp->has_bullet_points ? $exp->points : [],
                    ],
                ];
            }
        }

        // 4. Skill / Badge 3D Poker-Chip / Coin Stickers (All from CMS)
        $badgeList = ($user->badges && $user->badges->count() > 0)
            ? $user->badges->map(fn ($b) => ['id' => 'badge-' . $b->id, 'name' => $b->name, 'color' => $b->bg_color ?: '#455230'])->values()->all()
            : [
                ['id' => 'badge-laravel', 'name' => 'LARAVEL 13', 'color' => '#455230'],
                ['id' => 'badge-three', 'name' => 'THREE.JS', 'color' => '#455230'],
                ['id' => 'badge-figma', 'name' => 'UI / UX', 'color' => '#637544'],
            ];

        foreach ($badgeList as $bIdx => $bItem) {
            $items[] = [
                'id' => $bItem['id'],
                'type' => 'badge',
                'category' => 'badges',
                'preset' => 'coin-badge',
                'title' => strtoupper($bItem['name']),
                'subtitle' => 'CORE SKILL CHIP',
                'accent' => $bItem['color'],
                'year' => 'STACK',
                'image' => null,
                'gallery' => [],
                'badges' => [$bItem['name'], 'Verified Skill'],
                'summary' => 'Core technology & craftsmanship pillar used in production systems.',
                'description' => 'Keahlian inti ' . $bItem['name'] . ' yang digunakan untuk membangun arsitektur aplikasi modern dan antarmuka interaktif.',
                'link' => null,
                'detail_url' => null,
                'meta' => [
                    'all_badges' => $user->badges ? $user->badges->pluck('name')->values()->all() : ['Laravel', 'PHP', 'Tailwind CSS', 'Figma', 'Three.js', 'GSAP'],
                ],
            ];
        }

        // 5. Testimonial Note Stickers (All approved)
        if ($testimonials && $testimonials->count() > 0) {
            foreach ($testimonials as $tIdx => $testi) {
                $items[] = [
                    'id' => 'testimonial-' . $testi->id,
                    'type' => 'testimonial',
                    'category' => 'testimonials',
                    'preset' => 'note-stamp',
                    'title' => $testi->name,
                    'subtitle' => trim(($testi->role ?? 'Client') . ($testi->company ? ' @ ' . $testi->company : '')),
                    'accent' => '#637544',
                    'year' => ($testi->rating ?? 5) . '★',
                    'image' => null,
                    'gallery' => [],
                    'badges' => ['TESTIMONIAL', ($testi->rating ?? 5) . '.0 / 5.0'],
                    'summary' => \Illuminate\Support\Str::limit(strip_tags($testi->content ?? $testi->message ?? ''), 120),
                    'description' => $testi->content ?? $testi->message ?? '',
                    'link' => null,
                    'detail_url' => null,
                    'meta' => [
                        'rating' => $testi->rating ?? 5,
                        'role' => $testi->role ?? 'Client',
                        'company' => $testi->company ?? '',
                    ],
                ];
            }
        }

        return $items;
    }

    /**
     * Store a testimonial from a public visitor, strictly restricted per device.
     */
    public function storeTestimonial(Request $request)
    {
        // Support both 'content' and 'message' field names from the form
        $content = $request->input('content') ?: $request->input('message');
        $request->merge(['content' => $content]);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:100'],
            'content' => ['required', 'string', 'min:5', 'max:1000'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'device_fingerprint' => ['nullable', 'string', 'max:128'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'content.required' => 'Pesan testimoni tidak boleh kosong.',
            'content.min' => 'Pesan testimoni minimal 5 karakter.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $deviceFingerprint = $request->input('device_fingerprint');
        $ip = $request->ip();

        if (Schema::hasTable('testimonials')) {
            // Check if device token or IP has already submitted a testimonial
            $existing = Testimonial::where(function ($query) use ($deviceFingerprint, $ip) {
                if (!empty($deviceFingerprint)) {
                    $query->where('device_fingerprint', $deviceFingerprint);
                }
                if (!empty($ip)) {
                    $query->orWhere('ip_address', $ip);
                }
            })->first();

            if ($existing) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda sudah pernah mengirimkan testimoni dari perangkat ini. Terima kasih atas apresiasi Anda!',
                        'testimonial' => $existing,
                    ], 429);
                }

                return back()->with('error', 'Anda sudah pernah mengirimkan testimoni dari perangkat ini. Terima kasih!');
            }

            $testimonial = Testimonial::create([
                'name' => $validated['name'],
                'role' => ($validated['role'] ?? null) ?: 'Pengunjung Portofolio',
                'company' => $validated['company'] ?? null,
                'content' => $validated['content'],
                'rating' => $validated['rating'] ?? 5,
                'device_fingerprint' => $deviceFingerprint,
                'ip_address' => $ip,
                'is_approved' => true,
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Terima kasih banyak! Testimoni Anda berhasil dikirimkan.',
                    'testimonial' => $testimonial,
                ]);
            }
        }

        return back()->with('success', 'Terima kasih banyak! Testimoni Anda berhasil dikirimkan.');
    }

    /**
     * Display a specific project's public detail page with interactive carousel.
     */
    public function showProject(Project $project)
    {
        // Eager load relationships
        $project->load(['images' => function ($query) {
            $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
        }, 'badges', 'user']);
        
        $user = $project->user;
        $slides = $project->carousel_slides;
        
        $theme = ThemeManager::current();

        return view("public.themes.{$theme}.show", compact('project', 'user', 'slides'));
    }

    /**
     * Generate dynamic clean XML sitemap for search engines.
     */
    public function sitemap()
    {
        $content = \App\Services\SitemapGenerator::generate();

        return response($content, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
