// let categoryIds = document.getElementById('category_ids')
// function addAttribute(el, state) {
//     let attFlag = false
//     // categoryIds.children.forEach(opt=>{
//     // if(opt.selected){
//     //     attFlag = true
//     // }
//     // })
//     for (let opt of categoryIds.children) {
//         if (opt.selected) {
//             attFlag = true
//         }
//     }
//     if (attFlag) {
//         if (state == 'create' || state == 'edit') {
//             const prefix = state == 'edit' ? 'attributes[newAttrs]' : 'attributes';
//             let div = document.createElement('div');
//             div.classList = 'flex flex-row items-center justify-between gap-4 mt-4 border border-slate-300 rounded-xl p-2';
//             // let parentElement = state == 'edit' ? el.previousElementSibling : el.parentElement.previousElementSibling;
//             let parentElement = state == 'edit' ? el.parentElement.querySelector('#parentAtt') : el.parentElement.querySelector('#parentAtt')

//             div.innerHTML = `
//                 <div class="w-full flex flex-col sm:flex-row items-center gap-4">
//                     <input type="text"
//                         class="w-full outline-none pr-3 py-3 bg-[#F9F9F9] rounded-xl focus:bg-[#f1f1f4]"
//                         placeholder="ویژگی" name="${prefix}[attribute_key][]" required>
//                     <input type="text"
//                         class="w-full outline-none pr-3 py-3 bg-[#F9F9F9] rounded-xl focus:bg-[#f1f1f4]"
//                         placeholder="مقدار ویژگی" name="${prefix}[attribute_value][]" required>
//                 </div>
//                 <button type="button"
//                     class="p-3 text-sm rounded-md bg-rose-500 hover:bg-rose-600 text-white cursor-pointer"
//                     onclick="remove(this)">
//                     <svg class="w-[20px] h-[20px]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
//   <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
// </svg>
// </button>
//             `;
//             parentElement.appendChild(div);
//             console.log(parentElement)
//         }
//     } else {
//         // alert('حداقل یک دسته انتخاب کنید')
//         showMessage('حداقل یک دسته را انتخاب کنید')
//     }
// }
// function remove(el, id) {
//     if (id) {
//         let editForm = document.getElementById('editForm')
//         let input = document.createElement('input')
//         input.setAttribute('type', 'hidden')
//         input.setAttribute('name', 'removedAttrs[]')
//         input.setAttribute('value', id)
//         editForm.appendChild(input)
//     }
//     el.parentElement.remove()
// }

// let count = document.getElementById('count')
// function calculate(state) {
//     if (state == "+") {
//         count.value++
//     }
//     if (count.value > 1) {
//         if (state == "-") {
//             count.value--
//         }
//     }
// }

// function addColor(el) {
//     let div = document.createElement('div');
//     div.classList = 'flex flex-row items-center justify-between gap-4 mt-4 border border-slate-300 rounded-xl p-2';
//     let parentElement = el.parentElement.querySelector('#parentAtt')
//     // یا اگر دکمه مستقیم بود: el.previousElementSibling

//     div.innerHTML = `
//         <div class="w-full flex flex-col sm:flex-row items-center gap-4">
//             <input type="text"
//                 class="hidden"
//                 name="attributes[attribute_key][]"
//                 value="color">
            
//                 <div class="w-full flex items-center gap-3">
//                 <input type="text"
//                     class="flex-1 outline-none pr-3 py-3 bg-[#F9F9F9] rounded-xl focus:bg-[#f1f1f4]"
//                     placeholder="انتخاب رنگ"
//                     name="color_names[]" disabled
//                     oninput="this.previousElementSibling.nextElementSibling.value = this.value">
//                 <input type="color"
//                     class="w-14 h-12 rounded-xl border border-slate-300 cursor-pointer bg-white p-1"
//                     name="attributes[attribute_value][]"
//                     value="#000000"
//                     title="انتخاب رنگ">
//             </div>
//         </div>
//         <button type="button"
//             class="p-3 text-sm rounded-md bg-rose-500 hover:bg-rose-600 text-white cursor-pointer"
//             onclick="remove(this)">
//             <svg class="w-[20px] h-[20px]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
//   <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
// </svg>

//             </button>
//     `;
//     parentElement.appendChild(div);
// }

// // categoryIds.addEventListener('change', () => {
// //     document.querySelector('#parentAtt').innerHTML = ''
// // })

(function () {
    const wrapper = document.getElementById('attrs-wrapper');
    const addBtn = document.getElementById('add-attr');
    if (!wrapper || !addBtn) return;

    const form = wrapper.closest('form');
    let index = 0;
    let attributeTypes = {}; // عنوان ویژگی => type (مثلاً color)

    const normalize = s => (s || '')
        .replace(/[\s\u200c]/g, '')
        .replace(/ي/g, 'ی')
        .replace(/ك/g, 'ک');
    const isColorTitle = title => normalize(title) === 'رنگ';

    // عنوان ویژگی‌های دسته‌بندی‌های انتخاب‌شده
    function getAttributeTitles() {
        const checkedIds = Array.from(document.querySelectorAll('.category-checkbox:checked'))
            .map(input => String(input.value));

        const raw = window.CATEGORIES || {};
        const entries = Array.isArray(raw)
            ? raw.map(c => [c && c.id, c])
            : Object.entries(raw);

        const titles = new Set();
        const types = {};

        entries.forEach(([key, cat]) => {
            if (!cat) return;
            const id = String(!Array.isArray(cat) && cat.id !== undefined ? cat.id : key);
            if (!checkedIds.includes(id)) return;

            const list = Array.isArray(cat)
                ? cat
                : (cat.attributes || cat.attribute || cat.keys || []);

            Object.values(list).forEach(attr => {
                const t = typeof attr === 'string'
                    ? attr
                    : ((attr && (attr.key || attr.title || attr.name || attr.label)) || '');
                if (!t) return;
                titles.add(String(t));
                if (attr && attr.type) types[String(t)] = String(attr.type).toLowerCase();
            });
        });

        attributeTypes = types;

        if (checkedIds.length && !titles.size && !getAttributeTitles.warned) {
            getAttributeTitles.warned = true;
            console.warn('ویژگی‌ای برای دسته‌بندی‌های انتخاب‌شده پیدا نشد. ساختار CATEGORIES:', window.CATEGORIES);
        }

        return { titles: Array.from(titles), hasCategory: checkedIds.length > 0 };
    }

    // تبدیل ویژگی‌های محصول (از سرور) به ردیف‌های {title, value}
    function toRows(list) {
        const items = Array.isArray(list) ? list : Object.values(list || {});
        const rows = [];

        items.forEach(item => {
            if (!item) return;

            const title = item.title ?? item.key ?? item.name
                ?? (item.attribute && (item.attribute.key ?? item.attribute.title)) ?? '';
            const pivot = item.pivot || {};
            const values = item.values ?? item.product_attributes ?? item.productAttributes;

            if (Array.isArray(values) && values.length) {
                // یک ویژگی با چند مقدار => برای هر مقدار یک ردیف
                values.forEach(v => rows.push({
                    title,
                    value: v !== null && typeof v === 'object' ? (v.value ?? v.name ?? '') : (v ?? '')
                }));
            } else {
                rows.push({ title, value: item.value ?? pivot.value ?? '' });
            }
        });

        return rows;
    }

    function addRow(title = '', value = '') {
        const i = index++;
        const row = document.createElement('div');
        row.className = 'attr-row';
        row.innerHTML = `
            <div class="attr-combo">
                <input type="text" name="attributes[${i}][title]" class="attr-title-input"
                       autocomplete="off" placeholder="عنوان ویژگی را بنویس یا انتخاب کن">
                <button type="button" class="attr-toggle" tabindex="-1" aria-label="نمایش لیست ویژگی‌ها">
                    <svg class="attr-arrow" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <ul class="attr-list is-hidden"></ul>
            </div>
            <div class="attr-value">
                <input type="text" name="attributes[${i}][value]" class="attr-value-input" placeholder="مقدار">
            </div>
            <button type="button" class="remove-row pf-danger" aria-label="حذف ویژگی">
                <svg class="w-[20px] h-[20px]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                </svg>
            </button>
        `;
        wrapper.appendChild(row);

        row.querySelector('.attr-title-input').value = title;
        row.querySelector('.attr-value-input').value = value;
        syncValueType(row);
    }

    function openList(row, filter) {
        const input = row.querySelector('.attr-title-input');
        const list = row.querySelector('.attr-list');
        const q = filter ? input.value.trim() : '';
        const { titles, hasCategory } = getAttributeTitles();
        const items = titles.filter(t => t.includes(q));

        list.innerHTML = '';
        if (items.length) {
            items.forEach(t => {
                const li = document.createElement('li');
                li.className = 'attr-option';
                li.textContent = t;
                list.appendChild(li);
            });
        } else {
            const li = document.createElement('li');
            li.className = 'attr-empty';
            li.textContent = hasCategory
                ? 'موردی یافت نشد؛ می‌توانی عنوان جدید را تایپ کنی.'
                : 'هنوز دسته‌بندی انتخاب نشده؛ می‌توانی عنوان را مستقیم تایپ کنی.';
            list.appendChild(li);
        }

        list.classList.remove('is-hidden');
        row.querySelector('.attr-combo').classList.add('is-open');
    }

    function closeList(row) {
        if (!row) return;
        row.querySelector('.attr-list').classList.add('is-hidden');
        row.querySelector('.attr-combo').classList.remove('is-open');
    }

    function syncValueType(row) {
        const title = row.querySelector('.attr-title-input').value;
        const valueInput = row.querySelector('.attr-value-input');

        getAttributeTitles(); // به‌روزرسانی attributeTypes
        const wantColor = isColorTitle(title) || attributeTypes[title] === 'color';
        const isColor = valueInput.type === 'color';

        if (wantColor && !isColor) {
            const old = valueInput.value;
            valueInput.type = 'color';
            valueInput.value = /^#[0-9a-f]{6}$/i.test(old) ? old : '#000000';
        } else if (!wantColor && isColor) {
            valueInput.type = 'text';
            valueInput.value = '';
        }
    }

    function pick(row, text) {
        row.querySelector('.attr-title-input').value = text;
        closeList(row);
        syncValueType(row);
        row.querySelector('.attr-value-input').focus();
    }

    // کلیک روی اینپوت: لیست کامل
    wrapper.addEventListener('click', e => {
        if (e.target.classList.contains('attr-title-input')) {
            openList(e.target.closest('.attr-row'), false);
        }
    });

    // کلیک روی فلش: باز/بسته
    wrapper.addEventListener('click', e => {
        const toggle = e.target.closest('.attr-toggle');
        if (!toggle) return;
        const row = toggle.closest('.attr-row');
        if (row.querySelector('.attr-combo').classList.contains('is-open')) {
            closeList(row);
        } else {
            row.querySelector('.attr-title-input').focus();
            openList(row, false);
        }
    });

    // تایپ: فیلتر لیست و تنظیم نوع مقدار
    wrapper.addEventListener('input', e => {
        if (e.target.classList.contains('attr-title-input')) {
            const row = e.target.closest('.attr-row');
            openList(row, true);
            syncValueType(row);
        }
    });

    // انتخاب گزینه
    wrapper.addEventListener('mousedown', e => {
        const option = e.target.closest('.attr-option');
        if (!option) return;
        e.preventDefault();
        pick(option.closest('.attr-row'), option.textContent);
    });

    // کیبورد: بالا/پایین، Enter، Escape
    wrapper.addEventListener('keydown', e => {
        const input = e.target.closest('.attr-title-input');
        if (!input) return;

        const row = input.closest('.attr-row');
        const list = row.querySelector('.attr-list');

        if (e.key === 'Escape') {
            closeList(row);
            return;
        }

        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            if (list.classList.contains('is-hidden')) openList(row, false);

            const options = Array.from(list.querySelectorAll('.attr-option'));
            if (!options.length) return;

            let current = options.findIndex(o => o.classList.contains('is-active'));
            options.forEach(o => o.classList.remove('is-active'));

            if (e.key === 'ArrowDown') {
                current = (current + 1) % options.length;
            } else {
                current = current <= 0 ? options.length - 1 : current - 1;
            }

            options[current].classList.add('is-active');
            options[current].scrollIntoView({ block: 'nearest' });
            return;
        }

        if (e.key === 'Enter') {
            e.preventDefault();
            const active = list.querySelector('.attr-option.is-active');
            if (!list.classList.contains('is-hidden') && active) {
                pick(row, active.textContent);
            } else {
                closeList(row);
            }
        }
    });

    wrapper.addEventListener('focusout', e => {
        const combo = e.target.closest('.attr-combo');
        if (combo && !combo.contains(e.relatedTarget)) {
            closeList(combo.closest('.attr-row'));
        }
    });

    // حذف ردیف
    wrapper.addEventListener('click', e => {
        const btn = e.target.closest('.remove-row');
        if (btn) btn.closest('.attr-row').remove();
    });

    // کلیک بیرون از کومبو
    document.addEventListener('click', e => {
        wrapper.querySelectorAll('.attr-row').forEach(row => {
            if (!row.querySelector('.attr-combo').contains(e.target)) closeList(row);
        });
    });

    // با تغییر دسته‌بندی، لیست‌های باز به‌روز شوند
    document.addEventListener('change', e => {
        if (!e.target.classList || !e.target.classList.contains('category-checkbox')) return;
        wrapper.querySelectorAll('.attr-row').forEach(row => {
            if (row.querySelector('.attr-combo').classList.contains('is-open')) openList(row, true);
        });
    });

    // ردیف‌های بدون عنوان ارسال نشوند
    if (form) {
        form.addEventListener('submit', () => {
            wrapper.querySelectorAll('.attr-row').forEach(row => {
                if (!row.querySelector('.attr-title-input').value.trim()) row.remove();
            });
        });
    }

    addBtn.addEventListener('click', () => addRow());

    // API برای صفحه ویرایش
    window.AttributeCombo = {
        add: addRow,
        reset() {
            wrapper.innerHTML = '';
            index = 0;
        },
        load(list) {
            this.reset();
            toRows(list).forEach(r => addRow(r.title, r.value));
        }
    };

    // در صفحه ویرایش ردیف‌ها بعد از دریافت اطلاعات محصول ساخته می‌شوند
    if (wrapper.dataset.manual === 'true') return;

    const oldRows = Array.isArray(window.OLD_ATTRIBUTES)
        ? window.OLD_ATTRIBUTES
        : Object.values(window.OLD_ATTRIBUTES || {});

    if (oldRows.length) {
        oldRows.forEach(a => addRow(a.title || '', a.value || ''));
    } else {
        addRow();
    }
})();