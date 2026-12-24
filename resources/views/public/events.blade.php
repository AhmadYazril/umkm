@extends('layouts.app')
@section('title', 'Event & Promo — Nucomu Cafe')

@section('content')
<section class="nu-page-shell md:pt-28 pb-28 md:pb-16 bg-[#FAFAF9] dark:bg-[var(--bg-page)] min-h-screen text-[var(--text)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-left md:text-center max-w-4xl md:mx-auto mb-8 sm:mb-12 flex flex-col items-start md:items-center pb-5 border-b border-[var(--border-soft)] md:border-b-0">
            <span class="nu-eyebrow mb-2">Agenda Cafe</span>
            <h1 class="nu-page-title !mt-0 md:text-5xl md:mx-auto">
                Event &amp; Promo
            </h1>
            <p class="nu-page-subtitle md:mx-auto md:max-w-3xl">
                Ikuti berbagai agenda menarik seperti live music, workshop manual brew, dan promo terbatas di Nucomu Cafe.
            </p>
        </div>

        @if($events->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                @foreach($events as $event)
                    <div class="bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] overflow-hidden hover:border-[var(--border-strong)] shadow-[var(--shadow-soft)] transition-all flex flex-col justify-between">
                        <div>
                            <div class="h-52 bg-[var(--media-bg)] relative overflow-hidden">
                                @php
                                    $eventImageUrl = null;
                                    if (! empty($event->image)) {
                                        if (str_starts_with($event->image, 'http://') || str_starts_with($event->image, 'https://')) {
                                            $eventImageUrl = $event->image;
                                        } elseif (file_exists(public_path('uploads/events/' . $event->image))) {
                                            $eventImageUrl = asset('uploads/events/' . $event->image);
                                        } elseif (file_exists(public_path('storage/' . $event->image))) {
                                            $eventImageUrl = asset('storage/' . $event->image);
                                        } elseif (file_exists(public_path($event->image))) {
                                            $eventImageUrl = asset($event->image);
                                        }
                                    }
                                @endphp
                                @if($eventImageUrl)
                                    <img src="{{ $eventImageUrl }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-[var(--badge-bg)] text-[var(--text-faint)] p-4 text-center">
                                        <svg class="w-12 h-12 mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-xs uppercase tracking-widest font-body text-[var(--text-muted)]">Nucomu Special Event</span>
                                    </div>
                                @endif

                                @if($event->date)
                                    <div class="absolute top-3.5 left-3.5 bg-[var(--accent-solid)] text-[var(--accent-solid-text)] text-xs font-semibold font-editorial-num px-3 py-1 rounded-full uppercase tracking-wider shadow-md">
                                        {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-5 sm:p-6">
                                <h3 class="font-editorial text-2xl font-semibold text-[var(--text)] mb-2">{{ $event->title }}</h3>
                                <p class="text-[var(--text-muted)] text-[13.5px] sm:text-sm leading-relaxed line-clamp-3">
                                    {{ $event->description }}
                                </p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 pt-0">
                            <a href="{{ route('reservation') }}" class="min-h-[44px] inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-wider text-[var(--text)] hover:text-[var(--text-muted)] transition-colors">
                                <span>Reservasi Tempat Event</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 bg-[var(--surface-solid)] border border-[var(--border)] rounded-[14px] p-8 max-w-xl mx-auto">
                <svg class="w-16 h-16 text-[var(--text-faint)] mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="font-editorial text-xl font-bold text-[var(--text)] mb-2">Belum Ada Event Mendatang</h3>
                <p class="text-[var(--text-muted)] text-sm">Nantikan update event dan penawaran spesial terbaru dari Nucomu Cafe.</p>
            </div>
        @endif

    </div>
</section>
@endsection
