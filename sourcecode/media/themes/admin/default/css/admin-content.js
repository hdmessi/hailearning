/*
 * Dựng form soạn nội dung theo khai báo trong application/config/content.php.
 * Mỗi hàm dựng trả về { node, get, destroy }: get() đọc giá trị hiện tại để gửi về máy chủ.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-content-form]');
    if (!form) return;
    const { fields, data } = JSON.parse(form.querySelector('[data-content-source]').textContent);
    const status = form.querySelector('[data-content-status]');
    const save = form.querySelector('[type="submit"]');
    let uploads = 0;
    let dirty = form.dataset.dirty === '1';
    let submitting = false;
    let sequence = 0;

    const make = (tag, className = '', text = null) => {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== null) node.textContent = text;
        return node;
    };
    const button = (label, className, click, title = '') => {
        const node = make('button', `btn ${className}`, label);
        node.type = 'button';
        if (title) { node.title = title; node.setAttribute('aria-label', title); }
        node.addEventListener('click', click);
        return node;
    };
    const touch = () => { dirty = true; };
    const slugify = (value) => value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd')
        .replace(/[^a-z0-9]+/g, '-').slice(0, 120).replace(/^-|-$/g, '');

    const wrap = (field, control, labelFor = '') => {
        const node = make('div', 'content-field');
        const label = make(labelFor ? 'label' : 'div', 'form-label', field.label);
        if (labelFor) label.htmlFor = labelFor;
        if (field.required) label.append(make('span', 'content-required', ' *'));
        node.append(label, control);
        if (field.hint) node.append(make('div', 'form-hint', field.hint));
        return node;
    };

    async function upload(file, kind, message) {
        uploads++;
        save.disabled = true;
        try {
            message('Đang xử lý…');
            const prepared = kind === 'image' ? await window.AdminImageUpload.prepare(file) : file;
            message('Đang tải lên…');
            const body = new FormData();
            body.append('csrf', form.elements.csrf.value);
            body.append('folder', form.dataset.folder);
            body.append('file', prepared);
            const response = await fetch(`${form.dataset.uploadUrl}/${kind}`, { method: 'POST', credentials: 'same-origin', body });
            let result;
            try { result = await response.json(); } catch { throw new Error('Không tải được tệp. Kiểm tra phiên đăng nhập rồi thử lại.'); }
            if (!response.ok || !result.url) throw new Error(result.error || 'Không tải được tệp. Vui lòng thử lại.');
            message('Đã tải lên. Bấm "Lưu thay đổi" để áp dụng.');
            touch();
            return result.url;
        } catch (error) {
            message(error.message);
            return null;
        } finally {
            uploads--;
            save.disabled = uploads > 0;
        }
    }
    const picker = (kind, done) => {
        const input = make('input');
        input.type = 'file';
        input.accept = kind === 'image' ? 'image/jpeg,image/png,image/webp' : 'video/mp4';
        input.addEventListener('change', () => { if (input.files[0]) done(input.files[0]); });
        input.click();
    };

    function textField(field, value) {
        const id = `content-${++sequence}`;
        const input = make(field.type === 'area' ? 'textarea' : 'input', 'form-control');
        if (field.type === 'area') input.rows = 3;
        else input.type = field.type === 'date' || field.type === 'number' ? field.type : 'text';
        if (field.type === 'number') { input.min = 0; input.step = 1; }
        if (field.max && field.type !== 'number') input.maxLength = field.max;
        input.id = id;
        input.value = value ?? '';
        return { node: wrap(field, input, id), input, get: () => input.value };
    }

    function boolField(field, value) {
        const label = make('label', 'form-check form-switch');
        const input = make('input', 'form-check-input');
        input.type = 'checkbox';
        input.checked = Boolean(value);
        label.append(input, make('span', 'form-check-label', field.label));
        const node = make('div', 'content-field');
        node.append(label);
        return { node, get: () => input.checked };
    }

    function selectField(field, value) {
        const id = `content-${++sequence}`;
        const input = make('select', 'form-select');
        input.id = id;
        Object.entries(field.options).forEach(([key, label]) => input.append(new Option(label, key, false, String(value) === key)));
        return { node: wrap(field, input, id), get: () => input.value };
    }

    function checksField(field, value) {
        const box = make('div', 'content-checks');
        const inputs = Object.entries(field.options).map(([key, label]) => {
            const row = make('label', 'form-check');
            const input = make('input', 'form-check-input');
            input.type = 'checkbox';
            input.value = key;
            input.checked = value.includes(Number(key));
            row.append(input, make('span', 'form-check-label', label));
            box.append(row);
            return input;
        });
        if (!inputs.length) box.append(make('p', 'content-empty', 'Chưa có mục nào.'));
        return { node: wrap(field, box), get: () => inputs.filter((input) => input.checked).map((input) => Number(input.value)) };
    }

    function mediaField(field, value) {
        const kind = field.type;
        const row = make('div', 'content-image');
        const preview = make('div', 'content-image-preview');
        const actions = make('div', 'content-image-actions');
        const buttons = make('div', 'content-image-buttons');
        const path = make('input', 'form-control');
        path.type = 'text';
        path.value = value || '';
        path.placeholder = '/uploads/…';
        path.setAttribute('aria-label', `Đường dẫn ${field.label}`);
        const message = make('div', 'form-hint');
        message.setAttribute('role', 'status');
        const refresh = () => {
            preview.replaceChildren();
            if (!path.value.startsWith('/')) { preview.textContent = kind === 'image' ? 'Chưa có ảnh' : 'Chưa có video'; return; }
            const media = make(kind === 'image' ? 'img' : 'video');
            media.src = path.value;
            media.addEventListener('error', () => { preview.textContent = 'Không mở được tệp'; });
            preview.append(media);
        };
        path.addEventListener('change', refresh);
        buttons.append(
            button(kind === 'image' ? 'Chọn ảnh' : 'Chọn video', 'btn-sm', () => picker(kind, async (file) => {
                const url = await upload(file, kind, (text) => { message.textContent = text; });
                if (url) { path.value = url; refresh(); }
            })),
            button('Bỏ', 'btn-sm', () => { path.value = ''; message.textContent = ''; refresh(); touch(); }),
        );
        actions.append(buttons, path, message);
        row.append(preview, actions);
        refresh();
        return { node: wrap(field, row), get: () => path.value.trim() };
    }

    function htmlField(field, value) {
        const id = `content-${++sequence}`;
        const input = make('textarea', 'form-control');
        input.id = id;
        input.rows = 10;
        input.value = value || '';
        const box = make('div');
        const message = make('div', 'form-hint');
        message.setAttribute('role', 'status');
        const insert = button('Chèn ảnh vào nội dung', 'btn-sm mb-2', () => picker('image', async (file) => {
            const url = await upload(file, 'image', (text) => { message.textContent = text; });
            if (!url) return;
            const html = `<img src="${url}" alt="">`;
            const editor = window.tinymce?.get(id);
            if (editor?.initialized) editor.insertContent(html); else input.value += `\n${html}`;
        }));
        box.append(insert, input, message);
        const node = wrap(field, box);
        let observer = null;
        const start = () => {
            window.tinymce.baseURL = form.dataset.editorUrl;
            window.tinymce.init({
                selector: `#${id}`, theme: 'modern', menubar: false, convert_urls: false, height: 340,
                plugins: 'lists link image table code fullscreen textcolor paste',
                toolbar: 'undo redo | styleselect | bold italic underline | forecolor | alignleft aligncenter alignright alignjustify | bullist numlist | link image table | code fullscreen',
                content_css: form.dataset.editorCss,
                setup: (editor) => editor.on('change keyup', touch),
            });
        };
        if (window.tinymce) {
            // Chỉ mở trình soạn thảo khi ô hiện trên màn hình; trang Chính sách có nhiều ô nằm trong mục đang đóng.
            observer = new IntersectionObserver((entries) => {
                if (!entries.some((entry) => entry.isIntersecting)) return;
                observer.disconnect();
                start();
            }, { rootMargin: '300px' });
            observer.observe(input);
        }
        return {
            node,
            get: () => { const editor = window.tinymce?.get(id); return editor?.initialized ? editor.getContent() : input.value; },
            destroy: () => { observer?.disconnect(); window.tinymce?.get(id)?.remove(); },
        };
    }

    function groupBody(children, value, target) {
        const parts = Object.entries(children).map(([key, field]) => [key, field, render(field, value?.[key])]);
        parts.forEach(([, , part]) => target.append(part.node));
        linkSlugs(parts);
        return {
            parts,
            get: () => Object.fromEntries(parts.map(([key, , part]) => [key, part.get()])),
            destroy: () => parts.forEach(([, , part]) => part.destroy?.()),
        };
    }

    function linkSlugs(parts) {
        parts.forEach(([, field, part]) => {
            const source = parts.find(([key]) => key === (field.type === 'slug' ? field.from || 'title' : null))?.[2].input;
            if (!source) return;
            let custom = Boolean(part.input.value);
            part.input.addEventListener('input', () => { custom = Boolean(part.input.value); });
            source.addEventListener('input', () => { if (!custom) part.input.value = slugify(source.value); });
        });
    }

    function groupField(field, value) {
        const node = make('section', 'card content-group');
        const header = make('div', 'card-header');
        header.append(make('h2', 'card-title', field.label));
        const target = make('div', 'card-body');
        const body = groupBody(field.fields, value, target);
        node.append(header, target);
        return { node, get: body.get, destroy: body.destroy };
    }

    function listField(field, value) {
        const box = make('div', 'content-list');
        const rows = make('div');
        const max = field.max || 60;
        let items = [];
        const read = () => items.map((item) => item.get());
        const build = (values, open = -1) => {
            items.forEach((item) => item.destroy?.());
            rows.replaceChildren();
            items = values.map((itemValue, index) => buildItem(itemValue, index, values.length, index === open));
            items.forEach((item) => rows.append(item.node));
            if (!items.length) rows.append(make('p', 'content-empty', 'Chưa có mục nào.'));
            add.disabled = items.length >= max;
        };
        const change = (index, action) => {
            const values = read();
            if (action === 'remove') values.splice(index, 1);
            else {
                const target = index + (action === 'up' ? -1 : 1);
                [values[index], values[target]] = [values[target], values[index]];
            }
            touch();
            build(values);
        };
        const tools = (index, total) => {
            const node = make('div', 'content-tools');
            const act = (action) => (event) => {
                event.preventDefault();
                if (action === 'remove' && !window.confirm('Xóa mục này?')) return;
                change(index, action);
            };
            const up = button('↑', '', act('up'), 'Chuyển lên');
            const down = button('↓', '', act('down'), 'Chuyển xuống');
            up.disabled = index === 0;
            down.disabled = index === total - 1;
            node.append(up, down, button('×', 'btn-outline-danger', act('remove'), 'Xóa'));
            return node;
        };
        const buildItem = (itemValue, index, total, open) => {
            if (!field.fields) {
                const part = render(field.of, itemValue);
                const node = make('div', 'content-line');
                node.append(part.node, tools(index, total));
                return { node, get: part.get, destroy: part.destroy };
            }
            const node = make('details', 'content-item');
            node.open = open;
            const summary = make('summary');
            const title = make('span', 'content-item-title');
            const target = make('div', 'content-item-body');
            const body = groupBody(field.fields, itemValue, target);
            const titleInput = body.parts.find(([key]) => key === field.title)?.[2].input;
            const refresh = () => { title.textContent = `${index + 1}. ${titleInput?.value || field.label}`; };
            titleInput?.addEventListener('input', refresh);
            refresh();
            summary.append(title, tools(index, total));
            node.append(summary, target);
            return { node, get: body.get, destroy: body.destroy };
        };
        const blank = () => {
            if (!field.fields) return '';
            return Object.fromEntries(Object.entries(field.fields).map(([key, child]) => [key,
                child.type === 'list' || child.type === 'checks' ? [] : child.type === 'group' ? {} : child.type === 'select' ? Object.keys(child.options)[0] : '']));
        };
        const add = button('+ Thêm mục', 'btn-sm', () => { const values = read(); values.push(blank()); touch(); build(values, values.length - 1); });
        box.append(rows, add);
        build(Array.isArray(value) ? value : []);
        return { node: wrap(field, box), get: read, destroy: () => items.forEach((item) => item.destroy?.()) };
    }

    function render(field, value) {
        switch (field.type) {
            case 'group': return groupField(field, value);
            case 'list': return listField(field, value);
            case 'bool': return boolField(field, value);
            case 'select': return selectField(field, value);
            case 'checks': return checksField(field, value || []);
            case 'image': case 'video': return mediaField(field, value);
            case 'html': return htmlField(field, value);
            default: return textField(field, value);
        }
    }

    // Ô đơn lẻ liền nhau được gom chung một thẻ; nhóm giữ thẻ riêng.
    const columns = { main: form.querySelector('[data-content-main]'), aside: form.querySelector('[data-content-aside]') };
    const open = {};
    const parts = Object.entries(fields).map(([key, field]) => {
        const part = render(field, data[key]);
        const side = field.aside ? 'aside' : 'main';
        if (field.type === 'group') {
            columns[side].append(part.node);
            open[side] = null;
        } else {
            if (!open[side]) {
                const card = make('section', 'card content-group');
                open[side] = make('div', 'card-body');
                card.append(open[side]);
                columns[side].append(card);
            }
            open[side].append(part.node);
        }
        return [key, field, part];
    });
    linkSlugs(parts);

    form.addEventListener('input', touch);
    form.addEventListener('change', touch);
    form.addEventListener('submit', (event) => {
        if (uploads || submitting) { event.preventDefault(); return; }
        form.elements.data.value = JSON.stringify(Object.fromEntries(parts.map(([key, , part]) => [key, part.get()])));
        submitting = true;
        save.disabled = true;
        status.textContent = 'Đang lưu…';
    });
    window.addEventListener('beforeunload', (event) => { if (dirty && !submitting) event.preventDefault(); });
    window.addEventListener('pageshow', () => { submitting = false; save.disabled = uploads > 0; status.textContent = ''; });
});
