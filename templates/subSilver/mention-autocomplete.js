(function () {
    'use strict';

    var script = document.currentScript;
    if (!script) {
        var scripts = document.getElementsByTagName('script');
        script = scripts[scripts.length - 1];
    }
    var endpoint = script ? script.getAttribute('data-endpoint') : '';
    if (!endpoint) return;
    var forumUiText = {};
    try {
        forumUiText = JSON.parse(document.documentElement.getAttribute('data-forum-ui-text') || '{}');
    } catch (ignore) {}

    var fields = document.querySelectorAll('textarea[name="message"]');
    for (var fieldIndex = 0; fieldIndex < fields.length; fieldIndex++) {
        attach(fields[fieldIndex]);
    }

    function attach(textarea) {
        var parent = textarea.parentNode;
        if (!parent) return;
        if (!parent.classList.contains('forum-mention-field')) {
            var wrapper = document.createElement('div');
            wrapper.className = 'forum-mention-field';
            parent.insertBefore(wrapper, textarea);
            wrapper.appendChild(textarea);
            parent = wrapper;
        }

        var menu = document.createElement('div');
        menu.className = 'forum-mention-menu';
        menu.setAttribute('role', 'listbox');
        menu.setAttribute('aria-label', forumUiText.Mention_users_to_tag || '');
        menu.hidden = true;
        parent.appendChild(menu);

        var timer = null;
        var requestId = 0;
        var currentItems = [];
        var activeIndex = -1;
        var tokenStart = -1;
        var tokenEnd = -1;

        textarea.addEventListener('input', function () {
            window.clearTimeout(timer);
            var token = getToken(textarea);
            if (!token) {
                hide();
                return;
            }
            tokenStart = token.start;
            tokenEnd = token.end;
            timer = window.setTimeout(function () { lookup(token.query); }, 180);
        });

        textarea.addEventListener('keydown', function (event) {
            if (menu.hidden || !currentItems.length) return;
            if (event.key === 'ArrowDown' || event.keyCode === 40) {
                event.preventDefault();
                activeIndex = (activeIndex + 1) % currentItems.length;
                render();
            } else if (event.key === 'ArrowUp' || event.keyCode === 38) {
                event.preventDefault();
                activeIndex = (activeIndex <= 0) ? currentItems.length - 1 : activeIndex - 1;
                render();
            } else if ((event.key === 'Enter' || event.keyCode === 13) && activeIndex >= 0) {
                event.preventDefault();
                choose(activeIndex);
            } else if (event.key === 'Escape' || event.keyCode === 27) {
                hide();
            }
        });

        document.addEventListener('click', function (event) {
            if (!parent.contains(event.target)) hide();
        });

        function getToken(element) {
            var caret = (typeof element.selectionStart === 'number') ? element.selectionStart : element.value.length;
            var before = element.value.slice(0, caret);
            var at = before.lastIndexOf('@');
            if (at < 0) return null;
            var previous = at > 0 ? before.charAt(at - 1) : '';
            if (previous && /[A-Za-z0-9_\u0080-\u00ff]/.test(previous)) return null;
            var typed = before.slice(at + 1);
            if (typed.length > 25 || /[\r\n@]/.test(typed) || /[^A-Za-z0-9_.\-\u0080-\u00ff\u00a0 ]/.test(typed)) return null;
            return {start: at, end: caret, query: typed.replace(/\u00a0/g, ' ').trim()};
        }

        function lookup(query) {
            if (!query || query.length > 25) {
                hide();
                return;
            }
            var id = ++requestId;
            var xhr = new XMLHttpRequest();
            var separator = endpoint.indexOf('?') === -1 ? '?' : '&';
            xhr.open('GET', endpoint + separator + 'q=' + encodeURIComponent(query), true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.onreadystatechange = function () {
                if (xhr.readyState !== 4 || id !== requestId) return;
                if (xhr.status < 200 || xhr.status >= 300) {
                    hide();
                    return;
                }
                try {
                    currentItems = JSON.parse(xhr.responseText) || [];
                } catch (ignore) {
                    currentItems = [];
                }
                activeIndex = -1;
                render();
            };
            xhr.send(null);
        }

        function render() {
            menu.innerHTML = '';
            if (!currentItems.length) {
                hide();
                return;
            }
            for (var i = 0; i < currentItems.length; i++) {
                var option = document.createElement('button');
                option.type = 'button';
                option.className = 'forum-mention-option' + (i === activeIndex ? ' is-active' : '');
                option.setAttribute('role', 'option');
                option.setAttribute('aria-selected', i === activeIndex ? 'true' : 'false');
                option.textContent = '@' + currentItems[i].name;
                (function (index) {
                    option.addEventListener('mousedown', function (event) { event.preventDefault(); });
                    option.addEventListener('click', function () { choose(index); });
                })(i);
                menu.appendChild(option);
            }
            menu.hidden = false;
        }

        function choose(index) {
            if (!currentItems[index]) return;
            var name = currentItems[index].name.replace(/ /g, '\u00a0');
            var before = textarea.value.slice(0, tokenStart);
            var after = textarea.value.slice(tokenEnd);
            var inserted = '@' + name + ' ';
            textarea.value = before + inserted + after;
            var caret = before.length + inserted.length;
            textarea.focus();
            textarea.setSelectionRange(caret, caret);
            hide();
        }

        function hide() {
            requestId++;
            menu.hidden = true;
            currentItems = [];
            activeIndex = -1;
        }
    }
})();
