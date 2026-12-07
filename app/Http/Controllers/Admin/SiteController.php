<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index(): View
    {
        return view('admin.sites.index', [
            'sites' => Site::withCount(['employees', 'attendances'])
                ->orderBy('name')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:sites,code'],
            'name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        Site::create($validated);

        return back()->with('success', 'Site berhasil ditambahkan.');
    }

    public function edit(Site $site): View
    {
        return view('admin.sites.edit', ['site' => $site]);
    }

    public function update(Request $request, Site $site): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('sites', 'code')->ignore($site->id)],
            'name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $site->update($validated);

        return redirect()->route('admin.sites')->with('success', 'Site berhasil diperbarui.');
    }

    public function destroy(Site $site): RedirectResponse
    {
        if ($site->employees()->exists() || $site->attendances()->exists()) {
            return back()->withErrors([
                'site' => "Site {$site->name} tidak bisa dihapus karena masih dipakai karyawan atau absensi.",
            ]);
        }

        $site->delete();

        return back()->with('success', 'Site berhasil dihapus.');
    }
}
