<?php
$page_title = 'PlayerBot Guide';

$pb_points = pb_rows("SELECT COUNT(DISTINCT s.`id`) AS `n`, COUNT(DISTINCT s.`zone`) AS `z` FROM `spawn2` s JOIN `spawnentry` e ON e.`spawngroupID` = s.`spawngroupID` WHERE e.`npcID` = " . (int) pb_rule('PlayerBots:PlayerBotId', 679));
$pb_points = $pb_points ? $pb_points[0] : array('n' => 0, 'z' => 0);

pb_begin($route, 'Norrath is full of adventurers here, even when you are the only one logged in. They hunt, trade, chat and die. You can recruit them, and with them play everything from a duo in Greater Faydark to a 72-man raid in the Temple of Veeshan.');
?>

<?php pb_h('two', 'Two kinds of bots'); ?>
<table class="pb-table">
    <thead><tr><th></th><th>PlayerBots</th><th>Your bots</th></tr></thead>
    <tbody>
        <tr><td><b>What they are</b></td><td>Adventurers living in the world. They belong to nobody.</td><td>Companions that belong to your character.</td></tr>
        <tr><td><b>Where from</b></td><td><?= number_format($pb_points['n']) ?> of them live in <?= (int) $pb_points['z'] ?> zones.</td><td>You recruit a PlayerBot with <?= pb_cmd('^invite') ?>.</td></tr>
        <tr><td><b>What they do</b></td><td>Hunt, trade with you, talk.</td><td>Follow you, fight, heal, buff, pull and raid.</td></tr>
        <tr><td><b>Level</b></td><td>Their own.</td><td>Always yours.</td></tr>
        <tr><td><b>Orders</b></td><td>None.</td><td>Commands that start with ^, and plain words in chat.</td></tr>
    </tbody>
</table>

<?php pb_h('start', 'Five minutes to your first group'); ?>
<ol class="pb-steps">
    <li>Find a PlayerBot within <?= (int) pb_rule('PlayerBots:InviteLevelGap', 5) ?> levels of yours. They have blue names, like players.</li>
    <li>Target it and type <?= pb_cmd('^invite') ?>. It is your bot now, with the gear it wears.</li>
    <li>Do that a few times. A tank, a cleric, a slower and someone who can mez make a good start.</li>
    <li>Type <?= pb_cmd('^party') ?>. Your group fills up with what it lacks.</li>
    <li>Attack something. The bots join in, heal, and sit down to rest after.</li>
</ol>
<p>That is all you need for normal play. The details are in <?= pb_page('player_bots_usage', 'Getting started') ?>.</p>

<?php pb_h('chapters', 'The guide'); ?>
<table class="pb-table">
    <tbody>
    <?php foreach (pb_chapters() as $r => $c) {
        if ($r == $route) {
            continue;
        }
        echo '<tr><td class="pb-nowrap"><b>' . pb_page($r, $c[0]) . '</b></td><td>' . $c[1] . '</td></tr>';
    } ?>
    </tbody>
</table>
<p>A grey box like <?= pb_cmd('^party') ?> is something to type in game. Click it to copy it. Numbers such as limits and prices are read from this server while you look at the page.</p>

<?php pb_h('why', 'Why this exists'); ?>
<p>Playing EverQuest alone on your own server means walking through beautiful, empty zones. The usual EQEmu bots help, but they start naked, and dressing one takes a long time. Dressing a raid is hopeless. PlayerBots answer both: the zones are alive, and whoever you recruit arrives with equipment that fits their level.</p>
<p>That equipment stays with the bot. You can improve it, but you cannot strip a recruit and sell its things: see <?= pb_page('player_bots_gear', 'Gear and the vault') ?>. At level <?= (int) pb_rule('Bots:EpicMinLevel', 60) ?> it can also earn the epic of its class: see <?= pb_page('player_bots_epics', 'Epics') ?>. Two more long quests it can do for itself are the <?= pb_page('player_bots_ring', '10th Coldain ring') ?> and the <?= pb_page('player_bots_shawl', 'Coldain prayer shawl') ?>.</p>
<?php
$print_buffer .= pb_end($route);
