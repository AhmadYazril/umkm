@extends('layouts.admin')
@section('title', 'Edit Banner Halaman Depan — Nucomu Cafe')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pt-1">
    
    {{-- Top Back & Breadcrumb --}}
    <div class="flex items-center justify-between pb-4 border-b anim-fade-up" style="border-color: var(--admin-border-card);">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.banners.index') }}" 
               class="min-h-[44px] min-w-[44px] rounded-xl flex items-center justify-center transition btn-press border"
               style="background-color: var(--admin-bg-card); border-color: var(--admin-border-card); color: var(--admin-text-main);"
               title="Kembali ke Daftar Banner">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>
            <div>
                <span class="text-[13px] font-medium block" style="color: var(--admin-text-sub);">Banner Halaman Depan</span>
                <h1 class="text-2xl sm:text-3xl font-heading font-bold tracking-tight truncate max-w-md sm:max-w-xl" style="color: var(--admin-text-main);">
                    Edit Banner: {{ $banner->title }}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus banner ini? File media juga akan terhapus permanen.')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="min-h-[44px] px-3.5 rounded-xl border border-transparent transition btn-press flex items-center gap-1.5 text-[14px] font-medium hover:bg-red-50 hover:border-red-200"
                        style="color: var(--admin-status-danger-text);"
                        title="Hapus banner ini">
                    <i class="fa-regular fa-trash-can text-xs"></i>
                    <span>Hapus</span>
                </button>
            </form>
            <a href="{{ route('admin.banners.index') }}" class="min-h-[44px] px-4 flex items-center text-[14px] font-medium transition hover:opacity-80" style="color: var(--admin-text-sub);">
                Batal
            </a>
        </div>
    </div>

    {{-- Alert Catatan Khusus Layar Komputer --}}
    <div class="p-3.5 sm:p-4 rounded-xl border flex items-start sm:items-center gap-3 text-[13.5px] leading-relaxed"
         style="background-color: var(--admin-bg-active, #F4F7F5); border-color: var(--admin-border-card, #E2E8E5); color: var(--admin-text-sub, #4A5552);">
        <i class="fa-solid fa-desktop text-base shrink-0 mt-0.5 sm:mt-0" style="color: var(--admin-btn-primary-bg, #2F6B4F);"></i>
        <div>
            <strong class="font-semibold" style="color: var(--admin-text-main, #1F2926);">Khusus Layar Komputer:</strong> Banner hanya tampil di layar komputer. Di HP banner tidak ditampilkan.
        </div>
    </div>

    {{-- Alert Validation Errors --}}
    @if($errors->any() || session('error'))
        <div class="p-4 rounded-2xl border text-[14px] shadow-xs space-y-2 anim-fade-up" style="background-color: #FDF1F1; border-color: rgba(179,58,58,0.3); color: #B33A3A;">
            <div class="font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-xmark"></i>
                <span>{{ session('error') ? 'Terjadi kesalahan unggah:' : 'Mohon periksa isian formulir:' }}</span>
            </div>
            @if(session('error'))
                <p class="leading-relaxed pl-5 text-[13.5px]">{{ session('error') }}</p>
            @endif
            @if($errors->any())
                <ul class="list-disc list-inside space-y-0.5 pl-5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    {{-- Form Container --}}
    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.banners._form-fields', [
            'banner' => $banner,
            'startTimeValue' => $startTimeWib ?? $banner->start_time->format('Y-m-d\TH:i'),
            'endTimeValue' => $endTimeWib ?? $banner->end_time->format('Y-m-d\TH:i'),
        ])
    </form>

</div>
@endsection
