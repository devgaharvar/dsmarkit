<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Experience</title>

    {{-- 1. Load GSAP & Tailwind via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    {{-- Fonts --}}
    <link href="https://api.fontshare.com/v2/css?f[]=clash-display@700,600,500&f[]=general-sans@500,400&display=swap"
        rel="stylesheet">

    <style>
        body {
            background-color: #050505;
            color: #ffffff;
            font-family: 'General Sans', sans-serif;
            overflow-x: hidden;
            /* Only hide horizontal scroll */
            cursor: none;
        }

        h1,
        h2,
        h3 {
            font-family: 'Clash Display', sans-serif;
        }

        /* Custom Cursor */
        .cursor-dot {
            width: 10px;
            height: 10px;
            background: white;
            border-radius: 50%;
            position: fixed;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: difference;
        }

        .cursor-outline {
            width: 50px;
            height: 50px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            position: fixed;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 9998;
            transition: transform 0.1s ease-out;
            /* Faster response */
        }

        /* 3D Tilt Container */
        .tilt-card-container {
            perspective: 1000px;
            /* Essential for 3D depth */
            overflow: hidden;
            /* Keeps the image inside the rounded corners */
            border-radius: 1.5rem;
        }

        .tilt-card {
            transition: transform 0.1s ease-out;
            /* Smooth movement */
            transform-style: preserve-3d;
            width: 100%;
            height: 100%;
        }

        /* Video Background */
        .video-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.4;
            z-index: -1;
        }
    </style>
</head>

<body>

    {{-- CUSTOM CURSOR --}}
    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>

    {{-- NAVIGATION --}}
    <nav class="fixed top-0 w-full z-50 px-10 py-6 flex justify-between items-center mix-blend-difference">
        <div class="text-2xl font-bold tracking-tighter">AGENCY<span class="text-indigo-500">.</span></div>
        <div class="hidden md:flex gap-10 text-sm font-medium uppercase tracking-widest">
            <a href="#work" class="hover:text-indigo-400">Work</a>
            <a href="#services" class="hover:text-indigo-400">Services</a>
            <a href="#contact" class="hover:text-indigo-400">Contact</a>
        </div>
    </nav>

    <div class="wrapper">

        {{-- SECTION 1: HERO (Video + Big Text) --}}
        <section class="relative h-screen flex items-center justify-center overflow-hidden">
            {{-- Background Video: Using a Tech Abstract video --}}
            <video class="video-bg" autoplay loop muted playsinline>
                <source src="vd1.webm" type="video/mp4">
            </video>

            <div class="relative z-10 text-center mix-blend-difference">
                <h1
                    class="hero-title text-[12vw] leading-none font-bold uppercase tracking-tighter opacity-0 translate-y-20">
                    Digital <br> <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-purple-500">Future</span>
                </h1>
                <p class="hero-sub mt-6 text-xl md:text-2xl max-w-2xl mx-auto opacity-0 translate-y-10">
                    We build immersive 3D experiences for the modern web.
                </p>
            </div>
        </section>


        {{-- SECTION 2: SCROLLING MARQUEE (Moving Text) --}}
        <div class="bg-indigo-600 py-6 overflow-hidden rotate-2 scale-110">
            <div class="marquee-content whitespace-nowrap text-4xl font-bold uppercase text-black flex gap-10">
                <span>Strategy</span> • <span>Design</span> • <span>Development</span> • <span>3D Motion</span> •
                <span>Strategy</span> • <span>Design</span> • <span>Development</span> • <span>3D Motion</span> •
                <span>Strategy</span> • <span>Design</span> • <span>Development</span> • <span>3D Motion</span>
            </div>
        </div>


        {{-- SECTION 3: SERVICES (Parallax Images) --}}
        <section id="services" class="py-40 bg-black relative z-10">
            <div class="container mx-auto px-6">
                <h2 class="text-6xl md:text-8xl mb-20 font-bold text-white">Our Craft</h2>

                {{-- Service 1 --}}
                <div class="service-item flex flex-col md:flex-row gap-20 mb-40 items-center">
                    <div class="w-full md:w-1/2 tilt-card-container h-[600px]">
                        <div class="tilt-card">
                            {{-- IMAGE --}}
                            <img src="{{ asset('sp6.png') }}" class="w-full h-full object-cover parallax-img"
                                alt="3D Web">
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <h3 class="text-5xl font-bold mb-6 text-indigo-400">Web Development</h3>
                        <p class="text-xl text-gray-400 leading-relaxed">
                            We use Laravel and Three.js to build websites that don't just display information—they
                            perform.
                            Interactive 3D elements, seamless transitions, and rock-solid backend architecture.
                        </p>
                    </div>
                </div>

                {{-- Service 2 --}}
                <div class="service-item flex flex-col md:flex-row-reverse gap-20 mb-40 items-center">
                    <div class="w-full md:w-1/2 tilt-card-container h-[600px]">
                        <div class="tilt-card">
                            {{-- IMAGE --}}
                            <img src="{{ asset('sp1.png') }}"
                                class="w-full h-full object-cover parallax-img" alt="3D Web">
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <h3 class="text-5xl font-bold mb-6 text-purple-400">Digital Growth</h3>
                        <p class="text-xl text-gray-400 leading-relaxed">
                            A beautiful site is useless without traffic. Our data-driven marketing strategies ensure
                            your brand reaches the right audience at the perfect moment.
                        </p>
                    </div>
                </div>
            </div>
        </section>


        {{-- SECTION 4: HORIZONTAL SCROLL (Process) --}}
        <section id="process" class="h-screen bg-[#111] flex items-center overflow-hidden">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl text-gray-500 mb-10">THE PROCESS -></h2>
                <div class="horizontal-scroll flex gap-10 overflow-x-auto pb-10 hide-scrollbar">

                    {{-- Card 1 --}}
                    <div
                        class="min-w-[400px] h-[500px] bg-[#1a1a1a] p-10 rounded-3xl border border-white/10 hover:border-indigo-500 transition duration-500 flex flex-col justify-between group">
                        <div class="text-6xl font-bold text-white/10 group-hover:text-indigo-500 transition">01</div>
                        <div>
                            <h4 class="text-3xl font-bold mb-4">Discovery</h4>
                            <p class="text-gray-400">We analyze your market position and identify the visual language
                                that fits your brand.</p>
                        </div>
                    </div>

                    {{-- Card 2 --}}
                    <div
                        class="min-w-[400px] h-[500px] bg-[#1a1a1a] p-10 rounded-3xl border border-white/10 hover:border-purple-500 transition duration-500 flex flex-col justify-between group">
                        <div class="text-6xl font-bold text-white/10 group-hover:text-purple-500 transition">02</div>
                        <div>
                            <h4 class="text-3xl font-bold mb-4">Design & 3D</h4>
                            <p class="text-gray-400">Our artists render the 3D assets (like the ones you saw above) to
                                create a unique visual identity.</p>
                        </div>
                    </div>

                    {{-- Card 3 --}}
                    <div
                        class="min-w-[400px] h-[500px] bg-[#1a1a1a] p-10 rounded-3xl border border-white/10 hover:border-pink-500 transition duration-500 flex flex-col justify-between group">
                        <div class="text-6xl font-bold text-white/10 group-hover:text-pink-500 transition">03</div>
                        <div>
                            <h4 class="text-3xl font-bold mb-4">Development</h4>
                            <p class="text-gray-400">We code the frontend using Blade & GSAP, ensuring smooth animations
                                and fast load times.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </div> {{-- End Wrapper --}}


    {{-- ANIMATION LOGIC --}}
    <script>
        // Wait for everything (images/video) to load before calculating scroll positions
        window.onload = function() {

            gsap.registerPlugin(ScrollTrigger);
            console.log("GSAP Logic Started");

            // 1. Mouse Follower (Refined)
            const cursorDot = document.querySelector('.cursor-dot');
            const cursorOutline = document.querySelector('.cursor-outline');

            window.addEventListener('mousemove', (e) => {
                const posX = e.clientX;
                const posY = e.clientY;

                // Dot moves instantly
                cursorDot.style.left = `${posX}px`;
                cursorDot.style.top = `${posY}px`;

                // Circle follows with slight delay (handled by CSS transition)
                cursorOutline.style.left = `${posX - 25}px`; // Offset by half width (50/2)
                cursorOutline.style.top = `${posY - 25}px`;
            });

            // 2. Parallax Image Effect (FIXED)
            // We select the IMAGE, but trigger based on the CONTAINER
            gsap.utils.toArray('.parallax-img').forEach(img => {
                gsap.to(img, {
                    yPercent: 20, // Move image down 20%
                    ease: "none",
                    scrollTrigger: {
                        trigger: img.parentElement, // The container
                        start: "top bottom", // Start when container hits bottom of screen
                        end: "bottom top", // End when container leaves top
                        scrub: true // Tie animation to scroll bar
                    }
                });
            });

            // 3. 3D Tilt Effect for Cards (Zoox Style)
            const cards = document.querySelectorAll('.tilt-card-container');

            cards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left; // Mouse X inside element
                    const y = e.clientY - rect.top; // Mouse Y inside element

                    // Calculate center
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;

                    // Calculate rotation (Divide by 20 to soften the effect)
                    const rotateX = (centerY - y) / 20;
                    const rotateY = (x - centerX) / 20;

                    // Apply transform to the INNER image/div
                    const inner = card.querySelector('.tilt-card');
                    if (inner) {
                        inner.style.transform =
                            `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
                    }
                });

                // Reset when mouse leaves
                card.addEventListener('mouseleave', () => {
                    const inner = card.querySelector('.tilt-card');
                    if (inner) {
                        inner.style.transform = `perspective(1000px) rotateX(0) rotateY(0) scale(1)`;
                    }
                });
            });

            // 4. Reveal Animations (Fade Up)
            gsap.utils.toArray('.service-item').forEach(item => {
                gsap.from(item, {
                    y: 100,
                    opacity: 0,
                    duration: 1,
                    ease: "power3.out",
                    scrollTrigger: {
                        trigger: item,
                        start: "top 80%", // Start when top of element is at 80% viewport height
                    }
                });
            });

            // 5. Hero Text Entry
            const tl = gsap.timeline();
            tl.to(".hero-title", {
                    opacity: 1,
                    y: 0,
                    duration: 1.5,
                    ease: "power4.out"
                })
                .to(".hero-sub", {
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    ease: "power3.out"
                }, "-=1");
        };
    </script>
</body>

</html>
