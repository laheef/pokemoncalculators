<?php
/**
 * Type Chart Controller
 * Pokemon Calculator Hub
 */

namespace App\Pages;

use App\Core\Request;
use App\Core\View;
use App\Core\Database;

class TypeChartController {
    public function index(Request $request): void {
        $html = $this->renderTypeChart();
        $relatedTools = Database::fetchAll("
            SELECT t.*, c.name as category_name 
            FROM tools t
            LEFT JOIN categories c ON t.category_id = c.id
            WHERE t.is_active = 1
            ORDER BY CASE WHEN c.slug = 'main-series' THEN 0 ELSE 1 END, t.menu_order ASC
            LIMIT 6
        ");
        $seoData = [
            'title'       => 'Pokemon Type Chart & Matchup Matrix [Gen 1–9]',
            'meta_desc'   => 'Interactive Pokemon Type Chart showing strengths, weaknesses, resistances, and immunities for all 18 Pokemon types across Gen 1–9.',
            'canonical'   => home_url('type-chart'),
            'breadcrumbs' => [
                'Home'       => home_url('/'),
                'Type Chart' => home_url('type-chart')
            ]
        ];
        View::render('pages/type-chart', [
            'type_chart_html' => $html,
            'related_tools'   => $relatedTools,
            'seo_data'        => $seoData,
            'body_class'      => 'pkm-type-chart-page'
        ]);
    }

    public function renderTypeChart(): string {
        $lang = pkm_get_current_lang();

        // All 18 types with colors and SVG icons
        $types = array(
            'Normal'   => array('color'=>'#9FA19F','bg'=>'#9FA19F20'),
            'Fire'     => array('color'=>'#FF6B35','bg'=>'#FF6B3520'),
            'Water'    => array('color'=>'#6890F0','bg'=>'#6890F020'),
            'Electric' => array('color'=>'#F8C030','bg'=>'#F8C03020'),
            'Grass'    => array('color'=>'#78C850','bg'=>'#78C85020'),
            'Ice'      => array('color'=>'#98D8D8','bg'=>'#98D8D820'),
            'Fighting' => array('color'=>'#C03028','bg'=>'#C0302820'),
            'Poison'   => array('color'=>'#A040A0','bg'=>'#A040A020'),
            'Ground'   => array('color'=>'#E0C068','bg'=>'#E0C06820'),
            'Flying'   => array('color'=>'#A890F0','bg'=>'#A890F020'),
            'Psychic'  => array('color'=>'#F85888','bg'=>'#F8588820'),
            'Bug'      => array('color'=>'#A8B820','bg'=>'#A8B82020'),
            'Rock'     => array('color'=>'#B8A038','bg'=>'#B8A03820'),
            'Ghost'    => array('color'=>'#705898','bg'=>'#70589820'),
            'Dragon'   => array('color'=>'#7038F8','bg'=>'#7038F820'),
            'Dark'     => array('color'=>'#705848','bg'=>'#70584820'),
            'Steel'    => array('color'=>'#B8B8D0','bg'=>'#B8B8D020'),
            'Fairy'    => array('color'=>'#EE99AC','bg'=>'#EE99AC20'),
        );

        $type_order = array_keys($types);

        // Matchup table
        $chart = [
            'Normal'   => ['Rock'=>0.5,'Ghost'=>0,'Steel'=>0.5],
            'Fire'     => ['Fire'=>0.5,'Water'=>0.5,'Grass'=>2,'Ice'=>2,'Bug'=>2,'Rock'=>0.5,'Dragon'=>0.5,'Steel'=>2],
            'Water'    => ['Fire'=>2,'Water'=>0.5,'Grass'=>0.5,'Ground'=>2,'Rock'=>2,'Dragon'=>0.5],
            'Electric' => ['Water'=>2,'Electric'=>0.5,'Grass'=>0.5,'Ground'=>0,'Flying'=>2,'Dragon'=>0.5],
            'Grass'    => ['Fire'=>0.5,'Water'=>2,'Grass'=>0.5,'Poison'=>0.5,'Ground'=>2,'Flying'=>0.5,'Bug'=>0.5,'Rock'=>2,'Dragon'=>0.5,'Steel'=>0.5],
            'Ice'      => ['Fire'=>0.5,'Water'=>0.5,'Grass'=>2,'Ice'=>0.5,'Ground'=>2,'Flying'=>2,'Dragon'=>2,'Steel'=>0.5],
            'Fighting' => ['Normal'=>2,'Ice'=>2,'Poison'=>0.5,'Flying'=>0.5,'Psychic'=>0.5,'Bug'=>0.5,'Rock'=>2,'Ghost'=>0,'Dark'=>2,'Steel'=>2,'Fairy'=>0.5],
            'Poison'   => ['Grass'=>2,'Poison'=>0.5,'Ground'=>0.5,'Rock'=>0.5,'Ghost'=>0.5,'Steel'=>0,'Fairy'=>2],
            'Ground'   => ['Fire'=>2,'Electric'=>2,'Grass'=>0.5,'Poison'=>2,'Flying'=>0,'Bug'=>0.5,'Rock'=>2,'Steel'=>2],
            'Flying'   => ['Electric'=>0.5,'Grass'=>2,'Fighting'=>2,'Bug'=>2,'Rock'=>0.5,'Steel'=>0.5],
            'Psychic'  => ['Fighting'=>2,'Poison'=>2,'Psychic'=>0.5,'Dark'=>0,'Steel'=>0.5],
            'Bug'      => ['Fire'=>0.5,'Grass'=>2,'Fighting'=>0.5,'Poison'=>0.5,'Flying'=>0.5,'Psychic'=>2,'Ghost'=>0.5,'Dark'=>2,'Steel'=>0.5,'Fairy'=>0.5],
            'Rock'     => ['Fire'=>2,'Ice'=>2,'Fighting'=>0.5,'Ground'=>0.5,'Flying'=>2,'Bug'=>2,'Steel'=>0.5],
            'Ghost'    => ['Normal'=>0,'Psychic'=>2,'Ghost'=>2,'Dark'=>0.5],
            'Dragon'   => ['Dragon'=>2,'Steel'=>0.5,'Fairy'=>0],
            'Dark'     => ['Fighting'=>0.5,'Psychic'=>2,'Ghost'=>2,'Dark'=>0.5,'Fairy'=>0.5],
            'Steel'    => ['Fire'=>0.5,'Water'=>0.5,'Electric'=>0.5,'Ice'=>2,'Rock'=>2,'Steel'=>0.5,'Fairy'=>2],
            'Fairy'    => ['Fire'=>0.5,'Fighting'=>2,'Poison'=>0.5,'Dragon'=>2,'Dark'=>2,'Steel'=>0.5],
        ];

        ob_start();
        ?>
        <div class="pkm-tc-page">
            <header class="pkm-tc-header" style="text-align:center; margin-bottom:32px;">
                <span style="display:inline-block; padding:4px 12px; background:var(--pkm-primary-light); color:var(--pkm-primary); font-weight:700; border-radius:20px; font-size:0.85rem; margin-bottom:12px;">GEN 1–9 REFERENCE</span>
                <h1 style="font-size:clamp(1.8rem, 4vw, 2.6rem); color:var(--pkm-text); margin-bottom:12px;">Pokemon Type Chart & Matchup Matrix</h1>
                <p style="color:var(--pkm-text-muted); max-width:680px; margin:0 auto; font-size:1.05rem; line-height:1.6;">
                    Complete weaknesses, resistances, and immunities for all 18 types. Select any primary and secondary defensive typing below or click any matrix cell to inspect matchups.
                </p>
            </header>

            <!-- Interactive Dual-Type Defense Calculator -->
            <div class="pkm-tc-calc-card" style="background:var(--pkm-bg-card); border:1px solid var(--pkm-border); border-radius:var(--pkm-radius-lg); padding:24px; margin-bottom:28px; box-shadow:var(--pkm-shadow-sm);">
                <div style="display:flex; flex-wrap:wrap; gap:16px; align-items:flex-end; margin-bottom:20px;">
                    <div style="flex:1 1 200px;">
                        <label for="pkm-tc-def1" style="display:block; font-weight:700; font-size:0.85rem; color:var(--pkm-text-muted); margin-bottom:6px; text-transform:uppercase;">Primary Defending Type</label>
                        <select id="pkm-tc-def1" style="width:100%; padding:10px 12px; border:1px solid var(--pkm-border); border-radius:8px; background:var(--pkm-bg-3); color:var(--pkm-text); font-weight:600; font-size:0.95rem;">
                            <?php foreach ($type_order as $tName): ?>
                                <option value="<?= esc_attr($tName) ?>" <?= $tName === 'Fire' ? 'selected' : '' ?>><?= esc_html($tName) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="flex:1 1 200px;">
                        <label for="pkm-tc-def2" style="display:block; font-weight:700; font-size:0.85rem; color:var(--pkm-text-muted); margin-bottom:6px; text-transform:uppercase;">Secondary Defending Type</label>
                        <select id="pkm-tc-def2" style="width:100%; padding:10px 12px; border:1px solid var(--pkm-border); border-radius:8px; background:var(--pkm-bg-3); color:var(--pkm-text); font-weight:600; font-size:0.95rem;">
                            <option value="">None (Single Type)</option>
                            <?php foreach ($type_order as $tName): ?>
                                <option value="<?= esc_attr($tName) ?>" <?= $tName === 'Flying' ? 'selected' : '' ?>><?= esc_html($tName) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <button type="button" id="pkm-tc-reset" style="padding:10px 18px; border:1px solid var(--pkm-border); border-radius:8px; background:var(--pkm-bg-3); color:var(--pkm-text); font-weight:700; cursor:pointer;">Reset</button>
                    </div>
                </div>
                <div id="pkm-tc-dual-results" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px;"></div>
            </div>

            <div class="pkm-tc-table-wrap" style="overflow-x:auto; background:var(--pkm-bg-card); border:1px solid var(--pkm-border); border-radius:var(--pkm-radius-lg); padding:20px; box-shadow:var(--pkm-shadow);">
                <div id="pkm-tc-cell-status" style="margin-bottom:12px; font-size:0.95rem; font-weight:700; color:var(--pkm-primary); min-height:24px;">Click or hover any cell in the matrix to inspect the exact Attack vs. Defense multiplier.</div>
                <table class="pkm-tc-table" id="pkm-tc-matrix" style="width:100%; border-collapse:collapse; text-align:center; font-size:0.85rem;">
                    <thead>
                        <tr>
                            <th style="padding:10px; border:1px solid var(--pkm-border); background:var(--pkm-bg-3); color:var(--pkm-text); min-width:90px;">Attacking ↓ \ Defending →</th>
                            <?php foreach ($type_order as $def): ?>
                                <th data-def-header="<?= esc_attr($def) ?>" style="padding:8px 4px; border:1px solid var(--pkm-border); background:<?= $types[$def]['color'] ?>; color:#fff; font-weight:700; min-width:40px;">
                                    <?= substr($def, 0, 3) ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($type_order as $atk): ?>
                            <tr data-atk-row="<?= esc_attr($atk) ?>">
                                <th data-atk-header="<?= esc_attr($atk) ?>" style="padding:8px 12px; border:1px solid var(--pkm-border); background:<?= $types[$atk]['color'] ?>; color:#fff; font-weight:700; text-align:left;">
                                    <?= $atk ?>
                                </th>
                                <?php foreach ($type_order as $def): ?>
                                    <?php
                                    $eff = $chart[$atk][$def] ?? 1.0;
                                    $cellBg = 'transparent';
                                    $cellText = '1×';
                                    $cellColor = 'var(--pkm-text-muted)';
                                    if ($eff == 2.0) {
                                        $cellBg = 'rgba(46, 204, 113, 0.25)';
                                        $cellText = '2×';
                                        $cellColor = '#27ae60';
                                    } elseif ($eff == 0.5) {
                                        $cellBg = 'rgba(231, 76, 60, 0.2)';
                                        $cellText = '½×';
                                        $cellColor = '#c0392b';
                                    } elseif ($eff == 0.0) {
                                        $cellBg = 'rgba(52, 73, 94, 0.35)';
                                        $cellText = '0×';
                                        $cellColor = '#7f8c8d';
                                    }
                                    ?>
                                    <td class="pkm-tc-cell" data-atk="<?= esc_attr($atk) ?>" data-def="<?= esc_attr($def) ?>" data-eff="<?= esc_attr((string)$eff) ?>" style="padding:8px 4px; border:1px solid var(--pkm-border); background:<?= $cellBg ?>; color:<?= $cellColor ?>; font-weight:<?= $eff != 1 ? '700' : '400' ?>; cursor:pointer; transition:outline 0.12s ease;">
                                        <?= $cellText ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <script>
            (function(){
                var chart = <?= json_encode($chart) ?>;
                var typeColors = <?= json_encode($types) ?>;
                var types = Object.keys(typeColors);
                var sel1 = document.getElementById('pkm-tc-def1');
                var sel2 = document.getElementById('pkm-tc-def2');
                var rst  = document.getElementById('pkm-tc-reset');
                var out  = document.getElementById('pkm-tc-dual-results');
                var status = document.getElementById('pkm-tc-cell-status');

                function badge(t, mult) {
                    var c = (typeColors[t] && typeColors[t].color) || '#64748B';
                    return '<span style="display:inline-flex;align-items:center;gap:4px;padding:4px 9px;border-radius:16px;background:' + c + ';color:#fff;font-size:0.78rem;font-weight:700;margin:2px;">' + t + ' <span style="opacity:0.9;">(' + mult + '×)</span></span>';
                }

                function updateDualCalc() {
                    if (!sel1 || !out) return;
                    var d1 = sel1.value;
                    var d2 = sel2 ? sel2.value : '';
                    if (d2 === d1) d2 = '';
                    var buckets = { '4': [], '2': [], '1': [], '0.5': [], '0.25': [], '0': [] };
                    types.forEach(function(atk) {
                        var m1 = (chart[atk] && chart[atk][d1] !== undefined) ? chart[atk][d1] : 1;
                        var m2 = d2 ? ((chart[atk] && chart[atk][d2] !== undefined) ? chart[atk][d2] : 1) : 1;
                        var m = m1 * m2;
                        var k = String(m);
                        if (buckets[k]) buckets[k].push(badge(atk, m));
                    });
                    var sections = [
                        { label: 'Weaknesses (4× / 2×)', items: buckets['4'].concat(buckets['2']), border: '#e74c3c' },
                        { label: 'Resistances (½× / ¼×)', items: buckets['0.5'].concat(buckets['0.25']), border: '#27ae60' },
                        { label: 'Immunities (0×)', items: buckets['0'], border: '#64748b' },
                        { label: 'Neutral Damage (1×)', items: buckets['1'], border: '#0d9488' }
                    ];
                    out.innerHTML = sections.map(function(sec) {
                        return '<div style="background:var(--pkm-bg-3);border:1px solid var(--pkm-border);border-left:4px solid ' + sec.border + ';border-radius:10px;padding:12px;">' +
                            '<div style="font-size:0.8rem;font-weight:800;text-transform:uppercase;color:var(--pkm-text-muted);margin-bottom:8px;">' + sec.label + '</div>' +
                            '<div>' + (sec.items.length ? sec.items.join('') : '<span style="font-size:0.85rem;color:var(--pkm-text-muted);font-style:italic;">None</span>') + '</div>' +
                        '</div>';
                    }).join('');
                }

                if (sel1) sel1.addEventListener('change', updateDualCalc);
                if (sel2) sel2.addEventListener('change', updateDualCalc);
                if (rst) rst.addEventListener('click', function() {
                    sel1.value = 'Fire';
                    sel2.value = '';
                    updateDualCalc();
                });

                document.querySelectorAll('#pkm-tc-matrix .pkm-tc-cell').forEach(function(td) {
                    function inspectCell() {
                        var atk = td.getAttribute('data-atk');
                        var def = td.getAttribute('data-def');
                        var eff = parseFloat(td.getAttribute('data-eff'));
                        var desc = eff === 2 ? 'Super Effective (2×)' : eff === 0.5 ? 'Not Very Effective (½×)' : eff === 0 ? 'No Effect / Immune (0×)' : 'Neutral Effectiveness (1×)';
                        if (status) status.textContent = atk + ' attack vs. ' + def + ' defense → ' + desc;
                    }
                    td.addEventListener('mouseenter', inspectCell);
                    td.addEventListener('click', function() {
                        inspectCell();
                        if (sel1) { sel1.value = td.getAttribute('data-def'); if (sel2) sel2.value = ''; updateDualCalc(); }
                    });
                });

                updateDualCalc();
            })();
            </script>
        </div>
        <?php
        return ob_get_clean();
    }
}
