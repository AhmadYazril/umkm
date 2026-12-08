<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BannerController extends Controller
{
    /**
     * Display the main website hero banners management page.
     */
    public function index(): View
    {
        $builtInSlides = Banner::getBuiltInHeroSlides();
        $totalSlidesCount = count($builtInSlides);
        $activeSlidesCount = count(array_filter(
            $builtInSlides,
            fn (array $slide): bool => (bool) ($slide['is_enabled'] ?? true)
        ));
        $hiddenSlidesCount = max(0, $totalSlidesCount - $activeSlidesCount);

        return view('admin.banners.index', compact(
            'builtInSlides',
            'totalSlidesCount',
            'activeSlidesCount',
            'hiddenSlidesCount'
        ));
    }

    /**
     * Toggle visibility of a main website hero banner slide.
     */
    public function toggleBuiltIn(string $slideId): RedirectResponse
    {
        $statusMap = Banner::getBuiltInStatusMap();
        if (! array_key_exists($slideId, $statusMap)) {
            return back()->with('error', 'Banner utama website tidak ditemukan.');
        }

        $activeCount = count(array_filter($statusMap));
        if ($statusMap[$slideId] && $activeCount <= 1) {
            return back()->with('error', 'Minimal 1 banner utama harus tetap aktif tampil di beranda website.');
        }

        $statusMap[$slideId] = ! $statusMap[$slideId];
        Setting::set(Banner::SETTING_BUILTIN_STATUS, json_encode($statusMap));

        $stateLabel = $statusMap[$slideId] ? 'ditampilkan kembali' : 'disembunyikan sementara';

        return back()->with('success', 'Status banner utama website berhasil '.$stateLabel.'.');
    }
}
