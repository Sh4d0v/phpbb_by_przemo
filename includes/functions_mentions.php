<?php
if ( !defined('IN_PHPBB') )
{
    die('Hacking attempt');
}

function forum_mention_fold($value)
{
    $value = str_replace(chr(160), ' ', trim((string) $value));
    $utf8_value = @iconv('ISO-8859-2', 'UTF-8//IGNORE', $value);
    if ($utf8_value !== false && function_exists('mb_strtolower'))
    {
        return mb_strtolower($utf8_value, 'UTF-8');
    }
    static $latin2_case = null;
    if ($latin2_case === null)
    {
        $upper = array(0xA1, 0xC6, 0xCA, 0xA3, 0xD1, 0xD3, 0xA6, 0xAC, 0xAF);
        $lower = array(0xB1, 0xE6, 0xEA, 0xB3, 0xF1, 0xF3, 0xB6, 0xBC, 0xBF);
        $latin2_case = array();
        foreach ($upper as $index => $code)
        {
            $latin2_case[chr($code)] = chr($lower[$index]);
        }
    }
    return strtolower(strtr($value, $latin2_case));
}

function send_post_mention_notifications($message, $post_id, $topic_id, $author_id, $post_approved)
{
    global $db, $userdata, $lang, $phpEx;

    if (!$post_approved || intval($author_id) <= 0 || intval($post_id) <= 0 || intval($topic_id) <= 0 || !is_string($message) || strpos($message, '@') === false)
    {
        return;
    }

    // Mentions quoted from another post or hidden in code should not create notifications.
    // Quote tags can contain an author attribute, for example [quote="admin"].
    $message = preg_replace('#\[(quote|code|hide)\b[^\]]*\].*?\[/\1(?:\s*:[^\]]*)?\]#is', ' ', $message);
    if (!preg_match_all('/(^|[^A-Za-z0-9_\x80-\xFF])@/i', $message, $matches, PREG_OFFSET_CAPTURE))
    {
        return;
    }

    $author_id = intval($author_id);
    $post_id = intval($post_id);
    $topic_id = intval($topic_id);
    $sql = "SELECT topic_title FROM " . TOPICS_TABLE . " WHERE topic_id = $topic_id LIMIT 1";
    if ($result = $db->sql_query($sql))
    {
        $topic_row = $db->sql_fetchrow($result);
        $db->sql_freeresult($result);
        if ($topic_row && function_exists('unprepare_message'))
        {
            $topic_title = unprepare_message($topic_row['topic_title']);
        }
    }
    $topic_title = isset($topic_title) ? $topic_title : '';
    $sent_to = array();
    $lookups = 0;
    foreach ($matches[0] as $match)
    {
        // Keep a single post from generating an unbounded number of system PMs.
        if (count($sent_to) >= 20)
        {
            break;
        }

        $at_offset = $match[1] + strlen($match[0]) - 1;
        // Keep one byte beyond the maximum username length so a longer word
        // cannot accidentally match a 25-byte username prefix.
        $mention_text = substr($message, $at_offset + 1, 26);
        $mention_text = str_replace(chr(160), ' ', $mention_text);
        if ($mention_text === '' || preg_match('/^[\s\xA0]/', $mention_text))
        {
            continue;
        }

        // Only query complete username candidates ending at a separator.
        // This avoids wildcard scans and still supports usernames containing spaces.
        $candidate_names = array();
        $mention_length = strlen($mention_text);
        for ($name_length = 1; $name_length <= min(25, $mention_length); $name_length++)
        {
            $after_name = substr($mention_text, $name_length, 1);
            if ($after_name === '' || preg_match('/^[\s.,;:!?()\[\]{}<>\xA0]$/', $after_name))
            {
                $candidate_name = substr($mention_text, 0, $name_length);
                if ($candidate_name !== '' && trim($candidate_name) === $candidate_name)
                {
                    $candidate_names[$candidate_name] = true;
                }
            }
        }
        if (!$candidate_names)
        {
            continue;
        }
        if ($lookups >= 50)
        {
            break;
        }
        $lookups++;

        $escaped_names = array();
        foreach (array_keys($candidate_names) as $candidate_name)
        {
            $escaped_names[] = "'" . $db->sql_escape($candidate_name) . "'";
        }
        $sql = "SELECT user_id, username
            FROM " . USERS_TABLE . "
            WHERE user_active = 1 AND user_allow_pm = 1
                AND user_id NOT IN (" . ANONYMOUS . ", $author_id)
                AND username IN (" . implode(', ', $escaped_names) . ")
            ORDER BY LENGTH(username) DESC
            LIMIT 25";
        if (!($result = $db->sql_query($sql)))
        {
            continue;
        }

        while ($row = $db->sql_fetchrow($result))
        {
            $candidate = (string) $row['username'];
            $candidate_length = strlen($candidate);
            if ($candidate_length < 1 || $candidate_length > 25 || strlen($mention_text) < $candidate_length)
            {
                continue;
            }
            $candidate_text = substr($mention_text, 0, $candidate_length);
            if (forum_mention_fold($candidate_text) !== forum_mention_fold($candidate))
            {
                continue;
            }
            $after_name = substr($mention_text, $candidate_length, 1);
            if ($after_name !== '' && !preg_match('/^[\s.,;:!?()\[\]{}<>\xA0]$/', $after_name))
            {
                continue;
            }

            $mentioned_id = intval($row['user_id']);
            if (isset($sent_to[$mentioned_id]))
            {
                break;
            }
            $sent_to[$mentioned_id] = true;
            $subject = $lang['Mention_PM_Subject'];
            $body_template = $lang['Mention_PM_Body'];
            $post_url = 'viewtopic.' . $phpEx . '?p=' . $post_id . '#' . $post_id;
            $body = sprintf($body_template, $userdata['username'], $topic_title, $post_url);
            send_forum_pm($mentioned_id, $subject, $body, ANONYMOUS);
            break;
        }
        $db->sql_freeresult($result);
    }
}
?>
