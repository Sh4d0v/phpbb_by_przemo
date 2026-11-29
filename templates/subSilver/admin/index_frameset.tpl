<!doctype html>
<html lang="{HTML_LANG_CODE}" data-bs-theme="dark">
<head>
	<meta charset="{S_CONTENT_ENCODING}">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="{FAVICON_URL}">
	<link rel="shortcut icon" href="{FAVICON_URL}">
	<title>{L_ADMIN_SHELL_TITLE}</title>
	<link rel="stylesheet" href="../templates/subSilver/bootstrap/bootstrap.min.css" type="text/css">
	<link rel="stylesheet" href="../templates/subSilver/admin/admin-bootstrap.css" type="text/css">
</head>
<body class="admin-shell">
	<header class="admin-shell-header">
		<button type="button" class="btn btn-outline-light btn-sm admin-shell-menu" id="admin-nav-toggle" aria-expanded="false" aria-controls="admin-nav-frame">{L_ADMIN_SHELL_MENU}</button>
		<strong>{L_ADMIN_SHELL_TITLE}</strong>
		<span class="admin-shell-version">{S_VERSION}</span>
	</header>
	<iframe src="{S_FRAME_NAV}" name="nav" id="admin-nav-frame" class="admin-shell-nav" title="{L_ADMIN_SHELL_NAV_TITLE}"></iframe>
	<iframe src="{S_FRAME_MAIN}" name="main" id="admin-main-frame" class="admin-shell-main" title="{L_ADMIN_SHELL_MAIN_TITLE}"></iframe>
	<script type="text/javascript">
	(function () {
		var shell = document.body;
		var navFrame = document.getElementById('admin-nav-frame');
		var menuButton = document.getElementById('admin-nav-toggle');
		menuButton.addEventListener('click', function () {
			var open = shell.classList.toggle('admin-nav-open');
			menuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		navFrame.addEventListener('load', function () {
			try {
				navFrame.contentDocument.addEventListener('click', function (event) {
					var link = event.target;
					while (link && link.tagName !== 'A') link = link.parentNode;
					if (link && (link.target === 'main' || link.target === '_parent')) {
						shell.classList.remove('admin-nav-open');
						menuButton.setAttribute('aria-expanded', 'false');
					}
				}, true);
			} catch (ignore) { void 0; }
		});
	}());
	</script>
</body>
</html>
