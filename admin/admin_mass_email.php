<?php
/***************************************************************************
*                             admin_mass_email.php
*                              -------------------
*     begin                : Thu May 31, 2001
*     copyright            : (C) 2001 The phpBB Group
*     email                : support@phpbb.com
*     modification         : (C) 2005 Przemo http://www.przemo.org
*     date modification    : ver. 1.12.1 2005/10/07 23:13
*
*     $Id: admin_mass_email.php,v 1.15.2.7 2003/05/03 23:24:01 acydburn Exp $
*
****************************************************************************/

/***************************************************************************
 *
 *   This program is free software; you can redistribute it and/or modify
 *   it under the terms of the GNU General Public License as published by
 *   the Free Software Foundation; either version 2 of the License, or
 *   (at your option) any later version.
 *
 ***************************************************************************/
define('MODULE_ID', 7);
define('IN_PHPBB', 1);

if( !empty($setmodules) )
{
	$filename = basename(__FILE__);
	$module['General']['Mass_Email'] = $filename;

	return;
}

//
// Load default header
//
$no_page_header = TRUE;
$phpbb_root_path = './../';
require($phpbb_root_path . 'extension.inc');
require('./pagestart.' . $phpEx);
include($phpbb_root_path . 'language/lang_' . $board_config['default_lang'] . '/lang_mass_email.' . $phpEx);

$mass_email_language_defaults = array(
	'Last_login_filter' => 'Last login',
	'Last_login_any' => 'Any time',
	'Last_login_7' => 'Within 7 days',
	'Last_login_30' => 'Within 30 days',
	'Last_login_90' => 'Within 90 days',
	'Last_login_180' => 'Within 180 days',
	'Last_login_older180' => 'More than 180 days ago',
	'Last_login_never' => 'Never',
	'Bulk_email_individual_count' => '%d recipients (individual delivery)'
);
foreach ($mass_email_language_defaults as $key => $value)
{
	if (!isset($lang[$key]))
	{
		$lang[$key] = $value;
	}
}


//
// Increase maximum execution time in case of a lot of users, but don't complain about it if it isn't
// allowed.
//
@set_time_limit(300);

if ( !function_exists('mass_email') )
{
	function mass_email($bcc_list, $to, $use_html, $message, $subject, $start)
	{
		global $phpbb_root_path, $phpEx, $board_config, $db, $lang, $user_ip, $userdata;

		if ( $start == 0 )
		{
			$sql = "DELETE FROM " . MASS_EMAIL . " WHERE mass_email_user_id = " . $userdata['user_id'];
			if (!$db->sql_query($sql))
			{
				message_die(GENERAL_ERROR, 'Unable to delete from mass email table', '', __LINE__, __FILE__, $sql);
			}

			$sql = "INSERT INTO " . MASS_EMAIL . " (mass_email_user_id, mass_email_text, mass_email_subject, mass_email_bcc, mass_email_html, mass_email_to)
				VALUES (" . intval($userdata['user_id']) . ", '" . $db->sql_escape($message) . "', '" . $db->sql_escape($subject) . "', '" . $db->sql_escape(serialize($bcc_list)) . "', " . intval($use_html) . ", '" . $db->sql_escape($to) . "')";
			if (!$db->sql_query($sql))
			{
				message_die(GENERAL_ERROR, 'Unable to insert into mass email table', '', __LINE__, __FILE__, $sql);
			}
		}
		else
		{
			$sql = "SELECT *
				FROM " . MASS_EMAIL . "
				WHERE mass_email_user_id = " . $userdata['user_id'] . "
				LIMIT 1";
			if ( !($result = $db->sql_query($sql)) )
			{
				message_die(CRITICAL_ERROR, 'Could not query data from mass email table');
			}
			$row = $db->sql_fetchrow($result);
			if (!$row)
			{
				message_die(GENERAL_ERROR, 'Mass email progress data was not found.');
			}

			$message = $row['mass_email_text'];
			$subject = $row['mass_email_subject'];
			$bcc_list = phpbb_safe_unserialize($row['mass_email_bcc']);
			if (!is_array($bcc_list))
			{
				$bcc_list = array();
			}
			$use_html = $row['mass_email_html'];
			$to = $row['mass_email_to'];
		}

		include($phpbb_root_path . 'includes/emailer.'.$phpEx);

		//
		// Let's do some checking to make sure that mass mail functions
		// are working in win32 versions of php.
		//
		if ( preg_match('/[c-z]:\\\.*/i', getenv('PATH')) && !$board_config['smtp_delivery'])
		{
			$ini_val = ( @phpversion() >= '4.0.0' ) ? 'ini_get' : 'get_cfg_var';

			// We are running on windows, force delivery to use our smtp functions
			// since php's are broken by default
			$board_config['smtp_delivery'] = 1;
			$board_config['smtp_host'] = @$ini_val('SMTP');
		}

		if ( isset($bcc_list[$start]) && is_array($bcc_list[$start]) )
		{
			$users_ids = implode(', ', array_map('intval', $bcc_list[$start]));
			$sql = "SELECT u.user_id, u.user_email FROM " . USERS_TABLE . " u
				LEFT JOIN " . MASS_EMAIL_OPTOUTS . " o ON o.user_id = u.user_id AND o.opted_out_at > 0
				WHERE u.user_id IN($users_ids) AND o.user_id IS NULL";
			if (!($result = $db->sql_query($sql)))
			{
				message_die(GENERAL_ERROR, 'Could not select users email', '', __LINE__, __FILE__, $sql);
			}
			if ($row = $db->sql_fetchrow($result))
			{
				do
				{
					if (empty($row['user_email'])) { continue; }
					$recipient_id = intval($row['user_id']);
					$sql = "SELECT user_id FROM " . MASS_EMAIL_OPTOUTS . " WHERE user_id = $recipient_id AND opted_out_at > 0 LIMIT 1";
					$preference_result = $db->sql_query($sql);
					if (!$preference_result) { message_die(GENERAL_ERROR, 'Could not check email preference.', '', __LINE__, __FILE__, $sql); }
					$preference = $db->sql_fetchrow($preference_result);
					$db->sql_freeresult($preference_result);
					if ($preference) { continue; }
					try { $unsubscribe_token = bin2hex(random_bytes(32)); }
					catch (Exception $exception) { message_die(GENERAL_ERROR, 'Could not create a secure unsubscribe token.'); }
					$token_hash = hash('sha256', $unsubscribe_token);
					$sql = "INSERT INTO " . MASS_EMAIL_OPTOUTS . " (user_id, token_hash, opted_out_at) VALUES ($recipient_id, '$token_hash', 0)";
					if (!$db->sql_query($sql)) { message_die(GENERAL_ERROR, 'Could not save unsubscribe token.', '', __LINE__, __FILE__, $sql); }
					$sql = "SELECT user_id FROM " . MASS_EMAIL_OPTOUTS . " WHERE user_id = $recipient_id AND opted_out_at > 0 LIMIT 1";
					$preference_result = $db->sql_query($sql);
					if (!$preference_result) { message_die(GENERAL_ERROR, 'Could not recheck email preference.', '', __LINE__, __FILE__, $sql); }
					$preference = $db->sql_fetchrow($preference_result);
					$db->sql_freeresult($preference_result);
					if ($preference) { continue; }
					$protocol = !empty($board_config['force_ssl']) ? 'https://' : phpbb_get_server_protocol();
					$host_source = trim((string) $board_config['server_name']);
					$host_source = preg_replace('#^https?://#i', '', $host_source);
					$host_source = trim(explode('/', $host_source, 2)[0]);
					$host_parts = @parse_url('http://' . $host_source);
					$host = (is_array($host_parts) && !empty($host_parts['host'])) ? $host_parts['host'] : '';
					if ($host === '') { message_die(GENERAL_ERROR, 'Forum host is not configured.'); }
					$configured_port = (is_array($host_parts) && isset($host_parts['port'])) ? intval($host_parts['port']) : 0;
					$port_suffix = ($configured_port > 0 && !(($protocol == 'https://' && $configured_port == 443) || ($protocol == 'http://' && $configured_port == 80))) ? ':' . $configured_port : (($configured_port > 0) ? '' : phpbb_get_server_port());
					$base_path = '/' . trim($board_config['script_path'], '/');
					$base_path = ($base_path == '/') ? '' : $base_path;
					$unsubscribe_url = $protocol . $host . $port_suffix . $base_path . '/mass_email_unsubscribe.' . $phpEx . '?u=' . $recipient_id . '&t=' . $unsubscribe_token;
					$emailer = new emailer($board_config['smtp_delivery']);
					$emailer->from($board_config['email_from']);
					$emailer->replyto($board_config['email_return_path']);
					$emailer->use_template('admin_send_email');
					$emailer->email_address($row['user_email']);
					$emailer->set_subject($subject);
					$emailer->use_html($use_html);
					$email_headers = 'X-AntiAbuse: Board servername - ' . $board_config['server_name'] . "\n";
					$email_headers .= 'X-AntiAbuse: User_id - ' . $userdata['user_id'] . "\n";
					$email_headers .= 'X-AntiAbuse: Username - ' . preg_replace('/[\r\n]+/', ' ', $userdata['username']) . "\n";
					$email_headers .= 'X-AntiAbuse: User IP - ' . decode_ip($user_ip) . "\n";
					$email_headers .= 'List-Unsubscribe: <' . $unsubscribe_url . ">\r\n";
					$email_headers .= "List-Unsubscribe-Post: List-Unsubscribe=One-Click\r\n";
					$emailer->extra_headers($email_headers);
					$emailer->assign_vars(array(
						'SITENAME' => $board_config['sitename'],
						'BOARD_EMAIL' => $board_config['board_email'],
						'MESSAGE' => $message,
						'UNSUBSCRIBE_URL' => $unsubscribe_url));
					$emailer->send();
					$emailer->reset();
				}
				while ($row = $db->sql_fetchrow($result));
			}
			$db->sql_freeresult($result);

			$addr = append_sid("admin_mass_email.$phpEx?start=" . ($start + 1));
			$message = '<meta http-equiv="refresh" content="3;url=' . $addr . '">' . sprintf($lang['Mass_next_step'], ($start + 1), count($bcc_list)) . '<br /><br /><a href="' . $addr . '">' . $lang['Next'] . '</a>';

			message_die(GENERAL_MESSAGE, $message);
		}
		else
		{
			@unlink($phpbb_root_path . 'files/tmp/preview.html');

			$sql = "DELETE FROM " . MASS_EMAIL . " WHERE mass_email_user_id = " . $userdata['user_id'];
			if (!$db->sql_query($sql))
			{
				message_die(GENERAL_ERROR, 'Unable to delete from mass email table', '', __LINE__, __FILE__, $sql);
			}

			message_die(GENERAL_MESSAGE, $lang['Email_sent'] . '<br /><br />' . sprintf($lang['Click_return_admin_index'], '<a href="' . append_sid("index.$phpEx?pane=right") . '">', '</a>'));
		}
	}
}

$message = '';
$subject = '';
$start = (isset($HTTP_GET_VARS['start']) && is_scalar($HTTP_GET_VARS['start'])) ? max(0, intval($HTTP_GET_VARS['start'])) : 0;
$error = false;
$error_msg = '';
$group_id = -1;
$preview_groups = $lang['All_users'];
$use_html = 0;
$email_language = '';
$notice = '';
$page_title = $lang['Email'];
$last_login_filter = '';

if ($start > 0)
{
	$resume_sid = (isset($HTTP_GET_VARS['sid']) && is_scalar($HTTP_GET_VARS['sid'])) ? $HTTP_GET_VARS['sid'] : '';
	if (!check_sid($resume_sid))
	{
		message_die(GENERAL_MESSAGE, 'Invalid session. Reload the page and try again.');
	}
	mass_email('', '', '', '', '', $start);
}

//
// Do the job ...
//
if ( isset($HTTP_POST_VARS['message']) || isset($HTTP_POST_VARS['subject']) )
{
	$post_sid = (isset($HTTP_POST_VARS['sid']) && is_scalar($HTTP_POST_VARS['sid'])) ? $HTTP_POST_VARS['sid'] : '';
	if (!check_sid($post_sid))
	{
		message_die(GENERAL_MESSAGE, 'Invalid session. Reload the page and try again.');
	}
	$subject = trim((isset($HTTP_POST_VARS['subject']) && is_scalar($HTTP_POST_VARS['subject'])) ? preg_replace('/[\r\n]+/', ' ', $HTTP_POST_VARS['subject']) : '');
	$message = trim((isset($HTTP_POST_VARS['message']) && is_scalar($HTTP_POST_VARS['message'])) ? $HTTP_POST_VARS['message'] : '');
	$use_html = (isset($HTTP_POST_VARS['html']) && $HTTP_POST_VARS['html'] == 1) ? 1 : 0;
	if (isset($HTTP_POST_VARS['language']) && is_scalar($HTTP_POST_VARS['language']))
	{
		$email_language = preg_replace('/[^a-z0-9_-]/i', '', $HTTP_POST_VARS['language']);
	}

	$error = FALSE;
	$error_msg = '';

	if ( empty($subject) )
	{
		$error = true;
		$error_msg .= ( !empty($error_msg) ) ? '<br />' . $lang['Empty_subject'] : $lang['Empty_subject'];
	}

	if ( empty($message) )
	{
		$error = true;
		$error_msg .= ( !empty($error_msg) ) ? '<br />' . $lang['Empty_message'] : $lang['Empty_message'];
	}

	$group_id = (isset($HTTP_POST_VARS[POST_GROUPS_URL]) && is_scalar($HTTP_POST_VARS[POST_GROUPS_URL])) ? intval($HTTP_POST_VARS[POST_GROUPS_URL]) : -1;
	$last_login_filter = (isset($HTTP_POST_VARS['last_login']) && is_scalar($HTTP_POST_VARS['last_login'])) ? $HTTP_POST_VARS['last_login'] : '';
	$allowed_login_filters = array('', '7', '30', '90', '180', 'older180', 'never');
	if (!in_array($last_login_filter, $allowed_login_filters, true))
	{
		$last_login_filter = '';
	}
	$sql_language = ($email_language) ? "AND u.user_lang = '" . str_replace("'", "''", $email_language) . "'" : '';
	$sql = "SELECT DISTINCT u.user_id FROM " . USERS_TABLE . " u
		LEFT JOIN " . MASS_EMAIL_OPTOUTS . " o ON o.user_id = u.user_id AND o.opted_out_at > 0";
	if ($group_id != -1)
	{
		$sql .= " INNER JOIN " . USER_GROUP_TABLE . " ug ON ug.user_id = u.user_id AND ug.group_id = $group_id AND ug.user_pending <> " . TRUE;
	}
	$sql .= " WHERE u.user_id <> " . ANONYMOUS . " AND o.user_id IS NULL $sql_language";
	switch ($last_login_filter)
	{
		case '7':
		case '30':
		case '90':
		case '180':
			$sql .= " AND u.user_lastvisit >= " . (CR_TIME - intval($last_login_filter) * 86400);
			break;
		case 'older180':
			$sql .= " AND u.user_lastvisit > 0 AND u.user_lastvisit < " . (CR_TIME - 180 * 86400);
			break;
		case 'never':
			$sql .= " AND u.user_lastvisit = 0";
			break;
	}
	$sql .= " ORDER BY u.user_id ASC";

	if ( !isset($HTTP_POST_VARS['send']) )
	{
		if ( !($result = $db->sql_query($sql)) )
		{
			message_die(GENERAL_ERROR, 'Could not select group members', '', __LINE__, __FILE__, $sql);
		}

		$row = $db->sql_fetchrow($result);
		$count_users = 0;
		if (!$row)
		{
			$err_message = ( $group_id != -1 ) ? $lang['Group_not_exist'] : $lang['No_user_id_specified'];
			$error = true;
			$error_msg .= ( !empty($error_msg) ) ? '<br />' . $err_message : $err_message;
		}
		else
		{
			do
			{
				$count_users++;
			}
			while ( $row = $db->sql_fetchrow($result) );
		}

		$count_emails = (int) ceil($count_users / 20);

		$template->assign_block_vars('preview', array());
		if ( $count_emails > 1 )
		{
			$template->assign_block_vars('preview.emails', array(
				'EMAILS' => sprintf($lang['Bulk_email_individual_count'], $count_users))
			);
		}

		if ( !$use_html )
		{
			$template->assign_block_vars('preview.message', array());
		}
		else
		{
			if ( @is_writable($phpbb_root_path . 'files/tmp') )
			{
				@unlink($phpbb_root_path . 'files/tmp/preview.html');
				if ( $fp = @fopen($phpbb_root_path . 'files/tmp/preview.html', 'w') )
				{
					$write_message = str_replace(array('&plusmn;', '&para;', '¥', '·', '&brvbar;', '&not;'), array('±', '¶', '¼', '¡', '¦', '¬'), $message);
					fwrite($fp, $write_message);
				}
				else
				{
					message_die(GENERAL_ERROR, sprintf($lang['Can_not_touch_preview'], 'files/tmp/preview.html'));
				}
			}
			else
			{
				message_die(GENERAL_ERROR, sprintf($lang['Cache_not_writable'], '/files/tmp/'));
			}
		}
		$template->assign_vars(array(
			'S_PREVIEW_FIELDS' => '<input type="hidden" name="message" value="' . xhtmlspecialchars($message) . '" /><input type="hidden" name="subject" value="' . xhtmlspecialchars($subject) . '" /><input type="hidden" name="html" value="' . $use_html . '" /><input type="hidden" name="language" value="' . $email_language . '" /><input type="hidden" name="last_login" value="' . $last_login_filter . '" /><input type="hidden" name="' . POST_GROUPS_URL . '" value="' . $group_id . '" />')
		);
	}
	else if ( !isset($HTTP_POST_VARS['improve']) )
	{
		if ( !($result = $db->sql_query($sql)) )
		{
			message_die(GENERAL_ERROR, 'Could not select group members', '', __LINE__, __FILE__, $sql);
		}

		if ( $row = $db->sql_fetchrow($result) )
		{
			$bcc_list = array();
			$j = 0;
			do
			{
				if (!isset($bcc_list[$j]))
				{
					$bcc_list[$j] = array();
				}
				$bcc_list[$j][] = intval($row['user_id']);
				if (count($bcc_list[$j]) >= 20)
				{
					$j++;
				}
			}
			while ($row = $db->sql_fetchrow($result));
			$db->sql_freeresult($result);
		}
		else
		{
			$err_message = ( $group_id != -1 ) ? $lang['Group_not_exist'] : $lang['No_user_id_specified'];

			message_die(GENERAL_ERROR, $err_message);
		}

		if ( !$error )
		{
			mass_email($bcc_list, '', $use_html, $message, $subject, 0);
		}
	}
}
else
{
	$template->assign_block_vars('form', array());
}
if ( isset($HTTP_POST_VARS['improve']) )
{
	$template->assign_block_vars('form', array());
}

if ( $error )
{
	$template->set_filenames(array(
		'reg_header' => 'error_body.tpl')
	);
	$template->assign_vars(array(
		'ERROR_MESSAGE' => $error_msg)
	);
	$template->assign_var_from_handle('ERROR_BOX', 'reg_header');
}

//
// Generate page
//
include('./page_header_admin.'.$phpEx);
include($phpbb_root_path . 'includes/functions_selects.'.$phpEx);

$sql = "SELECT group_id, group_name
	FROM ".GROUPS_TABLE . "
	WHERE group_single_user <> 1";
if ( !($result = $db->sql_query($sql)) )
{
	message_die(GENERAL_ERROR, 'Could not obtain list of groups', '', __LINE__, __FILE__, $sql);
}

$select_list = '<select name = "' . POST_GROUPS_URL . '"><option value = "-1">' . $lang['All_users'] . '</option>';
if ( $row = $db->sql_fetchrow($result) )
{
	do
	{
		$select_list .= '<option value = "' . $row['group_id'] . '"' . (($group_id == $row['group_id']) ? ' selected="selected"' : '') . '>' . $row['group_name'] . '</option>';

		if ( $group_id == $row['group_id'] )
		{
			$preview_groups = $row['group_name'];
		}
	}
	while ( $row = $db->sql_fetchrow($result) );

	if ( !$preview_groups )
	{
		$preview_groups = $lang['All_users'];
	}
}
$select_list .= '</select>';

$last_login_labels = array(
	'' => $lang['Last_login_any'],
	'7' => $lang['Last_login_7'],
	'30' => $lang['Last_login_30'],
	'90' => $lang['Last_login_90'],
	'180' => $lang['Last_login_180'],
	'older180' => $lang['Last_login_older180'],
	'never' => $lang['Last_login_never']
);
$last_login_select = '<select name="last_login" class="form-select">';
foreach ($last_login_labels as $filter_value => $filter_label)
{
	$selected = ($last_login_filter === $filter_value) ? ' selected="selected"' : '';
	$last_login_select .= '<option value="' . $filter_value . '"' . $selected . '>' . $filter_label . '</option>';
}
$last_login_select .= '</select>';

$template->set_filenames(array(
	'body' => 'admin/user_email_body.tpl')
);

$selected_language = (isset($email_language)) ? $email_language : '';

$message = ($use_html) ? str_replace(array('&plusmn;', '&para;', '¥', '·', '&brvbar;', '&not;'), array('±', '¶', '¼', '¡', '¦', '¬'), $message) : $message;

$template->assign_vars(array(
	'MESSAGE' => xhtmlspecialchars($message),
	'MESSAGE_PREVIEW' => str_replace("\n", "<br />", xhtmlspecialchars($message)),
	'SUBJECT' => xhtmlspecialchars($subject),
	'LANGUAGE_SELECT' => language_select($selected_language, 'language', 'language', array('', $lang['All_users'])),
	'HTML_YES' => ($use_html) ? ' checked="checked"' : '',
	'HTML_NO' => (!$use_html) ? ' checked="checked"' : '',
	'PREVIEW_GROUPS' => $preview_groups,
	'PREVIEW_LANGUAGE' => ($selected_language) ? $selected_language : $lang['All_users'],
	'LAST_LOGIN_SELECT' => $last_login_select,
	'PREVIEW_LAST_LOGIN' => isset($last_login_labels[$last_login_filter]) ? $last_login_labels[$last_login_filter] : $last_login_labels[''],
	'L_LAST_LOGIN' => $lang['Last_login_filter'],
	'PREVIEW_HTML' => ($use_html) ? 'html <a href="../files/tmp/preview.html" target="_blank">' . $lang['Preview'] . '</a>' : 'text',

	'L_IMPROVE' => $lang['Improve'],
	'L_USERS_LANGUAGE' => $lang['Users_language'],
	'L_USERS_LANGUAGE_E' => $lang['Users_language_e'],
	'L_PLAIN_HTML' => $lang['Email_plain_html'],
	'L_EMAIL_TITLE' => $lang['Email'],
	'L_EMAIL_EXPLAIN' => $lang['Mass_email_explain'],
	'L_COMPOSE' => ((isset($HTTP_POST_VARS['message']) || isset($HTTP_POST_VARS['subject'])) && !isset($HTTP_POST_VARS['improve'])) ? $lang['Preview'] : $lang['Compose'],
	'L_RECIPIENTS' => $lang['Recipients'],
	'L_EMAIL_SUBJECT' => $lang['Subject'],
	'L_EMAIL_MSG' => $lang['Message'],
	'L_EMAIL' => $lang['Preview'],
	'L_SEND' => $lang['Submit'],
	'L_NOTICE' => $notice,

	'S_USER_ACTION' => append_sid('admin_mass_email.'.$phpEx),
	'SID' => htmlspecialchars($userdata['session_id'], ENT_QUOTES, 'ISO-8859-2'),
	'S_GROUP_SELECT' => $select_list)
);

$template->pparse('body');

include('./page_footer_admin.'.$phpEx);

?>