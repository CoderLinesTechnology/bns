<?php
defined('BNS_INIT') or die('Direct access not allowed.');

/**
 * Editable page blocks.
 *
 * Every editable piece of a public page is declared in includes/blocks-registry.php
 * with a label, a type and a DEFAULT — the wording/photo the site shipped with.
 * The page_blocks table only ever stores OVERRIDES. So:
 *
 *   - A page renders correctly before anyone has touched the admin panel.
 *   - Clearing a block in admin restores the original text, it never blanks the page.
 *   - The DB going down degrades to the shipped copy instead of an empty layout.
 *
 * Types:
 *   text   plain text, escaped on output
 *   rich   HTML from the editor, sanitised on save, echoed raw
 *   image  a path under /assets or /uploads, escaped on output
 */

require_once __DIR__ . '/blocks-registry.php';

/** All override rows, keyed "slug|key". Loaded once per request. */
function block_overrides(): array {
    static $rows = null;
    if ($rows === null) {
        $rows = [];
        try {
            $stmt = get_db()->query("SELECT page_slug, block_key, block_value FROM page_blocks");
            foreach ($stmt->fetchAll() as $r) {
                $rows[$r['page_slug'] . '|' . $r['block_key']] = $r['block_value'];
            }
        } catch (Exception $e) {
            $rows = [];
        }
    }
    return $rows;
}

/** Registry definition for one block, or [] if the key is not declared. */
function block_meta(string $page, string $key): array {
    foreach (block_registry()[$page]['groups'] ?? [] as $fields) {
        if (isset($fields[$key])) return $fields[$key];
    }
    return [];
}

/**
 * Raw stored value: the override row if one exists, else the registry default.
 *
 * An override that is an empty string is honoured — that is how an admin hides
 * an optional item (a spare testimonial, a clause they don't want). The editor
 * deletes the row instead of storing it whenever the value matches the shipped
 * default, so "no row" always means "unchanged from what shipped".
 */
function block_raw(string $page, string $key): string {
    $override = block_overrides()[$page . '|' . $key] ?? null;
    if ($override !== null) return $override;
    return (string)(block_meta($page, $key)['default'] ?? '');
}

/**
 * Output-ready value. Escapes text and image blocks; rich blocks are echoed raw
 * because they were sanitised on the way into the database.
 */
function block(string $page, string $key): string {
    $val  = block_raw($page, $key);
    $type = block_meta($page, $key)['type'] ?? 'text';
    if ($type === 'rich') return $val;
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}

/** Convenience for echoing a block. */
function b(string $page, string $key): void {
    echo block($page, $key);
}

/** True when the block has a usable value (used to hide optional sections). */
function block_has(string $page, string $key): bool {
    return trim(block_raw($page, $key)) !== '';
}

/**
 * Sanitise HTML coming out of the rich text editor.
 *
 * Admins are trusted-ish, but a stored-XSS payload here would execute for every
 * visitor on a public page, so the content is run through a tag/attribute
 * allowlist rather than saved verbatim.
 */
function sanitize_rich_html(string $html): string {
    $html = trim($html);
    if ($html === '') return '';

    $allowed_tags = [
        'p','br','hr','strong','b','em','i','u','s','sub','sup',
        'h2','h3','h4','h5','ul','ol','li','a','img','blockquote',
        'span','div','figure','figcaption','table','thead','tbody','tr','td','th',
    ];
    $allowed_attrs = [
        'a'   => ['href','title','target','rel'],
        'img' => ['src','alt','title','width','height','loading'],
        '*'   => ['class','style'],
    ];

    if (!class_exists('DOMDocument')) {
        // No ext-dom on this host — fall back to a plain tag allowlist.
        return strip_tags($html, '<' . implode('><', $allowed_tags) . '>');
    }

    $doc = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $doc->loadHTML(
        '<?xml encoding="UTF-8"><div id="bns-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($prev);

    $root = $doc->getElementById('bns-root');
    if (!$root) return strip_tags($html, '<' . implode('><', $allowed_tags) . '>');

    // Walk depth-first over a snapshot; the tree is modified during the walk.
    $walk = [];
    $collect = function (DOMNode $node) use (&$collect, &$walk) {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_ELEMENT_NODE) { $walk[] = $child; $collect($child); }
            elseif ($child->nodeType === XML_COMMENT_NODE) { $child->parentNode->removeChild($child); }
        }
    };
    $collect($root);

    // Elements whose text content is code, not copy — drop them whole rather than
    // unwrapping, so "<script>alert(1)</script>" does not leave "alert(1)" behind.
    $drop_whole = ['script','style','iframe','object','embed','noscript','template','svg','math','form'];

    foreach ($walk as $el) {
        if (!$el->parentNode) continue; // already unwrapped with an ancestor
        $tag = strtolower($el->nodeName);

        if (in_array($tag, $drop_whole, true)) {
            $el->parentNode->removeChild($el);
            continue;
        }

        if (!in_array($tag, $allowed_tags, true)) {
            // Keep the text, drop the tag.
            while ($el->firstChild) {
                $el->parentNode->insertBefore($el->firstChild, $el);
            }
            $el->parentNode->removeChild($el);
            continue;
        }

        $ok = array_merge($allowed_attrs['*'], $allowed_attrs[$tag] ?? []);
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->nodeName);
            $val  = $attr->nodeValue;

            if (!in_array($name, $ok, true) || str_starts_with($name, 'on')) {
                $el->removeAttribute($attr->nodeName);
                continue;
            }
            if ($name === 'href' || $name === 'src') {
                $clean = trim(preg_replace('/[\x00-\x20]/', '', $val));
                if (preg_match('#^(javascript|vbscript|data):#i', $clean)
                    && !preg_match('#^data:image/(png|jpe?g|gif|webp|svg\+xml);base64,#i', $clean)) {
                    $el->removeAttribute($attr->nodeName);
                    continue;
                }
            }
            if ($name === 'style' && preg_match('/(expression|javascript:|url\s*\()/i', $val)) {
                $el->removeAttribute($attr->nodeName);
                continue;
            }
            if ($name === 'target' && strtolower($val) === '_blank') {
                $el->setAttribute('rel', 'noopener noreferrer');
            }
        }
    }

    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim($out);
}

/** Normalise an image path submitted from the picker. Returns '' if it looks unsafe. */
function sanitize_block_image(string $path): string {
    $path = trim($path);
    if ($path === '') return '';
    if (preg_match('#^https?://#i', $path)) return $path;
    if (!str_starts_with($path, '/')) $path = '/' . $path;
    if (str_contains($path, '..')) return '';
    if (!preg_match('#^/(assets|uploads)/#', $path)) return '';
    return $path;
}

/** Sanitise a value according to its declared registry type. */
function sanitize_block_value(string $type, string $value): string {
    return match ($type) {
        'rich'  => sanitize_rich_html($value),
        'image' => sanitize_block_image($value),
        default => trim(strip_tags($value)),
    };
}
