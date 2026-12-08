
(function () {
    const list = document.getElementById('attributes-list');
    const count = document.getElementById('attributes-count');
    const tmpl = document.getElementById('attribute-row-template');
    const toFa = n => n.toString().replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);

    // اسم فیلدها رو دوباره ایندکس می‌کنه: attributes[0][key], attributes[0][type], ...
    function refresh() {
        const rows = list.querySelectorAll('.attribute-row');
        rows.forEach((row, i) => {
            row.querySelectorAll('[data-field]').forEach(el => {
                el.name = `attributes[${i}][${el.dataset.field}]`;
            });
        });
        count.textContent = toFa(rows.length) + ' مورد';
    }

    function addRow(data = {}) {
        const row = tmpl.content.firstElementChild.cloneNode(true);
        row.querySelector('[data-field="id"]').value = data.id ?? '';
        row.querySelector('[data-field="key"]').value = data.key ?? '';
        // row.querySelector('[data-field="type"]').value = data.type ?? 'text';
        row.querySelector('.remove-attribute-btn').addEventListener('click', () => {
            row.remove();
            refresh();
        });
        list.appendChild(row);
        refresh();
        return row;
    }

    document.getElementById('add-attribute-btn').addEventListener('click', () => {
        addRow().querySelector('[data-field="key"]').focus();
    });

    // بعد از خطای ولیدیشن، ردیف‌هایی که کاربر پر کرده بود برمی‌گردن
    (window.OLD_ATTRS || []).forEach(a => addRow(a));
})();
