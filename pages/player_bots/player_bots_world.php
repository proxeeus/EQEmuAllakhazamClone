<?php
$page_title = 'PlayerBots in the World';

$pb_max = (int) pb_rule('PlayerBots:PlayerBotMaxLevel', 60);

// Where they are: every spawn point of the PlayerBot NPC, with the level band of its zone.
$pb_zones = pb_rows(
    "SELECT s.`zone`, MIN(z.`long_name`) AS `long_name`, COUNT(DISTINCT s.`id`) AS `n`,
        COUNT(DISTINCT IF(g.`min_x` <> 0 OR g.`max_x` <> 0 OR g.`min_y` <> 0 OR g.`max_y` <> 0, s.`id`, NULL)) AS `roam`,
        MIN(p.`min_level`) AS `lo`, MAX(p.`max_level`) AS `hi`, MAX(p.`is_dungeon`) AS `dungeon`, MIN(s.`respawntime`) AS `resp`
     FROM `spawn2` s
     JOIN `spawnentry` e ON e.`spawngroupID` = s.`spawngroupID`
     JOIN `spawngroup` g ON g.`id` = s.`spawngroupID`
     LEFT JOIN `zone` z ON z.`short_name` = s.`zone` AND z.`version` = 0
     LEFT JOIN `playerbot_zones` p ON p.`zone` = s.`zone`
     WHERE e.`npcID` = " . (int) pb_rule('PlayerBots:PlayerBotId', 679) . "
     GROUP BY s.`zone` ORDER BY `long_name`"
);

pb_begin($route, 'The adventurers you meet out there are not yours and take no orders. They hunt, trade and talk, and any of them can become yours.', array(
    'who'    => 'Who they are',
    'spot'   => 'Player or PlayerBot?',
    'life'   => 'How they live',
    'where'  => 'Where to find them',
    'talk'   => 'Talking to them',
    'words'  => 'Words that do something',
));
?>

<?php pb_h('who', 'Who they are'); ?>
<ul>
    <li><b>Any of the 14 classes</b> and 13 races of the era. In home lands you mostly meet the locals: iksar around Cabilis, barbarians in Everfrost, elves in Greater Faydark.</li>
    <li><b>Level:</b> those that roam fit their zone. Those that stand around in towns and camps can be anything from 1 to <?= $pb_max ?>.</li>
    <li><b>Gear:</b> made for their class, race and level, in five steps from 1 to 41 and up. At the top they wear good group gear of the Velious era. Nobody carries raid loot. Empty slots are normal.</li>
    <li>Every time one comes back into the world, it is somebody new.</li>
</ul>

<?php pb_h('spot', 'Player or PlayerBot?'); ?>
<ul>
    <li>Hail it. PlayerBots answer with a trader's or an adventurer's speech.</li>
    <li>A guild tag tells you nothing: about half of them wear one, for show. It stays the same for as long as you can meet that PlayerBot.</li>
    <li>Asked if they are bots, they will not deny it.</li>
</ul>

<?php pb_h('life', 'How they live'); ?>
<p>They attack monsters around them and are attacked back. When they win they cheer. When they lose, a corpse lies there for <?= (int) (pb_rule('PlayerBots:CorpseDecayTimer', 3600000) / 60000) ?> minutes, and you cannot loot it.</p>
<ul>
    <li>You cannot attack them, and killing them gives nothing.</li>
    <li>You can heal and buff them. Some say thank you.</li>
    <li><b>Do not share a kill.</b> If a PlayerBot does more damage than you, the experience is gone. If it lands the last hit, the monster leaves no corpse, so no loot either.</li>
</ul>

<?php pb_h('where', 'Where to find them'); ?>
<p>None live in the planes, Veeshan's Peak, the Temple of Veeshan or Sleeper's Tomb. <i>Roaming</i> ones have the levels shown. <i>Standing</i> ones, outside of dungeons, have any level.</p>
<p class="pb-filter"><input type="text" placeholder="Filter by zone or level"></p>
<table class="pb-table pb-filterable">
    <thead><tr><th>Zone</th><th class="pb-num">PlayerBots</th><th class="pb-num">Roaming</th><th class="pb-num">Standing</th><th class="pb-num">Levels</th><th class="pb-num">Replaced after</th></tr></thead>
    <tbody>
    <?php foreach ($pb_zones as $z) {
        $lo       = $z['lo'] === null ? 10 : (int) $z['lo'];
        $hi       = $z['hi'] === null ? 60 : (int) $z['hi'];
        $standing = $z['n'] - $z['roam'];
        if (!$z['roam'] && !$z['dungeon'] && pb_rule_on('PlayerBots:StaticBotsRandomLevel', true)) {
            $lo = 1;
            $hi = $pb_max;
        }
        $wait = $z['resp'] < 60 ? $z['resp'] . ' s' : round($z['resp'] / 60) . ' min'; ?>
        <tr>
            <td><a href="?a=zone&name=<?= $z['zone'] ?>"><?= htmlspecialchars($z['long_name'] ?: $z['zone']) ?></a></td>
            <td class="pb-num"><?= (int) $z['n'] ?></td><td class="pb-num"><?= (int) $z['roam'] ?: '-' ?></td><td class="pb-num"><?= $standing ?: '-' ?></td>
            <td class="pb-num"><?= $lo ?>-<?= $hi ?></td><td class="pb-num"><?= $wait ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<?php pb_h('talk', 'Talking to them'); ?>
<p>PlayerBots hear /say, /shout, /ooc, /auction and tells in their zone, and answer after a few seconds. Say a name to get that one's attention. They start conversations too, and now and then one sends you a tell.</p>
<div class="pb-note"><b>It is talk.</b> A PlayerBot asked for a buff, a port or a resurrection may say &ldquo;hold still&rdquo;, but it never casts. Its shouts to buy, sell or group are small talk as well. Real trades work as described in <?= pb_page('player_bots_trading', 'Trading') ?>. Bots you own do cast on request: see <?= pb_page('player_bots_orders', 'Giving orders', 'tells') ?>.</div>

<?php pb_h('words', 'Words that do something'); ?>
<p>Target the PlayerBot, stand near it, and use /say. It must not be fighting, and it has to see you.</p>
<table class="pb-table">
    <thead><tr><th>Say</th><th>What happens</th></tr></thead>
    <tbody>
        <tr><td><?= pb_cmd('hail') ?></td><td>It introduces itself.</td></tr>
        <tr><td><?= pb_cmd('buy a spider silk') ?></td><td>It sells you the item. See <?= pb_page('player_bots_trading', 'Trading') ?>.</td></tr>
        <tr><td><?= pb_cmd('multiquest a tattered silk robe') ?></td><td>It buys that armor piece from you.</td></tr>
        <tr><td><?= pb_cmd('leave') ?></td><td>&ldquo;Fine, whatever.&rdquo; It goes, and somebody new takes its place later. Good for a camp spot, or when you look for another class. Careful: any sentence with this word in it works.</td></tr>
    </tbody>
</table>
<?php
$print_buffer .= pb_end($route);
