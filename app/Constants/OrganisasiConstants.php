<?php

namespace App\Constants;

final class OrganisasiConstants
{
    public const TIPE_KETUA   = "ketua";
    public const TIPE_ANGGOTA = "anggota";

    public const ALL_TIPES = [
        self::TIPE_KETUA,
        self::TIPE_ANGGOTA,
    ];

    public const DEFAULT_ICON_ASRAMA  = "building-2";
    public const DEFAULT_ICON_KELAS   = "book-open";
    public const DEFAULT_ICON_OSTDAQU = "landmark";
}
