<?php
$page_title = 'Group Play with Bots';

/** Your share of the experience in a group of $n, against 100 for playing alone. Same formula as Group::SplitExp. */
function pb_group_share($n)
{
    $bonus = 1.0;
    if (pb_rule_on('Character:EnableGroupMemberEXPModifier', true)) {
        $bonus = $n == 6 ? (float) pb_rule('Character:FullGroupEXPModifier', 2.16) : 1 + (float) pb_rule('Character:GroupMemberEXPModifier', 0.2) * ($n - 1);
    }
    if (pb_rule_on('Character:EnableGroupEXPModifier', true)) {
        $bonus *= (float) pb_rule('Character:GroupExpMultiplier', 0.65);
    }

    return (int) round(100 * (1 + $bonus) / $n);
}

pb_begin($route, 'What a group of bots does by itself, so that you know what to leave to them and what to watch. Everything here also holds in a raid, which adds more: see ' . pb_page('player_bots_raids', 'Leading raids') . '.', array(
    'must'    => 'First of all: group them',
    'plan'    => 'The shared plan',
    'fight'   => 'In a fight',
    'heal'    => 'Healing',
    'adds'    => 'Adds, runners and casters',
    'buffs'   => 'Buffs',
    'rest'    => 'Resting',
    'death'   => 'When a bot dies',
    'you'     => 'When you die',
    'xp'      => 'Experience',
    'setups'  => 'Groups that work',
));
?>

<?php pb_h('must', 'First of all: group them'); ?>
<p>A bot that is in no group and no raid stands still. It only reacts to direct commands. Two is enough: you and one bot are a group. <?= pb_cmd('^party') ?> builds a full one.</p>

<?php pb_h('plan', 'The shared plan'); ?>
<p>The bots of a group act on one plan, which is renewed every second. <?= pb_cmd('^tactics') ?> prints it: main tank, off-tanks, the target, the camp, and how the last fights went.</p>
<ul>
    <li><b>Main tank:</b> a warrior first, then a paladin or shadow knight, then whoever has more health. You come before a bot of the same class. Without any of these classes, the strongest pet tanks.</li>
    <li><b>Target:</b> what the main tank fights, or what you fight as long as the tank has nothing.</li>
    <li>Your own choice: <?= pb_cmd('^tactics mt Borgut') ?>. Back to automatic: <?= pb_cmd('^tactics mt auto') ?>.</li>
    <li><?= pb_cmd('^tactics off') ?> switches the plan off. You lose nearly everything on this page, so there is seldom a reason to.</li>
</ul>

<?php pb_h('fight', 'In a fight'); ?>
<ul>
    <li><b>The tank goes in first.</b> The others follow after 3 seconds, or when the mob is at 97%. If it is hitting you, everybody helps at once. <?= pb_cmd('^attack') ?> keeps to this, <?= pb_cmd('^attack now') ?> does not.</li>
    <li><b>They watch their hate.</b> At 80% of the tank's hate a bot stops, and goes on under 70%.</li>
    <li><b>Bot warriors taunt with a shout,</b> &ldquo;Come on, hit me your spineless goblin !&rdquo;. It works every time, except on monsters that cannot be taunted.</li>
    <li><b>Melee bots walk behind the mob.</b> Casters stop hitting with their weapons at level <?= (int) pb_rule('Bots:CasterStopMeleeLevel', 13) ?> and stand back.</li>
    <li><b>Several mobs on the tank:</b> healers die first, then casters, then the weakest. One that is under half is finished first.</li>
    <li><b>No waste:</b> no lasting spell on a mob that is about to die, and a spell resisted twice is dropped for a while.</li>
</ul>

<?php pb_h('heal', 'Healing'); ?>
<p>Clerics, druids and shamans heal whoever will need it most three seconds from now. They count the damage coming in and the heals already on their way, yours included.</p>
<table class="pb-table" style="width:auto">
    <thead><tr><th>Who</th><th class="pb-num">Healed under</th></tr></thead>
    <tbody>
        <tr><td>Tanks, and every player</td><td class="pb-num">90%</td></tr>
        <tr><td>Enchanters</td><td class="pb-num">80%</td></tr>
        <tr><td>Everyone else</td><td class="pb-num">70%</td></tr>
        <tr><td>Pets that do not tank</td><td class="pb-num">50%</td></tr>
        <tr><td>Necromancers, because of their Lich spells</td><td class="pb-num">40%</td></tr>
    </tbody>
</table>
<ul>
    <li>They pick the cheapest heal that is enough and in time. With three or more under 70%, they cast a group heal.</li>
    <li>Paladins and rangers help out when somebody is under 50%.</li>
    <li>A healer under half its mana stops everything but heals and slows.</li>
    <li><b>Poison and disease</b> are cured between fights by clerics, paladins, rangers, druids and shamans. In a fight, order it: <?= pb_cmd('^cure poison') ?>.</li>
</ul>

<?php pb_h('adds', 'Adds, runners and casters'); ?>
<ul>
    <li><b>Adds:</b> an enchanter bot mezzes them by itself, up to level 55 (61 with Rapture), and renews it in time. A second tank holds one. The rest stay on the main target.</li>
    <li>When only mezzed mobs are left, a bot tank wakes them one at a time. If you are the tank, that is your job.</li>
    <li><b>Runners:</b> under 35% somebody snares the mob, if a druid, ranger, shadow knight, necromancer or wizard is there.</li>
    <li><b>Casters:</b> gates, heals, charms and big spells are interrupted with a kick, bash or stun.</li>
    <li><b>They never do on their own:</b> root, charm, dispel, or click items.</li>
</ul>

<?php pb_h('buffs', 'Buffs'); ?>
<p>Between fights the bots buff the group and renew what runs out. They choose: haste for melee, mana for casters, damage shields for tanks only (and none over a stronger shield another bot already cast), and a run speed only when no camp is set. A pet gets buffs only from its owner, and only in a group; in a raid nobody buffs pets, unless a pet is holding an add.</p>
<ul>
    <li>Healers buff only above 60% mana, other casters above 40%. The rest of the buffs come after they have rested.</li>
    <li>Bots need no reagents, food or water.</li>
    <li>Travel spells such as Spirit of the Wolf, invisibility or levitation come on request. See <?= pb_page('player_bots_orders', 'Giving orders', 'tells') ?>.</li>
</ul>

<?php pb_h('rest', 'Resting'); ?>
<p>After a fight everyone who needs it sits down. Mana comes back at the speed of 2001, so breaks take their time. One bot says &ldquo;Medding&rdquo; with the lowest number, and &ldquo;Ready.&rdquo; when all are back over 90%. <?= pb_cmd('^botreport') ?> shows everyone's health and mana.</p>

<?php pb_h('death', 'When a bot dies'); ?>
<ul>
    <li>It leaves no corpse and loses nothing. Its place in the group stays.</li>
    <li>After the fight, a cleric of 29, a paladin of 49 or a necromancer of 53 walks over and raises it with a fifth of its health and mana.</li>
    <li>Nobody can? <?= pb_cmd('^spawn Borgut') ?> brings it back at full strength. This works at once, even in the middle of a fight.</li>
    <li><b>Half the group down and the tank dead or nearly:</b> a druid or wizard of 29 or more evacuates you. Below level 57 those spells lead to another zone.</li>
</ul>

<?php pb_h('you', 'When you die'); ?>
<ol class="pb-steps">
    <li>Your bots finish the fight and hold camp where you fell, for 10 minutes.</li>
    <li>One that can resurrect walks to your corpse and offers it, up to three times, a minute apart. Accept, and you are back.</li>
    <li>Or run back. As soon as you are in the zone they are yours again.</li>
    <li>Too far? <?= pb_cmd('^recall') ?> calls them off. A moment later you can <?= pb_cmd('^spawn') ?> them where you are.</li>
</ol>
<p>If your corpse lies far from you, a necromancer of 39 or a shadow knight of 51 summons it before it is resurrected. They wait until you stand still for a few seconds, so the corpse is not chased around after you.</p>

<?php pb_h('xp', 'Experience'); ?>
<p>Bots take their share like players, although they earn no experience themselves: their level is simply yours. For the same mob you get, compared with killing it alone:</p>
<table class="pb-table" style="width:auto">
    <thead><tr><th>Group of</th><?php for ($n = 1; $n <= 6; $n++) { echo '<th class="pb-num">' . $n . '</th>'; } ?></tr></thead>
    <tbody><tr><td>You get</td><td class="pb-num">100%</td><?php for ($n = 2; $n <= 6; $n++) { echo '<td class="pb-num">' . pb_group_share($n) . '%</td>'; } ?></tr></tbody>
</table>
<ul>
    <li>A group kills faster and bigger things, so a full one is still quicker than playing alone.</li>
    <li>A bot of yours that is out but not in your group costs you all the experience, if it does the most damage.</li>
    <li>In a raid the share is much smaller still. See <?= pb_page('player_bots_raids', 'Leading raids', 'recover') ?>.</li>
</ul>

<?php pb_h('setups', 'Groups that work'); ?>
<table class="pb-table">
    <thead><tr><th>Group</th><th>Why</th></tr></thead>
    <tbody>
        <tr><td><b>Duo:</b> you and a cleric</td><td>For tanks and pet classes. Most experience for each kill.</td></tr>
        <tr><td><b>Trio:</b> warrior, cleric, you</td><td>The bots carry the fight, you do the damage.</td></tr>
        <tr><td><b>Dungeon:</b> warrior, cleric, shaman, enchanter, monk, you</td><td>Slow, mez and splits. The safest group there is.</td></tr>
        <tr><td><b>Travel:</b> with a druid or wizard</td><td>Ports and an evacuation. The druid heals and snares as well.</td></tr>
        <tr><td><b>Experience camp:</b> warrior, cleric, enchanter, monk, two for damage</td><td><?= pb_cmd('^pull auto') ?> and mana from the enchanter keep it going.</td></tr>
    </tbody>
</table>
<?php
$print_buffer .= pb_end($route);
