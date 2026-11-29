<?php

use App\Constants\OrganisasiConstants;

return [

    /*
    |--------------------------------------------------------------------------
    | Daftar Jabatan Resmi OSTDAQU
    |--------------------------------------------------------------------------
    |
    | 14 Posisi resmi OSTDAQU beserta icon Lucide dan tipe hierarkinya.
    |
    */
    "jabatan" => [
        "Ketua OSTDAQU" => [
            "icon" => "landmark",
            "tipe" => OrganisasiConstants::TIPE_KETUA,
        ],
        "Wakil Ketua" => [
            "icon" => "handshake",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Sekretaris" => [
            "icon" => "file-text",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bendahara" => [
            "icon" => "wallet",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Keamanan" => [
            "icon" => "shield-check",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Ta'mir Masjid" => [
            "icon" => "moon-star",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Bahasa" => [
            "icon" => "languages",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Kebersihan" => [
            "icon" => "sparkles",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Dapur" => [
            "icon" => "utensils",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Koperasi" => [
            "icon" => "store",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Olahraga" => [
            "icon" => "trophy",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Maintenance" => [
            "icon" => "wrench",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Basatino" => [
            "icon" => "trees",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
        "Bagian Perpustakaan" => [
            "icon" => "library",
            "tipe" => OrganisasiConstants::TIPE_ANGGOTA,
        ],
    ],
];
