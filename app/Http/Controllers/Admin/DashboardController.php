<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Education;
use App\Models\Experience;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    /**
     * Display the CMS Admin Dashboard index.
     */
    public function index()
    {
        $stats = [
            'projects_count' => Project::count(),
            'educations_count' => Education::count(),
            'experiences_count' => Experience::count(),
        ];

        $activeTheme = ThemeManager::current();
        $themes = ThemeManager::all();

        return view('cms.dashboard', compact('stats', 'activeTheme', 'themes'));
    }

    /**
     * Safely switch the live public portfolio theme (zero exec/git/DB migration).
     */
    public function switchTheme(Request $request)
    {
        $validated = $request->validate([
            'theme' => ['required', 'string', Rule::in(ThemeManager::THEMES)],
        ]);

        $newTheme = ThemeManager::set($validated['theme']);

        try {
            Artisan::call('view:clear');
        } catch (\Throwable $e) {
            // Safe fallback if view cache directory is read-only
        }

        $themes = ThemeManager::all();
        $themeName = $themes[$newTheme]['name'] ?? $newTheme;

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Tema publik berhasil diubah ke \"{$themeName}\". Perubahan langsung aktif di website utama!");
    }
}
