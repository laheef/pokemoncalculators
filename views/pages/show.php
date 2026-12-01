<?php
/**
 * Frontend Single Page View
 * Pokemon Calculator Hub Custom CMS
 */

$slug = $page['slug'] ?? '';
$template = $page['page_width_template'] ?? 'boxed';
$customWidth = intval($page['custom_width'] ?? 1080);

$maxWidth = '1040px';
if ($template === 'custom') {
    $maxWidth = "{$customWidth}px";
} elseif ($template === 'full') {
    $maxWidth = '1280px';
}

$contactSuccess = $_SESSION['contact_success'] ?? null;
$contactError = $_SESSION['contact_error'] ?? null;
unset($_SESSION['contact_success'], $_SESSION['contact_error']);

// Badge label
$badgeLabel = $page['category_name'] ?? '';
if (empty($badgeLabel)) {
    if (in_array($slug, ['about', 'about-us'])) {
        $badgeLabel = 'Our Mission & Story';
    } elseif (in_array($slug, ['contact', 'contact-us'])) {
        $badgeLabel = 'Get In Touch';
    } elseif (in_array($slug, ['privacy-policy', 'cookie-policy', 'terms-and-conditions'])) {
        $badgeLabel = 'Legal & Compliance';
    } else {
        $badgeLabel = 'Information';
    }
}
?>

<div class="pkm-static-page-root">
    
    <!-- Hero Header Banner -->
    <section class="pkm-page-hero" style="background: linear-gradient(135deg, #0D9488 0%, #134E4A 100%); color: #ffffff; padding: 64px 20px 80px; text-align: center; position: relative; overflow: hidden;">
        <div style="position: absolute; inset: 0; background: radial-gradient(circle at 20% 30%, rgba(255,255,255,0.08) 0%, transparent 50%), radial-gradient(circle at 80% 70%, rgba(20,184,166,0.2) 0%, transparent 60%); pointer-events: none;"></div>
        
        <div style="max-width: 860px; margin: 0 auto; position: relative; z-index: 2;">
            <?php if (!empty($badgeLabel)): ?>
                <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.28); color: #FFFFFF; padding: 6px 18px; border-radius: 50px; font-size: 0.82rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 18px; backdrop-filter: blur(8px);">
                    <span style="width: 8px; height: 8px; background: #4ADE80; border-radius: 50%; display: inline-block;"></span>
                    <?= esc_html($badgeLabel) ?>
                </div>
            <?php endif; ?>

            <h1 style="font-size: clamp(2rem, 4.5vw, 2.9rem); font-weight: 800; font-family: var(--pkm-font-display, 'Exo 2', sans-serif); color: #ffffff; line-height: 1.2; margin: 0 0 16px; letter-spacing: -0.5px;">
                <?= esc_html($page['title']) ?>
            </h1>

            <?php if (!empty($page['excerpt'])): ?>
                <p style="color: rgba(255, 255, 255, 0.9); font-size: 1.125rem; line-height: 1.65; max-width: 720px; margin: 0 auto; font-family: var(--pkm-font-heading, sans-serif);">
                    <?= esc_html($page['excerpt']) ?>
                </p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="pkm-page-container" style="max-width: <?= $maxWidth ?>; margin: -44px auto 64px; padding: 0 20px; position: relative; z-index: 10;">
        
        <?php if ($contactSuccess): ?>
            <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid #10B981; color: #10B981; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 600; text-align: center;">
                <?= esc_html($contactSuccess) ?>
            </div>
        <?php endif; ?>

        <?php if ($contactError): ?>
            <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid #EF4444; color: #EF4444; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 600; text-align: center;">
                <?= esc_html($contactError) ?>
            </div>
        <?php endif; ?>

        <!-- Content Card -->
        <article class="pkm-page-card pkm-prose" style="background: var(--pkm-bg-card, #ffffff); border: 1px solid var(--pkm-border, #e2e8f0); border-radius: 20px; padding: 48px; box-shadow: 0 12px 36px rgba(0,0,0,0.06); line-height: 1.8; color: var(--pkm-text); font-size: 1.02rem;">
            <?php
            $renderedContent = $page['content'] ?? '';
            if (strpos($renderedContent, 'action="/contact/submit"') !== false && strpos($renderedContent, '_csrf_token') === false) {
                $csrfField = '<input type="hidden" name="_csrf_token" value="' . esc_attr(csrf_token()) . '">'
                           . '<div style="display:none !important;" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>';
                $renderedContent = preg_replace('/(<form[^>]*action="\/contact\/submit"[^>]*>)/i', '$1' . $csrfField, $renderedContent);
            }
            echo $renderedContent;
            ?>
        </article>

        <!-- Category Associated Tools Section (Unified Responsive Pattern) -->
        <?php if (!empty($related_tools)): ?>
            <section id="pkm-unified-related" class="pkm-related-tools-section" style="padding:0 !important; margin-top:56px !important;" aria-labelledby="pkm-uni-rel-title">
                <div class="pkm-uni-rel-header">
                    <span class="pkm-uni-rel-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="12" y2="14"/></svg>
                        Pokémon Calculator Suite
                    </span>
                    <h2 id="pkm-uni-rel-title" class="pkm-uni-rel-heading">
                        Featured <?= esc_html($page['category_name'] ?? 'Category') ?> Calculators
                    </h2>
                    <p class="pkm-uni-rel-sub">Explore interactive tools related to this topic</p>
                </div>
                <div class="pkm-uni-rel-grid">
                    <?php foreach ($related_tools as $tool): ?>
                        <a href="<?= esc_url(home_url($tool['slug'])) ?>" class="pkm-uni-rel-card">
                            <div class="pkm-uni-rel-top">
                                <div class="pkm-uni-rel-icon">
                                    <?= pkm_render_tool_icon($tool['icon_svg'] ?? '') ?>
                                </div>
                                <span class="pkm-uni-rel-cat"><?= esc_html($tool['category_name'] ?? 'Tool') ?></span>
                            </div>
                            <div class="pkm-uni-rel-body">
                                <h3 class="pkm-uni-rel-title"><?= esc_html($tool['name']) ?></h3>
                                <p class="pkm-uni-rel-desc"><?= esc_html($tool['short_description'] ?? '') ?></p>
                            </div>
                            <div class="pkm-uni-rel-footer">
                                <span class="pkm-uni-rel-btn">
                                    Open Calculator
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

    </div>

</div>
