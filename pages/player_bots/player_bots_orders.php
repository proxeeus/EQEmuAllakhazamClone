<?php
$page_title = 'Giving Orders to Bots';

pb_begin($route, 'Most of the time bots need no orders. When you want something, there are three ways to say it: plain words in chat, a tell to one bot, or a command.', array(
    'chat'     => 'Plain words in chat',
    'tells'    => 'Asking one bot by tell',
    'commands' => 'Commands',
    'who'      => 'Which bots a command means',
    'fight'    => 'Fight, wait, stay',
    'travel'   => 'Ports, speed and other travel help',
    'heal'     => 'Cures, resurrection, evacuation',
    'voice'    => 'What bots say',
    'guild'    => 'Bots in your guild',
    'hotkeys'  => 'Orders worth a hotkey',
));
?>

<?php pb_h('chat', 'Plain words in chat'); ?>
<p>Say these in group chat, raid chat, /say, or a tell to any of your bots. The words have to be the whole message. &ldquo;ok&rdquo; and &ldquo;bots&rdquo; in front of them are fine.</p>
<table class="pb-table">
    <thead><tr><th>Say</th><th>What the bots do</th></tr></thead>
    <tbody>
        <tr><td><?= pb_cmd('pull') ?></td><td>Bring your target to you or to the camp.</td></tr>
        <tr><td><?= pb_cmd('stop') ?></td><td>Call the pullers back and pull nothing more until you say <i>pull</i>.</td></tr>
        <tr><td><?= pb_cmd('camp here') ?></td><td>Make camp where you stand.</td></tr>
        <tr><td><?= pb_cmd('follow me') ?></td><td>Break camp and follow you.</td></tr>
        <tr><td><?= pb_cmd('pull anyway') ?></td><td>Pull a boss although they are not ready.</td></tr>
        <tr><td><?= pb_cmd('pull further') ?> <?= pb_cmd('pull closer') ?></td><td>Look for mobs 100 further out, or 100 less.</td></tr>
        <tr><td><?= pb_cmd('bring them') ?> <?= pb_cmd('keep trying') ?></td><td>Tell a splitting monk to bring the whole pack, or to go on splitting.</td></tr>
    </tbody>
</table>
<p>More about these in <?= pb_page('player_bots_pulling', 'Camps and pulling') ?>.</p>

<?php pb_h('tells', 'Asking one bot by tell'); ?>
<p>The best way to get a spell. You choose who casts it, and the bot answers: yes, or why not. It works for you and for every player in the bot's group or raid. &ldquo;please&rdquo; is optional. <?= pb_cmd('/tell Mirelle help') ?> lists what a bot understands.</p>
<table class="pb-table">
    <thead><tr><th>Ask for</th><th>You get</th><th>Ask</th></tr></thead>
    <tbody>
        <tr><td><?= pb_cmd('/tell Mirelle sow') ?></td><td>Run speed</td><td>Shaman 9, druid 14, ranger 30</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle invis') ?></td><td>Invisibility</td><td>Enchanter, magician, wizard, shaman, druid, ranger</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle ivu') ?></td><td>Invisibility to undead</td><td>Cleric, enchanter, necromancer, paladin, shadow knight</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle see invis') ?></td><td>See invisible</td><td>Enchanter, wizard, magician, druid, ranger</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle lev') ?></td><td>Levitation</td><td>Druid, shaman, enchanter, wizard, ranger</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle breath') ?></td><td>Water breathing</td><td>Druid 9, enchanter 12, shaman 14, ranger 22</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle heal') ?></td><td>A heal</td><td>Any healer</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle buff') ?></td><td>A buff you are missing. Ask again for the next.</td><td>Any buffer</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle rez') ?></td><td>Your corpse resurrected, if it is near. Add a name for another player or a fallen bot.</td><td>Cleric 29, paladin 49, necromancer 53</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle port list') ?></td><td>The places it can take you to</td><td>Druid and wizard 29</td></tr>
        <tr><td><?= pb_cmd('/tell Mirelle port dreadlands') ?></td><td>The group ported there. Part of the name is enough.</td><td>Druid, wizard</td></tr>
    </tbody>
</table>
<p>The usual answers when it does not work:</p>
<ul>
    <li><b>&ldquo;Busy, ask me again after this.&rdquo;</b> It is fighting or casting.</li>
    <li><b>&ldquo;... only reaches my own group.&rdquo;</b> Its best spell of that kind is a group spell, and in a raid you are in another group. Move with <?= pb_cmd('^raidgroup') ?>, or ask someone else.</li>
    <li><b>&ldquo;Come closer.&rdquo;</b> and <b>&ldquo;Not enough mana for that.&rdquo;</b></li>
</ul>
<div class="pb-note"><b>Your own bots only.</b> A PlayerBot that belongs to nobody chats about buffs and ports but never casts them.</div>

<?php pb_h('commands', 'Commands'); ?>
<ul>
    <li>Type them in the normal chat line. They start with <b>^</b> and nobody else sees them.</li>
    <li>Command names are lower case and must be complete. There is no guessing: <i>^Spawn</i> or <i>^spaw</i> does nothing.</li>
    <li>Words such as <i>spawned</i>, <i>on</i> or <i>fire</i> are lower case too. Bot names may be written either way.</li>
    <li><?= pb_cmd('^help pull') ?> lists the commands with &ldquo;pull&rdquo; in their name. Most commands explain themselves when you add <i>help</i>: <?= pb_cmd('^pull help') ?>.</li>
    <li>All of them are in the <?= pb_page('player_bots_commands', 'command reference') ?>.</li>
</ul>

<?php pb_h('who', 'Which bots a command means'); ?>
<p>Many commands take a word at the end that says which bots you mean. Without one, it is the bot you target.</p>
<table class="pb-table">
    <thead><tr><th>Word</th><th>Means</th><th>Example</th></tr></thead>
    <tbody>
        <tr><td><b>target</b></td><td>The bot you target. Usually the default.</td><td><?= pb_cmd('^guard') ?></td></tr>
        <tr><td><b>byname</b> <i>name</i></td><td>That bot</td><td><?= pb_cmd('^botsummon byname Borgut') ?></td></tr>
        <tr><td><b>ownergroup</b></td><td>Your bots in your group. In a raid: in your raid group.</td><td><?= pb_cmd('^hold ownergroup') ?></td></tr>
        <tr><td><b>ownerraid</b></td><td>All your bots in your raid</td><td><?= pb_cmd('^casterrange 40 ownerraid') ?></td></tr>
        <tr><td><b>namesgroup</b> <i>name</i></td><td>In a raid: everyone in that bot's raid group</td><td><?= pb_cmd('^hold namesgroup Borgut') ?></td></tr>
        <tr><td><b>byclass</b> <i>number</i></td><td>All your bots of a class</td><td><?= pb_cmd('^hold byclass 12') ?></td></tr>
        <tr><td><b>spawned</b></td><td>All your bots in the zone</td><td><?= pb_cmd('^botsummon spawned') ?></td></tr>
    </tbody>
</table>
<p>Class numbers: 1 warrior, 2 cleric, 3 paladin, 4 ranger, 5 shadow knight, 6 druid, 7 monk, 8 bard, 9 rogue, 10 shaman, 11 necromancer, 12 wizard, 13 magician, 14 enchanter.</p>
<p>Not every command takes every word. If one does not fit, the bots tell you that nothing matches.</p>

<?php pb_h('fight', 'Fight, wait, stay'); ?>
<table class="pb-table">
    <thead><tr><th>Order</th><th>What it does</th><th>Undo</th></tr></thead>
    <tbody>
        <tr><td><?= pb_cmd('^attack') ?></td><td>Attack your target: the main tank goes at once, the others when it has its lead (3 seconds in a group, 8 in a raid). A mob a monk is still pulling becomes the fight at once.</td><td></td></tr>
        <tr><td><?= pb_cmd('^attack now') ?></td><td>Everybody at once. For something that dies in seconds, or when you tank and want them in.</td><td></td></tr>
        <tr><td><?= pb_cmd('^hold spawned') ?></td><td>They do not attack anything, not even to defend you.</td><td><?= pb_cmd('^hold clear spawned') ?></td></tr>
        <tr><td><?= pb_cmd('^guard') ?></td><td>The bot stays on its spot, defends you from there and returns to it.</td><td><?= pb_cmd('^guard clear') ?></td></tr>
        <tr><td><?= pb_cmd('^botsummon spawned') ?></td><td>All of them appear next to you and forget whom they were fighting.</td><td></td></tr>
        <tr><td><?= pb_cmd('^suspend') ?></td><td>The bot does nothing at all.</td><td><?= pb_cmd('^release') ?></td></tr>
        <tr><td><?= pb_cmd('^botstance 1') ?></td><td>Passive: it neither fights nor heals. See <?= pb_page('player_bots_classes', 'stances', 'stances') ?>.</td><td><?= pb_cmd('^botstance 2') ?></td></tr>
        <tr><td><?= pb_cmd('^casterrange 60 spawned') ?></td><td>How far from the mob casters stand, from 0 to 300. 0 is a distance fit for each class, between 34 and 54, and 60 to 70 for a raid&rsquo;s healers.</td><td></td></tr>
    </tbody>
</table>

<?php pb_h('travel', 'Ports, speed and other travel help'); ?>
<p>Tells are the easy way, see above. As commands, the first of your bots that can does it. Clear your target first: with a monster targeted, these commands find nobody.</p>
<ul>
    <li><?= pb_cmd('^circle dreadlands') ?> (druid) and <?= pb_cmd('^portal dreadlands') ?> (wizard) want the short name of the zone, in lower case. The bot must be in your group.</li>
    <li><?= pb_cmd('^sow') ?> runs outdoors only, and <?= pb_cmd('^sow group') ?> needs a druid of 39.</li>
    <li><?= pb_cmd('^invis living') ?>, <?= pb_cmd('^invis undead') ?>, <?= pb_cmd('^lev') ?>, <?= pb_cmd('^eb') ?> for invisibility, levitation and water breathing.</li>
    <li><?= pb_cmd('^bind') ?> binds you where you stand. <?= pb_cmd('^gate') ?> has a wizard of 50 send you to your bind point.</li>
    <li><?= pb_cmd('^picklock') ?> has a rogue or bard open the doors right next to you.</li>
</ul>
<h3>Where ports go</h3>
<table class="pb-table" style="width:auto">
    <thead><tr><th>Place</th><th>Short name</th><th class="pb-num">Druid</th><th class="pb-num">Wizard</th></tr></thead>
    <tbody>
    <?php
    // Group teleports the bots use: spells of the era (ids up to 2010) with a zone, for druid or wizard.
    $pb_ports = array();
    foreach (pb_rows(
        "SELECT s.`teleport_zone` AS `zone`, MIN(z.`long_name`) AS `long_name`, MIN(NULLIF(s.`classes6`, 255)) AS `dru`, MIN(NULLIF(s.`classes12`, 255)) AS `wiz`
         FROM `spells_new` s JOIN `zone` z ON z.`short_name` = s.`teleport_zone` AND z.`version` = 0
         WHERE s.`id` BETWEEN 2 AND 2010 AND s.`targettype` = 3 AND 83 IN (s.`effectid1`, s.`effectid2`, s.`effectid3`) AND (s.`classes6` <= 60 OR s.`classes12` <= 60)
         GROUP BY s.`teleport_zone` ORDER BY MIN(z.`long_name`)"
    ) as $p) {
        echo '<tr><td><a href="?a=zone&name=' . $p['zone'] . '">' . htmlspecialchars($p['long_name']) . '</a></td><td>' . $p['zone'] . '</td><td class="pb-num">'
            . ($p['dru'] ?: '-') . '</td><td class="pb-num">' . ($p['wiz'] ?: '-') . '</td></tr>';
    }
    ?>
    </tbody>
</table>
<p>The level is that of the druid or wizard. From 39 on, <?= pb_cmd('^circle skyfire') ?> and <?= pb_cmd('^circle emeraldjungle') ?>, or <?= pb_cmd('^portal') ?> with the same names, reach two more places that tells do not offer.</p>

<?php pb_h('heal', 'Cures, resurrection, evacuation'); ?>
<ul>
    <li><b>Cures in a fight are yours to order.</b> Between fights the healers cure poison and disease by themselves. Target who is ill and type <?= pb_cmd('^cure poison') ?>, <?= pb_cmd('^cure disease') ?> or <?= pb_cmd('^cure blindness') ?>. Without a target it is for you.</li>
    <li>Resurrection after a fight is automatic, for bots and for you. Target a corpse and type <?= pb_cmd('^revive') ?> to order one.</li>
    <li><?= pb_cmd('^evac') ?> has a druid or wizard of level 57 take the group to the safe spot of the zone.</li>
    <li><?= pb_cmd('^resist fire') ?> (cold, poison, disease, magic) puts that resist on you or your target.</li>
</ul>

<?php pb_h('voice', 'What bots say'); ?>
<p>Calls that matter, such as &ldquo;Medding&rdquo;, &ldquo;Out of mana.&rdquo;, &ldquo;Runner!&rdquo; or &ldquo;Too many!&rdquo;, always come. Small talk is a separate thing and off for a new recruit:</p>
<ul>
    <li><?= pb_cmd('^chat on') ?> for the bot you target, <?= pb_cmd('^chatall on') ?> for all that are out. <?= pb_cmd('^chatstatus') ?> shows who talks.</li>
    <li>A bot with chat on answers in group chat and zone chat, congratulates you on a level, and answers <?= pb_cmd('mana check') ?> with its real mana.</li>
    <li>Bots also talk to each other: short conversations about the zone you are in, the monster you just killed, their gear, or you. Say something while they talk and they let you speak first.</li>
    <li>In a raid, the working lines of your bots (pulling, resurrecting) come to you as tells.</li>
</ul>

<?php pb_h('guild', 'Bots in your guild'); ?>
<ul>
    <li>No guild yet? <?= pb_cmd('#guildcreate My Guild') ?> makes one with you as its leader.</li>
    <li><?= pb_cmd('^guildinvite') ?> takes the bot you target into it, <?= pb_cmd('^guildinvite all') ?> every bot you own. The invite button works on a bot too. <?= pb_cmd('^guildremove') ?> undoes it.</li>
    <li>Bots with chat on use guild chat. They answer you, congratulate, complain about loot, and every guild member reads it in any zone.</li>
</ul>

<?php pb_h('hotkeys', 'Orders worth a hotkey'); ?>
<table class="pb-table" style="width:auto">
    <tbody>
        <tr><td><?= pb_cmd('^attack') ?></td><td>Attack my target, tank first</td></tr>
        <tr><td><?= pb_cmd('^pull') ?></td><td>Bring me that</td></tr>
        <tr><td><?= pb_cmd('^pull cancel') ?></td><td>Come back</td></tr>
        <tr><td><?= pb_cmd('^setcamp') ?></td><td>Camp here</td></tr>
        <tr><td><?= pb_cmd('^setcamp clear') ?></td><td>Follow me</td></tr>
        <tr><td><?= pb_cmd('^botsummon spawned') ?></td><td>Everyone to me</td></tr>
        <tr><td><?= pb_cmd('^ready') ?></td><td>Can we go?</td></tr>
        <tr><td><?= pb_cmd('^evac') ?></td><td>Out of here (57+)</td></tr>
    </tbody>
</table>
<?php
$print_buffer .= pb_end($route);
