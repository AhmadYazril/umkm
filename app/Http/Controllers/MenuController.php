<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function show(Menu $menu)
    {
        $menu->load(['category', 'options']);
        $variants = $menu->options->where('type', 'variant');
        $addons = $menu->options->where('type', 'addon');

        return view('public.menu-detail', compact('menu', 'variants', 'addons'));
    }
}
