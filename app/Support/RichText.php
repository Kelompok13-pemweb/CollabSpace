<?php

namespace App\Support;

use DOMDocument;
use DOMNode;
use DOMText;

class RichText
{
    private const ALLOWED_TAGS = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'blockquote', 'h2', 'h3'];

    private const DROP_CONTENT_TAGS = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template'];

    public static function sanitize(?string $html): string
    {
        if (! $html) {
            return '';
        }

        // Accept content saved by older forms that escaped editor markup.
        // The decoded value still passes through the strict allow-list below.
        $html = self::decodeEntities($html);

        $previous = libxml_use_internal_errors(true);
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML('<?xml encoding="UTF-8"><div id="rich-text-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('rich-text-root');
        if (! $root) {
            return '';
        }

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= self::renderNode($child);
        }

        return $output;
    }

    public static function plainLength(?string $html): int
    {
        return mb_strlen(trim(self::plainText($html)));
    }

    public static function plainText(?string $html): string
    {
        return trim(strip_tags(self::decodeEntities((string) $html)));
    }

    private static function decodeEntities(string $value): string
    {
        for ($i = 0; $i < 3; $i++) {
            $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $value) {
                break;
            }
            $value = $decoded;
        }

        return $value;
    }

    private static function renderNode(DOMNode $node): string
    {
        if ($node instanceof DOMText) {
            return e($node->nodeValue ?? '');
        }

        $tag = strtolower($node->nodeName);
        if (in_array($tag, self::DROP_CONTENT_TAGS, true)) {
            return '';
        }

        $children = '';
        foreach ($node->childNodes ?? [] as $child) {
            $children .= self::renderNode($child);
        }

        if (! in_array($tag, self::ALLOWED_TAGS, true)) {
            return $children;
        }
        if ($tag === 'br') {
            return '<br>';
        }

        return '<'.$tag.'>'.$children.'</'.$tag.'>';
    }
}
