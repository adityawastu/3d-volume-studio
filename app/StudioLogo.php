<?php

namespace App;

use Illuminate\Support\Facades\DB;

class StudioLogo
{
    public const SIZE = 256;

    private const PROFILE_ID = 1;

    public static function url(): ?string
    {
        $version = DB::table('studio_logos')->where('id', self::PROFILE_ID)->value('version');

        return $version === null ? null : route('studio-logo.show', ['version' => $version]);
    }

    public static function image(string $version): ?string
    {
        $encodedImage = DB::table('studio_logos')
            ->where('id', self::PROFILE_ID)
            ->where('version', $version)
            ->value('image');

        return $encodedImage === null ? null : (base64_decode($encodedImage, true) ?: null);
    }

    public static function replace(string $image): void
    {
        DB::table('studio_logos')->upsert([
            'id' => self::PROFILE_ID,
            'version' => hash('sha256', $image),
            'image' => base64_encode($image),
        ], ['id'], ['version', 'image']);
    }
}
