<?php

declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

// Helper pembersih HTML dari rich-text editor agar aman dari XSS saat disimpan dan ditampilkan
class RichTextSanitizer
{
    // Daftar tag HTML formatting yang diizinkan tampil di materi
    /** @var list<string> */
    private const ALLOWED_TAGS = [
        'p',
        'br',
        'b',
        'strong',
        'i',
        'em',
        'u',
        'ul',
        'ol',
        'li',
        'h1',
        'h2',
        'h3',
        'a',
        'div',
    ];

    // Daftar tag berbahaya yang dihapus total beserta isinya
    /** @var list<string> */
    private const BLOCKED_TAGS = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'svg',
        'math',
        'form',
        'input',
        'button',
        'textarea',
    ];

    // Sanitasi string HTML agar hanya menyisakan tag dan tautan yang aman
    public static function sanitize(string $content): string
    {
        $trimmed = trim($content);
        if ($trimmed === '') {
            return '';
        }

        if ($trimmed === strip_tags($trimmed)) {
            return $trimmed;
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorState = libxml_use_internal_errors(true);

        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__rich_root">'
            .$trimmed
            .'</div></body></html>';

        $document->loadHTML('<?xml encoding="UTF-8">'.$wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorState);

        $root = $document->getElementById('__rich_root');
        if (! $root instanceof DOMElement) {
            return e(strip_tags($trimmed));
        }

        self::sanitizeChildren($root, $document);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    // Ubah konten materi menjadi HTML aman (teks biasa otomatis diberi <br>)
    public static function toHtml(string $content): string
    {
        $sanitized = self::sanitize($content);
        if ($sanitized === '') {
            return '';
        }

        if ($sanitized === strip_tags($sanitized)) {
            return nl2br(e($sanitized));
        }

        return $sanitized;
    }

    private static function sanitizeChildren(DOMNode $parent, DOMDocument $document): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                continue;
            }

            if ($child->nodeType === XML_COMMENT_NODE || ! $child instanceof DOMElement) {
                $parent->removeChild($child);

                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::BLOCKED_TAGS, true)) {
                $parent->removeChild($child);

                continue;
            }

            self::sanitizeChildren($child, $document);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild !== null) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);

                continue;
            }

            self::sanitizeAttributes($child, $tag);
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $href = null;
        if ($tag === 'a' && $element->hasAttribute('href')) {
            $href = self::sanitizeUrl($element->getAttribute('href'));
        }

        $attributeNames = [];
        foreach ($element->attributes as $attribute) {
            $attributeNames[] = $attribute->nodeName;
        }

        foreach ($attributeNames as $attributeName) {
            $element->removeAttribute($attributeName);
        }

        if ($tag === 'a' && $href !== null) {
            $element->setAttribute('href', $href);
            $element->setAttribute('target', '_blank');
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function sanitizeUrl(string $url): ?string
    {
        $cleaned = trim(preg_replace('/[\x00-\x20]+/', '', $url) ?? '');
        if ($cleaned === '') {
            return null;
        }

        if (str_starts_with($cleaned, '/') && ! str_starts_with($cleaned, '//')) {
            return $cleaned;
        }

        $scheme = strtolower((string) parse_url($cleaned, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https', 'mailto'], true)) {
            return $cleaned;
        }

        return null;
    }
}
