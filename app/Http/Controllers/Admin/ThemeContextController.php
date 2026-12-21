<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ThemeCatalogImporter;
use App\Support\ThemeRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ThemeContextController extends Controller
{
    public function update(Request $request, ThemeCatalogImporter $importer): RedirectResponse
    {
        $theme = (string) $request->validate([
            'theme' => ['required', 'string'],
        ])['theme'];

        abort_unless(ThemeRegistry::exists($theme), 422, 'Unknown theme.');

        $request->session()->put('admin_theme', $theme);
        $importer->importOnce($theme);

        return back()->with('success', ThemeRegistry::get($theme)['name'].' is now the active admin theme.');
    }
}
