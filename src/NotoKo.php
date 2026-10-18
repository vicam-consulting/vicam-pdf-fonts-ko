<?php

declare(strict_types=1);

namespace PapyrusPDF\FontsKo;

use PapyrusPDF\Forms\{FormFontFallbacks, FormFontPackage};

/** Static Regular Korean fonts; files are read lazily and subset-embedded. */
final class NotoKo implements FormFontPackage
{
    public const string SANS = 'NotoSansKR-Regular.ttf';
    public const string SERIF = 'NotoSerifKR-Regular.ttf';

    public static function path(string $file): string
    {
        if (!in_array($file, [self::SANS, self::SERIF], true)) {
            throw new \InvalidArgumentException('Unknown KR font file.');
        }

        return dirname(__DIR__).'/fonts/'.$file;
    }

    public static function formFallbacks(): FormFontFallbacks
    {
        return new FormFontFallbacks(
            koreanSans: self::path(self::SANS),
            koreanSerif: self::path(self::SERIF),
        );
    }
}
