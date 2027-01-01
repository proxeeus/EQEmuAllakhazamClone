<?php
$page_title = 'Bot Server Settings';

/** The rules an owner may want to touch: rule => (default when unset, what it does). */
$pb_rules = array(
    'Your bots' => array(
        'Bots:SpawnLimit'                => array(71, 'Bots one character can have out. A full raid needs 71.'),
        'Bots:CreationLimit'             => array(150, 'Bots that can be created.'),
        'Bots:BotCharacterLevel'         => array(0, 'Level a character needs to use bots.'),
        'Bots:BotLevelsWithOwner'        => array('false', 'Bots level with their owner at once.'),
        'Bots:HealOnSpawn'               => array('false', 'A spawned bot has full health.'),
        'Bots:BotGroupXP'                => array('false', 'Experience for kills by bots outside your group.'),
        'Bots:AllowBotEquipAnyRaceGear'  => array('false', 'Bots may wear gear of other races.'),
        'Bots:CasterStopMeleeLevel'      => array(13, 'Level at which casters stop fighting with weapons.'),
        'Bots:LeashDistance'             => array(562500, 'How far bots go from their leader, squared.'),
        'Bots:EraSpellRecovery'          => array('true', 'Pause after each spell, like the 2001 client.'),
        'Bots:EraSpecialization'         => array('true', 'Only one casting specialization above 50.'),
        'Bots:EraAbilityReuse'           => array('true', 'Kick, bash, backstab and taunt as often as on the 2001 client.'),
    ),
    'Epics of bots (^epic)' => array(
        'Bots:EpicMinLevel'              => array(60, 'Lowest level a bot can start at.'),
        'Bots:EpicErrandSeconds'         => array(172800, 'Free time the errands take, in seconds. 0 = none.'),
        'Bots:EpicTripSeconds'           => array(21600, 'Free time a later bot of a class takes to go and finish its epic alone, in seconds. 0 = none.'),
        'Bots:EpicSkipCost'              => array(10000, 'Platinum that skips the errands (^epic pay). 0 = free.'),
        'Bots:EpicMaxContracts'          => array(3, 'Bots on errands at once, per player.'),
        'Bots:EpicBossCooldownSeconds'   => array(86400, 'Seconds before a boss counts again for the same player.'),
        'Bots:EpicSummonCooldownSeconds' => array(86400, 'Seconds before a bot can call its boss again.'),
        'Bots:EpicSummonedBossSeconds'   => array(1800, 'Seconds until a called boss leaves, if nobody fights it.'),
    ),
    'Coldain rings and prayer shawls of bots (^ring, ^shawl)' => array(
        'Bots:EventMinLevel'             => array(60, 'Lowest level a bot can start at.'),
        'Bots:EventMaxContracts'         => array(3, 'Bots on errands at once, per player. Epics are counted apart.'),
        'Bots:RingErrandSeconds'         => array(172800, 'Free time the errands for a ring take, in seconds. 0 = none.'),
        'Bots:RingSkipCost'              => array(10000, 'Platinum that skips them (^ring pay). 0 = free.'),
        'Bots:ShawlErrandSeconds'        => array(345600, 'Free time the errands for a shawl take, in seconds. 0 = none.'),
        'Bots:ShawlSkipCost'             => array(20000, 'Platinum that skips them (^shawl pay). 0 = free.'),
    ),
    'PlayerBots in the world' => array(
        'PlayerBots:InviteLevelGap'           => array(5, 'Levels between you and a PlayerBot you can recruit.'),
        'PlayerBots:PlayerBotMaxLevel'        => array(60, 'Highest level a PlayerBot can have.'),
        'PlayerBots:StaticBotsRandomLevel'    => array('true', 'Standing ones outside dungeons have any level.'),
        'PlayerBots:LoreRaces'                => array('true', 'Home races in home lands.'),
        'PlayerBots:NonLoreRaceChance'        => array(15, 'Percent that are strangers there.'),
        'PlayerBots:PlayerBotsGuildChance'    => array(50, 'Percent with a guild tag.'),
        'PlayerBots:CorpseDecayTimer'         => array(3600000, 'How long their corpses lie, in milliseconds.'),
        'PlayerBots:CanClientsAggroPlayerBots' => array('false', 'Players can attack them.'),
    ),
    'PlayerBot chat' => array(
        'PlayerBotChat:ChatEnabled'                => array('true', 'All small talk on or off.'),
        'PlayerBotChat:SpontaneousEnabled'         => array('true', 'They start conversations.'),
        'PlayerBotChat:SpontaneousMaxPerZonePerHr' => array(20, 'At most this many per zone and hour.'),
        'PlayerBotChat:SpontaneousTellsEnabled'    => array('true', 'They send tells to players on their own.'),
        'PlayerBotChat:ResponseCapPerMessage'      => array(2, 'How many answer one line.'),
    ),
);

$pb_encounters = pb_rows("SELECT * FROM `bot_raid_encounters` ORDER BY `learned`, `zone`, `name`");
$pb_resist     = array(0 => '-', 1 => 'magic', 2 => 'fire', 3 => 'cold', 4 => 'poison', 5 => 'disease');

pb_begin($route, 'For whoever runs the server: what can be tuned, and where it lives in the database. Players do not need this page.', array(
    'rules'      => 'Rules, with the values of this server',
    'encounters' => 'Raid encounters',
    'policy'     => 'What auto-pull may take',
    'tables'     => 'Tables',
    'tools'      => 'Test tools',
));
?>

<?php pb_h('rules', 'Rules, with the values of this server'); ?>
<p>They are rows in <b>rule_values</b>. Change them there, then <?= pb_cmd('#reload rules') ?> in game.</p>
<?php foreach ($pb_rules as $title => $rules) { ?>
<h3><?= $title ?></h3>
<table class="pb-table">
    <thead><tr><th>Rule</th><th class="pb-num">Value here</th><th>Meaning</th></tr></thead>
    <tbody>
    <?php foreach ($rules as $name => $r) {
        $value = pb_rule($name, $r[0]);
        if (is_numeric($value) && strpos($value, '.') !== false) {
            $value = rtrim(rtrim($value, '0'), '.');
        }
        echo '<tr><td>' . $name . '</td><td class="pb-num"><b>' . htmlspecialchars($value) . '</b></td><td>' . $r[1] . '</td></tr>';
    } ?>
    </tbody>
</table>
<?php } ?>

<?php pb_h('encounters', 'Raid encounters'); ?>
<p>One row in <b>bot_raid_encounters</b> tells the bots what to do differently against one NPC. They write rows themselves while they raid (<i>learned</i> = 1). A row you write by hand (<i>learned</i> = 0) is never overwritten.</p>
<table class="pb-table">
    <thead><tr><th>Column</th><th>Meaning</th></tr></thead>
    <tbody>
        <tr><td>npc_type_id</td><td>The NPC, by its number. It is in the address of its page here.</td></tr>
        <tr><td>caster_min_range</td><td>Casters and healers stay at least this far away. Do not use it on monsters that resist spells from outside their melee reach.</td></tr>
        <tr><td>avoid_front</td><td>1: nobody but the tank stands in front of it.</td></tr>
        <tr><td>assist_hp</td><td>Damage waits until it is at this percentage of health. 0: as usual.</td></tr>
        <tr><td>zone, resist_type</td><td>Resist to buff when that monster is targeted: 1 magic, 2 fire, 3 cold, 4 poison, 5 disease. A normal group also keeps it up in that zone with nothing targeted; a raid does not.</td></tr>
        <tr><td>name, notes</td><td>For people.</td></tr>
    </tbody>
</table>
<p>Example: against Lady Vox, buff cold resistance and leave her to the tank until 90%.</p>
<div class="pb-say">INSERT INTO bot_raid_encounters
  (npc_type_id, name, zone, caster_min_range, avoid_front, assist_hp, resist_type, learned, notes)
VALUES
  (73057, 'Lady Vox', 'permafrost', 0, 0, 90, 3, 0, 'frost breath');</div>
<p>Then <?= pb_cmd('^tactics reload') ?> in that zone. Every zone reads the table once, when it first needs it.</p>
<?php if ($pb_encounters) { ?>
<h3>On this server now</h3>
<p class="pb-filter"><input type="text" placeholder="Filter by name or zone"></p>
<table class="pb-table pb-filterable">
    <thead><tr><th>NPC</th><th>Zone</th><th class="pb-num">Casters back</th><th>Avoid front</th><th class="pb-num">Damage from</th><th>Resist</th><th>Written by</th></tr></thead>
    <tbody>
    <?php foreach ($pb_encounters as $e) {
        echo '<tr><td>' . pb_npc($e['npc_type_id'], $e['name']) . '</td><td>' . htmlspecialchars($e['zone']) . '</td><td class="pb-num">' . ((int) $e['caster_min_range'] ?: '-')
            . '</td><td>' . ($e['avoid_front'] ? 'yes' : '-') . '</td><td class="pb-num">' . ($e['assist_hp'] ? (int) $e['assist_hp'] . '%' : '-')
            . '</td><td>' . ($pb_resist[$e['resist_type']] ?? '-') . '</td><td>' . ($e['learned'] ? 'the bots' : 'hand') . '</td></tr>';
    } ?>
    </tbody>
</table>
<?php } ?>

<?php pb_h('policy', 'What auto-pull may take'); ?>
<p>Bots pull by themselves only what looks like ordinary trash. The table <b>bot_pull_policy</b> corrects that for single NPCs: <i>pull</i> 1 allows one that the rules keep back, 0 forbids one that they let through. <?= pb_cmd('^tactics reload') ?> rereads it.</p>
<?php if (!pb_rows("SHOW TABLES LIKE 'bot_pull_policy'")) { ?>
<div class="pb-note"><b>This server does not have that table.</b> The rules alone decide. To create it, run <i>utils/sql/git/bots/optional/2026_10_24_bots_pull_policy.sql</i> from the server source.</div>
<?php } ?>
<p>Players have their own list with <?= pb_cmd('^pull never') ?>, which needs no table.</p>

<?php pb_h('tables', 'Tables'); ?>
<table class="pb-table">
    <thead><tr><th>Table</th><th>Contents</th></tr></thead>
    <tbody>
        <tr><td>playerbot_zones</td><td>Level range and dungeon mark of each zone</td></tr>
        <tr><td>playerbot_classes, playerbot_races, playerbot_class_races</td><td>Who can appear, and how often</td></tr>
        <tr><td>playerbot_lore_races, playerbot_lore_classes</td><td>Who lives where</td></tr>
        <tr><td>playerbot_gear_draws, playerbot_gear_items</td><td>Their gear by level</td></tr>
        <tr><td>playerbot_trades</td><td>Everything on the <?= pb_page('player_bots_trading', 'Trading') ?> page</td></tr>
        <tr><td>playerbot_chat_*</td><td>What they understand and say</td></tr>
        <tr><td>bot_data, bot_inventories, bot_vault</td><td>The bots of players, their gear and vaults</td></tr>
        <tr><td>bot_epic_contracts, bot_epic_classes, bot_epic_bosses, bot_epic_steps, bot_epic_finished</td><td>Epics of bots: who is how far, and per class the items, bosses, errands and quest NPC</td></tr>
        <tr><td>bot_event_contracts, bot_event_defs, bot_event_bosses, bot_event_steps, bot_event_finished</td><td>Coldain rings and prayer shawls of bots: who is how far, and the item, fight, errands and quest NPC</td></tr>
        <tr><td>bot_raid_roster</td><td>Raid rosters</td></tr>
        <tr><td>bot_spells_entries, bot_spell_settings, bot_spell_casting_chances</td><td>Which spells each class uses, the settings of single bots, and how stances change them</td></tr>
        <tr><td>bot_command_settings</td><td>Access level and other names of every command</td></tr>
        <tr><td>spawn2, spawnentry (NPC <?= (int) pb_rule('PlayerBots:PlayerBotId', 679) ?>)</td><td>Where PlayerBots appear</td></tr>
    </tbody>
</table>

<?php pb_h('tools', 'Test tools'); ?>
<ul>
    <li><?= pb_cmd('^raidkit group') ?> makes five geared bots for the roles your class leaves open. <?= pb_cmd('^raidkit raid:4') ?> makes a raid of four groups. Status 250. The raid form replaces your roster.</li>
    <li>The zone logs tell why bots did what they did: look for <b>[BotTactics]</b>, <b>[PullAudit]</b> and <b>[FDPull]</b>.</li>
</ul>
<?php
$print_buffer .= pb_end($route);
