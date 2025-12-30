<footer class="relative bg-black pt-32 pb-10 overflow-hidden">
    {{-- Bubbles Container --}}
    <div id="footer-bubbles" class="absolute inset-0 pointer-events-none z-0"></div>

    <div class="relative z-10 container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-end border-b border-gray-800 pb-10 mb-10">
            <div>
                <h2 class="text-5xl md:text-7xl font-bold mb-6">Let's build <br> something <span class="text-indigo-500">Epic.</span></h2>
                <a href="mailto:hello@agency.com" class="text-xl md:text-2xl text-gray-400 hover:text-white transition">hello@youragency.com</a>
            </div>
            <div class="mt-10 md:mt-0">
                <a href="#contact" class="px-10 py-5 bg-white text-black font-bold rounded-full hover:scale-110 transition duration-300 inline-block">
                    Start a Project
                </a>
            </div>
        </div>
        
        <div class="flex justify-between text-gray-600 text-sm">
            <p>&copy; 2025 Digital Agency. All rights reserved.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white">Instagram</a>
                <a href="#" class="hover:text-white">LinkedIn</a>
                <a href="#" class="hover:text-white">Dribbble</a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Simple Bubble Logic for Footer
    const footer = document.getElementById('footer-bubbles');
    for(let i=0; i<10; i++){
        let b = document.createElement('div');
        let size = Math.random() * 60 + 20;
        b.className = 'absolute rounded-full bg-indigo-600 blur-2xl opacity-20';
        b.style.width = size + 'px';
        b.style.height = size + 'px';
        b.style.left = Math.random() * 100 + '%';
        b.style.top = Math.random() * 100 + '%';
        // Random Float Animation
        gsap.to(b, {
            y: "random(-100, 100)",
            x: "random(-100, 100)",
            duration: "random(3, 6)",
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        });
        footer.appendChild(b);
    }
</script>