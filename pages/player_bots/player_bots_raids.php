<?php
$page_title = 'Leading Raids with Bots';

$pb_spawn_limit = (int) pb_rule('Bots:SpawnLimit', 71);

/** The class mix the server itself uses for a bot raid (^raidkit), scaled to a number of groups, you included. */
function pb_raid_mix($groups)
{
    $mix = array(
        'Warrior' => 4, 'Paladin' => 1, 'Shadow Knight' => 1, 'Cleric' => 8, 'Druid' => 4, 'Shaman' => 3, 'Enchanter' => 3,
        'Bard' => 2, 'Monk' => 5, 'Rogue' => 10, 'Ranger' => 4, 'Wizard' => 12, 'Magician' => 8, 'Necromancer' => 7,
    );
    $total  = array_sum($mix);
    $count  = array();
    $rest   = array();
    foreach ($mix as $class => $weight) {
        $quota         = $weight * $groups * 6 / $total;
        $count[$class] = (int) floor($quota);
        $rest[$class]  = $quota - floor($quota);
    }
    arsort($rest);
    foreach (array_keys($rest) as $class) {
        if (array_sum($count) >= $groups * 6) {
            break;
        }
        $count[$class]++;
    }

    return $count;
}

pb_begin($route, 'You and up to 71 bots make a full raid of twelve groups. They pick a main tank, assist, run a complete heal chain, hold and mez adds, and raise their dead. Your job is what a raid leader does: who comes, where the camp is, what is pulled and when.', array(
    'plan'     => 'The plan in ten steps',
    'mix'      => 'Who to bring',
    'roster'   => 'The raid roster',
    'create'   => 'Forming the raid',
    'groups'   => 'Groups, and your place in them',
    'tank'     => 'Main tank and off-tanks',
    'ready'    => 'Buffs, mana and the go signal',
    'pull'     => 'The pull',
    'fight'    => 'What happens in the fight',
    'chain'    => 'The complete heal chain',
    'learn'    => 'What the bots learn about a boss',
    'you'      => 'Playing your own class',
    'recover'  => 'After the fight, deaths and wipes',
    'end'      => 'Zoning, logging out, disbanding',
    'example'  => 'A raid from start to finish',
    'derakor'  => 'A real fight: Derakor',
));
?>

<?php pb_h('plan', 'The plan in ten steps'); ?>
<ol class="pb-steps">
    <li>Collect the bots you need: <a href="#mix">who to bring</a>.</li>
    <li>Put them on the roster: <?= pb_cmd('^addtoroster Name') ?> for each one.</li>
    <li>Form the raid at the size you want: <?= pb_cmd('^createraid 4') ?> for four groups.</li>
    <li>Look it over: <?= pb_cmd('^raidshow') ?> for the groups, <?= pb_cmd('^tactics') ?> for the plan.</li>
    <li>Zone in with the raid and clear the way as you would with a group.</li>
    <li>Set the camp in a cleared spot with room behind it: <?= pb_cmd('^setcamp') ?>.</li>
    <li>Target the boss and wait. The bots buff and sit down. <?= pb_cmd('^ready') ?> says GO or WAIT, and why.</li>
    <li>On GO, with the boss targeted: <?= pb_cmd('^pull') ?>.</li>
    <li>Fight your own class. Watch the main tank, the adds and the chat.</li>
    <li>Loot, let them raise the fallen and rest, and go on.</li>
</ol>

<?php pb_h('mix', 'Who to bring'); ?>
<p>The mix below is the one the server uses when it builds a bot raid by itself. It is a sound start, not a rule. You take the place of one of your own class.</p>
<div class="pb-scroll">
<table class="pb-table">
    <?php
    $pb_sizes = array(2, 3, 4, 6, 9, 12);
    $pb_mixes = array();
    foreach ($pb_sizes as $g) {
        $pb_mixes[$g] = pb_raid_mix($g);
    }
    ?>
    <thead><tr><th>Class</th><?php foreach ($pb_sizes as $g) { echo '<th class="pb-num">' . $g . ' groups<br>(' . $g * 6 . ')</th>'; } ?><th>What the raid needs it for</th></tr></thead>
    <tbody>
    <?php
    $pb_why = array(
        'Warrior'       => 'Main tank. A second one takes over when the first dies.',
        'Paladin'       => 'Off-tank, stuns, a late resurrection.',
        'Shadow Knight' => 'Off-tank, life taps. Summons corpses from 51.',
        'Cleric'        => 'The complete heal chain (from level 39) and resurrection.',
        'Druid'         => 'Group healing outside the chain, evacuation, resists.',
        'Shaman'        => 'Slows, resists, healing.',
        'Enchanter'     => 'Mez, slows, mana for the healers.',
        'Bard'          => 'Mana songs for the heal chain, whose clerics are put in its group. It does not mez.',
        'Monk'          => 'Pulls and splits. Bring two.',
        'Rogue'         => 'Melee damage from behind.',
        'Ranger'        => 'Damage, snare, the puller when no monk is there.',
        'Wizard'        => 'Burst damage, evacuation, the ride home.',
        'Magician'      => 'Steady damage and pets.',
        'Necromancer'   => 'Steady damage, summons corpses from 39.',
    );
    foreach (array_keys($pb_why) as $class) {
        echo '<tr><td class="pb-nowrap"><b>' . $class . '</b></td>';
        foreach ($pb_sizes as $g) {
            echo '<td class="pb-num">' . ($pb_mixes[$g][$class] ?: '-') . '</td>';
        }
        echo '<td>' . $pb_why[$class] . '</td></tr>';
    }
    ?>
    </tbody>
</table>
</div>
<p>In a small raid the mix above is thin on clerics and tanks. These come before damage:</p>
<ul>
    <li><b>Clerics of level 39 or more: at least two, better four.</b> One cleric is no chain. From four up, one in four stays off the chain to heal the groups.</li>
    <li><b>Two tank classes.</b> The number of tanks is also how many mobs the raid pulls and holds at once.</li>
    <li><b>An enchanter.</b> The only bot that mezzes, and only monsters up to level 55, or 61 with Rapture (59). Off-tanks leave a fresh add alone for five seconds so that it can be mezzed.</li>
    <li><b>A slower.</b> A shaman or enchanter, for everything that can be slowed.</li>
    <li><b>Two monks</b> for places with linked mobs.</li>
    <li><b>A druid or wizard in your own group.</b> An evacuation only takes its caster's group.</li>
</ul>
<p>The server lets you have <?= $pb_spawn_limit ?> bots up at once, and a raid holds 72 with you in it. How to find and recruit them is in <?= pb_page('player_bots_usage', 'Getting started') ?>, how to dress them in <?= pb_page('player_bots_gear', 'Gear and the vault') ?>.</p>

<?php pb_h('roster', 'The raid roster'); ?>
<p>The roster is the list of bots you want in your raids. It is saved with your character, so you set it once.</p>
<ul>
    <li><?= pb_cmd('^addtoroster Name') ?> puts a bot on it, <?= pb_cmd('^removefromroster Name') ?> takes it off. Check the spelling with <?= pb_cmd('^rosterlist') ?>: a wrong name is &ldquo;added&rdquo; too, but does not show up there.</li>
    <li>The Bot Roster web page can edit the same list by clicking.</li>
</ul>

<?php pb_h('create', 'Forming the raid'); ?>
<p><?= pb_cmd('^createraid') ?> spawns the bots, makes the raid and lays out the groups. Give the number of groups, from 2 to 12.</p>
<ul>
    <li><b>The roster comes first, then your other bots fill up the rest.</b> Without a number that means twelve full groups. For a raid of just your roster, give the size that fits it: 23 bots and you are <?= pb_cmd('^createraid 4') ?>.</li>
    <li>Already in the raid and some bots are missing? <?= pb_cmd('^createraid') ?> again brings back those that belong to it.</li>
    <li><?= pb_cmd('^party raid 4') ?> does the same.</li>
</ul>
<p>The 2001 client has no raid window. <?= pb_cmd('^raidshow') ?> prints the raid in chat instead: every group, its leader (marked *), and each member's level, class, health and mana.</p>

<?php pb_h('groups', 'Groups, and your place in them'); ?>
<p>The bots are spread by role: healers first, one per group before any group gets two, then tanks with the best one in group 1, then enchanters and bards, melee, and casters. The clerics of the heal chain are the exception: when there are healers enough for the other groups, they go into the bards' groups, the last ones of the raid, where the mana songs reach them. That matters, because healers and buffers look after their own group before the rest of the raid, and group spells and songs reach only their own group.</p>
<ul>
    <li><b>You</b> are placed with a bard, else with a shaman, else with a healer. <?= pb_cmd('^raidgroup 3') ?> moves you to group 3. If it is full, one bot that is not a healer or bard makes room.</li>
    <li><?= pb_cmd('^tactics layout') ?> lays out the raid again, for example after some bots joined or left. A raid that already exists keeps its groups until you do this.</li>
</ul>

<?php pb_h('tank', 'Main tank and off-tanks'); ?>
<p>The main tank is picked for you: warriors before paladins and shadow knights, then the most health. A player outranks a bot of the same class, so if you play the warrior, you are the main tank. The bots announce the choice (&ldquo;Main tank: ...&rdquo;).</p>
<ul>
    <li><?= pb_cmd('^tactics mt Name') ?> sets one yourself, and without a name your target. <?= pb_cmd('^tactics mt auto') ?> gives the choice back. It is remembered until you change it.</li>
    <li>If the main tank dies, the next best one takes the boss, and the heal chain moves over at once.</li>
    <li>Every other warrior, paladin and shadow knight bot is an off-tank. Each one holds an add. Only the tank that holds a mob taunts it.</li>
    <li>When a mob gets loose on somebody soft, the tank it belongs to taunts it back.</li>
</ul>

<?php pb_h('ready', 'Buffs, mana and the go signal'); ?>
<p>Between fights the bots buff, their own group first, then the tanks, then the raid. Then they sit and meditate. You can help them do it well:</p>
<ul>
    <li><b>Target the boss while they rest.</b> The bots look at its spells, even if they never fought it, and buff the resist its area spells need. If it casts nothing, or nothing that can be resisted, they save the mana. Keep it targeted: with no target they do not know what is next, and a raid then casts no resists at all.</li>
    <li><b>Enchanters give out Clarity first,</b> before any other buff: healers, then casters, then everyone else with mana. Necromancers get none from 34 on, their Lich line gives more.</li>
    <li>Buffs start only once you have stood still for 3 seconds, or for half the cast time if that is longer: 6 to 7 seconds for a shaman's Focus of Spirit. A raid on the move does not buff. With a camp set they do not wait for you.</li>
    <li>Healers in a raid save their mana for the next fight. Tanks and players get their buffs first, any time the healer is over 60% mana. Melee come next, until the healer is down to 80%, once per rest. After that it only fills up. Casters and other healers get a healer's buff only if it leaves 95%, the mark for GO.</li>
    <li>Between fights a raid casts no buff that lasts under 20 minutes: no damage shields, no Regrowth, no Chloroplast. They would run out while you wait, and the raid would never stop buffing.</li>
    <li>Nobody buffs pets in a raid, unless a pet is holding an add.</li>
    <li>Nobody casts infravision or ultravision on a bot. Seeing in the dark only matters to you.</li>
</ul>
<p><?= pb_cmd('^ready') ?> gives one line. In a raid the bots also say it by themselves, once a minute while they rest and once when they are done:</p>
<div class="pb-say">Resting: WAIT -- healers 9/12 at 95%+ mana (average 91%, lowest Aldric 74%), waiting for 1 of 6 chain clerics, about 3 min at this rate; tank Borgut 100%; 2 fallen.
Ready to pull: GO -- healers 10/12 at 95%+ mana (average 97%, lowest Sorrel 84%); tank Borgut 100%.</div>
<p>If the main tank's discipline is still used up, the line says for how long. The raid does not wait for that, but on a boss you should: it halves the melee damage for three minutes, and can be used again after 15 minutes at level 55, 10 at level 60.</p>
<p>It says GO when all of this is true:</p>
<ul>
    <li>every cleric of the heal chain has 95% mana, and all healers together average 90%. In a group, or without a heal chain, every healer needs 95%</li>
    <li>the main tank has 95% health</li>
    <li>nobody is waiting to be resurrected</li>
    <li>no more than a quarter of the other casters are under 40% mana</li>
</ul>
<p>Buffs still going out are named in the line, but GO does not wait for them.</p>
<p>The time comes from how fast the mana it waits for is really climbing. While they spend it on buffs as fast as it comes back, the line says so instead of giving a time.</p>

<?php pb_h('pull', 'The pull'); ?>
<p>All of <?= pb_page('player_bots_pulling', 'Camps and pulling') ?> applies to raids. What is special about them:</p>
<ul>
    <li><b>Always set a camp.</b> The raid fights within 100 of it, and does not run after every mob a monk touches.</li>
    <li><b>Bosses are your call.</b> Auto-pull takes only plain trash in a raid. It leaves raid targets, rare spawns, rampagers, mobs five levels above you and unusually tough ones to you.</li>
    <li>If you order a boss while the raid is not ready, the bots tell you what is missing. <?= pb_cmd('^pull force') ?> or <?= pb_cmd('pull anyway') ?> goes ahead.</li>
    <li>With two monks, a linked pack is split until the boss comes alone. That can take a while, and you can watch their progress in tells.</li>
    <li><b>Some bosses do not come.</b> For those, move the camp to the boss: clear up to it, <?= pb_cmd('^setcamp') ?> within reach of it, and pull from there.</li>
</ul>

<?php pb_h('fight', 'What happens in the fight'); ?>
<table class="pb-table">
    <thead><tr><th>When</th><th>What the bots do</th></tr></thead>
    <tbody>
        <tr><td class="pb-nowrap"><b>The boss arrives</b></td><td>The main tank takes it, puts up its discipline (Evasive from level 52, Defensive from 55, both three minutes) and turns the boss's back to the camp. The heal chain is announced and starts while a bot tank is still running at the boss, so that the first heal lands with the first hits.</td></tr>
        <tr><td class="pb-nowrap"><b>The first 8 seconds</b></td><td>Damage waits until the tank has held it for 8 seconds, or it is at 95%, or 16 seconds have passed. If it is hitting a player, everybody helps at once. <?= pb_cmd('^attack') ?> works the same way. <?= pb_cmd('^attack now') ?> sends everybody at once, and usually costs you the first few of them.</td></tr>
        <tr><td class="pb-nowrap"><b>Through the fight</b></td><td>A bot that reaches 80% of the tank's hate stops, and goes on when it is back under 70%. One slow, and one of each debuff, is cast at a time. A debuff resisted twice is left alone for 30 seconds.</td></tr>
        <tr><td class="pb-nowrap"><b>It is immune to magic</b></td><td>No nukes, DoTs, debuffs, snares or mezzes: they would all be wasted. The casters rest, the healers heal, melee and pets kill it, and an off-tank takes such an add at once.</td></tr>
        <tr><td class="pb-nowrap"><b>Adds</b></td><td>Mezzed, or held by an off-tank. The others stay on the boss. If there are more than the raid can hold, somebody calls &ldquo;Too many!&rdquo;.</td></tr>
        <tr><td class="pb-nowrap"><b>A pet dies</b></td><td>Its owner summons a new one, except on a boss with an area rampage. That would only kill the next one too, so the owner nukes and summons again after the fight.</td></tr>
        <tr><td class="pb-nowrap"><b>Someone soft is hit</b></td><td>The tank taunts it off. A monk or necromancer under pressure feigns death, and so does a shadow knight that holds nothing.</td></tr>
        <tr><td class="pb-nowrap"><b>The tank under 40%</b></td><td>On anything that is no boss, a bot warrior uses the same discipline now.</td></tr>
        <tr><td class="pb-nowrap"><b>The tank under 25%</b></td><td>The next complete heal starts now instead of at its turn.</td></tr>
        <tr><td class="pb-nowrap"><b>Someone runs dry</b></td><td>It says &ldquo;Out of mana.&rdquo; once.</td></tr>
        <tr><td class="pb-nowrap"><b>Half the raid is down</b></td><td>With the tank dead or under 15% as well, a druid or wizard in your group evacuates it.</td></tr>
    </tbody>
</table>
<div class="pb-note"><b>Dragons that resist from afar.</b> Many dragons resist every spell cast from outside their melee reach, so against these the bots move in by themselves and hold their spells until they are close enough. Only the clerics stay back: they cast on the tank, not on the dragon. You have nothing to set. The <?= pb_page('player_bots_raid_targets', 'raid targets') ?> page says which bosses do this.</div>
<p>Two orders for special moments:</p>
<ul>
    <li><?= pb_cmd('^rdefensive') ?> with a warrior bot targeted (level 55 or higher) makes it use Defensive Discipline now, for example to have it up before the boss arrives.</li>
    <li>When a boss should not be hurt yet, <?= pb_cmd('^hold ownerraid') ?> keeps the whole raid out of the fight, and <?= pb_cmd('^hold clear ownerraid') ?> lets it go. See the <?= pb_page('player_bots_commands', 'command reference') ?>.</li>
</ul>

<?php pb_h('chain', 'The complete heal chain'); ?>
<p>Nothing to set up. In a raid with a main tank and two clerics of level 39 or higher, the clerics cast Complete Healing on the main tank one after another. On a boss you order with <?= pb_cmd('^attack') ?> the first cast starts while a bot tank is still running in, otherwise with the fight.</p>
<table class="pb-table" style="width:auto">
    <thead><tr><th class="pb-num">Clerics 39+</th><th class="pb-num">In the chain</th><th class="pb-num">Free for the groups</th><th class="pb-num">A heal starts every</th></tr></thead>
    <tbody>
    <?php foreach (array(2, 3, 4, 5, 6, 7, 8) as $c) {
        $in = min(6, $c - intdiv($c, 4));
        echo '<tr><td class="pb-num">' . $c . ($c == 8 ? '+' : '') . '</td><td class="pb-num">' . $in . '</td><td class="pb-num">' . ($c - $in) . ($c == 8 ? '+' : '')
            . '</td><td class="pb-num">' . rtrim(rtrim(number_format(max(2, 13 / $in), 1), '0'), '.') . ' s</td></tr>';
    } ?>
    </tbody>
</table>
<ul>
    <li>The pace is what the clerics can keep up: a complete heal takes 10 seconds and 2.5 more before the cleric can cast again. When one runs dry, the others spread out. Heals come further apart when the tank is barely scratched.</li>
    <li>The clerics of the chain stand up to 70 from the mob, the raid's other healers up to 60. On a boss with an area attack they can get clear of, they back out to that distance. A <?= pb_cmd('^casterrange') ?> you set yourself comes first.</li>
    <li>A cleric that is stunned, late or out of mana is skipped, so the chain does not stall. The times above are the plan, not a promise: when the clerics run dry, the heals thin out.</li>
    <li>When an area spell has hurt three or more of a cleric's own group, that cleric casts a group heal such as Word of Restoration. Chain clerics do it too, but only while the tank is over 60%, at least two others have the mana for a complete heal, and at most one in three at a time.</li>
    <li>When fewer than half of the chain clerics have the mana for a complete heal, you are told: &ldquo;Only 1 of 6 chain clerics have mana for a Complete Heal.&rdquo; Rest before you pull.</li>
    <li>All other healers look at the whole raid and heal who is worst off, tanks first. They catch the main tank only under 35%.</li>
    <li><?= pb_cmd('^tactics chain 3') ?> fixes the spacing (1 to 10 seconds), <?= pb_cmd('^tactics chain auto') ?> gives it back.</li>
    <li><b>You are a cleric of 39 or higher?</b> Then you have a turn in the chain. &ldquo;Your CH: ...&rdquo; tells you when. You have 4 seconds before the next cleric goes instead.</li>
</ul>
<p>There is also the older, hand-built <?= pb_cmd('^healrotation') ?>. Clerics you put in one stay out of the automatic chain. It is useful for a second tank that needs a rotation of its own. Its commands are in the <?= pb_page('player_bots_commands', 'reference') ?>.</p>

<?php pb_h('learn', 'What the bots learn about a boss'); ?>
<p>When a mob casts at your raid, the bots note what it did: how far its area spells reach, whether it breathes in front of it, and which resist it takes. They act on it at once, save it when the fight is over, and announce it the next time: &ldquo;Learned: Silverwing, casters and healers 35 back.&rdquo; From then on, for that mob:</p>
<ul>
    <li>casters stand that far back, and healers at least 50. An area spell that reaches further than they can cast from is not worth running from: they stay and heal through it</li>
    <li>nobody but the tank stands in front of it, if it has a breath</li>
    <li>the resist is buffed when you target it between fights</li>
</ul>
<p>A mob with an area rampage needs no record: casters step out of its reach the first time. If spells also land only up close, as on Derakor and King Tormax, they stand just past the rampage, and druids and shamans heal from further back. So a first try at a new boss is worth something even if you lose it. This server has records for <?php
$pb_known = pb_rows("SELECT COUNT(*) AS `n` FROM `bot_raid_encounters`");
echo $pb_known ? (int) $pb_known[0]['n'] : 0;
?> mobs so far. The <?= pb_page('player_bots_raid_targets', 'raid targets') ?> page shows them next to each boss, and records can also be <?= pb_page('player_bots_server', 'written by hand', 'encounters') ?>, for example to hold the damage until a boss is at a certain health.</p>

<?php pb_h('you', 'Playing your own class'); ?>
<p>The bots plan around you and never wait for you.</p>
<ul>
    <li><b>Tank:</b> you are the main tank if no better tank class is there, or with <?= pb_cmd('^tactics mt') ?> and yourself targeted. You wake mezzed mobs yourself: the raid waits for you to choose.</li>
    <li><b>Cleric:</b> you are part of the chain, see above. Any heal you cast on somebody is counted, so a bot will not waste a second one.</li>
    <li><b>Shaman or enchanter:</b> on the main target, you get the first 6 seconds to slow the main target. After that a bot does it.</li>
    <li><b>Enchanter or bard:</b> you get the first 4 seconds to mez a fresh add.</li>
    <li><b>Damage:</b> the 80% rule is for bots only. Give the tank the same 8 seconds they do.</li>
    <li><b>Puller:</b> set the camp first. While you are out there alone with the mob, the raid holds camp.</li>
</ul>

<?php pb_h('recover', 'After the fight, deaths and wipes'); ?>
<ul>
    <li><b>Fallen bots</b> are raised after the fight by a cleric (level 29+), paladin (49+) or necromancer (53+). It walks to where the bot died and casts. The bot comes back with a fifth of its health and mana. After 30 minutes nobody comes for it any more: <?= pb_cmd('^spawn Name') ?> brings it back.</li>
    <li><b>Bots leave no corpses</b> and lose no gear.</li>
    <li><b>Loot:</b> they keep clear of the last corpse for a minute, so that you can click it. A bot that could use something says so: &ldquo;That ... would be an upgrade for me&rdquo;. NO DROP items are never called, because you could not hand them over.</li>
    <li><b>Experience</b> is shared by everyone in the raid, bots included, after a cut of <?= (int) round(100 * (float) pb_rule('Character:RaidExpMultiplier', 0.2)) ?>%. In a big raid that leaves you very little. Raid for the loot.</li>
    <li><b>If you die,</b> the bots finish the fight and hold camp for 10 minutes. One that can resurrect you walks to your corpse and offers it, up to three times. If you released, run back and they pick up where they were. What they kill meanwhile leaves its corpse for you: a boss's lies there for 25 minutes.</li>
    <li>You need one of them at your bind point, a wizard for a port perhaps? <?= pb_cmd('^recall Name') ?>, then <?= pb_cmd('^spawn Name') ?>. <?= pb_cmd('^recall') ?> alone calls all of them.</li>
    <li><b>Your corpse is far away?</b> Once you stand still, a necromancer (39+) or shadow knight (51+) summons it to you, then it is resurrected.</li>
    <li><b>After a wipe,</b> go back, <?= pb_cmd('^createraid') ?> to bring back the missing bots, and set the camp further from the trouble. Look at who died first. The tank: more clerics. The casters: more distance or resists. Everybody at once: the boss's area spell, or adds.</li>
</ul>
<div class="pb-note"><b>Evacuations may leave the zone.</b> Only from level 57 on do <?= pb_spell_by_name('Succor') ?> and <?= pb_spell_by_name('Evacuate') ?> stay in it. The lower ones carry your group to another zone.</div>

<?php pb_h('end', 'Zoning, logging out, disbanding'); ?>
<ul>
    <li>Your raid bots zone with you, wherever they stand.</li>
    <li>The raid is saved. When you log in again it forms again, with its bots.</li>
    <li><?= pb_cmd('^disbandraid') ?> ends it and logs the bots out. <?= pb_cmd('^disbandraid keep') ?> ends it and leaves them standing, ready for <?= pb_cmd('^party') ?>. Do this before you want to play in a normal group again: as long as the raid exists, it comes back at every login.</li>
</ul>

<?php pb_h('example', 'A raid from start to finish'); ?>
<p>A four-group raid led by a level 60 rogue. Lines in group chat are plain words, the rest are commands.</p>
<div class="pb-say">^rosterlist
^createraid 4
^raidshow
^tactics
   ... zone in, clear to the spot ...
^setcamp
   ... target the boss, let them buff and rest ...
^ready
   WAIT -- healers 3/6 at 95%+ mana ... about 2 min at this rate
^ready
   GO -- healers 6/6 at 95%+ mana ...
^pull
   Pulling the boss, feigning to bring it alone.
   Incoming: the boss, alone!
   Main tank: Borgut.
   CH chain on Borgut, every 3.0s: Aldric &gt; Mirelle &gt; Tolan.
   ... it dies ...
/g pull closer
^pull auto
   ... trash comes one by one until you say ...
/g stop
/g follow me
^disbandraid</div>

<?php pb_h('derakor', 'A real fight: Derakor'); ?>
<p>What the server log says about one try on this server: a full raid, at level 60, in Kael Drakkel. He died, but it was close, and it shows where such a fight is won or lost.</p>
<table class="pb-table">
    <thead><tr><th>Time</th><th>What happened</th><th>What it teaches</th></tr></thead>
    <tbody>
        <tr><td class="pb-num">0:00</td><td>All 71 bots attack at the same moment. One second later Derakor is on a bard.</td><td>Give the tank its lead. The bots skipped it at the time, and wait for it now.</td></tr>
        <tr><td class="pb-num">0:09</td><td>The main tank is at 21% and uses Fortitude, which lasts twelve seconds.</td><td>Bot warriors open a boss fight with the three-minute Defensive now. Check that it is ready with <?= pb_cmd('^ready') ?>.</td></tr>
        <tr><td class="pb-num">0:25</td><td>The first casters are out of mana, soon most of them.</td><td>Go in with everybody rested, not only the healers.</td></tr>
        <tr><td class="pb-num">1:13</td><td>The first tank dies. The second lasts 33 seconds, the third 38, the fourth 38.</td><td>Bring four tank classes. Each one buys half a minute.</td></tr>
        <tr><td class="pb-num">2:00</td><td>The chain clerics start to run dry. Planned was a heal every 2.8 seconds, in the end it was one every 6.5.</td><td>More clerics help twice: more heals, and more mana for a long fight.</td></tr>
        <tr><td class="pb-num">3:07</td><td>The raid leader dies. The bots stay and fight on.</td><td>Your death is not the end of the fight.</td></tr>
        <tr><td class="pb-num">4:40</td><td>Derakor dies. 31 bots are down, and the living start to raise them three seconds later.</td><td>A win, with nothing to spare.</td></tr>
    </tbody>
</table>
<?php
$print_buffer .= pb_end($route);
