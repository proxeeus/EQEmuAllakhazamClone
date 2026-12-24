<?php
/**
 * Shared parts of the PlayerBot guide: chapter list, chapter header and footer, live rule values,
 * and links for the commands, items, spells, NPCs and zones the chapters mention.
 */

/** The chapters, in reading order: route => [menu label, one line about it] */
function pb_chapters()
{
    return array(
        'player_bots_overview'        => array('Guide home', 'What the PlayerBots are, and which chapter to read.'),
        'player_bots_usage'           => array('Getting started', 'Recruit your first bots, group up, go hunting.'),
        'player_bots_world'           => array('PlayerBots in the world', 'Who the wild ones are, where they live, how they talk.'),
        'player_bots_trading'         => array('Trading', 'Everything PlayerBots buy, sell and enchant, with prices.'),
        'player_bots_orders'          => array('Giving orders', 'Plain words in chat, tells, and the commands you use most.'),
        'player_bots_gear'            => array('Gear and the vault', 'Equip bots, take your items back, what the vault keeps.'),
        'player_bots_epics'           => array('Epics', 'How your bots earn their epic weapons, class by class.'),
        'player_bots_ring'            => array('Coldain ring', 'How your bots earn the 10th Coldain ring in the Ring War.'),
        'player_bots_shawl'           => array('Prayer shawl', 'How your bots earn the last Coldain prayer shawl.'),
        'player_bots_group'           => array('Group play', 'What a group does by itself, deaths, corpses, experience.'),
        'player_bots_pulling'         => array('Camps and pulling', 'Camps, pull queue, auto-pull, feign death splits.'),
        'player_bots_classes'         => array('Class guide', 'What each class does as a bot and how to use it.'),
        'player_bots_raids'           => array('Leading raids', 'Build a raid, prepare it, fight, recover, disband.'),
        'player_bots_raid_targets'    => array('Raid targets', 'Every classic, Kunark and Velious target, read for a bot raid.'),
        'player_bots_commands'        => array('Command reference', 'Every ^ command, searchable.'),
        'player_bots_troubleshooting' => array('Troubleshooting', 'Why bots do not do what you expect.'),
        'player_bots_server'          => array('Server settings', 'The rules and tables behind it, for the server owner.'),
    );
}

/** A server rule as it is set in the database, or $default when it is not there. */
function pb_rule($name, $default)
{
    static $rules = null;

    if ($rules === null) {
        $rules  = array();
        $result = db_mysql_query(
            "SELECT `rule_name`, `rule_value` FROM `rule_values` WHERE `ruleset_id` = 1 AND (
                `rule_name` LIKE 'Bots:%' OR `rule_name` LIKE 'PlayerBots:%' OR `rule_name` LIKE 'PlayerBotChat:%'
                OR `rule_name` LIKE 'Character:%')"
        );
        while ($result && $row = mysqli_fetch_assoc($result)) {
            $rules[$row['rule_name']] = $row['rule_value'];
        }
    }

    return isset($rules[$name]) ? $rules[$name] : $default;
}

function pb_rule_on($name, $default)
{
    $value = strtolower(trim(pb_rule($name, $default ? 'true' : 'false')));

    return in_array($value, array('true', '1', 'on', 'yes', 'enabled'));
}

/** 172800 => "48 hours" */
function pb_time($seconds)
{
    $seconds = (int) $seconds;
    foreach (array(3600 => 'hour', 60 => 'minute') as $size => $unit) {
        if ($seconds >= $size) {
            $n = (int) round($seconds / $size);
            return $n . ' ' . $unit . ($n == 1 ? '' : 's');
        }
    }

    return $seconds . ' seconds';
}

/** Rows of a query, or an empty array when the table is missing on this server. */
function pb_rows($query)
{
    try {
        $result = db_mysql_query($query);
    } catch (mysqli_sql_exception $e) {
        return array();
    }

    $rows = array();
    while ($result && $row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

/** A command or a chat line: a click copies it. */
function pb_cmd($text)
{
    return '<code class="pb-cmd" title="Click to copy">' . htmlspecialchars($text) . '</code>';
}

function pb_page($route, $label, $anchor = '')
{
    return '<a href="?a=' . $route . ($anchor ? '#' . $anchor : '') . '">' . $label . '</a>';
}

function pb_item($id, $name)
{
    return get_item_icon_from_id((int) $id) . ' <a href="?a=item&id=' . (int) $id . '">' . htmlspecialchars($name) . '</a>';
}

function pb_spell($id, $name)
{
    return '<a href="?a=spell&id=' . (int) $id . '">' . htmlspecialchars($name) . '</a>';
}

/** Spells by exact name: link to the spell page. The ids are read once per page. */
function pb_spell_by_name($name)
{
    static $ids = array();

    if (!array_key_exists($name, $ids)) {
        global $database;
        $rows       = pb_rows("SELECT `id` FROM `spells_new` WHERE `name` = '" . mysqli_real_escape_string($database, $name) . "' ORDER BY `id` LIMIT 1");
        $ids[$name] = $rows ? $rows[0]['id'] : 0;
    }

    return $ids[$name] ? pb_spell($ids[$name], $name) : htmlspecialchars($name);
}

function pb_npc($id, $name)
{
    return '<a href="?a=npc&id=' . (int) $id . '">' . htmlspecialchars(trim(str_replace(array('_', '#'), array(' ', ''), $name))) . '</a>';
}

/** Opens a chapter: the chapter bar, then the lead paragraph. Contents go between this and pb_end(). */
function pb_begin($route, $lead, $contents = array())
{
    ob_start();
    $chapters = pb_chapters();

    echo '<div class="pb-guide">';
    echo '<div class="pb-chapters container_div">';
    foreach ($chapters as $r => $c) {
        echo $r == $route ? '<b>' . $c[0] . '</b>' : pb_page($r, $c[0]);
        echo ' ';
    }
    echo '</div>';

    if ($lead) {
        echo '<p class="pb-lead">' . $lead . '</p>';
    }

    if ($contents) {
        echo '<div class="pb-toc container_div"><h2 class="section_header" id="toc">On this page</h2><ol>';
        foreach ($contents as $anchor => $label) {
            echo '<li><a href="#' . $anchor . '">' . $label . '</a></li>';
        }
        echo '</ol></div>';
    }
}

/** Closes a chapter with links to the one before and the one after, and returns its HTML. */
function pb_end($route)
{
    $chapters = pb_chapters();
    $routes   = array_keys($chapters);
    $at       = array_search($route, $routes);

    echo '<div class="pb-pager">';
    if ($at > 0) {
        echo '<span>Previous: ' . pb_page($routes[$at - 1], $chapters[$routes[$at - 1]][0]) . '</span>';
    }
    if ($at < count($routes) - 1) {
        echo '<span class="pb-next">Next: ' . pb_page($routes[$at + 1], $chapters[$routes[$at + 1]][0]) . '</span>';
    }
    echo '</div></div>';

    return ob_get_clean();
}

/** A section heading in the site's style, with its anchor. */
function pb_h($anchor, $label)
{
    echo '<h2 class="section_header" id="' . $anchor . '">' . $label . '</h2>';
}
