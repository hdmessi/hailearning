<?php
defined('SYSPATH') or die('No direct script access.');

/** Lọc HTML từ trình soạn thảo theo danh sách cho phép, không phụ thuộc bộ lọc của TinyMCE. */
class Controller_Helper_BlogContent {
    public static function clean($html) {
        $source = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $source->loadHTML('<?xml encoding="UTF-8"><!doctype html><html><body>' . $html . '</body></html>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $target = new DOMDocument('1.0', 'UTF-8');
        $root = $target->appendChild($target->createElement('div'));
        $body = $source->getElementsByTagName('body')->item(0);
        if ($body) foreach ($body->childNodes as $child) self::copy($child, $root, $target);
        $result = '';
        foreach ($root->childNodes as $child) $result .= $target->saveHTML($child);
        return $result;
    }

    private static function copy($node, $parent, $document) {
        if ($node instanceof DOMText) { $parent->appendChild($document->createTextNode($node->nodeValue)); return; }
        if (!($node instanceof DOMElement)) return;
        $tag = strtolower($node->tagName);
        if (in_array($tag, array('script','style','iframe','object','embed','svg','math','form','input','button','textarea','select','meta','link','base','template'), true)) return;
        $allowed = array('p','br','div','span','strong','b','em','i','u','s','h1','h2','h3','h4','h5','h6','ul','ol','li','blockquote','a','img','figure','figcaption','table','thead','tbody','tfoot','tr','td','th','hr','pre','code','sup','sub');
        $destination = $parent;
        if (in_array($tag, $allowed, true)) {
            $destination = $parent->appendChild($document->createElement($tag));
            foreach (array('title', 'alt') as $name) if ($node->hasAttribute($name)) $destination->setAttribute($name, $node->getAttribute($name));
            $href = $tag === 'a' ? trim($node->getAttribute('href')) : '';
            if (stripos($href, 'tel:') === 0) $href = preg_replace('/\s|%20/', '', $href);
            if ($href !== '' && self::url($href)) {
                $destination->setAttribute('href', $href);
                $destination->setAttribute('rel', 'noopener noreferrer');
                if ($node->getAttribute('target') === '_blank') $destination->setAttribute('target', '_blank');
            }
            if ($tag === 'img') {
                if (!self::url($node->getAttribute('src'), true)) { $parent->removeChild($destination); return; }
                $destination->setAttribute('src', $node->getAttribute('src'));
            }
            foreach (array('width','height','colspan','rowspan') as $name) {
                $value = $node->getAttribute($name);
                if (preg_match('/^[1-9][0-9]{0,3}%?$/D', $value)) $destination->setAttribute($name, $value);
            }
            $styles = array();
            foreach (explode(';', $node->getAttribute('style')) as $declaration) {
                $parts = explode(':', $declaration, 2);
                if (count($parts) !== 2) continue;
                $property = strtolower(trim($parts[0])); $value = strtolower(trim($parts[1]));
                if (($property === 'text-align' && in_array($value, array('left','right','center','justify'), true)) ||
                    (in_array($property, array('color','background-color'), true) && preg_match('/^#[a-f0-9]{3}(?:[a-f0-9]{3})?$/D', $value))) $styles[] = $property . ':' . $value;
            }
            if ($styles) $destination->setAttribute('style', implode(';', $styles));
        }
        foreach ($node->childNodes as $child) self::copy($child, $destination, $document);
    }

    private static function url($value, $image = false) {
        if (!$value || preg_match('/[\x00-\x20\\\\]/', $value)) return false;
        if (preg_match('~^https?://~i', $value)) return filter_var($value, FILTER_VALIDATE_URL) !== false;
        if (substr($value, 0, 1) === '/' && substr($value, 0, 2) !== '//') return true;
        if (!$image && preg_match('~^(?:mailto:[^<>"\']+@[^<>"\']+|tel:[0-9+().-]+)$~iD', $value)) return true;
        return !$image && (substr($value, 0, 1) === '#' || preg_match('~^[a-z0-9_./-]+(?:[?#][^\s]*)?$~iD', $value));
    }
}
