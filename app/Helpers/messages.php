<?php

use App\Constants\MessageConstants;

if (! function_exists('flash_created')) {
    /**
     * Generate flash message for successfully created resource.
     *
     * @param string $item Nama modul/entitas
     * @return string
     */
    function flash_created(string $item): string
    {
        return str_replace(':item', $item, MessageConstants::CREATED);
    }
}

if (! function_exists('flash_updated')) {
    /**
     * Generate flash message for successfully updated resource.
     *
     * @param string $item Nama modul/entitas
     * @return string
     */
    function flash_updated(string $item): string
    {
        return str_replace(':item', $item, MessageConstants::UPDATED);
    }
}

if (! function_exists('flash_deleted')) {
    /**
     * Generate flash message for successfully deleted resource.
     *
     * @param string $item Nama modul/entitas
     * @return string
     */
    function flash_deleted(string $item): string
    {
        return str_replace(':item', $item, MessageConstants::DELETED);
    }
}

if (! function_exists('flash_reordered')) {
    /**
     * Generate flash message for successfully reordered resource.
     *
     * @param string $item Nama modul/entitas
     * @return string
     */
    function flash_reordered(string $item): string
    {
        return str_replace(':item', $item, MessageConstants::REORDERED);
    }
}
