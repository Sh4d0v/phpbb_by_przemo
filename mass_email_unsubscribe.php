<?php
define('IN_PHPBB', true);
$phpbb_root_path = './';
include($phpbb_root_path . 'extension.inc');
include($phpbb_root_path . 'common.' . $phpEx);

$userdata = session_pagestart($user_ip, PAGE_INDEX);
init_userprefs($userdata);
$page_title = $lang['Mass_email_unsubscribe_title'];
$source = array();
if (isset($HTTP_GET_VARS) && is_array($HTTP_GET_VARS))
{
	$source = $HTTP_GET_VARS;
}
if (strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET') == 'POST' && isset($HTTP_POST_VARS) && is_array($HTTP_POST_VARS))
{
	$source = array_merge($source, $HTTP_POST_VARS);
}
$user_id = (isset($source['u']) && is_scalar($source['u'])) ? intval($source['u']) : 0;
$token = (isset($source['t']) && is_string($source['t'])) ? strtolower($source['t']) : '';
$valid_token = ($user_id > 0 && preg_match('/^[a-f0-9]{64}$/', $token));
$preference = false;

if ($valid_token)
{
	$token_hash = hash('sha256', $token);
	$sql = "SELECT token_hash, opted_out_at FROM " . MASS_EMAIL_OPTOUTS . " WHERE user_id = $user_id AND token_hash = '$token_hash' LIMIT 1";
	$result = $db->sql_query($sql);
	if ($result)
	{
		$preference = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);
		$valid_token = ($preference && hash_equals($preference['token_hash'], $token_hash));
	}
	else
	{
		$valid_token = false;
	}
}

$state = 'error';
header('Cache-Control: no-store, private');
if ($valid_token)
{
	$is_post = (strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : '') == 'POST');
	if (intval($preference['opted_out_at']) > 0)
	{
		$state = 'already';
	}
	elseif ($is_post)
	{
		$sql = "UPDATE " . MASS_EMAIL_OPTOUTS . " SET opted_out_at = " . CR_TIME . " WHERE user_id = $user_id AND opted_out_at = 0";
		if ($db->sql_query($sql))
		{
			$state = 'success';
		}
	}
	else
	{
		$state = 'confirm';
	}
}

include($phpbb_root_path . 'includes/page_header.' . $phpEx);
$template->set_filenames(array('body' => 'mass_email_unsubscribe_body.tpl'));
$template->assign_vars(array(
	'L_UNSUBSCRIBE_TITLE' => $lang['Mass_email_unsubscribe_title'],
	'L_UNSUBSCRIBE_CONFIRM' => $lang['Mass_email_unsubscribe_confirm'],
	'L_UNSUBSCRIBE_BUTTON' => $lang['Mass_email_unsubscribe_button'],
	'L_UNSUBSCRIBE_SUCCESS' => $lang['Mass_email_unsubscribe_success'],
	'L_UNSUBSCRIBE_ALREADY' => $lang['Mass_email_unsubscribe_already'],
	'L_UNSUBSCRIBE_ERROR' => $lang['Mass_email_unsubscribe_error']
));
if ($state == 'confirm')
{
	$template->assign_block_vars('confirm', array('USER_ID' => $user_id, 'TOKEN' => htmlspecialchars($token, ENT_QUOTES, 'ISO-8859-2')));
}
elseif ($state == 'success')
{
	$template->assign_block_vars('success', array());
}
elseif ($state == 'already')
{
	$template->assign_block_vars('already', array());
}
else
{
	$template->assign_block_vars('error', array());
}
$template->pparse('body');
include($phpbb_root_path . 'includes/page_tail.' . $phpEx);
?>
