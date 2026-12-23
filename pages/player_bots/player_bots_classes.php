<?php
$page_title = 'Bot Class Guide';

/** {Spell Name:level} in a text becomes a link to the spell with its level. */
function pb_spells($text)
{
    return preg_replace_callback('/\{([^}:]+(?::[^}:]+)?):(\d+)\}/', function ($m) {
        return pb_spell_by_name($m[1]) . ' (' . $m[2] . ')';
    }, $text);
}

$pb_classes = array(
    'Warrior' => array(
        'role'  => 'The best main tank there is, bot or not.',
        'does'  => array(
            'Taunts what it holds every 5 seconds, with a shout. This taunt always works, except on monsters that cannot be taunted.',
            'Kicks, bashes with a shield, and uses both to interrupt casters.',
            'Takes monsters off groupmates who should not have them.',
            'Uses a discipline that lasts three minutes: Evasive from 52, Defensive from 55. In a raid, at the start of a boss fight. Otherwise, when it is under 40% health.',
        ),
        'use'   => array(
            'Recruit one first, unless you tank yourself. Two or more for a raid.',
            pb_cmd('^rdefensive') . ' (55+) orders Defensive Discipline right now.',
            'A shield in slot 14 lets it bash.',
        ),
    ),
    'Cleric' => array(
        'role'  => 'The main healer. No group should be without one.',
        'does'  => array(
            'Heals with whatever fits: {Greater Healing:24}, {Superior Healing:34}, {Complete Healing:39}, {Remedy:51}, {Divine Light:53}.',
            'Runs the complete heal chain in raids, together with a second cleric, from 39.',
            'In long raid fights, one that is not in the heal chain puts {Death Pact:51} or {Divine Intervention:60} on the main tank.',
            'Raises the dead after a fight: {Revive:29}, {Resuscitate:39}, {Resurrection:49}, {Reviviscence:56}. The later ones give back experience.',
            'Buffs health and armor up to {Aegolism:60}, and nukes a little when nobody needs a heal.',
        ),
        'use'   => array(
            'It cures poison and disease between fights. In a fight, order it: ' . pb_cmd('^cure poison') . '.',
            'Leave it in stance 2, or use 3 for one that hardly ever nukes.',
        ),
    ),
    'Paladin' => array(
        'role'  => 'Second tank, with stuns and spare heals.',
        'does'  => array(
            'Tanks when no warrior is there, and holds an add when one is.',
            'Stuns and bashes casters. Its nukes against the undead hurt.',
            'Heals others under 50%, and saves itself with Lay on Hands under 20%.',
            'Resurrects from 49 with {Revive:49}, and from 59 with {Resurrection:59}.',
        ),
        'use'   => array('Good against undead and casters. In a raid, one of the off-tanks.'),
    ),
    'Shadow Knight' => array(
        'role'  => 'Second tank that feeds on its target.',
        'does'  => array(
            'Tanks when no warrior is there, and holds an add when one is.',
            'Drains life under 90% health, adds diseases and a small pet.',
            'Uses Harm Touch on the first thing it hits whenever it is ready, so once every 72 minutes.',
            'Snares runners. From 51 it summons your corpse with {Summon Corpse:51}.',
        ),
        'use'   => array('When it holds nothing and a monster hurts it, it feigns death from 30.'),
    ),
    'Monk' => array(
        'role'  => 'The puller, and good damage.',
        'does'  => array(
            'Splits packs with feign death and brings one at a time.',
            'Feigns when a monster hurts it, and gets up a few seconds later.',
            'Fights from behind.',
        ),
        'use'   => array(
            'One for dungeons, two for raids. See ' . pb_page('player_bots_pulling', 'Camps and pulling', 'split') . '.',
            pb_cmd('^fdpull') . ' and ' . pb_cmd('^fd') . ' if you want to split yourself.',
        ),
    ),
    'Rogue' => array(
        'role'  => 'The most melee damage, from behind.',
        'does'  => array('Walks behind the target and backstabs, twice at best from 55.', 'Hides to lose a monster that turns on it.'),
        'use'   => array(
            '<b>Needs a piercing weapon in the main hand.</b> With anything else it cannot backstab, and says so.',
            pb_cmd('^picklock') . ' opens doors. ' . pb_cmd('^applypoison') . ' (18+) uses a poison from your cursor.',
        ),
    ),
    'Ranger' => array(
        'role'  => 'Damage, snare, and the puller when you have no monk.',
        'does'  => array(
            'Fights in melee, adds small nukes, and snares what runs: {Snare:9}, {Ensnare:51}.',
            'Lowers its hate with {Jolt:51} before it gets too much.',
            'Buffs the group with {Strength of Nature:51} and {Call of the Predator:60}.',
        ),
        'use'   => array(pb_cmd('^archer on') . ' makes it fight with bow and arrows. ' . pb_cmd('^archer off') . ' goes back to swords.'),
    ),
    'Bard' => array(
        'role'  => 'Songs for its own group.',
        'does'  => array(
            'Sings one song after the other and keeps as many going as it can: haste and strength, resists, health and mana.',
            'Plays travel songs while you walk without a camp, and mana songs while casters rest, from {Cassindra`s Chant of Clarity:20} on.',
            'Slows and harms the target with songs.',
        ),
        'use'   => array(
            'Put it into the group that needs it: melee, or casters. Songs reach nobody else in a raid.',
            'It does not mez. Bring an enchanter for that.',
        ),
    ),
    'Druid' => array(
        'role'  => 'Second healer, ports, snare and thorns.',
        'does'  => array(
            'Heals up to {Superior Healing:51}, {Chloroblast:55} and {Nature\'s Touch:60}.',
            'Buffs health and armor with its skin spells, puts damage shields on tanks and regeneration on everybody.',
            'Adds damage over time and nukes, and snares runners.',
            'Evacuates a losing group from 29. Only {Succor:57} stays in the zone.',
        ),
        'use'   => array(
            'Ask by tell for run speed (14) and ports (29): ' . pb_cmd('/tell Mirelle port list') . '.',
        ),
    ),
    'Shaman' => array(
        'role'  => 'The slower, with heals and stat buffs. Makes every fight easier.',
        'does'  => array(
            'Slows first of all: {Walking Sleep:14}, {Tagar\'s Insects:29}, {Togor\'s Insects:39}, {Turgur\'s Insects:51}.',
            'Weakens the target\'s resists, then heals and adds diseases.',
            'Turns health into mana with {Cannibalize:24} between fights. It is meant to sit there at 60% health.',
            'Buffs haste from {Quickness:29}, strength, stamina and regeneration.',
        ),
        'use'   => array('Run speed by tell from 9.', 'Leave it in stance 2 or 4. The aggressive ones make it forget the slow.'),
    ),
    'Enchanter' => array(
        'role'  => 'Mez, slow, haste and mana. The safety net of any group.',
        'does'  => array(
            'Mezzes adds before anything else: {Mesmerize:4}, {Entrance:34}, {Dazzle:49}, {Rapture:59}.',
            'Slows when no shaman does: {Tepid Deeds:24}, {Shiftless Deeds:44}, {Forlorn Deeds:57}.',
            'Lowers magic resistance with the {Tashan:4} line. In a raid it waits until a tank holds the monster.',
            'Between fights, {Clarity:29} and {Clarity II:54} for everyone with mana, healers first. Then haste for melee, and runes when it has mana to spare.',
            'In a raid it keeps 40% of its mana for Clarity: under that, no nukes and no weakening spells like {Cripple:53}. Mez, slows and {Tashanian:57} still go out.',
        ),
        'use'   => array(
            'Keep it alive: healers look after it from 80%.',
            'Mez works on monsters up to level 55, up to 57 with {Glamour of Kintaz:54} and up to 61 with {Rapture:59}. Above that, have a tank hold the add.',
            pb_cmd('^mez') . ' and ' . pb_cmd('^charm') . ' order one on your target. It never charms by itself. Each charm has a level limit too, from 25 for {Charm:12} to 58 for {Dictate:60}.',
        ),
    ),
    'Wizard' => array(
        'role'  => 'Burst damage, ports and evacuation.',
        'does'  => array(
            'Nukes, and stops before it takes the monster off the tank. Uses {Concussion:39} to stay below.',
            'Stuns casters. In a raid it never uses a stun such as {Markar\'s Discord:56} just for damage.',
            'Evacuates a losing group from 29. Only {Evacuate:57} stays in the zone.',
        ),
        'use'   => array(
            'Ports by tell from 29: ' . pb_cmd('/tell Mirelle port list') . '.',
            'Stance 7 (Burn) for a short, hard fight. Mana will not last.',
        ),
    ),
    'Magician' => array(
        'role'  => 'Steady damage with the strongest pet.',
        'does'  => array(
            'Keeps a pet, heals it and hastes it.',
            'Nukes, and weakens resists with {Malise:24}.',
            'Puts fire shields on tanks.',
            'In a small group without a tank, its pet tanks and is healed like one.',
        ),
        'use'   => array(pb_cmd('^petsettype earth') . ' chooses the pet: water, fire, air, earth, or monster from 30. Otherwise it is a surprise each time.'),
    ),
    'Necromancer' => array(
        'role'  => 'Damage over time, a pet and useful tricks.',
        'does'  => array(
            'Stacks damage over time, drains life, and sends its pet.',
            'Trades health for mana with {Allure of Death:20}, {Call of Bones:34} and {Lich:49}.',
            'Feigns death from 16 when a monster hurts it.',
            'Summons your corpse with {Summon Corpse:39}, and resurrects with {Convergence:53}.',
        ),
        'use'   => array(
            'Low health is normal for it. It drops its Lich under 45% health and puts it back up only over 80%.',
            'From 56 on, order its mana spell: target it and type ' . pb_cmd('^lich') . '.',
        ),
    ),
);

$pb_toc = array('stances' => 'Stances');
foreach (array_keys($pb_classes) as $c) {
    $pb_toc[strtolower(str_replace(' ', '_', $c))] = $c;
}
$pb_toc['settings'] = 'Choosing the spells a bot uses';
$pb_toc['era']      = 'What all bots have in common';

pb_begin($route, 'What each class does by itself, and how to get the most out of it. Numbers in brackets are levels.', $pb_toc);
?>

<?php pb_h('stances', 'Stances'); ?>
<p>A stance shifts how eagerly a bot casts each kind of spell. Target it and type <?= pb_cmd('^botstance 2') ?>. It is remembered. <?= pb_cmd('^botstance current') ?> tells you the present one. Warriors start in 5, everybody else in 2, and that is right for nearly everything.</p>
<table class="pb-table">
    <thead><tr><th>Stance</th><th>Effect</th><th>Use it for</th></tr></thead>
    <tbody>
        <tr><td class="pb-nowrap"><b>1</b> Passive</td><td>Does not fight, heal or buff.</td><td>Keeping one out of trouble</td></tr>
        <tr><td class="pb-nowrap"><b>2</b> Balanced</td><td>A bit of everything.</td><td>Everyone</td></tr>
        <tr><td class="pb-nowrap"><b>3</b> Efficient</td><td>Fewer nukes and debuffs, heals as usual for the group's healer.</td><td>Healers in long fights</td></tr>
        <tr><td class="pb-nowrap"><b>4</b> Reactive</td><td>Like 2. Paladins and rangers heal sooner.</td><td>A group whose healer is a hybrid</td></tr>
        <tr><td class="pb-nowrap"><b>5</b> Aggressive</td><td>More damage, fewer heals, far fewer slows.</td><td>Damage dealers, never healers or slowers</td></tr>
        <tr><td class="pb-nowrap"><b>7</b> Burn</td><td>Nukes at every chance, no debuffs, half the heals.</td><td>Wizards and magicians in a short fight</td></tr>
    </tbody>
</table>
<div class="pb-note"><b>Stay away from 6 and 8.</b> The server accepts them, but a caster in one of them casts next to nothing in a fight, heals included. 9 is the same as 7.</div>

<?php foreach ($pb_classes as $name => $c) {
    pb_h(strtolower(str_replace(' ', '_', $name)), $name); ?>
<p><b><?= $c['role'] ?></b></p>
<ul>
    <?php foreach ($c['does'] as $line) {
        echo '<li>' . pb_spells($line) . '</li>';
    } ?>
</ul>
<p><b>Using one</b></p>
<ul>
    <?php foreach ($c['use'] as $line) {
        echo '<li>' . pb_spells($line) . '</li>';
    } ?>
</ul>
<?php } ?>

<?php pb_h('settings', 'Choosing the spells a bot uses'); ?>
<p>You can forbid a bot a spell, or make it prefer one. Target the bot for all of these.</p>
<ol class="pb-steps">
    <li>Find the number of the spell: <?= pb_cmd('^spellshow 1 ice') ?> lists the spells with &ldquo;ice&rdquo; in their name. The 1 is the lowest level to show.</li>
    <li>Make a setting for it: <?= pb_cmd('^spellsettingsadd 1426 1 0 0') ?>. The numbers are the spell, its priority, and two you leave at 0. The <b>lowest</b> priority is tried first.</li>
    <li>To forbid it: <?= pb_cmd('^spellsettingstoggle 1426 off') ?>.</li>
    <li><?= pb_cmd('^ssshow') ?> lists your settings with row numbers. <?= pb_cmd('^sstoggle 1') ?> switches row 1, <?= pb_cmd('^ssdel 1') ?> removes it.</li>
</ol>
<p>The <a href="/botroster/" target="_blank">Bot Roster</a> page does the same with the mouse. The two last numbers are health limits that are stored but not used at present.</p>

<?php pb_h('era', 'What all bots have in common'); ?>
<ul>
    <li>Your level, with every skill at its maximum for it.</li>
    <li>The stats of their race and class, plus gear and buffs. Good gear makes the same difference as on a player.</li>
    <li>The spells of the 2001 game, cast under its rules: a pause after each spell, fizzles, and slow mana.</li>
    <li>No reagents, no food and drink, no alternate abilities.</li>
    <li>Items with a click effect only on order, except <?= pb_page('player_bots_epics', 'the epic of its class', 'epicuse') ?>: <?= pb_cmd('^clickitem 13') ?> uses the one in slot 13. Weapon procs work normally.</li>
</ul>
<?php
$print_buffer .= pb_end($route);
