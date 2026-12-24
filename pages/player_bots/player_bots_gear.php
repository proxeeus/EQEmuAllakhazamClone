<?php
$page_title = 'Bot Gear and the Vault';

pb_begin($route, 'A recruit comes equipped. Whatever you add is still yours, and whatever it came with stays with it.', array(
    'give'   => 'Give a bot an item',
    'slots'  => 'Slot numbers',
    'rules'  => 'What a bot can wear',
    'take'   => 'Take an item back',
    'vault'  => 'Yours or theirs: the vault',
    'epic'   => 'Epics',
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

<?php pb_h('epic', 'Epics'); ?>
<p>Your bots can earn the epic of their class. That has its own chapter: <?= pb_page('player_bots_epics', 'Epics') ?>. Any of them can also earn the <?= pb_page('player_bots_ring', '10th Coldain ring') ?> and the last <?= pb_page('player_bots_shawl', 'Coldain prayer shawl') ?>.</p>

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
