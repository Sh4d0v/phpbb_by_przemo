(function () {
	'use strict';
	var forumUiText = {};
	try {
		forumUiText = JSON.parse(document.documentElement.getAttribute('data-forum-ui-text') || '{}');
	} catch (ignore) {}
	var warning = forumUiText.External_link_warning || '';

	function findLink(target) {
		while (target && target !== document) {
			if (target.nodeType === 1 && target.tagName.toLowerCase() === 'a' && target.hasAttribute('href')) {
				return target;
			}
			target = target.parentNode;
		}
		return null;
	}

	document.addEventListener('click', function (event) {
		var link = findLink(event.target);
		if (!link) {
			return;
		}

		var href = link.getAttribute('href');
		if (!href || href.charAt(0) === '#' || /^javascript:/i.test(href)) {
			return;
		}

		var external = false;
		try {
			var url = new URL(link.href, window.location.href);
			external = url.protocol === 'mailto:' || url.protocol === 'ftp:' || ((url.protocol === 'http:' || url.protocol === 'https:') && url.origin !== window.location.origin);
		} catch (ignore) {
			return;
		}

		if (external && warning && !window.confirm(warning)) {
			event.preventDefault();
			event.stopPropagation();
			if (event.stopImmediatePropagation) {
				event.stopImmediatePropagation();
			}
		}
	}, true);
}());
