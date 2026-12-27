/*
 * Admin > Menus. Each menu is one flat list of rows; a row with data-depth="1" is a sub-item of the
 * nearest row above it with a depth of 0. Every move and switch is saved straight away.
 */
(function () {
    var builder = document.querySelector('[data-menu-builder]');

    if (!builder) {
        return;
    }

    /** How far a link has to be dragged sideways to go under the link above it, or out again. */
    var INDENT_DISTANCE = 28;

    var lists = Array.from(builder.querySelectorAll('[data-menu-list]'));

    /* ---------- Reading the lists ---------- */

    function rows(list) {
        return Array.from(list.querySelectorAll(':scope > .menu-row'));
    }

    function isSubItem(row) {
        return row.dataset.depth === '1';
    }

    function subItems(row) {
        var found = [];
        var next = row.nextElementSibling;

        while (!isSubItem(row) && next && isSubItem(next)) {
            found.push(next);
            next = next.nextElementSibling;
        }

        return found;
    }

    /** The nearest top-level row above: the parent of a sub-item, or the one a link would go under. */
    function linkAbove(row) {
        var above = row.previousElementSibling;

        while (above && isSubItem(above)) {
            above = above.previousElementSibling;
        }

        return above;
    }

    function hasSubItems(list) {
        return list.dataset.menuList === 'header';
    }

    function lastOf(row) {
        return subItems(row).pop() || row;
    }

    function order(list) {
        var items = [];
        var parent = null;
        var position = 0;
        var subPosition = 0;

        rows(list).forEach(function (row) {
            if (isSubItem(row)) {
                items.push({ id: Number(row.dataset.id), parent_id: Number(parent.dataset.id), order: ++subPosition });

                return;
            }

            parent = row;
            subPosition = 0;
            items.push({ id: Number(row.dataset.id), parent_id: null, order: ++position });
        });

        return items;
    }

    /* ---------- Saving ---------- */

    var status = document.querySelector('[data-menu-status]');
    var statusTimer;
    var queue = Promise.resolve();

    function setStatus(state, icon, text) {
        clearTimeout(statusTimer);
        status.dataset.state = state;
        status.innerHTML = '<i class="bi ' + icon + '" aria-hidden="true"></i> ' + text;

        if (state === 'saved') {
            statusTimer = setTimeout(function () { status.textContent = ''; }, 3000);
        }
    }

    /** One at a time, so a quick second move can never be overtaken by the first. */
    function save(url, method, body) {
        setStatus('saving', 'bi-arrow-repeat', 'Saving…');

        queue = queue.then(function () {
            return fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': builder.dataset.csrf },
                body: JSON.stringify(body),
            });
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('Status ' + response.status);
            }

            setStatus('saved', 'bi-check2-circle', 'Saved');
        }).catch(function () {
            setStatus('error', 'bi-exclamation-circle', 'Not saved. Loading the last saved menus again…');
            setTimeout(function () { window.location.reload(); }, 2500);
        });
    }

    /* ---------- Keeping rows up to date after a change ---------- */

    function refresh(list) {
        rows(list).forEach(function (row) {
            var above = linkAbove(row);
            var children = subItems(row);
            var previous = row.previousElementSibling;
            var next = row.nextElementSibling;
            var allowed = {
                up: isSubItem(row) ? isSubItem(previous) : !!previous,
                down: isSubItem(row) ? !!next && isSubItem(next) : !!lastOf(row).nextElementSibling,
                nest: hasSubItems(list) && !isSubItem(row) && !!previous && children.length === 0,
                unnest: isSubItem(row),
            };

            row.classList.toggle('is-parent-off', isSubItem(row) && above.classList.contains('is-off'));

            row.querySelectorAll('[data-menu-move]').forEach(function (button) {
                button.hidden = !allowed[button.dataset.menuMove];
            });
            row.querySelectorAll('[data-menu-above]').forEach(function (name) {
                name.textContent = above ? above.dataset.name : '';
            });
            row.querySelector('[data-confirm]').dataset.confirm = children.length === 0
                ? 'Delete “' + row.dataset.name + '”?'
                : 'Delete “' + row.dataset.name + '” and its ' + (children.length === 1 ? 'sub-item' : children.length + ' sub-items') + '?';
        });
    }

    function settle(list, row) {
        refresh(list);
        row.classList.remove('is-moved');
        void row.offsetWidth;
        row.classList.add('is-moved');
        save(builder.dataset.reorderUrl, 'POST', { items: order(list) });
    }

    /* ---------- Moving with the row's menu ---------- */

    var moves = {
        up: function (row) {
            var target = isSubItem(row) ? row.previousElementSibling : linkAbove(row);

            target.before(row, ...subItems(row));
        },
        down: function (row) {
            var block = [row].concat(subItems(row));
            var target = block[block.length - 1].nextElementSibling;

            (isSubItem(row) ? target : lastOf(target)).after(...block);
        },
        nest: function (row) {
            row.dataset.depth = '1';
        },
        unnest: function (row) {
            lastOf(linkAbove(row)).after(row);
            row.dataset.depth = '0';
        },
    };

    /* ---------- Dragging ---------- */

    function makeSortable(list) {
        var row, held, startX, currentX, startDepth, before;

        /** Sideways movement picks the level, within what makes sense for the place the link is over. */
        function setLevel() {
            var distance = currentX - startX;
            var next = row.nextElementSibling;
            var depth = startDepth;

            if (distance > INDENT_DISTANCE) {
                depth = 1;
            } else if (distance < -INDENT_DISTANCE) {
                depth = 0;
            }

            if (held.length === 0 && next && isSubItem(next)) {
                depth = 1;
            }

            if (!hasSubItems(list) || held.length > 0 || !row.previousElementSibling) {
                depth = 0;
            }

            row.dataset.depth = String(depth);
        }

        function follow(event) {
            currentX = event.clientX;
            setLevel();
        }

        Sortable.create(list, {
            handle: '.menu-handle',
            draggable: '.menu-row',
            animation: 150,
            forceFallback: true,
            fallbackOnBody: true,
            fallbackTolerance: 3,
            ghostClass: 'menu-ghost',
            dragClass: 'menu-drag',
            onStart: function (event) {
                var origin = event.originalEvent;

                row = event.item;
                before = JSON.stringify(order(list));
                held = subItems(row);
                startDepth = Number(row.dataset.depth);
                startX = currentX = (origin.touches ? origin.touches[0] : origin).clientX;
                held.forEach(function (child) { child.remove(); });
                list.classList.add('is-dragging');
                document.addEventListener('pointermove', follow);
            },
            onChange: setLevel,
            onEnd: function () {
                document.removeEventListener('pointermove', follow);
                setLevel();
                list.classList.remove('is-dragging');

                // Dropped between a link and its sub-items: they stay together, so it goes after them
                if (!isSubItem(row) && subItems(row).length > 0) {
                    lastOf(row).after(row);
                }

                row.after(...held);

                if (JSON.stringify(order(list)) !== before) {
                    settle(list, row);
                }
            },
        });
    }

    /* ---------- Adding and editing ---------- */

    var dialog = document.getElementById('menu-dialog');
    var form = dialog.querySelector('form');
    var linkSelect = form.querySelector('#menu-link');
    var addressField = form.querySelector('[data-menu-address]');
    var placeField = form.querySelector('[data-menu-place]');
    var placeLocked = form.querySelector('[data-menu-place-locked]');
    var suggestedName = '';

    function chosenLink() {
        return linkSelect.selectedOptions[0];
    }

    function findLink(link) {
        var options = Array.from(linkSelect.options);

        return options.find(function (option) {
            return option.dataset.type === link.type && (link.type === 'custom'
                ? !!option.dataset.url && option.dataset.url === link.url
                : (option.dataset.typeId || '') === String(link.typeId || ''));
        }) || options.find(function (option) {
            return option.value === (link.type === 'custom' ? 'address' : '');
        });
    }

    function syncLink() {
        var option = chosenLink();
        var isAddress = option.value === 'address';

        form.elements.type.value = option.dataset.type;
        form.elements.type_id.value = option.dataset.typeId || '';
        addressField.hidden = !isAddress;
        form.elements.url.required = isAddress;

        if (!isAddress) {
            form.elements.url.value = option.dataset.url || '';
        }
    }

    function fillPlaces(list, row, parentId) {
        var isLocked = !!row && subItems(row).length > 0;
        var select = form.elements.parent_id;

        placeField.hidden = !hasSubItems(list);
        placeLocked.hidden = !isLocked;
        select.disabled = !hasSubItems(list) || isLocked;
        select.replaceChildren(new Option('In the bar itself', ''));

        rows(list).filter(function (other) { return !isSubItem(other) && other !== row; }).forEach(function (other) {
            select.add(new Option('Under “' + other.dataset.name + '”', other.dataset.id, false, other.dataset.id === String(parentId || '')));
        });
    }

    function openDialog(list, row, values) {
        var place = hasSubItems(list) ? 'top menu' : 'footer';

        form.action = row ? row.dataset.updateUrl : dialog.dataset.storeUrl;
        form.elements._method.value = row ? 'PUT' : 'POST';
        form.elements.menu.value = row ? row.dataset.id : '';
        form.elements.location.value = list.dataset.menuList;
        dialog.querySelector('.modal-title').textContent = row ? 'Edit link' : 'Add a link to the ' + place;
        form.querySelector('[data-menu-submit]').textContent = row ? 'Save changes' : 'Add link';
        linkSelect.querySelector('[value="none"]').hidden = !hasSubItems(list);

        findLink(values).selected = true;
        form.elements.url.value = values.url || '';
        form.elements.name.value = values.name || '';
        suggestedName = '';
        fillPlaces(list, row, values.parentId);
        syncLink();

        bootstrap.Modal.getOrCreateInstance(dialog).show();
    }

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach(function (field) { field.classList.remove('is-invalid'); });
    }

    linkSelect.addEventListener('change', function () {
        var name = chosenLink().dataset.name || '';

        // Suggest the usual name, but never replace one that was typed
        if (form.elements.name.value === suggestedName) {
            form.elements.name.value = suggestedName = name;
        }

        syncLink();
    });

    dialog.addEventListener('shown.bs.modal', function () {
        (form.querySelector('.is-invalid') || linkSelect).focus();
    });

    /* ---------- Clicks and switches ---------- */

    builder.addEventListener('click', function (event) {
        var button = event.target.closest('[data-menu-add], [data-menu-edit], [data-menu-move]');

        if (!button) {
            return;
        }

        if (button.dataset.menuAdd) {
            clearErrors();
            openDialog(builder.querySelector('[data-menu-list="' + button.dataset.menuAdd + '"]'), null, { type: '' });

            return;
        }

        var row = button.closest('.menu-row');
        var list = row.closest('[data-menu-list]');

        if (button.dataset.menuMove) {
            moves[button.dataset.menuMove](row);
            settle(list, row);
            row.querySelector('.row-actions-toggle').focus();

            return;
        }

        clearErrors();
        openDialog(list, row, {
            type: row.dataset.type,
            typeId: row.dataset.typeId,
            url: row.dataset.url,
            name: row.dataset.name,
            parentId: isSubItem(row) ? linkAbove(row).dataset.id : null,
        });
    });

    builder.addEventListener('change', function (event) {
        if (!event.target.matches('[data-menu-visible]')) {
            return;
        }

        var row = event.target.closest('.menu-row');

        row.classList.toggle('is-off', !event.target.checked);
        refresh(row.closest('[data-menu-list]'));
        save(row.dataset.visibilityUrl, 'PUT', { is_active: event.target.checked });
    });

    /* ---------- Start ---------- */

    lists.forEach(function (list) {
        refresh(list);

        if (window.Sortable) {
            makeSortable(list);
        }
    });

    if (dialog.dataset.reopen) {
        var rejected = JSON.parse(dialog.dataset.reopen);
        var rejectedRow = rejected.menu ? builder.querySelector('.menu-row[data-id="' + rejected.menu + '"]') : null;

        openDialog(
            rejectedRow ? rejectedRow.closest('[data-menu-list]') : builder.querySelector('[data-menu-list="' + (rejected.location || 'header') + '"]'),
            rejectedRow,
            rejected,
        );
    }
})();
