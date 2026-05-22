(function () {
    var modal = document.querySelector('[data-up-quotation-modal]');
    var openBtn = document.querySelector('[data-up-quotation-open]');
    var storeUrl = modal ? modal.getAttribute('data-quotation-store-url') : '';
    var csrfToken = document.querySelector('meta[name="csrf-token"]');
    var csrf = csrfToken ? csrfToken.getAttribute('content') : '';

    if (!modal || !storeUrl) return;

    if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    var tabs = modal.querySelectorAll('[data-up-quotation-tab]');
    var panels = modal.querySelectorAll('[data-up-quotation-panel]');
    var customForm = modal.querySelector('[data-up-quotation-custom-form]');
    var formError = modal.querySelector('[data-up-quotation-form-error]');
    var tagsInput = modal.querySelector('[data-up-quotation-tags-input]');
    var tagsChips = modal.querySelector('[data-up-quotation-tags-chips]');
    var audienceTags = [];

    function showFormError(msg) {
        if (!formError) return;
        if (!msg) {
            formError.hidden = true;
            formError.textContent = '';
            return;
        }
        formError.hidden = false;
        formError.textContent = msg;
    }

    function closeModal() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('up-messages-quotation-open');
    }

    function openModal() {
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('up-messages-quotation-open');
        var closeBtn = modal.querySelector('.up-messages-quotation-close');
        if (closeBtn) closeBtn.focus();
    }

    function switchTab(name) {
        tabs.forEach(function (tab) {
            var active = tab.getAttribute('data-up-quotation-tab') === name;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panels.forEach(function (panel) {
            var active = panel.getAttribute('data-up-quotation-panel') === name;
            panel.classList.toggle('is-active', active);
            if (active) {
                panel.removeAttribute('hidden');
            } else {
                panel.setAttribute('hidden', '');
            }
        });
        showFormError('');
    }

    function postQuotation(fields) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = storeUrl;
        form.style.display = 'none';

        function add(name, value) {
            if (value === undefined || value === null) return;
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = String(value);
            form.appendChild(input);
        }

        add('_token', csrf);
        Object.keys(fields).forEach(function (key) {
            var val = fields[key];
            if (Array.isArray(val)) {
                val.forEach(function (item) {
                    add(key + '[]', item);
                });
            } else {
                add(key, val);
            }
        });

        document.body.appendChild(form);
        closeModal();
        form.submit();
    }

    function syncTagsToForm(form) {
        form.querySelectorAll('input[name="audience_tags[]"]').forEach(function (el) {
            el.remove();
        });
        audienceTags.forEach(function (tag) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'audience_tags[]';
            input.value = tag;
            form.appendChild(input);
        });
    }

    function renderTags() {
        if (!tagsChips) return;
        tagsChips.innerHTML = '';
        audienceTags.forEach(function (tag, index) {
            var chip = document.createElement('span');
            chip.className = 'up-messages-tags-chip';
            chip.textContent = tag;
            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'up-messages-tags-remove';
            remove.setAttribute('aria-label', 'Remove ' + tag);
            remove.innerHTML = '&times;';
            remove.addEventListener('click', function () {
                audienceTags.splice(index, 1);
                renderTags();
            });
            chip.appendChild(remove);
            tagsChips.appendChild(chip);
        });
    }

    function addTag(raw) {
        var tag = String(raw || '')
            .trim()
            .replace(/,/g, '');
        if (!tag || tag.length > 48) return;
        var lower = tag.toLowerCase();
        if (audienceTags.some(function (t) { return t.toLowerCase() === lower; })) return;
        if (audienceTags.length >= 25) return;
        audienceTags.push(tag);
        renderTags();
    }

    if (openBtn) {
        openBtn.addEventListener('click', openModal);
    }

    modal.querySelectorAll('[data-up-quotation-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) closeModal();
    });

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            switchTab(tab.getAttribute('data-up-quotation-tab') || 'packages');
        });
    });

    modal.querySelectorAll('[data-up-quotation-package-send]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            postQuotation({
                type: 'package',
                package_name: btn.getAttribute('data-package-name') || '',
                package_description: btn.getAttribute('data-package-description') || '',
                package_price: btn.getAttribute('data-package-price') || '',
            });
        });
    });

    if (tagsInput) {
        tagsInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTag(tagsInput.value);
                tagsInput.value = '';
            } else if (e.key === 'Backspace' && tagsInput.value === '' && audienceTags.length) {
                audienceTags.pop();
                renderTags();
            }
        });
        tagsInput.addEventListener('blur', function () {
            if (tagsInput.value.trim()) {
                addTag(tagsInput.value);
                tagsInput.value = '';
            }
        });
    }

    if (customForm) {
        customForm.addEventListener('submit', function (e) {
            e.preventDefault();
            showFormError('');

            if (!customForm.campaign_name.value.trim()) {
                showFormError('Campaign name is required.');
                return;
            }
            if (customForm.revision_count.value === '') {
                showFormError('Revision count is required.');
                return;
            }
            if (customForm.reel_count.value === '') {
                showFormError('Video reel count is required.');
                return;
            }
            if (customForm.videos_count.value === '') {
                showFormError('Videos count is required.');
                return;
            }
            if (!customForm.max_video_duration.value.trim()) {
                showFormError('Maximum duration per video is required.');
                return;
            }
            if (
                Number(customForm.reel_count.value) === 0 &&
                Number(customForm.videos_count.value) === 0
            ) {
                showFormError('Add at least one video or reel.');
                return;
            }
            if (!customForm.delivery_date.value) {
                showFormError('Delivery date is required.');
                return;
            }
            if (!customForm.price.value.trim()) {
                showFormError('Price is required.');
                return;
            }
            if (!customForm.querySelector('.up-messages-platform-input:checked')) {
                showFormError('Select at least one platform.');
                return;
            }
            var agreement = customForm.querySelector('[data-up-quotation-agreement]');
            if (!agreement || !agreement.checked) {
                showFormError('You must agree to the Influencer common agreement.');
                return;
            }

            syncTagsToForm(customForm);
            closeModal();
            customForm.submit();
        });
    }
})();
