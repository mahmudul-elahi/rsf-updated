/*
 * Turns every [data-keyword-field] text box into a list of tags. The box itself stays in the form, hidden,
 * and always holds the keywords as one comma-separated text.
 */
(() => {
    const split = (text) => text.split(/[,\n\r\t]+/).map((keyword) => keyword.trim().replace(/\s+/g, ' ')).filter(Boolean);

    document.querySelectorAll('[data-keyword-field]').forEach((field) => {
        const max = field.maxLength > 0 ? field.maxLength : Infinity;
        const box = document.createElement('div');
        const input = document.createElement('input');
        const footer = document.createElement('div');
        const status = document.createElement('span');
        const clear = document.createElement('button');
        let keywords = [];

        box.className = 'form-control keyword-box';
        box.classList.toggle('is-invalid', field.classList.contains('is-invalid'));

        input.type = 'text';
        input.id = field.id;
        input.className = 'keyword-input';
        input.dir = 'auto';
        input.autocomplete = 'off';
        input.setAttribute('aria-describedby', field.getAttribute('aria-describedby') ?? '');

        footer.className = 'keyword-footer';
        status.setAttribute('role', 'status');
        clear.type = 'button';
        clear.className = 'keyword-clear';
        clear.textContent = 'Remove all';
        footer.append(status, clear);

        const render = (message = '') => {
            box.querySelectorAll('.keyword-tag').forEach((tag) => tag.remove());

            keywords.forEach((keyword, index) => {
                const tag = document.createElement('span');
                const text = document.createElement('bdi');
                const remove = document.createElement('button');
                const icon = document.createElement('i');

                tag.className = 'keyword-tag';
                text.textContent = keyword;
                remove.type = 'button';
                remove.setAttribute('aria-label', `Remove ${keyword}`);
                icon.className = 'bi bi-x';
                icon.setAttribute('aria-hidden', 'true');
                remove.append(icon);
                remove.addEventListener('click', () => {
                    keywords.splice(index, 1);
                    render(`Removed: ${keyword}`);
                    input.focus();
                });
                tag.append(text, remove);
                box.insertBefore(tag, input);
            });

            field.value = keywords.join(', ');
            input.placeholder = keywords.length ? '' : 'Type a keyword and press Enter';
            status.textContent = message || (keywords.length ? `${keywords.length} ${keywords.length === 1 ? 'keyword' : 'keywords'}` : '');
            clear.hidden = keywords.length < 2;
        };

        /** Adds what was typed. Repeated keywords are skipped; text that no longer fits stays in the box. */
        const add = (text) => {
            const left = [];
            let message = '';

            split(text).forEach((keyword) => {
                if (keywords.some((existing) => existing.toLowerCase() === keyword.toLowerCase())) {
                    message = `Already added: ${keyword}`;
                } else if ([...keywords, keyword].join(', ').length > max) {
                    left.push(keyword);
                    message = `No room left: all keywords together can be ${max} characters.`;
                } else {
                    keywords.push(keyword);
                }
            });

            input.value = left.join(', ');
            render(message);
        };

        input.addEventListener('keydown', (event) => {
            // A phone or language keyboard that is still composing a word uses Enter itself
            if (event.isComposing) {
                return;
            }

            if (event.key === 'Enter') {
                event.preventDefault();
                add(input.value);
            } else if (event.key === 'Backspace' && input.value === '' && keywords.length) {
                event.preventDefault();
                const removed = keywords.pop();
                render(`Removed: ${removed}`);
            }
        });
        // Typed commas, also from phones that do not report the key
        input.addEventListener('input', (event) => {
            if (!event.isComposing && input.value.includes(',')) {
                add(input.value);
            }
        });
        input.addEventListener('paste', (event) => {
            const text = event.clipboardData?.getData('text') ?? '';

            if (/[,\n\r\t]/.test(text)) {
                event.preventDefault();
                add(`${input.value}${text}`);
            }
        });
        // A last keyword without Enter is saved too. The save button waits for the submit below, or it would move away under the click.
        input.addEventListener('blur', (event) => event.relatedTarget?.type !== 'submit' && input.value.trim() && add(input.value));
        field.form?.addEventListener('submit', () => input.value.trim() && add(input.value));
        box.addEventListener('click', (event) => event.target === box && input.focus());
        clear.addEventListener('click', () => {
            keywords = [];
            render('All keywords removed');
            input.focus();
        });

        const saved = field.value;
        field.removeAttribute('id');
        field.type = 'hidden';
        box.append(input);
        field.after(box);
        (box.parentElement.querySelector('.form-text') ?? box).after(footer);

        // Saved keywords are shown even when they are longer than the limit, so nothing disappears unseen
        keywords = [...new Set(split(saved))];
        render();
    });
})();
