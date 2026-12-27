<?php
$page_title = 'Bot Command Reference';

/**
 * Every command: group => (command name => (what to type, what it does)). In "what to type", | separates forms.
 * Aliases and access levels are not written here: they come from bot_command_settings.
 */
$pb_commands = array(
    'Getting and keeping bots' => array(
        'invite'         => array('^invite|^invite Borgut', 'Recruit the PlayerBot you target, under its own name or a new one.'),
        'botcreate'      => array('^botcreate Borgut 1 8 0', 'Make a new bot: name, class number, race number, sex (0 male, 1 female). It starts without any gear. Races: 1 human, 2 barbarian, 3 erudite, 4 wood elf, 5 high elf, 6 dark elf, 7 half elf, 8 dwarf, 9 troll, 10 ogre, 11 halfling, 12 gnome, 128 iksar.'),
        'botlist'        => array('^botlist|^botlist class 2|^botlist name Bor', 'List your bots, all or filtered by class, race or part of the name. [R] marks the raid roster.'),
        'botspawn'       => array('^botspawn Borgut', 'Bring a bot into the game next to you, at full health and mana.'),
        'botcamp'        => array('^botcamp|^botcamp spawned', 'Log out the bot you target, or all of them. Not during a fight.'),
        'botsummon'      => array('^botsummon|^botsummon spawned', 'Teleport the bot, or all, to you.'),
        'recall'         => array('^recall|^recall Borgut', 'After your death: call off the bots that hold camp for you, so that you can spawn them where you are.'),
        'botreport'      => array('^botreport', 'Health and mana of your bots.'),
        'stats'          => array('^stats', 'All numbers of the bot you target.'),
        'botdelete'      => array('^botdelete', 'Destroy the bot you target for good, without asking again.'),
        'botupdate'      => array('^botupdate', 'Bring all bots to your level. Rarely needed, they follow it by themselves.'),
        'guildinvite'    => array('^guildinvite|^guildinvite all', 'Take the bot you target, or every bot you own, into your guild.'),
        'guildremove'    => array('^guildremove|^guildremove all', 'Out of the guild again.'),
        'botclone'       => array('^botclone Newname', 'Copy the bot you target with all its gear.'),
    ),
    'Group and raid' => array(
        'party'          => array('^party|^party raid 4', 'Fill your group with the roles it lacks, or form a raid.'),
        'createraid'     => array('^createraid 4', 'Form a raid of 2 to 12 groups, the roster first.'),
        'disbandraid'    => array('^disbandraid|^disbandraid keep', 'End the raid and log the bots out, or keep them.'),
        'raidshow'       => array('^raidshow', 'Print the raid: groups, levels, classes, health, mana.'),
        'raidgroup'      => array('^raidgroup|^raidgroup 3', 'Tell your raid group, or move you to another.'),
        'addtoroster'    => array('^addtoroster Borgut', 'Put a bot on the raid roster.'),
        'removefromroster' => array('^removefromroster Borgut', 'Take it off.'),
        'rosterlist'     => array('^rosterlist', 'Print the raid roster.'),
        'tactics'        => array('^tactics|^tactics mt Borgut|^tactics mt auto|^tactics chain 3|^tactics chain auto|^tactics layout|^tactics off|^tactics on|^tactics reload', 'Print the plan. Or set the main tank, the spacing of the heal chain, lay out the raid again, switch tactics off and on, reread the raid encounter table.'),
        'ready'          => array('^ready', 'One line: can we pull? GO or WAIT, and why.'),
        'raidkit'        => array('^raidkit group|^raidkit raid:4', 'Make a complete, geared set of bots at your level. The raid form replaces your raid roster.'),
    ),
    'Camp and pull' => array(
        'setcamp'        => array('^setcamp|^setcamp clear|^setcamp show', 'Make camp where you stand, break it, or show it.'),
        'pull'           => array('^pull|^pull force|^pull list|^pull cancel|^pull auto|^pull auto 400|^pull auto off|^pull wait 60|^pull wait default|^pull never|^pull never list|^pull allow', 'Bring your target to camp, and everything about the pull queue and auto-pull.'),
        'fdpull'         => array('^fdpull|^fdpull Sastiz|^fdpull cancel', 'Send a monk to tag your target, for a split by hand.'),
        'fd'             => array('^fd', 'That monk feigns where it is.'),
    ),
    'Fight, wait, stay' => array(
        'attack'         => array('^attack|^attack now', 'Your bots attack your target, the main tank first and the others when it has its lead. With now: all at once.'),
        'hold'           => array('^hold|^hold spawned|^hold clear spawned', 'Do not attack anything, until cleared.'),
        'guard'          => array('^guard|^guard clear', 'Stay on this spot and defend from it.'),
        'suspend'        => array('^suspend', 'Do nothing at all.'),
        'release'        => array('^release', 'Undo ^suspend.'),
        'botstance'      => array('^botstance 2|^botstance current', 'Set or show the stance.'),
        'taunt'          => array('^taunt on|^taunt off', 'Taunting. In a group the plan decides this, so it only matters with tactics off.'),
        'rdefensive'     => array('^rdefensive', 'A warrior bot of 55 or more uses Defensive Discipline now.'),
        'casterrange'    => array('^casterrange 40|^casterrange 40 ownerraid|^casterrange current', 'How far from the mob casters stand: 0 to 300. 0 is the usual distance of the class.'),
        'botstopmeleelevel' => array('^botstopmeleelevel 20|^botstopmeleelevel sync|^botstopmeleelevel reset', 'Level from which a caster no longer fights with its weapon. Sync means from now on.'),
        'bottogglearcher' => array('^bottogglearcher on|^bottogglearcher off', 'Fight with bow and arrows.'),
        'clickitem'      => array('^clickitem 13', 'Use the click effect of the item worn in that slot.'),
        'precombat'      => array('^precombat', 'With a monster targeted: bards sing their combat songs before the fight starts.'),
        'botfollowdistance' => array('^botfollowdistance set 184|^botfollowdistance clear', 'How close is close enough when following. The number is the distance squared: 184 is about 14, 2500 is 50.'),
    ),
    'Spells on request' => array(
        'cure'           => array('^cure poison|^cure disease|^cure blindness', 'Cure your target, or you.'),
        'resurrect'      => array('^resurrect', 'Resurrect the corpse you target. Cleric 29, paladin 49.'),
        'summoncorpse'   => array('^summoncorpse', 'A necromancer (39+) or shadow knight (51+) brings your corpse to you, even one already resurrected. Target another player for theirs. A summoner in the middle of a buff stops it. It also happens by itself, once you stand still.'),
        'escape'         => array('^escape', 'Take the group to the safe spot of the zone. Druid or wizard 57.'),
        'circle'         => array('^circle dreadlands', 'Druid port with the group. Wants the short zone name.'),
        'portal'         => array('^portal dreadlands|^portal dreadlands single', 'Wizard port with the group, or only you.'),
        'depart'         => array('^depart dreadlands', 'The same, by whoever can.'),
        'sendhome'       => array('^sendhome', 'A wizard of 50 sends you to your bind point.'),
        'bindaffinity'   => array('^bindaffinity', 'Bind you here.'),
        'movementspeed'  => array('^movementspeed|^movementspeed group', 'Run speed, outdoors.'),
        'invisibility'   => array('^invisibility living|^invisibility undead|^invisibility see', 'Invisible to the living, to the undead, or see invisible.'),
        'levitation'     => array('^levitation', 'Levitate.'),
        'waterbreathing' => array('^waterbreathing', 'Breathe under water.'),
        'resistance'     => array('^resistance fire|^resistance cold|^resistance poison|^resistance disease|^resistance magic', 'The best resist buff of that kind.'),
        'lull'           => array('^lull', 'Calm the monster you target.'),
        'memblur'        => array('^memblur', 'An enchanter makes it forget its hate.'),
        'mesmerize'      => array('^mesmerize', 'Mez the monster you target, up to level 55, or 61 with Rapture. Uses the best mez that is ready.'),
        'charm'          => array('^charm', 'An enchanter of 12 or more charms the monster you target, with its best charm.'),
        'rune'           => array('^rune', 'A small rune.'),
        'dmf'            => array('^dmf', 'Necromancer 44: levitate and breathe water.'),
        'ultravision'    => array('^ultravision', 'See in the dark. Enchanter or shaman 29.'),
        'size'           => array('^size shrink', 'A shaman of 19 makes you smaller. There is no growing in this era.'),
        'lich'           => array('^lich', 'The necromancer you target starts trading health for mana. From level 8.'),
        'identify'       => array('^identify', 'Casts Identify.'),
    ),
    'Skills' => array(
        'picklock'       => array('^picklock', 'A rogue or bard opens the locked doors right next to you.'),
        'pickpocket'     => array('^pickpocket', 'A rogue steals from your target. Stand close to it. If it notices, it attacks you.'),
        'applypoison'    => array('^applypoison', 'The rogue bot you target (18+) uses the poison on your cursor.'),
        'applypotion'    => array('^applypotion', 'The same for potions that only rogues can use.'),
    ),
    'Gear' => array(
        'inventorygive'  => array('^inventorygive|^inventorygive 14|^inventorygive byname Borgut', 'Give the item on your cursor to the bot.'),
        'inventorylist'  => array('^inventorylist', 'What the bot wears, with slot numbers.'),
        'inventoryremove' => array('^inventoryremove 13', 'Take off what is in that slot: yours comes back, the bot\'s own goes to its vault.'),
        'vaultlist'      => array('^vaultlist', 'What is in the vault of the bot.'),
        'vaultequip'     => array('^vaultequip 2|^vaultequip 2 14', 'Put on something from the vault, in a slot of your choice.'),
        'epic'           => array('^epic|^epic start|^epic pay|^epic summon|^epic finish|^epic swap|^epic use off|^epic list', 'The bot you target earns the epic of its class. Alone, it tells where the bot stands. More in the chapter Epics.'),
        'ring'           => array('^ring|^ring start|^ring pay|^ring summon|^ring finish|^ring list', 'The bot you target earns the Ring of Dain Frostreaver IV. Alone, it tells where the bot stands. More in the chapter Coldain ring.'),
        'shawl'          => array('^shawl|^shawl start|^shawl pay|^shawl finish|^shawl list', 'The bot you target earns the Runed Coldain Prayer Shawl. Alone, it tells where the bot stands. More in the chapter Prayer shawl.'),
        'itemuse'        => array('^itemuse|^itemuse empty', 'Who can use the item on your cursor? With empty: only those with a free slot.'),
    ),
    'Choosing spells' => array(
        'spellshow'      => array('^spellshow|^spellshow 1 heal', 'The spells a bot uses, with their numbers.'),
        'spellsettingsadd' => array('^spellsettingsadd 1426 1 0 0', 'Make a setting: spell, priority (lowest first), 0, 0.'),
        'spellsettingsupdate' => array('^spellsettingsupdate 1426 5 0 0', 'Change it.'),
        'spellsettingstoggle' => array('^spellsettingstoggle 1426 off|^spellsettingstoggle 1426 on', 'Forbid or allow the spell. Needs a setting.'),
        'spellsettingsdelete' => array('^spellsettingsdelete 1426', 'Back to normal.'),
        'ssshow'         => array('^ssshow', 'The settings of the bot, by row.'),
        'sstoggle'       => array('^sstoggle 1', 'Switch a row on or off.'),
        'ssdel'          => array('^ssdel 1', 'Delete a row. Show the list again before the next one.'),
        'enforcespellsettings' => array('^enforcespellsettings true|^enforcespellsettings false', 'Use only spells that have a setting. Without any, the bot casts nothing.'),
        'spells'         => array('^spells', 'Older list of spells. ^spellshow is better with the 2001 client.'),
        'spellsettings'  => array('^spellsettings', 'Older list of settings. Use ^ssshow.'),
    ),
    'Pets' => array(
        'petsettype'     => array('^petsettype earth', 'Pet of a magician: water, fire, air, earth, or monster (30+).'),
        'petgetlost'     => array('^petgetlost', 'Send the pet away.'),
        'petremove'      => array('^petremove', 'Switch a druid, necromancer or enchanter between its own pet and being free for a charmed one.'),
    ),
    'Heal rotations by hand' => array(
        'healrotationcreate' => array('^healrotationcreate Aldric 5 off off off', 'Start a rotation with this cleric, druid or shaman: seconds between heals, fast heals, adaptive targeting, casting override. Give all four or none.'),
        'healrotationaddmember' => array('^healrotationaddmember Mirelle Aldric', 'Add Mirelle to the rotation of Aldric.'),
        'healrotationremovemember' => array('^healrotationremovemember Mirelle', 'Take a healer out.'),
        'healrotationaddtarget' => array('^healrotationaddtarget Borgut Aldric', 'Heal Borgut in the rotation of Aldric.'),
        'healrotationremovetarget' => array('^healrotationremovetarget Borgut Aldric', 'No longer.'),
        'healrotationcleartargets' => array('^healrotationcleartargets Aldric', 'Remove all targets.'),
        'healrotationstart' => array('^healrotationstart Aldric', 'Begin. Needs a target.'),
        'healrotationstop' => array('^healrotationstop Aldric', 'Stop.'),
        'healrotationlist' => array('^healrotationlist Aldric', 'Members, targets and settings.'),
        'healrotationchangeinterval' => array('^healrotationchangeinterval Aldric 4', 'Seconds between heals, 1 to 30.'),
        'healrotationfastheals' => array('^healrotationfastheals Aldric on', 'Use quick heals.'),
        'healrotationadaptivetargeting' => array('^healrotationadaptivetargeting Aldric on', 'Pick the target that needs it most.'),
        'healrotationcastingoverride' => array('^healrotationcastingoverride Aldric on', 'Break off other casts for the turn.'),
        'healrotationsethot' => array('^healrotationsethot Borgut Aldric', 'Heal only this one of the targets.'),
        'healrotationclearhot' => array('^healrotationclearhot Aldric', 'All targets again.'),
        'healrotationadjustcritical' => array('^healrotationadjustcritical 4 40 Aldric', 'Health at which a wearer of this armor is in danger. Armor: 0 base, 1 cloth, 2 leather, 3 chain, 4 plate.'),
        'healrotationadjustsafe' => array('^healrotationadjustsafe 4 90 Aldric', 'Health at which it is safe.'),
        'healrotationresetlimits' => array('^healrotationresetlimits Aldric', 'Both back to normal.'),
        'healrotationsave' => array('^healrotationsave Aldric', 'Remember this rotation.'),
        'healrotationdelete' => array('^healrotationdelete Aldric', 'Forget the saved one.'),
    ),
    'Chat and options' => array(
        'chat'           => array('^chat on|^chat off', 'Small talk of the bot you target.'),
        'chatall'        => array('^chatall on|^chatall off', 'The same for all.'),
        'chatstatus'     => array('^chatstatus', 'Who talks, who does not.'),
        'owneroption'    => array('^owneroption autodefend disable|^owneroption autodefend enable|^owneroption spawnmessage silent', 'Your own options. Autodefend: bots attack what attacks you. Spawnmessage: the line they say when they appear (say, tell or silent).'),
        'help'           => array('^help|^help pull', 'All commands, or those with a word in their name.'),
        'findaliases'    => array('^findaliases botspawn', 'Other names of a command.'),
        'actionable'     => array('^actionable', 'The words that say which bots you mean.'),
    ),
    'Looks' => array(
        'botface'        => array('^botface 3', 'Face, 0 to 7.'),
        'botdyearmor'    => array('^botdyearmor 1 255 0 0', 'Dye armor: part, then red, green, blue from 0 to 255. Parts: 0 head, 1 chest, 2 arms, 3 wrists, 4 hands, 5 legs, 6 feet.'),
        'botsurname'     => array('^botsurname Ironfist|^botsurname -remove', 'Give the bot a last name.'),
        'botinspectmessage' => array('^botinspectmessage set target|^botinspectmessage clear target', 'Text in the bot\'s inspect window. Right-click yourself, type the text, right-click yourself again, then use the command: the bot gets a copy.'),
    ),
    'For game masters' => array(
        'timer'          => array('^timer clear spell all', 'Show, set or clear the timers of a bot.'),
    ),
);

$pb_settings = array();
foreach (pb_rows("SELECT * FROM `bot_command_settings`") as $r) {
    $pb_settings[$r['bot_command']] = $r;
}

$pb_toc = array();
foreach (array_keys($pb_commands) as $i => $g) {
    $pb_toc['g' . $i] = $g;
}
$pb_toc['broken'] = 'Commands that do not work';

pb_begin($route, 'Type them in the chat line, in lower case. Where no bot is named, the one you target is meant. Words such as <i>spawned</i> or <i>ownerraid</i> choose others: see ' . pb_page('player_bots_orders', 'which bots a command means', 'who') . '.', $pb_toc);
?>
<p class="pb-filter"><input type="text" placeholder="Search the commands"></p>
<?php foreach (array_keys($pb_commands) as $i => $g) { ?>
<h3 id="g<?= $i ?>"><?= $g ?></h3>
<table class="pb-table pb-filterable">
    <thead><tr><th style="width:42%">Type</th><th>What it does</th></tr></thead>
    <tbody>
    <?php foreach ($pb_commands[$g] as $name => $c) {
        $set     = $pb_settings[$name] ?? array('access' => 0, 'aliases' => '');
        $aliases = array_filter(explode('|', (string) $set['aliases']));
        echo '<tr><td>' . implode(' ', array_map('pb_cmd', explode('|', $c[0]))) . '</td><td>' . $c[1]
            . ($aliases ? ' <span class="pb-also">Also: ^' . implode(', ^', $aliases) . '</span>' : '')
            . ($set['access'] > 0 ? ' <b>Game masters only (status ' . (int) $set['access'] . ').</b>' : '') . '</td></tr>';
    } ?>
    </tbody>
</table>
<?php } ?>

<?php pb_h('broken', 'Commands that do not work'); ?>
<p>You will find these in the game's own help. At present they do nothing useful.</p>
<table class="pb-table">
    <thead><tr><th>Command</th><th>What happens</th><th>Instead</th></tr></thead>
    <tbody>
        <tr><td>^aggressive, ^defensive</td><td>Always unavailable.</td><td><?= pb_cmd('^rdefensive') ?> for warriors</td></tr>
        <tr><td>^follow</td><td>Bots go back to following the leader at once.</td><td><?= pb_cmd('^guard') ?> or <?= pb_cmd('^setcamp') ?></td></tr>
        <tr><td>^food, ^drink</td><td>The bot casts, you get nothing.</td><td></td></tr>
        <tr><td>^botoutofcombat</td><td>No effect.</td><td></td></tr>
        <tr><td>^track, ^inventorywindow, ^spellinfo, ^viewcombos</td><td>They open a window that the 2001 client does not have.</td><td><?= pb_cmd('^inventorylist') ?>, <?= pb_cmd('^spellshow') ?></td></tr>
        <tr><td>^bothaircolor, ^bothairstyle, ^botbeardcolor, ^botbeardstyle, ^boteyes, ^bottogglehelm, ^bottitle, ^botsuffix</td><td>Saved, but the 2001 client does not show them.</td><td><?= pb_cmd('^botface 3') ?>, <?= pb_cmd('^botsurname Ironfist') ?></td></tr>
        <tr><td>^botdetails, ^botheritage, ^bottattoo, ^botwoad</td><td>Made for later races, or not visible.</td><td></td></tr>
    </tbody>
</table>
<p><?= pb_cmd('^bot') ?>, <?= pb_cmd('^botappearance') ?>, <?= pb_cmd('^inventory') ?>, <?= pb_cmd('^healrotation') ?> and <?= pb_cmd('^pet') ?> only print the commands of their family.</p>
<?php
$print_buffer .= pb_end($route);
