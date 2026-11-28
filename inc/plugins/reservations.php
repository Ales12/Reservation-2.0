<?php
// Disallow direct access to this file for security reasons
if(!defined("IN_MYBB"))
{
    die("Direct initialization of this file is not allowed.");
}


//hooks
$plugins->add_hook('misc_start', 'reservations');
$plugins->add_hook('global_intermediate', 'reservations_header');
$plugins->add_hook('global_intermediate', 'reservations_alert_global');

// Alerts
if(class_exists('MybbStuff_MyAlerts_AlertTypeManager')) {
    $plugins->add_hook("global_start", "reservations_alerts");
}


function reservations_info()
{
    return array(
        "name"			=> "Userreservierungen",
        "description"	=> "Dieser Plugin erlaubt das automatische Reservieren.",
        "website"		=> "https://github.com/Ales12/Reservation-2.0",
        "author"		=> "Ales",
        "authorsite"	=> "https://github.com/Ales12",
        "version"		=> "2.0",
        "guid" 			=> "",
        "codename"		=> "",
        "compatibility" => "18*"
    );
}

function reservations_install()
{
    global $db, $mybb;

    if($db->engine=='mysql'||$db->engine=='mysqli')
    {
        $db->query("CREATE TABLE `".TABLE_PREFIX."reservations` (
          `reservation_id` int(10) NOT NULL auto_increment,   
          `reservation` varchar(255) NOT NULL,
          `cat` varchar(255) NOT NULL,
          `gender` varchar(255) NOT NULL,
          `wanted` varchar(255) NOT NULL,
          `uid` int(10) NOT NULL,
          `username` varchar(255) NOT NULL,
          `reserved` int(11) NOT NULL,
          `days` int(11) NOT NULL,
          `count` int(11) NOT NULL default '0',
          PRIMARY KEY (`reservation_id`),
          KEY `uid` (`uid`)
        ) ENGINE=MyISAM".$db->build_create_table_collation());
    }

    $setting_group = array(
        'name' => 'reservation',
        'title' => 'Einstellungen für Reservierung',
        'description' => 'Hier kannst du alles zu deinen Plugin einstellen.',
        'disporder' => 5, // The order your setting group will display
        'isdefault' => 0
    );
    $gid = $db->insert_query ("settinggroups", $setting_group);

    $setting_array = array(
        'name' => 'reservation_userpf',
        'title' => 'FID für Usernamen',
        'description' => 'Gib hier die Profilfeld ID an, worin der Username gespeichert wird. fid dort stehen lassen!',
        'optionscode' => 'text',
        'value' => 'fid2',
        'disporder' => 1,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    $setting_array = array(
        'name' => 'reservation_userres',
        'title' => 'Tagesanzahl für Userreservierungen',
        'description' => 'Wie lange dürfen User reservieren?',
        'optionscode' => 'numeric',
        'value' => '30',
        'disporder' => 2,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    $setting_array = array(
        'name' => 'reservation_userextend',
        'title' => 'Anzahl der Verlängerungen für User',
        'description' => 'Wie oft dürfen User ihre Reservierungen verlängern?',
        'optionscode' => 'numeric',
        'value' => '2',
        'disporder' => 3,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    $setting_array = array(
        'name' => 'reservation_userextend_days',
        'title' => 'Tagesanzahl Verlängerung',
        'description' => 'Wie lange dürfen User ihre Reservierung verlängern?',
        'optionscode' => 'numeric',
        'value' => '14',
        'disporder' => 4,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    $setting_array = array(
        'name' => 'reservation_count_user',
        'title' => 'Anzahl möglicher Reservierungen für Avatar',
        'description' => 'Wie viele Avatarpersonen dürfen User reservieren?',
        'optionscode' => 'numeric',
        'value' => '4',
        'disporder' => 5,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    $setting_array = array(
        'name' => 'reservation_wantedextend_days',
        'title' => 'Tagesanzahl Verlängerung Gesuche',
        'description' => 'Wie lang dürfen User ihre Reservierung verlängern?',
        'optionscode' => 'numeric',
        'value' => '14',
        'disporder' => 6,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);
    $setting_array = array(
        'name' => 'reservation_count_wanted',
        'title' => 'Anzahl möglicher Gesuchsreservierungen',
        'description' => 'Wie viele Gesuchsreservierungen dürfen User reservieren?',
        'optionscode' => 'numeric',
        'value' => '4',
        'disporder' => 7,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    $setting_array = array(
        'name' => 'reservation_guest_allow',
        'title' => 'Gästereservierung',
        'description' => 'Dürfen Gäste reservieren? (Standard auf Ja)',
        'optionscode' => 'yesno',
        'value' => '1',
        'disporder' => 8,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);


    $setting_array = array(
        'name' => 'reservation_guest',
        'title' => 'Tagesanzahl für Gästereservierungen',
        'description' => 'Wie lange dürfen Gäste reservieren?',
        'optionscode' => 'numeric',
        'value' => '7',
        'disporder' => 10,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    $setting_array = array(
        'name' => 'reservation_avatar_exist_control',
        'title' => 'Kontrolle vergebene Avatarpersonen',
        'description' => 'Soll kontrolliert werden, ob die Avatarperson schon vergeben ist?',
        'optionscode' => 'yesno',
        'value' => '0',
        'disporder' => 11,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);
    $setting_array = array(
        'name' => 'reservation_avatar_exist_form',
        'title' => 'Eintragungsart der Avatarperson',
        'description' => 'Wie wird die Avatarperson in die vergebene Avatarpersonenliste eingetragen??',
        'optionscode' => "select\n0=Vorname Nachname\n1=Nachname, Vorname\n2=Avatarlist und Reservierung identisch",
        'value' => 0,
        'disporder' => 12,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);
    $setting_array = array(
        'name' => 'reservation_avatar_exist',
        'title' => 'Existierende Avatar',
        'description' => 'Gib hier die Profilfeld ID ein, worin der User sein Avatar angibt.',
        'optionscode' => 'text',
        'value' => 'fid1',
        'disporder' => 13,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    $setting_array = array(
        'name' => 'reservation_rule',
        'title' => 'Regeltext',
        'description' => 'Hier kannst du einen Regeltext eintragen',
        'optionscode' => 'textarea',
        'value' => 'Hier kommt ein Regeltext rein.',
        'disporder' => 14,
        "gid" => (int)$gid
    );
    $db->insert_query ('settings', $setting_array);

    rebuild_settings();

    // Templates

    $insert_array = array(
        'title' => 'reservations',
        'template' => $db->escape_string('<html>
<head>
<title>{$mybb->settings[\'bbname\']} - {$lang->reservation}</title>
{$headerinclude}
</head>
<body>
{$header}

<table border="0" cellspacing="{$theme[\'borderwidth\']}" cellpadding="{$theme[\'tablespace\']}" class="tborder">
<tr>
<td class="thead"><strong>{$lang->reservation}</strong></td>
</tr>
<tr>
<td class="trow1" align="center">
	{$reservation_rules}
	{$missing_wantedlink}  {$no_reserv}
	{$reservation_form}
	{$reserv_count}
	<br />
	<table style="margin:auto; width:100%;">
	<tr><td class="thead" colspan="3"><div class="headline2">{$lang->reservation_avatarperson}</div></td></tr>
	<tr>
		<td width="33%" class="tcat"><div class="headline3">{$lang->reservation_female}</div></td>
		<td class="tcat" width="33%"><div class="headline3">{$lang->reservation_male}</div></td>
		<td class="tcat" width="33%"><div class="headline3">{$lang->reservation_divers}</div></td>
	</tr>
<tr>
	<td class="smalltext"  valign="top">{$reservation_female}</td>
	<td class="smalltext"   valign="top">{$reservation_male}</td>
		<td class="smalltext"   valign="top">{$reservation_diverse}</td>
	</tr>
		</table>
		<table style="margin:auto; width:100%;">
			<tr>
		<td width="50%" class="thead"><div class="headline2">{$lang->reservation_wanted}</div></td>
		<td class="thead" width="50%"><div class="headline2">{$lang->reservation_name}</div></td>
	</tr>
<tr>
	<td class="smalltext"  valign="top">{$reservation_searched}</td>
	<td class="smalltext"   valign="top">{$reservation_name}</td>
	</tr>
			</table>
</td>
</tr>
</table>
{$footer}
</body>
</html>
		'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'reservations_alert',
        'template' => $db->escape_string('
        <div class="red_alert">
	{$reserv_reservationtime}
</div>
		'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'reservations_entry',
        'template' => $db->escape_string('<div class="reservation"><b>{$reservations[\'reservation\']}</b> {$wanted_link} {$lang->reservation_between} {$username}</div>
<div class="reservation_info">{$reserv_infos} {$extend} {$reservation_options}</div>
		'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'reservations_entry_edit',
        'template' => $db->escape_string('<form id="reserve_edit" method="post" action="misc.php?action=reservations">
    <input type="hidden" name="my_post_key" value="{$mybb->post_code}" />
	<input type="hidden" name="reservation_id" value="{$reservation_id}">

<table border="0" cellspacing="5" cellpadding="{$theme[\'tablespace\']}" class="tborder" style="width: 50%; margin:auto;">
		<tr><td class="trow1" width="50%"><strong>{$lang->reservation_username}</strong></td><td class="trow1" width="50%"><input type="text" name="username" id="username" value="{$reservations[\'username\']}" class="textbox" /></td></tr>
			<tr><td class="trow1" width="50%"><strong>{$lang->reservation_userid}</strong></td><td class="trow1" width="50%"><input type="number" name="uid" id="uid" value="{$reservations[\'uid\']}" class="textbox" /></td></tr>
		<tr><td class="trow1"><strong>{$lang->reservation_cat}</strong></td><td class="trow1"><select name=\'cat\'>{$reservation_cat}</select></td></tr>
	<tr><td class="trow1"><strong>{$lang->reservation_reservation}</strong></td><td class="trow1"><input type="text" name="reservation" id="reservation" value="{$reservations[\'reservation\']}" class="textbox" /></td></tr>
	<tr><td class="trow1"><strong>{$lang->reservation_gender}</strong></td><td class="trow1">
			<select name="gender">
		{$reservation_gender_select}
		</select></td></tr>
{$reservation_wanted}
		<tr class="trow2">
<td colspan="2" align="center"><input type="submit" name="reserve_edit" value="{$lang->reservation_reserve_edit}" id="submit" class="button"></td>
		</tr>
		</table>
</form>
		'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'reservations_formular',
        'template' => $db->escape_string('<form id="reserve" method="post" action="misc.php?action=reservations">
    <input type="hidden" name="my_post_key" value="{$mybb->post_code}" />
<table border="0" cellspacing="5" cellpadding="{$theme[\'tablespace\']}" class="tborder" style="width: 50%; margin:auto;">
		<tr><td class="trow1" width="50%"><strong>{$lang->reservation_username}</strong></td><td class="trow1" width="50%">{$username}</td></tr>
		<tr><td class="trow1"><strong>{$lang->reservation_cat}</strong></td><td class="trow1">{$reservation_cat}</td></tr>
	<tr><td class="trow1"><strong>{$lang->reservation_reservation}</strong></td><td class="trow1"><input type="text" name="reservation" id="reservation" placeholder="Reservierung" class="textbox" /></td></tr>
	<tr><td class="trow1"><strong>{$lang->reservation_gender}</strong></td><td class="trow1">
			<select name="gender">
	<option>männlich</option>
<option >weiblich</option>
				<option>divers</option>
		</select></td></tr>
{$reservation_wanted}
		{$nh_spamprotect}
		<tr class="trow2">
<td colspan="2" align="center"><input type="submit" name="reserve" value="{$lang->reservation_reserve}" id="submit" class="button"></td>
		</tr>
		</table>
</form>
		'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'reservations_options',
        'template' => $db->escape_string('{$reservation_extend} <a href="misc.php?action=reservations&delete_reservation={$reservation_id}&my_post_key={$mybb->post_code}">{$lang->reservation_delete}</a> <a onclick="$(\'#edit_{$reservation_id}\').modal({ fadeDuration: 250, keepelement: true, zIndex: (typeof modal_zindex !== \'undefined\' ? modal_zindex : 9999) }); return false;" style="cursor: pointer;">{$lang->reservation_edit}</a> <div class="modal" id="edit_{$reservation_id}" style="display: none;">{$reservation_edit}</div>
		'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);
}

function reservations_is_installed()
{
    global $db;
    if($db->table_exists("reservations"))
    {
        return true;
    }
    return false;
}

function reservations_uninstall()
{

    global $db;
    //Settings Löschen
    $db->query("DELETE FROM ".TABLE_PREFIX."settinggroups WHERE name='reservation'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_userpf'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_userres'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_userextend'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_userextend_days'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_count_user'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_wantedextend_days'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_count_wanted'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_guest_allow'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_guest'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_avatar_exist_control'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_avatar_exist'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_rule'");
    $db->query("DELETE FROM ".TABLE_PREFIX."settings WHERE name='reservation_avatar_exist_form'");
    //Tabelle aus Datenbank löschen
    if($db->table_exists("reservations"))
    {
        $db->drop_table("reservations");
    }
    $db->delete_query("templates", "title LIKE '%reservations%'");
    rebuild_settings();
}

function reservations_activate()
{
    global $db, $cache;
    if(class_exists('MybbStuff_MyAlerts_AlertTypeManager')) {
        $alertTypeManager = MybbStuff_MyAlerts_AlertTypeManager::getInstance();

        if (!$alertTypeManager) {
            $alertTypeManager = MybbStuff_MyAlerts_AlertTypeManager::createInstance($db, $cache);
        }

        $alertType = new MybbStuff_MyAlerts_Entity_AlertType();
        $alertType->setCode('myalerts_reservation_delete'); // The codename for your alert type. Can be any unique string.
        $alertType->setEnabled(true);
        $alertType->setCanBeUserDisabled(true);

        $alertTypeManager->add($alertType);

    }

    require MYBB_ROOT."/inc/adminfunctions_templates.php";
    find_replace_templatesets("header", "#".preg_quote('<navigation>').'#i', '{$reservation_global_alerts} <navigation>');

}

function reservations_deactivate()
{
    global $db, $cache;

    if (class_exists('MybbStuff_MyAlerts_AlertTypeManager')) {
        $alertTypeManager = MybbStuff_MyAlerts_AlertTypeManager::getInstance();

        if (!$alertTypeManager) {
            $alertTypeManager = MybbStuff_MyAlerts_AlertTypeManager::createInstance($db, $cache);
        }

        $alertTypeManager->deleteByCode('myalerts_reservation_delete');
    }
    require MYBB_ROOT."/inc/adminfunctions_templates.php";
    find_replace_templatesets("header", "#".preg_quote('{$reservation_global_alerts}')."#i", '', 0);

}


// ADMIN-CP PEEKER
$plugins->add_hook('admin_config_settings_change', 'reservations_settings_change');
$plugins->add_hook('admin_settings_print_peekers', 'reservations_settings_peek');
function reservations_settings_change()
{
    global $db, $mybb, $reservations_settings_peeker;

    $result = $db->simple_select('settinggroups', 'gid', "name='reservation'", array("limit" => 1));
    $group = $db->fetch_array($result);
    $reservations_settings_peeker = ($mybb->input['gid'] == $group['gid']) && ($mybb->request_method != 'post');
}
function reservations_settings_peek(&$peekers)
{
    global $mybb, $reservations_settings_peeker;

    if ($reservations_settings_peeker) {
        $peekers[] = 'new Peeker($(".setting_reservation_avatar_exist_control"), $("#row_setting_reservation_avatar_exist_form"),/1/,true)';
        $peekers[] = 'new Peeker($(".setting_reservation_avatar_exist_control"), $("#row_setting_reservation_avatar_exist"),/1/,true)';

    }
}

// In the body of your plugin
// Return the account IDs belonging to the current player.
function reservations_account_ids()
{
    global $mybb, $db;
    static $ids = null;
    if ($ids !== null) { return $ids; }
    $uid = (int)$mybb->user['uid'];
    if (!$uid) {
        return array();
    }
    $root = (int)($mybb->user['as_uid'] ?? 0) ?: $uid;
    $ids = array($uid, $root);
    if ($db->field_exists('as_uid', 'users')) {
        $query = $db->simple_select('users', 'uid', "as_uid = {$root}");
        while ($row = $db->fetch_array($query)) {
            $ids[] = (int)$row['uid'];
        }
    }
    return $ids = array_unique($ids);
}

function reservations()
{
    global $theme, $mybb, $templates, $lang, $header, $headerinclude, $footer, $page, $db, $parser, $username,$reservation_cat, $reservation_wanted, $extend, $edit_days, $reservation_options, $count_avatar, $no_reserv, $reserv_count, $count_wanted, $reservation_gender_select, $reservation_rules, $missing_wantedlink, $days_remain, $reserv_infos,$reservation_options,$reservation_edit ;

    if ($mybb->get_input('action') !== 'reservations') {
        return;
    }
    $lang->load('reservations');
    ///der Parser halt
    require_once MYBB_ROOT."inc/class_parser.php";
    $parser = new postParser;
    // Do something, for example I'll create a page using the hello_world_template
    $text_options = array(
        "allow_html" => 1,
        "allow_mycode" => 1,
        "allow_smilies" => 1,
        "allow_imgcode" => 1,
        "filter_badwords" => 0,
        "nl2br" => 1,
        "allow_videocode" => 0
    );

    if($mybb->get_input('action') == 'reservations') {
        // Add a breadcrumb
        add_breadcrumb('Reservierungen', "misc.php?action=reservations");

        //Einstellungen ziehen
        $userpf = $mybb->settings['reservation_userpf'];
        $userres = intval($mybb->settings['reservation_userres']);
        $userextend = intval($mybb->settings['reservation_userextend']);
        $extend_days = intval($mybb->settings['reservation_userextend_days']);
        $wantedextend_days = intval($mybb->settings['reservation_wantedextend_days']);
        $max_avatar = intval($mybb->settings['reservation_count_user']);
        $max_wanted = intval($mybb->settings['reservation_count_wanted']);
        $guest_allow = intval($mybb->settings['reservation_guest_allow']);
        $guest_res = intval($mybb->settings['reservation_guest']);
        $avatar_exist_control = $mybb->settings['reservation_avatar_exist_control'];
        $avatar_exist = $mybb->settings['reservation_avatar_exist'];
        $avatar_exist_form = $mybb->settings['reservation_avatar_exist_form'];
        $reservation_rules = $mybb->settings['reservation_rule'];


        // weitere Zählungen
        $account_ids = reservations_account_ids();
        $can_manage = !empty($mybb->user['uid']) && !empty($mybb->usergroup['canmodcp']);
        $reservation_female = $reservation_male = $reservation_diverse = '';
        $reservation_searched = $reservation_name = $missing_wantedlink = $no_reserv = '';
        $reserv_count = $nh_spamprotect = $reservation_wanted = '';
        if (!preg_match('/^fid[0-9]+$/D', $userpf) || !$db->field_exists($userpf, 'userfields')) {
            $userpf = '';
        }
        $profile_column = $userpf ? "f.{$userpf}" : "u.username";

        // array erstellen

        $reservation_categories = array(
            $lang->reservation_avatar => $lang->reservation_avatar,
            $lang->reservation_wanted  => $lang->reservation_wanted,
            $lang->reservation_name  => $lang->reservation_name,
        );

        $reservation_genders = array(
            $lang->reservation_female  => $lang->reservation_female,
            $lang->reservation_male  => $lang->reservation_male,
            $lang->reservation_divers  => $lang->reservation_divers,
        );


        // geben wir mal die Reservierungen aus
        // zunächst die Avatar


        $count_avatar = 0;
        $count_wanted = 0;
        $reservation_avatar_query = $db->query("SELECT r.*, u.username AS account_name, {$profile_column} AS player_name
            FROM " . TABLE_PREFIX . "reservations r
            LEFT JOIN " . TABLE_PREFIX . "users u ON u.uid = r.uid
            LEFT JOIN " . TABLE_PREFIX . "userfields f ON f.ufid = r.uid
            ORDER BY r.reservation ASC");

        while ($reservations = $db->fetch_array($reservation_avatar_query)) {
            $reservation_options = $extend = $reservation_gender_select = '';
            $editallowd = in_array((int)$reservations['uid'], $account_ids, true);
            if ($editallowd) {
                $count_avatar += (int)($reservations['cat'] === $lang->reservation_avatar);
                $count_wanted += (int)($reservations['cat'] === $lang->reservation_wanted);
            }
            $reservation_id = $reservations['reservation_id'];


       
            // Reservierung übergeben

            $faktor = 86400;
            $days = $reservations['days'] * $faktor;
            $complete_days = $reservations['reserved'] + $days;
            $reserved_date = date('d.m.Y', $reservations['reserved']);
            $end_date = date('d.m.Y', $complete_days);
            $left_days = round(($complete_days - TIME_NOW) / $faktor);

            if ($complete_days > TIME_NOW) {
                $days_remain = "{$left_days} Tage verbleiben";
            } else {
                $days_remain = "abgelaufen";
            }

            $reserv_infos = "reserviert bis {$end_date} &raquo; {$days_remain}";

            $playername = $reservations['player_name'] ?: ($reservations['account_name'] ?: $reservations['username']);
            $username = htmlspecialchars_uni($playername);
            if ((int)$reservations['uid'] && $reservations['account_name'] !== null) {
                $username = build_profile_link($username, (int)$reservations['uid']);
            } elseif (!(int)$reservations['uid']) {
                $username .= " (Gast)";
            }
            $wanted_url = $reservations['wanted'];
            foreach (array('reservation', 'username', 'wanted') as $field) {
                $reservations[$field] = htmlspecialchars_uni($reservations[$field]);
            }

            // optionen
            // Bearbeiten
            $reserv_days = $reservations['days'];
            $count_extend = $reservations['count'];
            $reservation_cat = "";
            foreach ($reservation_categories as $reservation_category){
                $select = "";
                if($reservation_category == $reservations['cat']){
                    $select = "selected";
                }
                $reservation_cat .= "<option value='{$reservation_category}' $select>{$reservation_category}</option>";
            }

            foreach ($reservation_genders as $reservation_gender){
                $select = "";
                if($reservation_gender == $reservations['gender']){
                    $select = "selected";
                }
                $reservation_gender_select .= "<option value='{$reservation_gender}' $select>{$reservation_gender}</option>";
            }

            if($mybb->usergroup['canmodcp'] == 1){
                $edit_days = "<tr><td class='trow1'><strong>Tage</strong></td><td class='trow1'><input type='number' value='{$reservations['days']}' name='days' class='textbox' /></td></tr>";
            } else{
                $edit_days = "";
            }

            if($can_manage || $editallowd) {
                eval("\$reservation_edit = \"" . $templates->get("reservations_entry_edit") . "\";");
                if (strpos($reservation_edit, 'name="my_post_key"') === false) {
                    $reservation_edit = preg_replace('/(<form\b[^>]*>)/i', '$1<input type="hidden" name="my_post_key" value="' . htmlspecialchars_uni($mybb->post_code) . '" />', $reservation_edit, 1);
                }
                if ($mybb->usergroup['canmodcp'] == 1) {
                    if ($reservations['count'] < $userextend) {
                        $reservation_extend = "<a href=\"misc.php?action=reservations&extend_reservation={$reservation_id}&my_post_key={$mybb->post_code}\">{$lang->reservation_extend}</a>";
                    } else {
                        $reservation_extend = "";
                    }
                    eval("\$reservation_options .= \"" . $templates->get("reservations_options") . "\";");
                } elseif ($editallowd == true) {
                    if ($reservations['count'] < $userextend) {
                        $reservation_extend = "<a href=\"misc.php?action=reservations&extend_reservation={$reservation_id}&my_post_key={$mybb->post_code}\">{$lang->reservation_extend}</a>";
                    } else {
                        $reservation_extend = "";
                    }
                    eval("\$reservation_options = \"" . $templates->get("reservations_options") . "\";");
                } else {
                    $reservation_options = "";
                }
            }
            if ($reservation_options !== '') {
                $reservation_options = preg_replace('/(delete_reservation=' . (int)$reservation_id . ')(?=["\'])/', '$1&my_post_key=' . htmlspecialchars_uni($mybb->post_code), $reservation_options);
            }
            $wanted_link = "";

            if($count_extend > 0){
                $extend = $count_extend.". Verl";
            }

            // Reservierungen ausgeben
            // Avatar ausgeben
            if($reservations['cat'] == $lang->reservation_avatar) {
                if ($reservations['gender'] == 'weiblich') {
                    eval("\$reservation_female .= \"" . $templates->get("reservations_entry") . "\";");
                } elseif ($reservations['gender'] == 'männlich') {
                    eval("\$reservation_male .= \"" . $templates->get("reservations_entry") . "\";");
                } elseif ($reservations['gender'] == 'divers') {
                    eval("\$reservation_diverse .= \"" . $templates->get("reservations_entry") . "\";");
                }
            }

            // Gesuche ausgeben
            if($reservations['cat'] == $lang->reservation_wanted){
                if (filter_var($wanted_url, FILTER_VALIDATE_URL) && in_array(strtolower((string)parse_url($wanted_url, PHP_URL_SCHEME)), array('http', 'https'), true)) {
                    $wanted_link = "(<a href='{$reservations['wanted']}' target='_blank' rel='noopener noreferrer'>Gesuch</a>)";
                }
                eval("\$reservation_searched .= \"" . $templates->get("reservations_entry") . "\";");
            }

            // Namen ausgeben
            if($reservations['cat'] == $lang->reservation_name){
                eval("\$reservation_name .= \"" . $templates->get("reservations_entry") . "\";");
            }

        }

        if($mybb->user['uid'] != 0) {
            $reserv_count = "Aktuell hast du {$count_avatar} Avatarpersonen und {$count_wanted} Gesuche reserviert!";
        }

        /*
         * Hier speichern wir mal alles
         */
        // Username ziehen bzw. Gäste ein Feld anzeigen
            if($mybb->user['uid'] != 0){
                $id = $mybb->user['uid'];
               $username = htmlspecialchars_uni(($userpf ? ($mybb->user[$userpf] ?? '') : '') ?: $mybb->user['username']);
               $reservation_cat = "<select name='cat'>
		<option>{$lang->reservation_avatar}</option>
		<option>{$lang->reservation_wanted}</option>
		<option>{$lang->reservation_name}</option>
	        </select>";
               $reservation_wanted = "<tr><td class='trow1'><strong>{$lang->reservation_wantedlink}</strong></td><td class='trow1'><input type='text' name='wanted' id='wanted' placeholder='https://' class='textbox' /></td></tr>";
            } else{
                $username = "<input type='text' name='username' id='username' class='textbox' placeholder='Dein Name'>";
                $reservation_cat = "<select name='cat'>
		<option>{$lang->reservation_avatar}</option>
		<option>{$lang->reservation_name}</option>
	        </select>";
                $reservation_wanted = "";
            }
        if($mybb->user['uid'] == 0) {
            eval("\$nh_spamprotect = \"".$templates->get("nh_spamprotect")."\";");
        }

        eval("\$reservation_form = \"".$templates->get("reservations_formular")."\";");
        if (strpos($reservation_form, 'name="my_post_key"') === false) {
            $reservation_form = preg_replace('/(<form\b[^>]*>)/i', '$1<input type="hidden" name="my_post_key" value="' . htmlspecialchars_uni($mybb->post_code) . '" />', $reservation_form, 1);
        }
        if(!$mybb->user['uid'] && !$guest_allow){
            $reservation_form = "Gäste dürfen nicht Reservieren!";
        }

        // Regeln
        $reservation_rules =  $parser->parse_message($reservation_rules, $text_options);

// Reservierung eintragen
        if($mybb->request_method === 'post' && isset($mybb->input['reserve'])){
            verify_post_check($mybb->get_input('my_post_key'));
            if (!$mybb->user['uid'] && !$guest_allow) {
                error_no_permission();
            }
            $category = $mybb->get_input('cat');
            $gender = $mybb->get_input('gender');
            $claim_raw = trim($mybb->get_input('reservation'));
            $wanted_raw = trim($mybb->get_input('wanted'));
            if (!$claim_raw || !isset($reservation_categories[$category]) || !isset($reservation_genders[$gender]) || (!$mybb->user['uid'] && $category === $lang->reservation_wanted)) {
                error('Ungültige Reservierung.');
            }
            if($mybb->user['uid'] != 0){
            $username = ($mybb->user[$userpf] ?? '') ?: $mybb->user['username'];
            $days = $userres;
            } else{
                $username = trim($mybb->get_input('username'));
                if ($username === '') { error('Bitte gib deinen Namen ein.'); }
                $days = $guest_res;
            }



            $new_reservation = array(
                "reservation" => $db->escape_string($claim_raw),
                "cat" => $db->escape_string($category),
                "gender" => $db->escape_string($gender),
                "wanted" => $db->escape_string($wanted_raw),
                "uid" => $mybb->user['uid'],
                "reserved" => TIME_NOW,
                "days" => $days,
                "username" => $db->escape_string($username),
            );

            $true = true;

            $claim = $db->escape_string($claim_raw);

            // existieren abfrage
            if($category == "{$lang->reservation_wanted}" && $wanted_raw == ""){
                $true = false;
                $missing_wantedlink = "<div class='red_alert'>{$lang->reservation_missing_link}</div>";
            } elseif($category == "{$lang->reservation_wanted}" AND $count_wanted >= $max_wanted){
                $true = false;
                $no_reserv ="<div class='red_alert'>{$lang->reservation_maxwanted}</div>";
            }  elseif($category == "{$lang->reservation_avatar}" AND $count_avatar >= $max_avatar){
                $true = false;
                $no_reserv = "<div class='red_alert'>{$lang->reservation_maxavatar}</div>";
            } elseif ($category === $lang->reservation_avatar && $avatar_exist_control == 1 && preg_match('/^fid[0-9]+$/D', $avatar_exist) && $db->field_exists($avatar_exist, 'userfields')) {
                $lookup = $claim_raw;
                if ((int)$avatar_exist_form === 1 && strpos($lookup, ',') !== false) {
                    $parts = explode(',', $lookup, 2);
                    $lookup = trim($parts[1]) . ' ' . trim($parts[0]);
                }
                $claim = $db->escape_string($lookup);
                $row_cnt = $db->num_rows($db->simple_select('userfields', 'ufid', "UPPER({$avatar_exist}) = UPPER('{$claim}')", array('limit' => 1)));

                if($row_cnt != 0){
                    $true = false;
                    $no_reserv = "<div class='red_alert'>{$lang->reservation_avaexist}</div>";
                }

            }



            if($true == true){
                $db->insert_query("reservations", $new_reservation);
                redirect("misc.php?action=reservations");
            }

        }

// Reservierung editieren
        if($mybb->request_method === 'post' && isset($mybb->input['reserve_edit'])){
            verify_post_check($mybb->get_input('my_post_key'));
            $reservation_uid = (int)$mybb->get_input('reservation_id');
            $row = $db->fetch_array($db->simple_select('reservations', '*', "reservation_id = {$reservation_uid}"));
            if (!$row || (!$can_manage && !in_array((int)$row['uid'], $account_ids, true))) {
                error_no_permission();
            }
            if (!isset($reservation_categories[$mybb->get_input('cat')]) || !isset($reservation_genders[$mybb->get_input('gender')]) || trim($mybb->get_input('reservation')) === '') {
                error('Ungültige Reservierung.');
            }
            if($mybb->usergroup['canmodcp']){
                $edit_reservation = array(
                    "username" => $db->escape_string($mybb->input['username']),
                    "uid" => (int)$mybb->get_input('uid'),
                    "reservation" => $db->escape_string($mybb->input['reservation']),
                    "cat" => $db->escape_string($mybb->input['cat']),
                    "gender" => $db->escape_string($mybb->input['gender']),
                    "wanted" => $db->escape_string($mybb->get_input('wanted')),
                    "days" => isset($mybb->input['days']) ? max(0, (int)$mybb->input['days']) : (int)$row['days'],
                );
            } else {
                $edit_reservation = array(
                    "username" => $db->escape_string($mybb->input['username']),
                    "uid" => (int)$mybb->get_input('uid'),
                    "reservation" => $db->escape_string($mybb->input['reservation']),
                    "cat" => $db->escape_string($mybb->input['cat']),
                    "gender" => $db->escape_string($mybb->input['gender']),
                    "wanted" => $db->escape_string($mybb->get_input('wanted')),
                );
            }
            if (!$can_manage) {
                unset($edit_reservation['uid'], $edit_reservation['username']);
            }
            $db->update_query("reservations", $edit_reservation, "reservation_id = '".$reservation_uid."'");
            redirect("misc.php?action=reservations");

        }

        // Reservierung löschen
        $delete_reservation = (int)$mybb->get_input('delete_reservation');
        if($delete_reservation){
            verify_post_check($mybb->get_input('my_post_key'));

            $userquery = $db->simple_select("reservations", "*", "reservation_id='".$delete_reservation."'");

            $row = $db->fetch_array($userquery);


            if (!$row || (!$can_manage && !in_array((int)$row['uid'], $account_ids, true))) { error_no_permission(); }
            $uid = $row['uid'];
            $from_uid = $mybb->user['uid'];
            $reservation = $row['reservation'];
            $cat = $row['cat'];
            if ((int)$uid > 0 && class_exists('MybbStuff_MyAlerts_AlertTypeManager') && MybbStuff_MyAlerts_AlertTypeManager::getInstance()) {
                $alertType = MybbStuff_MyAlerts_AlertTypeManager::getInstance()->getByCode('myalerts_reservation_delete');
                if ($alertType != NULL && $alertType->getEnabled() && $from_uid != $uid) {
                    $alert = new MybbStuff_MyAlerts_Entity_Alert((int)$uid, $alertType);
                    $alert->setExtraDetails([
                        'reservation' => $reservation,
                        'cat' => $cat
                    ]);
                    MybbStuff_MyAlerts_AlertManager::getInstance()->addAlert($alert);
                }
            }
            $db->delete_query("reservations", "reservation_id = '".$delete_reservation."'");
            redirect("misc.php?action=reservations");
        }

        // Verlängern

        $extend_reservation = (int)$mybb->get_input('extend_reservation');
        if($extend_reservation){
            verify_post_check($mybb->get_input('my_post_key'));

            $reservation_kind_query = $db->simple_select("reservations", "*", "reservation_id = '$extend_reservation'");
            $reservation_kind = $db->fetch_array($reservation_kind_query);
            if (!$reservation_kind || (!$can_manage && !in_array((int)$reservation_kind['uid'], $account_ids, true)) || (int)$reservation_kind['count'] >= $userextend) { error_no_permission(); }

            if($reservation_kind['cat'] == $lang->reservation_avatar){
                $new_days = (int)$reservation_kind['days'] + $extend_days;
            } else{
                $new_days = (int)$reservation_kind['days'] + $wantedextend_days;
            }


            $new_count = (int)$reservation_kind['count'] + 1;
            $reservation_extend = array(
                "days" => $new_days,
                "count" => $new_count
            );
            $db->update_query("reservations", $reservation_extend, "reservation_id = '".$extend_reservation."'");
            redirect("misc.php?action=reservations");
        }

             if ($mybb->user['uid'] == 0) {
                $options = "";
                $res_count = 0;
                $wanted_count = 0;
            }

        eval("\$menu = \"".$templates->get("listen_nav")."\";");
        // Using the misc_help template for the page wrapper
        eval("\$page = \"".$templates->get("reservations")."\";");
        output_page($page);
    }

}

function reservations_header(){
    global $templates, $header_reservierung;
    eval("\$header_reservierung = \"".$templates->get("reservierung_header")."\";");
}

function reservations_alert_global()
{
    global $mybb, $db, $templates,$lang, $left_days, $reservation_global_alerts, $extend, $reserv_reservationtime;
   
    $lang->load('reservations');
    $max_count = $mybb->settings['reservation_userextend'];


    $reservation_global_alerts = '';
    $account_ids = reservations_account_ids();
    if (!$account_ids) {
        return;
    }
    $ids = implode(',', $account_ids);
    $select = $db->simple_select('reservations', '*', "uid IN ({$ids})");
    while ($reservations = $db->fetch_array($select)) {
        $extend = "";
        $reserv_reservationtime = "";

        //Tage Berechnung
        $faktor = 86400;
        $days = $reservations['days'] * $faktor;
        $complete_days = $reservations['reserved'] + $days;
        $reserved_date = date('d.m.Y', $reservations['reserved']);
        $end_date = date('d.m.Y', $complete_days);
        $left_days = round(($complete_days - TIME_NOW) / $faktor);

        $reservierung = htmlspecialchars_uni($reservations['reservation']);

                if ($reservations['count'] < $max_count) {
                    $count = $max_count - $reservations['count'];
                    $extend = $lang->sprintf($lang->reservation_alert_extend, $count);
                } else {
                    $extend = $lang->reservation_alert_noextend;
                }
                if ($left_days <= 8) {
                    $reserv_reservationtime = $lang->sprintf($lang->reservation_alert_resttime, $reservierung, $left_days, $extend);

                    eval("\$reservation_global_alerts .= \"" . $templates->get("reservations_alert") . "\";");
                }
    }
}

//wer ist wo
$plugins->add_hook('fetch_wol_activity_end', 'reservations_user_activity');
$plugins->add_hook('build_friendly_wol_location_end', 'reservations_location_activity');

function reservations_user_activity($user_activity){
    global $user;

    if(my_strpos($user['location'], "misc.php?action=reservations") !== false) {
        $user_activity['activity'] = "reservations";
    }

    return $user_activity;
}

function reservations_location_activity($plugin_array) {
    global $db, $mybb, $lang;

    if($plugin_array['user_activity']['activity'] == "reservations")
    {
        $plugin_array['location_name'] = "Sieht sich die <a href='misc.php?action=reservations'>Reservierungen</a> an";
    }


    return $plugin_array;
}


/*
 * Generiere doch bitte eine MyAlert, so dass der user informiert wird, dass sein Avatar gelöscht wurde!
 * Avatar steht natürlich mit in der Datei!
 */
function reservations_alerts() {
    global $mybb, $lang;
    $lang->load('reservations');

    class MybbStuff_MyAlerts_Formatter_myalerts_reservation_deleteFormatter extends MybbStuff_MyAlerts_Formatter_AbstractFormatter
    {
        /**
         * Format an alert into it's output string to be used in both the main alerts listing page and the popup.
         *
         * @param MybbStuff_MyAlerts_Entity_Alert $alert The alert to format.
         *
         * @return string The formatted alert string.
         */
        public function formatAlert(MybbStuff_MyAlerts_Entity_Alert $alert, array $outputAlert)
        {
            $alertContent = $alert->getExtraDetails();
            return $this->lang->sprintf(
                $this->lang->myalerts_reservation_delete,
                $outputAlert['from_user'],
                htmlspecialchars_uni($alertContent['reservation'] ?? ''),
                htmlspecialchars_uni($alertContent['cat'] ?? '')
            );
        }


        /**
         * Init function called before running formatAlert(). Used to load language files and initialize other required
         * resources.
         *
         * @return void
         */
        public function init()
        {
        }

        /**
         * Build a link to an alert's content so that the system can redirect to it.
         *
         * @param MybbStuff_MyAlerts_Entity_Alert $alert The alert to build the link for.
         *
         * @return string The built alert, preferably an absolute link.
         */
        public function buildShowLink(MybbStuff_MyAlerts_Entity_Alert $alert)
        {
            $alertContent = $alert->getExtraDetails();
            return $this->mybb->settings['bburl'] . '/misc.php?action=reservations';
        }
    }

    if (class_exists('MybbStuff_MyAlerts_AlertFormatterManager')) {
        $formatterManager = MybbStuff_MyAlerts_AlertFormatterManager::getInstance();

        if (!$formatterManager) {
            $formatterManager = MybbStuff_MyAlerts_AlertFormatterManager::createInstance($mybb, $lang);
        }

        $formatterManager->registerFormatter(
            new MybbStuff_MyAlerts_Formatter_myalerts_reservation_deleteFormatter($mybb, $lang, 'myalerts_reservation_delete')
        );
    }

}

// Mod cp


?>
