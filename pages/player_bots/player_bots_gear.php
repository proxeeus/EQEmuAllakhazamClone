<?php
$page_title = 'Bot Gear and the Vault';

pb_begin($route, 'A recruit comes equipped. Whatever you add is still yours, and whatever it came with stays with it.', array(
    'give'   => 'Give a bot an item',
    'slots'  => 'Slot numbers',
    'rules'  => 'What a bot can wear',
    'take'   => 'Take an item back',
    'vault'  => 'Yours or theirs: the vault',
    'epic'   => 'How a bot earns its epic',
    'loot'   => 'Who needs this loot?',
    'web'    => 'The Bot Roster web page',
    'weapons'=> 'Weapons, bows and arrows',
));
?>

<?php pb_h('give', 'Give a bot an item'); ?>
<ol class="pb-steps">
    <li>Get yourself and the bot out of combat, and target the bot.</li>
    <li>Pick up the item, so that it hangs on your cursor.</li>
    <li>Type <?= pb_cmd('^invgive') ?>.</li>
</ol>
<p>The bot puts it on and says that it accepted it. It uses an empty slot if one fits, otherwise it replaces what it wears there. You can choose the slot by its number: <?= pb_cmd('^invgive 14') ?> puts a weapon in the off hand. You can also name the bot instead of targeting it: <?= pb_cmd('^invgive byname Borgut') ?>.</p>
<div class="pb-note"><b>The trade window does not work.</b> With the 2001 client, trading with your own bot does nothing and says nothing. Use the cursor and <?= pb_cmd('^invgive') ?>. NO DROP items work this way too.</div>

<?php pb_h('slots', 'Slot numbers'); ?>
<table class="pb-table">
    <tbody>
    <?php
    $pb_slots = array(1 => 'Ear', 2 => 'Head', 3 => 'Face', 4 => 'Other ear', 5 => 'Neck', 6 => 'Shoulders', 7 => 'Arms', 8 => 'Back', 9 => 'Wrist', 10 => 'Other wrist',
        11 => 'Range', 12 => 'Hands', 13 => 'Primary', 14 => 'Secondary', 15 => 'Finger', 16 => 'Other finger', 17 => 'Chest', 18 => 'Legs', 19 => 'Feet', 20 => 'Waist', 22 => 'Ammo');
    foreach (array_chunk($pb_slots, 7, true) as $line) {
        echo '<tr>';
        foreach ($line as $n => $name) {
            echo '<td><b>' . $n . '</b> ' . $name . '</td>';
        }
        echo '</tr>';
    }
    ?>
    </tbody>
</table>

<?php pb_h('rules', 'What a bot can wear'); ?>
<ul>
    <li>Its class and race must be able to use the item, and its level must be high enough. Deity does not matter.</li>
    <li>It cannot wear two of the same LORE item.</li>
    <li>It takes only things it can wear. Bags, food, scrolls and quest items stay with you.</li>
    <li>A bot that is refused something says why, and the item goes back to you.</li>
</ul>

<?php pb_h('take', 'Take an item back'); ?>
<ol class="pb-steps">
    <li>Target the bot and type <?= pb_cmd('^invlist') ?>. It prints every slot with its number.</li>
    <li><?= pb_cmd('^invremove 13') ?> takes off what is in that slot. If you gave it, it lands on your cursor.</li>
</ol>

<?php pb_h('vault', 'Yours or theirs: the vault'); ?>
<table class="pb-table">
    <thead><tr><th>The item</th><th>Taken off or replaced, it goes</th></tr></thead>
    <tbody>
        <tr><td><b>You gave it to the bot</b></td><td>back to you</td></tr>
        <tr><td><b>The bot came with it</b></td><td>into that bot's own vault</td></tr>
    </tbody>
</table>
<p>So you can try gear on a recruit without losing anything, but its own things can never be sold or given to another bot.</p>
<ul>
    <li><?= pb_cmd('^vaultlist') ?> prints the vault of the bot you target, with numbers.</li>
    <li><?= pb_cmd('^vaultequip 2') ?> puts number 2 back on. Add a slot number to choose the slot: <?= pb_cmd('^vaultequip 2 14') ?>.</li>
</ul>

<?php
pb_h('epic', 'How a bot earns its epic');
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
if (!pb_rows("SHOW TABLES LIKE 'bot_epic_classes'")) { ?>
<div class="pb-note"><b>Not set up on this server.</b> The owner has to run <i>utils/sql/git/bots/optional/2026_12_23_bots_epic_contracts.sql</i> from the server source.</div>
<?php } else {
    $pb_epic_names = array(1 => 'warriors', 2 => 'clerics', 3 => 'paladins', 4 => 'rangers', 5 => 'Shadow Knights', 6 => 'druids', 7 => 'monks', 8 => 'bards', 9 => 'rogues', 10 => 'shamans', 11 => 'necromancers', 12 => 'wizards', 13 => 'magicians', 14 => 'enchanters');
    $pb_epic_open = array();
    foreach (pb_rows("SELECT class FROM bot_epic_classes WHERE enabled = 1 ORDER BY class") as $row) {
        if (isset($pb_epic_names[(int) $row['class']])) {
            $pb_epic_open[] = '<b>' . $pb_epic_names[(int) $row['class']] . '</b>';
        }
    }
    $pb_epic_last = array_pop($pb_epic_open);
?>
<p>A bot of level <?= (int) pb_rule('Bots:EpicMinLevel', 60) ?> can earn the epic of its class. It does the errands, your raid wins one real fight, and the epic is the bot's own: it never goes to you or to another bot. For now this works for <?= $pb_epic_open ? implode(', ', $pb_epic_open) . ' and ' . $pb_epic_last : $pb_epic_last ?>.</p>
<ol class="pb-steps">
    <li><b>Start.</b> Target the bot and type <?= pb_cmd('^epic start') ?>.</li>
    <li><b>Errands.</b> It works on them whenever it is camped, also while you are offline. It needs <?= $pb_time(pb_rule('Bots:EpicErrandSeconds', 172800)) ?> of free time in all. When you call it, it tells you what it has done. It is there for every raid.</li>
    <li><b>The fight.</b> Then it names one boss. Kill it with the bot in the fight. A bot that dies in that fight still gets its due.</li>
    <li><b>The end.</b> Travel to the quest NPC it names and type <?= pb_cmd('^epic finish') ?> there. You make this trip once per class. Later bots finish anywhere.</li>
    <li>The epic is now in the vault of the bot, and it tells you the <?= pb_cmd('^vaultequip 2') ?> to put it on.</li>
</ol>
<ul>
    <li><?= pb_cmd('^epic') ?> shows where the bot stands and how much free time it still needs. <?= pb_cmd('^epic list') ?> shows all of them.</li>
    <li><b>Reminders:</b> a bot that waits for its boss or its turn-in reminds you when you call it, at most once an hour, and when you come to the zone where it can go on.</li>
    <li><b>Some bosses have to be called:</b> General V`ghera for rogues, Lhranc for Shadow Knights and Miragul for paladins. Take the raid to the place the bot names and type <?= pb_cmd('^epic summon') ?>. If you lose, you can call the boss again after <?= $pb_time(pb_rule('Bots:EpicSummonCooldownSeconds', 86400)) ?>. A called boss carries no loot.</li>
    <li><b>Shadow Knights</b> can finish right after the fight: Marl Kastane comes to where Lhranc falls. He also lives in Toxxulia Forest.</li>
    <li><b>Paladins</b> finish with Irak Altil, who wanders the Plane of Fear. Do not kill him: he takes 8 hours to come back.</li>
    <li><b>Rangers</b> get two swords: Earthcaller for the main hand, Swiftwind for the off hand.</li>
    <li><b>Warriors</b> get the two swords. <?= pb_cmd('^epic swap') ?> turns them into the two-hander, and back. Wear both swords, or none, when you do it.</li>
    <li><?= (int) pb_rule('Bots:EpicMaxContracts', 3) ?> of your bots can be on errands at once. A bot gives up its place when you call it after its errands. If you have finished the real epic quest of a class yourself, its bots do not count.</li>
    <li>One kill counts for one bot, the one that started first. The same boss counts for you again after <?= $pb_time(pb_rule('Bots:EpicBossCooldownSeconds', 86400)) ?>.</li>
</ul>
<?php } ?>

<?php pb_h('loot', 'Who needs this loot?'); ?>
<p>Bots do not loot. When something dies that carries an item one of them could use, the one that gains the most says so: &ldquo;That ... would be an upgrade for me (chest).&rdquo; Loot it and hand it over with <?= pb_cmd('^invgive') ?>.</p>
<p>They compare armor class, health, mana, stats and weapon damage, and only speak up for a clear gain. They do not mention NO DROP items, and they do not judge effects such as haste or a proc. Think for them there.</p>

<?php pb_h('web', 'The Bot Roster web page'); ?>
<p>The <a href="/botroster/" target="_blank">Bot Roster</a> shows all your bots with their gear and vaults, and lets you dress them by clicking. Log in with your game account. It works with the top level of your bags, not with items inside a bag you carry.</p>
<div class="pb-note"><b>Log your character out first.</b> Bots that are in the game do not notice changes made on the web page, and could mix up your items.</div>

<?php pb_h('weapons', 'Weapons, bows and arrows'); ?>
<ul>
    <li>A two-hander takes the off-hand item off, and an off-hand item takes a two-hander off.</li>
    <li>Only bots that can dual wield put a weapon in the off hand. Shields always fit.</li>
    <li>Arrows and other stacks are only accepted as a full stack.</li>
    <li>A bot with a bow and arrows can fight at range: <?= pb_cmd('^archer') ?> turns that on and off. Taking the bow or the arrows away turns it off.</li>
</ul>
<?php
$print_buffer .= pb_end($route);
