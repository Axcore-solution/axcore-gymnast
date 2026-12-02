<?php

namespace App\Http\Controllers;

use Axcore\CoreSaas\Pdf\CardBuilder;
use Axcore\CoreSaas\Support\Color;
use Axcore\CoreSaas\Support\Currencies;
use Axcore\CoreSaas\Support\Locales;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationSettingsController extends Controller
{
    public const SWATCHES = ['#382dd7', '#0f172a', '#2563eb', '#0f857c', '#16a34a', '#ea580c', '#dc2626', '#c026d3', '#ca8a04'];

    public function edit(CardBuilder $builder): View
    {
        $org = Tenant::current();

        $sample = [
            'holder_name' => 'Alex Morgan',
            'code' => mb_strtoupper(mb_substr(preg_replace('/[^\pL]/u', '', $org->name) ?: 'GY', 0, 2)).'-0042',
            'subtitle' => __('Monthly membership'),
            'valid_label' => __('Member since'),
            'valid_value' => \App\Support\Fmt::monthYear(now()),
            'since' => \App\Support\Fmt::date(now()),
            'qr_url' => url('/'),
        ];

        return view('settings.edit', ['organization' => $org, 'swatches' => self::SWATCHES] + $builder->viewData($org, $sample));
    }

    public function update(Request $request): RedirectResponse
    {
        $org = Tenant::current();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'billing_email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'brand_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'logo' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096', 'dimensions:min_width=40,min_height=40,max_width=6000,max_height=6000'],
            'remove_logo' => ['nullable', 'boolean'],
            'locale' => ['required', Rule::in(Locales::codes())],
            'currency' => ['required', Rule::in(Currencies::codes())],
        ]);

        $update = [
            'name' => $data['name'],
            'billing_email' => $data['billing_email'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
            'locale' => $data['locale'],
            'currency' => $data['currency'],
            'brand_color' => isset($data['brand_color']) ? Color::normalize($data['brand_color'], $org->brandColor()) : $org->brand_color,
        ];

        if ($request->hasFile('logo')) {
            $path = $this->storeLogo($request->file('logo'), $org->id);
            if ($path) {
                $this->deleteOldLogo($org->logoDiskPath());
                $update['logo_path'] = $path;
            } else {
                return back()->withInput()->with('error', __('That image could not be read. Please upload a PNG or JPG logo.'));
            }
        } elseif ($request->boolean('remove_logo')) {
            $this->deleteOldLogo($org->logoDiskPath());
            $update['logo_path'] = null;
        }

        $org->update($update);

        return redirect()->route('settings.edit')->withCookie(cookie('lang', $data['locale'], 60 * 24 * 365))
            ->with('status', __('Gym profile saved'))->with('status_detail', __('Cards, invoices and reports now use these details.'));
    }

    /** Saves the interface language for this gym and remembers it in a cookie. */
    public function language(string $code): RedirectResponse
    {
        abort_unless(Locales::valid($code), 404);
        Tenant::current()?->update(['locale' => $code]);

        return back(fallback: route('dashboard'))->withCookie(cookie('lang', $code, 60 * 24 * 365));
    }

    /**
     * Re-encodes the upload to PNG (max 800px, transparency kept). This strips metadata and any
     * payload hidden in the original file, and gives dompdf a format it always renders.
     */
    private function storeLogo(UploadedFile $file, int $orgId): ?string
    {
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $src) {
            return null;
        }

        [$w, $h] = [imagesx($src), imagesy($src)];
        $scale = min(1, 800 / max($w, $h));
        [$nw, $nh] = [max(1, (int) round($w * $scale)), max(1, (int) round($h * $scale))];

        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        ob_start();
        imagepng($dst, null, 7);
        $png = (string) ob_get_clean();
        imagedestroy($src);
        imagedestroy($dst);

        $path = 'logos/'.$orgId.'-'.Str::lower(Str::random(16)).'.png';
        Storage::disk('public')->put($path, $png);

        return $path;
    }

    private function deleteOldLogo(?string $path): void
    {
        if ($path && str_starts_with($path, 'logos/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
