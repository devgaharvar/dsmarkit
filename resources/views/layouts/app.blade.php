<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Visionary Digital Agency')</title>
    
    {{-- 1. FONTS: Satoshi (Clean, Modern, Wisr-like) --}}
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@900,700,500,400&display=swap" rel="stylesheet">
    
    {{-- 2. TAILWIND (CDN Version to guarantee it works NOW) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Satoshi', 'sans-serif'] },
                    colors: {
                        'brand-black': '#050505',
                        'brand-gray': '#1a1a1a',
                        'brand-accent': '#6366f1' // Indigo
                    }
                }
            }
        }
    </script>

    {{-- 3. CUSTOM CSS (For specific animations) --}}
    <style>
        body { background-color: #050505; color: white; overflow-x: hidden; }
        .text-outline { -webkit-text-stroke: 1px rgba(255,255,255,0.2); color: transparent; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .video-overlay { background: linear-gradient(to bottom, rgba(5,5,5,0.3), #050505); }
    </style>
</head>
<body class="antialiased">

    @include('partials.navbar') {{-- We will create this small file next --}}

    <main id="smooth-wrapper">
        <div id="smooth-content">
            @yield('content')
            @include('partials.footer')
        </div>
    </main>

    {{-- 4. SCRIPTS (GSAP + ScrollTrigger) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <script>
        gsap.registerPlugin(ScrollTrigger);
        console.log("GSAP & Tailwind Loaded Successfully");
    </script>
    @stack('scripts')
</body>
</html>