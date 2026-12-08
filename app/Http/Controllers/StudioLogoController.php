<?php

namespace App\Http\Controllers;

use App\StudioLogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudioLogoController extends Controller
{
    public function show(Request $request, string $version): Response
    {
        $image = StudioLogo::image($version);
        abort_if($image === null, 404);

        $response = response($image, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setEtag($version);
        $response->isNotModified($request);

        return $response;
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'logo' => [
                'bail',
                'required',
                'file',
                'mimetypes:image/png',
                'max:512',
                Rule::dimensions()->width(StudioLogo::SIZE)->height(StudioLogo::SIZE),
            ],
        ], [
            'logo.required' => 'Pilih dan potong gambar logo sebelum menyimpan.',
            'logo.file' => 'Logo harus berupa file gambar.',
            'logo.mimetypes' => 'Hasil crop logo harus berupa PNG.',
            'logo.max' => 'Ukuran hasil crop tidak boleh melebihi 512 KB.',
            'logo.dimensions' => 'Gunakan pemotong logo untuk menghasilkan gambar persegi.',
        ]);

        $image = @imagecreatefrompng($validated['logo']->getPathname());
        if ($image === false) {
            throw ValidationException::withMessages(['logo' => 'Gambar logo tidak dapat dibaca.']);
        }

        imagesavealpha($image, true);
        ob_start();
        try {
            $encoded = imagepng($image);
            $png = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if (! $encoded || ! $png) {
            throw ValidationException::withMessages(['logo' => 'Gambar logo tidak dapat disimpan.']);
        }

        StudioLogo::replace($png);

        return redirect()->route('settings.studio')->with('success', 'Logo studio berhasil diperbarui.');
    }
}
