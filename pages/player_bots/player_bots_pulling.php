<?php
$page_title = 'Camps and Pulling';

pb_begin($route, 'You decide where the camp is and what is pulled. The bots do the legwork: a puller goes out, the rest hold camp, and the tank takes the mob when it arrives.', array(
    'camp'   => 'The camp',
    'one'    => 'Pulling one mob',
    'queue'  => 'The pull queue',
    'auto'   => 'Auto-pull',
    'mood'   => 'How bold the puller is',
    'split'  => 'Splitting with a monk',
    'fdpull' => 'Splitting by hand: ^fdpull and ^fd',
    'orders' => 'All pulling orders',
));
?>

<?php pb_h('camp', 'The camp'); ?>
<p>Stand where you want to fight and type <?= pb_cmd('^setcamp') ?>, or just say <?= pb_cmd('camp here') ?>. The bots take places on a ring around that spot and every pull comes back to it.</p>
<ul>
    <li><b>It is yours alone.</b> The bots never make, move or break a camp. It stays until <?= pb_cmd('^setcamp clear') ?>, or until you say <?= pb_cmd('follow me') ?>.</li>
    <li><b>With a camp</b>, the bots fight what comes within 100 of it. They leave alone what is further out, unless you are out there hitting it yourself: then they come and help, and return to camp after.</li>
    <li><b>Without a camp</b>, they follow you in rows and fight where you fight.</li>
    <li>A bot main tank turns the mob around so that its back is to the camp.</li>
    <li>Runners are not chased more than 120 from camp. After ten seconds beyond that the fight counts as over (&ldquo;... got away.&rdquo;) and the bots rest.</li>
    <li><?= pb_cmd('^setcamp show') ?> prints the camp, the pulls under way and the queue.</li>
</ul>
<div class="pb-note"><b>Not ^camp.</b> <?= pb_cmd('^camp') ?> is short for <?= pb_cmd('^botcamp') ?>, which logs your bots out.</div>

<?php pb_h('one', 'Pulling one mob'); ?>
<p><b>You pull.</b> Set a camp, walk out, hit the mob and come back. The bots wait at camp until it is within 60. If the pull goes wrong they come to you: when you drop under 80% health, when you lose health steadily, or when it takes longer than 8 seconds.</p>
<p><b>A bot pulls.</b> Target the mob and type <?= pb_cmd('^pull') ?>, or say <?= pb_cmd('pull') ?>. The puller is chosen in this order:</p>
<ol>
    <li>the nearest free monk that can feign death</li>
    <li>a ranger, then a bard, then a rogue</li>
    <li>the main tank, if it is a bot and nothing is being fought</li>
</ol>
<p>Bots on hold, on guard or in the Passive stance never pull.</p>

<?php pb_h('queue', 'The pull queue'); ?>
<p>Each <?= pb_cmd('^pull') ?> adds your target to a line. The next free puller takes the next mob, and pulls overlap only as far as the group can hold them: one mob for the main tank, plus one for each off-tank.</p>
<ul>
    <li>A mob leaves the line when it dies, vanishes or is already fighting someone. You are told which and why.</li>
    <li><?= pb_cmd('^pull list') ?> shows the line. <?= pb_cmd('^pull cancel') ?> empties it and calls back every puller.</li>
    <li>Saying <?= pb_cmd('stop') ?> does the same and also holds auto-pull, until you say <?= pb_cmd('pull') ?> again.</li>
    <li>For a boss, the bots check first that you are ready. If not, they say why. <?= pb_cmd('^pull force') ?>, or saying <?= pb_cmd('pull anyway') ?>, overrides that.</li>
</ul>

<?php pb_h('auto', 'Auto-pull'); ?>
<p>With <?= pb_cmd('^pull auto') ?> a bot keeps bringing mobs to your camp, one at a time, for as long as you sit there.</p>
<ol class="pb-steps">
    <li>Set the camp: <?= pb_cmd('^setcamp') ?>.</li>
    <li>Turn it on: <?= pb_cmd('^pull auto') ?>. The default reach is 250, measured as walking distance from camp. <?= pb_cmd('^pull auto 400') ?> sets another (50 to 1000).</li>
    <li>Stay within 100 of the camp and stand still. Moving, fighting with auto-attack on, looting and trading all pause it.</li>
</ol>
<p>It picks the mob that gives the most experience for the time it takes: the walk, the kill, and the rest after. The bots learn those times as they fight. <?= pb_cmd('^tactics') ?> prints what they have learned.</p>

<h3>What it never pulls</h3>
<ul>
    <li>anything that cons gray, friendly locals, merchants, bankers and trainers</li>
    <li>raid targets, rare spawns, and anything that rampages</li>
    <li>a mob with more than 2.5 times the health of the zone's ordinary mobs, or a named one with more than 1.5 times</li>
    <li>in a raid, anything 5 or more levels above you, or red to you</li>
    <li>a mob that would bring more friends than the group can hold</li>
    <li>whatever you put on the never list: target it and type <?= pb_cmd('^pull never') ?>. <?= pb_cmd('^pull allow') ?> takes it off, <?= pb_cmd('^pull never list') ?> prints the list.</li>
</ul>
<p>Those are yours to pull with <?= pb_cmd('^pull') ?>.</p>

<h3>When it waits</h3>
<p>The next pull goes out when the puller, the main tank and the healers are ready. Health has to be at 80%. The mana needed depends on the mob:</p>
<table class="pb-table" style="width:auto">
    <thead><tr><th>The mob cons</th><th class="pb-num">Mana needed</th><th class="pb-num">After a bad fight</th></tr></thead>
    <tbody>
        <tr><td>Green</td><td class="pb-num">35%</td><td class="pb-num">45%</td></tr>
        <tr><td>Light blue</td><td class="pb-num">45%</td><td class="pb-num">55%</td></tr>
        <tr><td>Dark blue</td><td class="pb-num">55%</td><td class="pb-num">65%</td></tr>
        <tr><td>White</td><td class="pb-num">70%</td><td class="pb-num">80%</td></tr>
        <tr><td>Yellow</td><td class="pb-num">80%</td><td class="pb-num">90%</td></tr>
        <tr><td>Red</td><td class="pb-num">90%</td><td class="pb-num">100%</td></tr>
    </tbody>
</table>
<p><?= pb_cmd('^pull wait 60') ?> sets one bar of your own for every mob (10 to 100), <?= pb_cmd('^pull wait default') ?> goes back to the table. A bot waiting for its resurrection holds pulls for up to two minutes, and a long buff in its last 30 seconds is renewed first.</p>
<p>When nothing is up, the puller says when the next spawn is due and how far away it is. Say <?= pb_cmd('pull further') ?> or <?= pb_cmd('pull closer') ?> to move the reach by 100.</p>

<?php pb_h('mood', 'How bold the puller is'); ?>
<p>The bots remember how the last fights went, on a scale from 0 to 2 that starts at 1. <?= pb_cmd('^tactics') ?> shows it as the pulling mood.</p>
<ul>
    <li>An easy fight, where nobody died and the tank stayed above 50%, adds 0.25.</li>
    <li>A hard one, with a death or the tank under 25%, takes away 1.</li>
    <li>Under 0.5 they pull singles only and rest longer.</li>
    <li>From 1 up they chain: when the current mob is under 35% and nearly dead, and every bot has 60% health and mana, the next pull is already on its way.</li>
    <li>From 1.5 up a group also takes one more linked mob, and red mobs up to four levels above you. Raids never auto-pull red.</li>
</ul>

<?php pb_h('split', 'Splitting with a monk'); ?>
<p>A monk with feign death brings one mob out of a pack. You only have to order the pull. It tags the target and looks at who comes. If there are friends with it, the monk leads them away, feigns, waits for them to walk home at their own pace, and tags one that stands alone.</p>
<ul>
    <li><b>In a raid, bring two monks.</b> The second one waits just outside the pack and tags the loose mob while the first is still down. They swap as needed. In a group, the one monk does all of it.</li>
    <li>One of the friends coming alone is a success too. The raid kills it, and the split goes on with what is left.</li>
    <li>They do not give up. A bad room can take a long time. If the camp is too near the pack for any split to work, a monk tells you how much further back it should be.</li>
    <li>Mobs that see through feign death cannot be split. The monk says so and brings them all.</li>
    <li>Tired of waiting? Say <?= pb_cmd('bring them') ?> and the monk brings the lot. <?= pb_cmd('keep trying') ?> takes that back.</li>
</ul>

<?php pb_h('fdpull', 'Splitting by hand: ^fdpull and ^fd'); ?>
<p>For the pulls you would rather call yourself. The monk only does what you order, and answers you in tells.</p>
<ol class="pb-steps">
    <li>Target a mob and type <?= pb_cmd('^fdpull') ?>. Add a name to pick the monk: <?= pb_cmd('^fdpull Sastiz') ?>. The monk tags it and heads home with whatever follows.</li>
    <li>Too many? <?= pb_cmd('^fd') ?>. The monk drops where it is and stays down. If the feign fails, it stands still and tries again as soon as it can.</li>
    <li>Watch them walk home. When one stands apart, target it and type <?= pb_cmd('^fdpull') ?> again. The same monk gets up and goes for that one.</li>
    <li><?= pb_cmd('^fdpull cancel') ?> calls it off.</li>
</ol>
<p>The pull is over once the main tank is on the mob, or as soon as you <?= pb_cmd('^attack') ?> it. The monk keeps its hate, the tank takes it from there, and the raid joins as usual.</p>
<p>On its own the monk does one thing only: under 35% health, it feigns. Without a name, the order goes to a free monk above 35% health. The one lying down on your pull comes first, then those of your group.</p>

<?php pb_h('orders', 'All pulling orders'); ?>
<table class="pb-table">
    <thead><tr><th>Command</th><th>Said in chat</th><th>Effect</th></tr></thead>
    <tbody>
        <tr><td><?= pb_cmd('^setcamp') ?></td><td><?= pb_cmd('camp here') ?></td><td>Camp where you stand. The words also release a <i>stop</i>.</td></tr>
        <tr><td><?= pb_cmd('^setcamp clear') ?></td><td><?= pb_cmd('follow me') ?></td><td>No camp, the bots follow you.</td></tr>
        <tr><td><?= pb_cmd('^pull') ?></td><td><?= pb_cmd('pull') ?></td><td>Queue your target.</td></tr>
        <tr><td><?= pb_cmd('^pull force') ?></td><td><?= pb_cmd('pull anyway') ?></td><td>Queue a boss although the raid is not ready.</td></tr>
        <tr><td><?= pb_cmd('^pull cancel') ?></td><td><?= pb_cmd('stop') ?></td><td>Empty the queue and call the pullers back. The word also holds auto-pull.</td></tr>
        <tr><td><?= pb_cmd('^pull list') ?></td><td></td><td>Camp, pulls under way, queue.</td></tr>
        <tr><td><?= pb_cmd('^pull auto') ?></td><td></td><td>Auto-pull on. Add a reach from 50 to 1000, or <i>off</i>.</td></tr>
        <tr><td></td><td><?= pb_cmd('pull further') ?><br><?= pb_cmd('pull closer') ?></td><td>Reach 100 more or 100 less (100 to 1000).</td></tr>
        <tr><td></td><td><?= pb_cmd('pull range 300') ?></td><td>Set the reach. Without a number: tell me the reach.</td></tr>
        <tr><td><?= pb_cmd('^pull wait 60') ?></td><td></td><td>Healer mana before the next auto-pull, or <i>default</i>.</td></tr>
        <tr><td><?= pb_cmd('^pull never') ?><br><?= pb_cmd('^pull allow') ?></td><td></td><td>Keep auto-pull off the kind of mob you target, or let it have them again.</td></tr>
        <tr><td></td><td><?= pb_cmd('bring them') ?><br><?= pb_cmd('keep trying') ?></td><td>Tell a splitting monk to bring the whole pack, or to go on splitting.</td></tr>
        <tr><td><?= pb_cmd('^fdpull') ?><br><?= pb_cmd('^fd') ?></td><td></td><td>The split by hand.</td></tr>
    </tbody>
</table>
<p>The words work in group chat, raid chat, /say, and in a tell to any of your bots. Auto-pull, its reach, the mana bar and the never list are saved with your character. The camp and the queue are not.</p>
<?php
$print_buffer .= pb_end($route);
