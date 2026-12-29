@php
    /**
     * Complete Desktop & Laptop Menu Catalogue Showcase (>= 768px ONLY)
     * Architecture: Interactive Scroll-Driven Floating Food Showcase
     * Color System: Warm Ivory (#F5F2EC), White (#FFFFFF), Light Gray (#E5E4E0),
     *               Ink Black (#191919), Charcoal (#30302D), Medium Gray (#8A8A86).
     */
    $cataloguePool = collect($recommendations ?? [])->values();

    $decorResolver = static function (array $item): array {
        $slug = strtolower((string) ($item['id'] ?? ''));
        $cat = strtolower((string) ($item['category'] ?? 'coffee'));

        // Reusable independent studio decor library (no cropped dish parts!)
        $assets = [
            'pista1' => 'images/best-menu/decor/pista-shell-1.png',
            'pista2' => 'images/best-menu/decor/pista-shell-2.png',
            'pista3' => 'images/best-menu/decor/pista-2.png',
            'pista4' => 'images/best-menu/decor/pista-3.png',
            'choco1' => 'images/best-menu/decor/choco-2.png',
            'choco2' => 'images/best-menu/decor/choco-3.png',
            'choco3' => 'images/best-menu/decor/choco-4.png',
            'curl1' => 'images/best-menu/decor/choco-curl-1.png',
            'curl2' => 'images/best-menu/decor/choco-curl-2.png',
            'straw1' => 'images/best-menu/decor/strawberry-1.png',
            'straw2' => 'images/best-menu/decor/strawberry-2.png',
            'straw3' => 'images/best-menu/decor/strawberry-3.png',
            'straw4' => 'images/best-menu/decor/strawberry-4.png',
            'bean1' => 'images/best-menu/decor/bean-1.png',
            'bean2' => 'images/best-menu/decor/bean-3.png',
            'bean3' => 'images/best-menu/decor/bean-5.png',
            'bean4' => 'images/best-menu/decor/bean-6.png',
            'matcha1' => 'images/hero/matcha-leaf-1.webp',
            'matcha2' => 'images/hero/matcha-leaf-2.webp',
            'chili' => 'images/hero/garnish-chili.webp',
            'leaf' => 'images/hero/garnish-leaf.webp',
            'scallion' => 'images/hero/garnish-scallion.webp',
            'blueberry' => 'images/catalogue/decor/blueberries.png',
            'ice' => 'images/catalogue/decor/ice-cube.png',
            'lychee' => 'images/catalogue/decor/lychee.png',
            'lemon' => 'images/catalogue/decor/lemon-slice.png',
            'banana' => 'images/catalogue/decor/banana-slice.png',
            'pea' => 'images/catalogue/decor/butterfly-pea.png',
            'caramel' => 'images/catalogue/decor/caramel-cube.png',
            'lotus' => 'images/catalogue/decor/lotus-biscuit.png',
            'oreo' => 'images/catalogue/decor/oreo-piece.png',
            'cream' => 'images/catalogue/decor/cream-swirl.png',
        ];

        $slots = match (true) {
            str_contains($slug, 'pistachio') => [
                ['src' => $assets['pista1'], 'pos' => '-left-14 lg:-left-20 top-2 w-11 lg:w-13 z-30', 'depth' => 26, 'rot' => -18, 'anim' => 'hero-bean-anim-1', 'dur' => '5.4s', 'del' => '-0.8s'],
                ['src' => $assets['curl1'],  'pos' => 'left-1/2 translate-x-6 -top-8 w-9 lg:w-11 z-25', 'depth' => 20, 'rot' => -12, 'anim' => 'hero-bean-anim-4', 'dur' => '6.1s', 'del' => '-2.1s'],
                ['src' => $assets['choco2'], 'pos' => '-right-14 lg:-right-22 top-4 w-11 lg:w-14 z-30', 'depth' => 28, 'rot' => 22, 'anim' => 'hero-bean-anim-3', 'dur' => '5.8s', 'del' => '-1.3s'],
                ['src' => $assets['pista3'], 'pos' => '-right-10 lg:-right-16 bottom-10 w-8 lg:w-10 z-20', 'depth' => 16, 'rot' => 28, 'anim' => 'hero-bean-anim-2', 'dur' => '6.5s', 'del' => '-3.1s'],
                ['src' => $assets['pista2'], 'pos' => 'right-2 -bottom-9 w-10 lg:w-12 z-25', 'depth' => 22, 'rot' => 12, 'anim' => 'hero-bean-anim-1', 'dur' => '5.9s', 'del' => '-1.8s'],
                ['src' => $assets['choco1'], 'pos' => '-left-12 lg:-left-18 bottom-4 w-10 lg:w-12 z-25', 'depth' => 24, 'rot' => -15, 'anim' => 'hero-bean-anim-3', 'dur' => '6.7s', 'del' => '-2.8s'],
            ],
            str_contains($slug, 'strawberry') || str_contains($slug, 'shortcake') || str_contains($slug, 'whole-cheesecake') => [
                ['src' => $assets['straw1'], 'pos' => '-left-14 lg:-left-20 top-3 w-11 lg:w-13 z-30', 'depth' => 26, 'rot' => -20, 'anim' => 'hero-bean-anim-1', 'dur' => '5.6s', 'del' => '-0.7s'],
                ['src' => $assets['cream'],  'pos' => 'left-1/2 translate-x-6 -top-8 w-10 lg:w-12 z-25', 'depth' => 19, 'rot' => -10, 'anim' => 'hero-bean-anim-4', 'dur' => '6.2s', 'del' => '-2.0s'],
                ['src' => $assets['straw2'], 'pos' => '-right-14 lg:-right-20 top-4 w-10 lg:w-13 z-30', 'depth' => 28, 'rot' => 18, 'anim' => 'hero-bean-anim-3', 'dur' => '5.9s', 'del' => '-1.4s'],
                ['src' => $assets['straw4'], 'pos' => '-right-8 lg:-right-14 bottom-6 w-8 lg:w-10 z-20', 'depth' => 16, 'rot' => 25, 'anim' => 'hero-bean-anim-2', 'dur' => '6.6s', 'del' => '-3.2s'],
                ['src' => $assets['straw3'], 'pos' => '-left-10 lg:-left-16 bottom-3 w-9 lg:w-11 z-25', 'depth' => 22, 'rot' => -14, 'anim' => 'hero-bean-anim-1', 'dur' => '6.3s', 'del' => '-2.5s'],
            ],
            str_contains($slug, 'choco-berry') => [
                ['src' => $assets['straw1'],    'pos' => '-left-14 lg:-left-20 top-2 w-10 lg:w-12 z-30', 'depth' => 26, 'rot' => -18, 'anim' => 'hero-bean-anim-1', 'dur' => '5.4s', 'del' => '-0.8s'],
                ['src' => $assets['choco2'],    'pos' => '-right-14 lg:-right-20 top-3 w-10 lg:w-13 z-30', 'depth' => 28, 'rot' => 20, 'anim' => 'hero-bean-anim-3', 'dur' => '5.8s', 'del' => '-1.6s'],
                ['src' => $assets['blueberry'], 'pos' => 'left-1/2 translate-x-6 -top-8 w-9 lg:w-11 z-25', 'depth' => 19, 'rot' => 12, 'anim' => 'hero-bean-anim-4', 'dur' => '6.3s', 'del' => '-2.2s'],
                ['src' => $assets['curl2'],     'pos' => '-left-10 lg:-left-16 bottom-4 w-9 lg:w-11 z-25', 'depth' => 22, 'rot' => -16, 'anim' => 'hero-bean-anim-2', 'dur' => '6.1s', 'del' => '-2.9s'],
                ['src' => $assets['straw3'],    'pos' => '-right-10 lg:-right-14 bottom-4 w-9 lg:w-11 z-25', 'depth' => 21, 'rot' => 16, 'anim' => 'hero-bean-anim-1', 'dur' => '5.7s', 'del' => '-1.4s'],
            ],
            str_contains($slug, 'blueberry') => [
                ['src' => $assets['blueberry'], 'pos' => '-left-14 lg:-left-20 top-2 w-11 lg:w-13 z-30', 'depth' => 26, 'rot' => -14, 'anim' => 'hero-bean-anim-1', 'dur' => '5.6s', 'del' => '-0.9s'],
                ['src' => $assets['cream'],     'pos' => 'left-1/2 translate-x-6 -top-8 w-10 lg:w-12 z-25', 'depth' => 20, 'rot' => 10, 'anim' => 'hero-bean-anim-4', 'dur' => '6.2s', 'del' => '-2.3s'],
                ['src' => $assets['blueberry'], 'pos' => '-right-14 lg:-right-20 top-6 w-10 lg:w-12 z-30', 'depth' => 27, 'rot' => 24, 'anim' => 'hero-bean-anim-3', 'dur' => '5.8s', 'del' => '-1.4s'],
                ['src' => $assets['matcha2'],   'pos' => '-right-8 lg:-right-14 bottom-6 w-8 lg:w-10 z-20', 'depth' => 17, 'rot' => 28, 'anim' => 'hero-leaf-anim-2', 'dur' => '6.7s', 'del' => '-3.1s'],
                ['src' => $assets['blueberry'], 'pos' => '-left-10 lg:-left-16 bottom-3 w-9 lg:w-11 z-25', 'depth' => 22, 'rot' => -20, 'anim' => 'hero-bean-anim-2', 'dur' => '6.4s', 'del' => '-2.7s'],
            ],
            str_contains($slug, 'tiramisu') => [
                ['src' => $assets['bean3'],  'pos' => '-left-14 lg:-left-20 top-3 w-9 lg:w-11 z-30', 'depth' => 26, 'rot' => -24, 'anim' => 'hero-bean-anim-1', 'dur' => '5.5s', 'del' => '-0.7s'],
                ['src' => $assets['cream'],  'pos' => 'left-1/2 translate-x-5 -top-8 w-10 lg:w-12 z-25', 'depth' => 19, 'rot' => -8, 'anim' => 'hero-bean-anim-4', 'dur' => '6.1s', 'del' => '-2.0s'],
                ['src' => $assets['choco2'], 'pos' => '-right-14 lg:-right-20 top-5 w-10 lg:w-13 z-30', 'depth' => 27, 'rot' => 18, 'anim' => 'hero-bean-anim-3', 'dur' => '5.9s', 'del' => '-1.5s'],
                ['src' => $assets['bean1'],  'pos' => '-right-10 lg:-right-16 bottom-8 w-8 lg:w-9 z-20', 'depth' => 16, 'rot' => 22, 'anim' => 'hero-bean-anim-2', 'dur' => '6.6s', 'del' => '-3.2s'],
                ['src' => $assets['curl2'],  'pos' => '-left-10 lg:-left-16 bottom-4 w-9 lg:w-11 z-25', 'depth' => 22, 'rot' => -16, 'anim' => 'hero-bean-anim-1', 'dur' => '6.2s', 'del' => '-2.5s'],
            ],
            str_contains($slug, 'banoffee') || str_contains($slug, 'bannoreo') || str_contains($slug, 'choco-banana') => [
                ['src' => $assets['banana'],  'pos' => '-left-14 lg:-left-20 top-3 w-10 lg:w-12 z-30', 'depth' => 26, 'rot' => -18, 'anim' => 'hero-bean-anim-1', 'dur' => '5.5s', 'del' => '-0.8s'],
                ['src' => str_contains($slug, 'oreo') ? $assets['oreo'] : $assets['caramel'], 'pos' => 'left-1/2 translate-x-5 -top-8 w-10 lg:w-12 z-25', 'depth' => 20, 'rot' => 12, 'anim' => 'hero-bean-anim-4', 'dur' => '6.0s', 'del' => '-2.1s'],
                ['src' => $assets['choco3'],  'pos' => '-right-14 lg:-right-20 top-5 w-10 lg:w-12 z-30', 'depth' => 27, 'rot' => 20, 'anim' => 'hero-bean-anim-3', 'dur' => '5.8s', 'del' => '-1.5s'],
                ['src' => $assets['cream'],   'pos' => '-right-9 lg:-right-15 bottom-6 w-9 lg:w-11 z-20', 'depth' => 17, 'rot' => -10, 'anim' => 'hero-bean-anim-2', 'dur' => '6.5s', 'del' => '-3.0s'],
                ['src' => $assets['banana'],  'pos' => '-left-10 lg:-left-16 bottom-3 w-9 lg:w-11 z-25', 'depth' => 22, 'rot' => 24, 'anim' => 'hero-bean-anim-1', 'dur' => '6.3s', 'del' => '-2.6s'],
            ],
            str_contains($slug, 'caramel') || str_contains($slug, 'brulee') || str_contains($slug, 'lotus') || str_contains($slug, 'butterscloud') => [
                ['src' => str_contains($slug, 'lotus') ? $assets['lotus'] : $assets['caramel'], 'pos' => '-left-14 lg:-left-20 top-3 w-11 lg:w-13 z-30', 'depth' => 26, 'rot' => -16, 'anim' => 'hero-bean-anim-1', 'dur' => '5.5s', 'del' => '-0.7s'],
                ['src' => $assets['cream'],   'pos' => 'left-1/2 translate-x-5 -top-8 w-10 lg:w-12 z-25', 'depth' => 20, 'rot' => 10, 'anim' => 'hero-bean-anim-4', 'dur' => '6.1s', 'del' => '-2.1s'],
                ['src' => $assets['caramel'], 'pos' => '-right-14 lg:-right-20 top-5 w-10 lg:w-12 z-30', 'depth' => 27, 'rot' => 22, 'anim' => 'hero-bean-anim-3', 'dur' => '5.9s', 'del' => '-1.4s'],
                ['src' => $assets['lotus'],   'pos' => '-right-10 lg:-right-16 bottom-7 w-9 lg:w-11 z-20', 'depth' => 17, 'rot' => 16, 'anim' => 'hero-bean-anim-2', 'dur' => '6.5s', 'del' => '-3.1s'],
                ['src' => $assets['curl1'],   'pos' => '-left-10 lg:-left-16 bottom-4 w-9 lg:w-11 z-25', 'depth' => 22, 'rot' => -18, 'anim' => 'hero-bean-anim-1', 'dur' => '6.3s', 'del' => '-2.5s'],
            ],
            str_contains($slug, 'oreo') || str_contains($slug, 'chocolate') || str_contains($slug, 'almond') || str_contains($slug, 'musmora') => [
                ['src' => str_contains($slug, 'oreo') ? $assets['oreo'] : $assets['choco1'], 'pos' => '-left-14 lg:-left-20 top-2 w-10 lg:w-13 z-30', 'depth' => 26, 'rot' => -18, 'anim' => 'hero-bean-anim-1', 'dur' => '5.5s', 'del' => '-0.8s'],
                ['src' => $assets['curl1'],  'pos' => 'left-1/2 translate-x-5 -top-8 w-9 lg:w-11 z-25', 'depth' => 20, 'rot' => -10, 'anim' => 'hero-bean-anim-4', 'dur' => '6.1s', 'del' => '-2.2s'],
                ['src' => $assets['choco2'], 'pos' => '-right-14 lg:-right-20 top-5 w-10 lg:w-13 z-30', 'depth' => 27, 'rot' => 20, 'anim' => 'hero-bean-anim-3', 'dur' => '5.9s', 'del' => '-1.4s'],
                ['src' => str_contains($slug, 'chocolate') || str_contains($slug, 'almond') ? $assets['ice'] : $assets['cream'], 'pos' => '-right-10 lg:-right-16 bottom-7 w-9 lg:w-11 z-20', 'depth' => 17, 'rot' => 15, 'anim' => 'hero-bean-anim-2', 'dur' => '6.5s', 'del' => '-3.1s'],
                ['src' => $assets['choco3'], 'pos' => '-left-10 lg:-left-16 bottom-4 w-9 lg:w-11 z-25', 'depth' => 22, 'rot' => -16, 'anim' => 'hero-bean-anim-1', 'dur' => '6.3s', 'del' => '-2.6s'],
            ],
            str_contains($slug, 'matcha') => [
                ['src' => $assets['matcha2'], 'pos' => '-left-14 lg:-left-22 top-2 w-9 lg:w-11 z-30', 'depth' => 26, 'rot' => -28, 'anim' => 'hero-leaf-anim-1', 'dur' => '6.4s', 'del' => '-1.0s'],
                ['src' => str_contains($slug, 'berry') ? $assets['straw2'] : $assets['ice'], 'pos' => 'left-1/2 translate-x-5 -top-8 w-9 lg:w-11 z-25', 'depth' => 19, 'rot' => 14, 'anim' => 'hero-bean-anim-4', 'dur' => '6.0s', 'del' => '-2.1s'],
                ['src' => $assets['matcha1'], 'pos' => '-right-14 lg:-right-22 top-6 w-10 lg:w-12 z-30', 'depth' => 27, 'rot' => 22, 'anim' => 'hero-leaf-anim-2', 'dur' => '7.0s', 'del' => '-1.6s'],
                ['src' => $assets['ice'],     'pos' => '-right-10 lg:-right-16 bottom-8 w-9 lg:w-10 z-20', 'depth' => 17, 'rot' => -16, 'anim' => 'hero-bean-anim-2', 'dur' => '6.3s', 'del' => '-3.0s'],
                ['src' => $assets['matcha2'], 'pos' => '-left-12 lg:-left-18 bottom-4 w-8 lg:w-10 z-25', 'depth' => 22, 'rot' => 35, 'anim' => 'hero-leaf-anim-3', 'dur' => '6.8s', 'del' => '-2.5s'],
            ],
            str_contains($slug, 'midnight-whisper') || str_contains($slug, 'butterfly-purple') => [
                ['src' => $assets['pea'],     'pos' => '-left-14 lg:-left-20 top-2 w-10 lg:w-12 z-30', 'depth' => 26, 'rot' => -18, 'anim' => 'hero-bean-anim-1', 'dur' => '5.6s', 'del' => '-0.9s'],
                ['src' => $assets['ice'],     'pos' => 'left-1/2 translate-x-5 -top-8 w-9 lg:w-11 z-25', 'depth' => 20, 'rot' => 14, 'anim' => 'hero-bean-anim-4', 'dur' => '6.2s', 'del' => '-2.1s'],
                ['src' => str_contains($slug, 'butterfly') ? $assets['lemon'] : $assets['straw2'], 'pos' => '-right-14 lg:-right-20 top-5 w-10 lg:w-12 z-30', 'depth' => 27, 'rot' => 20, 'anim' => 'hero-bean-anim-3', 'dur' => '5.9s', 'del' => '-1.4s'],
                ['src' => $assets['pea'],     'pos' => '-right-9 lg:-right-15 bottom-7 w-9 lg:w-11 z-20', 'depth' => 17, 'rot' => 24, 'anim' => 'hero-bean-anim-2', 'dur' => '6.5s', 'del' => '-3.1s'],
                ['src' => $assets['ice'],     'pos' => '-left-10 lg:-left-16 bottom-4 w-8 lg:w-10 z-25', 'depth' => 22, 'rot' => -14, 'anim' => 'hero-bean-anim-1', 'dur' => '6.3s', 'del' => '-2.6s'],
            ],
            str_contains($slug, 'lychee') || str_contains($slug, 'litchi') => [
                ['src' => $assets['lychee'],  'pos' => '-left-14 lg:-left-20 top-3 w-10 lg:w-12 z-30', 'depth' => 26, 'rot' => -14, 'anim' => 'hero-bean-anim-1', 'dur' => '5.5s', 'del' => '-0.8s'],
                ['src' => $assets['ice'],     'pos' => 'left-1/2 translate-x-5 -top-8 w-9 lg:w-11 z-25', 'depth' => 20, 'rot' => 12, 'anim' => 'hero-bean-anim-4', 'dur' => '6.0s', 'del' => '-2.1s'],
                ['src' => str_contains($slug, 'litchi') ? $assets['bean3'] : $assets['matcha2'], 'pos' => '-right-14 lg:-right-20 top-5 w-9 lg:w-11 z-30', 'depth' => 27, 'rot' => 22, 'anim' => 'hero-bean-anim-3', 'dur' => '5.8s', 'del' => '-1.5s'],
                ['src' => $assets['lychee'],  'pos' => '-right-10 lg:-right-16 bottom-7 w-9 lg:w-11 z-20', 'depth' => 17, 'rot' => 18, 'anim' => 'hero-bean-anim-2', 'dur' => '6.4s', 'del' => '-3.0s'],
                ['src' => $assets['ice'],     'pos' => '-left-10 lg:-left-16 bottom-4 w-8 lg:w-10 z-25', 'depth' => 22, 'rot' => -18, 'anim' => 'hero-bean-anim-1', 'dur' => '6.2s', 'del' => '-2.5s'],
            ],
            str_contains($slug, 'lemon') || str_contains($slug, 'after-sunrise') => [
                ['src' => str_contains($slug, 'lemon') ? $assets['lemon'] : $assets['straw2'], 'pos' => '-left-14 lg:-left-20 top-3 w-10 lg:w-12 z-30', 'depth' => 26, 'rot' => -18, 'anim' => 'hero-bean-anim-1', 'dur' => '5.5s', 'del' => '-0.8s'],
                ['src' => $assets['ice'],     'pos' => 'left-1/2 translate-x-5 -top-8 w-9 lg:w-11 z-25', 'depth' => 20, 'rot' => 12, 'anim' => 'hero-bean-anim-4', 'dur' => '6.0s', 'del' => '-2.1s'],
                ['src' => $assets['matcha2'], 'pos' => '-right-14 lg:-right-20 top-5 w-9 lg:w-11 z-30', 'depth' => 27, 'rot' => 22, 'anim' => 'hero-leaf-anim-2', 'dur' => '6.4s', 'del' => '-1.5s'],
                ['src' => $assets['lemon'],   'pos' => '-right-10 lg:-right-16 bottom-7 w-9 lg:w-11 z-20', 'depth' => 17, 'rot' => 24, 'anim' => 'hero-bean-anim-2', 'dur' => '6.5s', 'del' => '-3.0s'],
                ['src' => $assets['ice'],     'pos' => '-left-10 lg:-left-16 bottom-4 w-8 lg:w-10 z-25', 'depth' => 22, 'rot' => -16, 'anim' => 'hero-bean-anim-1', 'dur' => '6.2s', 'del' => '-2.5s'],
            ],
            $cat === 'coffee' => [
                ['src' => $assets['bean3'], 'pos' => '-left-14 lg:-left-22 top-3 w-8 lg:w-10 z-30', 'depth' => 25, 'rot' => -24, 'anim' => 'hero-bean-anim-1', 'dur' => '5.4s', 'del' => '-0.9s'],
                ['src' => $assets['ice'],   'pos' => 'left-1/2 translate-x-4 -top-7 w-9 lg:w-10 z-20', 'depth' => 18, 'rot' => 14, 'anim' => 'hero-bean-anim-3', 'dur' => '5.1s', 'del' => '-2.0s'],
                ['src' => $assets['bean2'], 'pos' => '-right-14 lg:-right-22 top-6 w-8 lg:w-10 z-30', 'depth' => 26, 'rot' => 20, 'anim' => 'hero-bean-anim-2', 'dur' => '6.2s', 'del' => '-1.5s'],
                ['src' => $assets['bean4'], 'pos' => '-left-10 lg:-left-18 bottom-6 w-8 lg:w-10 z-25', 'depth' => 22, 'rot' => 30, 'anim' => 'hero-bean-anim-4', 'dur' => '6.6s', 'del' => '-2.8s'],
                ['src' => $assets['bean1'], 'pos' => '-right-10 lg:-right-16 bottom-4 w-7 lg:w-9 z-25', 'depth' => 18, 'rot' => -16, 'anim' => 'hero-bean-anim-1', 'dur' => '5.7s', 'del' => '-3.4s'],
            ],
            default => [ // Makanan & Snack culinary garnishes
                ['src' => $assets['leaf'],     'pos' => '-left-14 lg:-left-22 top-1 w-9 lg:w-11 z-30', 'depth' => 25, 'rot' => -24, 'anim' => 'hero-bean-anim-1', 'dur' => '6.1s', 'del' => '-1.1s'],
                ['src' => $assets['chili'],    'pos' => 'left-1/2 translate-x-5 -top-8 w-7 lg:w-9 z-25', 'depth' => 20, 'rot' => 18, 'anim' => 'hero-bean-anim-3', 'dur' => '5.1s', 'del' => '-0.7s'],
                ['src' => $assets['scallion'], 'pos' => '-right-13 lg:-right-20 top-5 w-7 lg:w-9 z-25', 'depth' => 19, 'rot' => 32, 'anim' => 'hero-bean-anim-2', 'dur' => '5.8s', 'del' => '-2.3s'],
                ['src' => $assets['chili'],    'pos' => '-right-11 lg:-right-18 bottom-6 w-8 lg:w-10 z-30', 'depth' => 26, 'rot' => -20, 'anim' => 'hero-bean-anim-4', 'dur' => '6.3s', 'del' => '-1.8s'],
                ['src' => $assets['leaf'],     'pos' => '-left-11 lg:-left-18 bottom-4 w-8 lg:w-10 z-25', 'depth' => 21, 'rot' => 28, 'anim' => 'hero-bean-anim-1', 'dur' => '6.5s', 'del' => '-2.9s'],
            ],
        };

        return array_map(static fn (array $s): array => [
            'url' => asset($s['src']),
            'pos' => $s['pos'],
            'depth' => $s['depth'],
            'rot' => $s['rot'],
            'anim' => $s['anim'],
            'dur' => $s['dur'],
            'del' => $s['del'],
        ], $slots);
    };

    $catalogueItems = $cataloguePool->values()->map(static function (array $item, int $idx) use ($decorResolver): array {
        $cat = strtolower((string) ($item['category'] ?? 'coffee'));
        $slug = (string) ($item['id'] ?? \Illuminate\Support\Str::slug($item['name'] ?? ('item-' . $idx)));
        $menuId = $item['menu_id'] ?? null;
        $unit = $item['unit'] ?? match ($cat) {
            'coffee', 'kopi', 'non-coffee', 'non-kopi', 'beverages' => '/cup',
            'dessert' => '/slice',
            default => '/porsi',
        };
        $dbImage = (string) ($item['image'] ?? asset('uploads/menus/nucomu-coffee.jpg'));
        $isolatedRel = $menuId ? "images/catalogue/isolated/product-{$menuId}.png" : null;
        $isolatedUrl = ($isolatedRel && file_exists(public_path($isolatedRel)))
            ? asset($isolatedRel)
            : $dbImage;

        $isCup = in_array($cat, ['coffee', 'kopi', 'non-coffee', 'non-kopi', 'beverages'], true);
        $isPastry = $cat === 'dessert';
        $floatClass = $isCup ? 'hero-matcha-glass' : ($isPastry ? 'hero-float-cake' : 'hero-float-idle');

        // Subtle warm studio tint calibrated strictly within monochrome warm-ivory aesthetic
        $haloLight = match ($cat) {
            'coffee', 'kopi' => 'radial-gradient(ellipse 460px 390px at 50% 48%, rgba(255,255,255,0.92) 0%, rgba(236,227,216,0.52) 44%, rgba(245,242,236,0) 76%)',
            'non-kopi', 'non-coffee', 'beverages' => 'radial-gradient(ellipse 460px 390px at 50% 48%, rgba(255,255,255,0.92) 0%, rgba(235,238,232,0.48) 44%, rgba(245,242,236,0) 76%)',
            'dessert' => 'radial-gradient(ellipse 460px 390px at 50% 48%, rgba(255,255,255,0.94) 0%, rgba(242,234,225,0.50) 44%, rgba(245,242,236,0) 76%)',
            default => 'radial-gradient(ellipse 460px 390px at 50% 48%, rgba(255,255,255,0.92) 0%, rgba(239,235,227,0.50) 44%, rgba(245,242,236,0) 76%)',
        };
        $haloDark = match ($cat) {
            'coffee', 'kopi' => 'radial-gradient(ellipse 460px 390px at 50% 48%, rgba(186,144,108,0.13) 0%, rgba(40,34,30,0.42) 46%, transparent 78%)',
            default => 'radial-gradient(ellipse 460px 390px at 50% 48%, rgba(255,255,255,0.10) 0%, rgba(40,40,38,0.38) 46%, transparent 78%)',
        };

        $nameUpper = strtoupper((string) ($item['name'] ?? 'NUCOMU'));
        $wmSize = strlen($nameUpper) > 20
            ? 'text-[clamp(2rem,4.6vw,4.8rem)]'
            : (strlen($nameUpper) > 12 ? 'text-[clamp(2.5rem,5.8vw,6.2rem)]' : 'text-[clamp(3.2rem,8.2vw,8.6rem)]');

        $optionGroups = $item['option_groups'] ?? [];
        if (empty($optionGroups) && ! empty($item['options']) && is_array($item['options'])) {
            foreach ($item['options'] as $legacyIdx => $legacyGroup) {
                $titleText = (string) ($legacyGroup['title'] ?? 'Pilihan Varian');
                $isOptionalGroup = str_contains(strtolower($titleText), 'tambahan');
                $choices = [];
                foreach (($legacyGroup['choices'] ?? []) as $choiceLabel) {
                    $choiceStr = trim((string) $choiceLabel);
                    if ($choiceStr === '' || ($isOptionalGroup && strtolower($choiceStr) === 'tanpa tambahan')) {
                        continue;
                    }
                    $choices[] = [
                        'name' => $choiceStr,
                        'price' => 0,
                        'type' => $legacyIdx === 0 ? 'variant' : 'addon',
                    ];
                }
                if (! empty($choices)) {
                    $optionGroups[] = [
                        'key' => $isOptionalGroup ? 'addon' : ($legacyIdx === 0 ? 'variant' : 'sugar'),
                        'title' => $titleText,
                        'required' => ! $isOptionalGroup,
                        'selection_mode' => $isOptionalGroup ? 'multi' : 'single',
                        'choices' => $choices,
                    ];
                }
            }
        }

        return [
            'idx' => $idx,
            'id' => $slug,
            'menuId' => $menuId,
            'name' => (string) ($item['name'] ?? ''),
            'category' => $cat,
            'filterCategories' => strtolower((string) ($item['filter_categories'] ?? $cat)),
            'categoryLabel' => (string) ($item['category_label'] ?? ucfirst($cat)),
            'price' => (int) ($item['price'] ?? 0),
            'priceFormatted' => (string) ($item['price_formatted'] ?? 'Rp 0'),
            'unit' => $unit,
            'description' => (string) ($item['short_info'] ?? 'Racikan pilihan Nucomu Cafe.'),
            'dbImage' => $dbImage,
            'isolatedImage' => $isolatedUrl,
            'stock' => isset($item['stock']) ? (int) $item['stock'] : null,
            'isAvailable' => (bool) ($item['is_available'] ?? true),
            'isCup' => $isCup,
            'floatClass' => $floatClass,
            'haloLight' => $haloLight,
            'haloDark' => $haloDark,
            'watermark' => $nameUpper,
            'watermarkSize' => $wmSize,
            'optionGroups' => $optionGroups,
            'decorations' => $decorResolver($item),
        ];
    })->values()->all();

    $firstCatItem = $catalogueItems[0] ?? null;
    $catTabs = [
        ['id' => 'all', 'name' => 'Semua'],
        ['id' => 'dessert', 'name' => 'Dessert'],
        ['id' => 'makanan', 'name' => 'Makanan'],
        ['id' => 'snack', 'name' => 'Snack'],
        ['id' => 'coffee', 'name' => 'Coffee'],
        ['id' => 'non-kopi', 'name' => 'Non-Kopi'],
    ];
    $guideActive = (bool) ($txSettings['is_any_mode_active'] ?? true);
@endphp

<!-- =========================================================================
     DESKTOP & LAPTOP (>= 768px ONLY) — INTERACTIVE SCROLL-DRIVEN FOOD SHOWCASE
     ========================================================================= -->
<div id="menu-catalogue-band" class="hidden md:block">

    <!-- 1. SECTION HEADER & EDITORIAL CATEGORY NAVIGATION (Clean, Sticky, Zero Clutter) -->
    <div id="nc-cat-sticky-header" class="nc-cat-header sticky top-0 z-[35] transition-[top,background-color] duration-300">
        <div class="max-w-[1380px] mx-auto px-8 lg:px-12 xl:px-16">
            <div class="flex items-center justify-between gap-6 h-14 lg:h-[60px] border-b border-[#E5E4E0] dark:border-white/10">

                <!-- Horizontal Editorial Category Navigation (Serif Active / Clean Sans Idle + Sliding Hairline) -->
                <nav id="desktop-menu-cat-bar"
                     class="relative flex items-center gap-6 lg:gap-8 overflow-x-auto nucomu-cat-scroll py-2"
                     role="tablist"
                     aria-label="Kategori Menu Nucomu">
                    @foreach($catTabs as $cIdx => $cTab)
                        <button type="button"
                                role="tab"
                                data-cat-id="{{ $cTab['id'] }}"
                                aria-selected="{{ $cIdx === 0 ? 'true' : 'false' }}"
                                onclick="window.handleCircularCategoryClick('{{ $cTab['id'] }}', this)"
                                class="cat-circle-btn nc-cat-nav-tab {{ $cIdx === 0 ? 'active-cat' : '' }}">
                            <span>{{ $cTab['name'] }}</span>
                        </button>
                    @endforeach
                    <span id="nc-cat-glide-line" class="nc-cat-glide-line" aria-hidden="true"></span>
                </nav>

                <!-- Right Utility: Cara Pemesanan + Live Count -->
                <div class="flex items-center gap-5 shrink-0">
                    @if($guideActive)
                        <button type="button"
                                id="nc-cat-guide-trigger"
                                onclick="window.toggleCatalogueGuide(this)"
                                aria-controls="nc-cat-guide-panel"
                                aria-expanded="false"
                                class="nc-cat-guide-btn group inline-flex items-center gap-1.5 text-[12px] font-medium text-[#8A8A86] hover:text-[#191919] dark:text-zinc-400 dark:hover:text-white transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5 opacity-75 group-hover:opacity-100 transition-opacity" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                            <span class="underline underline-offset-4 decoration-[#E5E4E0] group-hover:decoration-[#191919] dark:decoration-white/20 dark:group-hover:decoration-white">Cara Pemesanan</span>
                            <svg class="cara-arrow-icon w-3 h-3 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>
                        </button>
                        <span class="w-px h-3.5 bg-[#E5E4E0] dark:bg-white/15" aria-hidden="true"></span>
                    @else
                        <span class="text-[12px] font-medium text-[#8A8A86] dark:text-zinc-400">
                            Pemesanan langsung di kasir
                        </span>
                        <span class="w-px h-3.5 bg-[#E5E4E0] dark:bg-white/15" aria-hidden="true"></span>
                    @endif

                    <span id="desktop-menu-active-count"
                          class="font-body text-[12px] font-medium tracking-[0.04em] text-[#30302D] dark:text-zinc-300 tabular-nums lowercase">
                        {{ count($catalogueItems) }} sajian
                    </span>
                </div>
            </div>

            <!-- Inline Collapsible Cara Pemesanan 3-Step Strip (Preserved Inside Sticky Header Width) -->
            @if($guideActive)
                @php
                    $catGuideDineIn = (bool) ($txSettings['order_mode_dine_in'] ?? true);
                    $catGuideZendo = (bool) ($txSettings['order_mode_zendo_chat'] ?? ($txSettings['order_mode_zendo'] ?? false));
                    $catGuideStep2Desc = match (true) {
                        $catGuideDineIn && $catGuideZendo => 'Isi data & pilih Dine-In, Takeaway, atau Antar.',
                        $catGuideZendo => 'Lengkapi alamat pengantaran Kurir Zendo.',
                        default => 'Isi data & pilih Dine-In atau Takeaway.',
                    };
                    $catGuideStep3Desc = match (true) {
                        $catGuideDineIn && $catGuideZendo => 'Tunjukkan QR slip ke kasir atau tunggu kurir.',
                        $catGuideZendo => 'Konfirmasi pesanan & pantau pengantaran kurir.',
                        default => 'Tunjukkan QR slip pesanan Anda di kasir.',
                    };
                @endphp
                <div id="nc-cat-guide-panel"
                     role="region"
                     aria-label="Cara Pemesanan"
                     aria-hidden="true"
                     inert>
                    <div class="cara-pemesanan-panel-inner">
                        <div class="pt-3 pb-4">
                            <div class="w-full rounded-xl bg-white dark:bg-[#191917] border border-[#E5E4E0] dark:border-white/15 overflow-hidden text-left shadow-sm">
                                <div class="grid grid-cols-3 divide-x divide-[#E5E4E0] dark:divide-white/10">
                                    <div class="flex items-center gap-3 px-5 py-3.5">
                                        <span class="w-8 h-8 rounded-full bg-[rgb(245,242,236)] dark:bg-white/10 border border-[#E5E4E0] dark:border-white/15 text-[#30302D] dark:text-zinc-200 flex items-center justify-center shrink-0" aria-hidden="true">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-body text-[12.5px] font-semibold text-[#191919] dark:text-white leading-snug">01 &middot; Pilih Menu &amp; Varian</p>
                                            <p class="font-body text-[11.5px] text-[#8A8A86] dark:text-zinc-400 leading-snug mt-0.5">Pilih sajian &amp; varian lalu tekan Pesan Menu.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 px-5 py-3.5">
                                        <span class="w-8 h-8 rounded-full bg-[rgb(245,242,236)] dark:bg-white/10 border border-[#E5E4E0] dark:border-white/15 text-[#30302D] dark:text-zinc-200 flex items-center justify-center shrink-0" aria-hidden="true">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-body text-[12.5px] font-semibold text-[#191919] dark:text-white leading-snug">02 &middot; Checkout di Keranjang</p>
                                            <p class="font-body text-[11.5px] text-[#8A8A86] dark:text-zinc-400 leading-snug mt-0.5">{{ $catGuideStep2Desc }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 px-5 py-3.5">
                                        <span class="w-8 h-8 rounded-full bg-[rgb(245,242,236)] dark:bg-white/10 border border-[#E5E4E0] dark:border-white/15 text-[#30302D] dark:text-zinc-200 flex items-center justify-center shrink-0" aria-hidden="true">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3"/><path d="M21 14v3h-3"/><path d="M14 21h3"/><path d="M21 21v-1"/></svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-body text-[12.5px] font-semibold text-[#191919] dark:text-white leading-snug">03 &middot; Konfirmasi &amp; Bayar</p>
                                            <p class="font-body text-[11.5px] text-[#8A8A86] dark:text-zinc-400 leading-snug mt-0.5">{{ $catGuideStep3Desc }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    (function () {
                        const syncGuideState = function (isOpen, triggerEl) {
                            const panel = document.getElementById('nc-cat-guide-panel');
                            const trigger = triggerEl || document.getElementById('nc-cat-guide-trigger');
                            if (!panel) return;
                            panel.classList.toggle('is-open', isOpen);
                            panel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                            panel.inert = !isOpen;
                            if (trigger) trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        };
                        window.toggleCatalogueGuide = function (triggerEl) {
                            const panel = document.getElementById('nc-cat-guide-panel');
                            if (!panel) return;
                            syncGuideState(!panel.classList.contains('is-open'), triggerEl);
                        };
                        document.addEventListener('keydown', function (event) {
                            if (event.key === 'Escape') {
                                const panel = document.getElementById('nc-cat-guide-panel');
                                if (panel && panel.classList.contains('is-open')) syncGuideState(false);
                            }
                        });
                    })();
                </script>
            @endif
        </div>
    </div>

    <!-- 2. SECTION 2 — SCROLL-DRIVEN 3-AREA FLOATING FOOD SHOWCASE -->
    @if($firstCatItem)
    <div id="nc-cat-scroll-rail" class="relative w-full">
        <div id="nc-cat-sticky-stage"
             class="nc-cat-stage sticky top-[60px] min-h-[470px] lg:min-h-[515px] h-[calc(100vh-144px)] max-h-[660px] flex items-center justify-center overflow-hidden select-none"
             tabindex="0"
             role="region"
             aria-label="Eksplorasi Menu Nucomu Cafe">

            <!-- Dynamic Studio Halo Spotlight Behind Product -->
            <div id="nc-cat-spotlight"
                 class="pointer-events-none absolute inset-0 z-0 transition-[background] duration-500 ease-out"
                 style="background: {{ $firstCatItem['haloLight'] }};"
                 aria-hidden="true"></div>

            <!-- Subtle Scroll Progress Hairline Track (Left-edge architectural cue) -->
            <div class="hidden xl:block pointer-events-none absolute left-6 top-1/2 -translate-y-1/2 w-[2px] h-36 bg-[#E5E4E0] dark:bg-white/10 z-20 overflow-hidden rounded-full" aria-hidden="true">
                <div id="nc-cat-scroll-bar" class="w-full bg-[#191919] dark:bg-white transition-[height] duration-150 ease-out" style="height: 8%;"></div>
            </div>

            <!-- 2A. GIANT EXPRESSIVE WATERMARK BEHIND FLOATING DISH -->
            <div id="nc-cat-watermark-wrap"
                 class="pointer-events-none absolute inset-0 z-10 flex items-center justify-center px-6"
                 aria-hidden="true">
                <div id="nc-cat-watermark-parallax" class="nc-cat-parallax-layer flex items-center justify-center">
                    <span id="nc-cat-watermark"
                          class="nc-cat-giant-type font-editorial font-semibold italic {{ $firstCatItem['watermarkSize'] }} leading-none tracking-[-0.02em] text-center whitespace-nowrap select-none text-[#191919]/[0.075] dark:text-white/[0.08]">
                        {{ $firstCatItem['watermark'] }}
                    </span>
                </div>
            </div>

            <!-- 2B. 3-AREA EDITORIAL STAGE GRID -->
            <div class="relative z-20 w-full max-w-[1380px] mx-auto px-8 lg:px-12 xl:px-16 grid grid-cols-12 items-center gap-6 lg:gap-8">

                <!-- LEFT AREA: Product Information (Original DB Data, Variants, CTA) -->
                <div class="col-span-4 xl:col-span-3 z-30 flex flex-col justify-center select-text">
                    <div id="nc-cat-info-block" class="nc-cat-stagger-host space-y-3.5">
                        <div class="flex items-center gap-2 font-body text-[11px] font-semibold uppercase tracking-[0.18em] text-[#8A8A86] dark:text-zinc-400">
                            <span id="nc-cat-pos-label" class="tabular-nums text-[#30302D] dark:text-zinc-200">01 / {{ str_pad((string) count($catalogueItems), 2, '0', STR_PAD_LEFT) }}</span>
                            <span aria-hidden="true">&middot;</span>
                            <span id="nc-cat-label">{{ $firstCatItem['categoryLabel'] }}</span>
                        </div>

                        <h3 id="nc-cat-title"
                            class="font-editorial text-[clamp(1.85rem,2.75vw,2.65rem)] font-semibold leading-[1.03] tracking-[-0.02em] text-[#191919] dark:text-white">
                            {{ $firstCatItem['name'] }}
                        </h3>

                        <p id="nc-cat-desc"
                           class="font-body text-[13px] lg:text-[13.5px] leading-[1.64] text-[#30302D] dark:text-zinc-300 max-w-[310px]">
                            {{ $firstCatItem['description'] }}
                        </p>

                        <!-- Dynamic Variant Groups (Rendered on the fly when DB product has options) -->
                        <div id="nc-cat-options-wrap" class="hidden pt-1 space-y-2.5 border-t border-[#E5E4E0] dark:border-white/10"></div>

                        <div class="flex items-baseline gap-1.5 pt-1">
                            <span id="nc-cat-price"
                                  class="font-editorial text-[clamp(1.45rem,1.95vw,1.85rem)] font-bold text-[#191919] dark:text-white tabular-nums leading-none">
                                {{ $firstCatItem['priceFormatted'] }}
                            </span>
                            <span id="nc-cat-unit"
                                  class="font-body text-[11.5px] text-[#8A8A86] dark:text-zinc-400">
                                {{ $firstCatItem['unit'] }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            @if($guideActive)
                                <button type="button"
                                        id="nc-cat-order-btn"
                                        aria-label="Pesan {{ $firstCatItem['name'] }}"
                                        class="h-10 inline-flex items-center justify-center gap-2 font-body font-bold text-[10.5px] uppercase tracking-[0.14em] px-5 rounded-full bg-[#191919] text-white hover:bg-[#30302D] dark:bg-white dark:text-[#111111] dark:hover:bg-[#E5E4E0] transition-all duration-200 active:scale-95 shadow-[0_10px_24px_-8px_rgba(25,25,25,0.34)] group/btn cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span id="nc-cat-order-label">Pesan Menu</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/btn:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                                    </svg>
                                </button>
                            @endif

                            <button type="button"
                                    id="nc-cat-zoom-btn"
                                    aria-label="Lihat foto asli {{ $firstCatItem['name'] }}"
                                    class="h-10 inline-flex items-center gap-1.5 font-body font-semibold text-[10.5px] uppercase tracking-[0.14em] px-2 text-[#8A8A86] hover:text-[#191919] dark:text-zinc-400 dark:hover:text-white transition-colors cursor-pointer">
                                <span>Foto Asli</span>
                                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 3h6v6"/><path d="M9 21H3v-6"/><path d="M21 3l-7 7"/><path d="M3 21l7-7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- CENTER AREA: Scroll-Driven Isolated Product + Layered Independent Ingredients -->
                <div class="col-span-5 xl:col-span-6 flex items-center justify-center relative pointer-events-none">
                    <div id="nc-cat-stage-motion" class="relative flex items-center justify-center will-change-transform">

                        <!-- Independent Floating Ingredients -->
                        <div id="nc-cat-decor-wrap" class="pointer-events-none select-none" aria-hidden="true">
                            @foreach($firstCatItem['decorations'] as $decIdx => $dec)
                                <div class="nc-cat-floater nc-cat-parallax-layer absolute {{ $dec['pos'] }}"
                                     data-depth="{{ $dec['depth'] }}"
                                     data-decor-idx="{{ $decIdx }}"
                                     style="transition-delay: {{ $decIdx * 45 }}ms;">
                                    <div style="transform: rotate({{ $dec['rot'] }}deg);">
                                        <img src="{{ $dec['url'] }}"
                                             alt=""
                                             draggable="false"
                                             class="w-full h-auto object-contain {{ $dec['anim'] }}"
                                             style="animation-duration: {{ $dec['dur'] }}; animation-delay: {{ $dec['del'] }}; filter: drop-shadow(0 12px 18px rgba(25,25,25,0.22));">
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Main Isolated Product Photo (Moves on Scroll + Floats Like Banner + Parallax) -->
                        <div id="nc-cat-main-parallax" class="nc-cat-parallax-layer relative z-20" data-depth="12">
                            <div id="nc-cat-dish-enter" class="nc-cat-dish-enter">
                                <img id="nc-cat-main-img"
                                     src="{{ $firstCatItem['isolatedImage'] }}"
                                     data-db-image="{{ $firstCatItem['dbImage'] }}"
                                     alt="{{ $firstCatItem['name'] }} — Nucomu Cafe"
                                     draggable="false"
                                     class="{{ $firstCatItem['floatClass'] }} w-auto max-h-[250px] lg:max-h-[305px] xl:max-h-[340px] object-contain select-none"
                                     style="filter: contrast(1.04) saturate(1.08) drop-shadow(0 24px 36px rgba(25,25,25,0.22));">
                            </div>
                        </div>

                        <!-- Grounded Studio Shadow -->
                        <div id="nc-cat-dish-shadow"
                             class="nc-cat-ground-shadow {{ $firstCatItem['isCup'] ? 'is-cup' : '' }}"
                             aria-hidden="true"></div>
                    </div>
                </div>

                <!-- RIGHT AREA: Editorial Product List Navigation (Synced with Scroll Progress) -->
                <div class="col-span-3 xl:col-span-3 z-30 flex flex-col justify-center">
                    <div class="flex items-center justify-between pb-2.5 border-b border-[#E5E4E0] dark:border-white/10">
                        <span id="nc-cat-nav-cat-heading" class="font-body text-[10.5px] font-semibold uppercase tracking-[0.18em] text-[#8A8A86] dark:text-zinc-400">
                            Semua Koleksi
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button type="button"
                                    id="nc-cat-step-prev"
                                    aria-label="Produk sebelumnya"
                                    class="w-7 h-7 rounded-full border border-[#E5E4E0] dark:border-white/15 text-[#30302D] dark:text-zinc-300 hover:border-[#191919] hover:text-[#191919] dark:hover:border-white dark:hover:text-white inline-flex items-center justify-center transition-colors cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                            </button>
                            <button type="button"
                                    id="nc-cat-step-next"
                                    aria-label="Produk berikutnya"
                                    class="w-7 h-7 rounded-full border border-[#E5E4E0] dark:border-white/15 text-[#30302D] dark:text-zinc-300 hover:border-[#191919] hover:text-[#191919] dark:hover:border-white dark:hover:text-white inline-flex items-center justify-center transition-colors cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                        </div>
                    </div>

                    <div id="nc-cat-nav-list"
                         class="nc-cat-nav-scroll max-h-[320px] lg:max-h-[360px] overflow-y-auto divide-y divide-[#E5E4E0]/80 dark:divide-white/10 pr-1"
                         role="listbox"
                         aria-label="Daftar Produk">
                        @foreach($catalogueItems as $pIdx => $pItem)
                            <button type="button"
                                    role="option"
                                    data-cat-item-idx="{{ $pIdx }}"
                                    aria-selected="{{ $pIdx === 0 ? 'true' : 'false' }}"
                                    class="nc-cat-nav-row group w-full py-2.5 px-1.5 text-left flex items-center justify-between gap-2.5 transition-all duration-200 cursor-pointer {{ $pIdx === 0 ? 'is-active' : '' }}">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img src="{{ $pItem['isolatedImage'] }}"
                                         alt=""
                                         loading="lazy"
                                         draggable="false"
                                         class="w-8 h-8 object-contain shrink-0 transition-transform duration-300 group-hover:scale-105">
                                    <div class="min-w-0">
                                        <span class="nc-cat-nav-title block truncate leading-tight">
                                            {{ $pItem['name'] }}
                                        </span>
                                        <span class="nc-cat-nav-sub block font-body text-[10.5px] text-[#8A8A86] dark:text-zinc-500 tabular-nums mt-0.5">
                                            {{ $pItem['priceFormatted'] }}
                                        </span>
                                    </div>
                                </div>
                                <span class="nc-cat-nav-dot w-1.5 h-1.5 rounded-full shrink-0 transition-all duration-200" aria-hidden="true"></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="pt-2.5 border-t border-[#E5E4E0] dark:border-white/10 flex items-center justify-between text-[10.5px] font-body text-[#8A8A86] dark:text-zinc-500">
                        <span>Scroll untuk menjelajah</span>
                        <span id="nc-cat-progress-ratio" class="tabular-nums font-semibold text-[#30302D] dark:text-zinc-300">01 / {{ str_pad((string) count($catalogueItems), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @endif

    <!-- Empty Category State -->
    <div id="nc-cat-empty-state" class="hidden max-w-md mx-auto py-24 text-center">
        <p class="font-editorial text-3xl font-semibold text-[#191919] dark:text-white">Sajian Segera Hadir</p>
        <p class="font-body text-sm text-[#8A8A86] dark:text-zinc-400 mt-2">Belum ada sajian aktif pada kategori ini saat ini.</p>
    </div>

</div>

<style>
    @media (min-width: 768px) {
        /* Warm Ivory Editorial Backdrop (rgb(245, 242, 236)) — Zero Boxes, Zero Neon, Zero Borders Clutter */
        #menu #menu-catalogue-band {
            position: relative;
            isolation: isolate;
            margin-top: 2rem;
            padding-bottom: 3rem;
        }
        #menu #menu-catalogue-band::before {
            content: '';
            position: absolute;
            inset: 0 auto 0 50%;
            width: 100vw;
            transform: translateX(-50%);
            background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgb(245, 242, 236) 4%, rgb(245, 242, 236) 94%, #FFFFFF 100%);
            z-index: -1;
            pointer-events: none;
        }
        [data-theme="dark"] #menu #menu-catalogue-band::before,
        .dark #menu #menu-catalogue-band::before {
            background: linear-gradient(180deg, rgba(17,17,17,0) 0%, #141412 4%, #141412 94%, #111111 100%);
        }

        /* Sticky Header Offset Sync (clears fixed top navbar cleanly above scroll rail) */
        #menu #nc-cat-sticky-header {
            position: sticky;
            z-index: 35;
            background-color: rgba(245, 242, 236, 0.94);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            top: 0px;
        }
        #menu #nc-cat-scroll-rail {
            position: relative;
            z-index: 10;
        }
        [data-theme="dark"] #menu #nc-cat-sticky-header,
        .dark #menu #nc-cat-sticky-header {
            background-color: rgba(20, 20, 18, 0.90);
        }
        body:has(#main-navbar.navbar-visible) #menu #nc-cat-sticky-header {
            top: 80px;
        }
        body:has(#main-navbar.navbar-visible) #menu #nc-cat-sticky-stage {
            top: 136px;
        }

        /* Artistic Category Navigation */
        #menu .nc-cat-nav-tab {
            position: relative;
            background: transparent;
            border: 0;
            padding: 0.35rem 0.1rem;
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            font-size: 0.8125rem;
            font-weight: 500;
            letter-spacing: 0.11em;
            text-transform: uppercase;
            color: #8A8A86;
            cursor: pointer;
            white-space: nowrap;
            transition: color 240ms ease, transform 240ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        #menu .nc-cat-nav-tab:hover {
            color: #191919;
            transform: translateY(-1px);
        }
        #menu .nc-cat-nav-tab.active-cat {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-style: italic;
            font-size: 1.375rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            text-transform: none;
            color: #191919;
        }
        [data-theme="dark"] #menu .nc-cat-nav-tab,
        .dark #menu .nc-cat-nav-tab {
            color: #9A9A95;
        }
        [data-theme="dark"] #menu .nc-cat-nav-tab:hover,
        .dark #menu .nc-cat-nav-tab:hover,
        [data-theme="dark"] #menu .nc-cat-nav-tab.active-cat,
        .dark #menu .nc-cat-nav-tab.active-cat {
            color: #FFFFFF;
        }
        #menu .nc-cat-glide-line {
            position: absolute;
            left: 0;
            bottom: 2px;
            height: 1.5px;
            width: 0;
            background-color: #191919;
            transition: transform 340ms cubic-bezier(0.22, 1, 0.36, 1), width 340ms cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        [data-theme="dark"] #menu .nc-cat-glide-line,
        .dark #menu .nc-cat-glide-line {
            background-color: #FFFFFF;
        }

        /* Watermark Typography Parallax & Motion */
        #menu .nc-cat-giant-type {
            letter-spacing: -0.025em;
            animation: heroHeadlineFloat 8.8s ease-in-out infinite alternate;
            will-change: transform;
        }
        #menu .nc-cat-parallax-layer {
            transition: transform 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
            will-change: transform;
        }

        /* Synchronized Banner-Style Product Swap Transitions */
        #menu .nc-cat-dish-enter {
            transition: opacity 220ms cubic-bezier(0.16, 1, 0.3, 1), transform 360ms cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform, opacity;
        }
        #menu .nc-cat-dish-enter.is-out {
            opacity: 0;
            transform: translate3d(0, -18px, 0) scale(0.94);
        }
        #menu .nc-cat-dish-enter.is-in {
            animation: heroGlaceCupEnter 0.50s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        #menu .nc-cat-stagger-host {
            transition: opacity 190ms ease, transform 240ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        #menu .nc-cat-stagger-host.is-out {
            opacity: 0;
            transform: translate3d(0, 8px, 0);
        }
        #menu .nc-cat-stagger-host.is-in {
            animation: heroGlaceTextEnter 0.44s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        #menu .nc-cat-watermark-fade {
            transition: opacity 200ms ease, transform 280ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        #menu .nc-cat-watermark-fade.is-out {
            opacity: 0;
        }
        #menu .nc-cat-decor-enter {
            animation: ncCatDecorPop 0.48s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes ncCatDecorPop {
            0% { opacity: 0; transform: scale(0.84) translate3d(0, 14px, 0); }
            100% { opacity: 1; transform: scale(1) translate3d(0, 0, 0); }
        }

        /* Ground Shadow Synchronized with Dish */
        #menu .nc-cat-ground-shadow {
            position: absolute;
            bottom: -16px;
            left: 50%;
            transform: translateX(-50%);
            width: 68%;
            max-width: 210px;
            height: 22px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(25, 25, 25, 0.30) 0%, rgba(25, 25, 25, 0) 72%);
            filter: blur(7px);
            z-index: 10;
            animation: heroWarmShadowPulse 5.6s ease-in-out infinite alternate;
        }
        #menu .nc-cat-ground-shadow.is-cup {
            width: 58%;
            max-width: 170px;
            animation-name: hero-shadow-pulse;
        }
        [data-theme="dark"] #menu .nc-cat-ground-shadow,
        .dark #menu .nc-cat-ground-shadow {
            background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.70) 0%, rgba(0, 0, 0, 0) 74%);
        }

        /* Right Editorial List Rows (No Cards, Thin Scrollbar) */
        #menu .nc-cat-nav-scroll {
            scrollbar-width: thin;
            scrollbar-color: #D2D0CA transparent;
        }
        #menu .nc-cat-nav-scroll::-webkit-scrollbar {
            width: 3px;
        }
        #menu .nc-cat-nav-scroll::-webkit-scrollbar-thumb {
            background-color: #D2D0CA;
            border-radius: 9999px;
        }
        #menu .nc-cat-nav-row .nc-cat-nav-title {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            font-size: 0.84375rem;
            font-weight: 500;
            color: #6B6B67;
            transition: color 200ms ease, transform 200ms ease;
        }
        #menu .nc-cat-nav-row .nc-cat-nav-dot {
            background-color: transparent;
            transform: scale(0.75);
        }
        #menu .nc-cat-nav-row:hover .nc-cat-nav-title {
            color: #191919;
            transform: translateX(2px);
        }
        #menu .nc-cat-nav-row.is-active {
            background-color: rgba(255, 255, 255, 0.55);
        }
        [data-theme="dark"] #menu .nc-cat-nav-row.is-active,
        .dark #menu .nc-cat-nav-row.is-active {
            background-color: rgba(255, 255, 255, 0.06);
        }
        #menu .nc-cat-nav-row.is-active .nc-cat-nav-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.0625rem;
            font-weight: 700;
            color: #191919;
        }
        [data-theme="dark"] #menu .nc-cat-nav-row .nc-cat-nav-title,
        .dark #menu .nc-cat-nav-row .nc-cat-nav-title {
            color: #969691;
        }
        [data-theme="dark"] #menu .nc-cat-nav-row:hover .nc-cat-nav-title,
        .dark #menu .nc-cat-nav-row:hover .nc-cat-nav-title,
        [data-theme="dark"] #menu .nc-cat-nav-row.is-active .nc-cat-nav-title,
        .dark #menu .nc-cat-nav-row.is-active .nc-cat-nav-title {
            color: #FFFFFF;
        }
        #menu .nc-cat-nav-row.is-active .nc-cat-nav-dot {
            background-color: #191919;
            transform: scale(1.1);
        }
        [data-theme="dark"] #menu .nc-cat-nav-row.is-active .nc-cat-nav-dot,
        .dark #menu .nc-cat-nav-row.is-active .nc-cat-nav-dot {
            background-color: #FFFFFF;
        }

        /* Variant Pills Inside Showcase */
        #menu .nc-opt-pill {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 9999px;
            border: 1px solid #E5E4E0;
            color: #30302D;
            background: #FFFFFF;
            cursor: pointer;
            transition: all 180ms ease;
        }
        #menu .nc-opt-pill.is-selected {
            background: #191919;
            border-color: #191919;
            color: #FFFFFF;
        }
        [data-theme="dark"] #menu .nc-opt-pill,
        .dark #menu .nc-opt-pill {
            background: #1C1C1A;
            border-color: rgba(255,255,255,0.16);
            color: #D4D4D4;
        }
        [data-theme="dark"] #menu .nc-opt-pill.is-selected,
        .dark #menu .nc-opt-pill.is-selected {
            background: #FFFFFF;
            border-color: #FFFFFF;
            color: #111111;
        }

        /* Inline Collapsible Cara Pemesanan */
        #menu #nc-cat-guide-panel {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            pointer-events: none;
            transition: grid-template-rows 280ms cubic-bezier(0.22, 1, 0.36, 1), opacity 220ms ease;
        }
        #menu #nc-cat-guide-panel.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            pointer-events: auto;
        }
        #menu #nc-cat-guide-panel > .cara-pemesanan-panel-inner {
            overflow: hidden;
            min-height: 0;
        }
        #menu #nc-cat-guide-trigger[aria-expanded="true"] .cara-arrow-icon {
            transform: rotate(90deg);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #menu #menu-catalogue-band .nc-cat-giant-type,
        #menu #menu-catalogue-band .nc-cat-ground-shadow,
        #menu #menu-catalogue-band .hero-float-cake,
        #menu #menu-catalogue-band .hero-float-idle,
        #menu #menu-catalogue-band .hero-matcha-glass,
        #menu #menu-catalogue-band .hero-bean-anim-1,
        #menu #menu-catalogue-band .hero-bean-anim-2,
        #menu #menu-catalogue-band .hero-bean-anim-3,
        #menu #menu-catalogue-band .hero-bean-anim-4,
        #menu #menu-catalogue-band .hero-leaf-anim-1,
        #menu #menu-catalogue-band .hero-leaf-anim-2,
        #menu #menu-catalogue-band .hero-leaf-anim-3,
        #menu #menu-catalogue-band .nc-cat-dish-enter,
        #menu #menu-catalogue-band .nc-cat-stagger-host,
        #menu #menu-catalogue-band .nc-cat-decor-enter {
            animation: none !important;
            transition: none !important;
            transform: none !important;
        }
    }
</style>

<script>
    (function () {
        const allItems = @json($catalogueItems);
        const bandEl = document.getElementById('menu-catalogue-band');
        const railEl = document.getElementById('nc-cat-scroll-rail');
        const stageEl = document.getElementById('nc-cat-sticky-stage');
        if (!bandEl || !railEl || !stageEl || !allItems.length) return;

        const catBar = document.getElementById('desktop-menu-cat-bar');
        const glideLine = document.getElementById('nc-cat-glide-line');
        const countEl = document.getElementById('desktop-menu-active-count');
        const emptyEl = document.getElementById('nc-cat-empty-state');

        const spotlightEl = document.getElementById('nc-cat-spotlight');
        const scrollBarEl = document.getElementById('nc-cat-scroll-bar');
        const watermarkWrap = document.getElementById('nc-cat-watermark-wrap');
        const watermarkParallax = document.getElementById('nc-cat-watermark-parallax');
        const watermarkEl = document.getElementById('nc-cat-watermark');

        const infoBlock = document.getElementById('nc-cat-info-block');
        const posLabel = document.getElementById('nc-cat-pos-label');
        const catLabelEl = document.getElementById('nc-cat-label');
        const titleEl = document.getElementById('nc-cat-title');
        const descEl = document.getElementById('nc-cat-desc');
        const optionsWrap = document.getElementById('nc-cat-options-wrap');
        const priceEl = document.getElementById('nc-cat-price');
        const unitEl = document.getElementById('nc-cat-unit');
        const orderBtn = document.getElementById('nc-cat-order-btn');
        const orderLabel = document.getElementById('nc-cat-order-label');
        const zoomBtn = document.getElementById('nc-cat-zoom-btn');

        const stageMotionEl = document.getElementById('nc-cat-stage-motion');
        const decorWrap = document.getElementById('nc-cat-decor-wrap');
        const mainParallax = document.getElementById('nc-cat-main-parallax');
        const dishEnterEl = document.getElementById('nc-cat-dish-enter');
        const mainImg = document.getElementById('nc-cat-main-img');
        const shadowEl = document.getElementById('nc-cat-dish-shadow');

        const navHeadingEl = document.getElementById('nc-cat-nav-cat-heading');
        const navListEl = document.getElementById('nc-cat-nav-list');
        const ratioEl = document.getElementById('nc-cat-progress-ratio');
        const stepPrevBtn = document.getElementById('nc-cat-step-prev');
        const stepNextBtn = document.getElementById('nc-cat-step-next');

        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const hasFinePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;

        let activeCategory = 'all';
        let filteredItems = allItems.slice();
        let activeIdx = 0;
        let slotPx = 120;
        let selectedOptions = {};
        let swapTimer = null;
        let orderTimer = null;
        let programmaticScrollUntil = 0;
        let scrollRaf = null;
        let mouseParallaxRaf = null;
        let mouseX = 0;
        let mouseY = 0;
        let lastLocalProgress = 0;
        let hasPlayedInitialEntrance = false;

        const categoryDisplayNames = {
            'all': 'Semua Koleksi',
            'dessert': 'Dessert Selection',
            'makanan': 'Kitchen & Mains',
            'snack': 'Crisp Bites',
            'coffee': 'Coffee & Espresso',
            'non-kopi': 'Non-Coffee & Botanical',
        };

        function isDesktopViewport() {
            return window.innerWidth >= 768;
        }

        function isDarkTheme() {
            return document.documentElement.classList.contains('dark')
                || document.documentElement.getAttribute('data-theme') === 'dark';
        }

        function updateGlideLine() {
            if (!catBar || !glideLine) return;
            const activeTab = catBar.querySelector('.nc-cat-nav-tab.active-cat');
            if (!activeTab) return;
            const left = activeTab.offsetLeft - catBar.scrollLeft;
            const width = activeTab.offsetWidth;
            glideLine.style.width = `${width}px`;
            glideLine.style.transform = `translate3d(${left}px, 0, 0)`;
        }

        function computeSlotPx(count) {
            if (count <= 4) return 220;
            if (count <= 10) return 180;
            if (count <= 16) return 155;
            return 115;
        }

        function updateRailHeight() {
            const count = filteredItems.length;
            slotPx = computeSlotPx(count);
            if (!count) {
                railEl.style.height = '0px';
                railEl.classList.add('hidden');
                if (emptyEl) emptyEl.classList.remove('hidden');
                return;
            }
            railEl.classList.remove('hidden');
            if (emptyEl) emptyEl.classList.add('hidden');
            const stageH = Math.max(540, stageEl.offsetHeight || 580);
            const totalTravel = Math.max(0, (count - 1) * slotPx);
            railEl.style.height = `${stageH + totalTravel + 40}px`;
        }

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function renderOptionsFor(item) {
            if (!optionsWrap) return;
            selectedOptions = {};
            const groups = Array.isArray(item.optionGroups) ? item.optionGroups : [];
            if (!groups.length) {
                optionsWrap.innerHTML = '';
                optionsWrap.classList.add('hidden');
                if (priceEl) priceEl.textContent = item.priceFormatted;
                return;
            }
            optionsWrap.classList.remove('hidden');
            optionsWrap.innerHTML = groups.map((g, gIdx) => {
                const choices = g.choices || [];
                if (choices.length) {
                    selectedOptions[g.key || `g${gIdx}`] = choices[0];
                }
                return `
                    <div>
                        <span class="block font-body text-[10px] font-bold uppercase tracking-[0.12em] text-[#8A8A86] dark:text-zinc-400 mb-1.5">${g.title || 'Pilihan'}</span>
                        <div class="flex flex-wrap gap-1.5">
                            ${choices.map((ch, cIdx) => `
                                <button type="button"
                                        data-opt-group="${g.key || `g${gIdx}`}"
                                        data-opt-idx="${cIdx}"
                                        class="nc-opt-pill ${cIdx === 0 ? 'is-selected' : ''}">
                                    ${ch.name}${ch.price > 0 ? ` (+${formatRupiah(ch.price)})` : ''}
                                </button>
                            `).join('')}
                        </div>
                    </div>
                `;
            }).join('');

            const refreshDynamicPrice = () => {
                let extra = 0;
                Object.values(selectedOptions).forEach((ch) => {
                    extra += parseInt(ch.price || 0, 10);
                });
                if (priceEl) priceEl.textContent = formatRupiah((item.price || 0) + extra);
            };
            refreshDynamicPrice();

            optionsWrap.querySelectorAll('.nc-opt-pill').forEach((pill) => {
                pill.addEventListener('click', () => {
                    const gk = pill.getAttribute('data-opt-group');
                    const ci = parseInt(pill.getAttribute('data-opt-idx') || '0', 10);
                    const grp = groups.find((g, gi) => (g.key || `g${gi}`) === gk);
                    if (!grp || !grp.choices || !grp.choices[ci]) return;
                    selectedOptions[gk] = grp.choices[ci];
                    optionsWrap.querySelectorAll(`.nc-opt-pill[data-opt-group="${gk}"]`).forEach((b) => {
                        b.classList.toggle('is-selected', b === pill);
                    });
                    refreshDynamicPrice();
                });
            });
        }

        function buildDecorHtml(decorations, animateIn) {
            return (decorations || []).map((d, dIdx) => `
                <div class="nc-cat-floater nc-cat-parallax-layer absolute ${d.pos}"
                     data-depth="${d.depth}"
                     data-decor-idx="${dIdx}">
                    <div class="${animateIn && !reducedMotion ? 'nc-cat-decor-enter' : ''}"
                         style="${animateIn && !reducedMotion ? `animation-delay: ${dIdx * 45}ms;` : ''}">
                        <div style="transform: rotate(${d.rot}deg);">
                            <img src="${d.url}"
                                 alt=""
                                 draggable="false"
                                 class="w-full h-auto object-contain ${d.anim}"
                                 style="animation-duration: ${d.dur}; animation-delay: ${d.del}; filter: drop-shadow(0 12px 18px rgba(25,25,25,0.22));">
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function applySpotlight(item) {
            if (!spotlightEl || !item) return;
            spotlightEl.style.background = isDarkTheme() ? item.haloDark : item.haloLight;
        }

        function syncNavSelection(idx, shouldScrollNav) {
            if (!navListEl) return;
            const rows = navListEl.querySelectorAll('.nc-cat-nav-row');
            rows.forEach((row, rIdx) => {
                const isSel = rIdx === idx;
                row.classList.toggle('is-active', isSel);
                row.setAttribute('aria-selected', isSel ? 'true' : 'false');
                if (isSel && shouldScrollNav) {
                    const rowTop = row.offsetTop;
                    const rowH = row.offsetHeight;
                    const listH = navListEl.clientHeight;
                    const targetTop = Math.max(0, rowTop - (listH / 2) + (rowH / 2));
                    navListEl.scrollTo({ top: targetTop, behavior: reducedMotion ? 'auto' : 'smooth' });
                }
            });
            const totalStr = String(filteredItems.length).padStart(2, '0');
            const curStr = String(idx + 1).padStart(2, '0');
            if (ratioEl) ratioEl.textContent = `${curStr} / ${totalStr}`;
            if (posLabel) posLabel.textContent = `${curStr} / ${totalStr}`;
            if (stepPrevBtn) stepPrevBtn.disabled = idx <= 0;
            if (stepNextBtn) stepNextBtn.disabled = idx >= filteredItems.length - 1;
        }

        function renderNavList() {
            if (!navListEl) return;
            navListEl.innerHTML = filteredItems.map((pItem, pIdx) => `
                <button type="button"
                        role="option"
                        data-cat-item-idx="${pIdx}"
                        aria-selected="${pIdx === activeIdx ? 'true' : 'false'}"
                        class="nc-cat-nav-row group w-full py-2.5 px-1.5 text-left flex items-center justify-between gap-2.5 transition-all duration-200 cursor-pointer ${pIdx === activeIdx ? 'is-active' : ''}">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img src="${pItem.isolatedImage}"
                             alt=""
                             loading="lazy"
                             draggable="false"
                             class="w-8 h-8 object-contain shrink-0 transition-transform duration-300 group-hover:scale-105">
                        <div class="min-w-0">
                            <span class="nc-cat-nav-title block truncate leading-tight">${pItem.name}</span>
                            <span class="nc-cat-nav-sub block font-body text-[10.5px] text-[#8A8A86] dark:text-zinc-500 tabular-nums mt-0.5">${pItem.priceFormatted}</span>
                        </div>
                    </div>
                    <span class="nc-cat-nav-dot w-1.5 h-1.5 rounded-full shrink-0 transition-all duration-200" aria-hidden="true"></span>
                </button>
            `).join('');

            navListEl.querySelectorAll('.nc-cat-nav-row').forEach((row) => {
                row.addEventListener('click', () => {
                    const idx = parseInt(row.getAttribute('data-cat-item-idx') || '0', 10);
                    goToCatalogueIndex(idx, { scrollPageToSlot: true });
                });
            });
        }

        function applyUnifiedMotionTransforms() {
            if (reducedMotion || !isDesktopViewport()) return;
            const clamped = Math.max(-0.55, Math.min(0.55, lastLocalProgress));

            if (stageMotionEl) {
                const dy = (-clamped * 32).toFixed(2);
                const sc = (1 - Math.abs(clamped) * 0.055).toFixed(4);
                const rot = (-clamped * 1.9).toFixed(2);
                stageMotionEl.style.transform = `translate3d(0, ${dy}px, 0) scale(${sc}) rotate(${rot}deg)`;
            }
            if (mainParallax) {
                mainParallax.style.transform = `translate3d(${(mouseX * 11).toFixed(2)}px, ${(mouseY * 11).toFixed(2)}px, 0)`;
            }
            if (watermarkWrap) {
                const wx = (-clamped * 44).toFixed(2);
                const wy = (clamped * 14).toFixed(2);
                watermarkWrap.style.transform = `translate3d(${wx}px, ${wy}px, 0)`;
            }
            if (watermarkParallax) {
                watermarkParallax.style.transform = `translate3d(${(mouseX * -8).toFixed(2)}px, ${(mouseY * -8).toFixed(2)}px, 0)`;
            }
            if (decorWrap) {
                decorWrap.querySelectorAll('.nc-cat-floater').forEach((fl) => {
                    const depth = parseFloat(fl.dataset.depth || '18');
                    const dIdx = parseInt(fl.dataset.decorIdx || '0', 10);
                    const dir = (dIdx % 2 === 0) ? -1 : 1;
                    const fx = (clamped * dir * 10 + mouseX * depth).toFixed(2);
                    const fy = (-clamped * (14 + depth * 0.85) + mouseY * depth).toFixed(2);
                    const fRot = (clamped * dir * 8).toFixed(2);
                    fl.style.transform = `translate3d(${fx}px, ${fy}px, 0) rotate(${fRot}deg)`;
                });
            }
            if (scrollBarEl && filteredItems.length > 0) {
                const pct = ((activeIdx + 1) / filteredItems.length) * 100;
                scrollBarEl.style.height = `${Math.max(6, Math.min(100, pct)).toFixed(1)}%`;
            }
        }

        function applyScrollProgressVisuals(localProgress) {
            lastLocalProgress = localProgress;
            applyUnifiedMotionTransforms();
        }

        function commitActiveProduct(item, animateSwap) {
            if (!item) return;
            const totalStr = String(filteredItems.length).padStart(2, '0');
            const curStr = String(activeIdx + 1).padStart(2, '0');

            if (posLabel) posLabel.textContent = `${curStr} / ${totalStr}`;
            if (catLabelEl) catLabelEl.textContent = item.categoryLabel;
            if (titleEl) titleEl.textContent = item.name;
            if (descEl) descEl.textContent = item.description;
            if (unitEl) unitEl.textContent = item.unit;

            renderOptionsFor(item);
            applySpotlight(item);

            if (watermarkEl) {
                watermarkEl.textContent = item.watermark;
                watermarkEl.className = `nc-cat-giant-type font-editorial font-semibold italic ${item.watermarkSize} leading-none tracking-[-0.02em] text-center whitespace-nowrap select-none text-[#191919]/[0.075] dark:text-white/[0.08]`;
            }

            if (mainImg) {
                const revealDish = () => {
                    if (!dishEnterEl || reducedMotion) return;
                    dishEnterEl.classList.remove('is-out', 'is-in');
                    void dishEnterEl.offsetWidth;
                    dishEnterEl.classList.add('is-in');
                };

                mainImg.onload = null;
                mainImg.alt = `${item.name} — Nucomu Cafe`;
                mainImg.setAttribute('data-db-image', item.dbImage);
                mainImg.className = `${item.floatClass} w-auto max-h-[250px] lg:max-h-[305px] xl:max-h-[340px] object-contain select-none`;

                if (mainImg.getAttribute('src') !== item.isolatedImage) {
                    if (animateSwap && !reducedMotion) {
                        mainImg.onload = () => {
                            mainImg.onload = null;
                            revealDish();
                        };
                    }
                    mainImg.src = item.isolatedImage;
                    if (mainImg.complete && mainImg.naturalWidth > 0) {
                        mainImg.onload = null;
                        if (animateSwap && !reducedMotion) revealDish();
                        else if (dishEnterEl) dishEnterEl.classList.remove('is-out');
                    }
                } else {
                    if (animateSwap && !reducedMotion) revealDish();
                    else if (dishEnterEl) dishEnterEl.classList.remove('is-out');
                }
            }

            for (let off = -2; off <= 4; off++) {
                const adj = filteredItems[activeIdx + off];
                if (adj) warmSingleImage(adj.isolatedImage);
            }

            if (shadowEl) {
                shadowEl.className = `nc-cat-ground-shadow ${item.isCup ? 'is-cup' : ''}`;
            }

            if (decorWrap) {
                decorWrap.innerHTML = buildDecorHtml(item.decorations, animateSwap);
            }

            if (orderBtn) {
                orderBtn.disabled = !item.isAvailable;
                orderBtn.setAttribute('aria-label', item.isAvailable ? `Pesan ${item.name}` : `${item.name} habis`);
                if (orderLabel) {
                    orderLabel.textContent = item.isAvailable ? 'Pesan Menu' : 'Menu Habis';
                }
            }
            if (zoomBtn) {
                zoomBtn.setAttribute('aria-label', `Lihat foto asli ${item.name}`);
            }

            if (animateSwap && !reducedMotion) {
                if (infoBlock) {
                    infoBlock.classList.remove('is-out', 'is-in');
                    void infoBlock.offsetWidth;
                    infoBlock.classList.add('is-in');
                }
                if (watermarkWrap) {
                    watermarkWrap.classList.remove('is-out');
                }
            } else {
                if (infoBlock) infoBlock.classList.remove('is-out');
                if (watermarkWrap) watermarkWrap.classList.remove('is-out');
            }
        }

        function goToCatalogueIndex(targetIdx, opts = {}) {
            if (!filteredItems.length) return;
            const nextIdx = Math.max(0, Math.min(filteredItems.length - 1, targetIdx));
            const force = Boolean(opts.force);
            const scrollPageToSlot = Boolean(opts.scrollPageToSlot);

            if (scrollPageToSlot && isDesktopViewport()) {
                const headerH = document.getElementById('nc-cat-sticky-header')?.offsetHeight || 60;
                const navOffset = document.getElementById('main-navbar')?.classList.contains('navbar-visible') ? 76 : 0;
                const railTopDoc = window.scrollY + railEl.getBoundingClientRect().top;
                const targetScrollY = Math.max(0, railTopDoc - headerH - navOffset + (nextIdx * slotPx) + 12);
                programmaticScrollUntil = Date.now() + 750;
                window.scrollTo({ top: targetScrollY, behavior: reducedMotion ? 'auto' : 'smooth' });
            }

            if (nextIdx === activeIdx && !force) {
                return;
            }

            activeIdx = nextIdx;
            const item = filteredItems[activeIdx];
            syncNavSelection(activeIdx, true);

            if (swapTimer) {
                window.clearTimeout(swapTimer);
                swapTimer = null;
            }

            if (reducedMotion || force) {
                commitActiveProduct(item, !force);
                return;
            }

            if (dishEnterEl) {
                dishEnterEl.classList.remove('is-in');
                dishEnterEl.classList.add('is-out');
            }
            if (infoBlock) {
                infoBlock.classList.remove('is-in');
                infoBlock.classList.add('is-out');
            }
            if (watermarkWrap) {
                watermarkWrap.classList.add('is-out');
            }

            swapTimer = window.setTimeout(() => {
                commitActiveProduct(item, true);
            }, 175);
        }

        function handleScrollProgress() {
            scrollRaf = null;
            if (!isDesktopViewport() || !filteredItems.length) return;

            const rect = railEl.getBoundingClientRect();
            const stageH = stageEl.offsetHeight || 580;
            const headerOffset = (document.getElementById('main-navbar')?.classList.contains('navbar-visible') ? 76 : 0) + 56;
            const scrolledIntoRail = headerOffset - rect.top;
            const maxTravel = Math.max(1, (filteredItems.length - 1) * slotPx);
            const clampedTravel = Math.max(0, Math.min(maxTravel, scrolledIntoRail));

            const floatIndex = clampedTravel / slotPx;
            const targetIdx = Math.max(0, Math.min(filteredItems.length - 1, Math.round(floatIndex)));
            const localProgress = floatIndex - targetIdx;

            applyScrollProgressVisuals(localProgress);

            if (Date.now() > programmaticScrollUntil && targetIdx !== activeIdx) {
                goToCatalogueIndex(targetIdx, { scrollPageToSlot: false });
            }
        }

        window.addEventListener('scroll', () => {
            if (!isDesktopViewport()) return;
            if (!scrollRaf) {
                scrollRaf = window.requestAnimationFrame(handleScrollProgress);
            }
        }, { passive: true });

        // Banner-Matched Fine Mouse Parallax (Desktop)
        if (hasFinePointer && !reducedMotion) {
            stageEl.addEventListener('mousemove', (e) => {
                if (mouseParallaxRaf) window.cancelAnimationFrame(mouseParallaxRaf);
                mouseParallaxRaf = window.requestAnimationFrame(() => {
                    const rect = stageEl.getBoundingClientRect();
                    if (!rect.width || !rect.height) return;
                    mouseX = (e.clientX - rect.left) / rect.width - 0.5;
                    mouseY = (e.clientY - rect.top) / rect.height - 0.5;
                    applyUnifiedMotionTransforms();
                });
            });
            stageEl.addEventListener('mouseleave', () => {
                mouseX = 0;
                mouseY = 0;
                applyUnifiedMotionTransforms();
            });
        }

        // Synchronized Initial Entrance Reveal on Scroll (Mirroring Hero Banner Motion)
        if (!reducedMotion && typeof IntersectionObserver !== 'undefined') {
            const entranceObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting || hasPlayedInitialEntrance || !isDesktopViewport()) return;
                    hasPlayedInitialEntrance = true;
                    if (dishEnterEl) {
                        dishEnterEl.classList.remove('is-in');
                        void dishEnterEl.offsetWidth;
                        dishEnterEl.classList.add('is-in');
                    }
                    if (infoBlock) {
                        infoBlock.classList.remove('is-in');
                        void infoBlock.offsetWidth;
                        infoBlock.classList.add('is-in');
                    }
                    if (decorWrap) {
                        decorWrap.querySelectorAll('.nc-cat-floater > div').forEach((w, idx) => {
                            w.classList.add('nc-cat-decor-enter');
                            w.style.animationDelay = `${idx * 55}ms`;
                        });
                    }
                    entranceObserver.disconnect();
                });
            }, { threshold: 0.22 });
            entranceObserver.observe(stageEl);
        }

        // Category Switching Sync (Unified State)
        window.setCatalogueCategory = function (categorySlug) {
            let norm = String(categorySlug || 'all').toLowerCase().trim();
            if (norm === 'specials') norm = 'all';
            if (norm === 'snacks' && !allItems.some((i) => i.filterCategories.split(' ').includes('snacks'))) {
                norm = 'makanan';
            }

            activeCategory = norm;
            window.activeRecommendationCategory = norm;

            if (catBar) {
                catBar.querySelectorAll('.nc-cat-nav-tab').forEach((tab) => {
                    const isMatch = tab.getAttribute('data-cat-id') === norm;
                    tab.classList.toggle('active-cat', isMatch);
                    tab.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                });
                updateGlideLine();
            }

            filteredItems = (norm === 'all')
                ? allItems.slice()
                : allItems.filter((item) => item.filterCategories.split(' ').includes(norm));

            if (countEl) {
                countEl.textContent = `${filteredItems.length} sajian`;
            }
            if (navHeadingEl) {
                navHeadingEl.textContent = categoryDisplayNames[norm] || norm.toUpperCase();
            }

            activeIdx = 0;
            updateRailHeight();
            renderNavList();
            if (filteredItems.length > 0) {
                goToCatalogueIndex(0, { force: true });
            }
        };

        // Initial Sync with Best Menu Showcase & Deferred nucomu.js Category Triggers
        const installCatalogueCategoryHooks = function () {
            if (!window.__ncCatHookBaseFilter && typeof window.filterRecommendations === 'function') {
                window.__ncCatHookBaseFilter = window.filterRecommendations;
            }
            if (!window.__ncCatHookBaseCircular && typeof window.handleCircularCategoryClick === 'function') {
                window.__ncCatHookBaseCircular = window.handleCircularCategoryClick;
            }

            window.filterRecommendations = function (category, buttonEl) {
                window.setCatalogueCategory(category);
                if (typeof window.__ncCatHookBaseFilter === 'function' && window.innerWidth < 768) {
                    window.__ncCatHookBaseFilter(category, buttonEl);
                }
            };

            window.handleCircularCategoryClick = function (categoryId, buttonEl) {
                let targetCat = String(categoryId || 'all').toLowerCase().trim();
                if (buttonEl && buttonEl.classList.contains('active-cat') && targetCat !== 'all') {
                    targetCat = 'all';
                }
                if (window.innerWidth >= 768 && bandEl) {
                    window.setCatalogueCategory(targetCat);
                    const navVisible = document.getElementById('main-navbar')?.classList.contains('navbar-visible');
                    const headerOffset = navVisible ? 84 : 8;
                    const y = window.scrollY + bandEl.getBoundingClientRect().top - headerOffset;
                    programmaticScrollUntil = Date.now() + 700;
                    window.scrollTo({ top: Math.max(0, y), behavior: reducedMotion ? 'auto' : 'smooth' });
                } else if (typeof window.__ncCatHookBaseCircular === 'function') {
                    window.__ncCatHookBaseCircular(categoryId, buttonEl);
                }
            };
        };

        installCatalogueCategoryHooks();
        document.addEventListener('DOMContentLoaded', installCatalogueCategoryHooks);

        // Stepper Buttons & Keyboard Up/Down
        if (stepPrevBtn) {
            stepPrevBtn.addEventListener('click', () => goToCatalogueIndex(activeIdx - 1, { scrollPageToSlot: true }));
        }
        if (stepNextBtn) {
            stepNextBtn.addEventListener('click', () => goToCatalogueIndex(activeIdx + 1, { scrollPageToSlot: true }));
        }
        stageEl.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
                e.preventDefault();
                goToCatalogueIndex(activeIdx + 1, { scrollPageToSlot: true });
            } else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
                e.preventDefault();
                goToCatalogueIndex(activeIdx - 1, { scrollPageToSlot: true });
            }
        });

        // Order & Lightbox Integrations (Preserves Exact DB Cart Logic)
        if (orderBtn) {
            orderBtn.addEventListener('click', () => {
                const item = filteredItems[activeIdx];
                if (!item || !item.isAvailable || typeof window.addToCart !== 'function') return;

                let extra = 0;
                const optLabels = [];
                const optDetails = [];
                Object.entries(selectedOptions).forEach(([k, ch]) => {
                    if (!ch || !ch.name) return;
                    const p = parseInt(ch.price || 0, 10);
                    extra += p;
                    optLabels.push(ch.name);
                    optDetails.push({ key: k, name: ch.name, price: p });
                });

                const added = window.addToCart(
                    item.id,
                    item.name,
                    (item.price || 0) + extra,
                    optLabels,
                    item.dbImage,
                    item.stock,
                    1,
                    optDetails
                );
                if (added !== false && orderLabel) {
                    orderLabel.textContent = 'Masuk Keranjang ✓';
                    if (orderTimer) window.clearTimeout(orderTimer);
                    orderTimer = window.setTimeout(() => {
                        orderLabel.textContent = 'Pesan Menu';
                    }, 1500);
                }
            });
        }

        if (zoomBtn) {
            zoomBtn.addEventListener('click', () => {
                const item = filteredItems[activeIdx];
                if (!item) return;
                if (typeof window.openImageLightbox === 'function') {
                    window.openImageLightbox(item.dbImage, item.name, `${item.priceFormatted} ${item.unit}`);
                    return;
                }
                const modal = document.getElementById('lightbox-modal');
                const modalImg = document.getElementById('lightbox-img');
                const modalCap = document.getElementById('lightbox-caption');
                if (modal && modalImg) {
                    modalImg.src = item.dbImage;
                    modalImg.alt = item.name;
                    if (modalCap) modalCap.textContent = `${item.name} — ${item.priceFormatted}`;
                    modal.classList.remove('opacity-0', 'pointer-events-none');
                    modal.classList.add('opacity-100');
                }
            });
        }

        // Theme & Resize Listeners
        if (typeof MutationObserver !== 'undefined') {
            new MutationObserver(() => applySpotlight(filteredItems[activeIdx])).observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['class', 'data-theme']
            });
        }
        window.addEventListener('resize', () => {
            updateRailHeight();
            updateGlideLine();
        });

        // Initial Setup
        updateRailHeight();
        renderNavList();
        syncNavSelection(0, false);
        window.requestAnimationFrame(updateGlideLine);

        // Preload and retain all isolated PNGs cleanly for zero-blank fast rail scrolling
        var preloadedCache = new Map();
        function warmSingleImage(src) {
            if (!src || preloadedCache.has(src)) return;
            const img = new Image();
            img.decoding = 'async';
            img.src = src;
            preloadedCache.set(src, img);
        }
        const warmCache = () => {
            let i = 0;
            const pumpBatch = () => {
                const limit = Math.min(allItems.length, i + 8);
                for (; i < limit; i++) {
                    warmSingleImage(allItems[i].isolatedImage);
                }
                if (i < allItems.length) {
                    window.setTimeout(pumpBatch, 140);
                }
            };
            pumpBatch();
        };
        if ('requestIdleCallback' in window) window.requestIdleCallback(warmCache);
        else window.setTimeout(warmCache, 400);
    })();
</script>
