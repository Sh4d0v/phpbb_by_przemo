<?php

if ( !defined('IN_PHPBB') )
{
	die('Hacking attempt');
}

$statistics_module = true;

$statistics->init_bars($bars);
if (!$statistics->result_cache_used)
{
	// Init Cache -- tells the Stats Mod that we want to use the result cache
	$result_cache->init_result_cache();
	$sql = "SELECT user_agent
		FROM " . POSTS_TABLE . "
		GROUP by poster_id, user_agent";

	if ( !($result = $db->sql_query($sql)) )
	{
		message_die(GENERAL_ERROR, 'Couldn\'t retrieve user data', '', __LINE__, get_module_fd_name(__FILE__), $sql);
	}

	$agents = $systems = $browsers = $systems_t = $browsers_t = array();
	$total_systems = $total_browsers = 0;
	$agent_icon_titles = array(
		'icon_windows_10_11.svg' => 'Windows 10 / 11',
		'icon_macos.svg' => 'macOS',
		'icon_chromeos.svg' => 'ChromeOS',
		'icon_ios.svg' => 'iOS / iPadOS',
		'icon_linux_fedora.svg' => 'Fedora Linux',
		'icon_linux_mint.svg' => 'Linux Mint',
		'icon_edge.svg' => 'Microsoft Edge',
		'icon_brave.svg' => 'Brave',
		'icon_safari.svg' => 'Safari',
		'icon_vivaldi.svg' => 'Vivaldi',
		'icon_samsunginternet.svg' => 'Samsung Internet',
		'icon_chromium.svg' => 'Chromium',
	);

	while( $row = $db->sql_fetchrow($result) )
	{
		if ( $row['user_agent'] )
		{
			$agent = @phpbb_safe_unserialize($row['user_agent']);
			if ( is_array($agent) )
			{
				$agent[0] = isset($agent[0]) ? preg_replace('/\.gif$/i', '.svg', $agent[0]) : 'icon_unknown.svg';
				$agent[1] = isset($agent[1]) ? preg_replace('/\.gif$/i', '.svg', $agent[1]) : 'icon_unknown.svg';
				if ( !strpos($agent[0], 'unknown') )
				{
					if ( @in_array($agent[0], $systems_t) )
					{
						$systems[$agent[0]] = $systems[$agent[0]] + 1;
					}
					else
					{
						$systems_t[] = $agent[0];
						$systems[$agent[0]] = 1;
					}
					$total_systems++;
				}
				if ( !strpos($agent[1], 'unknown') )
				{
					if ( @in_array($agent[1], $browsers_t) )
					{
						$browsers[$agent[1]] = $browsers[$agent[1]] + 1;
					}
					else
					{
						$browsers_t[] = $agent[1];
						$browsers[$agent[1]] = 1;
					}
					$total_browsers++;
				}
			}
		}
	}

	$i = 0;

	arsort($systems);
	reset($systems);
	arsort($browsers);
	reset($browsers);

	foreach($systems as $key => $val)
	{
		$class = ($i % 2) ? $theme['td_class2'] : $theme['td_class1'];

		$statistics->do_math(max($systems), $val, array_sum($systems));

		$title = isset($agent_icon_titles[$key]) ? $agent_icon_titles[$key] : ucwords(str_replace(array('icon_', '.gif', '.svg', '_'), array('', '', '', ' | '), $key));
		$template->assign_block_vars('s_loop', array(
			'CLASS' => $class,
			'SYSTEM' => $images['images'] . '/user_agent/' . $key . '" title="' . $title . '" alt="' . $title ,
			'VALUE' => $val,
			'BAR' => $statistics->bar_percent)
		);
		$i++;
		$result_cache->assign_template_block_vars('s_loop');
	}

	foreach($browsers as $key => $val)
	{
		$class = ($i % 2) ? $theme['td_class2'] : $theme['td_class1'];

		$statistics->do_math(max($browsers), $val, array_sum($browsers));

		$title = isset($agent_icon_titles[$key]) ? $agent_icon_titles[$key] : ucwords(str_replace(array('icon_', '.gif', '.svg', '_'), array('', '', '', ' | '), $key));
		if ( strpos($title, 'Ie"') === 0 ) $title = 'Internet Explorer';

		$template->assign_block_vars('b_loop', array(
			'CLASS' => $class,
			'BROWSER' => $images['images'] . '/user_agent/' . $key . '" title="' . $title . '" alt="' . $title ,
			'VALUE' => $val,
			'BAR' => $statistics->bar_percent)
		);
		$i++;
		$result_cache->assign_template_block_vars('b_loop');
	}
}
else
{
	for ($i = 0; $i < $result_cache->block_num_vars('s_loop'); $i++)
	{
		// Method 1: We are assigning the block variables from the result cache to the template. ;)
		$cached_system = $result_cache->get_block_array('s_loop', $i);
		if (isset($cached_system['SYSTEM']))
		{
			$cached_system['SYSTEM'] = str_replace('.gif"', '.svg"', $cached_system['SYSTEM']);
		}
		$template->assign_block_vars('s_loop', $cached_system);

	}
	for ($i = 0; $i < $result_cache->block_num_vars('b_loop'); $i++)
	{
		// Method 1: We are assigning the block variables from the result cache to the template. ;)
		$cached_browser = $result_cache->get_block_array('b_loop', $i);
		if (isset($cached_browser['BROWSER']))
		{
			$cached_browser['BROWSER'] = str_replace('.gif"', '.svg"', $cached_browser['BROWSER']);
		}
		$template->assign_block_vars('b_loop', $cached_browser);

	}

}
$template->assign_vars(array(
	'L_S_AGENT_TITLE' => $lang['Most_systems'],
	'L_B_AGENT_TITLE' => $lang['Most_browsers'])
);

?>
