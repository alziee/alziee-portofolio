<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ALZIEE — Creative Developer</title>
    <meta name="description" content="Portfolio personal ALZIEE, creative developer yang berfokus pada Web Development dan Game Development.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <!-- Open Graph -->
    <meta property="og:title" content="ALZIEE — Creative Developer">
    <meta property="og:description" content="Portfolio personal ALZIEE, creative developer yang berfokus pada Web Development dan Game Development.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/kora-ai.png') }}">
    <meta property="og:image:alt" content="Screenshot aplikasi Kora AI, proyek Web Development dan AI.">
    <meta property="og:image:width" content="1363">
    <meta property="og:image:height" content="619">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="bg-[#070b14] text-white min-h-screen font-sans selection:bg-orange-500 selection:text-white overflow-x-hidden">

    <!-- Minimalist Navigation -->
    <header class="fixed top-0 w-full px-6 lg:px-16 py-6 flex justify-between items-center z-50 backdrop-blur-md bg-[#070b14]/80 border-b border-white/5">
        <a href="#home" class="text-xl font-bold tracking-tighter text-white hover:text-orange-500 transition-colors">ALZIEE.</a>

        <nav class="hidden md:flex gap-10 text-xs uppercase tracking-[0.2em] text-slate-300 font-medium">
            <a href="#home" class="hover:text-white transition-colors">Home</a>
            <a href="#about" class="hover:text-white transition-colors">About</a>
            <a href="#skills" class="hover:text-white transition-colors">Skills</a>
            <a href="#works" class="hover:text-white transition-colors">Works</a>
            <a href="#contact" class="hover:text-white transition-colors">Contact</a>
        </nav>

        <a href="#contact" class="hidden md:inline-flex px-5 py-2 border border-white/20 text-xs uppercase tracking-widest rounded-full hover:bg-white hover:text-slate-950 transition-all">
            Let's Talk
        </a>

        <!-- Mobile Menu Toggle Button -->
        <button id="menu-btn" class="md:hidden text-white" aria-label="Toggle Menu" aria-expanded="false" aria-controls="mobile-menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
        </button>
    </header>

    <!-- Mobile Menu Drawer -->
    <nav id="mobile-menu" class="fixed inset-0 flex translate-x-full md:hidden" aria-label="Mobile navigation">
        <a href="#home" class="mobile-link">Home</a>
        <a href="#about" class="mobile-link">About</a>
        <a href="#skills" class="mobile-link">Skills</a>
        <a href="#works" class="mobile-link">Works</a>
        <a href="#contact" class="mobile-link">Contact</a>
    </nav>

    <main>
    <!-- Hero Section -->
    <section id="home" class="hero relative overflow-hidden">
        
        <!-- Atmospheric Moon Background -->
        <div class="moon"></div>
        
        <div class="absolute top-10 right-10 lg:top-20 lg:right-20 w-[250px] h-[250px] lg:w-[480px] lg:h-[480px] rounded-full border border-white/10 pointer-events-none z-0 flex items-center justify-center">
            <div class="w-[180px] h-[180px] lg:w-[340px] lg:h-[340px] rounded-full border border-white/5"></div>
        </div>

        <!-- Geometric Ornaments -->
        <div class="ornaments">
            <div class="ornament"></div>
            <div class="ornament"></div>
            <div class="ornament"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 text-left w-full">
            <div class="status-badge">
                <span class="status-dot"></span>
                Student Developer
            </div>

            <h1>Alziee<span class="text-orange-500">.</span></h1>

            <p>We were born to explore.</p>

            <div class="flex flex-wrap gap-4">
                <a href="#works" class="btn btn-primary">Explore Works</a>
                <a href="#contact" class="btn btn-secondary">Get in Touch</a>
            </div>
        </div>
    </section>

    <!-- Grid Overlay -->
    <div class="grid-overlay"></div>

    <!-- About Me Section -->
    <section id="about" class="pt-10 pb-24 lg:pt-12 lg:pb-32 px-6 lg:px-16">
        <div class="max-w-7xl mx-auto text-left">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] uppercase tracking-widest text-orange-400 mb-8">
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-ping"></span>
                About ALZIEE
            </div>

            <h2 class="text-4xl sm:text-5xl lg:text-6xl font-black uppercase tracking-tighter leading-none mb-6">Alziee</h2>

            <div class="space-y-5 text-base sm:text-lg lg:text-xl font-light leading-relaxed tracking-tight text-slate-300 max-w-2xl mb-10">
                <p>
                    Halo! Saya Muhammad Fitrah Alfarizky, seorang Student Developer dengan minat di bidang Web Development dan Game Development.
                </p>
                <p>
                    Saya senang mempelajari teknologi baru dan mengubah ide menjadi karya digital: membangun website yang fungsional, merancang antarmuka yang menarik, serta mengembangkan game dengan pengalaman bermain yang unik.
                </p>
                <p>
                    Saat ini saya terus mengasah kemampuan pemrograman lewat berbagai proyek. Bagi saya, setiap proyek adalah kesempatan untuk belajar, bereksperimen, dan menciptakan sesuatu yang lebih baik.
                </p>
            </div>

            <div class="flex flex-wrap justify-start gap-4">
                <a href="#contact" class="btn btn-primary px-8 py-4">Beri Pesan</a>
            </div>
        </div>
    </section>

    <!-- About decorative elements -->
    <div class="absolute bottom-16 left-6 lg:left-16 lg:-bottom-20 grid grid-cols-3 gap-3 pointer-events-none z-0 opacity-40">
        <div class="w-3 h-3 bg-orange-500 rounded-full animate-pulse"></div>
        <div class="w-3 h-3 border border-white/40 rotate-45"></div>
        <div class="w-3 h-3 bg-white/20"></div>
    </div>

    <!-- Skills Section -->
    <section id="skills" class="pt-10 pb-24 lg:pt-12 lg:pb-32 px-6 lg:px-16">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-3 gap-16 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] uppercase tracking-widest text-orange-400 mb-8">
                        <span class="w-2 h-2 rounded-full bg-orange-500 animate-ping"></span>
                        Skills
                    </div>

                    <h2 class="text-4xl sm:text-5xl lg:text-6xl font-black uppercase tracking-tighter leading-none mb-6">Keahlian</h2>

                    <p class="text-lg sm:text-xl lg:text-2xl font-light tracking-tight text-slate-300 mb-10">
                        Teknologi dan alat yang saya gunakan dalam pengembangan web dan game.
                    </p>
                </div>

                <div class="lg:col-span-2">
                    <div class="space-y-8">
                        <!-- Web Development -->
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-2xl font-bold uppercase tracking-tighter text-orange-500">Web Development</h3>
                                <span class="text-slate-500 text-sm">Frontend & Backend</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">HTML5</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">CSS3</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">JavaScript</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">TypeScript</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">Laravel</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">PHP</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">Node.js</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">Express</span>
                            </div>
                        </div>

                        <!-- Game Development -->
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-2xl font-bold uppercase tracking-tighter text-indigo-400">Game Development</h3>
                                <span class="text-slate-500 text-sm">Game engine & scripting</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-indigo-500/10 border border-indigo-500/20">Godot Engine</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-indigo-500/10 border border-indigo-500/20">GDScript</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-indigo-500/10 border border-indigo-500/20">2D Game Development</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-indigo-500/10 border border-indigo-500/20">Game Logic</span>
                            </div>
                        </div>

                        <!-- Tools & Workflow -->
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-2xl font-bold uppercase tracking-tighter text-emerald-400">Tools & Workflow</h3>
                                <span class="text-slate-500 text-sm">Developer tools</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-emerald-500/10 border border-emerald-500/20">Git</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-emerald-500/10 border border-emerald-500/20">GitHub</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-emerald-500/10 border border-emerald-500/20">Vite</span>
                                <span class="px-2 py-1 text-xs text-slate-400 rounded bg-emerald-500/10 border border-emerald-500/20">Figma</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Selected Projects Section -->
    <section id="works" class="pt-10 pb-24 lg:pt-12 lg:pb-32 px-6 lg:px-16">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Project 01 — Kora AI -->
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] uppercase tracking-widest text-orange-400 mb-8">
                        <span class="w-2 h-2 rounded-full bg-orange-500 animate-ping"></span>
                        Project 01 — Kora AI
                    </div>
                    <h2 class="text-4xl sm:text-5xl lg:text-6xl font-black uppercase tracking-tighter leading-none mb-6">Kora AI</h2>
                    <p class="text-lg sm:text-xl lg:text-2xl font-light tracking-tight text-slate-300 max-w-xl mb-10">Aplikasi AI yang dikembangkan untuk mendukung kebutuhan pendidikan.</p>
                    <div class="flex flex-wrap gap-3">
                        <span class="px-3 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">Laravel</span>
                        <span class="px-3 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">JavaScript</span>
                        <span class="px-3 py-1 text-xs text-slate-400 rounded bg-orange-500/10 border border-orange-500/20">AI API</span>
                    </div>
                </div>

                <!-- Visual Placeholder -->
                <div class="relative group">
                    <div class="relative w-full rounded-lg overflow-hidden border border-white/10 bg-[#070b14] shadow-2xl transition-transform duration-500 group-hover:scale-[1.02] flex items-center justify-center p-2">
                        <img 
                            src="{{ asset('images/kora-ai.png') }}" 
                            alt="Screenshot aplikasi Kora AI - Platform Pendidikan berbasis AI" 
                            width="1363"
                            height="619"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-auto max-h-[500px] object-contain rounded"
                        >
                        <!-- Subtle glow overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-[#070b14]/30 to-transparent pointer-events-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="pt-10 pb-24 lg:pt-12 lg:pb-32 px-6 lg:px-16 relative overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] uppercase tracking-widest text-orange-400 mb-8">
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-ping"></span>
                Contact
            </div>

            <h2 class="text-5xl sm:text-6xl lg:text-8xl font-black uppercase tracking-tighter leading-none mb-8">
                Let's <span class="text-orange-500">Connect</span>
            </h2>

            <p class="text-lg sm:text-xl lg:text-2xl font-light tracking-tight text-slate-300 max-w-2xl mb-16">
                Saya terbuka untuk kolaborasi, proyek freelance, diskusi teknologi, atau sekadar berbagi ide. Jangan ragu untuk menghubungi saya melalui saluran berikut.
            </p>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Email -->
                <div class="p-6 border border-white/10 bg-white/5 backdrop-blur-sm">
                    <div class="w-10 h-10 bg-orange-500/10 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold uppercase tracking-tighter text-white mb-2">Email</h3>
                    <p class="text-slate-400 text-sm mb-4">hello@alziee</p>
                    <a href="mailto:alziee271k@gmail.com" class="text-orange-400 hover:text-orange-300 text-xs uppercase tracking-widest transition-colors">Kirim Email →</a>
                </div>

                <!-- GitHub -->
                <div class="p-6 border border-white/10 bg-white/5 backdrop-blur-sm">
                    <div class="w-10 h-10 bg-indigo-500/10 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.59 1.028 2.683 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold uppercase tracking-tighter text-white mb-2">GitHub</h3>
                    <p class="text-slate-400 text-sm mb-4">@alziee</p>
                    <a href="https://github.com/alziee" target="_blank" rel="noopener noreferrer" class="text-indigo-400 hover:text-indigo-300 text-xs uppercase tracking-widest transition-colors">Lihat Profil →</a>
                </div>

                <!-- Instagram -->
                <div class="p-6 border border-white/10 bg-white/5 backdrop-blur-sm">
                    <div class="w-10 h-10 bg-emerald-500/10 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold uppercase tracking-tighter text-white mb-2">Instagram</h3>
                    <p class="text-slate-400 text-sm mb-4">@alpazieee</p>
                    <a href="https://instagram.com/alpazieee" target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:text-emerald-300 text-xs uppercase tracking-widest transition-colors">Ikuti →</a>
                </div>
            </div>

            <!-- Geometric decoration -->
            <div class="absolute bottom-0 right-0 w-64 h-64 border border-white/5 rounded-full pointer-events-none opacity-20"></div>
        </div>
    </section>
    </main>

    <!-- Footer -->
    <footer class="py-12 px-6 lg:px-16 border-t border-white/5">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="text-center md:text-left">
                <a href="#top" class="text-xl font-bold tracking-tighter text-white hover:text-orange-500 transition-colors">ALZIEE.</a>
                <p class="text-slate-500 text-sm mt-2">© {{ date('Y') }} ALZIEE. All rights reserved.</p>
            </div>

            <nav class="flex gap-8 text-xs uppercase tracking-widest text-slate-400">
                <a href="#home" class="hover:text-white transition-colors">Home</a>
                <a href="#about" class="hover:text-white transition-colors">About</a>
                <a href="#skills" class="hover:text-white transition-colors">Skills</a>
                <a href="#works" class="hover:text-white transition-colors">Works</a>
                <a href="#contact" class="hover:text-white transition-colors">Contact</a>
            </nav>

            <a href="#top" class="text-slate-500 hover:text-white text-xs uppercase tracking-widest transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                </svg>
                Back to Top
            </a>
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileLinks = document.querySelectorAll('.mobile-link');

        const setMenuState = (isOpen) => {
            mobileMenu.classList.toggle('translate-x-full', !isOpen);
            mobileMenu.classList.toggle('translate-x-0', isOpen);
            menuBtn.setAttribute('aria-expanded', String(isOpen));
        };

        menuBtn.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.contains('translate-x-full');
            setMenuState(isOpen);
        });

        mobileLinks.forEach(link => {
            link.addEventListener('click', () => setMenuState(false));
        });
    </script>
</body>
</html>