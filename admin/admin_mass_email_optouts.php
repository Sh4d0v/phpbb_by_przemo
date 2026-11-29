<?php
define('MODULE_ID', 7);
define('IN_PHPBB', 1);
if (!empty($setmodules))
{
	$filename = basename(__FILE__);
	$module['General']['Mass_Email_Optouts'] = $filename;
	return;
}

$phpbb_root_path = './../';
require($phpbb_root_path . 'extension.inc');
require('./pagestart.' . $phpEx);
include($phpbb_root_path . 'language/lang_' . $board_config['default_lang'] . '/lang_main.' . $phpEx);
include($phpbb_root_path . 'language/lang_' . $board_config['default_lang'] . '/lang_mass_email.' . $phpEx);
include('./page_header_admin.' . $phpEx);

$template->set_filenames(array('body' => 'admin/mass_email_optouts_body.tpl'));
$template->assign_vars(array(
	'L_OPTOUTS_TITLE' => $lang['Mass_email_optouts_title'],
	'L_OPTOUTS_EXPLAIN' => $lang['Mass_email_optouts_explain'],
	'L_OPTOUTS_USER' => $lang['Mass_email_optouts_user'],
	'L_OPTOUTS_EMAIL' => $lang['Mass_email_optouts_email'],
	'L_OPTOUTS_DATE' => $lang['Mass_email_optouts_date'],
	'L_OPTOUTS_EMPTY' => $lang['Mass_email_optouts_empty']
));

$sql = "SELECT o.user_id, MAX(o.opted_out_at) AS opted_out_at, u.username, u.user_email
	FROM " . MASS_EMAIL_OPTOUTS . " o
	LEFT JOIN " . USERS_TABLE . " u ON u.user_id = o.user_id
	WHERE o.opted_out_at > 0 GROUP BY o.user_id, u.username, u.user_email ORDER BY opted_out_at DESC";
if (!($result = $db->sql_query($sql)))
{
	message_die(GENERAL_ERROR, 'Could not list email opt-outs.', '', __LINE__, __FILE__, $sql);
}
$has_rows = false;
while ($row = $db->sql_fetchrow($result))
{
	$has_rows = true;
	$template->assign_block_vars('optout', array(
		'USERNAME' => htmlspecialchars($row['username'] ? $row['username'] : 'Deleted user #' . $row['user_id'], ENT_QUOTES, 'ISO-8859-2'),
		'EMAIL' => htmlspecialchars($row['user_email'], ENT_QUOTES, 'ISO-8859-2'),
		'DATE' => create_date($board_config['default_dateformat'], $row['opted_out_at'], $board_config['board_timezone'])
	));
}
$db->sql_freeresult($result);
if (!$has_rows)
{
	$template->assign_block_vars('empty', array());
}
$template->pparse('body');
include('./page_footer_admin.' . $phpEx);
?>
