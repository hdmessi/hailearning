document.addEventListener('DOMContentLoaded', () => {
    const editor = document.querySelector('[data-tag-editor]');
    if (editor) {
        const name = editor.elements.name;
        const alias = editor.elements.alias;
        let customAlias = Boolean(alias.value);
        alias.addEventListener('input', () => { customAlias = Boolean(alias.value); });
        name.addEventListener('input', () => {
            if (customAlias) return;
            alias.value = name.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd').replace(/[^a-z0-9]+/g, '-').slice(0, 100).replace(/^-|-$/g, '');
        });
    }

    const form = document.querySelector('[data-tag-delete]');
    if (!form) return;
    const selectAll = form.querySelector('[data-tag-select-all]');
    const removeSelected = form.querySelector('[data-tag-delete-selected]');
    const boxes = Array.from(form.querySelectorAll('[name="id[]"]'));
    const selectedCount = () => boxes.filter((box) => box.checked).length;
    const refresh = () => {
        const count = selectedCount();
        selectAll.checked = boxes.length > 0 && count === boxes.length;
        selectAll.indeterminate = count > 0 && count < boxes.length;
        if (removeSelected) removeSelected.disabled = count === 0;
    };
    selectAll.addEventListener('change', () => {
        boxes.forEach((box) => { box.checked = selectAll.checked; });
        refresh();
    });
    boxes.forEach((box) => box.addEventListener('change', refresh));
    refresh();
    form.addEventListener('submit', (event) => {
        const count = event.submitter?.name === 'single_id' ? 1 : selectedCount();
        if (!count || !window.confirm(`Xóa ${count} thẻ? Các thẻ này sẽ được gỡ khỏi bài viết đã gắn.`)) {
            event.preventDefault();
        }
    });
});
