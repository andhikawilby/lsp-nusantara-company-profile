<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Whitelist-based HTML sanitizer for admin-authored rich text (e.g. news body).
 *
 * Drops disallowed tags, strips event-handler and style attributes, blocks
 * non-http(s)/mailto/tel/relative URLs in href/src, and normalizes
 * target="_blank" anchors with rel="noopener noreferrer".
 */
class HtmlSanitizer
{
    /** Tags whose content is preserved; everything else has its tag stripped. */
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr',
        'h2', 'h3', 'h4',
        'strong', 'b', 'em', 'i', 'u',
        'ul', 'ol', 'li',
        'blockquote',
        'a',
        'figure', 'figcaption', 'img',
        'code', 'pre',
        'sub', 'sup',
        'span',
    ];

    /** Tags removed entirely (subtree dropped — they may carry executable content). */
    private const DROP_SUBTREE = [
        'script', 'style', 'iframe', 'object', 'embed', 'applet',
        'link', 'meta', 'base',
        'form', 'input', 'button', 'select', 'textarea', 'option',
        'svg', 'math',
    ];

    /** Per-tag attribute whitelist. */
    private const ALLOWED_ATTRS = [
        'a'    => ['href', 'title', 'target', 'rel'],
        'img'  => ['src', 'alt', 'title', 'width', 'height', 'loading'],
        'figure'     => ['title'],
        'figcaption' => [],
    ];

    /** Allowed URL schemes for href/src. Empty scheme = relative URL (allowed). */
    private const ALLOWED_SCHEMES = ['http', 'https', 'mailto', 'tel', ''];

    public static function clean(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        $previousErrors = libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0', 'UTF-8');
        // UTF-8 hint + wrapper so DOMDocument doesn't mangle multibyte chars and
        // doesn't auto-add <html><body>.
        $wrapped = '<?xml encoding="UTF-8"?><div id="__sanitize_root__">' . $html . '</div>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $root = (new DOMXPath($dom))->query('//div[@id="__sanitize_root__"]')->item(0);

        if ($root instanceof DOMElement) {
            self::sanitizeNode($root);
        }

        $output = '';
        if ($root) {
            foreach ($root->childNodes as $child) {
                $output .= $dom->saveHTML($child);
            }
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        return trim($output);
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        // Iterate over a snapshot — we mutate children during the loop.
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                continue; // Text/comment/etc — comments are dropped below.
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, self::DROP_SUBTREE, true)) {
                $child->parentNode?->removeChild($child);
                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unknown tag: lift its children into the parent, drop the tag itself.
                self::sanitizeNode($child);
                self::unwrap($child);
                continue;
            }

            self::filterAttributes($child, $tag);
            self::sanitizeNode($child);
        }

        // Drop comment nodes (may contain conditional-comment IE script tricks).
        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $child->parentNode?->removeChild($child);
            }
        }
    }

    private static function filterAttributes(DOMElement $el, string $tag): void
    {
        $allowed = self::ALLOWED_ATTRS[$tag] ?? [];

        $attrNames = [];
        foreach ($el->attributes as $attr) {
            $attrNames[] = $attr->nodeName;
        }

        foreach ($attrNames as $name) {
            $lower = strtolower($name);

            if (! in_array($lower, $allowed, true)) {
                $el->removeAttribute($name);
                continue;
            }

            if ($lower === 'href' || $lower === 'src') {
                $value = trim((string) $el->getAttribute($name));
                if (! self::isSafeUrl($value)) {
                    $el->removeAttribute($name);
                }
            }
        }

        if ($tag === 'a' && strtolower((string) $el->getAttribute('target')) === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }
        // Anchors and explicit relative paths are fine.
        if ($url[0] === '#' || $url[0] === '/') {
            return true;
        }
        // Strip control chars that browsers ignore when resolving the scheme
        // (e.g. "java\tscript:" still executes in some parsers).
        $stripped = preg_replace('/[\x00-\x1F\x7F]/', '', $url);
        if (! preg_match('#^([a-z][a-z0-9+\-.]*):#i', $stripped, $m)) {
            return true; // No scheme → relative URL.
        }
        return in_array(strtolower($m[1]), self::ALLOWED_SCHEMES, true);
    }

    private static function unwrap(DOMElement $el): void
    {
        $parent = $el->parentNode;
        if (! $parent) {
            return;
        }
        while ($el->firstChild) {
            $parent->insertBefore($el->firstChild, $el);
        }
        $parent->removeChild($el);
    }
}
