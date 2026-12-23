<?php
/**
 * Raid targets, read from npc_types and the spell lists of this server, with what each trait means for
 * a raid of bots. Only the grouping, the order and the notes are written by hand.
 */
$page_title = 'Raid Targets for Bot Raids';

// npc_types.id => note about this one target (or ''), grouped as a raid would climb them.
$pb_targets = array(
    'classic_dragons' => array('Old World, up to level 52', array(
        32040 => 'Sends every player over level 52 away to Lavastorm, and resets if it is dragged out of its lair. Your bots follow your level, so the whole raid is 52 or lower.',
        73057 => 'The same level limit and leash as Lord Nagafen. It can cast Complete Healing on itself: keep a stunner or basher near, and finish it fast.',
        64001 => 'Under water: bring an enchanter, shaman or druid for water breathing. The bots keep it on whoever is under water by themselves.',
        39138 => '',
    )),
    'planes' => array('Planes of Fear, Hate and Sky', array(
        72090 => '',
        72003 => '',
        76011 => '',
        76019 => '',
        76007 => '',
        71034 => '', 71059 => '', 71057 => '', 71075 => '', 71012 => '', 71072 => '', 71076 => '', 71060 => '', 71065 => '',
    )),
    'kunark' => array('Kunark', array(
        96363 => '', 91093 => '', 94009 => '', 86014 => '', 102112 => '', 103056 => '', 89154 => '',
    )),
    'vp' => array('Veeshan`s Peak', array(
        108512 => '', 108513 => '', 108511 => '', 108517 => '', 108509 => '', 108510 => '',
    )),
    'velious_world' => array('Velious: outdoors, Velketor and the Necropolis', array(
        119112 => '', 120057 => '', 117073 => '', 123115 => '', 120084 => '', 120005 => '', 112025 => '',
    )),
    'velious_cities' => array('Velious: Kael, Thurgadin and Skyshrine', array(
        113071 => 'Kael Drakkel. The Avatar of War follows its death.',
        113118 => 'Casts nothing, so no resist buffs are needed. All of his damage is melee, and his area rampage reaches almost as far as spells land on him.',
        113215 => '',
        113341 => '',
        113457 => '',
        129003 => '',
        114106 => '',
    )),
    'growth' => array('Plane of Growth', array(
        127098 => '',
    )),
    'tov' => array('Temple of Veeshan', array(
        124103 => '', 124001 => '', 124004 => '', 124072 => '', 124073 => '', 124077 => '', 124104 => '', 124105 => '', 124020 => '',
        124071 => '', 124076 => '', 124010 => '', 124008 => '', 124075 => '', 124074 => '', 124017 => '', 124011 => '', 124037 => '', 124155 => '',
    )),
    'sleeper' => array('Sleeper`s Tomb', array(
        128093 => '', 128090 => '', 128092 => '', 128091 => '', 128120 => '',
    )),
);

$pb_ids = array();
foreach ($pb_targets as $g) {
    $pb_ids = array_merge($pb_ids, array_keys($g[1]));
}
$pb_in = implode(',', array_map('intval', $pb_ids));

$pb_npcs = array();
foreach (pb_rows(
    "SELECT n.`id`, n.`name`, n.`level`, n.`hp`, n.`mindmg`, n.`maxdmg`, n.`MR`, n.`CR`, n.`FR`, n.`DR`, n.`PR`, n.`special_abilities`, n.`npc_spells_id`
     FROM `npc_types` n WHERE n.`id` IN ($pb_in)"
) as $r) {
    $pb_npcs[$r['id']] = $r;
}

// What each one casts at you: its own list, the list it inherits, and its melee proc.
$pb_casts = array();
foreach (pb_rows(
    "SELECT DISTINCT n.`id` AS `npc`, s.* FROM `npc_types` n
     JOIN `npc_spells` l ON l.`id` = n.`npc_spells_id`
     JOIN `npc_spells_entries` e ON e.`npc_spells_id` IN (l.`id`, l.`parent_list`) AND n.`level` BETWEEN e.`minlevel` AND e.`maxlevel`
     JOIN `spells_new` s ON s.`id` = e.`spellid`
     WHERE n.`id` IN ($pb_in) AND s.`goodEffect` = 0
     UNION DISTINCT
     SELECT n.`id` AS `npc`, s.* FROM `npc_types` n
     JOIN `npc_spells` l ON l.`id` = n.`npc_spells_id`
     JOIN `spells_new` s ON s.`id` = l.`attack_proc`
     WHERE n.`id` IN ($pb_in) AND s.`goodEffect` = 0"
) as $r) {
    $pb_casts[$r['npc']][$r['id']] = $r;
}

$pb_learned = array();
foreach (pb_rows("SELECT * FROM `bot_raid_encounters` WHERE `npc_type_id` IN ($pb_in)") as $r) {
    $pb_learned[$r['npc_type_id']] = $r;
}

$pb_resists = array(1 => 'magic', 2 => 'fire', 3 => 'cold', 4 => 'poison', 5 => 'disease');
$pb_ae      = array(2, 4, 8, 36, 40, 42, 44);

function pb_has_effect($spell, $effect)
{
    for ($i = 1; $i <= 12; $i++) {
        if ($spell['effectid' . $i] == $effect) {
            return true;
        }
    }

    return false;
}

/** Advice for one target, from its special abilities and its spells. */
function pb_target_advice($npc, $casts, $resists, $ae_types)
{
    $abilities = array();
    foreach (explode('^', (string) $npc['special_abilities']) as $a) {
        $parts = explode(',', $a);
        if ($parts[0] !== '' && !empty($parts[1])) {
            $abilities[(int) $parts[0]] = true;
        }
    }
    $has = function ($id) use ($abilities) { return isset($abilities[$id]); };

    $out = array();
    if ($has(4) && $has(26)) {
        $out[] = '<b>Area rampage, and it resists every spell cast from outside its melee reach.</b> The casters stand in the narrow strip between the two by themselves; healers, druids and shamans included, stay further back. Hold it still: every step it takes moves that strip.';
    } else if ($has(4)) {
        $out[] = '<b>Area rampage.</b> Hits everyone near it. Casters and healers step out of its reach by themselves; leave them there.';
    } else if ($has(3)) {
        $out[] = '<b>Rampage.</b> Also hits another raid member, wherever that one stands. Leave a healer in every group.';
    }
    if ($has(28)) {
        $out[] = '<b>Cannot be taunted.</b> The tank keeps it by hate alone: give the tank a long lead before anyone else hits it.';
    }
    if ($has(12)) {
        $out[] = '<b>Cannot be slowed.</b> It hits at full speed all fight: more clerics, not more slowers.';
    }
    if ($has(20)) {
        $out[] = '<b>Immune to magic.</b> No harmful spell lands on it. The casters save their mana, so melee and pets do the killing.';
    }
    if ($has(26) && !$has(4)) {
        $out[] = '<b>Resists every spell cast from outside its melee reach.</b> The casters move in by themselves; the clerics stay back with the tank in reach.';
    }
    if ($has(27)) {
        $out[] = '<b>Sees through feign death.</b> Monks cannot split it, they bring what comes.';
    }
    if ($has(5)) {
        $out[] = '<b>Flurries.</b> Bursts of extra hits: keep the complete heal chain tight.';
    }
    if ($has(22) || $has(23)) {
        $out[] = 'Only magical weapons hurt it.';
    }
    if (!$has(21)) {
        $out[] = $has(16) ? 'May run when low, and cannot be snared: finish it near camp.' : 'May run when low: have a snare ready.';
    }

    $area = array();
    $type = array();
    $fear = $charm = $dispel = $silence = false;
    foreach ($casts as $s) {
        if ($s['resisttype'] >= 1 && $s['resisttype'] <= 5) {
            $type[$s['resisttype']] = ($type[$s['resisttype']] ?? 0) + 1;
        }
        $is_area = in_array($s['targettype'], $ae_types) && $s['aoerange'] > 0;
        if ($is_area) {
            $area[] = $s;
        }
        $fear    = $fear || ($is_area && pb_has_effect($s, 23));
        $charm   = $charm || pb_has_effect($s, 22);
        $dispel  = $dispel || pb_has_effect($s, 27);
        $silence = $silence || pb_has_effect($s, 96);
    }
    if ($fear) {
        $out[] = '<b>Area fear.</b> Clear the rooms around you first: feared bots, and you, run into whatever is left.';
    }
    if ($charm) {
        $out[] = '<b>Charms.</b> A charmed bot fights for it and is no tank, healer or target of yours until the charm ends.';
    }
    if ($silence) {
        $out[] = 'Silences casters.';
    }
    if ($dispel) {
        $out[] = 'Strips buffs: keep spare mana for rebuffing.';
    }
    if (isset($casts[982])) {
        $out[] = '<b>Death touch.</b> It kills whoever it lands on, a bot or you.';
    }

    usort($area, function ($a, $b) { return $b['aoerange'] <=> $a['aoerange']; });
    $names = array();
    foreach (array_slice($area, 0, 5) as $s) {
        $names[] = pb_spell($s['id'], $s['name']) . ' (' . ($resists[$s['resisttype']] ?? 'unresistable') . ', ' . (int) $s['aoerange'] . ')';
    }

    arsort($type);

    return array($out, $names, array_map(function ($t) use ($resists) { return $resists[$t]; }, array_keys($type)));
}

pb_begin($route, "Every sheet below is read from this server's own data: level, health, hits, abilities and spells are what you will meet here. The advice says what each trait means for a raid of bots. How to build and lead that raid is in " . pb_page('player_bots_raids', 'Leading raids') . '.');
?>

<?php pb_h('how', 'How to read a sheet'); ?>
<ul>
    <li><b>Hits</b> is the damage of one melee swing. The tank takes several per round, and your complete heal chain has to outrun them.</li>
    <li><b>Prepare</b> is the resist to have up. Target the boss before the fight: the bots then buff the resist its area spells need, or none if nothing it casts can be resisted. See <?= pb_page('player_bots_raids', 'what the bots learn', 'learn') ?>.</li>
    <li><b>Area spells</b> are given with their resist and their radius. A radius of 200 or more covers the whole raid wherever it stands, so the answer is resists and group healing, not distance.</li>
    <li>Bots do not know fight scripts such as banishes, waves or doors. Read the NPC page and the notes first.</li>
</ul>
<p>Jump to:
<?php
$pb_jump = array();
foreach ($pb_targets as $anchor => $g) {
    $pb_jump[] = '<a href="#' . $anchor . '">' . str_replace('`', "'", $g[0]) . '</a>';
}
echo implode(' | ', $pb_jump);
?>
</p>

<?php foreach ($pb_targets as $anchor => $g) {
    pb_h($anchor, str_replace('`', "'", $g[0])); ?>
<div class="pb-scroll">
<table class="pb-table">
    <thead><tr><th>Target</th><th class="pb-num">Level</th><th class="pb-num">Health</th><th class="pb-num">Hits</th><th>Prepare</th><th>For a bot raid</th></tr></thead>
    <tbody>
    <?php foreach ($g[1] as $id => $note) {
        if (empty($pb_npcs[$id])) {
            continue;
        }
        $n = $pb_npcs[$id];
        list($advice, $area, $types) = pb_target_advice($n, $pb_casts[$id] ?? array(), $pb_resists, $pb_ae);
        if ($note) {
            array_unshift($advice, $note);
        }
        if ($area) {
            $advice[] = 'Area spells: ' . implode(', ', $area) . '.';
        }
        if (isset($pb_learned[$id])) {
            $l = $pb_learned[$id];
            $advice[] = ($l['learned'] ? 'Learned here by the bots: ' : 'Set by hand on this server: ')
                . ($l['caster_min_range'] <= 0 ? 'no distance to keep'
                    : ($l['learned'] && $l['caster_min_range'] > 66 ? 'its area spell reaches everyone, nobody backs off'
                    : 'casters stay ' . (int) $l['caster_min_range'] . ' back'))
                . ($l['avoid_front'] ? ', out of its front' : '')
                . ($l['assist_hp'] ? ', damage waits for ' . (int) $l['assist_hp'] . '%' : '') . '.';
        } ?>
        <tr>
            <td class="pb-nowrap"><b><?= pb_npc($id, str_replace('`', "'", $n['name'])) ?></b></td>
            <td class="pb-num"><?= (int) $n['level'] ?></td>
            <td class="pb-num"><?= number_format($n['hp']) ?></td>
            <td class="pb-num"><?= (int) $n['mindmg'] ?>-<?= (int) $n['maxdmg'] ?></td>
            <td><?= $types ? implode(', ', array_slice($types, 0, 3)) : 'casts nothing' ?></td>
            <td><?= implode('<br>', $advice) ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php }

$print_buffer .= pb_end($route);
