<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\License;

class CheckLicense
{
    public function handle(Request $request, Closure $next): Response
    {
        $licenseKey = config('app.license_key');
        $machineCode = config('app.machine_code');

        if (empty($licenseKey)) {
            return response()->view('license-invalid', [
                'message' => 'Aucune clé de licence n’est configurée.'
            ], 403);
        }

        $license = License::where('license_key', $licenseKey)->first();

        if (!$license) {
            return response()->view('license-invalid', [
                'message' => 'Licence introuvable.'
            ], 403);
        }

        if (!$license->is_active) {
            return response()->view('license-invalid', [
                'message' => 'Licence désactivée.'
            ], 403);
        }

        if ($license->expires_at && now()->gt($license->expires_at)) {
            return response()->view('license-invalid', [
                'message' => 'Licence expirée.'
            ], 403);
        }

        if (!empty($license->machine_code) && !empty($machineCode) && $license->machine_code !== $machineCode) {
            return response()->view('license-invalid', [
                'message' => 'Cette licence n’est pas valide pour cette machine.'
            ], 403);
        }

        return $next($request);
    }
}