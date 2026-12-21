<?php
$page_title = 'Trading with PlayerBots';

$pb_trades = array(0 => array(), 1 => array(), 2 => array(), 3 => array());
foreach (pb_rows(
    "SELECT t.*, i.`Name` AS `item_name`, r.`Name` AS `reward_name` FROM `playerbot_trades` t
     LEFT JOIN `items` i ON i.`id` = t.`item_id` LEFT JOIN `items` r ON r.`id` = t.`reward_item_id` ORDER BY t.`id`"
) as $r) {
    $pb_trades[$r['kind']][] = $r;
}

/** Which PlayerBot does it: class, race and level asked for by a row. */
function pb_trade_needs($row)
{
    global $dbclasses, $dbiracenames;
    $who = array();
    if ($row['req_race']) {
        $who[] = $dbiracenames[$row['req_race']] ?? 'race ' . $row['req_race'];
    }
    if ($row['req_class']) {
        $who[] = $dbclasses[$row['req_class']] ?? 'class ' . $row['req_class'];
    }
    $text = $who ? implode(' ', $who) : 'anyone';

    return $row['req_min_level'] ? $text . ', level ' . (int) $row['req_min_level'] . '+' : $text;
}

/** The armor pieces by the quest city they belong to, told by the first word of the piece. */
$pb_armor = array(
    "Thurgadin (Coldain)"    => array('corroded', 'eroded', 'torn enchanted'),
    "Kael Drakkel (giants)"  => array('ancient'),
    "Skyshrine (dragons)"    => array('unadorned', 'tattered'),
);

pb_begin($route, 'PlayerBots buy what players of the time wanted, sell a few hard-to-find quest items, and enchanters among them enchant your platinum. All prices are read from this server.', array(
    'sell'    => 'Sell to a PlayerBot',
    'buy'     => 'Buy from a PlayerBot',
    'armor'   => 'Sell Velious armor pieces',
    'enchant' => 'Have platinum enchanted',
    'trouble' => 'When nothing happens',
));
?>

<?php pb_h('sell', 'Sell to a PlayerBot'); ?>
<p>Give the items to any PlayerBot as you would hand in a quest. It pays per item, so a stack of 20 pays 20 times the price. It gives back what it does not want.</p>
<table class="pb-table" style="width:auto">
    <thead><tr><th>Item</th><th class="pb-num">Pays, each</th></tr></thead>
    <tbody>
    <?php foreach ($pb_trades[0] as $t) {
        echo '<tr><td>' . pb_item($t['item_id'], $t['item_name']) . '</td><td class="pb-num">' . number_format($t['price_platinum']) . ' pp</td></tr>';
    } ?>
    </tbody>
</table>

<?php pb_h('buy', 'Buy from a PlayerBot'); ?>
<ol class="pb-steps">
    <li>Target a PlayerBot and stand near it.</li>
    <li>Say the phrase exactly as it stands in the table, in /say. Click it to copy.</li>
    <li>The item appears on your cursor and the platinum leaves your purse. One item per phrase.</li>
</ol>
<table class="pb-table">
    <thead><tr><th>Item</th><th>Say</th><th class="pb-num">Price</th><th>Sold by</th></tr></thead>
    <tbody>
    <?php foreach ($pb_trades[1] as $t) {
        echo '<tr><td>' . pb_item($t['item_id'], $t['item_name']) . '</td><td>' . pb_cmd($t['phrase']) . '</td><td class="pb-num">'
            . number_format($t['price_platinum']) . ' pp</td><td>' . pb_trade_needs($t) . '</td></tr>';
    } ?>
    </tbody>
</table>

<?php pb_h('armor', 'Sell Velious armor pieces'); ?>
<p>In the old days you would sell your spare armor quest pieces to other players, who had them turned in for them. PlayerBots buy them the same way. This works for NO DROP pieces too: they are taken straight from your bags or your bank.</p>
<p>Target any PlayerBot and say the phrase. One piece is taken and you are paid.</p>
<div class="pb-note"><b>It is a sale.</b> The piece is gone. You get platinum, no armor and no faction. Keep the pieces you still need for your own armor quests.</div>
<p class="pb-filter"><input type="text" placeholder="Filter the armor pieces"></p>
<?php foreach ($pb_armor as $city => $words) { ?>
<h3><?= $city ?></h3>
<table class="pb-table pb-filterable">
    <thead><tr><th>Piece</th><th>Say</th><th class="pb-num">Pays</th></tr></thead>
    <tbody>
    <?php foreach ($pb_trades[2] as $t) {
        foreach ($words as $w) {
            if (stripos($t['item_name'], $w) === 0) {
                echo '<tr><td>' . pb_item($t['item_id'], $t['item_name']) . '</td><td>' . pb_cmd($t['phrase']) . '</td><td class="pb-num">'
                    . number_format($t['price_platinum']) . ' pp</td></tr>';
                break;
            }
        }
    } ?>
    </tbody>
</table>
<?php } ?>

<?php pb_h('enchant', 'Have platinum enchanted'); ?>
<?php foreach ($pb_trades[3] as $t) { ?>
<p>Give a <?= pb_item($t['item_id'], $t['item_name']) ?> to this PlayerBot: <?= pb_trade_needs($t) ?>. It casts <?= $t['spell_id'] ? pb_spell($t['spell_id'], getspell($t['spell_id'])['name'] ?? 'its spell') : 'its spell' ?> and hands you a <?= pb_item($t['reward_item_id'], $t['reward_name']) ?> for every bar<?= $t['price_platinum'] ? ', for ' . number_format($t['price_platinum']) . ' pp each' : ', free of charge' ?>.</p>
<?php } ?>

<?php pb_h('trouble', 'When nothing happens'); ?>
<table class="pb-table">
    <thead><tr><th>What you see</th><th>Why</th></tr></thead>
    <tbody>
        <tr><td>No answer, or small talk</td><td>The phrase is not exact: a typo, a plural, or the &ldquo;a&rdquo; or &ldquo;an&rdquo; missing. Or the PlayerBot is fighting, too far away, not targeted, or cannot see you because you are invisible.</td></tr>
        <tr><td>&ldquo;I'm not able to provide you with such an item&rdquo;</td><td>Wrong class, race or level. Find the one named in the table.</td></tr>
        <tr><td>&ldquo;You don't have enough platinum&rdquo;</td><td>It wants money you carry, not money in the bank.</td></tr>
        <tr><td>&ldquo;You actually don't have that item&rdquo;</td><td>The armor piece is not in your bags or bank.</td></tr>
    </tbody>
</table>
<p>A bot you own does not trade. Find one that still belongs to nobody.</p>
<?php
$print_buffer .= pb_end($route);
