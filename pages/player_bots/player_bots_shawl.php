<?php
$page_title = 'Prayer Shawls for Bots';

pb_begin($route, 'Your bots can earn the last Coldain prayer shawl. They do the crafting themselves, and your raid gets them the one thing they cannot make.', array(
    'shawl'  => 'How a bot earns its shawl',
    'fight'  => 'The fight in Kael',
    'pay'    => 'Skip the errands',
    'limits' => 'Limits',
));

$pb_shawl_ready = (bool) pb_rows("SHOW TABLES LIKE 'bot_event_defs'");
$pb_shawl_skip  = (int) pb_rule('Bots:ShawlSkipCost', 20000);
$pb_shawl_boss  = pb_rows("SELECT `respawntime` FROM `spawn2` s JOIN `spawnentry` e ON e.`spawngroupID` = s.`spawngroupID` WHERE e.`npcID` = 113019 LIMIT 1");

pb_h('shawl', 'How a bot earns its shawl');
if (!$pb_shawl_ready) { ?>
<div class="pb-note"><b>Not set up on this server.</b> The owner has to run the file <i>utils/sql/git/bots/optional/2026_12_24_bots_event_contracts.sql</i> from the server source.</div>
<?php } ?>
<p>The <?= pb_item(1199, 'Runed Coldain Prayer Shawl') ?> gives stamina, charisma, wisdom, intelligence and mana regeneration. That is good for every bot with mana, but any class can earn one at level <?= (int) pb_rule('Bots:EventMinLevel', 60) ?>. The shawl is the bot's own: it never goes to you or to another bot.</p>
<ol class="pb-steps">
    <li><b>Start.</b> Target the bot and type <?= pb_cmd('^shawl start') ?>.</li>
    <li><b>Errands.</b> It makes the first six shawls and most of the seventh whenever it is camped, also while you are offline. It needs <?= pb_time(pb_rule('Bots:ShawlErrandSeconds', 345600)) ?> of free time in all. When you call it, it tells you what it has done. It is there for every raid.</li>
    <li><b>The fight.</b> The sacred ink needs Royal Kromrif Blood. Kill <?= pb_npc(113019, 'Klaggan Iceshard') ?> in Kael Drakkel while the bot is there.</li>
    <li><b>The end.</b> Take the bot to <?= pb_npc(115016, 'Loremaster Borannin') ?> in Thurgadin and type <?= pb_cmd('^shawl finish') ?> there. Every bot has to make this trip.</li>
    <li>The shawl is now in the vault of the bot, and it tells you the <?= pb_cmd('^vaultequip 2') ?> to put it on.</li>
</ol>
<ul>
    <li><?= pb_cmd('^shawl') ?> shows where the bot stands. <?= pb_cmd('^shawl list') ?> shows all of them.</li>
    <li><b>In plain words:</b> target the bot and say &ldquo;How is your shawl going?&rdquo;.</li>
    <li><b>Reminders:</b> a bot that waits for the fight or for Borannin reminds you when you call it, at most once an hour, and when you come to the zone where it can go on.</li>
    <li>A bot can work on its shawl, its <?= pb_page('player_bots_ring', 'Coldain ring') ?> and its <?= pb_page('player_bots_epics', 'epic') ?> at the same time. The free time counts for all of them.</li>
</ul>

<?php pb_h('fight', 'The fight in Kael'); ?>
<ul>
    <li><b>Where:</b> Iceshard Manor, at /loc -840, 1143 (<i>#loc</i> shows it as x 1143, y -840). The way through the city is harder than Klaggan himself, who is only level 45.</li>
    <li>One kill counts for one bot, the one that started first.<?php if ($pb_shawl_boss) { ?> Klaggan is back after <?= pb_time($pb_shawl_boss[0]['respawntime']) ?>, so you can wait there for the next bot.<?php } ?></li>
    <li>Healers count too, even if they never had to heal. A bot that dies in that fight still gets its due.</li>
    <li><b>His loot stays yours.</b> The bot takes nothing from it, and needs no blood to drop. If he does carry some, use it for your own shawl.</li>
</ul>

<?php pb_h('pay', 'Skip the errands'); ?>
<p><?= pb_cmd('^shawl pay') ?> tells what it costs, <?= pb_cmd('^shawl pay confirm') ?> pays. The bot then buys what it needs from other adventurers<?= $pb_shawl_skip ? ' with ' . number_format($pb_shawl_skip) . ' of your platinum' : ', for nothing' ?>. You still have to win the fight. It is free if you have finished the real shawl quest yourself.</p>

<?php pb_h('limits', 'Limits'); ?>
<ul>
    <li><?= (int) pb_rule('Bots:EventMaxContracts', 3) ?> errands for shawls and <?= pb_page('player_bots_ring', 'Coldain rings') ?> can go on at once, next to those for epics. A bot gives up its place when you call it after its errands. If you have finished the real shawl quest yourself, there is no limit.</li>
    <li>A bot that already has the shawl, also one you lent it, cannot start.</li>
</ul>
<?php
$print_buffer .= pb_end($route);
