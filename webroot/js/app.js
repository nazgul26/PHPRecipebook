/**
 * Cookbook App - Main Application JavaScript
 * Vanilla JS replacement for jQuery-based default.js
 */

function initApplication() {
    initAjaxHRef('content');
    initAjaxHRef('navbarMain');
    initAjaxForms('content');
    setupSearchBox();
    loadRecipeBox();

    window.onpopstate = function (event) {
        if (event.state == null)
            return;
        ajaxGet(event.state.action, event.state.target);
    };

    // Modal save button handler
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-save-btn')) {
            handleModalSave(e.target);
        }
    });
}

function loadRecipeBox() {
    var desktop = document.getElementById('recipeLinkBoxContainer');
    var mobile = document.getElementById('recipeLinkBoxContainerMobile');

    // Load desktop sidebar using standard ajaxGet
    if (desktop) {
        ajaxGet("recipeLinkBox/index", "recipeLinkBoxContainer");
    }

    // Load mobile offcanvas copy
    if (mobile) {
        var url = baseUrl + "recipeLinkBox/index";
        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(response) { return response.text(); })
        .then(function(data) {
            mobile.innerHTML = data;
            executeScripts(mobile);
            initAjax('recipeLinkBoxContainerMobile');
            // Close offcanvas when a link is clicked
            mobile.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    var offcanvasEl = document.getElementById('sidebarOffcanvas');
                    var offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
                    if (offcanvas) offcanvas.hide();
                });
            });
        })
        .catch(function(error) {
            console.error('[app] loadRecipeBox mobile error:', error);
        });
    }
}

function initAjax(target) {
    initAjaxHRef(target);
    initAjaxForms(target);
}

/**
 * Execute script tags found in AJAX-loaded content.
 * innerHTML doesn't execute scripts, so we need to recreate them.
 */
function executeScripts(container) {
    var containerEl = (typeof container === 'string') ? document.getElementById(container) : container;
    if (!containerEl) return;

    var scripts = containerEl.querySelectorAll('script');
    scripts.forEach(function(oldScript) {
        var newScript = document.createElement('script');
        // Copy attributes
        Array.from(oldScript.attributes).forEach(function(attr) {
            newScript.setAttribute(attr.name, attr.value);
        });
        // Copy inline content
        newScript.textContent = oldScript.textContent;
        oldScript.parentNode.replaceChild(newScript, oldScript);
    });
}

function ajaxGet(location, target) {
    ajaxLoad(location, target, 'GET');
}

/**
 * Like ajaxGet, for actions that change data. The server refuses those on GET.
 */
function ajaxPost(location, target) {
    ajaxLoad(location, target, 'POST');
}

function ajaxLoad(location, target, method) {
    console.log("Starting AJAX Request: " + location);
    target = (target === undefined) ? "content" : target;
    var targetEl = document.getElementById(target);
    if (!targetEl) return;

    targetEl.innerHTML = '<div class="loading-spinner"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div><span>Loading...</span></div>';

    if (location.indexOf(baseUrl) != 0) {
        location = baseUrl + location;
    }

    var headers = { 'X-Requested-With': 'XMLHttpRequest' };
    if (method === 'POST') {
        headers['X-CSRF-Token'] = document.querySelector('meta[name="csrfToken"]').content;
    }

    fetch(location, { method: method, headers: headers })
    .then(function(response) {
        if (response.status === 403 && response.headers.has('X-Access-Denied')) {
            targetEl.innerHTML = '<div class="alert alert-danger">You are not allowed to do that.</div>';
            return null;
        }
        if (response.status === 403) {
            ajaxGet(baseUrl + "users/login", target);
            return null;
        }
        if (!response.ok) {
            return response.text().then(function(text) {
                targetEl.innerHTML = text;
                executeScripts(targetEl);
                return null;
            });
        }
        return response.text();
    })
    .then(function(data) {
        if (data === null) return;
        targetEl.innerHTML = data;
        executeScripts(targetEl);
        initAjax(target);
        // If content landed inside a modal, hide form submit buttons immediately
        if (targetEl.closest && targetEl.closest('.modal')) {
            hideModalSubmitButtons(targetEl);
        }
    })
    .catch(function(error) {
        console.error('ajaxGet error:', error);
        targetEl.innerHTML = '<div class="alert alert-danger">An error occurred loading content.</div>';
    });
}

function setBtnLoading(btn, label) {
    if (!btn) return function() {};
    var savedHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>'
        + (label !== undefined ? label : savedHtml);
    return function() {
        if (btn.isConnected) {
            btn.disabled = false;
            btn.innerHTML = savedHtml;
        }
    };
}

function ajaxPostForm(formEl, btn) {
    var targetId = formEl.getAttribute('targetId') || 'content';

    // If the target is a modal element, redirect to its body content div
    // to preserve the modal chrome (header/footer) across saves
    var targetEl = document.getElementById(targetId);
    if (targetEl && targetEl.classList.contains('modal')) {
        targetId = targetId + 'Content';
    }

    var restoreBtn = setBtnLoading(btn);
    // The form is replaced by the response, so find its modal now
    var modalEl = formEl.closest('.modal');

    fetch(formEl.getAttribute('action'), {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(formEl)
    })
    .then(function(response) {
        if (response.status === 403 && response.headers.has('X-Access-Denied')) {
            restoreBtn();
            showToast('You are not allowed to do that.', 'error');
            return null;
        }
        if (response.status === 403) {
            restoreBtn();
            ajaxGet(baseUrl + "users/login", targetId);
            return null;
        }
        return response.text();
    })
    .then(function(data) {
        if (data === null) return;
        var targetEl = document.getElementById(targetId);
        if (targetEl) {
            targetEl.innerHTML = data;
            executeScripts(targetEl);
            initAjax(targetId);
            if (targetEl.closest('.modal')) {
                hideModalSubmitButtons(targetEl);
            }
        }
    })
    .catch(function(error) {
        console.error('ajaxPostForm error:', error);
        restoreBtn();
        showToast('Could not save. Please check your connection and try again.', 'error');
    })
    .then(function() {
        // Lets handleModalSave enable the Save button again, also after a rejected save
        if (modalEl) modalEl.dispatchEvent(new CustomEvent('ajaxFormDone'));
    });
}

function ajaxNavigate(actionUrl, title, targetId) {
    if (actionUrl.indexOf(baseUrl) != 0) {
        actionUrl = baseUrl + actionUrl;
    }

    if (history.pushState) {
        var stateObj = { target: targetId, action: actionUrl };
        history.pushState(stateObj, title, actionUrl);
        ajaxGet(actionUrl, targetId);
    } else {
        window.location.assign(actionUrl);
    }
    return false;
}


function initAjaxHRef(searchId) {
    var findQuery = (searchId === undefined) ? "#content .ajaxLink" : "#" + searchId + " .ajaxLink";
    document.querySelectorAll(findQuery).forEach(function(el) {
        var targetItem = el;
        if (el.tagName !== 'A') targetItem = el.querySelector('a');
        if (!targetItem) return;

        // Avoid double-binding
        if (targetItem.dataset.ajaxBound) return;
        targetItem.dataset.ajaxBound = 'true';
        targetItem.addEventListener('click', function(e) {
            e.preventDefault();
            var targetId = this.getAttribute('targetId');

            // Check if target is a modal
            if (targetId) {
                var targetEl = document.getElementById(targetId);
                if (targetEl && targetEl.classList.contains('modal')) {
                    openModal(targetId);
                    ajaxGet(this.getAttribute('href'), targetId + 'Content');
                    return false;
                } else {
                    closeAllDropdowns();
                }
            } else {
                closeAllDropdowns();
            }

            ajaxNavigate(this.getAttribute('href'), targetId);
            return false;
        });
    });
}

function initAjaxForms(targetId) {
    var findQuery = (targetId === undefined) ? "#content form" : "#" + targetId + " form";
    document.querySelectorAll(findQuery).forEach(function(formEl) {
        // Avoid double-binding
        if (formEl.dataset.ajaxFormBound) return;
        // Allow forms to opt out of AJAX handling
        if (formEl.dataset.noAjax) return;
        formEl.dataset.ajaxFormBound = 'true';

        formEl.addEventListener('submit', function(e) {
            e.preventDefault();
            var submitter = e.submitter || this.querySelector('[type="submit"]');
            ajaxPostForm(this, submitter);
            return false;
        });
    });
}

function hideModalSubmitButtons(containerEl) {
    containerEl.querySelectorAll('input[type="submit"]').forEach(function(el) {
        el.classList.add('d-none');
        // Also hide the wrapper div (submitContainer) to remove leftover padding
        var parent = el.parentElement;
        if (parent && parent.tagName === 'DIV' && parent.children.length === 1) {
            parent.classList.add('d-none');
        }
    });
}

// Also bind forms inside modals
function initModalForms(modalId) {
    var modalEl = document.getElementById(modalId);
    if (!modalEl) return;
    var contentEl = modalEl.querySelector('.modal-body');
    if (!contentEl) return;
    // Hide form submit buttons — the modal footer Save button handles submission
    hideModalSubmitButtons(contentEl);
    contentEl.querySelectorAll('form').forEach(function(formEl) {
        if (formEl.dataset.ajaxFormBound) return;
        formEl.dataset.ajaxFormBound = 'true';
        formEl.addEventListener('submit', function(e) {
            e.preventDefault();
            ajaxPostForm(this);
            return false;
        });
    });
}


function closeAllDropdowns() {
    document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
        var dropdown = bootstrap.Dropdown.getInstance(menu.previousElementSibling);
        if (dropdown) dropdown.hide();
    });
}

/**
 * Modal Management
 */
function handleModalSave(btn) {
    var modalEl = btn.closest('.modal');
    if (!modalEl) return;
    var bodyEl = modalEl.querySelector('.modal-body');
    if (!bodyEl) return;
    var form = bodyEl.querySelector('form');
    var submitBtn = bodyEl.querySelector(':scope [type="submit"], :scope button.btn-primary');

    // Native HTML validation — loading state not set yet, no restore needed
    if (form && !form.checkValidity()) {
        form.reportValidity();
        return;
    }

    var resetSaveBtn = setBtnLoading(btn, 'Saving\u2026');

    // Reset when the request finishes, or when the modal is closed before that
    modalEl.addEventListener('ajaxFormDone', resetSaveBtn, { once: true });
    modalEl.addEventListener('hidden.bs.modal', resetSaveBtn, { once: true });

    if (form) {
        if (typeof form.requestSubmit === 'function') {
            if (submitBtn && submitBtn.form === form) {
                form.requestSubmit(submitBtn);
            } else {
                form.requestSubmit();
            }
        } else if (submitBtn) {
            submitBtn.click();
        } else {
            form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
        }
    } else {
        resetSaveBtn();
    }
}

function openModal(dialogId) {
    var modalEl = document.getElementById(dialogId);
    if (!modalEl) return;
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();

    // When content loads in a modal, bind its forms and links
    modalEl.addEventListener('shown.bs.modal', function() {
        initModalForms(dialogId);
        initAjaxHRef(dialogId + 'Content');
    }, { once: true });
}

function closeModal(dialogId) {
    var modalEl = document.getElementById(dialogId);
    if (!modalEl) return;
    var modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) modal.hide();
}

/**
 * Search Box
 */
function setupSearchBox() {
    var searchInput = document.querySelector('.searchTextBox');
    var cancelBtn = document.querySelector('.cancelBtn');

    if (!searchInput || !cancelBtn) return;

    showCancel();

    cancelBtn.addEventListener('click', function() {
        searchInput.value = '';
        showCancel();
    });

    searchInput.addEventListener('change', showCancel);
    searchInput.addEventListener('keyup', showCancel);

    searchInput.addEventListener('keydown', function(e) {
        if (e.which === 13 || e.key === 'Enter') {
            ajaxGet(window.applicationContext + '/search?term=' + this.value);
            return false;
        }
        showCancel();
    });
}

function setSearchBoxTarget(controllerName) {
    window.applicationContext = controllerName;
    var searchBox = document.querySelector('.searchTextBox');
    if (searchBox) {
        searchBox.setAttribute('placeholder', 'Search ' + controllerName);
        searchBox.focus();
    }
}

function showCancel() {
    var searchInput = document.querySelector('.searchTextBox');
    var cancelBtn = document.querySelector('.cancelBtn');
    if (!searchInput || !cancelBtn) return;

    if (searchInput.value) {
        cancelBtn.classList.add('visible');
    } else {
        cancelBtn.classList.remove('visible');
    }
}

/**
 * Fraction Convert - vanilla version
 */
function fractionConvert(element, numberError) {
    var item = (element instanceof HTMLElement) ? element : element;
    var teststring = item.value;
    var a = teststring.indexOf(",");
    if (a !== -1) {
        teststring = teststring.substring(0, a) + "." + teststring.substring(a + 1, teststring.length);
        item.value = teststring;
    }

    if (isNaN(teststring)) {
        if (teststring.indexOf("/") > 0) {
            var n, f;
            if (teststring.indexOf(" ") > 0) {
                n = teststring.substring(0, teststring.indexOf(" ") + 1);
                f = teststring.substring(teststring.indexOf(" ") + 1);
            } else {
                n = teststring.substring(0, teststring.indexOf("/") - 1);
                f = teststring.substring(teststring.indexOf("/") - 1);
            }
            if (isNaN(n)) { alert(numberError); return; }
            var newArray = f.split("/");
            if (isNaN(newArray[0])) { alert(numberError); return; }
            if (isNaN(newArray[1])) { alert(numberError); return; }
            item.value = (n * 1) + (newArray[0] / newArray[1]);
        } else {
            alert(numberError);
        }
    }
}

/**
 * Toast notifications (replaces toastr)
 */
function showToast(message, type) {
    type = type || 'success';
    var container = document.getElementById('toastContainer');
    if (!container) return;

    var iconClass = 'bi-check-circle';
    var bgClass = 'toast-cookbook';
    if (type === 'error') {
        iconClass = 'bi-exclamation-circle';
        bgClass = 'bg-danger text-white';
    } else if (type === 'warning') {
        iconClass = 'bi-exclamation-triangle';
        bgClass = 'bg-warning text-dark';
    } else if (type === 'info') {
        iconClass = 'bi-info-circle';
        bgClass = 'bg-info text-white';
    }

    var toastHtml = '<div class="toast ' + bgClass + '" role="alert" aria-live="assertive" aria-atomic="true">' +
        '<div class="toast-body d-flex align-items-center gap-2">' +
        '<i class="bi ' + iconClass + '"></i> ' + message +
        '<button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="toast" aria-label="Close"></button>' +
        '</div></div>';

    container.insertAdjacentHTML('beforeend', toastHtml);
    var toastEl = container.lastElementChild;
    var bsToast = new bootstrap.Toast(toastEl, { delay: 4000 });
    bsToast.show();

    toastEl.addEventListener('hidden.bs.toast', function() {
        toastEl.remove();
    });
}

/**
 * Autocomplete - lightweight vanilla implementation
 */
function initVanillaAutocomplete(inputEl, options) {
    if (!inputEl) return;

    var sourceUrl = options.source;
    var minLength = options.minLength || 1;
    var onSelect = options.select;
    var onChange = options.change;
    var autoFocus = options.autoFocus !== undefined ? options.autoFocus : true;

    var dropdown = null;
    var activeIndex = -1;
    var items = [];
    var debounceTimer = null;
    var lastSelectedItem = null;
    var hasTyped = false;
    var latestSearch = 0;

    // The browser's own suggestions would cover the list and fill in text without selecting an item
    inputEl.setAttribute('autocomplete', 'off');

    // Drop a search that is waiting to start or still on its way
    function cancelSearch() {
        clearTimeout(debounceTimer);
        latestSearch++;
    }

    function createDropdown() {
        if (dropdown) return;
        dropdown = document.createElement('div');
        dropdown.className = 'autocomplete-dropdown';
        inputEl.parentNode.style.position = 'relative';
        inputEl.parentNode.appendChild(dropdown);
    }

    function destroyDropdown() {
        if (dropdown) {
            dropdown.remove();
            dropdown = null;
        }
        activeIndex = -1;
        items = [];
    }

    function renderItems(data) {
        createDropdown();
        dropdown.innerHTML = '';
        items = data;
        activeIndex = autoFocus ? 0 : -1;

        data.forEach(function(item, index) {
            var div = document.createElement('div');
            div.className = 'autocomplete-item' + (index === activeIndex ? ' active' : '');
            div.textContent = item.label || item.value || item;
            div.dataset.index = index;

            div.addEventListener('mousedown', function(e) {
                e.preventDefault();
                selectItem(index);
            });

            div.addEventListener('mouseenter', function() {
                activeIndex = index;
                updateActive();
            });

            dropdown.appendChild(div);
        });
    }

    function updateActive() {
        if (!dropdown) return;
        dropdown.querySelectorAll('.autocomplete-item').forEach(function(el, i) {
            el.classList.toggle('active', i === activeIndex);
        });
    }

    function selectItem(index) {
        var item = items[index];
        if (!item) return;

        cancelSearch();
        lastSelectedItem = item;
        hasTyped = false;

        if (onSelect) {
            var result = onSelect({ target: inputEl }, { item: item });
            if (result !== false) {
                inputEl.value = item.value || item.label || item;
            }
        } else {
            inputEl.value = item.value || item.label || item;
        }
        destroyDropdown();
    }

    inputEl.addEventListener('input', function() {
        lastSelectedItem = null;
        hasTyped = true;
        cancelSearch();
        var search = latestSearch;
        var val = this.value;
        if (val.length < minLength) {
            destroyDropdown();
            return;
        }

        debounceTimer = setTimeout(function() {
            var url = sourceUrl + (sourceUrl.indexOf('?') > -1 ? '&' : '?') + 'term=' + encodeURIComponent(val);
            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (search !== latestSearch) return;
                if (data.length > 0) {
                    renderItems(data);
                } else {
                    destroyDropdown();
                }
            })
            .catch(function() {
                if (search === latestSearch) destroyDropdown();
            });
        }, 200);
    });

    inputEl.addEventListener('keydown', function(e) {
        if (!dropdown) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIndex = Math.min(activeIndex + 1, items.length - 1);
            updateActive();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIndex = Math.max(activeIndex - 1, 0);
            updateActive();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (activeIndex >= 0) {
                selectItem(activeIndex);
            }
        } else if (e.key === 'Escape') {
            destroyDropdown();
        }
    });

    inputEl.addEventListener('blur', function() {
        cancelSearch();
        setTimeout(function() {
            if (onChange && hasTyped && lastSelectedItem === null) {
                onChange({ target: inputEl }, { item: null });
            }
            destroyDropdown();
        }, 200);
    });

    // Return destroy function for cleanup
    return {
        destroy: destroyDropdown
    };
}

/**
 * Star Rating component
 */
function createStarRating(container, options) {
    options = options || {};
    var value = options.value || 0;
    var readonly = options.readonly || false;
    var maxStars = options.max || 5;
    var step = options.step || 1;
    var onRate = options.onRate;

    container.innerHTML = '';
    container.classList.add('star-rating');
    if (!readonly) container.classList.add('interactive');

    function render(currentValue) {
        container.innerHTML = '';
        for (var i = 1; i <= maxStars; i++) {
            var star = document.createElement('i');
            star.className = i <= currentValue ? 'bi bi-star-fill' : 'bi bi-star';
            star.dataset.value = i;

            if (!readonly) {
                star.addEventListener('click', function() {
                    var newVal = parseInt(this.dataset.value);
                    value = newVal;
                    render(value);
                    if (onRate) onRate(value);
                });

                star.addEventListener('mouseenter', function() {
                    var hoverVal = parseInt(this.dataset.value);
                    highlightStars(hoverVal);
                });

                star.addEventListener('mouseleave', function() {
                    highlightStars(value);
                });
            }

            container.appendChild(star);
        }
    }

    function highlightStars(val) {
        container.querySelectorAll('i').forEach(function(star) {
            var starVal = parseInt(star.dataset.value);
            star.className = starVal <= val ? 'bi bi-star-fill' : 'bi bi-star';
        });
    }

    render(value);

    return {
        getValue: function() { return value; },
        setValue: function(v) { value = v; render(v); }
    };
}

/**
 * Bootstrap Progress Bar helper
 */
function createProgressBar(container) {
    container.innerHTML =
        '<div class="progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">' +
        '<div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>' +
        '</div>' +
        '<div class="progress-label text-center mt-1 small"></div>';

    var bar = container.querySelector('.progress-bar');
    var label = container.querySelector('.progress-label');
    var max = 100;

    return {
        setMax: function(m) { max = m; },
        setValue: function(val) {
            var percent = Math.min((val / max) * 100, 100);
            bar.style.width = percent + '%';
            container.querySelector('.progress').setAttribute('aria-valuenow', percent);
        },
        setLabel: function(text) { label.textContent = text; },
        show: function() { container.style.display = ''; },
        hide: function() { container.style.display = 'none'; },
        isComplete: function() {
            return parseFloat(bar.style.width) >= 100;
        }
    };
}
