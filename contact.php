<?php
define('IN_PHPBB', true);
$phpbb_root_path = './';
include($phpbb_root_path . 'extension.inc');
include($phpbb_root_path . 'common.' . $phpEx);

$userdata = session_pagestart($user_ip, PAGE_INDEX);
init_userprefs($userdata);
include_once($phpbb_root_path . 'language/lang_' . $board_config['default_lang'] . '/lang_profile.' . $phpEx);
$page_title = $lang['Contact_title'];
$contact_error = '';
$contact_sent = false;
$name = '';
$email = ($userdata['session_logged_in'] && isset($userdata['user_email'])) ? $userdata['user_email'] : '';
$subject = '';
$message = '';
$contact_captcha_session_id = md5((string) $userdata['session_id'] . ':contact-captcha');

function phpbb_contact_captcha_validate($captcha_session_id, $answer)
{
	global $db;
	$escaped_session_id = $db->sql_escape($captcha_session_id);
	$sql = "SELECT reg_key FROM " . ANTI_ROBOT_TABLE . " WHERE session_id = '$escaped_session_id' LIMIT 1";
	$result = $db->sql_query($sql);
	if (!$result)
	{
		message_die(GENERAL_ERROR, 'Could not obtain contact verification information.', '', __LINE__, __FILE__, $sql);
	}
	$row = $db->sql_fetchrow($result);
	$db->sql_freeresult($result);

	$sql = "DELETE FROM " . ANTI_ROBOT_TABLE . " WHERE session_id = '$escaped_session_id'";
	if (!$db->sql_query($sql))
	{
		message_die(GENERAL_ERROR, 'Could not clear contact verification information.', '', __LINE__, __FILE__, $sql);
	}

	$registration_key = isset($row['reg_key']) ? trim($row['reg_key']) : '';
	if (!preg_match('/^[1-9][0-9][1-9][0-9]$/', $registration_key))
	{
		return false;
	}
	$expected_answer = intval(substr($registration_key, 0, 2)) + intval(substr($registration_key, 2, 2));
	return $answer === (string) $expected_answer;
}

if (isset($HTTP_POST_VARS['submit']))
{
	$name = (isset($HTTP_POST_VARS['contact_name']) && is_string($HTTP_POST_VARS['contact_name'])) ? trim(preg_replace('/[\r\n]+/', ' ', strip_tags($HTTP_POST_VARS['contact_name']))) : '';
	$email = (isset($HTTP_POST_VARS['contact_email']) && is_string($HTTP_POST_VARS['contact_email'])) ? trim($HTTP_POST_VARS['contact_email']) : '';
	$subject = (isset($HTTP_POST_VARS['contact_subject']) && is_string($HTTP_POST_VARS['contact_subject'])) ? trim(preg_replace('/[\r\n]+/', ' ', strip_tags($HTTP_POST_VARS['contact_subject']))) : '';
	$message = (isset($HTTP_POST_VARS['contact_message']) && is_string($HTTP_POST_VARS['contact_message'])) ? trim($HTTP_POST_VARS['contact_message']) : '';
	$sid = (isset($HTTP_POST_VARS['sid']) && is_scalar($HTTP_POST_VARS['sid'])) ? $HTTP_POST_VARS['sid'] : '';
	$form_started = (isset($HTTP_POST_VARS['form_started']) && is_scalar($HTTP_POST_VARS['form_started'])) ? intval($HTTP_POST_VARS['form_started']) : 0;
	$honeypot = isset($HTTP_POST_VARS['fax_number']) && is_string($HTTP_POST_VARS['fax_number']) ? trim($HTTP_POST_VARS['fax_number']) : '';
	$captcha_answer = (isset($HTTP_POST_VARS['contact_captcha']) && is_scalar($HTTP_POST_VARS['contact_captcha'])) ? trim((string) $HTTP_POST_VARS['contact_captcha']) : '';

	if (!check_sid($sid) || $form_started < CR_TIME - 3600 || $form_started > CR_TIME - 3)
	{
		$contact_error = $lang['Contact_error_expired'];
	}
	elseif ($honeypot !== '')
	{
		// Quietly accept bot submissions without forwarding them.
		$contact_sent = true;
	}
	elseif (!phpbb_contact_captcha_validate($contact_captcha_session_id, $captcha_answer))
	{
		$contact_error = $lang['Wrong_reg_key'];
	}
	else
	{
		if ($userdata['session_logged_in'] && $email === '')
		{
			$email = $userdata['user_email'];
		}
		if ($name === '' || strlen($name) > 100 || $subject === '' || strlen($subject) > 100 || strlen($message) < 5 || strlen($message) > 10000 || !filter_var($email, FILTER_VALIDATE_EMAIL))
		{
			$contact_error = $lang['Contact_error_required'];
		}
		else
		{
			$sql = "DELETE FROM " . CONTACT_THROTTLE_TABLE . " WHERE sent_at < " . (CR_TIME - 86400);
			$db->sql_query($sql);
			$escaped_ip = $db->sql_escape($user_ip);
			$sql = "SELECT sent_at FROM " . CONTACT_THROTTLE_TABLE . " WHERE user_ip = '$escaped_ip' LIMIT 1";
			$result = $db->sql_query($sql);
			if (!$result)
			{
				$contact_error = $lang['Contact_error_limit_check'];
			}
			else
			{
				$throttle = $db->sql_fetchrow($result);
				$db->sql_freeresult($result);
				if ($throttle && intval($throttle['sent_at']) > CR_TIME - 60)
				{
					$contact_error = $lang['Contact_error_rate_limit'];
				}
				else
				{
					$sql = "SELECT user_id FROM " . USERS_TABLE . " WHERE user_level = " . ADMIN . " AND user_active = 1 ORDER BY user_id ASC LIMIT 1";
					$result = $db->sql_query($sql);
					if (!$result)
					{
						$contact_error = $lang['Contact_error_admin_query'];
					}
					else
					{
						$admin = $db->sql_fetchrow($result);
						$db->sql_freeresult($result);
						if (!$admin)
						{
							$contact_error = $lang['Contact_error_no_admin'];
						}
						else
						{
							$sql = $throttle
								? "UPDATE " . CONTACT_THROTTLE_TABLE . " SET sent_at = " . CR_TIME . " WHERE user_ip = '$escaped_ip'"
								: "INSERT INTO " . CONTACT_THROTTLE_TABLE . " (user_ip, sent_at) VALUES ('$escaped_ip', " . CR_TIME . ")";
							if (!$db->sql_query($sql))
							{
								$contact_error = $lang['Contact_error_limit_save'];
							}
							else
							{
								$sender = $userdata['session_logged_in'] ? intval($userdata['user_id']) : ANONYMOUS;
								$body = "Wiadomosc z formularza kontaktowego\nNadawca: " . $name . "\nE-mail: " . $email . "\n\n" . $message;
								if (send_forum_pm(intval($admin['user_id']), $subject, $body, $sender))
								{
									$contact_sent = true;
									$name = $email = $subject = $message = '';
								}
								else
								{
									$contact_error = $lang['Contact_error_pm_send'];
								}
							}
						}
					}
				}
			}
		}
	}
}

$captcha_key = mt_rand(10, 99) . mt_rand(10, 99);
$escaped_captcha_session_id = $db->sql_escape($contact_captcha_session_id);
$sql = "DELETE FROM " . ANTI_ROBOT_TABLE . " WHERE timestamp < " . (CR_TIME - 3600) . " OR session_id = '$escaped_captcha_session_id'";
if (!$db->sql_query($sql))
{
	message_die(GENERAL_ERROR, 'Could not prepare contact verification information.', '', __LINE__, __FILE__, $sql);
}
$sql = "INSERT INTO " . ANTI_ROBOT_TABLE . " (session_id, reg_key, timestamp) VALUES ('$escaped_captcha_session_id', '$captcha_key', " . CR_TIME . ")";
if (!$db->sql_query($sql))
{
	message_die(GENERAL_ERROR, 'Could not prepare contact verification information.', '', __LINE__, __FILE__, $sql);
}

include($phpbb_root_path . 'includes/page_header.' . $phpEx);
$template->set_filenames(array('body' => 'contact_body.tpl'));
$template->assign_vars(array(
	'S_CONTACT_ACTION' => append_sid('contact.' . $phpEx),
	'L_CONTACT_TITLE' => $lang['Contact_title'],
	'L_CONTACT_INTRO' => $lang['Contact_intro'],
	'L_CONTACT_NAME' => $lang['Contact_name'],
	'L_CONTACT_EMAIL' => $lang['Contact_email'],
	'L_CONTACT_SUBJECT' => $lang['Contact_subject'],
	'L_CONTACT_MESSAGE' => $lang['Contact_message'],
	'L_CONTACT_CAPTCHA_ANSWER' => $lang['Contact_captcha_answer'],
	'L_CONTACT_CAPTCHA_ALT' => $lang['Validation_explain'],
	'L_CONTACT_SEND' => $lang['Contact_send'],
	'SID' => htmlspecialchars($userdata['session_id'], ENT_QUOTES, 'ISO-8859-2'),
	'FORM_STARTED' => CR_TIME,
	'CONTACT_CAPTCHA_IMAGE' => append_sid("includes/confirm_register.$phpEx?form=contact"),
	'CONTACT_NAME' => htmlspecialchars($name, ENT_QUOTES, 'ISO-8859-2'),
	'CONTACT_EMAIL' => htmlspecialchars($email, ENT_QUOTES, 'ISO-8859-2'),
	'CONTACT_SUBJECT' => htmlspecialchars($subject, ENT_QUOTES, 'ISO-8859-2'),
	'CONTACT_MESSAGE' => htmlspecialchars($message, ENT_QUOTES, 'ISO-8859-2'),
));
if ($contact_error !== '')
{
	$template->assign_block_vars('contact_error', array('TEXT' => $contact_error));
}
if ($contact_sent)
{
	$template->assign_block_vars('contact_success', array('TEXT' => $lang['Contact_success']));
}
$template->pparse('body');
include($phpbb_root_path . 'includes/page_tail.' . $phpEx);
?>
