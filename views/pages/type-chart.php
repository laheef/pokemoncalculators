<?php
/**
 * Type Chart View
 * Pokemon Calculator Hub
 */
?>
<div class="pkm-type-chart-wrapper">
    <?= $type_chart_html ?? '' ?>
</div>

<?php if (!empty($related_tools)): ?>
    <?php
    $relIconMap = [
        'pokemon-go-cp-calculator'           => '⚡',
        'pokemon-go-iv-calculator'           => '📊',
        'pokemon-go-evolution-cp-calculator' => '🔄',
        'stardust-calculator'                => '✨',
        'pokemon-go-stat-calculator'         => '🛡️',
        'pokemon-go-catch-rate-calculator'   => '🎯',
        'pokemon-damage-calculator'          => '⚔️',
        'speed-tiers'                        => '💨',
    ];
    ?>
    <section id="pkm-unified-related" class="pkm-related-tools-section" aria-labelledby="pkm-related-calculators-heading">
        <div class="pkm-uni-rel-container">
            <div class="pkm-uni-rel-header">
                <div>
                    <span class="pkm-uni-rel-eyebrow">MORE TRAINER TOOLS</span>
                    <h2 id="pkm-related-calculators-heading" class="pkm-uni-rel-title">Related Calculators</h2>
                </div>
                <a href="<?= esc_url(home_url('calculators')) ?>" class="pkm-uni-rel-viewall">
                    View All Calculators &rarr;
                </a>
            </div>
            <div class="pkm-uni-rel-grid">
                <?php foreach ($related_tools as $rel): ?>
                    <?php
                    $rSlug = $rel['slug'] ?? '';
                    $rIcon = $relIconMap[$rSlug] ?? '🧮';
                    $rCat  = !empty($rel['category_name']) ? $rel['category_name'] : 'Calculator';
                    ?>
                    <a href="<?= esc_url(home_url($rSlug)) ?>" class="pkm-uni-rel-card">
                        <div class="pkm-uni-rel-card-top">
                            <span class="pkm-uni-rel-icon" aria-hidden="true"><?= $rIcon ?></span>
                            <span class="pkm-uni-rel-badge"><?= esc_html($rCat) ?></span>
                        </div>
                        <h3 class="pkm-uni-rel-card-title"><?= esc_html($rel['name']) ?></h3>
                        <p class="pkm-uni-rel-card-desc"><?= esc_html($rel['short_description'] ?? '') ?></p>
                        <span class="pkm-uni-rel-cta">
                            Open Calculator <span aria-hidden="true">&rarr;</span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
