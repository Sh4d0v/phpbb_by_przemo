(function () {
	'use strict';

	var notice = document.getElementById('forum-cookie-notice');
	var reopen = document.getElementById('forum-cookie-notice-reopen');
	var dismiss = document.getElementById('forum-cookie-notice-dismiss');
	if (!notice || !dismiss) return;

	function setOpen(open, remember) {
		notice.hidden = !open;
		notice.setAttribute('aria-hidden', open ? 'false' : 'true');
		var root = document.documentElement;
		if (root.classList) {
			if (open) root.classList.remove('forum-cookie-notice-dismissed');
			else root.classList.add('forum-cookie-notice-dismissed');
		} else if (open) {
			root.className = root.className.replace(/\s*forum-cookie-notice-dismissed\b/g, '');
		} else if (!/(^|\s)forum-cookie-notice-dismissed(\s|$)/.test(root.className)) {
			root.className = (root.className ? root.className + ' ' : '') + 'forum-cookie-notice-dismissed';
		}
		if (reopen) {
			reopen.hidden = open;
			reopen.setAttribute('aria-expanded', open ? 'true' : 'false');
		}

		if (remember) {
			try {
				if (open) window.sessionStorage.removeItem('forumCookieNoticeClosed');
				else window.sessionStorage.setItem('forumCookieNoticeClosed', '1');
			} catch (ignore) {
				/* The notice still opens and closes when storage is unavailable. */
			}
		}
	}

	var closed = false;
	try {
		closed = window.sessionStorage.getItem('forumCookieNoticeClosed') === '1';
	} catch (ignore) {}
	setOpen(!closed, false);

	dismiss.addEventListener('click', function (event) {
		event.preventDefault();
		setOpen(false, true);
		if (reopen) {
			reopen.focus();
		} else {
			var main = document.querySelector('main');
			if (main) {
				if (!main.hasAttribute('tabindex')) main.setAttribute('tabindex', '-1');
				main.focus();
			}
		}
	});

	if (reopen) {
		reopen.addEventListener('click', function (event) {
			event.preventDefault();
			setOpen(true, true);
			dismiss.focus();
		});
	}
}());
