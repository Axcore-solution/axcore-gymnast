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
        $packages = Package::orderBy('name')->get();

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

        return redirect()->route('packages.index')->with('status', 'Package created.');
    }

    public function edit(Package $package): View
    {
        return view('packages.form', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $package->update($this->validated($request));

        return redirect()->route('packages.index')->with('status', 'Package updated.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->update(['active' => false]);

        return redirect()->route('packages.index')->with('status', 'Package deactivated.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:36'],
        ]);

        return [
            'name' => $data['name'],
            'price_cents' => (int) round($data['price'] * 100),
            'duration_months' => $data['duration_months'],
            'active' => true,
        ];
    }
}
