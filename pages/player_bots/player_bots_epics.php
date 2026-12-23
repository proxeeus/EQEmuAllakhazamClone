<?php
$page_title = 'Epics for Bots';

pb_begin($route, 'Your bots can earn their epic weapons. They run the errands themselves, and your raid wins one real fight for each of them.', array(
    'epic'    => 'How a bot earns its epic',
    'who'     => 'Every class: boss and quest NPC',
    'fight'   => 'The fight',
    'classes' => 'Good to know for your class',
    'pay'     => 'Skip the errands',
    'limits'  => 'Limits',
    'epicuse' => 'Epics a bot has to click',
));

$pb_time = function ($seconds) {
    $seconds = (int) $seconds;
    foreach (array(3600 => 'hour', 60 => 'minute') as $size => $unit) {
        if ($seconds >= $size) {
            $n = (int) round($seconds / $size);
            return $n . ' ' . $unit . ($n == 1 ? '' : 's');
        }
    }
    return $seconds . ' seconds';
};
$pb_epic_ready = (bool) pb_rows("SHOW TABLES LIKE 'bot_epic_classes'");

pb_h('epic', 'How a bot earns its epic');
if (!$pb_epic_ready) { ?>
<div class="pb-note"><b>Not set up on this server.</b> The owner has to run the files <i>utils/sql/git/bots/optional/2026_12_23_bots_epic_contracts*.sql</i> from the server source.</div>
<?php } ?>
<p>A bot of level <?= (int) pb_rule('Bots:EpicMinLevel', 60) ?> can earn the epic of its class. The epic is the bot's own: it never goes to you or to another bot.</p>
<ol class="pb-steps">
    <li><b>Start.</b> Target the bot and type <?= pb_cmd('^epic start') ?>.</li>
    <li><b>Errands.</b> It works on them whenever it is camped, also while you are offline. It needs <?= $pb_time(pb_rule('Bots:EpicErrandSeconds', 172800)) ?> of free time in all. When you call it, it tells you what it has done. It is there for every raid. In a hurry? See <a href="#pay">skip the errands</a>.</li>
    <li><b>The fight.</b> Then it names one boss. Kill it with your raid while the bot is there: healers count too, even if they never had to heal. A bot that dies in that fight still gets its due.</li>
    <li><b>The end.</b> Travel to the quest NPC it names and type <?= pb_cmd('^epic finish') ?> there. You make this trip once per class. Later bots finish anywhere.</li>
    <li>The epic is now in the vault of the bot, and it tells you the <?= pb_cmd('^vaultequip 2') ?> to put it on.</li>
</ol>
<ul>
    <li><?= pb_cmd('^epic') ?> shows where the bot stands and how much free time it still needs. <?= pb_cmd('^epic list') ?> shows all of them.</li>
    <li><b>In plain words:</b> target the bot and say &ldquo;How is your epic going?&rdquo;. It listens for &ldquo;your epic&rdquo;, with words such as start, call, finish or swap.</li>
    <li><b>Reminders:</b> a bot that waits for its boss or its turn-in reminds you when you call it, at most once an hour, and when you come to the zone where it can go on.</li>
</ul>

<?php pb_h('who', 'Every class: boss and quest NPC'); ?>
<?php
$pb_epic_rows = $pb_epic_ready ? pb_rows("SELECT c.`class`, c.`item_1`, c.`item_2`, c.`turnin_where`, i.`Name` AS `item_name`, j.`Name` AS `item_name_2`, b.`npc_type_id`, b.`name` AS `boss`, b.`zone_name`, b.`triggered`
    FROM `bot_epic_classes` c
    LEFT JOIN `items` i ON i.`id` = c.`item_1`
    LEFT JOIN `items` j ON j.`id` = c.`item_2`
    LEFT JOIN `bot_epic_bosses` b ON b.`class` = c.`class` AND b.`sort` = (SELECT MIN(s.`sort`) FROM `bot_epic_bosses` s WHERE s.`class` = c.`class`)
    WHERE c.`enabled` = 1 ORDER BY c.`class`") : array();
$pb_epic_names = array(1 => 'Warrior', 2 => 'Cleric', 3 => 'Paladin', 4 => 'Ranger', 5 => 'Shadow Knight', 6 => 'Druid', 7 => 'Monk', 8 => 'Bard', 9 => 'Rogue', 10 => 'Shaman', 11 => 'Necromancer', 12 => 'Wizard', 13 => 'Magician', 14 => 'Enchanter');
?>
<table class="pb-table">
    <thead><tr><th>Class</th><th>Epic</th><th>First boss</th><th>Finish with</th></tr></thead>
    <tbody>
    <?php foreach ($pb_epic_rows as $row) { ?>
        <tr>
            <td class="pb-nowrap"><b><?= $pb_epic_names[(int) $row['class']] ?></b></td>
            <td><?= pb_item($row['item_1'], $row['item_name']) ?><?= $row['item_2'] ? '<br>' . pb_item($row['item_2'], $row['item_name_2']) : '' ?></td>
            <td><?= $row['npc_type_id'] ? pb_npc($row['npc_type_id'], $row['boss']) . ', ' . htmlspecialchars($row['zone_name']) : '' ?><?= $row['triggered'] ? '<br>Call it with ' . pb_cmd('^epic summon') : '' ?></td>
            <td><?= htmlspecialchars($row['turnin_where']) ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
<p>That is the boss for your first bot of a class. A second bot of the same class gets another boss. The bot always names its own, and tells you the way.</p>

<?php pb_h('fight', 'The fight'); ?>
<ul>
    <li><b>Some bosses have to be called.</b> The table shows which. Take the raid to the place the bot names and type <?= pb_cmd('^epic summon') ?>. If you lose, you can call the boss again after <?= $pb_time(pb_rule('Bots:EpicSummonCooldownSeconds', 86400)) ?>. A called boss carries no loot.</li>
    <li><b>Two fights in one:</b> when Zordak Ragefire falls, the dragon he really is takes his place. When Vorash falls, Xenevorash comes. Only the second death counts, so be ready for it: the dragon can fear your raid the moment he appears.</li>
    <li>One kill counts for one bot, the one that started first. The same boss counts for you again after <?= $pb_time(pb_rule('Bots:EpicBossCooldownSeconds', 86400)) ?>.</li>
</ul>

<?php pb_h('classes', 'Good to know for your class'); ?>
<ul>
    <li><b>Warriors</b> get the two swords. <?= pb_cmd('^epic swap') ?> turns them into the two-hander, and back. Wear both swords, or none, when you do it.</li>
    <li><b>Paladins</b> finish with Irak Altil, who wanders the Plane of Fear. Do not kill him: he takes 8 hours to come back.</li>
    <li><b>Rangers</b> get two swords: Earthcaller for the main hand, Swiftwind for the off hand.</li>
    <li><b>Shadow Knights</b> can finish right after the fight: Marl Kastane comes to where Lhranc falls. He also lives in Toxxulia Forest.</li>
    <li><b>Magicians</b> finish in the Plane of Sky. Go to Kihun Solstin there and type <?= pb_cmd('^epic finish') ?>: he calls the Master of Elements, who stays for 3 minutes. The bot tells you where he stands. Walk there and type it again.</li>
</ul>

<?php pb_h('pay', 'Skip the errands'); ?>
<p><?= pb_cmd('^epic pay') ?> tells what it costs, <?= pb_cmd('^epic pay confirm') ?> pays.<?php $pb_skip = (int) pb_rule('Bots:EpicSkipCost', 10000); ?> The bot then buys its pieces from other adventurers<?= $pb_skip ? ' with ' . number_format($pb_skip) . ' of your platinum' : ', for nothing' ?>. You still have to win the fight. It is free for a class whose real epic quest you have finished yourself.</p>

<?php pb_h('limits', 'Limits'); ?>
<ul>
    <li><?= (int) pb_rule('Bots:EpicMaxContracts', 3) ?> of your bots can be on errands at once. A bot gives up its place when you call it after its errands. If you have finished the real epic quest of a class yourself, its bots do not count.</li>
</ul>

<?php pb_h('epicuse', 'Epics a bot has to click'); ?>
<p>Some epics work just by being worn. The epics of eight classes have to be clicked, and a bot that wears one does it by itself. It costs no mana.</p>
<table class="pb-table">
    <tr><th>Class</th><th>What the bot does with it</th></tr>
    <tr><td>Cleric</td><td>Resurrects you with the Water Sprinkler after the fight. Never during one: clerics stay on their heals.</td></tr>
    <tr><td>Enchanter</td><td>Gives Speed of the Shissar, 66% haste for 30 minutes, to everyone who swings a weapon. It no longer spends mana on its own haste spells, and between fights other enchanters and shamans leave haste to it too. A stronger haste that is already there stays until it runs out.</td></tr>
    <tr><td>Wizard</td><td>Keeps Barrier of Force on itself between fights.</td></tr>
    <tr><td>Druid, shaman, necromancer</td><td>Puts its damage over time spell on a mob that will live long enough. A druid or shaman waits while someone needs healing.</td></tr>
    <tr><td>Monk</td><td>Renews Celestial Tranquility (40% haste, attack and armor) all through a fight. It takes the place of Strength of Nature and similar attack buffs, so a monk that has one of those and a haste of 40% or more keeps them and does not click.</td></tr>
    <tr><td>Magician</td><td>Summons the elemental of the Orb of Mastery between fights, in place of a normal pet. Each time, it has to cast Summon Orb to charge the orb again, for 500 mana and at most once in 5 minutes. A pet you chose with <?= pb_cmd('^petsettype') ?> is respected.</td></tr>
</table>
<ul>
    <li><?= pb_cmd('^epic use off') ?> stops this for the bot you target. It then uses its epic only when you order it with <?= pb_cmd('^clickitem 13') ?> (12 for the fists of a monk). An enchanter casts its own hastes again.</li>
    <li><?= pb_cmd('^epic use on') ?> lets it decide again. The bot remembers your choice when you camp it, and <?= pb_cmd('^epic use') ?> alone tells how it is set.</li>
</ul>
<?php
$print_buffer .= pb_end($route);
