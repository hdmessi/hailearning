document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-blog-thumbnail]').forEach((image) => {
        const fallback = () => { image.hidden = true; image.nextElementSibling.hidden = false; };
        image.addEventListener('error', fallback);
        if (image.complete && !image.naturalWidth) fallback();
    });
    const list = document.querySelector('[data-blog-list]');
    if (list) {
        const boxes = [...list.querySelectorAll('[data-blog-select]')];
        const all = list.querySelector('[data-blog-select-all]');
        const bar = list.querySelector('[data-blog-selection]');
        const refresh = () => {
            const selected = boxes.filter((box) => box.checked).length;
            if (all) { all.checked = boxes.length > 0 && selected === boxes.length; all.indeterminate = selected > 0 && selected < boxes.length; }
            if (bar) { bar.hidden = selected === 0; bar.querySelector('[data-selected-count]').textContent = selected; }
        };
        all?.addEventListener('change', () => { boxes.forEach((box) => { box.checked = all.checked; }); refresh(); });
        boxes.forEach((box) => box.addEventListener('change', refresh));
        list.querySelector('[data-clear-selected]')?.addEventListener('click', () => { boxes.forEach((box) => { box.checked = false; }); refresh(); });
        const modal = document.querySelector('#blog-confirm');
        const form = modal.querySelector('form');
        const confirm = (action, ids, title, active) => {
            form.action = action === 'active' ? form.dataset.activeUrl : form.dataset.deleteUrl;
            const container = form.querySelector('[data-confirm-ids]'); container.replaceChildren();
            ids.forEach((id) => { const input = document.createElement('input'); input.type = 'hidden'; input.name = action === 'active' ? 'id' : 'id[]'; input.value = id; container.append(input); });
            modal.querySelector('#blog-confirm-title').textContent = action === 'deleted' ? 'Xóa bài viết?' : (active === '1' ? 'Ẩn bài viết?' : 'Xuất bản bài viết?');
            modal.querySelector('[data-confirm-description]').textContent = action === 'deleted' ? (ids.length > 1 ? `Bạn muốn xóa ${ids.length} bài viết đã chọn? Thao tác này không thể hoàn tác.` : `Bạn muốn xóa “${title}”? Thao tác này không thể hoàn tác.`) : `Bạn muốn ${active === '1' ? 'ẩn' : 'xuất bản'} “${title}”?`;
            const submit = form.querySelector('[data-confirm-submit]'); submit.disabled = false; submit.textContent = action === 'deleted' ? 'Xóa bài viết' : 'Xác nhận'; submit.classList.toggle('btn-danger', action === 'deleted'); submit.classList.toggle('btn-primary', action !== 'deleted');
            window.tabler.Modal.getOrCreateInstance(modal).show();
        };
        list.querySelectorAll('[data-blog-action]').forEach((button) => button.addEventListener('click', () => confirm(button.dataset.blogAction, [button.dataset.id], button.dataset.title, button.dataset.active)));
        list.querySelector('[data-delete-selected]')?.addEventListener('click', () => { const ids = boxes.filter((box) => box.checked).map((box) => box.value); if (ids.length) confirm('deleted', ids, '', ''); });
        form.addEventListener('submit', () => { form.querySelector('[data-confirm-submit]').disabled = true; });
        const filterForm = list.querySelector('[data-blog-filter]');
        filterForm.querySelectorAll('select').forEach((select) => {
            select.addEventListener('change', () => filterForm.requestSubmit());
        });
    }
});
