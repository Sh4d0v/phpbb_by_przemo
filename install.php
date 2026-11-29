<?php
/***************************************************************************
 *                                install.php
 *                            -------------------
 *   begin                : Tuesday, Sept 11, 2001
 *   copyright            : (C) 2001 The phpBB Group
 *   email                : support@phpbb.com
 *
 *   $Id: install.php,v 1.6.2.13 2005/03/15 18:33:16 acydburn Exp $
 *
 ***************************************************************************/

/***************************************************************************
 *
 *   This program is free software; you can redistribute it and/or modify
 *   it under the terms of the GNU General Public License as published by
 *   the Free Software Foundation; either version 2 of the License, or
 *   (at your option) any later version.
 *
 ***************************************************************************/

header('Content-type: text/html; charset=iso-8859-2');
require_once(dirname(__FILE__) . '/includes/legacy_compat.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
	ini_set('session.use_strict_mode', '1');
	ini_set('session.cookie_httponly', '1');
	ini_set('session.cookie_samesite', 'Lax');
	ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') ? '1' : '0');
	session_start();
}
if (empty($_SESSION['install_csrf_token'])) {
	$install_token_bytes = false;
	try
	{
		if (function_exists('random_bytes'))
		{
			$install_token_bytes = random_bytes(32);
		}
		else if (function_exists('openssl_random_pseudo_bytes'))
		{
			$install_token_bytes = openssl_random_pseudo_bytes(32, $install_token_secure);
			if (empty($install_token_secure))
			{
				$install_token_bytes = false;
			}
		}
	}
	catch (Throwable $exception)
	{
		$install_token_bytes = false;
	}
	if (!is_string($install_token_bytes) || strlen($install_token_bytes) !== 32)
	{
		http_response_code(500);
		exit('This PHP installation cannot create secure installer form tokens. Enable random_bytes() or OpenSSL and reload this page.');
	}
	$_SESSION['install_csrf_token'] = bin2hex($install_token_bytes);
}
if (strtoupper($_SERVER['REQUEST_METHOD']) === 'POST' &&
	(!isset($_POST['install_csrf_token']) || !is_scalar($_POST['install_csrf_token']) || !function_exists('hash_equals') || !hash_equals($_SESSION['install_csrf_token'], (string) $_POST['install_csrf_token']))) {
	http_response_code(403);
	exit('Invalid installer request. Reload the installer and try again.');
}
 @set_time_limit(0);
// ---------
// FUNCTIONS
//
function installer_escape($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'ISO-8859-2');
}

function installer_post_value($name, $default = '')
{
	global $HTTP_POST_VARS;
	return (isset($HTTP_POST_VARS[$name]) && is_scalar($HTTP_POST_VARS[$name])) ? (string) $HTTP_POST_VARS[$name] : (string) $default;
}

function installer_valid_server_name($server_name)
{
	$server_name = trim((string) $server_name);
	if (preg_match('/^[A-Za-z0-9.-]{1,253}$/D', $server_name))
	{
		return true;
	}
	if (strlen($server_name) > 2 && $server_name[0] === '[' && substr($server_name, -1) === ']')
	{
		$server_name = substr($server_name, 1, -1);
	}
	return (filter_var($server_name, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false);
}

function installer_text($polish, $english)
{
	global $language;
	$text = ($language == 'polish') ? $polish : $english;
	$text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	if ($language != 'polish')
	{
		return $text;
	}
	return preg_replace_callback('/[^\x00-\x7F]+/u', function ($match)
	{
		$characters = preg_split('//u', $match[0], -1, PREG_SPLIT_NO_EMPTY);
		$entities = '';
		foreach ($characters as $character)
		{
			$bytes = array_values(unpack('C*', $character));
			$first = $bytes[0];
			if ($first < 0x80)
			{
				$codepoint = $first;
			}
			else if ($first < 0xE0)
			{
				$codepoint = (($first & 0x1F) << 6) | ($bytes[1] & 0x3F);
			}
			else if ($first < 0xF0)
			{
				$codepoint = (($first & 0x0F) << 12) | (($bytes[1] & 0x3F) << 6) | ($bytes[2] & 0x3F);
			}
			else
			{
				$codepoint = (($first & 0x07) << 18) | (($bytes[1] & 0x3F) << 12) | (($bytes[2] & 0x3F) << 6) | ($bytes[3] & 0x3F);
			}
			$entities .= '&#' . $codepoint . ';';
		}
		return $entities;
	}, $text);
}

function installer_valid_timezone($timezone)
{
	global $lang;
	if (!is_scalar($timezone) || !is_numeric($timezone) || !isset($lang['tz']) || !is_array($lang['tz']))
	{
		return false;
	}
	foreach ($lang['tz'] as $offset => $label)
	{
		if ((float) $timezone == (float) $offset)
		{
			return true;
		}
	}
	return false;
}

function installer_timezone_select($selected)
{
	global $lang;
	$select = '<select name="board_timezone" class="post" required>';
	if (isset($lang['tz']) && is_array($lang['tz']))
	{
		foreach ($lang['tz'] as $offset => $label)
		{
			$selected_attribute = (is_numeric($selected) && (float) $selected == (float) $offset) ? ' selected="selected"' : '';
			$select .= '<option value="' . installer_escape($offset) . '"' . $selected_attribute . '>' . $label . '</option>';
		}
	}
	return $select . '</select>';
}

function installer_render_preflight()
{
	global $phpbb_root_path, $phpEx;

	$checks = array();
	$php_ok = PHP_VERSION_ID >= 80500;
	$checks[] = array(
		$php_ok ? 'ok' : 'warn',
		'PHP ' . PHP_VERSION,
		$php_ok ? installer_text('Wersja zgodna z zaleceniami wydania.', 'This PHP version matches the release recommendation.') : installer_text('Forum jest przygotowane i sprawdzane dla PHP 8.5.x. Sprawdź zgodność hostingu przed instalacją.', 'This release is documented and checked for PHP 8.5.x. Confirm hosting compatibility before installation.')
	);
	$mysqli_ok = extension_loaded('mysqli') && function_exists('mysqli_real_connect');
	$checks[] = array(
		$mysqli_ok ? 'ok' : 'error',
		'MySQLi',
		$mysqli_ok ? installer_text('Rozszerzenie jest dostępne.', 'The extension is available.') : installer_text('Brakuje rozszerzenia mysqli. Włącz je w konfiguracji PHP.', 'The mysqli extension is missing. Enable it in the PHP configuration.')
	);
	$random_ok = (function_exists('random_bytes') || function_exists('openssl_random_pseudo_bytes')) && function_exists('hash_equals');
	$checks[] = array(
		$random_ok ? 'ok' : 'error',
		installer_text('Bezpieczne tokeny formularza', 'Secure form tokens'),
		$random_ok ? installer_text('Dostępne są wymagane funkcje kryptograficzne.', 'Required cryptographic functions are available.') : installer_text('Serwer PHP nie udostępnia random_bytes() lub hash_equals().', 'The PHP runtime does not provide random_bytes() or hash_equals().')
	);
	$schema_files = array('db/schemas/mysql_schema.sql', 'db/schemas/mysql_basic.sql', 'includes/sql_parse.' . $phpEx);
	$schema_ok = true;
	foreach ($schema_files as $schema_file)
	{
		if (!is_readable($phpbb_root_path . $schema_file))
		{
			$schema_ok = false;
		}
	}
	$checks[] = array(
		$schema_ok ? 'ok' : 'error',
		installer_text('Pliki instalacyjne', 'Installer files'),
		$schema_ok ? installer_text('Schemat bazy i parser SQL są dostępne.', 'Database schema and SQL parser are available.') : installer_text('Brakuje pliku schematu lub parsera SQL.', 'A database schema or SQL parser file is missing.')
	);
	$config_path = $phpbb_root_path . 'config.' . $phpEx;
	$config_ok = file_exists($config_path) ? is_writable($config_path) : is_writable($phpbb_root_path);
	$checks[] = array(
		$config_ok ? 'ok' : 'warn',
		installer_text('Zapis config.php', 'Writing config.php'),
		$config_ok ? installer_text('Instalator powinien zapisać konfigurację automatycznie.', 'The installer should be able to write the configuration automatically.') : installer_text('Katalog forum nie pozwala zapisać config.php. Instalator pokaże plik do pobrania i instrukcję ręcznego zapisu.', 'The forum directory is not writable. The installer will offer the configuration file for manual saving.')
	);
	$upload_dirs = array('files', 'files/tmp', 'files/thumbs', 'images/avatars', 'images/avatars/tmp', 'images/avatars/upload', 'images/avatars/upload/tmp', 'images/photos/tmp', 'images/signatures', 'images/signatures/tmp', 'cache');
	$writable_dirs = array();
	foreach ($upload_dirs as $directory)
	{
		if (!is_dir($phpbb_root_path . $directory) || !is_writable($phpbb_root_path . $directory))
		{
			$writable_dirs[] = '/' . $directory . '/';
		}
	}
	$checks[] = array(
		count($writable_dirs) ? 'warn' : 'ok',
		installer_text('Katalogi danych', 'Data directories'),
		count($writable_dirs) ? installer_text('Po instalacji wymagają uprawnień zapisu: ', 'Write permissions will be needed after installation: ') . installer_escape(implode(', ', $writable_dirs)) : installer_text('Wymagane katalogi są zapisywalne.', 'The required directories are writable.')
	);

	echo '<section class="preflight"><div class="section-heading"><span class="step-index">1</span><div><h2>' . installer_text('Kontrola środowiska', 'Environment check') . '</h2><p>' . installer_text('Sprawdź wymagania zanim utworzysz bazę forum.', 'Review the requirements before creating the forum database.') . '</p></div></div><div class="check-grid">';
	foreach ($checks as $check)
	{
		$label = ($check[0] == 'ok') ? installer_text('Gotowe', 'Ready') : (($check[0] == 'error') ? installer_text('Wymaga poprawy', 'Action required') : installer_text('Uwaga', 'Notice'));
		echo '<div class="check-item check-' . $check[0] . '"><span class="check-mark" aria-hidden="true">' . (($check[0] == 'ok') ? '&#10003;' : (($check[0] == 'error') ? '!' : '&#8226;')) . '</span><div><strong>' . $check[1] . '</strong><span class="check-state">' . $label . '</span><p>' . $check[2] . '</p></div></div>';
	}
	echo '</div></section>';
	return $mysqli_ok && $random_ok && $schema_ok;
}

function installer_test_database($host, $user, $password, $database)
{
	if (!extension_loaded('mysqli') || !function_exists('mysqli_init'))
	{
		return array(false, installer_text('Rozszerzenie mysqli nie jest dostępne.', 'The mysqli extension is not available.'));
	}
	$connection = @mysqli_init();
	if (!$connection)
	{
		return array(false, installer_text('Nie udało się przygotować połączenia MySQLi.', 'Could not initialize a MySQLi connection.'));
	}
	if (defined('MYSQLI_OPT_CONNECT_TIMEOUT'))
	{
		@mysqli_options($connection, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
	}
	try
	{
		$connected = @mysqli_real_connect($connection, $host, $user, $password, $database);
	}
	catch (Throwable $exception)
	{
		$connected = false;
	}
	if (!$connected)
	{
		$message = isset($connection->connect_error) ? $connection->connect_error : '';
		@mysqli_close($connection);
		return array(false, installer_text('Nie udało się połączyć z bazą. Sprawdź host, nazwę bazy, użytkownika, hasło i uprawnienia.', 'Could not connect to the database. Check the host, database name, username, password, and permissions.') . ($message ? ' (' . installer_escape($message) . ')' : ''));
	}
	$server_info = mysqli_get_server_info($connection);
	@mysqli_close($connection);
	return array(true, installer_text('Połączenie działa. Wykryty serwer: ', 'Connection successful. Detected server: ') . installer_escape($server_info) . '.');
}

function installer_verify_database($host, $user, $password, $database, $prefix)
{
	if (!preg_match('/^[A-Za-z0-9_]{0,32}$/D', (string) $prefix))
	{
		return array(false, installer_text('Prefiks tabel w config.php ma nieprawidłowy format.', 'The table prefix in config.php has an invalid format.'));
	}
	if (!extension_loaded('mysqli') || !function_exists('mysqli_init'))
	{
		return array(false, installer_text('Rozszerzenie mysqli nie jest dostępne.', 'The mysqli extension is not available.'));
	}
	$connection = @mysqli_init();
	if (!$connection)
	{
		return array(false, installer_text('Nie udało się przygotować połączenia z bazą.', 'Could not initialize a database connection.'));
	}
	if (defined('MYSQLI_OPT_CONNECT_TIMEOUT'))
	{
		@mysqli_options($connection, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
	}
	try
	{
		$connected = @mysqli_real_connect($connection, $host, $user, $password, $database);
	}
	catch (Throwable $exception)
	{
		$connected = false;
	}
	if (!$connected)
	{
		$message = isset($connection->connect_error) ? $connection->connect_error : '';
		@mysqli_close($connection);
		return array(false, installer_text('config.php nie łączy się z bazą. Sprawdź jego dane i spróbuj ponownie.', 'config.php could not connect to the database. Check its settings and try again.') . ($message ? ' (' . installer_escape($message) . ')' : ''));
	}
	$table = $prefix . 'config';
	$query = @mysqli_query($connection, "SELECT config_value FROM `" . $table . "` WHERE config_name = 'version' LIMIT 1");
	if (!$query)
	{
		@mysqli_close($connection);
		return array(false, installer_text('Połączenie działa, ale nie znaleziono tabeli konfiguracji forum. Sprawdź prefiks w config.php.', 'The connection works, but the forum configuration table was not found. Check the prefix in config.php.'));
	}
	$row = mysqli_fetch_assoc($query);
	@mysqli_free_result($query);
	@mysqli_close($connection);
	if (!$row || !isset($row['config_value']) || $row['config_value'] != '1.13.1')
	{
		return array(false, installer_text('Baza odpowiada, ale nie potwierdza wersji 1.13.1. Instalator pozostaje dostępny.', 'The database responded, but did not confirm version 1.13.1. The installer remains available.'));
	}
	return array(true, installer_text('Połączenie i wersja bazy 1.13.1 zostały potwierdzone.', 'The database connection and version 1.13.1 were verified.'));
}

function installer_show_completion($verification_message)
{
	global $lang, $phpEx, $install_step;
	$install_step = 'complete';
	$installer_removed = is_file(__FILE__) && @unlink(__FILE__);
	page_header(installer_text('Instalacja zakończona', 'Installation complete'), false, false);
	echo '<section class="installer-complete"><h2>' . installer_text('Forum jest gotowe do pracy', 'Your forum is ready') . '</h2><p>' . $verification_message . '</p>';
	if ($installer_removed)
	{
		echo '<p><strong>' . installer_text('Plik install.php został usunięty.', 'The install.php file was removed.') . '</strong></p>';
	}
	else
	{
		echo '<div class="installer-alert notice"><strong>' . installer_text('Usuń install.php ręcznie przed rozpoczęciem korzystania z forum.', 'Delete install.php manually before using the forum.') . '</strong><br>' . installer_text('Serwer nie pozwolił instalatorowi usunąć samego siebie.', 'The server did not allow the installer to remove itself.') . '</div>';
	}
	echo '<div class="installer-links"><a class="installer-link-button" href="login.' . installer_escape($phpEx) . '?redirect=admin/index.' . installer_escape($phpEx) . '">' . installer_text('Zaloguj się do Panelu Administracyjnego', 'Sign in to the Administration Panel') . '</a><a class="installer-link-button installer-link-secondary" href="index.' . installer_escape($phpEx) . '">' . installer_text('Otwórz forum', 'Open the forum') . '</a></div></section>';
	page_footer(false);
}

function installer_show_manual_config($config_data, $phpEx)
{
	page_header(installer_text('Zapisz konfigurację forum', 'Save the forum configuration'), false, false);
	echo '<section class="installer-checklist"><h2>' . installer_text('Konfiguracja wymaga ręcznego zapisania', 'The configuration must be saved manually') . '</h2><p>' . installer_text('Serwer nie pozwala zapisać pliku config.php w katalogu forum. Pobierz plik, umieść go obok index.php, a następnie wróć tutaj i sprawdź instalację.', 'The server cannot write config.php in the forum directory. Download it, place it beside index.php, then return here and verify the installation.') . '</p><div class="installer-alert notice">' . installer_text('Pobrany plik zawiera dane dostępowe do bazy. Przechowuj go bezpiecznie i nie udostępniaj go publicznie.', 'The downloaded file contains database credentials. Store it securely and do not share it publicly.') . '</div>';
	echo '<form method="post" action="install.' . installer_escape($phpEx) . '"><input type="hidden" name="install_csrf_token" value="' . installer_escape($_SESSION['install_csrf_token']) . '"><input type="hidden" name="send_file" value="1"><input type="hidden" name="config_payload" value="' . base64_encode($config_data) . '"><button class="mainoption" type="submit">' . installer_text('Pobierz config.php', 'Download config.php') . '</button></form>';
	echo '<h3>' . installer_text('Po umieszczeniu pliku na serwerze', 'After placing the file on the server') . '</h3><p>' . installer_text('Użyj przycisku poniżej. Instalator sprawdzi połączenie z bazą i wersję 1.13.1, a po poprawnej weryfikacji usunie się automatycznie.', 'Use the button below. The installer will check the database connection and version 1.13.1, then remove itself after successful verification.') . '</p>';
	echo '<form method="post" action="install.' . installer_escape($phpEx) . '"><input type="hidden" name="install_csrf_token" value="' . installer_escape($_SESSION['install_csrf_token']) . '"><input type="hidden" name="install_finish" value="1"><input type="hidden" name="lang" value="' . installer_escape(installer_post_value('lang')) . '"><button class="mainoption" type="submit">' . installer_text('Sprawdź konfigurację i zakończ', 'Verify configuration and finish') . '</button></form>';
	echo '<label class="gensmall" for="installer-config-data">' . installer_text('Kopia konfiguracji do ręcznego skopiowania:', 'Configuration text for manual copying:') . '</label><textarea id="installer-config-data" class="post" rows="14" readonly>' . installer_escape($config_data) . '</textarea></section>';
	page_footer(false);
}

function installer_show_verification_error($message, $phpEx)
{
	global $language, $install_step;
	$install_step = 'complete';
	page_header(installer_text('Nie można potwierdzić instalacji', 'Installation could not be verified'), false, false);
	echo '<div class="installer-alert"><strong>' . installer_text('Instalator pozostał na serwerze.', 'The installer remains on the server.') . '</strong><br>' . $message . '</div><form method="post" action="install.' . installer_escape($phpEx) . '"><input type="hidden" name="install_csrf_token" value="' . installer_escape($_SESSION['install_csrf_token']) . '"><input type="hidden" name="install_finish" value="1"><input type="hidden" name="lang" value="' . installer_escape($language) . '"><button class="mainoption" type="submit">' . installer_text('Sprawdź ponownie', 'Try again') . '</button></form>';
	page_footer(false);
}

function page_header($text, $form_action = false, $with_form = true)
{
	global $phpEx, $lang, $language, $install_step;
	$page_language = ($language == 'polish') ? 'pl' : 'en';

?>
<!doctype html>
<html lang="<?php echo $page_language; ?>">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo $lang['ENCODING']; ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title><?php echo installer_escape(strip_tags($lang['Welcome_install'])); ?></title>
<style type="text/css">
:root{color-scheme:light;--ink:#182230;--muted:#667789;--line:#d5dee8;--surface:#fff;--surface-soft:#f3f7fb;--blue:#1262a5;--blue-dark:#0c477d;--green:#18794e;--green-bg:#eaf7f0;--amber:#8a5b00;--amber-bg:#fff7e5;--red:#ad2e32;--red-bg:#fff0ef;--shadow:0 22px 60px rgba(16,42,67,.12)}
*{box-sizing:border-box}html{min-height:100%;background:#e9f0f7}body{margin:0;padding:32px 18px;color:var(--ink);font:16px/1.55 system-ui,-apple-system,"Segoe UI",Arial,sans-serif;background:radial-gradient(ellipse at top left,#f8fbff 0,#edf4fa 48%,#e7eef6 100%);min-height:100vh}a{color:var(--blue);text-underline-offset:3px}.installer-shell{max-width:1040px;margin:0 auto}.installer-header{display:flex;align-items:center;gap:20px;padding:22px 28px;background:linear-gradient(120deg,#0c477d,#1673b7);color:#fff;border-radius:22px 22px 0 0;box-shadow:var(--shadow)}.installer-logo{width:190px;max-width:35%;height:auto;padding:9px 12px;border-radius:14px}.installer-brand{flex:1}.installer-brand h1{margin:0;font-size:clamp(21px,3vw,30px);line-height:1.2;color:#fff}.installer-brand p{margin:7px 0 0;color:#d8eaff}.installer-version{padding:7px 11px;border:1px solid rgba(255,255,255,.45);border-radius:999px;font-size:13px;font-weight:700;white-space:nowrap}.installer-card{padding:24px 28px 30px;background:var(--surface);border:1px solid var(--line);border-top:0;border-radius:0 0 22px 22px;box-shadow:var(--shadow)}.installer-intro{margin:0 0 20px;padding:16px 18px;border:1px solid #d5e6f5;border-radius:14px;background:#f1f7fc;color:#34475b}.installer-intro .gen{font-size:15px}.installer-progress{display:flex;align-items:center;gap:10px;margin:0 0 20px;color:var(--muted);font-size:13px;font-weight:700}.progress-step{display:inline-flex;align-items:center;gap:8px}.progress-dot{display:inline-grid;width:26px;height:26px;place-items:center;border-radius:50%;background:#e9eff5;color:#667789}.progress-step.active .progress-dot{background:var(--blue);color:#fff}.progress-line{height:1px;flex:0 0 38px;background:var(--line)}.installer-form{margin:0}.forumline{width:100%;border:1px solid var(--line);border-spacing:0;border-collapse:separate;overflow:hidden;border-radius:15px;background:var(--surface)}.forumline th{padding:15px 17px;text-align:left;background:var(--blue);color:#fff;font-size:17px;font-weight:750}.forumline td{padding:13px 16px;border-top:1px solid var(--line);vertical-align:middle}.forumline td.row1{width:34%;background:#f4f7fa;color:#34475b;text-align:right;font-weight:650}.forumline td.row2{background:#fff}.forumline td.row3{background:var(--amber-bg);color:var(--amber)}.forumline tr:first-child td{border-top:0}.forumline .catBottom{padding:19px;background:#f3f7fb;text-align:center}.gen{font-size:15px}.gensmall{font-size:13px;color:var(--muted)}.post,select.post,textarea.post,input.post{display:block;width:min(100%,620px);min-height:45px;padding:10px 12px;border:1px solid #c7d3df;border-radius:10px;background:#fff;color:var(--ink);font:inherit;box-shadow:0 1px 2px rgba(20,40,60,.04)}textarea.post{min-height:88px;resize:vertical}select.post{width:min(100%,620px)}input[type=checkbox],input[type=radio]{width:19px;height:19px;accent-color:var(--blue);vertical-align:middle}.mainoption,.liteoption,button.installer-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:11px 20px;border:0;border-radius:11px;background:var(--blue);color:#fff;font:inherit;font-weight:750;cursor:pointer;box-shadow:0 5px 13px rgba(18,98,165,.18)}.mainoption:hover,.liteoption:hover,button.installer-button:hover{background:var(--blue-dark)}.installer-checklist{margin:0 0 20px;padding:18px;border:1px solid var(--line);border-radius:15px;background:var(--surface-soft)}.section-heading{display:flex;align-items:center;gap:12px;margin-bottom:14px}.section-heading h2{margin:0;font-size:19px}.section-heading p{margin:2px 0 0;color:var(--muted);font-size:13px}.step-index{display:grid;width:34px;height:34px;flex:0 0 auto;place-items:center;border-radius:10px;background:#dcecf9;color:var(--blue);font-weight:800}.check-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.check-item{display:flex;gap:11px;padding:12px;border:1px solid var(--line);border-radius:12px;background:#fff}.check-mark{display:grid;width:25px;height:25px;flex:0 0 auto;place-items:center;border-radius:50%;font-weight:900}.check-item strong{display:block;font-size:14px}.check-state{display:block;margin-top:1px;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.05em}.check-item p{margin:4px 0 0;color:var(--muted);font-size:12px;line-height:1.4}.check-ok .check-mark{background:var(--green-bg);color:var(--green)}.check-ok .check-state{color:var(--green)}.check-warn .check-mark{background:var(--amber-bg);color:var(--amber)}.check-warn .check-state{color:var(--amber)}.check-error .check-mark{background:var(--red-bg);color:var(--red)}.check-error .check-state{color:var(--red)}.installer-alert{margin:0 0 16px;padding:13px 15px;border:1px solid #f0c8c6;border-radius:12px;background:var(--red-bg);color:#7f2428}.installer-alert.success{border-color:#b9dfc9;background:var(--green-bg);color:#155c3c}.installer-alert.notice{border-color:#f0d99e;background:var(--amber-bg);color:#705000}.installer-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.installer-option{display:flex;align-items:flex-start;gap:10px;padding:12px;border:1px solid var(--line);border-radius:11px;background:#fff;text-align:left}.installer-option label{cursor:pointer;font-weight:650}.installer-option small{display:block;margin-top:3px;color:var(--muted);font-size:12px;font-weight:400}.installer-footer{display:flex;justify-content:space-between;gap:12px;padding:14px 4px 0;color:var(--muted);font-size:12px}.installer-footer strong{color:#34475b}.installer-inline-form{display:inline-block;margin:6px}.installer-complete{padding:24px;border:1px solid #b9dfc9;border-radius:16px;background:var(--green-bg);color:#155c3c}.installer-complete h2{margin:0 0 8px;font-size:23px}.installer-links{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}.installer-link-button{display:inline-flex;padding:11px 16px;border-radius:10px;background:var(--blue);color:#fff;text-decoration:none;font-weight:750}.installer-link-secondary{background:#e4eff8;color:var(--blue-dark)}
@media(max-width:700px){body{padding:12px 9px}.installer-header{gap:12px;padding:17px 15px;border-radius:16px 16px 0 0}.installer-logo{width:100px;max-width:29%;padding:6px}.installer-brand h1{font-size:20px}.installer-brand p{font-size:12px;line-height:1.35}.installer-version{padding:5px 8px;font-size:11px}.installer-card{padding:16px 12px 20px;border-radius:0 0 16px 16px}.installer-intro{padding:12px}.installer-progress{gap:6px;font-size:11px}.progress-line{flex-basis:15px}.progress-step{gap:5px}.progress-dot{width:22px;height:22px}.check-grid,.installer-options{grid-template-columns:1fr}.installer-checklist{padding:13px}.forumline{display:block;border-radius:12px}.forumline tbody{display:block}.forumline tr{display:block;border-top:1px solid var(--line)}.forumline tr:first-child{border-top:0}.forumline th{display:block;padding:13px}.forumline td,.forumline td.row1,.forumline td.row2,.forumline td.row3{display:block;width:auto!important;padding:10px 12px;border-top:0;text-align:left}.forumline td.row1{padding-bottom:4px;background:#f4f7fa}.forumline td.row2{padding-top:4px}.forumline .catBottom{text-align:center}.post,select.post,textarea.post,input.post{max-width:none;width:100%}.installer-footer{display:block;text-align:center}.installer-footer span{display:block;margin:3px 0}}
</style>
</head>
<body>
<main class="installer-shell">
	<header class="installer-header">
		<img class="installer-logo" src="templates/subSilver/images/logo-phpbb-przemo.svg" alt="phpBB by Przemo">
		<div class="installer-brand"><h1><?php echo installer_escape(strip_tags($lang['Welcome_install'])); ?></h1><p><?php echo installer_text('Konfigurator instalacji forum · wszystkie ustawienia możesz później zmienić w Panelu Administracyjnym.', 'Forum setup wizard · you can change these settings later in the Administration Panel.'); ?></p></div>
		<span class="installer-version">1.13.1</span>
	</header>
	<div class="installer-card">
		<div class="installer-progress" aria-label="<?php echo installer_text('Postęp instalacji', 'Installation progress'); ?>">
			<span class="progress-step<?php echo ($install_step === '1' || $install_step === 'complete') ? ' active' : ''; ?>"><span class="progress-dot">1</span><?php echo installer_text('Konfiguracja', 'Setup'); ?></span>
			<span class="progress-line"></span>
			<span class="progress-step<?php echo ($install_step === '1' || $install_step === 'complete') ? ' active' : ''; ?>"><span class="progress-dot">2</span><?php echo installer_text('Instalacja', 'Install'); ?></span>
			<span class="progress-line"></span>
			<span class="progress-step<?php echo ($install_step === 'complete') ? ' active' : ''; ?>"><span class="progress-dot">3</span><?php echo installer_text('Gotowe', 'Finish'); ?></span>
		</div>
		<div class="installer-intro"><span class="gen"><?php echo $text; ?></span></div>
		<?php if ($with_form) { ?>
		<form action="<?php echo $form_action ? installer_escape($form_action) : 'install.' . $phpEx; ?>" name="install" method="post" class="installer-form" autocomplete="on" accept-charset="ISO-8859-2">
			<input type="hidden" name="install_csrf_token" value="<?php echo installer_escape($_SESSION['install_csrf_token']); ?>">
			<table cellpadding="0" cellspacing="0" border="0" class="forumline">
		<?php } ?>
<?php
}

function page_footer($with_form = true)
{
?>
			<?php if ($with_form) { ?></table></form><?php } ?>
		<footer class="installer-footer"><span><strong>phpBB by Przemo</strong> &middot; 1.13.1</span><span><?php echo installer_text('Instalator nie korzysta z zewnętrznych bibliotek ani usług.', 'The installer uses no external libraries or services.'); ?></span></footer>
	</div>
</main>
</body>
</html>
<?php
}

function md5_checksum($file)
{
	if (is_file($file) && is_readable($file))
	{
		$fd = @fopen($file, 'rb');
		if (!$fd)
		{
			return false;
		}
		$fileContents = @stream_get_contents($fd);
		@fclose($fd);
		if (!is_string($fileContents))
		{
			return false;
		}
		$fileContents = str_replace("\r\n", "\n", $fileContents);
		$fileContents = str_replace("\r", "\n", $fileContents);
		return md5($fileContents);

	}
	else
	{
		return false;
	}
}

function page_common_form($hidden, $submit)
{

?>
					<tr> 
					  <td class="catBottom" align="center" colspan="2"><?php echo $hidden; ?><button class="mainoption" type="submit"><?php echo $submit; ?></button></td>
					</tr>
<?php

}

function page_error($error_title, $error)
{

?>
					<tr>
						<th><?php echo $error_title; ?></th>
					</tr>
					<tr>
						<td class="row1" align="center"><span class="gen"><?php echo $error; ?></span></td>
					</tr>
<?php

}

// Guess an initial language ... borrowed from phpBB 2.2 it's not perfect, 
// really it should do a straight match first pass and then try a "fuzzy"
// match on a second pass instead of a straight "fuzzy" match.
function guess_lang()
{
	global $phpbb_root_path, $HTTP_SERVER_VARS;

	// The order here _is_ important, at least for major_minor
	// matches. Don't go moving these around without checking with
	// me first - psoTFX
	$match_lang = array(
		'polish'					=> 'pl',
		'english'					=> 'en([_-][a-z]+)?', 
	);

	if (isset($HTTP_SERVER_VARS['HTTP_ACCEPT_LANGUAGE']))
	{
		$accept_lang_ary = explode(',', $HTTP_SERVER_VARS['HTTP_ACCEPT_LANGUAGE']);
		for ($i = 0; $i < sizeof($accept_lang_ary); $i++)
		{
			@reset($match_lang);
			foreach ((array) ($match_lang) as $lang => $match)
			{
				if (preg_match('#' . $match . '#i', trim($accept_lang_ary[$i])))
				{
					if (file_exists(@phpbb_realpath($phpbb_root_path . 'language/lang_' . $lang)))
					{
						return $lang;
					}
				}
			}
		}
	}

	return 'english';
	
}

function check_sql_error($mode, $lang_txt = '')
{
	global $db, $lang, $table_prefix, $dbname, $HTTP_POST_VARS, $dbms_basic, $dbms_schema;

	if ( !isset($db) || !isset($table_prefix) || !isset($dbname) )
	{
		return;
	}

	$sql = "SHOW TABLES LIKE '$table_prefix%'";
	if ( !($result = $db->sql_query($sql)) )
	{
		return;
	}
	$tables = array();
	while( $row = $db->sql_fetchrow($result) )
	{
		$row = array_values($row);
		$tables[] = $row[0];
		if ( $mode == 'remove_tables' )
		{
			$sql2 = "DROP TABLE " . $row[0];
			if ( !($result2 = $db->sql_query($sql2)) )
			{
				die('SQL: ' . $sql2 . '<br />Could not delete table ' . $row[0]);
			}
		}
	}

	if ( $mode == 'check' )
	{
		$hidden_fields = '';
		foreach( $HTTP_POST_VARS as $name => $value )
		{
			if (($name == 'admin_pass1' || $name == 'admin_pass2') && is_scalar($value))
			{
				$_SESSION['install_' . $name] = (string) $value;
				continue;
			}
			if ( $name != "decission" && $name != "new_prefix" && is_scalar($value) )
			{
				$hidden_fields .= '<input type="hidden" name="' . installer_escape($name) . '" value="' . installer_escape(stripslashes($value)) . '" />';
			}
		}

		if ( count($tables) )
		{
			switch($lang_txt)
			{
				case '2':
					$lang_install_error = sprintf($lang['Install_duplicate_tables_info2'], $dbms_basic);
					break;
				case '3':
					$lang_install_error = sprintf($lang['Install_duplicate_tables_info2'], $dbms_basic);
					break;
				default:
					$lang_install_error = sprintf($lang['Install_duplicate_tables_info'], $dbms_schema, $dbname, $table_prefix);
			}
		}
		else
		{
			$lang_install_error = sprintf($lang['Install_duplicate_tables_info3'], $dbms_basic);
		}

		echo '<tr><td class="row2" align="center">' . $lang_install_error . '</td></tr><tr><td class="row1">
		' . $hidden_fields . '
		<table width="100%" border="0" align="center">';
		if ( count($tables) )
		{
			echo'<tr>
			<td align="right" width="50%" class="row2">' . sprintf($lang['Remove_tables'], $table_prefix) . '</td>
			<td align="left" class="row2"><input type="checkbox" name="decission" value="remove_tables" /></td>
			</tr>
			<td align="right" class="row2">' . $lang['Change_prefix'] . ':</td>
			<td align="left" class="row2"><input type="text" name="prefix" value="' . $table_prefix . '"></td>
			</tr>';
		}
		echo '<tr>
			<td colspan="2" class="row1" align="center"><input type="submit" name="continue" value="' . $lang['Continue'] . '" class="liteoption" /></td>
			</tr>';
	}
	return;
}

//
// FUNCTIONS
// ---------

// Begin
error_reporting  (E_ERROR | E_WARNING | E_PARSE); // This will NOT report uninitialized variables

// Disable magic_quotes_runtime
if(get_magic_quotes_runtime()) { @ini_set('magic_quotes_runtime', 0); }

// PHP5 with register_long_arrays off?
if (!isset($HTTP_POST_VARS) && isset($_POST))
{
	$HTTP_POST_VARS = $_POST;
	$HTTP_GET_VARS = $_GET;
	$HTTP_SERVER_VARS = $_SERVER;
	$HTTP_COOKIE_VARS = $_COOKIE;
	$HTTP_ENV_VARS = $_ENV;
	$HTTP_POST_FILES = $_FILES;

	// _SESSION is the only superglobal which is conditionally set
	if (isset($_SESSION))
	{
		$HTTP_SESSION_VARS = $_SESSION;
	}
}

// Slash data if it isn't slashed
if (!get_magic_quotes_gpc())
{
	if (is_array($HTTP_GET_VARS))
	{
		foreach ((array) ($HTTP_GET_VARS) as $k => $v)
		{
			if (is_array($HTTP_GET_VARS[$k]))
			{
				foreach ((array) ($HTTP_GET_VARS[$k]) as $k2 => $v2)
				{
					$HTTP_GET_VARS[$k][$k2] = addslashes($v2);
				}
				@reset($HTTP_GET_VARS[$k]);
			}
			else
			{
				$HTTP_GET_VARS[$k] = addslashes($v);
			}
		}
		@reset($HTTP_GET_VARS);
	}

	if (is_array($HTTP_POST_VARS))
	{
		foreach ((array) ($HTTP_POST_VARS) as $k => $v)
		{
			if (is_array($HTTP_POST_VARS[$k]))
			{
				foreach ((array) ($HTTP_POST_VARS[$k]) as $k2 => $v2)
				{
					$HTTP_POST_VARS[$k][$k2] = addslashes($v2);
				}
				@reset($HTTP_POST_VARS[$k]);
			}
			else
			{
				$HTTP_POST_VARS[$k] = addslashes($v);
			}
		}
		@reset($HTTP_POST_VARS);
	}

	if (is_array($HTTP_COOKIE_VARS))
	{
		foreach ((array) ($HTTP_COOKIE_VARS) as $k => $v)
		{
			if (is_array($HTTP_COOKIE_VARS[$k]))
			{
				foreach ((array) ($HTTP_COOKIE_VARS[$k]) as $k2 => $v2)
				{
					$HTTP_COOKIE_VARS[$k][$k2] = addslashes($v2);
				}
				@reset($HTTP_COOKIE_VARS[$k]);
			}
			else
			{
				$HTTP_COOKIE_VARS[$k] = addslashes($v);
			}
		}
		@reset($HTTP_COOKIE_VARS);
	}
}

// Begin main prog
define('IN_PHPBB', true);
$phpbb_root_path = './';
include($phpbb_root_path.'extension.inc');

// Initialise some basic arrays
$userdata = array();
$userdata['user_gender'] = 1;
$lang = array();
$error = false;

// Include some required functions
$table_prefix = installer_post_value('prefix', 'phpbb_');
if ($table_prefix === '')
{
	$table_prefix = 'phpbb_';
}
include($phpbb_root_path.'includes/constants.'.$phpEx);
include($phpbb_root_path.'includes/functions.'.$phpEx);
include($phpbb_root_path.'includes/sessions.'.$phpEx);

// Define schema info
$available_dbms = array(
	'mysqli' => array(
		'LABEL' => 'MySQLi',
		'SCHEMA' => 'mysql',
		'DELIM' => ';',
		'DELIM_BASIC' => ';',
		'COMMENTS' => 'remove_remarks'
	)
);
$dir = 'cache/';
$res = @opendir($dir);
if ($res)
{
	while(($file = readdir($res)) !== false)
	{
		if ( is_file($dir . $file) && $file != '.htaccess' )
		{
			@unlink($dir . $file);
		}
	}
	@closedir($res);
}

// Obtain various vars
$confirm = (isset($HTTP_POST_VARS['confirm'])) ? true : false;
$cancel = (isset($HTTP_POST_VARS['cancel'])) ? true : false;

$install_step = installer_post_value('install_step');
$install_step = ($install_step === '1') ? '1' : '';
$connection_test_requested = (isset($_POST['test_connection']) && is_scalar($_POST['test_connection']) && (string) $_POST['test_connection'] === '1');
if ($connection_test_requested)
{
	$install_step = '';
}

$dbms = 'mysqli';
$upgrade = 0;
$upgrade_now = false;

$dbhost = installer_post_value('dbhost', 'localhost');
$dbhost = ($dbhost !== '') ? $dbhost : 'localhost';
$dbuser = installer_post_value('dbuser');
$dbpasswd = installer_post_value('dbpasswd');
$dbname = installer_post_value('dbname');

$table_prefix = installer_post_value('prefix');
if (!preg_match('/^[A-Za-z0-9_]{0,32}$/D', $table_prefix)) {
	http_response_code(400);
	exit('Invalid table prefix. Use up to 32 letters, digits, or underscores.');
}

$admin_name = installer_post_value('admin_name');
$admin_pass1 = installer_post_value('admin_pass1', isset($_SESSION['install_admin_pass1']) ? $_SESSION['install_admin_pass1'] : '');
$admin_pass2 = installer_post_value('admin_pass2', isset($_SESSION['install_admin_pass2']) ? $_SESSION['install_admin_pass2'] : '');

if (preg_match('#^[a-z_]+$#', installer_post_value('lang')) && installer_post_value('lang') !== '')
{
	$language = installer_post_value('lang');
}
else
{
	$language = guess_lang();
}
if ($install_step === '1' && installer_post_value('cur_lang') !== $language)
{
	$install_step = '';
}
$PHP_SELF = ($_SERVER['PHP_SELF']) ? $_SERVER['PHP_SELF'] : $_ENV['PHP_SELF'];
$board_email = installer_post_value('board_email');
$site_name = (isset($_POST['site_name']) && is_scalar($_POST['site_name'])) ? (string) $_POST['site_name'] : 'Moje forum';
$site_description = (isset($_POST['site_description']) && is_scalar($_POST['site_description'])) ? (string) $_POST['site_description'] : 'Forum dyskusyjne';
$board_timezone = (isset($_POST['board_timezone']) && is_scalar($_POST['board_timezone'])) ? (string) $_POST['board_timezone'] : '1.00';
$installer_options_submitted = (strtoupper($_SERVER['REQUEST_METHOD']) === 'POST');
$initial_options = array(
	'enable_search' => $installer_options_submitted ? (isset($_POST['enable_search']) && is_scalar($_POST['enable_search']) && (string) $_POST['enable_search'] === '1') : true,
	'enable_private_messages' => $installer_options_submitted ? (isset($_POST['enable_private_messages']) && is_scalar($_POST['enable_private_messages']) && (string) $_POST['enable_private_messages'] === '1') : true,
	'enable_bbcode' => $installer_options_submitted ? (isset($_POST['enable_bbcode']) && is_scalar($_POST['enable_bbcode']) && (string) $_POST['enable_bbcode'] === '1') : true,
	'enable_smilies' => $installer_options_submitted ? (isset($_POST['enable_smilies']) && is_scalar($_POST['enable_smilies']) && (string) $_POST['enable_smilies'] === '1') : true,
	'enable_avatar_upload' => $installer_options_submitted ? (isset($_POST['enable_avatar_upload']) && is_scalar($_POST['enable_avatar_upload']) && (string) $_POST['enable_avatar_upload'] === '1') : true,
	'enable_email_form' => $installer_options_submitted ? (isset($_POST['enable_email_form']) && is_scalar($_POST['enable_email_form']) && (string) $_POST['enable_email_form'] === '1') : true,
	'force_ssl' => $installer_options_submitted ? (isset($_POST['force_ssl']) && is_scalar($_POST['force_ssl']) && (string) $_POST['force_ssl'] === '1') : false,
);
$script_path = installer_post_value('script_path', str_replace('install', '', dirname($PHP_SELF)));
if ($script_path !== '' && (!preg_match('#^/[A-Za-z0-9._~/-]*$#D', $script_path) || strpos($script_path, '..') !== false)) {
	http_response_code(400);
	exit('Invalid forum path.');
}

if (installer_post_value('server_name') !== '')
{
	$server_name = installer_post_value('server_name');
	if (!installer_valid_server_name($server_name)) {
		http_response_code(400);
		exit('Invalid server name.');
	}
}
else
{
	// Guess at some basic info used for install..
	if (!empty($HTTP_SERVER_VARS['SERVER_NAME']) || !empty($HTTP_ENV_VARS['SERVER_NAME']))
	{
		$server_name = (!empty($HTTP_SERVER_VARS['SERVER_NAME'])) ? $HTTP_SERVER_VARS['SERVER_NAME'] : $HTTP_ENV_VARS['SERVER_NAME'];
	}
	else if (!empty($HTTP_SERVER_VARS['HTTP_HOST']) || !empty($HTTP_ENV_VARS['HTTP_HOST']))
	{
		$server_name = (!empty($HTTP_SERVER_VARS['HTTP_HOST'])) ? $HTTP_SERVER_VARS['HTTP_HOST'] : $HTTP_ENV_VARS['HTTP_HOST'];
	}
	else
	{
		$server_name = '';
	}
}
if ($server_name !== '' && !installer_valid_server_name($server_name)) {
	http_response_code(400);
	exit('Invalid server name.');
}

if (installer_post_value('server_port') !== '')
{
	$server_port = (string) (int) installer_post_value('server_port');
	if ((int) $server_port < 1 || (int) $server_port > 65535) {
		http_response_code(400);
		exit('Invalid server port.');
	}
}
else
{
	if (!empty($HTTP_SERVER_VARS['SERVER_PORT']) || !empty($HTTP_ENV_VARS['SERVER_PORT']))
	{
		$server_port = (!empty($HTTP_SERVER_VARS['SERVER_PORT'])) ? $HTTP_SERVER_VARS['SERVER_PORT'] : $HTTP_ENV_VARS['SERVER_PORT'];
	}
	else
	{
		$server_port = '80';
	}
}

// Open config.php ... if it exists
if (@file_exists(@phpbb_realpath('config.'.$phpEx)))
{
	include($phpbb_root_path.'config.'.$phpEx);
}

// Keep the normal installer closed after installation. The explicit finish
// action is allowed so a manually uploaded config.php can be checked first.
$finish_install_requested = (installer_post_value('install_finish') === '1');
if (defined('PHPBB_INSTALLED') && !$finish_install_requested)
{
	die('phpBB is already installed. Remove config.php only if you intentionally want to start over.');
}

// Import language file, setup template ...
include($phpbb_root_path.'language/lang_' . $language . '/lang_main.'.$phpEx);
if ($language == 'english' && !isset($lang['Group_count_enable']))
{
	$lang['Group_count_enable'] = 'Users automatic added when posting';
}
include($phpbb_root_path.'language/lang_' . $language . '/lang_admin.'.$phpEx);
include($phpbb_root_path.'language/lang_' . $language . '/lang_install.'.$phpEx);
include($phpbb_root_path.'language/lang_' . $language . '/lang_profile.'.$phpEx);

if ($finish_install_requested && defined('PHPBB_INSTALLED'))
{
	$finish_check = installer_verify_database($dbhost, $dbuser, $dbpasswd, $dbname, $table_prefix);
	if (!$finish_check[0])
	{
		installer_show_verification_error($finish_check[1], $phpEx);
		exit;
	}
	installer_show_completion($finish_check[1]);
	exit;
}

// Ok for the time being I'm commenting this out whilst I'm working on
// better integration of the install with upgrade as per Bart's request
// JLH

include($phpbb_root_path . 'check_data.'.$phpEx);
$md5_sum = (isset($md5_sum) && is_array($md5_sum)) ? $md5_sum : array();
$file_list = array_keys($md5_sum);
$wrong_checksum = '';
$install_check_mode = (isset($HTTP_GET_VARS['mode']) && is_scalar($HTTP_GET_VARS['mode'])) ? stripslashes((string) $HTTP_GET_VARS['mode']) : '';
if ($install_check_mode != 'break')
{
	for($i=0; $i < count($file_list); $i++)
	{
		if ( md5_checksum($file_list[$i]) != $md5_sum[$file_list[$i]] )
		{
			$content = md5_checksum($file_list[$i]);
			$wrong_checksum .= (($content) ? '<font color="red"><b>' . $file_list[$i] . '</b></font> - ' . sprintf($lang['Wrong_file_checksum'], $content) . '<br />' : '<font color="red"><b>' . $file_list[$i] . '</b></font> - <b>' . $lang['Missing_file'] . '</b><br />');
		}
	}
}

// What do we need to do?
if (installer_post_value('send_file') === '1')
{
	$config_payload = installer_post_value('config_payload');
	$config_download = ($config_payload !== '') ? base64_decode($config_payload, true) : false;
	if (!is_string($config_download) || $config_download === '')
	{
		http_response_code(400);
		exit('The configuration download is empty. Return to the installer and try again.');
	}
	header('Content-Type: text/x-delimtext; name="config.' . $phpEx . '"');
	header('Content-disposition: attachment; filename="config.' . $phpEx . '"');

	// We need to stripslashes no matter what the setting of magic_quotes_gpc is
	// because we add slashes at the top if its off, and they are added automaticlly 
	// if it is on.
	echo stripslashes($config_download);

	exit;
}
else if (
	empty($install_step) ||
	stripslashes($admin_pass1) !== stripslashes($admin_pass2) ||
	strlen(stripslashes($admin_pass1)) < 8 ||
	trim(stripslashes($admin_name)) === '' ||
	strlen(stripslashes($admin_name)) < 3 || strlen(stripslashes($admin_name)) > 25 ||
	trim($site_name) === '' || strlen($site_name) > 255 || strlen($site_description) > 255 ||
	!installer_valid_timezone($board_timezone) ||
	trim(stripslashes($dbhost)) === '' || trim(stripslashes($dbname)) === '' || trim(stripslashes($dbuser)) === '' ||
	trim(stripslashes($board_email)) === '' ||
	!preg_match('/^[a-z0-9&\'\.\-_\+]+@[a-z0-9\-]+\.([a-z0-9\-]+\.)*?[a-z]+$/is', stripslashes($board_email))
)
{
	// Ok we haven't installed before so lets work our way through the various
	// steps of the install process.  This could turn out to be quite a lengty 
	// process.

	if ( $wrong_checksum && !isset($HTTP_POST_VARS['install_step']) )
	{
		page_header($lang['Wrong_checksum'] . '<hr /><br />' . $wrong_checksum);
		page_footer();
		exit;
	}

	// Step 0 gather the pertinant info for database setup...
	// Namely dbms, dbhost, dbname, dbuser, and dbpasswd.
	$instruction_text = $lang['Inst_Step_0'];

	if (!empty($install_step) && installer_post_value('cur_lang') == $language)
	{
		if (stripslashes($admin_pass1) !== stripslashes($admin_pass2) || strlen(stripslashes($admin_pass1)) < 8)
		{
			$error .= (stripslashes($admin_pass1) !== stripslashes($admin_pass2)) ? $lang['Password_mismatch'] . '<br />' : installer_text('Hasło administratora musi mieć co najmniej 8 znaków.', 'The administrator password must contain at least 8 characters.') . '<br />';
		}
		if (trim(stripslashes($server_name)) === '')
		{
			$error .= $lang['Empty_server_name'] . '<br />';
		}
		if ((int) $server_port < 1 || (int) $server_port > 65535)
		{
			$error .= $lang['Empty_port'] . '<br />';
		}
		if (trim(stripslashes($script_path)) === '')
		{
			$error .= $lang['Empty_path'] . '<br />';
		}
		if (trim(stripslashes($dbhost)) === '')
		{
			$error .= $lang['Empty_dbhost'] . '<br />';
		}
		if (trim(stripslashes($dbname)) === '')
		{
			$error .= $lang['Empty_dbname'] . '<br />';
		}
		if (trim(stripslashes($dbuser)) === '')
		{
			$error .= $lang['Empty_dbuser'] . '<br />';
		}
		if (trim(stripslashes($board_email)) === '')
		{
			$error .= $lang['Empty_email'] . '<br />';
		}
		if (trim(stripslashes($admin_name)) === '')
		{
			$error .= $lang['Empty_username'] . '<br />';
		}
		if (!preg_match('/^[a-z0-9&\'\.\-_\+]+@[a-z0-9\-]+\.([a-z0-9\-]+\.)*?[a-z]+$/is', stripslashes($board_email)))
		{
			$error .= $lang['Email_invalid'] . '<br />';
		}
		if (trim($site_name) === '' || strlen($site_name) > 255)
		{
			$error .= installer_text('Podaj nazwę forum (maksymalnie 255 znaków).', 'Enter a forum name (up to 255 characters).') . '<br />';
		}
		if (strlen($site_description) > 255)
		{
			$error .= installer_text('Opis forum może mieć maksymalnie 255 znaków.', 'The forum description can contain up to 255 characters.') . '<br />';
		}
		if (!installer_valid_timezone($board_timezone))
		{
			$error .= installer_text('Wybierz strefę czasową z listy.', 'Choose a time zone from the list.') . '<br />';
		}
		if (strlen(stripslashes($admin_name)) < 3 || strlen(stripslashes($admin_name)) > 25)
		{
			$error .= installer_text('Nazwa administratora musi mieć od 3 do 25 znaków.', 'The administrator name must contain between 3 and 25 characters.') . '<br />';
		}
	}

	$dirname = $phpbb_root_path . 'language';
	$dir = opendir($dirname);

	$lang_options = array();
	while ($file = readdir($dir))
	{
		if (preg_match('#^lang_#i', $file) && !is_file(@phpbb_realpath($dirname . '/' . $file)) && !is_link(@phpbb_realpath($dirname . '/' . $file)))
		{
			$filename = trim(str_replace('lang_', '', $file));
			$displayname = preg_replace('/^(.*?)_(.*)$/', '\1 [ \2 ]', $filename);
			$displayname = preg_replace('/\[(.*?)_(.*)\]/', '[ \1 - \2 ]', $displayname);
			$lang_options[$displayname] = $filename;
		}
	}

	closedir($dir);

	@asort($lang_options);
	@reset($lang_options);

	$lang_select = '<select name="lang" onchange="this.form.submit()">';
	foreach ((array) ($lang_options) as $displayname => $filename)
	{
		$selected = ($language == $filename) ? ' selected="selected"' : '';
		$lang_select .= '<option value="' . $filename . '"' . $selected . '>' . ucwords($displayname) . '</option>';
	}
	$lang_select .= '</select>';

	$mysql_selected = 'mysqli';

	$dbms_select = '<select name="dbms" onchange="if(this.form.upgrade.options[this.form.upgrade.selectedIndex].value == 1){ this.selectedIndex = 0;}">';
	foreach ((array) ($available_dbms) as $dbms_name => $details)
	{
		$selected = ($dbms_name == $dbms) ? ' selected="selected"' : '';
		if ( !$dbms && $dbms_name == $mysql_selected )
		{
			$selected = ' selected="selected"';
		}
		$dbms_select .= '<option value="' . $dbms_name . '"' . $selected . '>' . $details['LABEL'] . '</option>';
	}

	$s_hidden_fields = '<input type="hidden" name="install_step" value="1" /><input type="hidden" name="cur_lang" value="' . $language . '" />';

	page_header($instruction_text);
	$preflight_ok = installer_render_preflight();
	if ($connection_test_requested)
	{
		$connection_result = installer_test_database(stripslashes($dbhost), stripslashes($dbuser), stripslashes($dbpasswd), stripslashes($dbname));
		echo '<div class="installer-alert ' . ($connection_result[0] ? 'success' : '') . '"><strong>' . ($connection_result[0] ? installer_text('Połączenie z bazą sprawdzone.', 'Database connection verified.') : installer_text('Nie udało się połączyć z bazą.', 'Database connection failed.')) . '</strong><br>' . $connection_result[1] . '</div>';
	}

	if ($error)
	{
?>
					<tr>
						<td class="row3" colspan="2"><div class="installer-alert"><?php echo $error; ?></div></td>
					</tr>
<?php

	}
	?>

					<tr>
						<th colspan="2"><?php echo $lang['Initial_config']; ?></th>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Default_lang']; ?>: </span></td>
						<td class="row2"><?php echo $lang_select; ?></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo installer_text('Nazwa forum', 'Forum name'); ?>: </span></td>
						<td class="row2"><input type="text" name="site_name" value="<?php echo installer_escape($site_name); ?>" class="post" maxlength="255" required /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo installer_text('Opis forum', 'Forum description'); ?>: </span></td>
						<td class="row2"><input type="text" name="site_description" value="<?php echo installer_escape($site_description); ?>" class="post" maxlength="255" /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo installer_text('Strefa czasowa', 'Time zone'); ?>: </span></td>
						<td class="row2"><?php echo installer_timezone_select($board_timezone); ?><span class="gensmall"><?php echo installer_text('Wybierz pozycję odpowiadającą Twojej lokalizacji, np. Warszawa.', 'Choose the entry for your location, for example Warsaw.'); ?></span></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Server_name']; ?>: </span></td>
						<td class="row2"><input type="text" name="server_name" value="<?php echo installer_escape($server_name); ?>" class="post" maxlength="253" required /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Server_port']; ?>: </span></td>
						<td class="row2"><input type="number" name="server_port" value="<?php echo installer_escape($server_port); ?>" class="post" min="1" max="65535" required /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Script_path']; ?>: </span></td>
						<td class="row2"><input type="text" name="script_path" value="<?php echo installer_escape($script_path); ?>" class="post" required /><span class="gensmall"><?php echo installer_text('Ścieżka zaczyna się od /; wpisz /, jeśli forum jest w głównym katalogu domeny.', 'Path starts with /; use / when the forum is in the domain root.'); ?></span></td>
					</tr>

					<tr>
						<th colspan="2"><?php echo $lang['DB_config']; ?></th>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['DB_Host']; ?>: </span></td>
						<td class="row2"><input type="text" name="dbhost" value="<?php echo installer_escape(stripslashes($dbhost)); ?>" class="post" autocomplete="off" required /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['DB_Name']; ?>: </span><br /><span class="gensmall"><?php echo $lang['DB_name_e']; ?></span></td>
						<td class="row2"><input type="text" name="dbname" value="<?php echo installer_escape(stripslashes($dbname)); ?>" class="post" autocomplete="off" required /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['DB_Username']; ?>: </span><br /><span class="gensmall"><?php echo $lang['DB_username_e']; ?></span></td>
						<td class="row2"><input type="text" name="dbuser" value="<?php echo installer_escape(stripslashes($dbuser)); ?>" class="post" autocomplete="username" required /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['DB_Password']; ?>: </span></td>
						<td class="row2"><input type="password" name="dbpasswd" value="" class="post" autocomplete="new-password" /><span class="gensmall"><?php echo installer_text('Jeśli użytkownik bazy nie ma hasła, pozostaw pole puste.', 'Leave blank if the database account has no password.'); ?></span></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Table_Prefix']; ?>: </span><br /><span class="gensmall"><?php echo $lang['Table_Prefix_e']; ?></span></td>
						<td class="row2"><input type="text" name="prefix" value="<?php echo (!empty($table_prefix)) ? installer_escape(stripslashes($table_prefix)) : 'phpbb_'; ?>" class="post" maxlength="32" pattern="[A-Za-z0-9_]*" /></td>
					</tr>
					<tr><td class="row1" align="right"><span class="gen"><?php echo installer_text('Sprawdzenie bazy', 'Database test'); ?>:</span></td><td class="row2"><button class="liteoption" type="submit" name="test_connection" value="1" formnovalidate="formnovalidate"><?php echo installer_text('Sprawdź połączenie', 'Test connection'); ?></button><span class="gensmall"> <?php echo installer_text('Test nie tworzy ani nie zmienia tabel.', 'This test does not create or change tables.'); ?></span></td></tr>
					<tr>
						<th colspan="2"><?php echo installer_text('Ustawienia startowe', 'Initial forum settings'); ?></th>
					</tr>
					<tr>
						<td class="row1" colspan="2"><div class="installer-options">
							<label class="installer-option"><input type="checkbox" name="enable_search" value="1"<?php echo $initial_options['enable_search'] ? ' checked="checked"' : ''; ?>><span><strong><?php echo installer_text('Wyszukiwarka', 'Search'); ?></strong><small><?php echo installer_text('Pozwala przeszukiwać publiczne tematy i posty.', 'Allows members to search public topics and posts.'); ?></small></span></label>
							<label class="installer-option"><input type="checkbox" name="enable_private_messages" value="1"<?php echo $initial_options['enable_private_messages'] ? ' checked="checked"' : ''; ?>><span><strong><?php echo installer_text('Prywatne wiadomości', 'Private messages'); ?></strong><small><?php echo installer_text('Włącza komunikację użytkowników przez forum.', 'Enables member-to-member messages.'); ?></small></span></label>
							<label class="installer-option"><input type="checkbox" name="enable_bbcode" value="1"<?php echo $initial_options['enable_bbcode'] ? ' checked="checked"' : ''; ?>><span><strong>BBCode</strong><small><?php echo installer_text('Pozwala formatować posty przy użyciu znaczników forum.', 'Allows members to format posts with forum tags.'); ?></small></span></label>
							<label class="installer-option"><input type="checkbox" name="enable_smilies" value="1"<?php echo $initial_options['enable_smilies'] ? ' checked="checked"' : ''; ?>><span><strong><?php echo installer_text('Emotikony', 'Smilies'); ?></strong><small><?php echo installer_text('Zamienia tekstowe emotikony na obrazki.', 'Converts text smilies into images.'); ?></small></span></label>
							<label class="installer-option"><input type="checkbox" name="enable_avatar_upload" value="1"<?php echo $initial_options['enable_avatar_upload'] ? ' checked="checked"' : ''; ?>><span><strong><?php echo installer_text('Wysyłanie awatarów', 'Avatar uploads'); ?></strong><small><?php echo installer_text('Umożliwia użytkownikom dodawanie awatarów z własnych urządzeń.', 'Lets members upload avatars from their devices.'); ?></small></span></label>
							<label class="installer-option"><input type="checkbox" name="enable_email_form" value="1"<?php echo $initial_options['enable_email_form'] ? ' checked="checked"' : ''; ?>><span><strong><?php echo installer_text('Formularz e-mail', 'E-mail form'); ?></strong><small><?php echo installer_text('Umożliwia kontaktowanie się z użytkownikami przez formularz forum.', 'Allows members to contact each other through the forum.'); ?></small></span></label>
							<label class="installer-option"><input type="checkbox" name="force_ssl" value="1"<?php echo $initial_options['force_ssl'] ? ' checked="checked"' : ''; ?>><span><strong><?php echo installer_text('Wymuś HTTPS', 'Force HTTPS'); ?></strong><small><?php echo installer_text('Włącz tylko wtedy, gdy certyfikat SSL działa dla adresu forum.', 'Enable only when an SSL certificate works for the forum address.'); ?></small></span></label>
						</div></td>
					</tr>
					<tr>
						<th colspan="2"><?php echo $lang['Admin_config']; ?></th>
					</tr>
					<tr>
						<td class="row3" colspan="2" align="center"><span class="gensmall"><?php echo $lang['Admin_config_e']; ?> </span></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Admin_email']; ?>: </span></td>
						<td class="row2"><input type="email" name="board_email" value="<?php echo ($board_email != '') ? xhtmlspecialchars(stripslashes($board_email)) : ''; ?>" class="post" autocomplete="email" required /></td>
					</tr> 
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Admin_Username']; ?>: </span></td>
						<td class="row2"><input type="text" name="admin_name" value="<?php echo ($admin_name != '') ? xhtmlspecialchars(stripslashes($admin_name)) : ''; ?>" class="post" autocomplete="username" minlength="3" maxlength="25" required /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Admin_Password']; ?>: </span></td>
						<td class="row2"><input type="password" name="admin_pass1" value="" class="post" autocomplete="new-password" minlength="8" maxlength="255" required /></td>
					</tr>
					<tr>
						<td class="row1" align="right"><span class="gen"><?php echo $lang['Admin_Password_confirm']; ?>: </span></td>
						<td class="row2"><input type="password" name="admin_pass2" value="" class="post" autocomplete="new-password" minlength="8" maxlength="255" required /></td>
					</tr>
					<?php
					$files_check = array('files', 'files/tmp', 'files/thumbs', 'images/avatars', 'images/avatars/tmp', 'images/avatars/upload', 'images/avatars/upload/tmp', 'images/photos/tmp', 'images/signatures', 'images/signatures/tmp', 'cache');
					$writable = true;
					for($i = 0; $i < count($files_check); $i++)
					{
						if ( !is_writable($phpbb_root_path . $files_check[$i]) )
						{
							$writable = false;
						}
					}
					if ( !$writable )
					{
						echo '<tr><td class="row3" colspan="2"><div class="installer-alert notice">' . installer_text('Część katalogów wymaga uprawnień zapisu. Po instalacji sprawdź ich stan w Kontroli Systemu w Panelu Administracyjnym.', 'Some directories need write permissions. After installation, review them in System Control in the Administration Panel.') . '</div></td></tr>';
					}

	if ($preflight_ok)
	{
		page_common_form($s_hidden_fields, installer_text('Zacznij Instalację', 'Start Install'));
	}
	else
	{
		echo '<tr><td class="row3" colspan="2"><div class="installer-alert"><strong>' . installer_text('Popraw wymagania oznaczone jako wymagające działania, aby rozpocząć instalację.', 'Resolve the required checks before starting the installation.') . '</strong></div></td></tr>';
	}
	page_footer();
	exit;
}
else
{
	// Go ahead and create the DB, then populate it
	//
	// MS Access is slightly different in that a pre-built, pre-
	// populated DB is supplied, all we need do here is update
	// the relevant entries
	if (isset($dbms))
	{
		switch($dbms)
		{
			case 'mysqli':
				$check_exts = 'mysqli';
				$check_func = 'mysqli_query';
				break;
			default:
				page_header($lang['Install'], '');
				page_error($lang['Installer_Error'], 'Unsupported database driver. Use MySQLi.');
				page_footer();
				exit;
		}

		if ( !extension_loaded($check_exts) || !function_exists($check_func) )
		{
			page_header($lang['Install'], '');
			page_error($lang['Installer_Error'], $lang['Install_No_Ext']);
			page_footer();
			exit;
		}

		if ($install_step == 1)
		{
			$database_check = installer_test_database(stripslashes($dbhost), stripslashes($dbuser), stripslashes($dbpasswd), stripslashes($dbname));
			if (!$database_check[0])
			{
				page_header($lang['Installer_Error'], false, false);
				echo '<div class="installer-alert"><strong>' . installer_text('Nie rozpoczęto tworzenia tabel.', 'No tables were created.') . '</strong><br>' . $database_check[1] . '</div><p><a href="javascript:history.back()">' . installer_text('Wróć do formularza ustawień', 'Return to the setup form') . '</a></p>';
				page_footer(false);
				exit;
			}
		}

		include($phpbb_root_path.'includes/db.'.$phpEx);
	}

	$dbms_schema = 'db/schemas/' . $available_dbms[$dbms]['SCHEMA'] . '_schema.sql';
	$dbms_basic = 'db/schemas/' . $available_dbms[$dbms]['SCHEMA'] . '_basic.sql';

	if ( !@file_exists($dbms_schema) )
	{
		die('File <b>' . $dbms_schema . '</b> not exists.<br />');
	}
	if ( !@file_exists($dbms_basic) )
	{
		die('File <b>' . $dbms_basic . '</b> not exists.<br />');
	}

	$remove_remarks = $available_dbms[$dbms]['COMMENTS'];;
	$delimiter = $available_dbms[$dbms]['DELIM']; 
	$delimiter_basic = $available_dbms[$dbms]['DELIM_BASIC']; 

	if ($install_step == 1)
	{
		if ($upgrade != 1)
		{
			if ($dbms != 'msaccess')
			{

				// Load in the sql parser
				include($phpbb_root_path.'includes/sql_parse.'.$phpEx);

				// Ok we have the db info go ahead and read in the relevant schema
				// and work on building the table.. probably ought to provide some
				// kind of feedback to the user as we are working here in order
				// to let them know we are actually doing something.
				$sql_query = @fread(@fopen($dbms_schema, 'r'), @filesize($dbms_schema));
				$sql_query = preg_replace('/phpbb_/', $table_prefix, $sql_query);

				$sql_query = $remove_remarks($sql_query);
				$sql_query = split_sql_file($sql_query, $delimiter);

				if ( $HTTP_POST_VARS['decission'] == 'remove_tables' )
				{
					check_sql_error('remove_tables');
				}

				for ($i = 0; $i < sizeof($sql_query); $i++)
				{
					if (trim($sql_query[$i]) != '')
					{
						if (!($result = $db->sql_query($sql_query[$i])))
						{
							$error = $db->sql_error();
							page_header($lang['Install'], '');
							page_error($lang['Installer_Error'], $lang['Install_db_error'] . ':<br /><br /><span class="gensmall">' . htmlspecialchars($sql_query[$i], ENT_QUOTES, 'ISO-8859-2') . '</span><br /><br /><b>' . htmlspecialchars($error['message'], ENT_QUOTES, 'ISO-8859-2') . '</b><br /><br />');
							check_sql_error('check');
							page_footer();
							exit;
						}
					}
				}
		
				// Ok tables have been built, let's fill in the basic information
				$sql_query = @fread(@fopen($dbms_basic, 'r'), @filesize($dbms_basic));
				$sql_query = preg_replace('/phpbb_/', $table_prefix, $sql_query);

				$sql_query = $remove_remarks($sql_query);
				$sql_query = split_sql_file($sql_query, $delimiter_basic);

				for($i = 0; $i < sizeof($sql_query); $i++)
				{
					if (trim($sql_query[$i]) != '')
					{
						if (!($result = $db->sql_query($sql_query[$i])))
						{
							$error = $db->sql_error();
							page_header($lang['Install'], '');
							page_error($lang['Installer_Error'], $lang['Install_db_error'] . ':<br /><br /><span class="gensmall">' . htmlspecialchars($sql_query[$i], ENT_QUOTES, 'ISO-8859-2') . '</span><br /><br /><b>' . htmlspecialchars($error['message'], ENT_QUOTES, 'ISO-8859-2') . '</b><br /><br />');
							check_sql_error('check', 2);
							page_footer();
							exit;
						}
					}
				}
			}

			// Ok at this point they have entered their admin password, let's go 
			// ahead and create the admin account with some basic default information
			// that they can customize later, and write out the config file.  After
			// this we are going to pass them over to the admin_forum.php script
			// to set up their forum defaults.
			$error = '';

			// Update the default admin user with their information.
			$sql = "INSERT INTO " . $table_prefix . "config (config_name, config_value) 
				VALUES ('board_startdate', " . time() . ")";
			if (!$db->sql_query($sql))
			{
				$sql_error = $db->sql_error();

				if ( $sql_error['message'] != '' )
				{
					$debug_text = '';
					$debug_text .= '<br />SQL Error: ' . $sql_error['message'];
				}

				$error .= '<hr /><span class="gensmall">' . $sql . '</span><br /><b>' . $debug_text . '</b>';
			}

			$sql = "INSERT INTO " . $table_prefix . "config (config_name, config_value) 
				VALUES ('default_lang', '" . str_replace("\'", "''", $language) . "')";
			if (!$db->sql_query($sql))
			{
				$sql_error = $db->sql_error();

				if ( $sql_error['message'] != '' )
				{
					$debug_text = '';
					$debug_text .= '<br />SQL Error: ' . $sql_error['message'];
				}

				$error .= '<hr /><span class="gensmall">' . $sql . '</span><br /><b>' . $debug_text . '</b>';
			}

			$update_config = array(
				'board_email' => stripslashes($board_email),
				'email_return_path' => stripslashes($board_email),
				'email_from' => stripslashes($board_email),
				'script_path' => stripslashes($script_path),
				'server_port' => stripslashes($server_port),
				'server_name' => stripslashes($server_name),
				'cookie_domain' => stripslashes($server_name),
				'sitename' => $site_name,
				'site_desc' => $site_description,
				'board_timezone' => number_format((float) $board_timezone, 2, '.', ''),
				'search_enable' => $initial_options['enable_search'] ? '1' : '0',
				'privmsg_disable' => $initial_options['enable_private_messages'] ? '0' : '1',
				'allow_bbcode' => $initial_options['enable_bbcode'] ? '1' : '0',
				'allow_smilies' => $initial_options['enable_smilies'] ? '1' : '0',
				'allow_avatar_upload' => $initial_options['enable_avatar_upload'] ? '1' : '0',
				'board_email_form' => $initial_options['enable_email_form'] ? '1' : '0',
				'force_ssl' => $initial_options['force_ssl'] ? '1' : '0',
				'cookie_secure' => $initial_options['force_ssl'] ? '1' : '0',
			);

			foreach ((array) ($update_config) as $config_name => $config_value)
			{
				$config_value = $db->sql_escape((string) $config_value);
				$sql = "UPDATE " . $table_prefix . "config
					SET config_value = '$config_value'
					WHERE config_name = '$config_name'";
				if (!$db->sql_query($sql))
				{
					$sql_error = $db->sql_error();

					if ( $sql_error['message'] != '' )
					{
						$debug_text = '';
						$debug_text .= '<br />SQL Error: ' . $sql_error['message'];
					}

					$error .= '<hr /><span class="gensmall">' . $sql . '</span><br /><b>' . $debug_text . '</b>';
				}
			}
			
			$admin_name_sql = $db->sql_escape(stripslashes($admin_name));
			$admin_email_sql = $db->sql_escape(stripslashes($board_email));
			$admin_pass_md5 = ($confirm && isset($userdata['user_level']) && $userdata['user_level'] == ADMIN) ? stripslashes($admin_pass1) : phpbb_hash(stripslashes($admin_pass1));
			$admin_password_sql = $db->sql_escape($admin_pass_md5);

			$sql = "UPDATE " . $table_prefix . "users 
				SET username = '$admin_name_sql', user_password='$admin_password_sql', user_lang = '" . $db->sql_escape($language) . "', user_email='$admin_email_sql'
				WHERE username = 'Admin'";
			if (!$db->sql_query($sql))
			{
				$sql_error = $db->sql_error();

				if ( $sql_error['message'] != '' )
				{
					$debug_text = '';
					$debug_text .= '<br />SQL Error: ' . $sql_error['message'];
				}

				$error .= '<hr /><span class="gensmall">' . $sql . '</span><br /><b>' . $debug_text . '</b>';
			}

			$sql = "UPDATE " . $table_prefix . "users
				SET user_regdate = " . time() . " WHERE user_id <> '-1'";
			if (!$db->sql_query($sql))
			{
				$sql_error = $db->sql_error();

				if ( $sql_error['message'] != '' )
				{
					$debug_text = '';
					$debug_text .= '<br />SQL Error: ' . $sql_error['message'];
				}

				$error .= '<hr /><span class="gensmall">' . $sql . '</span><br /><b>' . $debug_text . '</b>';
			}

			$sql = "SELECT username, user_id
				FROM " . $table_prefix . "users
				WHERE user_id <> '-1'
				ORDER BY user_id DESC
				LIMIT 1";
			if ( $result = $db->sql_query($sql) )
			{
				$row = $db->sql_fetchrow($result);

				$sql = "UPDATE " . $table_prefix . "config
					SET config_value = '" . str_replace("'", "''", serialize($row)) . "'
					WHERE config_name = 'newestuser'";
				$db->sql_query($sql);
			}
			$sql = "SELECT COUNT(user_id) AS total
				FROM " . $table_prefix . "users
				WHERE user_id <> '-1'";
			if ( $result = $db->sql_query($sql) )
			{
				$row = $db->sql_fetchrow($result);

				$sql = "UPDATE " . $table_prefix . "config
					SET config_value = '" . $row['total'] . "'
					WHERE config_name = 'usercount'";
				$db->sql_query($sql);
			}

			$sql = "SELECT SUM(forum_topics) AS topic_total, SUM(forum_posts) AS post_total
				FROM " . $table_prefix . "forums";
			if ( $result = $db->sql_query($sql) )
			{
				$row = $db->sql_fetchrow($result);

				$sql = "UPDATE " . $table_prefix . "config
					SET config_value = '" . $row['topic_total'] . "'
					WHERE config_name = 'topiccount'";
				$db->sql_query($sql);

				$sql = "UPDATE " . $table_prefix . "config
					SET config_value = '" . $row['post_total'] . "'
					WHERE config_name = 'postcount'";
				$db->sql_query($sql);
			}

			if ($error != '')
			{
				page_header($lang['Install'], '');
				page_error($lang['Installer_Error'], $lang['Install_db_error'] . '<br /><br />' . $error);
				check_sql_error('check', 3);
				page_footer();
				exit;
			}
		}
		unset($_SESSION['install_admin_pass1'], $_SESSION['install_admin_pass2']);

		if (!$upgrade_now)
		{
			// Write out the config file.
			$config_data = '<?php'."\n\n";
			$config_data .= "\n// phpBB 2.x auto-generated config file\n// Do not change anything in this file!\n\n";
			$config_data .= '$dbms = ' . var_export(stripslashes($dbms), true) . ";\n";
			$config_data .= '$dbhost = ' . var_export(stripslashes($dbhost), true) . ";\n";
			$config_data .= '$dbname = ' . var_export(stripslashes($dbname), true) . ";\n";
			$config_data .= '$dbuser = ' . var_export(stripslashes($dbuser), true) . ";\n";
			$config_data .= '$dbpasswd = ' . var_export(stripslashes($dbpasswd), true) . ";\n";
			$config_data .= '$table_prefix = ' . var_export(stripslashes($table_prefix), true) . ";\n";
			$config_data .= 'define(\'PHPBB_INSTALLED\', true);'."\n\n";	
			$config_data .= '?' . '>'; // Done this to prevent highlighting editors getting confused!

			@umask(0177);
			$config_path = $phpbb_root_path . 'config.' . $phpEx;
			$fp = @fopen($config_path, 'w');
			if (!$fp)
			{
				installer_show_manual_config($config_data, $phpEx);
				exit;
			}

			$result = @fwrite($fp, $config_data);
			@fclose($fp);
			if ($result !== strlen($config_data))
			{
				@unlink($config_path);
				installer_show_manual_config($config_data, $phpEx);
				exit;
			}
			@chmod($config_path, 0600);

			// Load the exact file written to disk, then verify it before removing
			// the installer. The manual-save flow uses the same verification step.
			include($config_path);
			$finish_check = installer_verify_database($dbhost, $dbuser, $dbpasswd, $dbname, $table_prefix);
			if (!$finish_check[0])
			{
				installer_show_verification_error($finish_check[1], $phpEx);
				exit;
			}
			installer_show_completion($finish_check[1]);
			exit;
		}
	}
}

?>
