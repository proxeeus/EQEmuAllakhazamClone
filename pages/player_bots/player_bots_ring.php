<?php
$page_title = 'The 10th Coldain Ring for Bots';

pb_begin($route, 'Your bots can earn the 10th Coldain ring. They do the first nine rings themselves, then your raid fights the Ring War for Thurgadin.', array(
    'ring'   => 'How a bot earns its ring',
    'war'    => 'The war, step by step',
    'head'   => 'Narandi\'s head',
    'wrong'  => 'If it goes wrong',
    'pay'    => 'Skip the errands',
    'limits' => 'Limits',
));

$pb_ring_ready = (bool) pb_rows("SELECT `event` FROM `bot_event_defs` WHERE `event` = 1 AND `enabled` = 1");
$pb_ring_skip  = (int) pb_rule('Bots:RingSkipCost', 10000);
$pb_badain     = pb_rows("SELECT `respawntime` FROM `spawn2` s JOIN `spawnentry` e ON e.`spawngroupID` = s.`spawngroupID` WHERE e.`npcID` = 118067 LIMIT 1");
$pb_badain_back = $pb_badain ? pb_time($pb_badain[0]['respawntime']) : 'some days';

pb_h('ring', 'How a bot earns its ring');
if (!$pb_ring_ready) { ?>
<div class="pb-note"><b>Not set up on this server.</b> The owner has to run the files <i>2026_12_24_bots_event_contracts.sql</i> and <i>2026_12_24_bots_event_ring.sql</i> in <i>utils/sql/git/bots/optional</i> from the server source.</div>
<?php } ?>
<p>The <?= pb_item(30385, 'Ring of Dain Frostreaver IV') ?> gives armor, strength, stamina, 100 hit points and magic resistance. It is best on tanks and melee, but any class can earn one at level <?= (int) pb_rule('Bots:EventMinLevel', 60) ?>. The ring is the bot's own: it never goes to you or to another bot.</p>
<ol class="pb-steps">
    <li><b>Start.</b> Target the bot and type <?= pb_cmd('^ring start') ?>.</li>
    <li><b>Errands.</b> It earns the first nine rings whenever it is camped, also while you are offline. It needs <?= pb_time(pb_rule('Bots:RingErrandSeconds', 172800)) ?> of free time in all.</li>
    <li><b>The war.</b> Take your raid and the bot to <?= pb_npc(118067, 'Sentry Badain') ?> in the Great Divide, at /loc -1086, 141 (<i>#loc</i> shows it as x 141, y -1086). Type <?= pb_cmd('^ring summon') ?>. This is now the war of that bot.</li>
    <li><b>Narandi.</b> The bot must be in the fight when <?= pb_npc(118145, 'Narandi the Wretched') ?> dies.</li>
    <li><b>The end.</b> Take the bot to Seneschal Aldikar near Thurgadin and type <?= pb_cmd('^ring finish') ?>. He stays for 30 minutes after the war. Later, go to the <?= pb_npc(129000, 'Seneschal Aldikar') ?> in Icewell Keep.</li>
    <li>The ring is now in the vault of the bot, and it tells you the <?= pb_cmd('^vaultequip 2') ?> to put it on.</li>
</ol>
<div class="pb-note"><b>One war, one ring:</b> only the bot that started the war gets one. Others that wait for theirs can fight along, but each needs its own war.</div>
<ul>
    <li><?= pb_cmd('^ring') ?> shows where the bot stands, and when Badain is back. <?= pb_cmd('^ring list') ?> shows all of them.</li>
    <li><b>In plain words:</b> target the bot and say &ldquo;How is your ring going?&rdquo;.</li>
    <li>A bot can work on its ring, its <?= pb_page('player_bots_shawl', 'prayer shawl') ?> and its <?= pb_page('player_bots_epics', 'epic') ?> at the same time. The free time counts for all of them.</li>
</ul>

<?php pb_h('war', 'The war, step by step'); ?>
<p>It is the same war as in the real quest, with the same giants and the same loot. Plan for well over an hour.</p>
<ol class="pb-steps">
    <li>Badain blows his horn, and the zone empties. Go to the council near Thurgadin and wait at Seneschal Aldikar's side. At the end he gives <b>you</b> the Orders of Engagement. If you lose them, hail him.</li>
    <li>Hand the orders to Zrelik the Scout <b>within 30 minutes</b> of the horn. Then the war begins, and Zrelik follows you.</li>
    <li>13 waves of giants march on Thurgadin, then Narandi comes. The next wave comes a minute after the leader of the last one dies (a captain, general or warlord), and five minutes after waves 6 and 10. So <b>kill the leader last</b>.</li>
    <li>Call the dwarves through Zrelik: target him and say <i>For the Dain, attack!</i> for all of them, or <i>Dobbin assist me!</i>, <i>Churn protect me!</i>, <i>Corbin, attack!</i> or <i>Garadain to my side!</i></li>
    <li><b>Keep the dwarves away from Narandi.</b> If one of them lands the last blow, he leaves no corpse: no head and no lance. The bot gets its ring all the same.</li>
</ol>
<p>The dwarves judge your bots by your own standing. You need to be dubious or better with the Coldain, or they fight your raid.</p>

<?php pb_h('head', 'Narandi\'s head'); ?>
<p>The bot takes nothing from the loot. The head is yours, and Aldikar has something for it as long as he stands near Thurgadin:</p>
<ul>
    <li><b>You have a <?= pb_item(30369, 'ninth ring') ?>:</b> hand him the head and the ring together. You get your own 10th ring too, and the shorn head.</li>
    <li><b>You have none:</b> keep the head in your bags when you type <?= pb_cmd('^ring finish') ?>. He shaves it and gives you the shorn head. You can type it again if you looted the head later.</li>
</ul>
<p>Show the shorn head to each officer who is still alive. Each has one item for you, and your bots may wear them. Both heads are gone when you log out, so do it all in those 30 minutes.</p>

<?php pb_h('wrong', 'If it goes wrong'); ?>
<ul>
    <li>The war is lost when Aldikar dies or one giant reaches Thurgadin. The bot keeps its errands, and can start another war.</li>
    <li>The same goes when nobody hands over the orders in time, or when the bot was not in the fight with Narandi.</li>
    <li>A bot that dies in the fight with Narandi still gets its ring.</li>
    <li>In every case Sentry Badain is away for <?= $pb_badain_back ?> after he blew his horn, so there is one war in that time.</li>
    <li>A war that you start yourself, with your own ninth ring and the Declaration of War, gives no bot a ring.</li>
</ul>

<?php pb_h('pay', 'Skip the errands'); ?>
<p><?= pb_cmd('^ring pay') ?> tells what it costs, <?= pb_cmd('^ring pay confirm') ?> pays. The bot then buys what it needs from other adventurers<?= $pb_ring_skip ? ' with ' . number_format($pb_ring_skip) . ' of your platinum' : ', for nothing' ?>. You still have to win the war. It is free if you have the real 10th ring yourself.</p>

<?php pb_h('limits', 'Limits'); ?>
<ul>
    <li><?= (int) pb_rule('Bots:EventMaxContracts', 3) ?> errands for rings and shawls can go on at once, next to those for epics. A bot gives up its place when you call it after its errands. If you have the real ring yourself, there is no limit for rings.</li>
    <li>A bot that already has the ring, also one you lent it, cannot start.</li>
    <li>The click of the ring is not used by bots yet. Its stats work.</li>
</ul>
<?php
$print_buffer .= pb_end($route);
