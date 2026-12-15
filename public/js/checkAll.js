function checkAll() {
    const rows = document.querySelectorAll('.check');
    const all = document.getElementById('all');

    if (!all) return;

    rows.forEach(row => {
        row.checked = all.checked;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const rows = document.querySelectorAll('.check');
    const all = document.getElementById('all');

    if (!all) return;

    // رویداد چک‌باکس "همه"
    all.addEventListener('change', checkAll);

    // رویداد تک‌تک چک‌باکس‌ها
    rows.forEach(row => {
        row.addEventListener('change', () => {
            const allChecked = [...rows].every(item => item.checked);
            all.checked = allChecked;
        });
    });
});