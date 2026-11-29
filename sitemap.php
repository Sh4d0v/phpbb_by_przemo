<?php
define('IN_PHPBB', true);
$phpbb_root_path = './';
include($phpbb_root_path . 'extension.inc');
include($phpbb_root_path . 'common.' . $phpEx);

if (empty($board_config['sitemap_enabled']))
{
	header('HTTP/1.1 404 Not Found');
	header('Content-Type: text/plain; charset=UTF-8');
	exit('Sitemap is disabled.');
}

$scheme = !empty($board_config['force_ssl']) ? 'https://' : phpbb_get_server_protocol();
$host_source = trim((string) $board_config['server_name']);
$host_source = preg_replace('#^https?://#i', '', $host_source);
$host_source = trim(explode('/', $host_source, 2)[0]);
$host_parts = @parse_url('http://' . $host_source);
$host = (is_array($host_parts) && !empty($host_parts['host'])) ? $host_parts['host'] : '';
$port = (is_array($host_parts) && isset($host_parts['port'])) ? intval($host_parts['port']) : intval($board_config['server_port']);
if ($host === '')
{
	header('HTTP/1.1 503 Service Unavailable');
	exit('Forum host is not configured.');
}
$port_suffix = ($port > 0 && !(($scheme == 'https://' && $port == 443) || ($scheme == 'http://' && $port == 80))) ? ':' . $port : '';
$script_path = '/' . trim((string) $board_config['script_path'], '/');
$script_path = ($script_path == '/') ? '' : $script_path;
$base_url = $scheme . $host . $port_suffix . $script_path . '/';

$urls = array();
if (empty($board_config['login_require']))
{
	$sql = "SELECT forum_id FROM " . FORUMS_TABLE . "
		WHERE auth_view = " . AUTH_ALL . " AND auth_read = " . AUTH_ALL . "
			AND (password IS NULL OR password = '') AND (forum_link IS NULL OR forum_link = '')
		ORDER BY forum_id ASC LIMIT 49999";
	if (!($result = $db->sql_query($sql)))
	{
		header('HTTP/1.1 503 Service Unavailable');
		header('Content-Type: text/plain; charset=UTF-8');
		exit('Could not read public forums.');
	}
	$public_forums = array();
	while ($row = $db->sql_fetchrow($result))
	{
		$public_forums[] = intval($row['forum_id']);
	}
	$db->sql_freeresult($result);

	$home_url = $base_url . 'index.' . $phpEx;
	$urls[] = array($home_url, 0);
	foreach ($public_forums as $forum_id)
	{
		$urls[] = array($base_url . 'viewforum.' . $phpEx . '?f=' . $forum_id, 0);
	}

	$topic_limit = max(0, 50000 - count($urls));
	if ($topic_limit > 0)
	{
		$sql = "SELECT t.topic_id, t.topic_time FROM " . TOPICS_TABLE . " t, " . FORUMS_TABLE . " f
			WHERE f.forum_id = t.forum_id AND f.auth_view = " . AUTH_ALL . " AND f.auth_read = " . AUTH_ALL . "
				AND (f.password IS NULL OR f.password = '')
				AND (f.forum_link IS NULL OR f.forum_link = '') AND t.topic_moved_id = 0 AND t.topic_accept = 1
				AND (t.topic_expire = 0 OR t.topic_expire > " . CR_TIME . ")
			ORDER BY t.topic_time DESC LIMIT " . $topic_limit;
		if (!($result = $db->sql_query($sql)))
		{
			header('HTTP/1.1 503 Service Unavailable');
			header('Content-Type: text/plain; charset=UTF-8');
			exit('Could not read public topics.');
		}
		while ($row = $db->sql_fetchrow($result))
		{
			$urls[] = array($base_url . 'viewtopic.' . $phpEx . '?t=' . intval($row['topic_id']), intval($row['topic_time']));
		}
		$db->sql_freeresult($result);
	}
}

header('Content-Type: application/xml; charset=UTF-8');
header('X-Robots-Tag: noindex');
header('Cache-Control: public, max-age=3600');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $entry)
{
	echo '<url><loc>' . htmlspecialchars($entry[0], ENT_XML1, 'UTF-8') . '</loc>';
	if ($entry[1] > 0)
	{
		echo '<lastmod>' . gmdate('Y-m-d', $entry[1]) . '</lastmod>';
	}
	echo '</url>' . "\n";
}
echo '</urlset>';
?>
