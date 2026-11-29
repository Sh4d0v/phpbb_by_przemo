<?php
define('IN_PHPBB', true);
$phpbb_root_path = './';
include($phpbb_root_path . 'extension.inc');
include($phpbb_root_path . 'common.' . $phpEx);

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, private');

$userdata = session_pagestart($user_ip, PAGE_POSTING);
init_userprefs($userdata);
if (empty($userdata['session_logged_in']) || intval($userdata['user_id']) <= 0)
{
    header('HTTP/1.1 403 Forbidden');
    echo '[]';
    exit;
}

$query = (isset($HTTP_GET_VARS['q']) && is_string($HTTP_GET_VARS['q'])) ? trim(stripslashes($HTTP_GET_VARS['q'])) : '';
if ($query !== '' && function_exists('iconv'))
{
    $latin2_query = @iconv('UTF-8', 'ISO-8859-2//TRANSLIT', $query);
    if ($latin2_query !== false)
    {
        $query = $latin2_query;
    }
}
$query = str_replace(chr(160), ' ', $query);
if (strlen($query) < 1 || strlen($query) > 25 || preg_match('/[\x00-\x1F]/', $query))
{
    echo '[]';
    exit;
}

$like_prefix = str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), $query);
$like_prefix = $db->sql_escape($like_prefix);
$sql = "SELECT user_id, username
    FROM " . USERS_TABLE . "
    WHERE user_active = 1 AND user_allow_pm = 1
        AND user_id <> " . ANONYMOUS . "
        AND username LIKE '$like_prefix%'
    ORDER BY username ASC
    LIMIT 8";
$result = $db->sql_query($sql);
$users = array();
if ($result)
{
    while ($row = $db->sql_fetchrow($result))
    {
        $name = (string) $row['username'];
        $utf8_name = @iconv('ISO-8859-2', 'UTF-8//IGNORE', $name);
        if ($utf8_name === false)
        {
            continue;
        }
        $users[] = array('name' => $utf8_name);
    }
    $db->sql_freeresult($result);
}

$json = json_encode($users);
echo ($json === false) ? '[]' : $json;
?>
