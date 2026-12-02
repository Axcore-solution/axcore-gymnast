<?php

namespace App\Http\Controllers;

use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrganizationSettingsController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', ['organization' => Tenant::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $organization = Tenant::current();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'billing_email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $data['logo_path'] = Storage::disk('public')->url($path);
        }

        unset($data['logo']);
        $organization->update($data);

        return redirect()->route('settings.edit')->with('status', 'Gym profile updated.');
    }
}
