<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<head>
 <meta http-equiv="Content-Type" content="text/html; charset={S_CONTENT_ENCODING}">
 <meta http-equiv="Content-Style-Type" content="text/css">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>ShoutBox</title>
 <script type="text/javascript">
 (function () {
	var root = document.documentElement;
	function syncTheme() {
		var theme = 'light';
		try {
			var parentTheme = window.parent.document.documentElement.getAttribute('data-bs-theme');
			if (parentTheme === 'dark' || parentTheme === 'light') theme = parentTheme;
		} catch (ignore) { void 0; }
		if (window.parent === window) {
			try {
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
				var savedTheme = readTheme('localStorage', 'forumTheme') || readTheme('sessionStorage', 'forumTheme') || readThemeCookie('forumTheme');
				if (!savedTheme) savedTheme = readTheme('localStorage', 'subSilverThemeV3') || readTheme('sessionStorage', 'subSilverThemeV3') || readThemeCookie('subSilverThemeV3');
				if (!savedTheme) savedTheme = readTheme('localStorage', 'subSilverThemeV2') || readTheme('localStorage', 'subSilverTheme') || readThemeCookie('subSilverThemeV2') || readThemeCookie('subSilverTheme');
				if (savedTheme === 'dark' || savedTheme === 'light') theme = savedTheme;
			} catch (ignore) { void 0; }
		}
		root.setAttribute('data-bs-theme', theme);
	}
	syncTheme();
	try {
		if (window.parent !== window) {
			var parentRoot = window.parent.document.documentElement;
			new MutationObserver(syncTheme).observe(parentRoot, { attributes: true, attributeFilter: ['data-bs-theme'] });
		}
	} catch (ignore) { void 0; }
 }());
 </script>
 <link rel="stylesheet" href="templates/subSilver/{T_HEAD_STYLESHEET}?v=20261128f" type="text/css">
</head>
<body class="forum-page" bgcolor="#E5E5E5" text="#000000" link="#006699" vlink="#5493B4" onload="window.scrollTo(0,99999);" style="padding: 0px; margin: 0px;">
<!-- BEGIN shoutrow -->
<table cellpadding="2" cellspacing="0" border="0" class="table0" width="100%">
	<tr>
		<td class="{shoutrow.ROW_CLASS}" width="100%"><span class="gensmall" style="font-size:9px; font-family: Tahoma, Verdana, Arial, Helvetica, sans-serif">{shoutrow.DELMSG} {shoutrow.EDITMSG} {shoutrow.DATE}</span><span class="gensmall"> {shoutrow.NAME}: {shoutrow.MSG}</span></td>
	</tr>
</table>
<!-- END shoutrow -->
<script language="JavaScript" type="text/javascript"> 
<!-- 
    if (window.parent && window.parent.document && window.parent.document.post) 
        window.parent.document.post.message.value = ''; 
//--> 
</script> 
</body>
</html>
