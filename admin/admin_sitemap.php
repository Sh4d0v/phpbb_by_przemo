<?php
define('MODULE_ID', 7);
define('IN_PHPBB', 1);

if (!empty($setmodules))
{
	$filename = basename(__FILE__);
	$module['General']['Site_Map'] = $filename;
	return;
}

$phpbb_root_path = './../';
require($phpbb_root_path . 'extension.inc');
require('./pagestart.' . $phpEx);

$notice = '';
$enabled = !empty($board_config['sitemap_enabled']) ? 1 : 0;
if (isset($HTTP_POST_VARS['submit']))
{
	if (!check_sid(isset($HTTP_POST_VARS['sid']) ? $HTTP_POST_VARS['sid'] : ''))
	{
		message_die(GENERAL_MESSAGE, 'Invalid session. Reload this page and try again.');
	}
	$enabled = (isset($HTTP_POST_VARS['sitemap_enabled']) && $HTTP_POST_VARS['sitemap_enabled'] == '1') ? 1 : 0;
	$sql = "SELECT config_name FROM " . CONFIG_TABLE . " WHERE config_name = 'sitemap_enabled' LIMIT 1";
	$result = $db->sql_query($sql);
	if (!$result)
	{
		message_die(GENERAL_ERROR, 'Could not read sitemap settings.', '', __LINE__, __FILE__, $sql);
	}
	$existing = $db->sql_fetchrow($result);
	$db->sql_freeresult($result);
	$sql = $existing
		? "UPDATE " . CONFIG_TABLE . " SET config_value = '$enabled' WHERE config_name = 'sitemap_enabled'"
		: "INSERT INTO " . CONFIG_TABLE . " (config_name, config_value) VALUES ('sitemap_enabled', '$enabled')";
	if (!$db->sql_query($sql))
	{
		message_die(GENERAL_ERROR, 'Could not save sitemap settings.', '', __LINE__, __FILE__, $sql);
	}
	sql_cache('clear', 'board_config');
	$board_config['sitemap_enabled'] = $enabled;
	$notice = $lang['SiteMap_saved'];
}

$scheme = !empty($board_config['force_ssl']) ? 'https://' : phpbb_get_server_protocol();
$host_source = trim((string) $board_config['server_name']);
$host_source = preg_replace('#^https?://#i', '', $host_source);
$host_source = trim(explode('/', $host_source, 2)[0]);
$host_parts = @parse_url('http://' . $host_source);
$host = (is_array($host_parts) && !empty($host_parts['host'])) ? $host_parts['host'] : '';
$port = (is_array($host_parts) && isset($host_parts['port'])) ? intval($host_parts['port']) : intval($board_config['server_port']);
$port_suffix = ($port > 0 && !(($scheme == 'https://' && $port == 443) || ($scheme == 'http://' && $port == 80))) ? ':' . $port : '';
$script_path = '/' . trim((string) $board_config['script_path'], '/');
$script_path = ($script_path == '/') ? '' : $script_path;
$sitemap_url = $scheme . $host . $port_suffix . $script_path . '/sitemap.php';

include('./page_header_admin.' . $phpEx);
$template->set_filenames(array('body' => 'admin/sitemap_config_body.tpl'));
$template->assign_vars(array(
	'S_ACTION' => append_sid('admin_sitemap.' . $phpEx),
	'L_SITE_MAP_TITLE' => $lang['Site_Map_title'],
	'L_SITE_MAP_EXPLAIN' => $lang['Site_Map_explain'],
	'L_SITE_MAP_QUESTION' => $lang['Site_Map_question'],
	'L_SITE_MAP_YES' => $lang['Site_Map_yes'],
	'L_SITE_MAP_NO' => $lang['Site_Map_no'],
	'L_SITE_MAP_ADDRESS' => $lang['Site_Map_address'],
	'L_SITE_MAP_SAVE' => $lang['Site_Map_save'],
	'SID' => htmlspecialchars($userdata['session_id'], ENT_QUOTES, 'ISO-8859-2'),
	'SITEMAP_URL' => htmlspecialchars($sitemap_url, ENT_QUOTES, 'ISO-8859-2'),
	'ENABLED_YES' => $enabled ? ' checked="checked"' : '',
	'ENABLED_NO' => !$enabled ? ' checked="checked"' : ''
));
if ($notice !== '')
{
	$template->assign_block_vars('notice', array('NOTICE' => $notice));
}
$template->pparse('body');
include('./page_footer_admin.' . $phpEx);
?>
