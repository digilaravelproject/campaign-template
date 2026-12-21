<?php

namespace App\Services;

use App\Models\ThemeCustomization;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

class ThemeCustomizerService
{
    public const CUSTOM_SECTION_TYPES = [
        'text' => ['label' => 'Text content', 'icon' => '¶'],
        'hero' => ['label' => 'Hero banner', 'icon' => '▣'],
        'image-text' => ['label' => 'Image + text', 'icon' => '◫'],
        'features' => ['label' => 'Features / services', 'icon' => '✦'],
        'gallery' => ['label' => 'Photo gallery', 'icon' => '▦'],
        'cta' => ['label' => 'Call to action', 'icon' => '→'],
        'testimonial' => ['label' => 'Testimonial', 'icon' => '❝'],
        'contact' => ['label' => 'Contact details', 'icon' => '☎'],
        'spacer' => ['label' => 'Divider / spacer', 'icon' => '↕'],
    ];

    /**
     * Apply saved global (header/footer) and page customizations to rendered HTML.
     */
    public function applyToHtml(
        string $html,
        string $theme,
        ?string $pageSlug,
        bool $isEditor = false,
        ?array $overrideGlobal = null,
        ?array $overridePage = null
    ): string {
        $globalPayload = $overrideGlobal ?? ThemeCustomization::getPayload($theme, 'global');
        $pagePayload = $overridePage ?? ($pageSlug ? ThemeCustomization::getPayload($theme, $pageSlug) : []);

        $hasAnyPayload = !empty($globalPayload) || !empty($pagePayload);
        if (!$hasAnyPayload && !$isEditor) {
            return $html;
        }

        // Mask <script> and <style> blocks so libxml never mangles inline JSON or CSS
        $rawBlocks = [];
        $maskedHtml = preg_replace_callback(
            '/<(script|style)\b[^>]*>.*?<\/\1>/is',
            function (array $m) use (&$rawBlocks): string {
                $token = '<!--TC_RAW_BLOCK_' . count($rawBlocks) . '-->';
                $rawBlocks[$token] = $m[0];
                return $token;
            },
            $html
        ) ?? $html;

        $prevErrors = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');

        // Inject UTF-8 meta so DOMDocument preserves non-ASCII characters cleanly
        $utf8Marker = '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" data-tc-utf8="1">';
        $prepared = preg_replace('/<head\b[^>]*>/i', '$0' . $utf8Marker, $maskedHtml, 1) ?? ($utf8Marker . $maskedHtml);

        $dom->loadHTML($prepared, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($prevErrors);

        // Remove temporary utf8 marker
        foreach (iterator_to_array($dom->getElementsByTagName('meta')) as $meta) {
            if ($meta instanceof DOMElement && $meta->getAttribute('data-tc-utf8') === '1') {
                $meta->parentNode?->removeChild($meta);
            }
        }

        // 1. Tag direct element children inside <main> as builtin page sections
        $mainEl = $dom->getElementsByTagName('main')->item(0);
        $builtinMap = [];
        if ($mainEl instanceof DOMElement && $pageSlug !== null) {
            $idx = 1;
            foreach (iterator_to_array($mainEl->childNodes) as $child) {
                if (!$child instanceof DOMElement) {
                    continue;
                }
                $tag = strtolower($child->tagName);
                if (in_array($tag, ['script', 'style', 'link', 'meta', 'template'], true)) {
                    continue;
                }
                $secId = 'theme-' . $idx;
                $child->setAttribute('data-theme-section-id', $secId);
                $child->setAttribute('data-theme-section-kind', 'builtin');
                if (!$child->hasAttribute('data-theme-section-name')) {
                    $child->setAttribute('data-theme-section-name', $this->inferSectionName($child, 'Section ' . $idx));
                }
                $builtinMap[$secId] = $child;
                $idx++;
            }
        }

        // 2. Apply Global Header & Footer customizations
        if (!empty($globalPayload['theme-header']) && is_array($globalPayload['theme-header'])) {
            $headerRoots = $this->findElementsBySectionId($dom, 'theme-header');
            if (!empty($headerRoots)) {
                $this->applySectionPatch($dom, $headerRoots, $globalPayload['theme-header'], $isEditor);
            }
        }

        if (!empty($globalPayload['theme-footer']) && is_array($globalPayload['theme-footer'])) {
            $footerRoots = $this->findElementsBySectionId($dom, 'theme-footer');
            if (!empty($footerRoots)) {
                $this->applySectionPatch($dom, $footerRoots, $globalPayload['theme-footer'], $isEditor);
            }
        }

        // 3. Apply Page Section ordering, edits, duplicates, deletions, and custom sections
        $needsCustomCss = $isEditor;
        if ($mainEl instanceof DOMElement && $pageSlug !== null && !empty($pagePayload)) {
            $savedSections = is_array($pagePayload['sections'] ?? null) ? $pagePayload['sections'] : [];
            $savedOrder = is_array($pagePayload['order'] ?? null) ? $pagePayload['order'] : array_keys($builtinMap);

            // Append any newly discovered builtin sections not present in savedOrder
            foreach (array_keys($builtinMap) as $bId) {
                if (!in_array($bId, $savedOrder, true)) {
                    $savedOrder[] = $bId;
                }
            }

            // Detach all tagged builtin nodes from <main> so we can re-insert in order
            $resolvedNodes = $builtinMap;
            foreach ($builtinMap as $bNode) {
                $mainEl->removeChild($bNode);
            }

            foreach ($savedOrder as $secId) {
                $cfg = $savedSections[$secId] ?? null;
                $kind = $cfg['kind'] ?? (isset($builtinMap[$secId]) ? 'builtin' : null);

                if ($kind === 'builtin') {
                    $node = $builtinMap[$secId] ?? null;
                    if (!$node instanceof DOMElement) {
                        continue;
                    }
                    if (!empty($cfg['deleted'])) {
                        continue;
                    }
                    $mainEl->appendChild($node);
                    if (is_array($cfg)) {
                        if (!empty($cfg['added_photos'])) {
                            $needsCustomCss = true;
                        }
                        $this->applySectionPatch($dom, [$node], $cfg, $isEditor);
                    }
                    $resolvedNodes[$secId] = $node;
                } elseif ($kind === 'duplicate' && is_array($cfg)) {
                    if (!empty($cfg['deleted'])) {
                        continue;
                    }
                    $sourceId = (string) ($cfg['source_id'] ?? '');
                    $sourceNode = $resolvedNodes[$sourceId] ?? $builtinMap[$sourceId] ?? null;
                    if (!$sourceNode instanceof DOMElement) {
                        continue;
                    }
                    $clone = $sourceNode->cloneNode(true);
                    if ($clone instanceof DOMElement) {
                        $clone->setAttribute('data-theme-section-id', $secId);
                        $clone->setAttribute('data-theme-section-kind', 'duplicate');
                        $clone->setAttribute('data-theme-source-id', $sourceId);
                        if (!empty($cfg['name'])) {
                            $clone->setAttribute('data-theme-section-name', (string) $cfg['name']);
                        }
                        $mainEl->appendChild($clone);
                        if (!empty($cfg['added_photos'])) {
                            $needsCustomCss = true;
                        }
                        $this->applySectionPatch($dom, [$clone], $cfg, $isEditor);
                        $resolvedNodes[$secId] = $clone;
                    }
                } elseif ($kind === 'custom' && is_array($cfg)) {
                    if (!empty($cfg['deleted'])) {
                        continue;
                    }
                    $type = (string) ($cfg['type'] ?? 'text');
                    $name = (string) ($cfg['name'] ?? (self::CUSTOM_SECTION_TYPES[$type]['label'] ?? 'Custom Section'));
                    $node = $this->createCustomSectionElement($dom, $type, $secId, $name, $theme);
                    if ($node instanceof DOMElement) {
                        $needsCustomCss = true;
                        $mainEl->appendChild($node);
                        $this->applySectionPatch($dom, [$node], $cfg, $isEditor);
                        $resolvedNodes[$secId] = $node;
                    }
                }
            }
        }

        // 4. Inject scoped styles for custom sections / added photos / editor highlights
        if ($needsCustomCss) {
            $headEl = $dom->getElementsByTagName('head')->item(0);
            if ($headEl instanceof DOMElement) {
                $styleEl = $dom->createElement('style');
                $styleEl->setAttribute('id', 'tc-injected-styles');
                $styleEl->appendChild($dom->createTextNode($this->injectedCss($isEditor)));
                $headEl->appendChild($styleEl);
            }
        }

        $output = $dom->saveHTML() ?: $maskedHtml;

        // Ensure single clean <!doctype html>
        if (!str_starts_with(ltrim($output), '<!')) {
            $output = "<!doctype html>\n" . $output;
        }

        // Restore raw <script> and <style> blocks
        if (!empty($rawBlocks)) {
            $output = strtr($output, $rawBlocks);
        }

        return $output;
    }

    /**
     * Render a custom section template HTML snippet (used by both PHP and editor JS).
     */
    public static function customSectionTemplateHtml(string $type, string $id, string $name, string $theme = 'veena-new'): string
    {
        $safeId = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
        $safeName = htmlspecialchars($name ?: (self::CUSTOM_SECTION_TYPES[$type]['label'] ?? 'Custom Section'), ENT_QUOTES, 'UTF-8');
        $safeType = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');
        $sampleImg = self::sampleImageForTheme($theme);
        $sampleImgEsc = htmlspecialchars($sampleImg, ENT_QUOTES, 'UTF-8');

        $inner = match ($type) {
            'hero' => <<<HTML
                <div class="tc-sec-inner tc-hero-box">
                    <img src="{$sampleImgEsc}" alt="{$safeName}" class="tc-hero-bg">
                    <div class="tc-hero-scrim"></div>
                    <div class="tc-hero-content">
                        <span class="tc-eyebrow">FEATURED COLLECTION</span>
                        <h2 class="tc-title">{$safeName}</h2>
                        <p class="tc-desc">Discover thoughtfully crafted essentials designed to elevate your everyday style.</p>
                        <a href="#" class="tc-btn tc-btn-light">Explore Collection</a>
                    </div>
                </div>
            HTML,
            'image-text' => <<<HTML
                <div class="tc-sec-inner tc-split-grid">
                    <div class="tc-split-media">
                        <img src="{$sampleImgEsc}" alt="{$safeName}">
                    </div>
                    <div class="tc-split-body">
                        <span class="tc-eyebrow">CURATED STORY</span>
                        <h2 class="tc-title">{$safeName}</h2>
                        <p class="tc-desc">Pair your headline and editorial story with a crisp photograph to highlight craftsmanship, materials, or a featured release.</p>
                        <a href="#" class="tc-btn tc-btn-dark">Learn More</a>
                    </div>
                </div>
            HTML,
            'features' => <<<HTML
                <div class="tc-sec-inner">
                    <div class="tc-center-head">
                        <span class="tc-eyebrow">WHY CHOOSE US</span>
                        <h2 class="tc-title">{$safeName}</h2>
                    </div>
                    <div class="tc-grid-3">
                        <div class="tc-card">
                            <h3>Crafted Quality</h3>
                            <p>Premium materials selected for comfort, durability, and timeless appeal.</p>
                        </div>
                        <div class="tc-card">
                            <h3>Express Dispatch</h3>
                            <p>Carefully packaged orders shipped swiftly with live tracking updates.</p>
                        </div>
                        <div class="tc-card">
                            <h3>Dedicated Support</h3>
                            <p>Personal guidance from our styling and customer care specialists.</p>
                        </div>
                    </div>
                </div>
            HTML,
            'gallery' => <<<HTML
                <div class="tc-sec-inner">
                    <div class="tc-center-head">
                        <h2 class="tc-title">{$safeName}</h2>
                        <p class="tc-desc">Curated visual highlights from our latest lookbook.</p>
                    </div>
                    <div class="tc-gallery-grid tc-grid-3">
                        <div class="tc-gallery-item"><img src="{$sampleImgEsc}" alt="{$safeName} 1"></div>
                        <div class="tc-gallery-item"><img src="{$sampleImgEsc}" alt="{$safeName} 2"></div>
                        <div class="tc-gallery-item"><img src="{$sampleImgEsc}" alt="{$safeName} 3"></div>
                    </div>
                </div>
            HTML,
            'cta' => <<<HTML
                <div class="tc-sec-inner tc-cta-band">
                    <div class="tc-cta-copy">
                        <span class="tc-eyebrow">LIMITED EDITION</span>
                        <h2 class="tc-title">{$safeName}</h2>
                        <p class="tc-desc">Step into our newest seasonal capsule and enjoy complimentary shipping on qualifying orders.</p>
                    </div>
                    <div class="tc-cta-actions">
                        <a href="#" class="tc-btn tc-btn-dark">Shop Now</a>
                    </div>
                </div>
            HTML,
            'testimonial' => <<<HTML
                <div class="tc-sec-inner tc-testimonial-box">
                    <span class="tc-eyebrow">CLIENT STORY</span>
                    <blockquote class="tc-quote">“The attention to detail, fabric drape, and finish exceeded every expectation. It has quickly become my go-to piece.”</blockquote>
                    <div class="tc-author">
                        <img src="{$sampleImgEsc}" alt="Customer" class="tc-author-img">
                        <div>
                            <strong class="tc-author-name">Ananya Sharma</strong>
                            <span class="tc-author-role">Verified Customer</span>
                        </div>
                    </div>
                </div>
            HTML,
            'contact' => <<<HTML
                <div class="tc-sec-inner">
                    <div class="tc-center-head">
                        <span class="tc-eyebrow">GET IN TOUCH</span>
                        <h2 class="tc-title">{$safeName}</h2>
                    </div>
                    <div class="tc-grid-3">
                        <div class="tc-card">
                            <h3>Call Us</h3>
                            <p>+91 98765 43210</p>
                            <a href="tel:+919876543210" class="tc-link">Call now</a>
                        </div>
                        <div class="tc-card">
                            <h3>Email</h3>
                            <p>care@example.com</p>
                            <a href="mailto:care@example.com" class="tc-link">Send email</a>
                        </div>
                        <div class="tc-card">
                            <h3>Visit Studio</h3>
                            <p>Mon–Sat, 10am to 7pm</p>
                            <a href="#" class="tc-link">View location</a>
                        </div>
                    </div>
                </div>
            HTML,
            'spacer' => <<<HTML
                <div class="tc-sec-inner tc-spacer-box">
                    <hr class="tc-divider">
                </div>
            HTML,
            default => <<<HTML
                <div class="tc-sec-inner tc-text-box">
                    <span class="tc-eyebrow">EDITORIAL NOTE</span>
                    <h2 class="tc-title">{$safeName}</h2>
                    <p class="tc-desc">Share your brand story, highlight seasonal details, or introduce a collection with clear, readable typography.</p>
                    <a href="#" class="tc-btn tc-btn-dark">Discover More</a>
                </div>
            HTML,
        };

        return "<section class=\"tc-custom-section tc-custom-section--{$safeType}\" data-theme-section-id=\"{$safeId}\" data-theme-section-kind=\"custom\" data-theme-section-type=\"{$safeType}\" data-theme-section-name=\"{$safeName}\">{$inner}</section>";
    }

    public static function sampleImageForTheme(string $theme): string
    {
        return match ($theme) {
            'hyper' => asset('hyper-assets/hero-spoke-sofa.webp'),
            'minimal' => asset('assets/minimal/images/Rectangle_150897.png'),
            'precious' => asset('precious-assets/files/Image_1.jpg'),
            default => asset('veena-new-assets/images/b5913d4d_product_banner.jpg'),
        };
    }

    protected function createCustomSectionElement(DOMDocument $dom, string $type, string $id, string $name, string $theme): ?DOMElement
    {
        $snippet = self::customSectionTemplateHtml($type, $id, $name, $theme);
        $tmp = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $tmp->loadHTML('<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>' . $snippet . '</body></html>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $sec = $tmp->getElementsByTagName('section')->item(0);
        if (!$sec instanceof DOMElement) {
            return null;
        }

        $imported = $dom->importNode($sec, true);
        return $imported instanceof DOMElement ? $imported : null;
    }

    /**
     * @return array<int, DOMElement>
     */
    protected function findElementsBySectionId(DOMDocument $dom, string $sectionId): array
    {
        $xpath = new \DOMXPath($dom);
        $nodes = $xpath->query(sprintf('//*[@data-theme-section-id="%s"]', $sectionId));
        $out = [];
        if ($nodes) {
            foreach ($nodes as $n) {
                if ($n instanceof DOMElement) {
                    $out[] = $n;
                }
            }
        }
        return $out;
    }

    /**
     * Apply text, link, photo, added-photo, and visibility patches to a section's root elements.
     *
     * @param array<int, DOMElement> $roots
     */
    protected function applySectionPatch(DOMDocument $dom, array $roots, array $cfg, bool $isEditor): void
    {
        if (array_key_exists('visible', $cfg) && $cfg['visible'] === false) {
            foreach ($roots as $root) {
                $root->setAttribute('data-theme-hidden', '1');
                $existingStyle = trim($root->getAttribute('style'));
                $root->setAttribute('style', ($existingStyle !== '' ? rtrim($existingStyle, ';') . ';' : '') . 'display:none !important;');
            }
        }

        // Texts
        if (!empty($cfg['texts']) && is_array($cfg['texts'])) {
            $textNodes = $this->collectEditableTextNodes($roots);
            foreach ($cfg['texts'] as $idx => $newVal) {
                $i = (int) $idx;
                if (isset($textNodes[$i]) && is_string($newVal)) {
                    $textNodes[$i]->nodeValue = $newVal;
                }
            }
        }

        // Links
        if (!empty($cfg['links']) && is_array($cfg['links'])) {
            $linkNodes = $this->collectEditableLinks($roots);
            foreach ($cfg['links'] as $idx => $linkPatch) {
                $i = (int) $idx;
                if (!isset($linkNodes[$i]) || !is_array($linkPatch)) {
                    continue;
                }
                $a = $linkNodes[$i];
                if (isset($linkPatch['url']) && is_string($linkPatch['url'])) {
                    $a->setAttribute('href', $linkPatch['url']);
                }
                if (array_key_exists('label', $linkPatch) && is_string($linkPatch['label'])) {
                    $this->updateLinkLabel($a, $linkPatch['label']);
                }
            }
        }

        // Photos
        if (!empty($cfg['photos']) && is_array($cfg['photos'])) {
            $imgNodes = $this->collectEditableImages($roots);
            foreach ($cfg['photos'] as $idx => $photoPatch) {
                $i = (int) $idx;
                if (!isset($imgNodes[$i]) || !is_array($photoPatch)) {
                    continue;
                }
                $img = $imgNodes[$i];
                if (!empty($photoPatch['removed'])) {
                    $existingStyle = trim($img->getAttribute('style'));
                    $img->setAttribute('style', ($existingStyle !== '' ? rtrim($existingStyle, ';') . ';' : '') . 'display:none !important;');
                    $img->setAttribute('data-tc-removed', '1');
                    continue;
                }
                if (!empty($photoPatch['src']) && is_string($photoPatch['src'])) {
                    $newSrc = $photoPatch['src'];
                    $img->setAttribute('src', $newSrc);
                    $img->removeAttribute('srcset');
                    $img->removeAttribute('data-src');
                    $img->setAttribute('loading', 'eager');

                    // Keep <picture><source> in sync when an image inside <picture> is replaced
                    $parent = $img->parentNode;
                    if ($parent instanceof DOMElement && strtolower($parent->tagName) === 'picture') {
                        foreach (iterator_to_array($parent->childNodes) as $sib) {
                            if ($sib instanceof DOMElement && strtolower($sib->tagName) === 'source') {
                                $sib->setAttribute('srcset', $newSrc);
                            }
                        }
                    }
                }
                if (isset($photoPatch['alt']) && is_string($photoPatch['alt'])) {
                    $img->setAttribute('alt', $photoPatch['alt']);
                }
            }
        }

        // Added photos
        if (!empty($cfg['added_photos']) && is_array($cfg['added_photos'])) {
            $primary = $roots[0] ?? null;
            if ($primary instanceof DOMElement) {
                $target = $this->findFirstDescendantByClass($primary, 'tc-gallery-grid')
                    ?? $this->findFirstDescendantByClass($primary, 'tc-added-photos');

                if (!$target instanceof DOMElement) {
                    $container = $this->findFirstDescendantByClasses($primary, ['page-width', 'hyper-container', 'container', 'pr-container', 'tc-sec-inner']) ?? $primary;
                    $target = $dom->createElement('div');
                    $target->setAttribute('class', 'tc-added-photos');
                    $container->appendChild($target);
                }

                foreach ($cfg['added_photos'] as $ap) {
                    $src = is_array($ap) ? ($ap['src'] ?? '') : (is_string($ap) ? $ap : '');
                    $alt = is_array($ap) ? ($ap['alt'] ?? 'Added photo') : 'Added photo';
                    if (!$src) {
                        continue;
                    }
                    $wrap = $dom->createElement('div');
                    $wrap->setAttribute('class', 'tc-added-photo-item');
                    $newImg = $dom->createElement('img');
                    $newImg->setAttribute('class', 'tc-added-photo');
                    $newImg->setAttribute('src', $src);
                    $newImg->setAttribute('alt', $alt);
                    $newImg->setAttribute('loading', 'lazy');
                    $wrap->appendChild($newImg);
                    $target->appendChild($wrap);
                }
            }
        }
    }

    /**
     * Collect editable text nodes in deterministic document order.
     * Must match the client-side JS walker identically.
     *
     * @param array<int, DOMElement> $roots
     * @return array<int, DOMText>
     */
    protected function collectEditableTextNodes(array $roots): array
    {
        $out = [];
        foreach ($roots as $root) {
            $this->walkTextNodes($root, $out);
        }
        return $out;
    }

    /**
     * @param array<int, DOMText> $out
     */
    protected function walkTextNodes(DOMNode $node, array &$out): void
    {
        if ($node instanceof DOMElement) {
            $tag = strtolower($node->tagName);
            if (in_array($tag, ['script', 'style', 'svg', 'noscript', 'textarea', 'select', 'option', 'a'], true)) {
                return;
            }
            if ($node->getAttribute('aria-hidden') === 'true') {
                return;
            }
            $cls = ' ' . $node->getAttribute('class') . ' ';
            foreach (['visually-hidden', 'sr-only', 'vn-acc-icon', 'hs_pin_dot', 'pr-faq-plus'] as $skipCls) {
                if (str_contains($cls, ' ' . $skipCls . ' ')) {
                    return;
                }
            }
        }

        if ($node instanceof DOMText) {
            $trimmed = trim($node->nodeValue ?? '');
            if ($trimmed !== '' && !in_array($trimmed, ['‹', '›', '«', '»', '×', '−', '+'], true)) {
                $out[] = $node;
            }
            return;
        }

        foreach ($node->childNodes as $child) {
            $this->walkTextNodes($child, $out);
        }
    }

    /**
     * @param array<int, DOMElement> $roots
     * @return array<int, DOMElement>
     */
    protected function collectEditableLinks(array $roots): array
    {
        $out = [];
        foreach ($roots as $root) {
            $this->walkLinks($root, $out);
        }
        return $out;
    }

    /**
     * @param array<int, DOMElement> $out
     */
    protected function walkLinks(DOMNode $node, array &$out): void
    {
        if (!$node instanceof DOMElement) {
            return;
        }
        $tag = strtolower($node->tagName);
        if (in_array($tag, ['script', 'style', 'svg', 'noscript'], true)) {
            return;
        }
        if ($node->getAttribute('aria-hidden') === 'true') {
            return;
        }
        $cls = ' ' . $node->getAttribute('class') . ' ';
        if (str_contains($cls, ' visually-hidden ') || str_contains($cls, ' skip-to-content-link ') || str_contains($cls, ' hyper-skip-link ') || str_contains($cls, ' pr-skip-link ')) {
            return;
        }

        if ($tag === 'a') {
            $out[] = $node;
            return;
        }

        foreach ($node->childNodes as $child) {
            $this->walkLinks($child, $out);
        }
    }

    protected function updateLinkLabel(DOMElement $a, string $newLabel): void
    {
        $textNodes = [];
        $this->collectLinkTextNodes($a, $textNodes);
        if (!empty($textNodes)) {
            $textNodes[0]->nodeValue = $newLabel;
            for ($i = 1; $i < count($textNodes); $i++) {
                $textNodes[$i]->nodeValue = '';
            }
        } elseif ($newLabel !== '') {
            // Only append text if the anchor has no img/svg child-only layout
            $hasMedia = $a->getElementsByTagName('img')->length > 0 || $a->getElementsByTagName('svg')->length > 0;
            if (!$hasMedia) {
                $a->appendChild($a->ownerDocument->createTextNode($newLabel));
            }
        }
    }

    /**
     * @param array<int, DOMText> $out
     */
    protected function collectLinkTextNodes(DOMNode $node, array &$out): void
    {
        if ($node instanceof DOMElement) {
            $tag = strtolower($node->tagName);
            if (in_array($tag, ['script', 'style', 'svg'], true) || $node->getAttribute('aria-hidden') === 'true') {
                return;
            }
        }
        if ($node instanceof DOMText) {
            if (trim($node->nodeValue ?? '') !== '') {
                $out[] = $node;
            }
            return;
        }
        foreach ($node->childNodes as $child) {
            $this->collectLinkTextNodes($child, $out);
        }
    }

    /**
     * @param array<int, DOMElement> $roots
     * @return array<int, DOMElement>
     */
    protected function collectEditableImages(array $roots): array
    {
        $out = [];
        foreach ($roots as $root) {
            $this->walkImages($root, $out);
        }
        return $out;
    }

    /**
     * @param array<int, DOMElement> $out
     */
    protected function walkImages(DOMNode $node, array &$out): void
    {
        if (!$node instanceof DOMElement) {
            return;
        }
        $tag = strtolower($node->tagName);
        if (in_array($tag, ['script', 'style', 'svg', 'noscript'], true) || $node->getAttribute('aria-hidden') === 'true') {
            return;
        }
        $cls = ' ' . $node->getAttribute('class') . ' ';
        if (str_contains($cls, ' tc-added-photo ') || str_contains($cls, ' tc-added-photos ')) {
            return;
        }
        if ($tag === 'img') {
            $out[] = $node;
            return;
        }
        foreach ($node->childNodes as $child) {
            $this->walkImages($child, $out);
        }
    }

    protected function findFirstDescendantByClass(DOMElement $root, string $class): ?DOMElement
    {
        foreach ($root->getElementsByTagName('*') as $el) {
            if ($el instanceof DOMElement && str_contains(' ' . $el->getAttribute('class') . ' ', ' ' . $class . ' ')) {
                return $el;
            }
        }
        return null;
    }

    /**
     * @param array<int, string> $classes
     */
    protected function findFirstDescendantByClasses(DOMElement $root, array $classes): ?DOMElement
    {
        foreach ($classes as $cls) {
            $found = $this->findFirstDescendantByClass($root, $cls);
            if ($found) {
                return $found;
            }
        }
        return null;
    }

    protected function inferSectionName(DOMElement $section, string $fallback): string
    {
        foreach (['h1', 'h2', 'h3', 'h4'] as $tag) {
            $el = $section->getElementsByTagName($tag)->item(0);
            if ($el instanceof DOMElement) {
                $txt = trim(preg_replace('/\s+/', ' ', $el->textContent ?? '') ?? '');
                if ($txt !== '') {
                    return mb_strimwidth($txt, 0, 42, '...');
                }
            }
        }

        $aria = trim($section->getAttribute('aria-label'));
        if ($aria !== '') {
            return mb_strimwidth($aria, 0, 42, '...');
        }

        $txt = trim(preg_replace('/\s+/', ' ', $section->textContent ?? '') ?? '');
        if ($txt !== '') {
            return mb_strimwidth($txt, 0, 42, '...');
        }

        return $fallback;
    }

    protected function injectedCss(bool $isEditor): string
    {
        $base = <<<'CSS'
.tc-custom-section {
    padding: 48px 20px;
    width: 100%;
    box-sizing: border-box;
    font-family: inherit;
    color: inherit;
}
.tc-custom-section--spacer {
    padding: 20px;
}
.tc-sec-inner {
    max-width: 1280px;
    margin: 0 auto;
    width: 100%;
}
.tc-eyebrow {
    display: inline-block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    opacity: 0.72;
    margin-bottom: 10px;
}
.tc-title {
    font-size: clamp(24px, 3vw, 38px);
    line-height: 1.18;
    font-weight: 700;
    margin: 0 0 14px;
}
.tc-desc {
    font-size: 15px;
    line-height: 1.65;
    opacity: 0.85;
    margin: 0 0 22px;
    max-width: 640px;
}
.tc-text-box {
    text-align: center;
    padding: 24px 0;
}
.tc-text-box .tc-desc {
    margin-left: auto;
    margin-right: auto;
}
.tc-center-head {
    text-align: center;
    margin-bottom: 30px;
}
.tc-center-head .tc-desc {
    margin-left: auto;
    margin-right: auto;
    margin-bottom: 0;
}
.tc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 26px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    text-decoration: none;
    transition: opacity 0.2s ease;
}
.tc-btn:hover { opacity: 0.86; }
.tc-btn-dark { background: #18181b; color: #ffffff; }
.tc-btn-light { background: #ffffff; color: #18181b; }
.tc-hero-box {
    position: relative;
    min-height: 420px;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    align-items: center;
    padding: 48px 40px;
    color: #ffffff;
}
.tc-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.tc-hero-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(0,0,0,0.68) 0%, rgba(0,0,0,0.28) 100%);
}
.tc-hero-content {
    position: relative;
    z-index: 2;
    max-width: 560px;
}
.tc-split-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 36px;
    align-items: center;
}
.tc-split-media img {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    border-radius: 10px;
    display: block;
}
.tc-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}
.tc-card {
    background: rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.08);
    border-radius: 10px;
    padding: 24px;
}
.tc-card h3 { font-size: 18px; font-weight: 600; margin: 0 0 8px; }
.tc-card p { font-size: 14px; line-height: 1.6; opacity: 0.8; margin: 0 0 10px; }
.tc-link { font-size: 13px; font-weight: 600; text-decoration: underline; color: inherit; }
.tc-gallery-item img, .tc-added-photo {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    border-radius: 10px;
    display: block;
}
.tc-added-photos {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 16px;
    margin-top: 24px;
}
.tc-cta-band {
    background: rgba(0,0,0,0.04);
    border: 1px solid rgba(0,0,0,0.08);
    border-radius: 12px;
    padding: 36px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
}
.tc-cta-band .tc-desc { margin-bottom: 0; }
.tc-testimonial-box {
    max-width: 780px;
    text-align: center;
    padding: 28px;
    border-radius: 12px;
    background: rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.08);
}
.tc-quote { font-size: clamp(18px, 2vw, 24px); line-height: 1.5; margin: 0 0 22px; font-style: italic; }
.tc-author { display: inline-flex; align-items: center; gap: 12px; text-align: left; }
.tc-author-img { width: 48px; height: 48px; border-radius: 999px; object-fit: cover; }
.tc-author-name { display: block; font-size: 15px; }
.tc-author-role { display: block; font-size: 13px; opacity: 0.7; }
.tc-divider { border: 0; border-top: 1px solid rgba(0,0,0,0.14); margin: 0; }
@media (max-width: 768px) {
    .tc-split-grid, .tc-grid-3 { grid-template-columns: 1fr; }
    .tc-hero-box { min-height: 320px; padding: 32px 22px; }
}
CSS;

        if (!$isEditor) {
            return $base;
        }

        return $base . <<<'CSS'

/* Editor Preview Overrides: keep scroll-reveal blocks visible even when JS is sandboxed */
.h-reveal, .pr-scroll-trigger, .ost_reveal, .reveal, .reveal.is-pending {
    opacity: 1 !important;
    transform: none !important;
    animation: none !important;
}
[data-theme-section-id] {
    position: relative;
    cursor: pointer;
    transition: outline 0.15s ease;
}
[data-theme-section-id]:hover {
    outline: 2px dashed rgba(212, 161, 62, 0.85) !important;
    outline-offset: -2px;
}
[data-theme-section-id].tc-editor-selected {
    outline: 3px solid #D4A13E !important;
    outline-offset: -3px;
}
CSS;
    }
}
