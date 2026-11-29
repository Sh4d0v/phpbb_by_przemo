<?php
/***************************************************************************
 *                             confirm_register.php
 *                            -------------------
 *   begin                : Saturday, Feb 13, 2001
 *   copyright            : (C) 2001 The phpBB Group
 *   email                : support@phpbb.com
 *   modification         : (C) 2007 Widmo http://widmo.biz
 *   date modification    : ver. 2.0 2007/10/11 02:04
 *
 ***************************************************************************/

/***************************************************************************
 *
 *   This program is free software; you can redistribute it and/or modify
 *   it under the terms of the GNU General Public License as published by
 *   the Free Software Foundation; either version 2 of the License, or
 *   (at your option) any later version.
 *
 *
 ***************************************************************************/
 
define('IN_PHPBB', true);

$phpbb_root_path = './../';

include($phpbb_root_path . 'extension.inc');
include($phpbb_root_path . 'common.'.$phpEx);

$userdata = session_pagestart($user_ip, PAGE_PROFILE);
init_userprefs($userdata);

$captcha_session_id = $userdata['session_id'];
if (isset($HTTP_GET_VARS['form']) && is_string($HTTP_GET_VARS['form']) && $HTTP_GET_VARS['form'] === 'contact')
{
	$captcha_session_id = md5((string) $userdata['session_id'] . ':contact-captcha');
}
$captcha_session_id = $db->sql_escape($captcha_session_id);

$sql = "SELECT reg_key
	FROM " . ANTI_ROBOT_TABLE . "
	WHERE session_id = '$captcha_session_id'";
if ( !($result = $db->sql_query($sql)) )
{
		message_die(GENERAL_ERROR, 'Could not get code from anti robot table', '', __LINE__, __FILE__, $sql);
}
$row = $db->sql_fetchrow($result);

$gen_reg_key = isset($row['reg_key']) ? trim($row['reg_key']) : '';

if ( !preg_match('/^[1-9][0-9][1-9][0-9]$/', $gen_reg_key) )
{
	exit;
}

$first_number = intval(substr($gen_reg_key, 0, 2));
$second_number = intval(substr($gen_reg_key, 2, 2));
$challenge = $first_number . ' + ' . $second_number . ' = ?';

header('Content-Type: image/svg+xml; charset=UTF-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
echo '<svg xmlns="http://www.w3.org/2000/svg" width="148" height="42" viewBox="0 0 148 42" role="img" aria-label="' . sprintf($lang['Registration_calculation_aria'], $challenge) . '">';
echo '<rect x=".5" y=".5" width="147" height="41" rx="8" fill="#f8fafc" stroke="#9aafc3"/>';
echo '<path d="M12 11h124M12 31h124" stroke="#dce5ed" stroke-width="1"/>';
echo '<text x="74" y="27" text-anchor="middle" fill="#174f7b" font-family="Arial,sans-serif" font-size="20" font-weight="700">' . $challenge . '</text></svg>';

?>
