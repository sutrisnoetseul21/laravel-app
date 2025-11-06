<?php

use App\Helpers\HtmlHelper;

if (!function_exists('safe_html')) {
    /**
     * Membersihkan HTML dari konten berbahaya (XSS) sambil mempertahankan formatting.
     * Digunakan untuk output konten dari CKEditor yang dibuat oleh admin.
     * 
     * @param string|null $html
     * @return string
     */
    function safe_html($html)
    {
        return HtmlHelper::sanitize($html);
    }
}

if (!function_exists('safe_html_strict')) {
    /**
     * Versi lebih ketat untuk konten dari user biasa.
     * 
     * @param string|null $html
     * @return string
     */
    function safe_html_strict($html)
    {
        return HtmlHelper::sanitizeStrict($html);
    }
}
