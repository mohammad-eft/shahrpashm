@extends('admin.app.dashboard')


@section('content')

<div class="flex w-full justify-center px-4 py-6">
    <div class="metronic-form-card mx-auto w-full max-w-[600px] overflow-hidden rounded-3xl border border-[#E9E2D9] bg-[#FCFCFC] p-8 shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-all duration-300 hover:shadow-[0_8px_28px_rgba(76,107,98,0.12)] max-[640px]:p-5 max-[480px]:rounded-2xl max-[480px]:p-4">

        <!-- ===== هدر ===== -->
        <div class="metronic-form-header mb-6 flex items-center gap-3.5 border-b-2 border-[#F0EAE2] pb-4">
            <div class="header-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-[14px] bg-[#4C6B62] text-[22px] text-white shadow-[0_4px_12px_rgba(76,107,98,0.25)] max-[480px]:h-10 max-[480px]:w-10 max-[480px]:text-lg">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M4 7h16M4 12h16M4 17h10"/>
                    <rect x="2" y="3" width="20" height="18" rx="2"/>
                </svg>
            </div>
            <div>
                <h2 class="m-0 text-xl font-bold text-[#344B43] max-[640px]:text-lg max-[480px]:text-base">اطلاعات پشتیبانی</h2>
                <div class="subtitle mt-0.5 text-sm text-[#87978F]">اطلاعات جدید را وارد کنید</div>
            </div>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{route('staticUser.update',['staticUser'=>$user->id])}}" method="post" enctype="multipart/form-data" class="metronic-form flex flex-col gap-5">
            @csrf

            <!-- اسم -->
            <div class="form-group flex flex-col gap-1.5">
                <label class="flex items-center gap-1.5 text-sm font-semibold text-[#465F56]">
                    <span> اسم</span>
                    <span class="required text-[#C65D6D]">*</span>
                </label>
                <input required type="text" value="{{$user->name}}" name="name"
                    class="metronic-input w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-3.5 py-2.5 text-sm text-[#465F56] outline-none transition-all duration-300 placeholder:text-[#A6ADA6] focus:border-[#95ADA2] focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.12)]"
                    placeholder="اسم را وارد کنید">
            </div>
            <!-- پیام -->
            <div class="form-group flex flex-col gap-1.5">
                <label class="flex items-center gap-1.5 text-sm font-semibold text-[#465F56]">
                    <span> پیام</span>
                </label>
                <input required type="text" value="{{$user->message}}" name="message"
                    class="metronic-input w-full rounded-[11px] border border-[#E9E2D9] bg-[#FBF6EF] px-3.5 py-2.5 text-sm text-[#465F56] outline-none transition-all duration-300 placeholder:text-[#A6ADA6] focus:border-[#95ADA2] focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.12)]"
                    placeholder="پیام را وارد کنید">
            </div>

            <button type="submit"
                class="metronic-submit-btn mt-2 inline-flex w-full items-center justify-center gap-2 rounded-[11px] bg-[#4C6B62] px-7 py-3 text-sm font-bold text-white shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#3B554D] hover:shadow-[0_8px_18px_rgba(76,107,98,0.25)] active:translate-y-0 active:scale-[0.97] max-[640px]:px-5 max-[640px]:py-2.5 max-[640px]:text-[13px]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                ذخیره اطلاعات
            </button>
        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('imageInput');
        const dropZone = document.getElementById('imageDropZone');
        const fileName = document.getElementById('imageFileName');

        if (fileInput && dropZone && fileName) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    fileName.textContent = '📎 ' + this.files[0].name;
                    fileName.classList.add('show');
                } else {
                    fileName.classList.remove('show');
                }
            });

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                });
            });

            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, function() {
                    this.style.borderColor = '#95ADA2';
                    this.style.background = '#FCFCFC';
                });
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, function() {
                    this.style.borderColor = '';
                    this.style.background = '';
                });
            });

            dropZone.addEventListener('drop', function(e) {
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    const event = new Event('change');
                    fileInput.dispatchEvent(event);
                }
            });
        }
    });
</script>

@endsection