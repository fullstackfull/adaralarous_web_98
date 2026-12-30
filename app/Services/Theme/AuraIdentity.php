<?php

namespace App\Services\Theme;

/** Who this shop is. Written by scripts/brand/apply.php from brand/brand.json: change that file, never this one. */
final class AuraIdentity
{
    public const NAME = 'Dar Al Arous';
    public const NAME_IN_ARABIC = 'دار العروس';
    public const SHORT_NAME = 'DA';

    /** The letters of a page in Arabic. The files of the site are called after FILE, those of the printed documents after STATIC; ID is the word the studio and the documents know the family by, MEASURE what sets it to the measure the look was drawn in. */
    public const ARABIC = 'El Messiri';
    public const ARABIC_FILE = 'el-messiri';
    public const ARABIC_STATIC = 'ElMessiri';
    public const ARABIC_ID = 'el_messiri';
    public const ARABIC_MEASURE = 'size-adjust: 100%; ascent-override: 70.4%; descent-override: 29.6%; line-gap-override: 20%;';

    /** The letters of a page in English. */
    public const LATIN = 'Manrope';
    public const LATIN_FILE = 'manrope';
    public const LATIN_ID = 'manrope';

    /** How wide the whole logo and the small sign are to their height, and how wide each of them stands at least, in points of a screen and on paper in millimetres; 0 where the brand asks for nothing. */
    public const LOGO_SHAPE = 1.05;
    public const SIGN_SHAPE = 1.34;
    public const LOGO_AT_LEAST = 160;
    public const SIGN_AT_LEAST = 72;
    public const LOGO_IN_PRINT_AT_LEAST = 30;

    /** What stands at the head of the site, `logo` or `monogram`, and how tall. */
    public const HEAD = 'monogram';
    public const HEAD_HEIGHT = 62;
}
