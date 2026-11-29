<!doctype html>
<html dir="{S_CONTENT_DIRECTION}" data-bs-theme="light" data-forum-ui-text="{FORUM_UI_TEXT_JSON}">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script type="text/javascript">
(function () {
	var theme = '';
	function readTheme(storageName, key) {
		try {
			var storage = window[storageName];
			if (!storage) return '';
			var value = storage.getItem(key);
			return value === 'light' || value === 'dark' ? value : '';
		} catch (ignore) {
			return '';
		}
	}
	function readThemeCookie(key) {
		var cookies = document.cookie ? document.cookie.split(';') : [];
		for (var i = 0; i < cookies.length; i++) {
			var cookie = cookies[i].replace(/^\s+/, '');
			if (cookie.indexOf(key + '=') === 0) {
				var value = cookie.substring(key.length + 1);
				if (value === 'light' || value === 'dark') return value;
			}
		}
		return '';
	}
	theme = readTheme('localStorage', 'forumTheme') || readTheme('sessionStorage', 'forumTheme') || readThemeCookie('forumTheme');
	if (!theme) theme = readTheme('localStorage', 'subSilverThemeV3') || readTheme('sessionStorage', 'subSilverThemeV3') || readThemeCookie('subSilverThemeV3');
	if (!theme) theme = readTheme('localStorage', 'subSilverThemeV2') || readTheme('localStorage', 'subSilverTheme') || readThemeCookie('subSilverThemeV2') || readThemeCookie('subSilverTheme');
	if (!theme) theme = 'light';
	document.documentElement.setAttribute('data-bs-theme', theme);
}());
</script>
<script language="Javascript" type="text/javascript">
<!--
var factive_color = '{T_ACTIVE_COLOR}';
var faonmouse_color = '{T_ONMOUSE_COLOR}';
var faonmouse2_color = '{T_ONMOUSE2_COLOR}';
var l_empty_message = '{L_EMPTY_MESSAGE}';
var no_text_selected = '{L_NO_TEXT_SELECTED}';
function show_s_div()
{
	return;
}
//-->
</script>
<script language="JavaScript" type="text/javascript" src="images/jsscripts.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset={S_CONTENT_ENCODING}">
<meta http-equiv="Content-Style-Type" content="text/css">
{META}
<title>{SITENAME} :: {PAGE_TITLE}</title>
<link rel="stylesheet" href="templates/subSilver/bootstrap/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="templates/subSilver/{T_HEAD_STYLESHEET}?v=20261128f" type="text/css">
<script defer src="templates/subSilver/bootstrap/bootstrap.bundle.min.js"></script>
</head>

<body class="forum-page forum-simple-page" bgcolor="{T_BODY_BGCOLOR}" text="{T_BODY_TEXT}" link="{T_BODY_LINK}" vlink="{T_BODY_VLINK}">
<span class="gen"><a name="top"></a></span>
