<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::withCount(['members as active_count' => fn ($q) => $q->where('status', 'active')])
            ->orderByDesc('active')->orderBy('name')->get();

        return view('packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('packages.form', ['package' => new Package()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Package::create($data);

        return redirect()->route('packages.index')->with('status', __('Package created'))->with('status_detail', __(':name is ready to use when enrolling members.', ['name' => $data['name']]));
    }

    public function edit(Package $package): View
    {
        return view('packages.form', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $package->update($this->validated($request));

        return redirect()->route('packages.index')->with('status', __('Package updated'));
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->update(['active' => ! $package->active]);

        return redirect()->route('packages.index')->with('status', $package->active ? __('Package reactivated') : __('Package archived'))
            ->with('status_detail', $package->active ? null : __('Existing members keep it; it is hidden when enrolling new members.'));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:36'],
        ]);

        return [
            'name' => $data['name'],
            'price_cents' => (int) round($data['price'] * 100),
            'duration_months' => $data['duration_months'],
        ];
    }
}
