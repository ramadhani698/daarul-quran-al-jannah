<?php

namespace App\Constants;

final class SejarahConstants
{
    public const TIPE_PESANTREN = 'pesantren';
    public const TIPE_YAYASAN   = 'yayasan';

    public const ALL_TIPES = [
        self::TIPE_PESANTREN,
        self::TIPE_YAYASAN,
    ];

    public const MSG_MIN_ONE_IMAGE = 'Minimal harus ada satu gambar di carousel.';
}
