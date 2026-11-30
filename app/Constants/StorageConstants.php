<?php

namespace App\Constants;

final class StorageConstants
{
    public const DISK_PUBLIC = "public";

    public const PATH_ALUMNI             = "alumni";
    public const PATH_BENEFIT_IMAGES     = "benefit-images";
    public const PATH_BERITA             = "berita";
    public const PATH_CAROUSELS          = "carousels";
    public const PATH_CHARACTER_CAROUSEL = "character-carousel";
    public const PATH_EXTRACURRICULAR    = "extracurricular/gallery";
    public const PATH_GALERI             = "galeri";
    public const PATH_INFO_SANTRI        = "info-santri";
    public const PATH_PRODUK             = "produk";
    public const PATH_SEJARAH            = "sejarah";

    public const MAX_IMAGE_SIZE_KB   = 10240;
    public const MAX_COVER_SIZE_KB   = 2048;
    public const ALLOWED_IMAGE_MIMES = "jpg,jpeg,png,webp";
}
