<?php
$page_title = 'Getting Started with Bots';

$pb_gap   = (int) pb_rule('PlayerBots:InviteLevelGap', 5);
$pb_limit = (int) pb_rule('Bots:SpawnLimit', 71);
$pb_owned = (int) pb_rule('Bots:CreationLimit', 150);

pb_begin($route, 'From the first recruit to the first hunt.', array(
    'find'    => 'Find a PlayerBot',
    'invite'  => 'Recruit it',
    'who'     => 'Whom to recruit first',
    'group'   => 'Group up',
    'hunt'    => 'Hunt',
    'daily'   => 'Coming and going',
    'limits'  => 'Limits',
));
?>

<?php pb_h('find', 'Find a PlayerBot'); ?>
<p>They stand and roam in most zones where players hunted, and in many cities. <?= pb_page('player_bots_world', 'PlayerBots in the world', 'where') ?> lists every zone with their number and levels. They have blue names like players. Hail one and it answers, and if it is on the road it offers to join you.</p>
<p>East Commonlands is the best place to start looking: it has more of them than any other zone.</p>

<?php pb_h('invite', 'Recruit it'); ?>
<ol class="pb-steps">
    <li>Get out of combat, and stand up if you are feigning death.</li>
    <li>Target the PlayerBot. It has to be within <?= $pb_gap ?> levels of you, up or down.</li>
    <li>Type <?= pb_cmd('^invite') ?>. If its name is already taken, give it another: <?= pb_cmd('^invite Borgut') ?>. At least four letters, only the first one a capital.</li>
</ol>
<p>It disappears from the world and stands next to you as your own bot. Same name, race, class, face and gear. What changes:</p>
<ul>
    <li><b>Its level becomes yours,</b> and stays yours from now on. It goes up when you do.</li>
    <li>It has the real stats of a player and all the spells of its class up to that level.</li>
    <li>It stops chatting. <?= pb_cmd('^chat on') ?> gives it its voice back.</li>
    <li><b>It is not in your group yet.</b> See below.</li>
</ul>
<p>It is refused while you feign death, and when you already have <?= $pb_limit ?> bots out.</p>

<?php pb_h('who', 'Whom to recruit first'); ?>
<table class="pb-table">
    <thead><tr><th>If you play</th><th>Recruit first</th></tr></thead>
    <tbody>
        <tr><td>Warrior, paladin or shadow knight</td><td>Cleric, then shaman, enchanter, and two for damage</td></tr>
        <tr><td>Cleric</td><td>Warrior, then shaman, enchanter, and two for damage</td></tr>
        <tr><td>Druid</td><td>Warrior, cleric, shaman, enchanter, and one for damage</td></tr>
        <tr><td>Shaman</td><td>Warrior, cleric, enchanter, and two for damage</td></tr>
        <tr><td>Enchanter</td><td>Warrior, cleric, and three for damage</td></tr>
        <tr><td>Bard</td><td>Warrior, cleric, shaman, and two for damage</td></tr>
        <tr><td>Any other</td><td>Warrior, cleric, shaman, enchanter, and one more for damage</td></tr>
    </tbody>
</table>
<p>For damage, a rogue, wizard, monk, magician, ranger or necromancer will do. A monk or a ranger is worth it for pulling. What each one does as a bot is in the <?= pb_page('player_bots_classes', 'class guide') ?>.</p>

<?php pb_h('group', 'Group up'); ?>
<ul>
    <li><?= pb_cmd('^party') ?> does it for you. It looks at your class and at who is with you, and brings in a tank, a cleric, a slower, crowd control and then damage from the bots you own that are not out yet. It says which roles it could not fill.</li>
    <li>By hand: <?= pb_cmd('^spawn Borgut') ?>, target the bot, and <?= pb_cmd('/invite') ?> it like a player.</li>
</ul>
<p>Keep every bot that is out in your group. If one outside the group does the most damage to a mob, you get no experience for it, and when you zone it stays behind.</p>

<?php pb_h('hunt', 'Hunt'); ?>
<p>There is nothing to switch on. The bots choose a main tank, follow you, and fight what you fight.</p>
<ul>
    <li>Attack a mob, or target it and say <?= pb_cmd('pull') ?> in group chat to have it brought to you.</li>
    <li>Staying in one place? Stand there and say <?= pb_cmd('camp here') ?>. Say <?= pb_cmd('follow me') ?> when you move on.</li>
    <li>Rest when they do. One of them says &ldquo;Medding&rdquo; when somebody is low, and &ldquo;Ready.&rdquo; when they can go on.</li>
    <li><?= pb_cmd('^botreport') ?> shows their health and mana.</li>
</ul>
<p>What happens in a fight is in <?= pb_page('player_bots_group', 'Group play') ?>, how to give orders in <?= pb_page('player_bots_orders', 'Giving orders') ?>.</p>

<?php pb_h('daily', 'Coming and going'); ?>
<ul>
    <li><b>Zoning:</b> bots in your group or raid come along. Bots that are out but not grouped log out.</li>
    <li><b>Logging out:</b> your bots leave with you and your group ends. Next time, <?= pb_cmd('^party') ?> builds one again. A raid is remembered and comes back by itself.</li>
    <li><b>Sending one away:</b> target it and type <?= pb_cmd('^botcamp') ?>. <?= pb_cmd('^spawn Borgut') ?> calls it back, anywhere, at full health and mana.</li>
    <li><b>Your bots:</b> <?= pb_cmd('^botlist') ?> prints them.</li>
</ul>
<div class="pb-note"><b>For good:</b> <?= pb_cmd('^botdelete') ?> destroys the bot you target with the gear it came with and its vault. It refuses while the bot still wears something you gave it. If the bot has its epic, its Coldain ring or its prayer shawl, or is working on one, it warns you first.</div>

<?php pb_h('limits', 'Limits'); ?>
<ul>
    <li><?= number_format($pb_owned) ?> bots can be created.</li>
    <li><?= $pb_limit ?> bots can be out at the same time.</li>
    <li>Bots belong to the character that recruited them.</li>
</ul>
<?php
$print_buffer .= pb_end($route);
