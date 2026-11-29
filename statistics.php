<?php
/***************************************************************************
 *                      statistics.php
 *                      -------------------
 *   begin              : Sat, Aug 31, 2002
 *   copyright          : (C) 2002 Meik Sievertsen
 *   email              : acyd.burn@gmx.de
 *   modification       : (C) 2005 Przemo www.przemo.org/phpBB2/
 *   date modification  : ver. 1.12.3 2003/06/15 21:00
 *
 ***************************************************************************/

/***************************************************************************
 *   This program is free software; you can redistribute it and/or modify
 *   it under the terms of the GNU General Public License as published by
 *   the Free Software Foundation; either version 2 of the License, or
 *   (at your option) any later version.
 ***************************************************************************/

define('IN_PHPBB', true);
define('ATTACH', true);
$phpbb_root_path = './';
include($phpbb_root_path . 'extension.inc');
include($phpbb_root_path . 'common.'.$phpEx);

$stats_config = array();

$sql = 'SELECT *
FROM ' . STATS_CONFIG_TABLE;
	 
if ( !($result = $db->sql_query($sql)) )
{
	message_die(GENERAL_ERROR, 'Could not query statistics config table', '', __LINE__, __FILE__, $sql);
}

while ($row = $db->sql_fetchrow($result))
{
	$stats_config[$row['config_name']] = trim($row['config_value']);
}

include($phpbb_root_path . 'includes/functions_stats.' . $phpEx);
if (phpbb_stats_modules_path() === false)
{
	message_die(GENERAL_ERROR, 'Invalid statistics modules directory');
}
include($phpbb_root_path . 'includes/functions_module.' . $phpEx);

//
// Start session management
//
$userdata = session_pagestart($user_ip, PAGE_STATISTICS);
init_userprefs($userdata);
//
// End session management
//

if ( $board_config['login_require'] && !$userdata['session_logged_in'] || ( $board_config['crestrict'] && !$userdata['session_logged_in'] ) )
{
	$message = $lang['login_require'] . '<br /><br />' . sprintf($lang['login_require_register'], '<a href="' . append_sid("profile.$phpEx?mode=register") . '">', '</a>');
	message_die(GENERAL_MESSAGE, $message);
}

$language = $board_config['default_lang'];

if (!file_exists(@phpbb_realpath($phpbb_root_path . 'language/lang_' . $language . '/lang_statistics.' . $phpEx)))
{
	$language = 'english';
}

include($phpbb_root_path . 'language/lang_' . $language . '/lang_statistics.' . $phpEx);

$page_title = $lang['Statistics_title'];
$has_stats_dashboard = ($userdata['user_level'] == ADMIN || $userdata['user_level'] == MOD);
$template->assign_block_vars('switch_chartist_assets', array());
include('includes/page_header.'.$phpEx);

$template->set_filenames(array(
	'body' => 'statistics.tpl')
);

print '<table width="100%" cellspacing="1" cellpadding="3" border="0" align="center">
<tr>
<td align="left" valign="bottom">
<span class="nav"><a href="' . append_sid('index.'.$phpEx) . '" class="nav">' . sprintf($lang['Forum_Index'], $board_config['sitename']) . '</a></span>
</td>
</table>';

// Staff dashboard: aggregate activity into a compact, chart-friendly snapshot.
if ($has_stats_dashboard)
{
	$stats_period_options = array(
		'today' => $lang['Stats_period_today'],
		'7d' => $lang['Stats_period_7d'],
		'30d' => $lang['Stats_period_30d'],
		'1y' => $lang['Stats_period_1y']
	);
	$stats_period = isset($HTTP_GET_VARS['period']) && is_string($HTTP_GET_VARS['period']) ? $HTTP_GET_VARS['period'] : '30d';
	if (!isset($stats_period_options[$stats_period]))
	{
		$stats_period = '30d';
	}
	$stats_now = defined('CR_TIME') ? CR_TIME : time();
	if ($stats_period == 'today')
	{
		$stats_since = mktime(0, 0, 0, date('n', $stats_now), date('j', $stats_now), date('Y', $stats_now));
	}
	else if ($stats_period == '7d')
	{
		$stats_since = mktime(0, 0, 0, date('n', $stats_now), date('j', $stats_now) - 6, date('Y', $stats_now));
	}
	else if ($stats_period == '30d')
	{
		$stats_since = mktime(0, 0, 0, date('n', $stats_now), date('j', $stats_now) - 29, date('Y', $stats_now));
	}
	else
	{
		$stats_since = mktime(0, 0, 0, date('n', $stats_now) - 11, 1, date('Y', $stats_now));
	}
	$stats_period_text = $stats_period_options[$stats_period];
	$stats_period_options_html = '';
	foreach ($stats_period_options as $stats_period_key => $stats_period_label)
	{
		$stats_period_options_html .= '<option value="' . $stats_period_key . '"' . (($stats_period_key == $stats_period) ? ' selected="selected"' : '') . '>' . $stats_period_label . '</option>';
	}
	$stats_period_form = '<form action="' . append_sid('statistics.'.$phpEx) . '" method="get" class="forum-stats-period-form"><label class="visually-hidden" for="forum-stats-period">' . $lang['Stats_period_label'] . '</label><select id="forum-stats-period" class="form-select form-select-sm" name="period" onchange="this.form.submit()">' . $stats_period_options_html . '</select><button class="btn btn-primary btn-sm" type="submit">' . $lang['Stats_period_apply'] . '</button></form>';

	$stats_labels = array();
	$stats_periods = array();
	if ($stats_period == 'today')
	{
		$hour_count = intval(date('G', $stats_now)) + 1;
		for ($hour_index = 0; $hour_index < $hour_count; $hour_index++)
		{
			$hour_time = mktime($hour_index, 0, 0, date('n', $stats_now), date('j', $stats_now), date('Y', $stats_now));
			$stats_periods[date('Y-m-d-H', $hour_time)] = $hour_index;
			$stats_labels[] = date('H:00', $hour_time);
		}
		$stats_group_format = '%Y-%m-%d-%H';
	}
	else if ($stats_period == '7d' || $stats_period == '30d')
	{
		$day_count = ($stats_period == '7d') ? 7 : 30;
		for ($day_index = 0; $day_index < $day_count; $day_index++)
		{
			$day_time = mktime(12, 0, 0, date('n', $stats_now), date('j', $stats_now) - ($day_count - 1 - $day_index), date('Y', $stats_now));
			$stats_periods[date('Y-m-d', $day_time)] = $day_index;
			$stats_labels[] = date('d.m', $day_time);
		}
		$stats_group_format = '%Y-%m-%d';
	}
	else
	{
		for ($month_index = 0; $month_index < 12; $month_index++)
		{
			$month_time = mktime(12, 0, 0, date('n', $stats_now) - 11 + $month_index, 1, date('Y', $stats_now));
			$stats_periods[date('Y-m', $month_time)] = $month_index;
			$stats_labels[] = date('m/y', $month_time);
		}
		$stats_group_format = '%Y-%m';
	}

	$stats_bucket_count = count($stats_labels);
	$stats_series = array(
		'users' => array_fill(0, $stats_bucket_count, 0),
		'topics' => array_fill(0, $stats_bucket_count, 0),
		'posts' => array_fill(0, $stats_bucket_count, 0)
	);
	$stats_queries = array(
		'users' => 'SELECT DATE_FORMAT(FROM_UNIXTIME(user_regdate), \'' . $stats_group_format . '\') AS period, COUNT(*) AS total FROM ' . USERS_TABLE . ' WHERE user_id <> ' . ANONYMOUS . ' AND user_regdate >= ' . intval($stats_since) . ' AND user_regdate <= ' . intval($stats_now) . ' GROUP BY period',
		'topics' => 'SELECT DATE_FORMAT(FROM_UNIXTIME(topic_time), \'' . $stats_group_format . '\') AS period, COUNT(*) AS total FROM ' . TOPICS_TABLE . ' WHERE topic_time >= ' . intval($stats_since) . ' AND topic_time <= ' . intval($stats_now) . ' GROUP BY period',
		'posts' => 'SELECT DATE_FORMAT(FROM_UNIXTIME(post_time), \'' . $stats_group_format . '\') AS period, COUNT(*) AS total FROM ' . POSTS_TABLE . ' WHERE post_time >= ' . intval($stats_since) . ' AND post_time <= ' . intval($stats_now) . ' GROUP BY period'
	);
	foreach ($stats_queries as $series_name => $stats_sql)
	{
		if (!$stats_result = $db->sql_query($stats_sql))
		{
			message_die(GENERAL_ERROR, $lang['Stats_error_activity'], '', __LINE__, __FILE__, $stats_sql);
		}
		while ($stats_row = $db->sql_fetchrow($stats_result))
		{
			if (isset($stats_periods[$stats_row['period']]))
			{
				$stats_series[$series_name][$stats_periods[$stats_row['period']]] = intval($stats_row['total']);
			}
		}
	}

	$gender_counts = array(0, 0, 0);
	$gender_sql = 'SELECT user_gender, COUNT(*) AS total FROM ' . USERS_TABLE . ' WHERE user_id <> ' . ANONYMOUS . ' GROUP BY user_gender';
	if (!$gender_result = $db->sql_query($gender_sql))
	{
		message_die(GENERAL_ERROR, $lang['Stats_error_gender'], '', __LINE__, __FILE__, $gender_sql);
	}
	while ($gender_row = $db->sql_fetchrow($gender_result))
	{
		$gender_key = intval($gender_row['user_gender']);
		if (isset($gender_counts[$gender_key]))
		{
			$gender_counts[$gender_key] = intval($gender_row['total']);
		}
	}

	$summary_queries = array(
		'users' => 'SELECT COUNT(*) AS total FROM ' . USERS_TABLE . ' WHERE user_id <> ' . ANONYMOUS,
		'topics' => 'SELECT COUNT(*) AS total FROM ' . TOPICS_TABLE,
		'posts' => 'SELECT COUNT(*) AS total FROM ' . POSTS_TABLE,
		'active' => 'SELECT COUNT(*) AS total FROM ' . USERS_TABLE . ' WHERE user_id <> ' . ANONYMOUS . ' AND user_session_time >= ' . intval($stats_since) . ' AND user_session_time <= ' . intval($stats_now),
		'new_users' => 'SELECT COUNT(*) AS total FROM ' . USERS_TABLE . ' WHERE user_id <> ' . ANONYMOUS . ' AND user_regdate >= ' . intval($stats_since) . ' AND user_regdate <= ' . intval($stats_now),
		'new_topics' => 'SELECT COUNT(*) AS total FROM ' . TOPICS_TABLE . ' WHERE topic_time >= ' . intval($stats_since) . ' AND topic_time <= ' . intval($stats_now),
		'new_posts' => 'SELECT COUNT(*) AS total FROM ' . POSTS_TABLE . ' WHERE post_time >= ' . intval($stats_since) . ' AND post_time <= ' . intval($stats_now)
	);
	$stats_summary = array();
	foreach ($summary_queries as $summary_name => $summary_sql)
	{
		if (!$summary_result = $db->sql_query($summary_sql))
		{
			message_die(GENERAL_ERROR, $lang['Stats_error_summary'], '', __LINE__, __FILE__, $summary_sql);
		}
		$summary_row = $db->sql_fetchrow($summary_result);
		$stats_summary[$summary_name] = isset($summary_row['total']) ? intval($summary_row['total']) : 0;
	}

	$stats_chart_data = array(
		'labels' => $stats_labels,
		'series' => array($stats_series['users'], $stats_series['topics'], $stats_series['posts']),
		'gender' => array($gender_counts[1], $gender_counts[2], $gender_counts[0]),
		'label_step' => ($stats_period == 'today') ? 4 : (($stats_period == '30d') ? 5 : 1)
	);
	$stats_js_keys = array(
		'Stats_generic_data', 'Stats_generic_title', 'Stats_generic_number', 'Stats_generic_statistic',
		'Stats_month_activity_aria', 'Stats_comparison_chart_aria', 'Stats_no_data_to_display',
		'Stats_no_activity_period', 'Stats_no_data'
	);
	$stats_js_text = array();
	foreach ($stats_js_keys as $stats_js_key)
	{
		$stats_js_text[$stats_js_key] = html_entity_decode($lang[$stats_js_key], ENT_QUOTES, 'UTF-8');
	}
	print '<section class="forum-stats-dashboard" aria-labelledby="forum-stats-title">';
	print '<div class="forum-stats-heading"><div><h2 id="forum-stats-title">' . $lang['Stats_dashboard_title'] . '</h2><p>' . sprintf($lang['Stats_overview_summary'], $stats_period_text) . '</p></div>' . $stats_period_form . '</div>';
	print '<div class="forum-stats-kpis">';
	print '<article class="forum-stats-kpi"><span>' . $lang['Stats_new_users'] . '</span><strong>' . $stats_summary['new_users'] . '</strong><small>' . sprintf($lang['Stats_period_total'], $stats_period_text, $stats_summary['users']) . '</small></article>';
	print '<article class="forum-stats-kpi"><span>' . $lang['Stats_new_topics'] . '</span><strong>' . $stats_summary['new_topics'] . '</strong><small>' . sprintf($lang['Stats_period_total'], $stats_period_text, $stats_summary['topics']) . '</small></article>';
	print '<article class="forum-stats-kpi"><span>' . $lang['Stats_new_posts'] . '</span><strong>' . $stats_summary['new_posts'] . '</strong><small>' . sprintf($lang['Stats_period_total'], $stats_period_text, $stats_summary['posts']) . '</small></article>';
	print '<article class="forum-stats-kpi"><span>' . $lang['Stats_active_users'] . '</span><strong>' . $stats_summary['active'] . '</strong><small>' . sprintf($lang['Stats_active_period'], $stats_period_text) . '</small></article>';
	print '</div>';
	print '<div class="forum-stats-charts"><article class="forum-stats-chart-card forum-stats-trend-card"><h3>' . $lang['Stats_activity_period_title'] . '</h3><p>' . $lang['Stats_activity_period_desc'] . '</p><div id="forum-stats-trend" class="ct-chart" role="img" aria-label="' . $lang['Stats_activity_chart_aria'] . '"></div><div class="forum-stats-legend"><span><i class="forum-stats-dot users"></i>' . $lang['Stats_series_new_users'] . '</span><span><i class="forum-stats-dot topics"></i>' . $lang['Stats_series_new_topics'] . '</span><span><i class="forum-stats-dot posts"></i>' . $lang['Stats_series_new_posts'] . '</span></div></article>';
	print '<article class="forum-stats-chart-card forum-stats-gender-card"><h3>' . $lang['Stats_gender_profile_title'] . '</h3><p>' . $lang['Stats_gender_profile_desc'] . '</p><div id="forum-stats-gender" class="ct-chart" role="img" aria-label="' . $lang['Stats_gender_chart_aria'] . '"></div><div class="forum-stats-legend forum-stats-gender-legend"><span data-gender-index="0"><i class="forum-stats-dot male"></i>' . $lang['Stats_gender_male'] . '</span><span data-gender-index="1"><i class="forum-stats-dot female"></i>' . $lang['Stats_gender_female'] . '</span><span data-gender-index="2"><i class="forum-stats-dot unspecified"></i>' . $lang['Stats_gender_unspecified'] . '</span></div></article></div>';
	print '<script>window.ForumStatsData=' . json_encode($stats_chart_data) . ';window.ForumStatsText=' . json_encode($stats_js_text) . ';</script></section>';
}

$stat_module_rows = get_module_list_from_db();
$stat_module_data = get_module_data_from_db();
$return_limit = $stats_config['return_limit'];

foreach ($stat_module_rows as $module_id => $module_name)
{
	$module_name = trim($module_name);

	if (module_auth_check($stat_module_data[$module_id], $userdata))
	{
		print '<a name="' . $module_id . '"></a>';

		$modules_dir = trim($stat_module_data[$module_id]['name']);

		$module_info = generate_module_info($stat_module_data[$module_id]);
		$mod_lang = 'module_language_parse';
				
		$language = $board_config['default_lang'];

		if (!file_exists(@phpbb_realpath($phpbb_root_path . 'language/lang_' . $language . '/lang_statistics.' . $phpEx)))
		{
			$language = 'english';
		}
		include($phpbb_root_path . 'language/lang_' . $language . '/lang_statistics.' . $phpEx);
		include($phpbb_root_path . 'language/lang_' . $board_config['default_lang'] . '/lang_admin.' . $phpEx);

		$language = $board_config['default_lang'];

		if (!file_exists(@phpbb_realpath($phpbb_root_path . $stats_config['modules_dir'] . '/' . $module_name . '/lang_' . $language . '/lang.' . $phpEx)))
		{
			$language = 'english';
		}
		include($phpbb_root_path . $stats_config['modules_dir'] . '/' . $module_name . '/lang_' . $language . '/lang.' . $phpEx);
		$reload = FALSE;
		// Demographic and user-agent aggregates are expected to reflect new
		// profile edits and recent posts; do not serve an old cached snapshot.
		$refresh_live_module = in_array($module_name, array('users_gender', 'user_agent'));

		if (!$refresh_live_module && ((trim($stat_module_data[$module_id]['module_db_cache']) != '') || (trim($stat_module_data[$module_id]['module_result_cache']) != '')))
		{
			if ( (($stat_module_data[$module_id]['module_cache_time'] + ($stat_module_data[$module_id]['update_time'] * 3600)) > CR_TIME) && $stat_module_data[$module_id]['module_cache_time'] != 0 )
			{
				if (trim($stat_module_data[$module_id]['module_db_cache']) != '')
				{
					$statistics->db_cache_used = TRUE;
					$stat_db->begin_cached_query(TRUE, trim($stat_module_data[$module_id]['module_db_cache']));
				}

				if (trim($stat_module_data[$module_id]['module_result_cache']) != '')
				{
					$statistics->result_cache_used = TRUE;
					$result_cache->begin_cached_results(TRUE, trim($stat_module_data[$module_id]['module_result_cache']));
				}

				include($phpbb_root_path . $stats_config['modules_dir'] . '/' . $module_name . '/module.'.$phpEx);

				if (trim($stat_module_data[$module_id]['module_db_cache']) != '')
				{
					$stat_db->end_cached_query($module_id);
				}
				if (trim($stat_module_data[$module_id]['module_result_cache']) != '')
				{
					$result_cache->end_cached_query($module_id);
				}
			}
			else
			{
				$reload = TRUE;
			}
		}
		else
		{
			$reload = TRUE;
		}

		if ($reload)
		{
			$statistics->result_cache_used = FALSE;
			$statistics->db_cache_used = FALSE;

			$stat_db->begin_cached_query();
			$result_cache->begin_cached_results();
			include($phpbb_root_path . $stats_config['modules_dir'] . '/' . $module_name . '/module.'.$phpEx);
			$stat_db->end_cached_query($module_id);
			$result_cache->end_cached_query($module_id);
		}
				
		$template->set_filenames(array(
			'module_tpl_' . $module_id => './../../' . $phpbb_root_path . $stats_config['modules_dir'] . '/' . $module_info['dname'] . '/module.tpl')
		);
	
		print '<section class="forum-stats-module">';
		$template->pparse('module_tpl_' . $module_id);
		print '</section><br />';
	}
}
	
$sql = "UPDATE " . STATS_CONFIG_TABLE . "
SET config_value = " . (intval($stats_config['page_views']) + 1) . "
WHERE (config_name = 'page_views')";

if (!$db->sql_query($sql))
{
	message_die(GENERAL_ERROR, 'Unable to Update View Counter', '', __LINE__, __FILE__, $sql);
}

$template->assign_vars(array(
	'VIEWED_INFO' => sprintf($lang['Viewed_info'], $stats_config['page_views']))
);
	
$template->assign_block_vars('main_bottom',array());

$template->pparse('body');

include('includes/page_tail.'.$phpEx);

?>
