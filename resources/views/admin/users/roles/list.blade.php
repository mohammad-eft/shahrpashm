@extends('admin.app.dashboard')

@section('title','لیست نقش‌ها')
@section('content')

<div class="w-full" id="table">

    <!-- ===== هدر لیست ===== -->
    <div class="mb-6 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-[#344B43]">لیست نقش‌ها</h2>
            <p class="mt-1 text-sm text-[#87978F]">مدیریت نقش‌های کاربری و دسترسی‌ها</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <span class="vafadar-counter inline-flex items-center gap-2 rounded-full border border-[#E9E2D9] bg-[#f8f9fb] px-4 py-1.5 text-[13px] font-bold text-[#87978F] max-[480px]:px-2.5 max-[480px]:py-1 max-[480px]:text-[11px]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                {{ count($roles) }} نقش
            </span>
            <a href="{{route('role.create')}}"
                class="vafadar-add-btn inline-flex items-center gap-2 rounded-[11px] bg-[#4C6B62] px-5 py-2.5 text-sm font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#3B554D] hover:shadow-[0_8px_18px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-[0.97]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                نقش جدید
            </a>
        </div>
    </div>

    <!-- ===== کارت جدول ===== -->
    <div class="vafadar-table-card overflow-hidden rounded-[20px] border border-[#E9E2D9] bg-[#FCFCFC] shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)]">

        <!-- ===== نوار جستجو ===== -->
        <div class="border-b border-[#F0EAE2] p-4">
            <div class="vafadar-search-wrap relative">
                <svg class="search-icon absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-[#87978F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchRole" placeholder="جستجوی نقش‌ها..."
                    class="vafadar-search w-full max-w-[300px] rounded-xl border border-[#E9E2D9] bg-[#f8f9fb] py-2.5 pl-11 pr-4 text-sm text-[#344B43] outline-none transition-all duration-300 placeholder:text-[#87978F] focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12 max-[768px]:max-w-full max-[768px]:text-[13px]">
            </div>
        </div>

        <!-- ===== جدول ===== -->
        <div class="vafadar-table-wrap overflow-x-auto [&::-webkit-scrollbar]:h-1 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-[#87978F] [&::-webkit-scrollbar-track]:bg-transparent">
            <table class="w-full" id="roleTable">
                <thead class="vafadar-table-header border-b-2 border-[#E9E2D9] bg-[#f8f9fb]">
                    <tr>
                        <th class="px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]" style="width: 60px;">ردیف</th>
                        <th class="px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">عنوان فارسی</th>
                        <th class="hidden px-5 py-4 text-right text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] sm:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">عنوان انگلیسی</th>
                        <th class="px-5 py-4 text-center text-[11px] font-bold uppercase tracking-[0.5px] text-[#87978F] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[10px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-[9px]">عملیات</th>
                    </tr>
                </thead>
                <tbody id="roleTableBody">
                    @forelse($roles as $role)
                    <tr class="vafadar-table-row border-b border-[#E9E2D9] transition-all duration-300 last:border-b-0 hover:bg-[#f8f9fb] hover:-translate-x-1"
                        data-id="{{$role->id}}" data-fa="{{$role->fa_title}}" data-ea="{{$role->en_title}}">
                        <td class="px-5 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <span class="vafadar-role-badge inline-flex items-center gap-1.5 rounded-full border border-[#E9E2D9] bg-[#f8f9fb] px-3.5 py-1 text-xs font-semibold text-[#87978F]">{{$role->id}}</span>
                        </td>
                        <td class="px-5 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <span class="font-semibold text-[#344B43]">{{$role->fa_title}}</span>
                        </td>
                        <td class="hidden px-5 py-3.5 align-middle text-sm text-[#344B43] sm:table-cell max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <code class="rounded bg-[#f8f9fb] px-2 py-1 text-sm text-[#87978F]">{{$role->en_title}}</code>
                        </td>
                        <td class="px-5 py-3.5 align-middle text-sm text-[#344B43] max-[768px]:px-3 max-[768px]:py-2.5 max-[768px]:text-[13px] max-[480px]:px-2 max-[480px]:py-2 max-[480px]:text-xs">
                            <div class="vafadar-action-group flex flex-wrap items-center justify-center gap-1.5">
                                <div onclick="showUsers({{$role->id}})" title="مشاهده کاربران"
                                    class="vafadar-action-btn users inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-[10px] border border-[#E9E2D9] bg-[#f8f9fb] px-3.5 py-[7px] text-xs font-semibold text-[#87978F] transition-all duration-300 hover:-translate-y-0.5 hover:border-[#4C6B62] hover:bg-[#4C6B62] hover:text-white hover:shadow-[0_4px_16px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-95 max-[768px]:px-2.5 max-[768px]:py-1.5 max-[768px]:text-[11px] max-[480px]:px-2 max-[480px]:py-1 max-[480px]:text-[10px]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    <span class="hidden sm:inline">کاربران</span>
                                </div>
                                <div onclick="showPermisions({{$role->id}})" title="مشاهده دسترسی‌ها"
                                    class="vafadar-action-btn permissions inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-[10px] border border-[#E9E2D9] bg-[#f8f9fb] px-3.5 py-[7px] text-xs font-semibold text-[#87978F] transition-all duration-300 hover:-translate-y-0.5 hover:border-[#4C6B62] hover:bg-[#4C6B62] hover:text-white hover:shadow-[0_4px_16px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-95 max-[768px]:px-2.5 max-[768px]:py-1.5 max-[768px]:text-[11px] max-[480px]:px-2 max-[480px]:py-1 max-[480px]:text-[10px]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    <span class="hidden sm:inline">دسترسی‌ها</span>
                                </div>
                                <button onclick="editForm({{$role->id}} , {{$permisions}})" title="ویرایش نقش"
                                    class="vafadar-action-btn edit inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#4C6B62] bg-[#4C6B62] px-3.5 py-[7px] text-xs font-semibold text-white transition-all duration-300 hover:-translate-y-0.5 hover:shadow-[0_4px_16px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-95 max-[768px]:px-2.5 max-[768px]:py-1.5 max-[768px]:text-[11px] max-[480px]:px-2 max-[480px]:py-1 max-[480px]:text-[10px]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    <span class="hidden sm:inline">ویرایش</span>
                                </button>
                                <a href="{{route('role.delete',['role'=>$role->id])}}" title="حذف نقش"
                                    onclick="return confirm('آیا از حذف نقش «{{$role->fa_title}}» مطمئن هستید؟')"
                                    class="vafadar-action-btn delete inline-flex items-center justify-center gap-1.5 rounded-[10px] border border-[#F2DCDD] bg-[#FBEAEC] px-3.5 py-[7px] text-xs font-semibold text-[#C65D6D] transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#F6DADD] hover:shadow-[0_4px_16px_rgba(198,93,109,0.2)] active:translate-y-0 active:scale-95 max-[768px]:px-2.5 max-[768px]:py-1.5 max-[768px]:text-[11px] max-[480px]:px-2 max-[480px]:py-1 max-[480px]:text-[10px]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    <span class="hidden sm:inline">حذف</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="vafadar-empty px-5 py-[60px] text-center">
                                <svg class="mx-auto mb-4 h-16 w-16 fill-[#E9E2D9]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <h3 class="text-lg font-semibold text-[#344B43]">هیچ نقشی یافت نشد</h3>
                                <p class="mt-1 text-sm text-[#87978F]">برای شروع، روی دکمه «نقش جدید» کلیک کنید</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== فوتر جدول ===== -->
        <div class="vafadar-table-header border-t border-[#E9E2D9] bg-[#f8f9fb] px-4 py-3">
            <div class="flex flex-col items-center justify-between gap-2 text-xs text-[#87978F] sm:flex-row">
                <span>تعداد کل: <strong class="text-[#344B43]">{{ count($roles) }}</strong> نقش</span>
                <span>آخرین بروزرسانی: <strong class="text-[#344B43]">{{ now()->format('Y/m/d H:i') }}</strong></span>
            </div>
        </div>

    </div>
</div>

<script>
    // ===== جستجو =====
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchRole');
        const table = document.getElementById('roleTable');
        const rows = table.querySelectorAll('tbody tr');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();

                rows.forEach(row => {
                    const fa = row.getAttribute('data-fa')?.toLowerCase() || '';
                    const ea = row.getAttribute('data-ea')?.toLowerCase() || '';
                    const id = row.getAttribute('data-id') || '';

                    const match = fa.includes(query) || ea.includes(query) || id.includes(query);
                    row.style.display = match ? '' : 'none';
                });
            });
        }
    });


    let table = document.getElementById('table');

    function editForm(id, permisions) {
        console.log(id);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });

        $.ajax({
            url: "{{url('role/getRole')}}/" + id,
            type: "get",
            dataType: "json",
            success: function(data) {
                console.log(data);

                let permisionsssss = '';
                let div = document.createElement('div');

                // ===== پالت Ecommerce با تیلویند =====
                div.classList = `absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-11/12 md:w-8/12 lg:w-5/12 mx-auto rounded-[20px] shadow-2xl flex flex-col p-6 gap-4 items-center z-50`;
                div.style.background = '#FCFCFC';
                div.style.border = '1px solid #E9E2D9';
                div.style.boxShadow = '0 12px 40px rgba(76,107,98,0.16)';

                // ===== ساخت فرم =====
                let form = document.createElement('form');
                form.action = "{{route('role.update')}}";
                form.method = 'post';
                form.className = `relative flex flex-col gap-5 items-center text-center w-full`;
                form.innerHTML = `
                    <input type='hidden' name="role_id" value="${id}">
                    <input type='hidden' name="_token" value="{{ csrf_token() }}">

                    <div class="w-full">
                        <label class="text-sm font-bold block mb-1 text-right text-[#465F56]">عنوان فارسی</label>
                        <input type='text' name="fa_title" value="${data.fa_title}" class="w-full p-3 rounded-[11px] font-semibold transition-all bg-[#FBF6EF] border border-[#E9E2D9] text-[#465F56] outline-none focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12">
                    </div>

                    <div class="w-full">
                        <label class="text-sm font-bold block mb-1 text-right text-[#465F56]">عنوان انگلیسی</label>
                        <input type='text' name="en_title" value="${data.en_title}" class="w-full p-3 rounded-[11px] font-semibold transition-all bg-[#FBF6EF] border border-[#E9E2D9] text-[#465F56] outline-none focus:border-[#95ADA2] focus:bg-white focus:ring-4 focus:ring-[#4C6B62]/12">
                    </div>

                    <input type='hidden' name="id" value="${id}">

                    <div class="w-full rounded-xl p-4 border border-[#DCE8DF] bg-[#EDF3EF]">
                        <label class="text-sm font-bold block mb-3 text-right text-[#344B43]">دسترسی‌ها</label>
                        <div class="flex flex-wrap gap-3 justify-center" id="permisions-container">
                `;

                // ===== ادامه فرم (بسته‌شدن div دسترسی‌ها) =====
                form.innerHTML += `
                        </div>
                    </div>
                `;

                // ===== اضافه کردن چک‌باکس‌ها =====
                permisions.forEach(permision => {
                    let checkboxDiv = document.createElement('div');
                    checkboxDiv.className = `flex items-center gap-2 px-3 py-2 rounded-lg border bg-white border-[#E9E2D9]`;
                    checkboxDiv.innerHTML = `
                        <input type="checkbox" value="${permision.id}" name="permisions[]" class="w-4 h-4 cursor-pointer accent-[#4C6B62]">
                        <span class="text-xs font-semibold text-[#465F56]">${permision.fa_title || permision.en_title || ''}</span>
                    `;
                    form.querySelector('#permisions-container').appendChild(checkboxDiv);
                });

                // ===== ادامه فرم (دکمه) =====
                let buttonDiv = document.createElement('div');
                buttonDiv.className = `w-full mt-2`;
                buttonDiv.innerHTML = `
                    <button class="w-full p-3 text-white font-bold rounded-[11px] transition-all duration-300 shadow-[0_5px_12px_rgba(76,107,98,0.18)] hover:shadow-[0_8px_18px_rgba(76,107,98,0.25)] hover:-translate-y-0.5 bg-[#4C6B62] hover:bg-[#3B554D]">
                        ذخیره تغییرات
                    </button>
                `;
                form.appendChild(buttonDiv);

                // ===== دکمه بستن =====
                let Xmark = document.createElement('div');
                Xmark.className = `absolute -top-11 -right-11 w-10 h-10 text-white font-bold text-lg rounded-full flex items-center justify-center cursor-pointer shadow-lg transition-all duration-300 hover:scale-110 hover:rotate-90 bg-[#4C6B62]`;
                Xmark.innerHTML = '✕';
                Xmark.setAttribute('onclick', 'deleteFom(this)');
                form.appendChild(Xmark);

                div.appendChild(form);
                table.parentElement.appendChild(div);
            },
            error: function() {
                alert('خطا در دریافت اطلاعات نقش');
            }
        });
    }

    function confirmEdit(el){
        let fa_title= el.parentElement.children[0].value;
        let en_title= el.parentElement.children[1].value;
        let id= el.parentElement.children[2].value;
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        })
        $.ajax({
            url:"{{url('role/update')}}/"+id,
            type:"post",
            data:{
                'fa_title':fa_title,
                'en_title':en_title,
            },
            dataType:"json",
            success:function(data){
                el.parentElement.parentElement.remove();
            },
            error:function(){
                alert('banana');
            }
        })
    }
    function deleteFom(el){
        el.parentElement.parentElement.remove();
    }
    function showUsers(id) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        })

        $.ajax({
            url: "{{url('role/get/role/users/')}}/" + id,
            type: "get",
            dataType: "json",
            success: function(data) {
                console.log(data)

                let div = document.createElement('div');
                // ===== پالت Ecommerce با تیلویند =====
                div.classList = `absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8/12 max-w-2xl mx-auto rounded-[20px] shadow-2xl flex flex-col p-6 gap-4 items-center z-50`;
                div.style.background = '#FCFCFC';
                div.style.border = '1px solid #E9E2D9';
                div.style.boxShadow = '0 12px 40px rgba(76,107,98,0.16)';

                // ===== هدر جدول =====
                let table = document.createElement('table');
                table.className = `w-full border-collapse`;
                table.id = "userTable";

                let thead = document.createElement('thead');
                thead.className = `text-white rounded-t-xl bg-[#4C6B62]`;

                let headerRow = document.createElement('tr');
                headerRow.className = `flex justify-around gap-4 p-3`;
                headerRow.innerHTML = `
                    <th class="text-sm font-bold text-white">نام</th>
                    <th class="text-sm font-bold text-white">فامیلی</th>
                    <th class="text-sm font-bold text-white">شماره موبایل</th>
                `;
                thead.appendChild(headerRow);
                table.appendChild(thead);

                // ===== بدنه جدول =====
                let tbody = document.createElement('tbody');
                tbody.className = `divide-y divide-[#E9E2D9]`;

                data.forEach(user => {
                    let row = document.createElement('tr');
                    row.className = `flex justify-around gap-4 p-3 transition-colors duration-200 hover:bg-[#f8f9fb]`;
                    row.innerHTML = `
                        <td class="text-sm font-semibold text-center text-[#344B43]">${user.name}</td>
                        <td class="text-sm font-semibold text-center text-[#344B43]">${user.family}</td>
                        <td class="text-sm font-semibold text-center text-[#87978F]">${user.phoneNumber}</td>
                    `;
                    tbody.appendChild(row);
                });

                table.appendChild(tbody);
                div.appendChild(table);

                // ===== دکمه بستن =====
                let Xmark = document.createElement('div');
                Xmark.className = `absolute -top-3 -right-3 w-10 h-10 text-white font-bold text-lg rounded-full flex items-center justify-center cursor-pointer shadow-lg transition-all duration-300 hover:scale-110 hover:rotate-90 bg-[#4C6B62]`;
                Xmark.innerHTML = '✕';
                Xmark.setAttribute('onclick', "hiddenList(this)");
                div.appendChild(Xmark);

                // ===== اضافه کردن به صفحه =====
                document.body.appendChild(div);
            },
            error: function() {
                alert('خطا در دریافت اطلاعات کاربران');
            }
        })
    }
    function showPermisions(id){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        })

        $.ajax({
            url: "{{url('role/get/role/permisions/')}}/" + id,
            type: "get",
            dataType: "json",
            success: function(data) {
                console.log(data)

                let div = document.createElement('div');
                // ===== پالت Ecommerce با تیلویند =====
                div.classList = `absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8/12 max-w-2xl mx-auto rounded-[20px] shadow-2xl flex flex-col p-6 gap-4 items-center z-50`;
                div.style.background = '#FCFCFC';
                div.style.border = '1px solid #E9E2D9';
                div.style.boxShadow = '0 12px 40px rgba(76,107,98,0.16)';

                // ===== هدر جدول =====
                let table = document.createElement('table');
                table.className = `w-full border-collapse`;
                table.id = "userTable";

                let thead = document.createElement('thead');
                thead.className = `text-white rounded-t-xl bg-[#4C6B62]`;

                let headerRow = document.createElement('tr');
                headerRow.className = `flex justify-around gap-4 p-3`;
                headerRow.innerHTML = `
                    <th class="text-sm font-bold text-white">دسترسی ها</th>
                `;
                thead.appendChild(headerRow);
                table.appendChild(thead);

                // ===== بدنه جدول =====
                let tbody = document.createElement('tbody');
                tbody.className = `divide-y divide-[#E9E2D9]`;

                data.forEach(permision => {
                    let row = document.createElement('tr');
                    row.className = `flex justify-around gap-4 p-3 transition-colors duration-200 hover:bg-[#f8f9fb]`;
                    row.innerHTML = `
                        <td class="text-sm font-semibold text-center text-[#344B43]">${permision.fa_title}</td>
                    `;
                    tbody.appendChild(row);
                });

                table.appendChild(tbody);
                div.appendChild(table);

                // ===== دکمه بستن =====
                let Xmark = document.createElement('div');
                Xmark.className = `absolute -top-3 -right-3 w-10 h-10 text-white font-bold text-lg rounded-full flex items-center justify-center cursor-pointer shadow-lg transition-all duration-300 hover:scale-110 hover:rotate-90 bg-[#4C6B62]`;
                Xmark.innerHTML = '✕';
                Xmark.setAttribute('onclick', "hiddenList(this)");
                div.appendChild(Xmark);

                // ===== اضافه کردن به صفحه =====
                document.body.appendChild(div);
            },
            error: function() {
                alert('خطا در دریافت اطلاعات کاربران');
            }
        })
    }
    function hiddenList(el){
        el.parentElement.remove();
    }
</script>

@endsection