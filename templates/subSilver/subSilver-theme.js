(function () {
	'use strict';
	var forumUiText = {};
	try {
		forumUiText = JSON.parse(document.documentElement.getAttribute('data-forum-ui-text') || '{}');
	} catch (ignore) {}
	function uiText(key) {
		return typeof forumUiText[key] === 'string' ? forumUiText[key] : '';
	}

	/* Clipboard API with a selection-based fallback for mobile Safari. */
	(function () {
		function findCopyButton(target) {
			while (target && target !== document) {
				if (target.classList && target.classList.contains('forum-copy-post-link')) {
					return target;
				}
				target = target.parentNode;
			}
			return null;
		}

		function showCopyResult(copyButton, copied) {
			copyButton.disabled = false;
			copyButton.textContent = copied ? uiText('Copy_post_link_copied') : uiText('Copy_link');
			copyButton.setAttribute('aria-label', copied ? uiText('Copy_post_link_success_aria') : uiText('Copy_post_link_aria'));
			window.setTimeout(function () {
				copyButton.textContent = uiText('Copy_link');
				copyButton.setAttribute('aria-label', uiText('Copy_post_link_aria'));
			}, copied ? 1400 : 2200);
		}

		function fallbackCopy(url, copyButton) {
			var field = document.createElement('textarea');
			field.value = url;
			field.setAttribute('readonly', 'readonly');
			field.style.position = 'fixed';
			field.style.top = '0';
			field.style.left = '-9999px';
			field.style.fontSize = '16px';
			document.body.appendChild(field);
			field.focus();
			field.select();
			if (field.setSelectionRange) {
				field.setSelectionRange(0, field.value.length);
			}
			var copied = false;
			try { copied = document.execCommand('copy'); } catch (ignore) {}
			document.body.removeChild(field);
			if (!copied && window.prompt) {
				window.prompt(uiText('Copy_post_link_prompt'), url);
			}
			showCopyResult(copyButton, copied);
		}

		document.addEventListener('click', function (event) {
			var copyButton = findCopyButton(event.target);
			if (!copyButton) {
				return;
			}
			event.preventDefault();
			event.stopPropagation();
			if (copyButton.disabled) {
				return;
			}
			var rawUrl = copyButton.getAttribute('data-copy-post-url');
			if (!rawUrl) {
				showCopyResult(copyButton, false);
				return;
			}
			var link = document.createElement('a');
			link.href = rawUrl;
			var absoluteUrl = link.href;
			copyButton.disabled = true;
			if (navigator.clipboard && window.isSecureContext && navigator.clipboard.writeText) {
				try {
					navigator.clipboard.writeText(absoluteUrl).then(function () {
						showCopyResult(copyButton, true);
					}, function () {
						fallbackCopy(absoluteUrl, copyButton);
					});
					return;
				} catch (ignore) {}
			}
			fallbackCopy(absoluteUrl, copyButton);
		});
	}());

	/* Drop empty category-description rows left by the legacy template blocks. */
	(function () {
		var rows = document.querySelectorAll('.forum-index-description-row');
		for (var i = 0; i < rows.length; i++) {
			if (!rows[i].textContent.replace(/\s/g, '')) {
				rows[i].classList.add('forum-index-description-empty');
			}
		}
	}());

	var root = document.documentElement;
	var button = document.getElementById('forum-theme-toggle');
	var label = document.getElementById('forum-theme-label');

	if (!button || !label) {
		return;
	}

	function applyTheme(theme, savePreference) {
		var isDark = theme === 'dark';
		root.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
		button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
		button.classList.toggle('is-dark', isDark);
		button.setAttribute('aria-label', isDark ? uiText('Theme_switch_to_light') : uiText('Theme_switch_to_dark'));
		button.setAttribute('title', isDark ? uiText('Theme_switch_to_light') : uiText('Theme_switch_to_dark'));
		label.textContent = isDark ? uiText('Theme_light') : uiText('Theme_dark');

		if (savePreference) {
			var savedValue = isDark ? 'dark' : 'light';
			try {
				window.localStorage.setItem('forumTheme', savedValue);
			} catch (ignore) {}
			try {
				window.sessionStorage.setItem('forumTheme', savedValue);
			} catch (ignore) {}
			try {
				var expires = new Date();
				expires.setTime(expires.getTime() + 31536000000);
				document.cookie = 'forumTheme=' + savedValue + '; path=/; expires=' + expires.toUTCString() + '; max-age=31536000; samesite=lax' + (window.location.protocol === 'https:' ? '; secure' : '');
			} catch (ignore) {}
		}
	}

	applyTheme(root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light', false);
	button.addEventListener('click', function () {
		applyTheme(root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark', true);
	});
}());
