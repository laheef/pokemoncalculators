<?php
/**
 * Single Calculator Page View
 * Pokemon Calculator Hub — Unified Responsive Related Calculators Pattern
 */
?>
<style>
/* ═══════════════════════════════════════════════════════════════════
   UNIFIED RESPONSIVE RELATED CALCULATORS SECTION (ALL TOOL PAGES)
   Collision-proof scoped styles guaranteeing identical design & pattern
   ═══════════════════════════════════════════════════════════════════ */
#pkm-unified-related.pkm-related-tools-section {
    max-width: 1080px !important;
    margin: 24px auto 64px !important;
    padding: 0 20px !important;
    box-sizing: border-box !important;
    width: 100% !important;
    font-family: var(--pkm-font-body, system-ui, -apple-system, sans-serif) !important;
}
#pkm-unified-related .pkm-uni-rel-header {
    text-align: center !important;
    margin-bottom: 28px !important;
}
#pkm-unified-related .pkm-uni-rel-badge {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    background: var(--pkm-primary-light, rgba(13, 148, 136, 0.12)) !important;
    color: var(--pkm-primary, #0D9488) !important;
    border: 1px solid rgba(13, 148, 136, 0.25) !important;
    padding: 5px 14px !important;
    border-radius: 999px !important;
    font-size: 0.75rem !important;
    font-weight: 800 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.06em !important;
    margin-bottom: 10px !important;
}
#pkm-unified-related .pkm-uni-rel-heading {
    font-size: clamp(1.4rem, 3vw, 1.85rem) !important;
    font-weight: 800 !important;
    font-family: var(--pkm-font-heading, 'Exo 2', sans-serif) !important;
    color: var(--pkm-text, #0F172A) !important;
    margin: 0 0 8px !important;
    line-height: 1.25 !important;
}
#pkm-unified-related .pkm-uni-rel-sub {
    font-size: 0.96rem !important;
    color: var(--pkm-text-muted, #64748B) !important;
    margin: 0 auto !important;
    max-width: 580px !important;
    line-height: 1.55 !important;
}
#pkm-unified-related .pkm-uni-rel-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 22px !important;
    width: 100% !important;
    box-sizing: border-box !important;
}
#pkm-unified-related .pkm-uni-rel-card {
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    padding: 24px !important;
    background: var(--pkm-bg-card, #FFFFFF) !important;
    border: 1px solid var(--pkm-border, #E2E8F0) !important;
    border-radius: 16px !important;
    text-decoration: none !important;
    color: var(--pkm-text, #0F172A) !important;
    transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease !important;
    position: relative !important;
    overflow: hidden !important;
    box-shadow: var(--pkm-shadow-sm, 0 2px 10px rgba(0, 0, 0, 0.05)) !important;
    min-height: 210px !important;
    box-sizing: border-box !important;
    margin: 0 !important;
}
#pkm-unified-related .pkm-uni-rel-card::before {
    content: '' !important;
    position: absolute !important;
    left: 0 !important;
    top: 0 !important;
    bottom: 0 !important;
    width: 4px !important;
    background: var(--pkm-primary, #0D9488) !important;
    transform: scaleY(0) !important;
    transition: transform 0.25s ease !important;
}
#pkm-unified-related .pkm-uni-rel-card:hover {
    transform: translateY(-4px) !important;
    border-color: var(--pkm-primary, #0D9488) !important;
    box-shadow: 0 12px 30px rgba(13, 148, 136, 0.16) !important;
}
#pkm-unified-related .pkm-uni-rel-card:hover::before {
    transform: scaleY(1) !important;
}
#pkm-unified-related .pkm-uni-rel-top {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
    margin-bottom: 14px !important;
}
#pkm-unified-related .pkm-uni-rel-icon {
    width: 44px !important;
    height: 44px !important;
    flex-shrink: 0 !important;
    background: var(--pkm-primary-light, rgba(13, 148, 136, 0.12)) !important;
    border-radius: 10px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: var(--pkm-primary, #0D9488) !important;
}
#pkm-unified-related .pkm-uni-rel-icon svg {
    width: 22px !important;
    height: 22px !important;
    stroke: var(--pkm-primary, #0D9488) !important;
}
#pkm-unified-related .pkm-uni-rel-cat {
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    color: var(--pkm-primary, #0D9488) !important;
    background: var(--pkm-primary-light, rgba(13, 148, 136, 0.12)) !important;
    padding: 4px 10px !important;
    border-radius: 999px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.04em !important;
    white-space: nowrap !important;
}
#pkm-unified-related .pkm-uni-rel-body {
    flex: 1 !important;
    margin-bottom: 16px !important;
}
#pkm-unified-related .pkm-uni-rel-title {
    font-family: var(--pkm-font-heading, 'Exo 2', sans-serif) !important;
    font-size: 1.12rem !important;
    font-weight: 800 !important;
    color: var(--pkm-text, #0F172A) !important;
    margin: 0 0 8px !important;
    line-height: 1.32 !important;
}
#pkm-unified-related .pkm-uni-rel-desc {
    font-size: 0.875rem !important;
    color: var(--pkm-text-muted, #64748B) !important;
    line-height: 1.55 !important;
    margin: 0 !important;
}
#pkm-unified-related .pkm-uni-rel-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-top: 12px !important;
    border-top: 1px solid var(--pkm-border, #E2E8F0) !important;
}
#pkm-unified-related .pkm-uni-rel-btn {
    font-family: var(--pkm-font-heading, 'Exo 2', sans-serif) !important;
    font-size: 0.875rem !important;
    font-weight: 700 !important;
    color: var(--pkm-primary, #0D9488) !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: transform 0.2s ease !important;
}
#pkm-unified-related .pkm-uni-rel-card:hover .pkm-uni-rel-btn {
    transform: translateX(4px) !important;
}
@media (max-width: 920px) {
    #pkm-unified-related .pkm-uni-rel-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 18px !important;
    }
}
@media (max-width: 580px) {
    #pkm-unified-related.pkm-related-tools-section {
        padding: 0 14px !important;
        margin: 16px auto 48px !important;
    }
    #pkm-unified-related .pkm-uni-rel-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 14px !important;
    }
    #pkm-unified-related .pkm-uni-rel-card {
        padding: 20px !important;
        min-height: auto !important;
    }
}
</style>

<div class="pkm-tool-page-container">
    <!-- Tool Output Container -->
    <div class="pkm-tool-rendered-wrapper">
        <?= $tool_html ?? '' ?>
    </div>

    <!-- Unified Related Calculators Section (Identical design & responsive pattern across all pages) -->
    <?php if (!empty($related_tools)): ?>
    <section id="pkm-unified-related" class="pkm-related-tools-section" aria-labelledby="pkm-uni-rel-title">
        <div class="pkm-uni-rel-header">
            <span class="pkm-uni-rel-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="12" y2="14"/></svg>
                Pokémon Calculator Suite
            </span>
            <h2 id="pkm-uni-rel-title" class="pkm-uni-rel-heading">Explore Related Calculators</h2>
            <p class="pkm-uni-rel-sub">Switch between our Pokémon GO and competitive main-series battle tools to optimize your team.</p>
        </div>
        <div class="pkm-uni-rel-grid">
            <?php foreach ($related_tools as $rel): ?>
                <a href="<?= esc_url(home_url($rel['slug'])) ?>" class="pkm-uni-rel-card">
                    <div class="pkm-uni-rel-top">
                        <div class="pkm-uni-rel-icon">
                            <?= pkm_render_tool_icon($rel['icon_svg'] ?? '') ?>
                        </div>
                        <span class="pkm-uni-rel-cat"><?= esc_html($rel['category_name'] ?? 'Calculator') ?></span>
                    </div>
                    <div class="pkm-uni-rel-body">
                        <h3 class="pkm-uni-rel-title"><?= esc_html($rel['name']) ?></h3>
                        <p class="pkm-uni-rel-desc"><?= esc_html($rel['short_description'] ?? '') ?></p>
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
