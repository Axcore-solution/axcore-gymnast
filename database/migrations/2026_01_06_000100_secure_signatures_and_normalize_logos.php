<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data fix:
 *  - logos were stored as full URLs; keep only the path on the public disk ("logos/x.png").
 *  - waiver signatures were written to the public disk; move them to the private disk so they
 *    can never be fetched from the web, and keep only the private path.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('organizations')->whereNotNull('logo_path')->get(['id', 'logo_path']) as $org) {
            DB::table('organizations')->where('id', $org->id)->update(['logo_path' => $this->publicPath($org->logo_path)]);
        }

        $public = Storage::disk('public');
        $private = Storage::disk('local');

        foreach (DB::table('members')->whereNotNull('waiver_signature_path')->get(['id', 'organization_id', 'waiver_signature_path']) as $m) {
            $old = $this->publicPath($m->waiver_signature_path);

            if (str_starts_with($old, 'private/')) {
                continue;
            }

            if ($old && $public->exists($old)) {
                $new = 'signatures/'.$m->organization_id.'/member-'.$m->id.'-'.Str::lower(Str::random(10)).'.png';
                $private->put($new, $public->get($old));
                $public->delete($old);
                DB::table('members')->where('id', $m->id)->update(['waiver_signature_path' => 'private/'.$new]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally irreversible: signatures must not go back onto the public disk.
    }

    private function publicPath(?string $value): string
    {
        $path = (string) $value;
        if (preg_match('#^https?://#i', $path)) {
            $path = (string) parse_url($path, PHP_URL_PATH);
        }
        $path = ltrim($path, '/');

        return str_starts_with($path, 'storage/') ? substr($path, 8) : $path;
    }
};
