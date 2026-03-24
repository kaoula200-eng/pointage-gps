<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\License;

class LicenseController extends Controller
{
    public function index()
    {
        $licenseKey = env('APP_LICENSE_KEY');
        $machineCode = env('APP_MACHINE_CODE');

        $license = null;
        $status = 'Non trouvée';

        if (!empty($licenseKey)) {
            $license = License::where('license_key', $licenseKey)->first();

            if ($license) {
                if (!$license->is_active) {
                    $status = 'Désactivée';
                } elseif (!empty($license->machine_code) && !empty($machineCode) && $license->machine_code !== $machineCode) {
                    $status = 'Machine invalide';
                } elseif (!empty($license->expires_at) && now()->gt($license->expires_at)) {
                    $status = 'Expirée';
                } else {
                    $status = 'Active';
                }
            }
        }

        return view('admin.license', compact('licenseKey', 'machineCode', 'license', 'status'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'license_key' => 'required|string|max:255',
            'machine_code' => 'required|string|max:255',
        ]);

        $licenseKey = trim($request->license_key);
        $machineCode = trim($request->machine_code);

        $license = License::where('license_key', $licenseKey)->first();

        if (!$license) {
            return back()->withErrors([
                'license_key' => 'Cette clé de licence est introuvable dans la base.',
            ])->withInput();
        }

        $license->machine_code = $machineCode;
        $license->is_active = 1;
        $license->save();

        $this->setEnvValue('APP_LICENSE_KEY', $licenseKey);
        $this->setEnvValue('APP_MACHINE_CODE', $machineCode);

        return redirect()->route('admin.license.index')
            ->with('success', 'Licence enregistrée avec succès.');
    }

    private function setEnvValue(string $key, string $value): void
    {
        $path = base_path('.env');

        if (!File::exists($path)) {
            return;
        }

        $content = File::get($path);
        $line = $key . '="' . str_replace('"', '\"', $value) . '"';

        if (preg_match("/^{$key}=.*/m", $content)) {
            $content = preg_replace("/^{$key}=.*/m", $line, $content);
        } else {
            $content .= PHP_EOL . $line;
        }

        File::put($path, $content);
    }
}