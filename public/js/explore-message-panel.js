(function () {
    var panel = document.getElementById('upExploreMsgPanel');
    if (!panel) return;

    var bodyEl = panel.querySelector('[data-up-explore-msg-body]');
    var loadingEl = panel.querySelector('[data-up-explore-msg-loading]');
    var sheet = panel.querySelector('.up-explore-msg-panel-sheet');
    var lastFocus = null;

    function csrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) return meta.getAttribute('content');
        var input = document.querySelector('input[name="_token"]');
        return input ? input.value : '';
    }

    function setOpen(open) {
        panel.hidden = !open;
        panel.setAttribute('aria-hidden', open ? 'false' : 'true');
        document.body.classList.toggle('up-explore-msg-panel-open', open);
        if (open) {
            lastFocus = document.activeElement;
            var closeBtn = panel.querySelector('.up-explore-msg-panel-close');
            if (closeBtn) closeBtn.focus();
        } else if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus();
        }
    }

    function setLoading(loading) {
        if (loadingEl) loadingEl.hidden = !loading;
        if (bodyEl) bodyEl.hidden = loading;
    }

    function scrollToBottom() {
        var scroll = panel.querySelector('[data-up-explore-msg-scroll]');
        if (scroll) scroll.scrollTop = scroll.scrollHeight;
    }

    panel.addEventListener('click', function (e) {
        if (e.target.closest('[data-up-explore-msg-close]')) {
            e.preventDefault();
            setOpen(false);
        }
    });

    function bindPanelEvents() {
        if (!bodyEl) return;

        var form = bodyEl.querySelector('[data-up-explore-msg-form]');
        if (!form || form.getAttribute('data-up-explore-msg-bound') === '1') return;
        form.setAttribute('data-up-explore-msg-bound', '1');

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var errEl = form.querySelector('[data-up-explore-msg-error]');
            var textarea = form.querySelector('textarea[name="body"]');
            var submitBtn = form.querySelector('[type="submit"]');
            if (!textarea) return;

            var body = textarea.value.trim();
            if (body === '') {
                if (errEl) {
                    errEl.textContent = 'Please enter a message.';
                    errEl.hidden = false;
                }
                return;
            }

            if (errEl) errEl.hidden = true;
            if (submitBtn) submitBtn.disabled = true;

            fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: new FormData(form),
                credentials: 'same-origin',
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        if (!res.ok) {
                            var err = data || {};
                            err._httpStatus = res.status;
                            throw err;
                        }
                        return data;
                    });
                })
                .then(function (data) {
                    var scroll = bodyEl.querySelector('[data-up-explore-msg-scroll]');
                    var empty = bodyEl.querySelector('[data-up-explore-msg-empty]');
                    if (empty) empty.remove();
                    if (scroll && data.html) {
                        scroll.insertAdjacentHTML('beforeend', data.html);
                        scrollToBottom();
                    }
                    textarea.value = '';
                })
                .catch(function (err) {
                    var msg = 'Could not send message. Please try again.';
                    var data = err;
                    if (data && data.errors && data.errors.body && data.errors.body[0]) {
                        msg = data.errors.body[0];
                    }
                    if (errEl) {
                        errEl.textContent = msg;
                        errEl.hidden = false;
                    }
                })
                .finally(function () {
                    if (submitBtn) submitBtn.disabled = false;
                    textarea.focus();
                });
        });
    }

    function openPanel(url) {
        setOpen(true);
        setLoading(true);
        if (bodyEl) bodyEl.innerHTML = '';

        fetch(url, {
            headers: {
                Accept: 'text/html',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        })
            .then(function (res) {
                if (!res.ok) throw new Error('load failed');
                return res.text();
            })
            .then(function (html) {
                if (bodyEl) bodyEl.innerHTML = html;
                bindPanelEvents();
                scrollToBottom();
                var ta = bodyEl.querySelector('textarea[name="body"]');
                if (ta) ta.focus();
            })
            .catch(function () {
                if (bodyEl) {
                    var fallback = url.replace(/\/panel\//, '/with/');
                    bodyEl.innerHTML =
                        '<p class="up-explore-msg-panel-fail">Could not load chat. <a href="' +
                        fallback +
                        '">Open in Messages</a></p>';
                }
            })
            .finally(function () {
                setLoading(false);
            });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-up-explore-contact]');
        if (!btn) return;
        e.preventDefault();
        e.stopPropagation();
        var url = btn.getAttribute('data-panel-url');
        if (!url) return;
        openPanel(url);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.hidden) {
            setOpen(false);
        }
    });

    if (sheet) {
        sheet.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }
})();
