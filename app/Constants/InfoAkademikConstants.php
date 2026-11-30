<?php

namespace App\Constants;

final class InfoAkademikConstants
{
    public const KOLOM_KIRI  = 'kolom_kiri';
    public const KOLOM_KANAN = 'kolom_kanan';

    public const ALL_KOLOM = [
        self::KOLOM_KIRI,
        self::KOLOM_KANAN,
    ];

    public const AGENDA_INFO    = 'info';
    public const AGENDA_WARNING = 'warning';
    public const AGENDA_SUCCESS = 'success';

    public const ALL_AGENDA_TYPES = [
        self::AGENDA_INFO,
        self::AGENDA_WARNING,
        self::AGENDA_SUCCESS,
    ];

    public const MSG_SECTION_NOT_CREATED = 'Section belum dibuat';
    public const MSG_SECTION_NOT_FOUND   = 'Section belum ditemukan';
}
