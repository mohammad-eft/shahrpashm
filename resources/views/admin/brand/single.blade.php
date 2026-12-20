@extends('admin.app.dashboard')

@section('title','profile')
@section('content')

<style>
    /* ===== پالت رنگی Ecommerce ===== */
    :root {
        --ecommerce-primary: #4C6B62;
        --ecommerce-primary-dark: #3B554D;
        --ecommerce-sage: #95ADA2;
        --ecommerce-primary-soft: #EDF3EF;
        --ecommerce-primary-muted: #DCE8DF;

        --ecommerce-accent: #EA9CA1;
        --ecommerce-accent-soft: #F5E8E6;
        --ecommerce-danger: #C65D6D;
        --ecommerce-danger-soft: #FBEAEC;
        --ecommerce-danger-hover: #F6DADD;

        --ecommerce-bg: #f8f9fb;
        --ecommerce-surface: #FFFFFF;
        --ecommerce-surface-warm: #FBF6EF;
        --ecommerce-border: #E9E2D9;
        --ecommerce-border-light: #F0EAE2;
        --ecommerce-border-input: #E8E3DA;
        --ecommerce-border-dashed: #D8D0C5;

        --ecommerce-text: #344B43;
        --ecommerce-text-secondary: #465F56;
        --ecommerce-text-muted: #87978F;
        --ecommerce-text-placeholder: #A6ADA6;

        --ecommerce-success: #4C6B62;
        --ecommerce-success-bg: #EDF3EF;
        --ecommerce-error: #D96F7D;
        --ecommerce-error-bg: #FBEAEC;

        --ecommerce-shadow-sm: 0 4px 14px rgba(76, 107, 98, .05);
        --ecommerce-shadow-md: 0 5px 22px rgba(76, 107, 98, .07);
        --ecommerce-shadow-lg: 0 12px 28px rgba(76, 107, 98, .16);
        --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);

        --ecommerce-badge-bg: #e8eeff;
        --ecommerce-focus-ring: rgba(76, 107, 98, .12);

        /* سازگاری با کدهای قبلی */
        --metronic-dark: var(--ecommerce-text);
        --metronic-content-bg: var(--ecommerce-surface);
        --metronic-form-bg: var(--ecommerce-surface);
        --metronic-shadow: var(--ecommerce-bg);
        --metronic-border: var(--ecommerce-border);
        --metronic-text-dark: var(--ecommerce-text-muted);
        --metronic-text-hover: var(--ecommerce-bg);
        --metronic-blue: var(--ecommerce-primary);
    }

    /* ===== استایل‌های با پالت Ecommerce ===== */
    .brand-container {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 24px;
        padding: 24px;
        box-shadow: var(--ecommerce-shadow-sm);
        transition: all 0.3s ease;
    }
    .brand-container:hover {
        box-shadow: var(--ecommerce-shadow-md);
    }

    .brand-item {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 14px;
        padding: 16px 20px;
        transition: all 0.3s ease;
        min-width: 120px;
    }
    .brand-item:hover {
        border-color: var(--ecommerce-primary);
        box-shadow: var(--ecommerce-shadow-sm);
    }

    .brand-item .label {
        color: var(--ecommerce-text-muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 4px;
    }

    .brand-item .value {
        color: var(--ecommerce-text);
        font-size: 15px;
        font-weight: 600;
    }

    .brand-item .status-active {
        color: var(--ecommerce-primary);
        font-weight: 600;
    }

    .brand-item .status-inactive {
        color: var(--ecommerce-text-muted);
        font-weight: 600;
    }

    .brand-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    .brand-action-btn:hover {
        transform: translateY(-2px);
    }
    .brand-action-btn:active {
        transform: translateY(0) scale(0.97);
    }

    .brand-action-btn.view {
        background: var(--ecommerce-primary-soft);
        color: var(--ecommerce-primary-dark);
        border: 1px solid var(--ecommerce-primary-muted);
    }
    .brand-action-btn.view:hover {
        background: var(--ecommerce-primary);
        color: #fff;
        border-color: var(--ecommerce-primary);
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.2);
    }

    .brand-action-btn.edit {
        background: var(--ecommerce-primary);
        color: #fff;
        box-shadow: var(--ecommerce-shadow-btn);
    }
    .brand-action-btn.edit:hover {
        background: var(--ecommerce-primary-dark);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.25);
    }

    .brand-action-btn.delete {
        background: var(--ecommerce-danger-soft);
        color: var(--ecommerce-danger);
        border: 1px solid var(--ecommerce-danger-soft);
    }
    .brand-action-btn.delete:hover {
        background: var(--ecommerce-danger);
        color: #fff;
        box-shadow: 0 8px 24px rgba(198, 93, 109, 0.25);
    }

    /* ===== استایل جدید برای نمایش اطلاعات ===== */
    .brand-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .brand-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 20px;
        border-top: 2px solid var(--ecommerce-border-light);
    }

    /* ===== آیتم توضیحات ===== */
    .vafadar-info-item {
        background: var(--ecommerce-surface);
        border: 1px solid var(--ecommerce-border);
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .vafadar-info-item:hover {
        border-color: var(--ecommerce-primary);
        box-shadow: var(--ecommerce-shadow-sm);
    }

    .vafadar-info-item .label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--ecommerce-text-muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .vafadar-info-item .label svg {
        color: var(--ecommerce-primary);
    }

    .vafadar-info-item .value {
        display: block;
        color: var(--ecommerce-text-secondary);
        font-size: 14px;
        line-height: 1.9;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
        .brand-container {
            padding: 16px;
        }
        .brand-item {
            padding: 12px 16px;
            min-width: 100px;
        }
        .brand-item .value {
            font-size: 13px;
        }
        .brand-action-btn {
            padding: 8px 16px;
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .brand-container {
            padding: 12px;
        }
        .brand-item {
            padding: 10px 12px;
            min-width: 80px;
        }
        .brand-item .value {
            font-size: 12px;
        }
        .brand-action-btn {
            padding: 6px 12px;
            font-size: 11px;
        }
    }
</style>

<div class="flex flex-col gap-4 py-6 px-4">
    <div class="brand-container">
        <div class="brand-grid">
            <div class="brand-item">
                <span class="label">عنوان</span>
                <span class="value">{{$brand->title}}</span>
            </div>
            <div class="brand-item">
                <span class="label">لوگو</span>
                <span class="value">{{$brand->logo_path}}</span>
            </div>
            <div class="brand-item">
                <span class="label">نمایش در خانه</span>
                <span class="value">
                    @if($brand->show_in_home !=0)
                        <span class="status-active">فعال</span>
                    @else
                        <span class="status-inactive">غیرفعال</span>
                    @endif
                </span>
            </div>
            <div class="brand-item">
                <span class="label">وضعیت</span>
                <span class="value">
                    @if($brand->is_active !=0)
                        <span class="status-active">فعال</span>
                    @else
                        <span class="status-inactive">غیرفعال</span>
                    @endif
                </span>
            </div>
            <div class="brand-item">
                <span class="label">🔗 اسلاگ</span>
                <span class="value">{{$brand->slug}}</span>
            </div>
        </div>

        <!-- توضیحات -->
        <div class="vafadar-info-item w-full col-span-2">
            <div class="label">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 7h16M4 12h16M4 17h10"/>
                    <rect x="2" y="3" width="20" height="18" rx="2"/>
                </svg>
                توضیحات
            </div>
            <span class="value text-sm">{!!$brand->description!!}</span>
        </div>

        <div class="brand-actions">
            @can('access',['edit_brand'])
                <a href="{{route('brand.edit',['brand'=>$brand->id])}}" class="brand-action-btn edit">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    ویرایش
                </a>
            @endcan
            @can('access',['delete_brand'])
                <a href="{{route('brand.delete',['brand'=>$brand->id])}}" class="brand-action-btn delete" onclick="return confirm('آیا از حذف برند «{{$brand->title}}» مطمئن هستید؟')">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    حذف
                </a>
            @endcan
        </div>
    </div>
</div>

@endsection