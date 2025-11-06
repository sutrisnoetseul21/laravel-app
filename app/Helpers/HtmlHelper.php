<?php

namespace App\Helpers;

use Mews\Purifier\Facades\Purifier;

class HtmlHelper
{
    /**
     * Membersihkan HTML dari konten berbahaya (XSS) sambil mempertahankan formatting aman.
     * Digunakan untuk output konten dari CKEditor.
     * 
     * @param string|null $html
     * @return string
     */
    public static function sanitize($html)
    {
        if (empty($html)) {
            return '';
        }

        // Konfigurasi tag dan atribut yang diizinkan
        $config = [
            'HTML.Allowed' => implode(',', [
                // Text formatting
                'p[style]', 'br', 'span[style]', 'strong', 'em', 'u', 's', 'del', 'ins',
                'b', 'i', 'mark', 'small', 'sub', 'sup', 'code', 'pre',
                
                // Headings
                'h1[style]', 'h2[style]', 'h3[style]', 'h4[style]', 'h5[style]', 'h6[style]',
                
                // Lists
                'ul[style]', 'ol[style]', 'li[style]',
                
                // Links (TANPA javascript:)
                'a[href|title|target|rel]',
                
                // Images (dari storage kita)
                'img[src|alt|title|width|height|style]',
                'figure[class|style]', 'figcaption',
                
                // Tables
                'table[class|style|border|cellpadding|cellspacing]',
                'thead', 'tbody', 'tfoot', 'tr', 'th[style]', 'td[style|colspan|rowspan]',
                
                // Blockquote & Divs
                'blockquote[style]', 'div[class|style]',
                
                // Line breaks
                'hr',
            ]),
            
            // Izinkan inline CSS terbatas (untuk CKEditor formatting)
            'CSS.AllowedProperties' => implode(',', [
                'color', 'background-color', 'font-size', 'font-family', 'font-weight',
                'text-align', 'text-decoration', 'margin', 'padding', 'border',
                'width', 'height', 'max-width', 'max-height', 'aspect-ratio',
                'vertical-align', 'list-style-type', 'float', 'clear'
            ]),
            
            // Izinkan semua CSS properties yang aman (solusi error display)
            'CSS.Trusted' => true,
            
            // Keamanan tambahan
            'URI.AllowedSchemes' => 'http,https,mailto', // BLOKIR javascript:, data:, dll
            'Attr.AllowedFrameTargets' => '_blank,_self',
            'AutoFormat.RemoveEmpty' => false, // Jangan hapus tag kosong (untuk <br>, dll)
        ];

        // Bersihkan HTML
        return Purifier::clean($html, $config);
    }

    /**
     * Versi lebih ketat untuk konten dari user biasa (bukan admin).
     * Hanya izinkan formatting dasar tanpa gambar/link.
     * 
     * @param string|null $html
     * @return string
     */
    public static function sanitizeStrict($html)
    {
        if (empty($html)) {
            return '';
        }

        $config = [
            'HTML.Allowed' => 'p,br,strong,em,u,s,ul,ol,li,h1,h2,h3,h4,h5,h6,blockquote,code,pre',
            'AutoFormat.RemoveEmpty' => false,
        ];

        return Purifier::clean($html, $config);
    }
}
