@php
    /**
     * Best Menu Desktop Showcase — Compact, Sharp 3-Zone Hero Replica (>= 768px ONLY).
     *
     * Polish & Quality Guarantees:
     * - ~18% scaled-down centered hero composition using `clamp()` for balanced whitespace
     *   across 768px, 1024px, 1280px, and 1440px+ viewports without collisions or clipping.
     * - Main products use lossless transparent PNG cutouts extracted from the highest-res
     *   database originals (`public/uploads/menus/*`, 1000x1000) and are strictly capped below
     *   their native dimensions so CSS never upscales any product image.
     * - Supporting objects use defringed clean PNG/WebP cutouts (`public/images/best-menu/decor/`
     *   and `public/images/hero/`) with zero jagged dark rings and zero CSS upscaling.
     * - Crisp SVG vector icons (no blurry icon-font scaling), hairline dividers, Hero Banner
     *   keyframe floating animations, and conflict-free 3-wrapper 3D mouse parallax.
     */
    $livePool = collect($recommendations ?? $allMenu ?? []);

    $productAssetMap = [
        63 => [
            'index' => '01',
            'cat_slug' => 'dessert',
            'selector_category' => 'Dessert',
            'selector_name' => 'Chocolate Pistachio Donut',
            'watermark' => 'CHOCOLATE PISTACHIO',
            'watermark_size' => 'text-[clamp(1.6rem,4.4vw,4.6rem)]',
            'fallback_name' => 'Donut Choco Pistachio',
            'fallback_category' => 'Dessert',
            'fallback_price' => 18000,
            'fallback_desc' => 'Donat cokelat renyah dengan topping cokelat putih creamy, pistachio kunafa yang khas, dan isian beri manis. Perpaduan cokelat pekat, gurih kacang pistachio, dan manis buah di setiap gigitan.',
            'fallback_db_image' => 'uploads/menus/donut-choco-pistachio.jpg',
            'isolated_image' => 'images/best-menu/isolated/product-63-isolated.png',
            'unit' => '/pcs',
            'float_class' => 'hero-float-cake',
            'shadow_class' => 'nc-sig-shadow-food',
            'atmosphere' => 'donut',
            'main_style' => 'height: clamp(170px, 20vw, 270px); width: auto;',
            'spotlight_light' => 'radial-gradient(ellipse 460px 380px at 50% 48%, rgba(255,255,255,0.96) 0%, rgba(235,234,230,0.42) 44%, rgba(242,241,238,0.14) 64%, transparent 78%)',
            'spotlight_dark' => 'radial-gradient(ellipse 460px 380px at 50% 48%, rgba(255,255,255,0.11) 0%, rgba(212,212,210,0.04) 48%, transparent 78%)',
            'decorations' => [
                [
                    'src' => 'images/best-menu/decor/pista-shell-1.png',
                    'wrapper' => '-left-10 lg:-left-20 xl:-left-24 -top-2 lg:-top-1 w-11 lg:w-14 xl:w-[60px] z-30',
                    'depth' => 28,
                    'pose' => 'rotate(-18deg)',
                    'anim' => 'hero-bean-anim-1',
                    'duration' => '5.4s',
                    'delay' => '-1.1s',
                    'filter' => 'contrast(1.07) saturate(1.16) drop-shadow(0 16px 24px rgba(17,17,17,0.26)) drop-shadow(0 4px 8px rgba(17,17,17,0.14))',
                    'opacity' => 1,
                ],
                [
                    'src' => 'images/best-menu/decor/choco-curl-1.png',
                    'wrapper' => 'left-[48%] translate-x-4 lg:translate-x-7 -top-8 lg:-top-11 w-9 lg:w-11 xl:w-12 z-25',
                    'depth' => 21,
                    'pose' => 'rotate(-14deg)',
                    'anim' => 'hero-bean-anim-4',
                    'duration' => '6.0s',
                    'delay' => '-2.4s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 12px 18px rgba(17,17,17,0.24))',
                    'opacity' => 0.99,
                ],
                [
                    'src' => 'images/best-menu/decor/pista-2.png',
                    'wrapper' => 'left-[10%] -top-8 lg:-top-11 w-6 lg:w-7 xl:w-8 z-15',
                    'depth' => 13,
                    'pose' => 'rotate(26deg)',
                    'anim' => 'hero-bean-anim-2',
                    'duration' => '6.9s',
                    'delay' => '-0.5s',
                    'filter' => 'contrast(1.04) saturate(1.12) blur(0.4px) drop-shadow(0 7px 12px rgba(17,17,17,0.16))',
                    'opacity' => 0.88,
                ],
                [
                    'src' => 'images/best-menu/decor/choco-3.png',
                    'wrapper' => '-right-12 lg:-right-22 xl:-right-26 -top-2 lg:top-0 w-10 lg:w-13 xl:w-14 z-30',
                    'depth' => 29,
                    'pose' => 'rotate(20deg)',
                    'anim' => 'hero-bean-anim-3',
                    'duration' => '5.6s',
                    'delay' => '-1.6s',
                    'filter' => 'contrast(1.08) saturate(1.10) drop-shadow(0 16px 24px rgba(17,17,17,0.28)) drop-shadow(0 4px 8px rgba(17,17,17,0.14))',
                    'opacity' => 1,
                ],
                [
                    'src' => 'images/best-menu/decor/pista-3.png',
                    'wrapper' => '-right-7 lg:-right-13 xl:-right-16 top-[34%] w-7 lg:w-9 xl:w-10 z-25',
                    'depth' => 19,
                    'pose' => 'rotate(-24deg)',
                    'anim' => 'hero-bean-anim-2',
                    'duration' => '6.3s',
                    'delay' => '-3.1s',
                    'filter' => 'contrast(1.06) saturate(1.16) drop-shadow(0 10px 16px rgba(17,17,17,0.22))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/best-menu/decor/choco-4.png',
                    'wrapper' => '-right-11 lg:-right-20 xl:-right-24 bottom-[10%] w-8 lg:w-10 xl:w-11 z-25',
                    'depth' => 22,
                    'pose' => 'rotate(14deg)',
                    'anim' => 'hero-bean-anim-1',
                    'duration' => '6.5s',
                    'delay' => '-2.1s',
                    'filter' => 'contrast(1.08) saturate(1.10) drop-shadow(0 11px 18px rgba(17,17,17,0.24))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/best-menu/decor/pista-shell-2.png',
                    'wrapper' => '-right-5 lg:-right-10 xl:-right-12 -bottom-8 lg:-bottom-10 w-10 lg:w-12 xl:w-[54px] z-20',
                    'depth' => 18,
                    'pose' => 'rotate(12deg)',
                    'anim' => 'hero-bean-anim-4',
                    'duration' => '5.8s',
                    'delay' => '-1.7s',
                    'filter' => 'contrast(1.07) saturate(1.16) drop-shadow(0 12px 20px rgba(17,17,17,0.24))',
                    'opacity' => 0.99,
                ],
                [
                    'src' => 'images/best-menu/decor/choco-curl-2.png',
                    'wrapper' => '-left-7 lg:-left-13 -bottom-7 lg:-bottom-9 w-8 lg:w-10 xl:w-11 z-25',
                    'depth' => 17,
                    'pose' => 'rotate(-20deg)',
                    'anim' => 'hero-bean-anim-1',
                    'duration' => '5.2s',
                    'delay' => '-2.9s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 11px 18px rgba(17,17,17,0.24))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/best-menu/decor/choco-2.png',
                    'wrapper' => '-left-14 lg:-left-24 xl:-left-28 bottom-8 lg:bottom-11 w-10 lg:w-12 xl:w-14 z-30',
                    'depth' => 30,
                    'pose' => 'rotate(-14deg)',
                    'anim' => 'hero-bean-anim-3',
                    'duration' => '6.7s',
                    'delay' => '-3.6s',
                    'filter' => 'contrast(1.08) saturate(1.10) drop-shadow(0 16px 24px rgba(17,17,17,0.28)) drop-shadow(0 4px 8px rgba(17,17,17,0.14))',
                    'opacity' => 1,
                ],
                [
                    'src' => 'images/best-menu/decor/pista-1.png',
                    'wrapper' => '-left-12 lg:-left-20 top-[44%] w-6 lg:w-7 xl:w-8 z-15',
                    'depth' => 14,
                    'pose' => 'rotate(34deg)',
                    'anim' => 'hero-bean-anim-4',
                    'duration' => '7.1s',
                    'delay' => '-4.0s',
                    'filter' => 'contrast(1.04) saturate(1.14) blur(0.35px) drop-shadow(0 7px 12px rgba(17,17,17,0.17))',
                    'opacity' => 0.90,
                ],
            ],
        ],
        46 => [
            'index' => '02',
            'cat_slug' => 'makanan',
            'selector_category' => 'Makanan',
            'selector_name' => 'Rice Bowl Ayam Cabe Garam',
            'watermark' => 'CABE GARAM',
            'watermark_size' => 'text-[clamp(2.1rem,6.3vw,6.6rem)]',
            'fallback_name' => 'Chicken Cabe Garam',
            'fallback_category' => 'Makanan',
            'fallback_price' => 15000,
            'fallback_desc' => 'Ayam krispi keemasan berbalut bumbu garam dan cabai yang gurih, disajikan bersama nasi hangat untuk perpaduan sempurna renyah dan pedas.',
            'fallback_db_image' => 'uploads/menus/chicken-cabe-garam.jpg',
            'isolated_image' => 'images/best-menu/isolated/product-46-isolated.png',
            'unit' => '/porsi',
            'float_class' => 'hero-float-idle',
            'shadow_class' => 'nc-sig-shadow-food',
            'atmosphere' => 'steam',
            'main_style' => 'height: clamp(170px, 20vw, 270px); width: auto;',
            'spotlight_light' => 'radial-gradient(ellipse 460px 380px at 50% 48%, rgba(255,255,255,0.96) 0%, rgba(235,233,228,0.42) 44%, rgba(242,240,236,0.14) 64%, transparent 78%)',
            'spotlight_dark' => 'radial-gradient(ellipse 460px 380px at 50% 48%, rgba(255,255,255,0.11) 0%, rgba(212,212,210,0.04) 48%, transparent 78%)',
            'decorations' => [
                [
                    'src' => 'images/hero/garnish-leaf.webp',
                    'wrapper' => '-left-10 lg:-left-18 xl:-left-22 -top-1 lg:-top-3 w-7 lg:w-10 xl:w-11 z-30',
                    'depth' => 24,
                    'pose' => 'rotate(-24deg)',
                    'anim' => 'hero-bean-anim-1',
                    'duration' => '6.4s',
                    'delay' => '-1.3s',
                    'filter' => 'contrast(1.06) saturate(1.14) drop-shadow(0 11px 17px rgba(36,24,14,0.22))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/hero/garnish-chili.webp',
                    'wrapper' => 'left-[48%] translate-x-3 lg:translate-x-6 -top-7 lg:-top-9 w-6 lg:w-8 z-25',
                    'depth' => 20,
                    'pose' => 'rotate(18deg)',
                    'anim' => 'hero-bean-anim-3',
                    'duration' => '4.9s',
                    'delay' => '-0.7s',
                    'filter' => 'contrast(1.06) saturate(1.16) drop-shadow(0 9px 14px rgba(36,22,12,0.23))',
                    'opacity' => 1,
                ],
                [
                    'src' => 'images/hero/garnish-scallion.webp',
                    'wrapper' => '-right-8 lg:-right-16 top-4 lg:top-6 w-6 lg:w-8 xl:w-9 z-25',
                    'depth' => 18,
                    'pose' => 'rotate(34deg)',
                    'anim' => 'hero-bean-anim-2',
                    'duration' => '5.6s',
                    'delay' => '-2.5s',
                    'filter' => 'contrast(1.05) saturate(1.14) drop-shadow(0 9px 14px rgba(32,24,14,0.22))',
                    'opacity' => 1,
                ],
                [
                    'src' => 'images/hero/garnish-leaf.webp',
                    'wrapper' => '-right-10 lg:-right-20 top-1/2 w-7 lg:w-9 xl:w-10 z-25',
                    'depth' => 17,
                    'pose' => 'rotate(44deg)',
                    'anim' => 'hero-bean-anim-4',
                    'duration' => '6.1s',
                    'delay' => '-3.2s',
                    'filter' => 'contrast(1.06) saturate(1.14) drop-shadow(0 9px 15px rgba(32,24,14,0.22))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/hero/garnish-chili.webp',
                    'wrapper' => '-right-9 lg:-right-18 -bottom-6 lg:-bottom-8 w-7 lg:w-9 xl:w-10 z-30',
                    'depth' => 25,
                    'pose' => 'rotate(-20deg)',
                    'anim' => 'hero-bean-anim-1',
                    'duration' => '5.8s',
                    'delay' => '-1.8s',
                    'filter' => 'contrast(1.06) saturate(1.16) drop-shadow(0 12px 18px rgba(36,22,12,0.24))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/hero/garnish-scallion.webp',
                    'wrapper' => '-left-6 lg:-left-12 -bottom-4 lg:-bottom-6 w-6 lg:w-8 z-25',
                    'depth' => 16,
                    'pose' => 'rotate(-18deg)',
                    'anim' => 'hero-bean-anim-3',
                    'duration' => '5.2s',
                    'delay' => '-2.9s',
                    'filter' => 'contrast(1.05) saturate(1.14) drop-shadow(0 9px 14px rgba(32,24,14,0.22))',
                    'opacity' => 1,
                ],
                [
                    'src' => 'images/hero/garnish-chili.webp',
                    'wrapper' => '-left-13 lg:-left-22 bottom-8 lg:bottom-11 w-7 lg:w-8 xl:w-9 z-25',
                    'depth' => 22,
                    'pose' => 'rotate(28deg)',
                    'anim' => 'hero-bean-anim-4',
                    'duration' => '6.5s',
                    'delay' => '-3.8s',
                    'filter' => 'contrast(1.06) saturate(1.16) drop-shadow(0 10px 16px rgba(36,22,12,0.23))',
                    'opacity' => 0.98,
                ],
            ],
        ],
        32 => [
            'index' => '03',
            'cat_slug' => 'coffee',
            'selector_category' => 'Coffee',
            'selector_name' => 'Nucomu Coffee',
            'watermark' => 'NUCOMU COFFEE',
            'watermark_size' => 'text-[clamp(1.85rem,5.3vw,5.6rem)]',
            'fallback_name' => 'Nucomu Coffee',
            'fallback_category' => 'Coffee',
            'fallback_price' => 20000,
            'fallback_desc' => 'Perpaduan lembut espresso, susu segar, sirup gula aren, dan krimer, menghasilkan racikan seimbang dengan rasa manis yang pas dan akhir yang menyegarkan.',
            'fallback_db_image' => 'uploads/menus/nucomu-coffee.jpg',
            'isolated_image' => 'images/best-menu/isolated/product-32-isolated.png',
            'unit' => '/cup',
            'float_class' => 'hero-matcha-glass',
            'shadow_class' => 'nc-sig-shadow-cup',
            'atmosphere' => 'coffee',
            'main_style' => 'height: clamp(190px, 22vw, 295px); width: auto;',
            'spotlight_light' => 'radial-gradient(ellipse 460px 380px at 50% 48%, rgba(255,255,255,0.95) 0%, rgba(232,226,220,0.44) 44%, rgba(240,236,232,0.14) 64%, transparent 78%)',
            'spotlight_dark' => 'radial-gradient(ellipse 460px 380px at 50% 48%, rgba(255,255,255,0.12) 0%, rgba(212,206,200,0.05) 48%, transparent 78%)',
            'decorations' => [
                [
                    'src' => 'images/best-menu/decor/bean-5.png',
                    'wrapper' => '-left-14 lg:-left-26 top-4 lg:top-6 w-8 lg:w-10 z-25',
                    'depth' => 23,
                    'pose' => 'rotate(-28deg)',
                    'anim' => 'hero-bean-anim-1',
                    'duration' => '5.4s',
                    'delay' => '-0.9s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 11px 18px rgba(38,22,12,0.34))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/best-menu/decor/bean-1.png',
                    'wrapper' => 'left-[48%] translate-x-2 -top-6 lg:-top-7 w-6 lg:w-8 z-15',
                    'depth' => 15,
                    'pose' => 'rotate(15deg)',
                    'anim' => 'hero-bean-anim-3',
                    'duration' => '4.8s',
                    'delay' => '-2.1s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 9px 15px rgba(38,22,12,0.30))',
                    'opacity' => 0.97,
                ],
                [
                    'src' => 'images/best-menu/decor/bean-2.png',
                    'wrapper' => '-left-10 lg:-left-18 top-1/3 w-6 lg:w-8 z-25',
                    'depth' => 18,
                    'pose' => 'rotate(-18deg)',
                    'anim' => 'hero-bean-anim-2',
                    'duration' => '6.1s',
                    'delay' => '-1.5s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 9px 15px rgba(38,22,12,0.30))',
                    'opacity' => 1,
                ],
                [
                    'src' => 'images/best-menu/decor/bean-4.png',
                    'wrapper' => '-right-10 lg:-right-20 top-1/4 w-7 lg:w-9 z-25',
                    'depth' => 20,
                    'pose' => 'rotate(24deg)',
                    'anim' => 'hero-bean-anim-4',
                    'duration' => '5.7s',
                    'delay' => '-2.8s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 9px 15px rgba(38,22,12,0.30))',
                    'opacity' => 1,
                ],
                [
                    'src' => 'images/best-menu/decor/bean-3.png',
                    'wrapper' => '-right-14 lg:-right-24 top-5 lg:top-7 w-7 lg:w-10 z-30',
                    'depth' => 25,
                    'pose' => 'rotate(-16deg)',
                    'anim' => 'hero-bean-anim-2',
                    'duration' => '6.4s',
                    'delay' => '-3.4s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 11px 18px rgba(38,22,12,0.34))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/best-menu/decor/bean-6.png',
                    'wrapper' => '-left-12 lg:-left-22 bottom-5 lg:bottom-7 w-7 lg:w-10 z-30',
                    'depth' => 26,
                    'pose' => 'rotate(32deg)',
                    'anim' => 'hero-bean-anim-4',
                    'duration' => '6.8s',
                    'delay' => '-1.9s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 11px 18px rgba(38,22,12,0.34))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/best-menu/decor/bean-2.png',
                    'wrapper' => '-right-10 lg:-right-18 bottom-4 lg:bottom-5 w-6 lg:w-8 z-25',
                    'depth' => 18,
                    'pose' => 'rotate(40deg)',
                    'anim' => 'hero-bean-anim-1',
                    'duration' => '5.3s',
                    'delay' => '-3.7s',
                    'filter' => 'contrast(1.08) saturate(1.12) drop-shadow(0 9px 15px rgba(38,22,12,0.30))',
                    'opacity' => 0.99,
                ],
            ],
        ],
        36 => [
            'index' => '04',
            'cat_slug' => 'non-kopi',
            'selector_category' => 'Non-Kopi',
            'selector_name' => 'Matcha',
            'watermark' => 'MATCHA',
            'watermark_size' => 'text-[clamp(2.5rem,8.6vw,9.0rem)] tracking-[0.03em]',
            'fallback_name' => 'Matcha',
            'fallback_category' => 'Non-Kopi',
            'fallback_price' => 20000,
            'fallback_desc' => 'Perpaduan menyegarkan matcha premium dan susu segar dengan tekstur creamy serta cita rasa earthy yang lembut. Halus, cerah, dan dibuat untuk menyegarkan harimu.',
            'fallback_db_image' => 'uploads/menus/matcha.jpg',
            'isolated_image' => 'images/best-menu/isolated/product-36-isolated.png',
            'unit' => '/cup',
            'float_class' => 'hero-matcha-glass',
            'shadow_class' => 'nc-sig-shadow-cup',
            'atmosphere' => 'bokeh',
            'main_style' => 'height: clamp(185px, 21.5vw, 285px); width: auto;',
            'spotlight_light' => 'radial-gradient(ellipse 460px 380px at 50% 48%, rgba(255,255,255,0.96) 0%, rgba(232,235,230,0.42) 44%, rgba(240,242,238,0.14) 64%, transparent 78%)',
            'spotlight_dark' => 'radial-gradient(ellipse 460px 380px at 50% 48%, rgba(255,255,255,0.12) 0%, rgba(208,214,206,0.05) 48%, transparent 78%)',
            'decorations' => [
                [
                    'src' => 'images/hero/matcha-leaf-2.webp',
                    'wrapper' => '-left-10 lg:-left-20 -top-2 lg:-top-3 w-7 lg:w-9 xl:w-10 z-25',
                    'depth' => 20,
                    'pose' => 'perspective(600px) rotateZ(-34deg) rotateY(18deg) rotateX(8deg)',
                    'anim' => 'hero-leaf-anim-1',
                    'duration' => '6.8s',
                    'delay' => '-1.2s',
                    'filter' => 'contrast(1.05) saturate(1.14) drop-shadow(0 10px 16px rgba(16,38,16,0.32))',
                    'opacity' => 0.99,
                ],
                [
                    'src' => 'images/hero/matcha-leaf-2.webp',
                    'wrapper' => 'right-[0%] lg:right-[-6%] top-[24%] w-7 lg:w-9 z-30',
                    'depth' => 24,
                    'pose' => 'perspective(600px) rotateZ(-14deg) rotateX(16deg) rotateY(-20deg)',
                    'anim' => 'hero-leaf-anim-2',
                    'duration' => '7.6s',
                    'delay' => '-2.7s',
                    'filter' => 'contrast(1.05) saturate(1.14) brightness(1.03) drop-shadow(0 10px 16px rgba(16,38,16,0.30))',
                    'opacity' => 0.99,
                ],
                [
                    'src' => 'images/hero/matcha-leaf-1.webp',
                    'wrapper' => 'left-[0%] lg:left-[-5%] bottom-[24%] w-8 lg:w-10 xl:w-11 z-30',
                    'depth' => 26,
                    'pose' => 'perspective(460px) rotateZ(76deg) rotateX(52deg) rotateY(-12deg)',
                    'anim' => 'hero-leaf-anim-3',
                    'duration' => '6.2s',
                    'delay' => '-0.8s',
                    'filter' => 'contrast(1.05) saturate(1.14) drop-shadow(0 9px 15px rgba(16,38,16,0.30))',
                    'opacity' => 0.99,
                ],
                [
                    'src' => 'images/hero/matcha-leaf-2.webp',
                    'wrapper' => '-left-16 lg:-left-28 top-[34%] w-5 lg:w-7 z-25',
                    'depth' => 17,
                    'pose' => 'perspective(600px) rotateZ(14deg) rotateY(22deg) rotateX(12deg)',
                    'anim' => 'hero-leaf-anim-4',
                    'duration' => '8.4s',
                    'delay' => '-3.5s',
                    'filter' => 'contrast(1.05) saturate(1.14) drop-shadow(0 9px 15px rgba(16,38,16,0.30))',
                    'opacity' => 0.99,
                ],
                [
                    'src' => 'images/hero/matcha-leaf-1.webp',
                    'wrapper' => '-left-14 lg:-left-26 top-[50%] w-9 lg:w-12 z-30',
                    'depth' => 28,
                    'pose' => 'perspective(600px) rotateZ(-14deg) rotateX(26deg) rotateY(-10deg)',
                    'anim' => 'hero-leaf-anim-5',
                    'duration' => '7.2s',
                    'delay' => '-1.9s',
                    'filter' => 'contrast(1.05) saturate(1.14) brightness(1.04) drop-shadow(0 12px 18px rgba(16,38,16,0.34))',
                    'opacity' => 0.98,
                ],
                [
                    'src' => 'images/hero/matcha-leaf-2.webp',
                    'wrapper' => '-right-12 lg:-right-24 top-[18%] w-5 lg:w-7 z-25',
                    'depth' => 16,
                    'pose' => 'perspective(550px) rotateZ(12deg) rotateX(32deg) rotateY(16deg)',
                    'anim' => 'hero-leaf-anim-3',
                    'duration' => '6.4s',
                    'delay' => '-2.3s',
                    'filter' => 'contrast(1.05) saturate(1.14) drop-shadow(0 9px 15px rgba(16,38,16,0.28))',
                    'opacity' => 0.99,
                ],
                [
                    'src' => 'images/hero/matcha-leaf-1.webp',
                    'wrapper' => '-right-9 lg:-right-18 bottom-[12%] w-6 lg:w-8 z-25',
                    'depth' => 22,
                    'pose' => 'perspective(440px) rotateZ(30deg) rotateX(54deg)',
                    'anim' => 'hero-leaf-anim-4',
                    'duration' => '7.8s',
                    'delay' => '-4.1s',
                    'filter' => 'contrast(1.05) saturate(1.14) drop-shadow(0 9px 14px rgba(16,38,16,0.28))',
                    'opacity' => 0.98,
                ],
            ],
        ],
    ];

    $signatureItems = [];
    $matchedSignatureCount = 0;
    foreach ($productAssetMap as $productId => $cfg) {
        $matched = $livePool->first(static function (array $row) use ($productId, $cfg): bool {
            $rowId = $row['menu_id'] ?? $row['id'] ?? null;
            if (is_numeric($rowId) && (int) $rowId === $productId) {
                return true;
            }
            $rowSlug = strtolower(trim((string) ($row['slug'] ?? $row['id'] ?? '')));

            return $rowSlug === strtolower(basename($cfg['fallback_db_image'], '.jpg'));
        });

        if ($matched !== null) {
            $matchedSignatureCount++;
        }

        $dbName = (string) ($matched['name'] ?? $cfg['fallback_name']);
        $displayName = ($productId === 63)
            ? 'Chocolate Pistachio Donut'
            : $dbName;
        $category = (string) ($matched['category_label'] ?? $matched['category'] ?? $cfg['fallback_category']);
        $price = (int) ($matched['price'] ?? $cfg['fallback_price']);
        $desc = trim((string) ($matched['description'] ?? $matched['short_info'] ?? $cfg['fallback_desc']));
        $dbImage = ! empty($matched['image']) ? (string) $matched['image'] : asset($cfg['fallback_db_image']);
        $isolatedUrl = file_exists(public_path($cfg['isolated_image']))
            ? asset($cfg['isolated_image'])
            : $dbImage;

        $decorAssets = [];
        foreach ($cfg['decorations'] as $dec) {
            if (file_exists(public_path($dec['src']))) {
                $dec['url'] = asset($dec['src']);
                $decorAssets[] = $dec;
            }
        }

        $signatureItems[] = [
            'productId' => $productId,
            'cartId' => (string) ($matched['id'] ?? $productId),
            'index' => $cfg['index'],
            'catSlug' => $cfg['cat_slug'],
            'selectorCategory' => $cfg['selector_category'],
            'selectorName' => $cfg['selector_name'],
            'watermark' => $cfg['watermark'],
            'watermarkSize' => $cfg['watermark_size'],
            'name' => $displayName,
            'dbName' => $dbName,
            'category' => $category,
            'price' => $price,
            'priceFormatted' => 'Rp ' . number_format($price, 0, ',', '.'),
            'unit' => $cfg['unit'],
            'description' => $desc,
            'originalDatabaseImage' => $dbImage,
            'mainImage' => $isolatedUrl,
            'floatClass' => $cfg['float_class'],
            'shadowClass' => $cfg['shadow_class'],
            'atmosphere' => $cfg['atmosphere'],
            'mainStyle' => $cfg['main_style'],
            'spotlightLight' => $cfg['spotlight_light'],
            'spotlightDark' => $cfg['spotlight_dark'],
            'decorations' => $decorAssets,
        ];
    }

    if ($matchedSignatureCount === 0 && ! empty($bestMenu) && is_array($bestMenu)) {
        $fallbackStyles = array_values($productAssetMap);
        $signatureItems = [];
        foreach (array_slice($bestMenu, 0, 4) as $bIdx => $bm) {
            $styleTemplate = $fallbackStyles[$bIdx % count($fallbackStyles)];
            $bName = (string) ($bm['name'] ?? 'Nucomu Signature');
            $bCat = strtolower((string) ($bm['category'] ?? 'dessert'));
            $bPrice = (int) ($bm['price'] ?? 0);
            $bImg = (string) ($bm['image'] ?? asset($styleTemplate['fallback_db_image']));
            $signatureItems[] = [
                'productId' => (int) ($bm['menu_id'] ?? $bm['id'] ?? ($bIdx + 1)),
                'cartId' => (string) ($bm['id'] ?? ($bIdx + 1)),
                'index' => str_pad((string) ($bIdx + 1), 2, '0', STR_PAD_LEFT),
                'catSlug' => $bCat,
                'selectorCategory' => (string) ($bm['category_label'] ?? ucfirst($bCat)),
                'selectorName' => $bName,
                'watermark' => strtoupper($bName),
                'watermarkSize' => 'text-[clamp(1.75rem,5vw,5.4rem)]',
                'name' => $bName,
                'displayTitle' => (string) ($bm['display_title'] ?? e($bName)),
                'dbName' => $bName,
                'category' => (string) ($bm['category_label'] ?? ucfirst($bCat)),
                'price' => $bPrice,
                'priceFormatted' => (string) ($bm['price_formatted'] ?? ('Rp ' . number_format($bPrice, 0, ',', '.'))),
                'unit' => (string) ($bm['unit'] ?? '/pcs'),
                'description' => (string) ($bm['description'] ?? $bm['short_info'] ?? ''),
                'originalDatabaseImage' => $bImg,
                'mainImage' => $bImg,
                'floatClass' => $styleTemplate['float_class'],
                'shadowClass' => $styleTemplate['shadow_class'],
                'atmosphere' => 'none',
                'mainStyle' => 'height: clamp(170px, 20vw, 270px); width: auto;',
                'spotlightLight' => $styleTemplate['spotlight_light'],
                'spotlightDark' => $styleTemplate['spotlight_dark'],
                'decorations' => [],
            ];
        }
    }

    $firstSig = $signatureItems[0];
@endphp

<!-- =========================================================================
     BEST MENU DESKTOP — COMPACT, SHARP 3-ZONE SHOWCASE (>= 768px ONLY)
     ========================================================================= -->
<div id="nucomu-signature-showcase"
     class="hidden md:flex nc-sig-canvas relative w-screen left-1/2 -translate-x-1/2 min-h-[410px] lg:min-h-[455px] xl:min-h-[485px] items-center justify-center overflow-x-clip overflow-y-visible select-none group/sig"
     tabindex="0"
     role="region"
     aria-label="Best Menu Signature Nucomu Cafe">

    <!-- Subtle Hero Banner Vertical Grain Texture (feathered top & bottom) -->
    <div class="nc-sig-grain pointer-events-none absolute inset-0 z-0" aria-hidden="true"></div>

    <!-- Monochrome Studio Spotlight Glow Behind Product -->
    <div id="nc-sig-spotlight"
         class="pointer-events-none absolute inset-0 z-5 transition-[background,opacity] duration-[650ms] ease-[cubic-bezier(0.16,1,0.3,1)]"
         style="background: {{ $firstSig['spotlightLight'] }};"
         aria-hidden="true"></div>

    <!-- Subtle Ambient Bokeh Dust Specks (Active when Matcha is selected) -->
    <div id="nc-sig-atmo-bokeh"
         class="{{ $firstSig['atmosphere'] === 'bokeh' ? '' : 'hidden' }} pointer-events-none absolute inset-0 z-5 overflow-hidden"
         aria-hidden="true">
        <span class="nc-sig-speck hero-matcha-speck-1"></span>
        <span class="nc-sig-speck hero-matcha-speck-2"></span>
        <span class="nc-sig-speck hero-matcha-speck-3"></span>
        <span class="nc-sig-speck hero-matcha-speck-4"></span>
        <span class="nc-sig-speck hero-matcha-speck-5"></span>
        <span class="nc-sig-speck hero-matcha-speck-6"></span>
    </div>

    <!-- 1. GIANT BOLD UPPERCASE BACKGROUND TYPOGRAPHY (z-10, scaled ~15% tighter behind dish) -->
    <div id="nc-sig-headline-fade"
         class="nc-sig-fade-host absolute inset-0 flex items-center justify-center z-10 pointer-events-none select-none px-4"
         aria-hidden="true">
        <div id="nc-sig-headline-parallax" class="nc-sig-parallax-layer flex items-center justify-center">
            <span id="nc-sig-watermark"
                  class="nc-sig-giant-text font-sans font-extrabold uppercase {{ $firstSig['watermarkSize'] }} leading-none tracking-tight text-center whitespace-nowrap select-none">
                {{ $firstSig['watermark'] }}
            </span>
        </div>
    </div>

    <!-- 2. CENTER PRODUCT (~18% smaller, never upscaled) + SCATTERED FLOATING SUPPORTING OBJECTS -->
    <div id="nc-sig-stage"
         class="nc-sig-transition-host relative z-20 flex flex-col items-center justify-center px-4 pointer-events-none">
        <div class="relative flex items-center justify-center">

            <!-- Subtle Warm Culinary Steam Wisps (Active when Chicken Cabe Garam is selected) -->
            <div id="nc-sig-atmo-steam"
                 class="{{ $firstSig['atmosphere'] === 'steam' ? '' : 'hidden' }} hero-bistro-steam pointer-events-none select-none"
                 aria-hidden="true">
                <span class="hero-steam-wisp hero-steam-wisp-1"></span>
                <span class="hero-steam-wisp hero-steam-wisp-2"></span>
                <span class="hero-steam-wisp hero-steam-wisp-3"></span>
            </div>

            <!-- Independent Scattered Floating Supporting Objects -->
            <div id="nc-sig-decor-wrap" class="pointer-events-none select-none" aria-hidden="true">
                @foreach($firstSig['decorations'] as $d)
                    <div class="nc-sig-floater nc-sig-parallax-layer absolute {{ $d['wrapper'] }}" data-depth="{{ $d['depth'] }}">
                        <div class="nc-sig-pose w-full h-auto" style="transform: {{ $d['pose'] }};">
                            <img src="{{ $d['url'] }}"
                                 alt=""
                                 draggable="false"
                                 onerror="this.closest('.nc-sig-floater').style.display='none'"
                                 class="w-full h-auto object-contain select-none {{ $d['anim'] }}"
                                 style="animation-duration: {{ $d['duration'] }}; animation-delay: {{ $d['delay'] }}; filter: {{ $d['filter'] }}; opacity: {{ $d['opacity'] }};">
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Main Isolated Database Product (Outer Parallax -> Inner Hero Banner Float) -->
            <div id="nc-sig-main-parallax" class="nc-sig-parallax-layer relative z-20 select-none" data-depth="12">
                <button type="button"
                        id="nc-sig-photo-btn"
                        onclick="openCurrentBestMenuPhoto()"
                        aria-label="Lihat foto {{ $firstSig['dbName'] }}"
                        title="Klik untuk melihat foto"
                        class="pointer-events-auto relative bg-transparent border-0 p-0 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#171717] dark:focus-visible:ring-white rounded-2xl">
                    <img id="nc-sig-main-photo"
                         src="{{ $firstSig['mainImage'] }}"
                         data-original-image="{{ $firstSig['originalDatabaseImage'] }}"
                         data-product-id="{{ $firstSig['productId'] }}"
                         alt="{{ $firstSig['dbName'] }} — Nucomu Cafe"
                         draggable="false"
                         style="{{ $firstSig['mainStyle'] }}"
                         class="{{ $firstSig['floatClass'] }} object-contain select-none">
                </button>
            </div>

            <!-- Proportionally Scaled Ground Shadow -->
            <div id="nc-sig-shadow" class="{{ $firstSig['shadowClass'] }}" aria-hidden="true"></div>
        </div>
    </div>

    <!-- 3. FLANKING LEFT INFO & RIGHT 4-MENU SELECTOR OVERLAY -->
    <div class="pointer-events-none absolute inset-0 z-30 flex items-center justify-center">
        <div class="w-full max-w-[1380px] mx-auto px-12 lg:px-14 xl:px-16 flex items-center justify-between gap-6">

            <!-- LEFT ZONE: Sharp Compact Editorial Info -->
            <div class="pointer-events-auto w-[190px] lg:w-[240px] xl:w-[272px] text-left flex flex-col justify-center select-text">
                <h3 id="nc-sig-title"
                    class="nc-sig-text-fade font-editorial text-[clamp(1.6rem,2.35vw,2.25rem)] font-semibold leading-[1.04] tracking-[-0.02em] text-[#111111] dark:text-white">
                    @if(!empty($firstSig['displayTitle']))
                        {!! $firstSig['displayTitle'] !!}
                    @else
                        {{ $firstSig['name'] }}
                    @endif
                </h3>

                <p id="nc-sig-desc"
                   class="nc-sig-text-fade font-body text-[12px] lg:text-[13px] leading-[1.62] whitespace-normal overflow-visible text-[#303030] dark:text-zinc-200 mt-3">
                    {{ $firstSig['description'] }}
                </p>

                <div class="nc-sig-text-fade flex items-baseline gap-1 mt-4">
                    <span id="nc-sig-price"
                          class="font-editorial text-[clamp(1.4rem,1.9vw,1.85rem)] font-bold text-[#111111] dark:text-white tabular-nums leading-none">
                        {{ $firstSig['priceFormatted'] }}
                    </span>
                    <span id="nc-sig-unit"
                          class="font-body text-[11px] font-medium text-[#555555] dark:text-zinc-300">
                        {{ $firstSig['unit'] }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 mt-4">
                    <button type="button"
                            id="nc-sig-order-btn"
                            aria-label="Pesan {{ $firstSig['dbName'] }} ({{ $firstSig['priceFormatted'] }})"
                            class="h-9 lg:h-[38px] inline-flex items-center justify-center gap-1.5 font-body font-bold text-[10px] lg:text-[10.5px] uppercase tracking-[0.14em] px-4 lg:px-5 rounded-full bg-[#111111] text-white hover:bg-[#2B2B2B] dark:bg-white dark:text-[#111111] dark:hover:bg-[#EEEEEC] transition-all duration-200 active:scale-95 shadow-[0_8px_20px_-6px_rgba(17,17,17,0.35)] group/btn cursor-pointer">
                        <span id="nc-sig-order-label">Pesan Menu</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/btn:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                    <button type="button"
                            id="nc-sig-lihat-btn"
                            class="h-9 inline-flex items-center gap-1 font-body font-semibold text-[10px] uppercase tracking-[0.14em] px-2.5 text-[#303030] hover:text-[#111111] dark:text-zinc-200 dark:hover:text-white underline underline-offset-4 decoration-[#191919]/25 hover:decoration-[#111111] transition-colors cursor-pointer">
                        <span>Lihat Menu</span>
                    </button>
                </div>
            </div>

            <!-- RIGHT ZONE: Compact Vertical 4-Menu Selector (Crisp 1px Dividers) -->
            <div class="pointer-events-auto w-[180px] lg:w-[222px] xl:w-[244px] flex flex-col justify-center"
                 role="tablist"
                 aria-label="Pilih Kategori Best Menu">
                <div class="flex flex-col divide-y divide-[#191919]/15 dark:divide-white/15 border-t border-b border-[#191919]/15 dark:border-white/15">
                    @foreach($signatureItems as $sIdx => $sig)
                        <button type="button"
                                role="tab"
                                data-sig-select="{{ $sIdx }}"
                                data-product-id="{{ $sig['productId'] }}"
                                aria-selected="{{ $sIdx === 0 ? 'true' : 'false' }}"
                                class="nc-sig-selector-item group py-2.5 lg:py-3 text-left flex items-center justify-between gap-2.5 transition-colors cursor-pointer focus:outline-none focus-visible:ring-1 focus-visible:ring-[#171717] dark:focus-visible:ring-white {{ $sIdx === 0 ? 'is-active text-[#111111] dark:text-white' : 'text-[#4A4A48] dark:text-zinc-400 hover:text-[#111111] dark:hover:text-white' }}">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <img src="{{ $sig['mainImage'] }}"
                                     alt=""
                                     draggable="false"
                                     class="hidden lg:block w-8 h-8 object-contain shrink-0 transition-transform duration-300 group-hover:scale-105 {{ $sIdx === 0 ? 'opacity-100' : 'opacity-85 group-hover:opacity-100' }}">
                                <div class="min-w-0">
                                    <span class="block font-body text-[9px] font-semibold uppercase tracking-[0.16em] leading-tight {{ $sIdx === 0 ? 'text-[#2C2C2A] dark:text-zinc-200' : 'text-[#5C5C58] dark:text-zinc-400' }}">
                                        {{ $sig['index'] }} — {{ $sig['selectorCategory'] }}
                                    </span>
                                    <span class="nc-sig-sel-title block font-editorial text-[15px] lg:text-[16.5px] leading-tight mt-0.5 truncate {{ $sIdx === 0 ? 'font-bold text-[#111111] dark:text-white' : 'font-semibold text-[#454543] dark:text-zinc-300 group-hover:text-[#111111] dark:group-hover:text-white' }}">
                                        {{ $sig['selectorName'] }}
                                    </span>
                                </div>
                            </div>
                            <span class="nc-sig-sel-indicator w-1.5 h-1.5 rounded-full shrink-0 transition-all duration-250 {{ $sIdx === 0 ? 'bg-[#111111] dark:bg-white scale-125' : 'bg-[#A8A8A4] dark:bg-zinc-500 group-hover:bg-[#111111] dark:group-hover:bg-zinc-300' }}" aria-hidden="true"></span>
                        </button>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

</div>

<style>
    @media (min-width: 768px) {
        /* Seamless integration on #menu pure monochrome canvas (#FFFFFF light / #111111 dark) */
        #nucomu-signature-showcase.nc-sig-canvas {
            background: radial-gradient(ellipse 62% 58% at 50% 48%, #FFFFFF 0%, #F4F4F2 42%, rgba(255, 255, 255, 0) 76%);
        }
        [data-theme="dark"] #nucomu-signature-showcase.nc-sig-canvas,
        .dark #nucomu-signature-showcase.nc-sig-canvas {
            background: radial-gradient(ellipse 62% 58% at 50% 48%, rgba(40, 40, 40, 0.56) 0%, rgba(22, 22, 22, 0.34) 48%, rgba(17, 17, 17, 0) 78%);
        }

        /* Subtle center-only Banner micro-grain texture feathered radially (zero box borders) */
        #nucomu-signature-showcase .nc-sig-grain {
            background-image: repeating-linear-gradient(
                90deg,
                rgba(17, 17, 17, 0.012) 0px,
                rgba(17, 17, 17, 0.012) 1px,
                transparent 1px,
                transparent 4px
            );
            -webkit-mask-image: radial-gradient(ellipse 62% 62% at 50% 50%, #000 18%, transparent 72%);
            mask-image: radial-gradient(ellipse 62% 62% at 50% 50%, #000 18%, transparent 72%);
        }
        [data-theme="dark"] #nucomu-signature-showcase .nc-sig-grain,
        .dark #nucomu-signature-showcase .nc-sig-grain {
            background-image: repeating-linear-gradient(
                90deg,
                rgba(255, 255, 255, 0.018) 0px,
                rgba(255, 255, 255, 0.018) 1px,
                transparent 1px,
                transparent 4px
            );
        }

        /* Sharp crisp giant typography behind product */
        #nucomu-signature-showcase .nc-sig-giant-text {
            color: #141414;
            letter-spacing: -0.025em;
            animation: heroHeadlineFloat 8.5s ease-in-out infinite alternate;
            will-change: transform;
        }
        [data-theme="dark"] #nucomu-signature-showcase .nc-sig-giant-text,
        .dark #nucomu-signature-showcase .nc-sig-giant-text {
            color: #FFFFFF;
            background: linear-gradient(
                110deg,
                rgba(255, 255, 255, 0.88) 0%,
                rgba(255, 255, 255, 0.96) 28%,
                #ffffff 50%,
                rgba(255, 255, 255, 0.96) 72%,
                rgba(255, 255, 255, 0.88) 100%
            );
            background-size: 220% 100%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 24px rgba(255, 255, 255, 0.18)) drop-shadow(0 2px 8px rgba(0, 0, 0, 0.45));
        }

        /* Proportionally scaled crisp neutral ground shadows synchronized with floating product */
        #nucomu-signature-showcase .nc-sig-shadow-food {
            position: absolute;
            bottom: -14px;
            left: 50%;
            transform: translateX(-50%);
            width: 72%;
            max-width: 195px;
            height: 22px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(17, 17, 17, 0.36) 0%, rgba(17, 17, 17, 0.14) 44%, rgba(17, 17, 17, 0) 74%);
            filter: blur(6px);
            z-index: 15;
            animation: heroWarmShadowPulse 5.5s ease-in-out infinite alternate;
        }
        #nucomu-signature-showcase .nc-sig-shadow-cup {
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 64%;
            max-width: 165px;
            height: 20px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(17, 17, 17, 0.40) 0%, rgba(17, 17, 17, 0.16) 44%, rgba(17, 17, 17, 0) 74%);
            filter: blur(6px);
            z-index: 15;
            animation: hero-shadow-pulse 6.2s ease-in-out infinite alternate;
        }
        [data-theme="dark"] #nucomu-signature-showcase .nc-sig-shadow-food,
        .dark #nucomu-signature-showcase .nc-sig-shadow-food,
        [data-theme="dark"] #nucomu-signature-showcase .nc-sig-shadow-cup,
        .dark #nucomu-signature-showcase .nc-sig-shadow-cup {
            background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.65) 0%, rgba(0, 0, 0, 0.22) 45%, rgba(0, 0, 0, 0) 74%);
        }

        /* Natural photographic clarity & dimensional studio shadow per category */
        #nucomu-signature-showcase #nc-sig-main-photo[data-product-id="63"] {
            filter: contrast(1.06) saturate(1.12) brightness(1.01)
                    drop-shadow(0 22px 30px rgba(17, 17, 17, 0.24))
                    drop-shadow(0 6px 12px rgba(17, 17, 17, 0.14));
        }
        #nucomu-signature-showcase #nc-sig-main-photo[data-product-id="46"] {
            filter: contrast(1.05) saturate(1.10) brightness(1.01)
                    drop-shadow(0 22px 30px rgba(17, 17, 17, 0.22))
                    drop-shadow(0 6px 12px rgba(17, 17, 17, 0.13));
        }
        #nucomu-signature-showcase #nc-sig-main-photo[data-product-id="32"] {
            filter: contrast(1.06) saturate(1.10) brightness(1.01)
                    drop-shadow(0 22px 30px rgba(17, 17, 17, 0.24))
                    drop-shadow(0 6px 12px rgba(17, 17, 17, 0.14));
        }
        #nucomu-signature-showcase #nc-sig-main-photo[data-product-id="36"] {
            filter: contrast(1.05) saturate(1.10) brightness(1.01)
                    drop-shadow(0 22px 30px rgba(17, 17, 17, 0.22))
                    drop-shadow(0 6px 12px rgba(17, 17, 17, 0.13));
        }
        [data-theme="dark"] #nucomu-signature-showcase #nc-sig-main-photo,
        .dark #nucomu-signature-showcase #nc-sig-main-photo {
            filter: contrast(1.05) saturate(1.10) drop-shadow(0 24px 36px rgba(0, 0, 0, 0.68));
        }

        /* Bokeh specks for Matcha */
        #nucomu-signature-showcase .nc-sig-speck {
            position: absolute;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(23, 23, 23, 0.14) 0%, rgba(23, 23, 23, 0.04) 60%, transparent 100%);
            pointer-events: none;
            will-change: transform, opacity;
        }
        [data-theme="dark"] #nucomu-signature-showcase .nc-sig-speck,
        .dark #nucomu-signature-showcase .nc-sig-speck {
            background: radial-gradient(circle, rgba(255, 255, 255, 0.65) 0%, rgba(184, 184, 182, 0.15) 60%, transparent 100%);
        }

        #nucomu-signature-showcase .nc-sig-pose {
            transform-style: preserve-3d;
        }

        #nucomu-signature-showcase .nc-sig-parallax-layer {
            transition: transform 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
            will-change: transform;
        }

        /* Subtle in-place crossfade swap without off-screen entrance */
        #nucomu-signature-showcase .nc-sig-transition-host {
            transition: opacity 220ms cubic-bezier(0.16, 1, 0.3, 1), transform 260ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        #nucomu-signature-showcase .nc-sig-transition-host.is-swapping {
            opacity: 0;
            transform: scale(0.96);
        }
        #nucomu-signature-showcase .nc-sig-fade-host,
        #nucomu-signature-showcase .nc-sig-text-fade {
            transition: opacity 190ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        #nucomu-signature-showcase .nc-sig-fade-host.is-swapping,
        #nucomu-signature-showcase .nc-sig-text-fade.is-swapping {
            opacity: 0.15;
        }

        /* Ensure complete unwrapped product descriptions across all 4 categories */
        #nucomu-signature-showcase #nc-sig-desc {
            display: block;
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            -webkit-line-clamp: unset;
            -webkit-box-orient: initial;
            max-height: none;
            height: auto;
            overflow-wrap: break-word;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #nucomu-signature-showcase .hero-donut-3d,
        #nucomu-signature-showcase .hero-float-cake,
        #nucomu-signature-showcase .hero-float-idle,
        #nucomu-signature-showcase .hero-matcha-glass,
        #nucomu-signature-showcase .hero-bean-anim-1,
        #nucomu-signature-showcase .hero-bean-anim-2,
        #nucomu-signature-showcase .hero-bean-anim-3,
        #nucomu-signature-showcase .hero-bean-anim-4,
        #nucomu-signature-showcase .hero-leaf-anim-1,
        #nucomu-signature-showcase .hero-leaf-anim-2,
        #nucomu-signature-showcase .hero-leaf-anim-3,
        #nucomu-signature-showcase .hero-leaf-anim-4,
        #nucomu-signature-showcase .hero-leaf-anim-5,
        #nucomu-signature-showcase .hero-leaf-anim-6,
        #nucomu-signature-showcase .nc-sig-shadow-food,
        #nucomu-signature-showcase .nc-sig-shadow-cup,
        #nucomu-signature-showcase .hero-steam-wisp,
        #nucomu-signature-showcase .nc-sig-speck,
        #nucomu-signature-showcase .nc-sig-giant-text,
        #nucomu-signature-showcase .nc-sig-parallax-layer,
        #nucomu-signature-showcase .nc-sig-transition-host,
        #nucomu-signature-showcase .nc-sig-fade-host,
        #nucomu-signature-showcase .nc-sig-text-fade {
            animation: none !important;
            transition: none !important;
            transform: none !important;
        }
        #nucomu-signature-showcase #nc-sig-atmo-steam {
            display: none !important;
        }
    }
</style>

<script>
    (function () {
        const items = @json($signatureItems);
        const root = document.getElementById('nucomu-signature-showcase');
        if (!root || !items.length) return;

        const stage = document.getElementById('nc-sig-stage');
        const headlineFade = document.getElementById('nc-sig-headline-fade');
        const spotlightEl = document.getElementById('nc-sig-spotlight');
        const watermarkEl = document.getElementById('nc-sig-watermark');
        const bokehEl = document.getElementById('nc-sig-atmo-bokeh');
        const steamEl = document.getElementById('nc-sig-atmo-steam');
        const decorWrap = document.getElementById('nc-sig-decor-wrap');
        const mainPhoto = document.getElementById('nc-sig-main-photo');
        const photoBtn = document.getElementById('nc-sig-photo-btn');
        const shadowEl = document.getElementById('nc-sig-shadow');
        const headlineParallax = document.getElementById('nc-sig-headline-parallax');
        const mainParallax = document.getElementById('nc-sig-main-parallax');
        const titleEl = document.getElementById('nc-sig-title');
        const descEl = document.getElementById('nc-sig-desc');
        const priceEl = document.getElementById('nc-sig-price');
        const unitEl = document.getElementById('nc-sig-unit');
        const lihatBtn = document.getElementById('nc-sig-lihat-btn');
        const orderBtn = document.getElementById('nc-sig-order-btn');
        const orderLabel = document.getElementById('nc-sig-order-label');
        const selectorItems = Array.from(root.querySelectorAll('[data-sig-select]'));
        const textFadeTargets = [titleEl, descEl, priceEl?.parentElement].filter(Boolean);

        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const hasFinePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
        let activeIdx = 0;
        let swapTimer = null;
        let orderResetTimer = null;
        let parallaxRaf = null;

        function isDarkModeActive() {
            return document.documentElement.classList.contains('dark')
                || document.documentElement.getAttribute('data-theme') === 'dark';
        }

        function applySpotlightTheme(item) {
            if (!spotlightEl || !item) return;
            spotlightEl.style.background = isDarkModeActive() ? item.spotlightDark : item.spotlightLight;
        }

        applySpotlightTheme(items[activeIdx]);
        if (typeof MutationObserver !== 'undefined') {
            const themeObserver = new MutationObserver(() => applySpotlightTheme(items[activeIdx]));
            themeObserver.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['class', 'data-theme']
            });
        }

        // Preload isolated product & supporting images on idle for instant category switching
        const preloadAll = () => {
            items.forEach((item) => {
                const img = new Image();
                img.src = item.mainImage;
                item.decorations.forEach((d) => {
                    const di = new Image();
                    di.src = d.url;
                });
            });
        };
        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(preloadAll);
        } else {
            window.setTimeout(preloadAll, 400);
        }

        function buildDecorMarkup(decorations) {
            return decorations.map((d) => (
                `<div class="nc-sig-floater nc-sig-parallax-layer absolute ${d.wrapper}" data-depth="${d.depth}">` +
                    `<div class="nc-sig-pose w-full h-auto" style="transform: ${d.pose};">` +
                        `<img src="${d.url}" alt="" draggable="false" onerror="this.closest('.nc-sig-floater').style.display='none'" ` +
                             `class="w-full h-auto object-contain select-none ${d.anim}" ` +
                             `style="animation-duration: ${d.duration}; animation-delay: ${d.delay}; filter: ${d.filter}; opacity: ${d.opacity};">` +
                    `</div>` +
                `</div>`
            )).join('');
        }

        function resetParallaxTransforms() {
            root.querySelectorAll('.nc-sig-parallax-layer').forEach((el) => {
                el.style.transform = '';
            });
        }

        // Smooth 3D Mouse Parallax mirroring Hero Banner (`nucomu.js` lines 791-860)
        if (hasFinePointer && !reducedMotion) {
            root.addEventListener('mousemove', (e) => {
                if (parallaxRaf) window.cancelAnimationFrame(parallaxRaf);
                parallaxRaf = window.requestAnimationFrame(() => {
                    const rect = root.getBoundingClientRect();
                    if (!rect.width || !rect.height) return;
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;

                    if (mainParallax) {
                        mainParallax.style.transform = `translate3d(${(x * 10).toFixed(2)}px, ${(y * 10).toFixed(2)}px, 0)`;
                    }
                    if (headlineParallax) {
                        headlineParallax.style.transform = `translate3d(${(x * -7).toFixed(2)}px, ${(y * -7).toFixed(2)}px, 0)`;
                    }
                    root.querySelectorAll('.nc-sig-floater').forEach((floater) => {
                        const depth = parseFloat(floater.dataset.depth || '18');
                        floater.style.transform = `translate3d(${(x * depth).toFixed(2)}px, ${(y * depth).toFixed(2)}px, 0)`;
                    });
                });
            });

            root.addEventListener('mouseleave', () => {
                if (parallaxRaf) {
                    window.cancelAnimationFrame(parallaxRaf);
                    parallaxRaf = null;
                }
                resetParallaxTransforms();
            });
        }

        function selectSignature(index) {
            const target = ((index % items.length) + items.length) % items.length;
            if (target === activeIdx) return;
            const item = items[target];
            activeIdx = target;

            if (swapTimer) {
                window.clearTimeout(swapTimer);
                swapTimer = null;
            }
            if (orderResetTimer) {
                window.clearTimeout(orderResetTimer);
                orderResetTimer = null;
            }

            selectorItems.forEach((btn, i) => {
                const isActive = i === target;
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                btn.classList.toggle('is-active', isActive);
                btn.className = 'nc-sig-selector-item group py-2.5 lg:py-3 text-left flex items-center justify-between gap-2.5 transition-colors cursor-pointer focus:outline-none focus-visible:ring-1 focus-visible:ring-[#171717] dark:focus-visible:ring-white '
                    + (isActive ? 'is-active text-[#111111] dark:text-white' : 'text-[#4A4A48] dark:text-zinc-400 hover:text-[#111111] dark:hover:text-white');
                const thumb = btn.querySelector('img');
                const catSpan = btn.querySelector('span:first-child');
                const titleSpan = btn.querySelector('.nc-sig-sel-title');
                const ind = btn.querySelector('.nc-sig-sel-indicator');
                if (thumb) {
                    thumb.className = 'hidden lg:block w-8 h-8 object-contain shrink-0 transition-transform duration-300 group-hover:scale-105 '
                        + (isActive ? 'opacity-100' : 'opacity-85 group-hover:opacity-100');
                }
                if (catSpan) {
                    catSpan.className = 'block font-body text-[9px] font-semibold uppercase tracking-[0.16em] leading-tight '
                        + (isActive ? 'text-[#2C2C2A] dark:text-zinc-200' : 'text-[#5C5C58] dark:text-zinc-400');
                }
                if (titleSpan) {
                    titleSpan.className = 'nc-sig-sel-title block font-editorial text-[15px] lg:text-[16.5px] leading-tight mt-0.5 truncate '
                        + (isActive ? 'font-bold text-[#111111] dark:text-white' : 'font-semibold text-[#454543] dark:text-zinc-300 group-hover:text-[#111111] dark:group-hover:text-white');
                }
                if (ind) {
                    ind.className = 'nc-sig-sel-indicator w-1.5 h-1.5 rounded-full shrink-0 transition-all duration-250 '
                        + (isActive ? 'bg-[#111111] dark:bg-white scale-125' : 'bg-[#A8A8A4] dark:bg-zinc-500 group-hover:bg-[#111111] dark:group-hover:bg-zinc-300');
                }
            });

            const commitSwap = () => {
                if (titleEl) {
                    if (item.displayTitle) titleEl.innerHTML = item.displayTitle;
                    else titleEl.textContent = item.name;
                }
                if (descEl) descEl.textContent = item.description;
                if (priceEl) priceEl.textContent = item.priceFormatted;
                if (unitEl) unitEl.textContent = item.unit;
                if (orderLabel) orderLabel.textContent = 'Pesan Menu';
                if (orderBtn) orderBtn.setAttribute('aria-label', `Pesan ${item.dbName} (${item.priceFormatted})`);
                if (photoBtn) photoBtn.setAttribute('aria-label', `Lihat foto ${item.dbName}`);

                if (watermarkEl) {
                    watermarkEl.textContent = item.watermark;
                    watermarkEl.className = `nc-sig-giant-text font-sans font-extrabold uppercase ${item.watermarkSize} leading-none tracking-tight text-center whitespace-nowrap select-none`;
                }
                applySpotlightTheme(item);

                if (bokehEl) bokehEl.classList.toggle('hidden', item.atmosphere !== 'bokeh');
                if (steamEl) steamEl.classList.toggle('hidden', item.atmosphere !== 'steam');

                mainPhoto.src = item.mainImage;
                mainPhoto.setAttribute('data-original-image', item.originalDatabaseImage);
                mainPhoto.setAttribute('data-product-id', String(item.productId));
                mainPhoto.alt = `${item.dbName} — Nucomu Cafe`;
                mainPhoto.setAttribute('style', item.mainStyle);
                mainPhoto.className = `${item.floatClass} object-contain select-none`;

                if (shadowEl) shadowEl.className = item.shadowClass;
                if (decorWrap) decorWrap.innerHTML = buildDecorMarkup(item.decorations);

                stage.classList.remove('is-swapping');
                if (headlineFade) headlineFade.classList.remove('is-swapping');
                textFadeTargets.forEach((el) => el.classList.remove('is-swapping'));
            };

            if (reducedMotion) {
                commitSwap();
            } else {
                stage.classList.add('is-swapping');
                if (headlineFade) headlineFade.classList.add('is-swapping');
                textFadeTargets.forEach((el) => el.classList.add('is-swapping'));
                swapTimer = window.setTimeout(commitSwap, 190);
            }
        }

        window.selectBestMenuShowcaseCategory = function (catSlugOrIndex) {
            if (typeof catSlugOrIndex === 'number') {
                selectSignature(catSlugOrIndex);
                return;
            }
            const slug = String(catSlugOrIndex || '').toLowerCase().trim();
            const foundIdx = items.findIndex((it) => it.catSlug === slug || it.category.toLowerCase() === slug);
            if (foundIdx >= 0) selectSignature(foundIdx);
        };

        selectorItems.forEach((btn) => {
            btn.addEventListener('click', () => selectSignature(parseInt(btn.dataset.sigSelect, 10) || 0));
        });

        root.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                e.preventDefault();
                selectSignature(activeIdx + 1);
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                selectSignature(activeIdx - 1);
            }
        });

        if (lihatBtn) {
            lihatBtn.addEventListener('click', () => {
                const item = items[activeIdx];
                const catBtn = document.querySelector(`.cat-circle-btn[data-cat-id="${item.catSlug}"]`);
                if (catBtn && typeof window.handleCircularCategoryClick === 'function' && !catBtn.classList.contains('active-cat')) {
                    window.handleCircularCategoryClick(item.catSlug, catBtn);
                }
                const targetEl = document.getElementById('recommendations-carousel-controls')
                    || document.getElementById('recommendations-viewport')
                    || document.getElementById('menu');
                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
                }
            });
        }

        if (orderBtn) {
            orderBtn.addEventListener('click', () => {
                const item = items[activeIdx];
                if (typeof window.addToCart === 'function') {
                    const added = window.addToCart(item.cartId, item.dbName, item.price, null, item.originalDatabaseImage);
                    if (added !== false && orderLabel) {
                        orderLabel.textContent = 'Masuk Keranjang ✓';
                        if (orderResetTimer) window.clearTimeout(orderResetTimer);
                        orderResetTimer = window.setTimeout(() => {
                            orderLabel.textContent = 'Pesan Menu';
                        }, 1500);
                    }
                }
            });
        }
    })();
</script>
