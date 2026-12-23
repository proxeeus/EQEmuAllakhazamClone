<?php
$page_title = 'Bot Troubleshooting';

pb_begin($route, 'Find what you see on the left.');

$pb_faq = array(
    'Bots do nothing' => array(
        array('A bot just stands there', 'It is in no group. ' . pb_cmd('^party') . ', or target it and ' . pb_cmd('/invite') . ' it.'),
        array('It is grouped and still stands there', 'It may be on hold or suspended: ' . pb_cmd('^hold clear spawned') . ', ' . pb_cmd('^release spawned') . '. Or in the Passive stance: ' . pb_cmd('^botstance 2') . '. Or tactics are off: ' . pb_cmd('^tactics on') . '.'),
        array('They do not follow me', 'There is a camp. Say ' . pb_cmd('follow me') . '. For a single bot: ' . pb_cmd('^guard clear') . '.'),
        array('They ignore a monster far from camp', 'With a camp they fight within 100 of it. Attack it yourself with auto-attack on, or break camp.'),
        array('They wait before they attack', 'They give the tank a lead: 3 seconds in a group, 8 in a raid. ' . pb_cmd('^attack now') . ' sends everybody at once.'),
        array('One stops in the middle of a fight', 'It has 80% of the tank\'s hate. It goes on under 70%.'),
    ),
    'Healing and spells' => array(
        array('My healer hardly heals', 'Check ' . pb_cmd('^botstance current') . '. In 6 or 8 it casts next to nothing, in 5 and 7 less. Go back to ' . pb_cmd('^botstance 2') . '.'),
        array('My enchanter does not mez an add', 'Mez works up to level 55 (up to 61 with Rapture), and some monsters are immune. Give the add to a second tank.'),
        array('Nobody cures me', 'Bots cure poison and disease between fights only. In a fight, or for blindness: ' . pb_cmd('^cure poison') . '.'),
        array('A boss resists everything', 'It may resist all spells from outside its melee reach. The bots move in by themselves; stand closer if you cast yourself. See ' . pb_page('player_bots_raid_targets', 'Raid targets') . '.'),
        array('&ldquo;No bots are capable of performing this action&rdquo;', 'You have a monster targeted: clear it. Or the bot\'s level is too low, it is in another group, or the spell does not work indoors.'),
        array('My casters do nothing in a fight', 'The mob may be immune to magic, like the royal guards of Icewell Keep. Nothing harmful lands on it, so they sit and save their mana for the next one.'),
        array('A bot casts a spell I do not want', 'Forbid it: ' . pb_page('player_bots_classes', 'Choosing the spells a bot uses', 'settings') . '.'),
        array('My necromancer or shaman is always hurt', 'They trade health for mana on purpose.'),
    ),
    'Pulling' => array(
        array('Auto-pull does nothing', 'It needs a camp, and you standing still within 100 of it. ' . pb_cmd('^tactics') . ' shows its state. After ' . pb_cmd('stop') . ', say ' . pb_cmd('pull') . ' to let it go on.'),
        array('It says there is nothing to take', 'What is near is too strong, friendly or linked. Say ' . pb_cmd('pull further') . ', or pull a certain one with ' . pb_cmd('^pull') . '.'),
        array('Nobody pulls the boss', 'The raid is not ready, or the boss is yours to order. ' . pb_cmd('^ready') . ' tells what is missing.'),
        array('Splitting takes forever', 'Some rooms are like that. Set the camp further back, or say ' . pb_cmd('bring them') . '.'),
    ),
    'Recruiting and gear' => array(
        array('&ldquo;Cannot invite a PlayerBot above the configured level cap&rdquo;', 'It is more than ' . (int) pb_rule('PlayerBots:InviteLevelGap', 5) . ' levels away from you, above or below.'),
        array('&ldquo;Failed to query name availability&rdquo;', 'The name is taken. Give another one: ' . pb_cmd('^invite Borgut') . '.'),
        array('The trade window does not open', 'Right, not with your own bots. Item on the cursor, then ' . pb_cmd('^invgive') . '.'),
        array('I took off an item and it is gone', 'It was the bot\'s own and went to its vault: ' . pb_cmd('^vaultlist') . '.'),
        array('It will not take my arrows', 'Only full stacks are accepted.'),
        array('My rogue says that it cannot backstab', 'It needs a piercing weapon in slot 13.'),
    ),
    'Coming, going, dying' => array(
        array('A bot is missing after zoning', 'It was not in your group or raid. ' . pb_cmd('^spawn Borgut') . '.'),
        array('&ldquo;... is holding camp ... since you died&rdquo;', 'It waits at your corpse for up to 10 minutes. Go back, or ' . pb_cmd('^recall') . '.'),
        array('My group is gone after logging in', 'Groups end when you log out. ' . pb_cmd('^party') . '.'),
        array('The raid comes back at every login', 'It is saved. ' . pb_cmd('^disbandraid') . ' ends it.'),
        array('I get no experience', 'A bot outside your group did the most damage, or a PlayerBot did. In a raid your share is very small.'),
        array('A monster died and left no corpse', 'A PlayerBot that is not yours landed the last hit.'),
    ),
);
$pb_i = 0;
foreach ($pb_faq as $title => $rows) {
    pb_h('t' . $pb_i++, $title); ?>
<table class="pb-table">
    <tbody>
    <?php foreach ($rows as $r) {
        echo '<tr><td style="width:36%"><b>' . $r[0] . '</b></td><td>' . $r[1] . '</td></tr>';
    } ?>
    </tbody>
</table>
<?php }

$print_buffer .= pb_end($route);
