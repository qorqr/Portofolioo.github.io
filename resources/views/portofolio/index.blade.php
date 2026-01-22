<!DOCTYPE html>
<html lang="id" x-data="portfolio()" x-init="init()" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPort - Full Stack Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- EmailJS SDK -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --accent: #10b981;
            --gradient: linear-gradient(135deg, #6366f1, #8b5cf6, #ec4899);
        }

        * {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }

        .dark-mode body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .gradient-text {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .gradient-bg {
            background: var(--gradient);
        }

        .gradient-border {
            position: relative;
            border-radius: 0.75rem;
        }

        .gradient-border::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: var(--gradient);
            border-radius: 0.875rem;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gradient-border:hover::before {
            opacity: 1;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dark-mode .glass-effect {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.25);
        }

        .skill-bar {
            position: relative;
            overflow: hidden;
            height: 8px;
            border-radius: 4px;
        }

        .skill-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 0;
            background: var(--gradient);
            animation: fillBar 1.5s ease-out forwards;
        }

        @keyframes fillBar {
            to {
                width: var(--width);
            }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .particle {
            position: absolute;
            background: var(--gradient);
            border-radius: 50%;
            pointer-events: none;
        }

        .shine-effect {
            position: relative;
            overflow: hidden;
        }

        .shine-effect::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(30deg);
            transition: transform 0.6s;
        }

        .shine-effect:hover::after {
            transform: rotate(30deg) translate(20%, 20%);
        }

        .text-glow {
            text-shadow: 0 0 20px rgba(99, 102, 241, 0.5);
        }

        .dark-mode .text-glow {
            text-shadow: 0 0 30px rgba(99, 102, 241, 0.8);
        }

        .pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .typewriter {
            overflow: hidden;
            border-right: 3px solid var(--primary);
            white-space: nowrap;
            animation: typing 3.5s steps(40, end), blink-caret 0.75s step-end infinite;
        }

        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }

        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: var(--primary) }
        }

        .scroll-indicator {
            width: 30px;
            height: 50px;
            border: 2px solid var(--primary);
            border-radius: 15px;
            position: relative;
        }

        .scroll-indicator::before {
            content: '';
            position: absolute;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--primary);
            left: 50%;
            top: 10px;
            transform: translateX(-50%);
            animation: scroll 2s infinite;
        }

        @keyframes scroll {
            0% { transform: translateX(-50%) translateY(0); opacity: 1; }
            100% { transform: translateX(-50%) translateY(20px); opacity: 0; }
        }

        .grid-pattern {
            background-image:
                linear-gradient(to right, rgba(99, 102, 241, 0.1) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(99, 102, 241, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        .dark-mode .grid-pattern {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        }

        .neon-border {
            border: 2px solid transparent;
            background:
                linear-gradient(var(--bg-color), var(--bg-color)) padding-box,
                var(--gradient) border-box;
        }

        .dark-mode .neon-border {
            --bg-color: #1e293b;
        }

        .light-mode .neon-border {
            --bg-color: #ffffff;
        }

        .sparkle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: white;
            border-radius: 50%;
            pointer-events: none;
            animation: sparkle 1s linear;
        }

        @keyframes sparkle {
            0% { transform: scale(0); opacity: 1; }
            100% { transform: scale(1); opacity: 0; }
        }

        .morph {
            animation: morph 8s ease-in-out infinite;
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
        }

        @keyframes morph {
            0% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
            100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
        }

        .stagger-item {
            opacity: 0;
            transform: translateY(20px);
            animation: stagger 0.5s ease forwards;
        }

        @keyframes stagger {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .parallax {
            transform: translateY(var(--parallax-offset));
            transition: transform 0.1s ease-out;
        }

        /* Custom Utilities */
        .text-balance {
            text-wrap: balance;
        }

        .backdrop-blur-xl {
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
        }

        .perspective-1000 {
            perspective: 1000px;
        }

        .transform-style-3d {
            transform-style: preserve-3d;
        }

        .rotate-y-180 {
            transform: rotateY(180deg);
        }

        .backface-hidden {
            backface-visibility: hidden;
        }

        .highlight {
            position: relative;
        }

        .highlight::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30%;
            background: linear-gradient(to right, transparent, rgba(99, 102, 241, 0.2), transparent);
            z-index: -1;
        }

        .glitch {
            position: relative;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .glitch::before {
            animation: glitch-1 2s infinite linear alternate-reverse;
            color: #ff00ff;
            z-index: -1;
        }

        .glitch::after {
            animation: glitch-2 3s infinite linear alternate-reverse;
            color: #00ffff;
            z-index: -2;
        }

        @keyframes glitch-1 {
            0% { transform: translate(0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(-2px, -2px); }
            60% { transform: translate(2px, 2px); }
            80% { transform: translate(2px, -2px); }
            100% { transform: translate(0); }
        }

        @keyframes glitch-2 {
            0% { transform: translate(0); }
            10% { transform: translate(-2px, 0); }
            30% { transform: translate(0, -2px); }
            50% { transform: translate(0, 2px); }
            70% { transform: translate(2px, 0); }
            90% { transform: translate(-2px, 0); }
            100% { transform: translate(0); }
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Smooth Transitions */
        .transition-all-300 {
            transition: all 0.3s ease;
        }

        .transition-all-500 {
            transition: all 0.5s ease;
        }

        .transition-transform-400 {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .dark-mode ::-webkit-scrollbar-track {
            background: #1e293b;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Selection Color */
        ::selection {
            background: rgba(99, 102, 241, 0.3);
            color: white;
        }

        .dark-mode ::selection {
            background: rgba(99, 102, 241, 0.5);
        }
    </style>
</head>
<body x-bind:class="isDark ? 'dark-mode' : 'light-mode'" class="min-h-screen relative overflow-x-hidden">
    <!-- Particle Background -->
    <div id="particles" class="fixed inset-0 z-0 pointer-events-none"></div>

    <!-- Animated Grid Pattern -->
    <div class="fixed inset-0 z-0 grid-pattern opacity-10"></div>

    <!-- Scroll Progress Bar -->
    <div class="fixed top-0 left-0 right-0 h-1 z-50">
        <div class="h-full gradient-bg transition-all duration-300"
             :style="`width: ${scrollProgress}%`"></div>
    </div>

    <!-- Loading Screen -->
    <div x-show="isLoading" x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900">
        <div class="text-center space-y-8">
            <div class="relative">
                <div class="w-32 h-32 mx-auto relative">
                    <!-- Animated rings -->
                    <div class="absolute inset-0 border-4 border-transparent border-t-indigo-500 rounded-full animate-spin"></div>
                    <div class="absolute inset-4 border-4 border-transparent border-t-purple-500 rounded-full animate-spin" style="animation-duration: 1.5s"></div>
                    <div class="absolute inset-8 border-4 border-transparent border-t-pink-500 rounded-full animate-spin" style="animation-duration: 2s"></div>

                    <!-- Center logo -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-20 h-20 gradient-bg rounded-2xl flex items-center justify-center transform rotate-45">
                            <i class="fas fa-code text-white text-2xl transform -rotate-45"></i>
                        </div>
                    </div>
                </div>

                <!-- Floating particles around loader -->
                <div class="absolute -top-4 -left-4 w-4 h-4 bg-indigo-500 rounded-full animate-pulse"></div>
                <div class="absolute -top-4 -right-4 w-4 h-4 bg-purple-500 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                <div class="absolute -bottom-4 -left-4 w-4 h-4 bg-pink-500 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                <div class="absolute -bottom-4 -right-4 w-4 h-4 bg-blue-500 rounded-full animate-pulse" style="animation-delay: 0.6s"></div>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-white tracking-wider">DEV<span class="gradient-text">PORT</span></h2>
                <div class="typewriter-container">
                    <p class="text-white/80 typewriter">Building Digital Experiences...</p>
                </div>

                <div class="flex justify-center space-x-2">
                    <div class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-purple-500 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                    <div class="w-2 h-2 bg-pink-500 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-40 py-4 transition-all-500"
         :class="{'glass-effect shadow-lg': !isAtTop}">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <a href="#home" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 gradient-bg rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform-400">
                        <i class="fas fa-code text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold gradient-text tracking-tight">DevPort</h1>
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <p class="text-xs text-slate-600 dark:text-slate-400">Available for work</p>
                        </div>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-1">
                    <template x-for="(item, index) in navItems" :key="index">
                        <a :href="item.href"
                           class="px-4 py-2 rounded-lg text-sm font-medium transition-all-300 relative group"
                           :class="activeSection === item.name.toLowerCase()
                                   ? 'gradient-text font-semibold'
                                   : 'text-slate-700 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400'"
                           @click.prevent="scrollTo(item.href.replace('#', ''))">
                            <span x-text="item.name"></span>
                            <span class="absolute bottom-0 left-1/2 w-0 h-0.5 gradient-bg rounded-full transform -translate-x-1/2 group-hover:w-3/4 transition-all-300"
                                  :class="{'w-3/4': activeSection === item.name.toLowerCase()}"></span>
                        </a>
                    </template>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center space-x-3">
                    <!-- Theme Toggle -->
                    <button @click="toggleTheme"
                            class="w-12 h-12 rounded-xl glass-effect flex items-center justify-center transition-all-300 hover:scale-110 group">
                        <div class="relative w-6 h-6">
                            <i class="fas fa-sun absolute inset-0 text-yellow-500 transition-all-300"
                               :class="{'opacity-0 rotate-90': !isDark, 'opacity-100 rotate-0': isDark}"></i>
                            <i class="fas fa-moon absolute inset-0 text-indigo-500 transition-all-300"
                               :class="{'opacity-100 rotate-0': !isDark, 'opacity-0 -rotate-90': isDark}"></i>
                        </div>
                    </button>

                    <!-- Download CV -->
                    <a href="#" @click.prevent="downloadCV"
                       class="px-4 py-3 rounded-xl gradient-bg text-white text-sm font-medium flex items-center space-x-2 transition-all-300 hover:shadow-lg hover:shadow-indigo-500/25">
                        <i class="fas fa-download"></i>
                        <span>Download CV</span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenu = !mobileMenu"
                            class="lg:hidden w-12 h-12 rounded-xl glass-effect flex items-center justify-center transition-all-300">
                        <i class="fas fa-bars text-lg"
                           :class="{'text-indigo-600 dark:text-indigo-400': mobileMenu}"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenu" x-transition
                 class="lg:hidden mt-4 p-4 rounded-2xl glass-effect backdrop-blur-xl">
                <div class="space-y-2">
                    <template x-for="(item, index) in navItems" :key="index">
                        <a :href="item.href"
                           class="block px-4 py-3 rounded-lg text-sm font-medium transition-all-300"
                           :class="activeSection === item.name.toLowerCase()
                                   ? 'gradient-bg text-white'
                                   : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'"
                           @click="mobileMenu = false; scrollTo(item.href.replace('#', ''))">
                            <span x-text="item.name"></span>
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen relative pt-24 pb-20 flex items-center">
        <!-- Background Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-purple-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left Content -->
                <div class="space-y-8 animate__animated animate__fadeInLeft">
                    <!-- Badge -->
                    <div class="inline-flex items-center space-x-3 px-4 py-2 rounded-full glass-effect">
                        <div class="w-2 h-2 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium gradient-text">Full Stack Developer</span>
                    </div>

                    <!-- Main Headline -->
                    <div class="space-y-4">
                        <h1 class="text-5xl lg:text-6xl font-bold tracking-tight">
                            <span class="block text-slate-900 dark:text-white">Crafting Digital</span>
                            <span class="gradient-text text-glow">Experiences</span>
                        </h1>

                        <p class="text-xl text-slate-600 dark:text-slate-300 leading-relaxed">
                            I build modern web applications with cutting-edge technologies.
                            Passionate about creating efficient, scalable, and user-friendly solutions.
                        </p>
                    </div>

                    <!-- Experience & Stats -->
                    <div class="flex flex-wrap items-center gap-6 pt-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div>
                                <div class="text-2xl font-bold gradient-text" x-text="totalExperienceYears"></div>
                                <div class="text-sm text-slate-600 dark:text-slate-400">Years Experience</div>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 flex items-center justify-center">
                                <i class="fas fa-project-diagram text-indigo-600 dark:text-indigo-400"></i>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-slate-900 dark:text-white" x-text="projects.length"></div>
                                <div class="text-sm text-slate-600 dark:text-slate-400">Projects Completed</div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-wrap gap-4 pt-8">
                        <button @click="scrollTo('projects')"
                                class="px-8 py-4 rounded-xl gradient-bg text-white font-medium flex items-center space-x-3 transition-all-300 hover:shadow-xl hover:shadow-indigo-500/30 transform hover:-translate-y-1">
                            <span>View Projects</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform-400"></i>
                        </button>

                        <button @click="scrollTo('contact')"
                                class="px-8 py-4 rounded-xl glass-effect text-slate-700 dark:text-slate-300 font-medium flex items-center space-x-3 transition-all-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                            <i class="fas fa-envelope"></i>
                            <span>Contact Me</span>
                        </button>
                    </div>

                    <!-- Tech Stack Preview -->
                    <div class="pt-8">
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Tech Stack</p>
                        <div class="flex flex-wrap gap-3">
                            <template x-for="tech in techStackPreview" :key="tech">
                                <div class="px-4 py-2 rounded-lg glass-effect text-sm font-medium">
                                    <span x-text="tech"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Profile -->
                <div class="relative animate__animated animate__fadeInRight">
                    <div class="relative">
                        <!-- Floating Cards -->
                        <div class="absolute -top-8 -left-8 w-24 h-24 rounded-2xl glass-effect transform -rotate-12 animate-float">
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-star text-yellow-500 text-2xl"></i>
                            </div>
                        </div>

                        <div class="absolute -bottom-8 -right-8 w-32 h-32 rounded-2xl glass-effect transform rotate-12 animate-float" style="animation-delay: 0.2s">
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-trophy text-indigo-500 text-3xl"></i>
                            </div>
                        </div>

                        <!-- Main Profile Image -->
                        <div class="relative w-96 h-96 mx-auto">
                            <div class="absolute inset-0 gradient-border rounded-full">
                                <div class="absolute inset-4 rounded-full overflow-hidden morph">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                         alt="Profile"
                                         class="w-full h-full object-cover">
                                </div>

                                <!-- Animated Rings -->
                                <div class="absolute inset-0 border-2 border-transparent border-t-indigo-500 rounded-full animate-spin"></div>
                                <div class="absolute inset-6 border-2 border-transparent border-b-purple-500 rounded-full animate-spin" style="animation-duration: 8s"></div>
                            </div>

                            <!-- Experience Badge -->
                            <div class="absolute bottom-8 right-8">
                                <div class="px-4 py-2 rounded-full gradient-bg text-white text-sm font-bold flex items-center space-x-2 shadow-lg">
                                    <i class="fas fa-bolt"></i>
                                    <span x-text="`${totalExperienceYears}+ Years`"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Elements -->
                        <div class="absolute top-1/4 -left-4 w-16 h-16 rounded-xl glass-effect animate-bounce">
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fab fa-react text-blue-500 text-2xl"></i>
                            </div>
                        </div>

                        <div class="absolute bottom-1/4 -right-4 w-16 h-16 rounded-xl glass-effect animate-bounce" style="animation-delay: 0.3s">
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fab fa-laravel text-red-500 text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Scroll Indicator -->
                    <div class="absolute -bottom-16 left-1/2 transform -translate-x-1/2">
                        <div class="scroll-indicator"></div>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-4 text-center">Scroll to explore</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-24 relative">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full glass-effect mb-6">
                    <i class="fas fa-cogs text-indigo-500"></i>
                    <span class="text-sm font-medium gradient-text">Expertise</span>
                </div>

                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Technical <span class="gradient-text">Skills</span>
                </h2>

                <p class="text-xl text-slate-600 dark:text-slate-300">
                    Mastering the tools and technologies that power modern web applications
                </p>
            </div>

            <!-- Skills Categories -->
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <template x-for="category in skillCategories" :key="category">
                    <button @click="activeSkillCategory = activeSkillCategory === category ? 'all' : category"
                            class="px-6 py-3 rounded-xl text-sm font-medium transition-all-300"
                            :class="activeSkillCategory === category
                                    ? 'gradient-bg text-white shadow-lg shadow-indigo-500/25'
                                    : 'glass-effect text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'">
                        <i :class="getCategoryIcon(category)" class="mr-2"></i>
                        <span x-text="category.charAt(0).toUpperCase() + category.slice(1)"></span>
                    </button>
                </template>
            </div>

            <!-- Skills Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
                <template x-for="(skill, index) in filteredSkills" :key="skill.id">
                    <div class="stagger-item"
                         :style="`animation-delay: ${index * 0.1}s`">
                        <div class="h-full p-6 rounded-2xl glass-effect card-hover group">
                            <!-- Skill Header -->
                            <div class="flex items-start justify-between mb-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-14 h-14 rounded-xl flex items-center justify-center transition-all-300 group-hover:scale-110"
                                         :class="getSkillCategoryColor(skill.category)">
                                        <i :class="skill.icon" class="text-xl text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-lg text-slate-900 dark:text-white"
                                            x-text="skill.name"></h3>
                                        <div class="flex items-center space-x-2 mt-1">
                                            <div class="flex">
                                                <template x-for="i in 5" :key="i">
                                                    <i :class="i <= Math.ceil(skill.level / 20) ? 'fas fa-star text-yellow-500' : 'far fa-star text-slate-400'"
                                                       class="text-xs"></i>
                                                </template>
                                            </div>
                                            <span class="text-xs text-slate-600 dark:text-slate-400"
                                                  x-text="getProficiencyLevel(skill.level)"></span>
                                        </div>
                                    </div>
                                </div>

                                <button @click="confirmDeleteSkill(skill.id)"
                                        class="opacity-0 group-hover:opacity-100 transition-opacity w-8 h-8 rounded-lg flex items-center justify-center hover:bg-red-500/10 text-red-500">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>

                            <!-- Skill Progress -->
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600 dark:text-slate-400">Proficiency</span>
                                    <span class="font-bold gradient-text" x-text="skill.level + '%'"></span>
                                </div>

                                <div class="h-2 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                                    <div class="h-full skill-bar rounded-full transition-all-500 group-hover:scale-y-125"
                                         :style="`--width: ${skill.level}%; width: ${skill.level}%`"></div>
                                </div>
                            </div>

                            <!-- Skill Details -->
                            <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                                <div class="text-center">
                                    <div class="text-lg font-bold gradient-text" x-text="skill.years"></div>
                                    <div class="text-xs text-slate-600 dark:text-slate-400">Years Experience</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-lg font-bold text-slate-900 dark:text-white" x-text="skill.projects"></div>
                                    <div class="text-xs text-slate-600 dark:text-slate-400">Projects</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Skills Summary -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Skill Stats -->
                <div class="p-8 rounded-2xl glass-effect card-hover">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-900 dark:text-white">Skill Statistics</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Overall performance</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-400">Total Skills</span>
                            <span class="text-lg font-bold gradient-text" x-text="skills.length"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-400">Avg. Proficiency</span>
                            <span class="text-lg font-bold gradient-text" x-text="`${averageSkillLevel}%`"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-400">Total Projects</span>
                            <span class="text-lg font-bold gradient-text" x-text="totalProjectCount"></span>
                        </div>
                    </div>
                </div>

                <!-- Top Skills -->
                <div class="p-8 rounded-2xl glass-effect card-hover">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="font-bold text-lg text-slate-900 dark:text-white">Top Skills</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">By proficiency level</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center">
                            <i class="fas fa-crown text-white"></i>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(skill, index) in topSkills" :key="skill.id">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold gradient-bg text-white">
                                        <span x-text="index + 1"></span>
                                    </div>
                                    <span class="text-slate-700 dark:text-slate-300"
                                          x-text="skill.name"></span>
                                </div>
                                <span class="font-bold gradient-text" x-text="skill.level + '%'"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Add Skill Card -->
                <div class="p-8 rounded-2xl gradient-border card-hover relative overflow-hidden group">
                    <div class="absolute inset-0 gradient-bg opacity-0 group-hover:opacity-10 transition-opacity-500"></div>

                    <div class="relative z-10">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 rounded-xl gradient-bg flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 transition-transform-400">
                                <i class="fas fa-plus text-white text-2xl"></i>
                            </div>
                            <h3 class="font-bold text-lg text-slate-900 dark:text-white mb-2">Add New Skill</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Expand your technical expertise
                            </p>
                        </div>

                        <button @click="openModal('addSkill')"
                                class="w-full py-3 rounded-xl glass-effect text-slate-700 dark:text-slate-300 font-medium transition-all-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                            <i class="fas fa-plus mr-2"></i>
                            Add Skill
                        </button>

                        <div class="text-center mt-6">
                            <p class="text-xs text-slate-600 dark:text-slate-400">
                                Currently: <span class="font-bold gradient-text" x-text="skills.length"></span> skills
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-24 relative">
        <!-- Background Elements -->
        <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-indigo-500/5 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full glass-effect mb-6">
                    <i class="fas fa-briefcase text-indigo-500"></i>
                    <span class="text-sm font-medium gradient-text">Portfolio</span>
                </div>

                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Featured <span class="gradient-text">Projects</span>
                </h2>

                <p class="text-xl text-slate-600 dark:text-slate-300">
                    A showcase of my recent work and professional accomplishments
                </p>
            </div>

            <!-- Projects Filter -->
            <div class="flex flex-wrap justify-center gap-3 mb-12">
                <template x-for="filter in projectFilters" :key="filter">
                    <button @click="activeProjectFilter = activeProjectFilter === filter ? 'all' : filter"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium transition-all-300"
                            :class="activeProjectFilter === filter
                                    ? 'gradient-bg text-white shadow-lg shadow-indigo-500/25'
                                    : 'glass-effect text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'">
                        <span x-text="filter.charAt(0).toUpperCase() + filter.slice(1)"></span>
                    </button>
                </template>
            </div>

            <!-- Projects Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                <template x-for="(project, index) in filteredProjects" :key="project.id">
                    <div class="stagger-item"
                         :style="`animation-delay: ${index * 0.1}s`">
                        <div class="h-full rounded-2xl overflow-hidden glass-effect card-hover group">
                            <!-- Project Image -->
                            <div class="relative h-48 overflow-hidden">
                                <img :src="project.image"
                                     :alt="project.name"
                                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform-400">

                                <!-- Overlay Gradient -->
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>

                                <!-- Project Type Badge -->
                                <div class="absolute top-4 right-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium glass-effect text-white"
                                          x-text="project.type.charAt(0).toUpperCase() + project.type.slice(1)"></span>
                                </div>

                                <!-- View Details Button -->
                                <div class="absolute bottom-4 left-4 opacity-0 group-hover:opacity-100 transition-opacity-500">
                                    <button @click="viewProject(project.id)"
                                            class="px-4 py-2 rounded-lg gradient-bg text-white text-sm font-medium flex items-center space-x-2">
                                        <i class="fas fa-eye"></i>
                                        <span>View Details</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Project Content -->
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white group-hover:gradient-text transition-all-300"
                                        x-text="project.name"></h3>
                                    <div class="flex space-x-2">
                                        <a :href="project.demoUrl" x-show="project.demoUrl" target="_blank"
                                           class="w-8 h-8 rounded-lg flex items-center justify-center glass-effect text-slate-700 dark:text-slate-300 hover:gradient-bg hover:text-white transition-all-300"
                                           title="Live Demo">
                                            <i class="fas fa-external-link-alt text-sm"></i>
                                        </a>
                                        <a :href="project.sourceUrl" x-show="project.sourceUrl" target="_blank"
                                           class="w-8 h-8 rounded-lg flex items-center justify-center glass-effect text-slate-700 dark:text-slate-300 hover:gradient-bg hover:text-white transition-all-300"
                                           title="Source Code">
                                            <i class="fab fa-github text-sm"></i>
                                        </a>
                                    </div>
                                </div>

                                <p class="text-sm text-slate-600 dark:text-slate-400 mb-6 line-clamp-3"
                                   x-text="project.description"></p>

                                <!-- Technologies -->
                                <div class="flex flex-wrap gap-2 mb-6">
                                    <template x-for="tech in project.technologies.slice(0, 3)" :key="tech">
                                        <span class="px-3 py-1 rounded-lg text-xs glass-effect text-slate-700 dark:text-slate-300"
                                              x-text="tech"></span>
                                    </template>
                                    <span x-show="project.technologies.length > 3"
                                          class="px-3 py-1 rounded-lg text-xs glass-effect text-slate-700 dark:text-slate-300">
                                        +<span x-text="project.technologies.length - 3"></span>
                                    </span>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex justify-between items-center pt-4 border-t border-slate-200 dark:border-slate-700">
                                    <button @click="viewProject(project.id)"
                                            class="px-4 py-2 rounded-lg text-sm font-medium glass-effect text-slate-700 dark:text-slate-300 hover:gradient-bg hover:text-white transition-all-300">
                                        View Details
                                    </button>

                                    <button @click="confirmDeleteProject(project.id)"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-red-500/10 text-red-500 transition-all-300"
                                            title="Delete Project">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Add Project CTA -->
            <div class="text-center">
                <button @click="openModal('addProject')"
                        class="px-8 py-4 rounded-xl gradient-bg text-white font-medium flex items-center space-x-3 mx-auto transition-all-300 hover:shadow-xl hover:shadow-indigo-500/30 transform hover:-translate-y-1">
                    <i class="fas fa-plus"></i>
                    <span>Add New Project</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 relative">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 via-purple-500/5 to-pink-500/5"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full glass-effect mb-6">
                    <i class="fas fa-envelope text-indigo-500"></i>
                    <span class="text-sm font-medium gradient-text">Get in Touch</span>
                </div>

                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Let's <span class="gradient-text">Connect</span>
                </h2>

                <p class="text-xl text-slate-600 dark:text-slate-300">
                    Have a project in mind? Let's discuss how we can work together
                </p>
            </div>

            <div class="grid lg:grid-cols-3 gap-12">
                <!-- Contact Information -->
                <div class="space-y-8">
                    <!-- Contact Card -->
                    <div class="p-8 rounded-2xl glass-effect card-hover">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center">
                                <i class="fas fa-envelope-open-text text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900 dark:text-white">Email</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400">Quick response guaranteed</p>
                            </div>
                        </div>
                        <p class="text-lg font-medium gradient-text" id="contact-email">hello@devport.com</p>
                    </div>

                    <!-- Phone Card -->
                    <div class="p-8 rounded-2xl glass-effect card-hover">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 flex items-center justify-center">
                                <i class="fas fa-phone text-indigo-600 dark:text-indigo-400"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900 dark:text-white">Phone</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400">Available for calls</p>
                            </div>
                        </div>
                        <p class="text-lg font-medium text-slate-900 dark:text-white">+62 812 3456 7890</p>
                    </div>

                    <!-- Location Card -->
                    <div class="p-8 rounded-2xl glass-effect card-hover">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-12 h-12 rounded-xl bg-purple-500/10 dark:bg-purple-500/20 flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900 dark:text-white">Location</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400">Based in Indonesia</p>
                            </div>
                        </div>
                        <p class="text-lg font-medium text-slate-900 dark:text-white">Jakarta, Indonesia</p>
                    </div>

                    <!-- Social Links -->
                    <div class="pt-8">
                        <h4 class="font-bold text-lg text-slate-900 dark:text-white mb-6">Connect with me</h4>
                        <div class="flex space-x-4">
                            <template x-for="social in socialLinks" :key="social.name">
                                <a :href="social.url" target="_blank"
                                   class="w-12 h-12 rounded-xl glass-effect flex items-center justify-center text-slate-700 dark:text-slate-300 transition-all-300 hover:gradient-bg hover:text-white hover:shadow-lg hover:shadow-indigo-500/25">
                                    <i :class="social.icon" class="text-lg"></i>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="p-8 rounded-2xl glass-effect card-hover">
                        <form @submit.prevent="submitContact" class="space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                        <i class="fas fa-user mr-2"></i>Your Name
                                    </label>
                                    <input type="text" x-model="contactForm.name" required
                                           class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300"
                                           placeholder="John Doe">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                        <i class="fas fa-envelope mr-2"></i>Email Address
                                    </label>
                                    <input type="email" x-model="contactForm.email" required
                                           class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300"
                                           placeholder="john@example.com">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                    <i class="fas fa-tag mr-2"></i>Subject
                                </label>
                                <input type="text" x-model="contactForm.subject" required
                                       class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300"
                                       placeholder="Project Inquiry">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                    <i class="fas fa-comment-dots mr-2"></i>Message
                                </label>
                                <textarea rows="6" x-model="contactForm.message" required
                                          class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300 resize-none"
                                          placeholder="Tell me about your project..."></textarea>
                            </div>

                            <button type="submit" :disabled="isSending"
                                    class="w-full py-4 rounded-xl gradient-bg text-white font-medium flex items-center justify-center space-x-3 transition-all-300 hover:shadow-xl hover:shadow-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                                <template x-if="!isSending">
                                    <span>Send Message</span>
                                </template>
                                <template x-if="isSending">
                                    <span>Sending...</span>
                                </template>
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>

                        <!-- Form Status -->
                        <div x-show="contactForm.success || contactForm.error"
                             class="mt-6 p-4 rounded-xl transition-all-300"
                             :class="contactForm.success ? 'bg-green-500/10 text-green-600 dark:text-green-400' : 'bg-red-500/10 text-red-600 dark:text-red-400'">
                            <div class="flex items-center space-x-3">
                                <i :class="contactForm.success ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
                                <span x-text="contactForm.success || contactForm.error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-slate-200 dark:border-slate-800">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <!-- Logo & Info -->
                <div class="mb-8 md:mb-0 text-center md:text-left">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center">
                            <i class="fas fa-code text-white"></i>
                        </div>
                        <div>
                            <span class="text-lg font-bold gradient-text">DevPort</span>
                            <p class="text-xs text-slate-600 dark:text-slate-400">Full Stack Developer</p>
                        </div>
                    </div>

                    <p class="text-sm text-slate-600 dark:text-slate-400 flex items-center gap-2">
                        ©
                        <span x-text="portfolioYear"></span>
                        All rights reserved
                        <button @click="openYearEditor()"
                                class="text-xs hover:opacity-80 transition-opacity text-indigo-600 dark:text-indigo-400">
                            <i class="fas fa-edit"></i>
                        </button>
                    </p>

                    <p class="text-xs text-slate-500 dark:text-slate-500 mt-2">
                        Experience: Since 2023 (<span x-text="totalExperienceYears"></span> years)
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="flex flex-wrap justify-center gap-8 mb-8 md:mb-0">
                    <div class="text-center">
                        <h4 class="font-bold text-slate-900 dark:text-white mb-3">Quick Links</h4>
                        <div class="space-y-2">
                            <a href="#skills" class="block text-sm text-slate-600 dark:text-slate-400 hover:gradient-text transition-all-300">
                                Skills
                            </a>
                            <a href="#projects" class="block text-sm text-slate-600 dark:text-slate-400 hover:gradient-text transition-all-300">
                                Projects
                            </a>
                            <a href="#contact" class="block text-sm text-slate-600 dark:text-slate-400 hover:gradient-text transition-all-300">
                                Contact
                            </a>
                        </div>
                    </div>

                    <div class="text-center">
                        <h4 class="font-bold text-slate-900 dark:text-white mb-3">Resources</h4>
                        <div class="space-y-2">
                            <button @click="downloadCV"
                                    class="block text-sm text-slate-600 dark:text-slate-400 hover:gradient-text transition-all-300">
                                Download CV
                            </button>
                            <button @click="openModal('addProject')"
                                    class="block text-sm text-slate-600 dark:text-slate-400 hover:gradient-text transition-all-300">
                                Add Project
                            </button>
                            <button @click="openModal('addSkill')"
                                    class="block text-sm text-slate-600 dark:text-slate-400 hover:gradient-text transition-all-300">
                                Add Skill
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Back to Top -->
                <button @click="scrollTo('home')"
                        class="w-12 h-12 rounded-xl gradient-bg text-white flex items-center justify-center transition-all-300 hover:shadow-lg hover:shadow-indigo-500/25 transform hover:-translate-y-1">
                    <i class="fas fa-arrow-up"></i>
                </button>
            </div>

            <!-- Footer Bottom -->
            <div class="text-center mt-12 pt-8 border-t border-slate-200 dark:border-slate-800">
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Built with <i class="fas fa-heart text-red-500 mx-1"></i> using Alpine.js & Tailwind CSS
                </p>
            </div>
        </div>
    </footer>

    <!-- MODALS -->
    <!-- Project Detail Modal -->
    <div x-show="modals.projectDetail" x-transition.opacity
         x-on:keydown.escape.window="closeModal('projectDetail')"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div class="modal-enter w-full max-w-6xl max-h-[90vh] overflow-y-auto rounded-2xl glass-effect">
            <div class="p-8">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-3xl font-bold text-slate-900 dark:text-white"
                            x-text="selectedProject ? selectedProject.name : ''"></h3>
                        <div class="flex items-center space-x-4 mt-2">
                            <span class="px-4 py-2 rounded-full text-sm font-medium gradient-bg text-white capitalize"
                                  x-text="selectedProject ? selectedProject.type : ''"></span>
                            <span class="text-sm text-slate-600 dark:text-slate-400">
                                <i class="fas fa-calendar mr-1"></i>
                                2023
                            </span>
                        </div>
                    </div>
                    <button @click="closeModal('projectDetail')"
                            class="w-12 h-12 rounded-xl glass-effect flex items-center justify-center text-slate-700 dark:text-slate-300 hover:gradient-bg hover:text-white transition-all-300">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Project Content -->
                <div x-show="selectedProject" class="space-y-12">
                    <!-- Project Image -->
                    <div class="rounded-2xl overflow-hidden">
                        <img :src="selectedProject.image"
                             :alt="selectedProject.name"
                             class="w-full h-96 object-cover">
                    </div>

                    <!-- Project Details -->
                    <div class="grid lg:grid-cols-3 gap-12">
                        <!-- Left Column -->
                        <div class="lg:col-span-2 space-y-8">
                            <!-- Description -->
                            <div>
                                <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center">
                                    <i class="fas fa-file-alt mr-3"></i>Project Overview
                                </h4>
                                <p class="text-slate-600 dark:text-slate-300 leading-relaxed"
                                   x-text="selectedProject.description"></p>
                            </div>

                            <!-- Challenges & Solutions -->
                            <div>
                                <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center">
                                    <i class="fas fa-lightbulb mr-3"></i>Key Features
                                </h4>
                                <ul class="space-y-3">
                                    <li class="flex items-start space-x-3">
                                        <i class="fas fa-check text-green-500 mt-1"></i>
                                        <span class="text-slate-600 dark:text-slate-300">Modern responsive design</span>
                                    </li>
                                    <li class="flex items-start space-x-3">
                                        <i class="fas fa-check text-green-500 mt-1"></i>
                                        <span class="text-slate-600 dark:text-slate-300">Optimized performance</span>
                                    </li>
                                    <li class="flex items-start space-x-3">
                                        <i class="fas fa-check text-green-500 mt-1"></i>
                                        <span class="text-slate-600 dark:text-slate-300">Clean, maintainable code</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-8">
                            <!-- Technologies -->
                            <div>
                                <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center">
                                    <i class="fas fa-code mr-3"></i>Technologies
                                </h4>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="tech in selectedProject.technologies" :key="tech">
                                        <span class="px-4 py-2 rounded-lg text-sm glass-effect text-slate-700 dark:text-slate-300"
                                              x-text="tech"></span>
                                    </template>
                                </div>
                            </div>

                            <!-- Project Links -->
                            <div>
                                <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center">
                                    <i class="fas fa-link mr-3"></i>Project Links
                                </h4>
                                <div class="space-y-3">
                                    <a :href="selectedProject.demoUrl" x-show="selectedProject.demoUrl" target="_blank"
                                       class="flex items-center justify-between p-4 rounded-xl glass-effect hover:gradient-bg hover:text-white transition-all-300 group">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-blue-500/10 group-hover:bg-white/20">
                                                <i class="fas fa-external-link-alt text-blue-500 group-hover:text-white"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium">Live Demo</p>
                                                <p class="text-xs text-slate-600 dark:text-slate-400 group-hover:text-white/80">
                                                    Visit live application
                                                </p>
                                            </div>
                                        </div>
                                        <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform-400"></i>
                                    </a>

                                    <a :href="selectedProject.sourceUrl" x-show="selectedProject.sourceUrl" target="_blank"
                                       class="flex items-center justify-between p-4 rounded-xl glass-effect hover:gradient-bg hover:text-white transition-all-300 group">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-slate-500/10 group-hover:bg-white/20">
                                                <i class="fab fa-github text-slate-700 dark:text-slate-300 group-hover:text-white"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium">Source Code</p>
                                                <p class="text-xs text-slate-600 dark:text-slate-400 group-hover:text-white/80">
                                                    View on GitHub
                                                </p>
                                            </div>
                                        </div>
                                        <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform-400"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-between items-center pt-8 border-t border-slate-200 dark:border-slate-700">
                        <div class="flex space-x-4">
                            <a :href="selectedProject.demoUrl" x-show="selectedProject.demoUrl" target="_blank"
                               class="px-6 py-3 rounded-xl gradient-bg text-white font-medium flex items-center space-x-3 transition-all-300 hover:shadow-lg hover:shadow-indigo-500/25">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Visit Live Demo</span>
                            </a>
                            <a :href="selectedProject.sourceUrl" x-show="selectedProject.sourceUrl" target="_blank"
                               class="px-6 py-3 rounded-xl glass-effect text-slate-700 dark:text-slate-300 font-medium flex items-center space-x-3 transition-all-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                                <i class="fab fa-github"></i>
                                <span>View Source Code</span>
                            </a>
                        </div>

                        <button @click="confirmDeleteProject(selectedProject.id)"
                                class="px-6 py-3 rounded-xl bg-red-500/10 text-red-600 dark:text-red-400 font-medium flex items-center space-x-3 transition-all-300 hover:bg-red-500/20">
                            <i class="fas fa-trash"></i>
                            <span>Delete Project</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Skill Modal -->
    <div x-show="modals.addSkill" x-transition.opacity
         x-on:keydown.escape.window="closeModal('addSkill')"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div class="modal-enter w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl glass-effect">
            <div class="p-8">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white">Add New Skill</h3>
                        <p class="text-slate-600 dark:text-slate-400 mt-1">Expand your technical expertise</p>
                    </div>
                    <button @click="closeModal('addSkill')"
                            class="w-12 h-12 rounded-xl glass-effect flex items-center justify-center text-slate-700 dark:text-slate-300 hover:gradient-bg hover:text-white transition-all-300">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Skill Form -->
                <form @submit.prevent="addNewSkill" class="space-y-8">
                    <!-- Skill Name & Category -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                <i class="fas fa-tag mr-2"></i>Skill Name
                            </label>
                            <input type="text" x-model="newSkill.name" required
                                   class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300"
                                   placeholder="e.g., React, Laravel, Docker">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                <i class="fas fa-folder mr-2"></i>Category
                            </label>
                            <select x-model="newSkill.category" required
                                    class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300">
                                <option value="">Select Category</option>
                                <template x-for="category in skillCategories" :key="category">
                                    <option :value="category"
                                            x-text="category.charAt(0).toUpperCase() + category.slice(1)">
                                    </option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <!-- Proficiency Level -->
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                <i class="fas fa-chart-line mr-2"></i>Proficiency Level
                            </label>
                            <span class="text-lg font-bold gradient-text" x-text="newSkill.level + '%'"></span>
                        </div>

                        <input type="range" x-model="newSkill.level" min="0" max="100" step="5"
                               class="w-full h-2 rounded-lg appearance-none cursor-pointer bg-slate-300 dark:bg-slate-700">

                        <div class="flex justify-between text-xs mt-2 text-slate-600 dark:text-slate-400">
                            <span>Beginner</span>
                            <span>Intermediate</span>
                            <span>Advanced</span>
                            <span>Expert</span>
                        </div>
                    </div>

                    <!-- Experience & Projects -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                <i class="fas fa-calendar-alt mr-2"></i>Years Experience
                            </label>
                            <input type="number" x-model="newSkill.years" min="0" max="50" step="0.5"
                                   class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                <i class="fas fa-project-diagram mr-2"></i>Projects Used In
                            </label>
                            <input type="number" x-model="newSkill.projects" min="0" max="100"
                                   class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300">
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 pt-8 border-t border-slate-200 dark:border-slate-700">
                        <button type="button" @click="closeModal('addSkill')"
                                class="px-6 py-3 rounded-xl glass-effect text-slate-700 dark:text-slate-300 font-medium transition-all-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-8 py-3 rounded-xl gradient-bg text-white font-medium transition-all-300 hover:shadow-lg hover:shadow-indigo-500/25">
                            Add Skill
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Project Modal -->
    <div x-show="modals.addProject" x-transition.opacity
         x-on:keydown.escape.window="closeModal('addProject')"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div class="modal-enter w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-2xl glass-effect">
            <div class="p-8">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white">Add New Project</h3>
                        <p class="text-slate-600 dark:text-slate-400 mt-1">Showcase your work</p>
                    </div>
                    <button @click="closeModal('addProject')"
                            class="w-12 h-12 rounded-xl glass-effect flex items-center justify-center text-slate-700 dark:text-slate-300 hover:gradient-bg hover:text-white transition-all-300">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Project Form -->
                <form @submit.prevent="addNewProject" class="space-y-8">
                    <!-- Project Info -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                <i class="fas fa-heading mr-2"></i>Project Name
                            </label>
                            <input type="text" x-model="newProject.name" required
                                   class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                <i class="fas fa-tag mr-2"></i>Project Type
                            </label>
                            <select x-model="newProject.type"
                                    class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300">
                                <option value="web">Web Application</option>
                                <option value="mobile">Mobile App</option>
                                <option value="api">API</option>
                                <option value="desktop">Desktop</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                            <i class="fas fa-align-left mr-2"></i>Description
                        </label>
                        <textarea x-model="newProject.description" rows="4" required
                                  class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300 resize-none"
                                  placeholder="Describe your project..."></textarea>
                    </div>

                    <!-- Project Image -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                            <i class="fas fa-image mr-2"></i>Project Image
                        </label>
                        <div class="border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-2xl p-8 text-center cursor-pointer transition-all-300 hover:border-indigo-500"
                             @click="triggerImageUpload"
                             @dragover.prevent="dragOver = true"
                             @dragleave="dragOver = false"
                             @drop.prevent="handleImageDrop"
                             :class="{'border-indigo-500': dragOver}">

                            <div x-show="!newProject.image">
                                <i class="fas fa-cloud-upload-alt text-4xl text-slate-400 mb-4"></i>
                                <p class="text-slate-600 dark:text-slate-400 mb-2">
                                    Click to upload or drag and drop
                                </p>
                                <p class="text-sm text-slate-500 dark:text-slate-500">
                                    PNG, JPG up to 2MB
                                </p>
                                <input type="file" id="projectImage" @change="handleImageUpload"
                                       accept="image/*" class="hidden">
                            </div>

                            <div x-show="newProject.image" class="relative">
                                <img :src="newProject.image" alt="Preview"
                                     class="max-h-64 mx-auto rounded-xl">
                                <button type="button" @click="removeProjectImage"
                                        class="absolute top-2 right-2 w-8 h-8 rounded-full bg-red-500 text-white flex items-center justify-center hover:bg-red-600 transition-all-300">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Technologies -->
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                <i class="fas fa-code mr-2"></i>Technologies Used
                            </label>
                            <span class="text-sm text-slate-600 dark:text-slate-400">
                                Selected: <span class="font-bold gradient-text" x-text="newProject.technologies.length"></span>
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <template x-for="tech in defaultTechnologies" :key="tech">
                                <button type="button" @click="toggleTechSelection(tech)"
                                        :class="{'gradient-bg text-white': newProject.technologies.includes(tech)}"
                                        class="px-4 py-2 rounded-lg text-sm transition-all-300 hover:scale-105"
                                        :class="newProject.technologies.includes(tech)
                                                ? ''
                                                : 'glass-effect text-slate-700 dark:text-slate-300'">
                                    <span x-text="tech"></span>
                                </button>
                            </template>
                        </div>

                        <div class="flex items-center space-x-2">
                            <input type="text" x-model="customTech"
                                   @keydown.enter.prevent="addCustomTech"
                                   class="flex-1 px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300"
                                   placeholder="Add custom technology...">
                            <button type="button" @click="addCustomTech"
                                    class="px-6 py-3 rounded-xl glass-effect text-slate-700 dark:text-slate-300 font-medium transition-all-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                                Add
                            </button>
                        </div>
                    </div>

                    <!-- Project Links -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                <i class="fas fa-external-link-alt mr-2"></i>Live Demo URL
                            </label>
                            <input type="url" x-model="newProject.demoUrl"
                                   class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300"
                                   placeholder="https://">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                <i class="fab fa-github mr-2"></i>Source Code URL
                            </label>
                            <input type="url" x-model="newProject.sourceUrl"
                                   class="w-full px-4 py-3 rounded-xl glass-effect text-slate-900 dark:text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all-300"
                                   placeholder="https://github.com/">
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 pt-8 border-t border-slate-200 dark:border-slate-700">
                        <button type="button" @click="closeModal('addProject')"
                                class="px-6 py-3 rounded-xl glass-effect text-slate-700 dark:text-slate-300 font-medium transition-all-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-8 py-3 rounded-xl gradient-bg text-white font-medium transition-all-300 hover:shadow-lg hover:shadow-indigo-500/25">
                            Add Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div x-show="showToast" x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-2 opacity-0"
         class="fixed bottom-8 right-8 z-50 max-w-sm">
        <div class="p-4 rounded-2xl shadow-lg transition-all-300"
             :class="toastType === 'success'
                     ? 'bg-gradient-to-r from-green-500 to-emerald-600 text-white'
                     : 'bg-gradient-to-r from-red-500 to-pink-600 text-white'">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                    <i :class="toastType === 'success' ? 'fas fa-check' : 'fas fa-exclamation'"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium" x-text="toastMessage"></p>
                </div>
                <button @click="showToast = false"
                        class="w-6 h-6 rounded-full flex items-center justify-center hover:bg-white/20 transition-all-300">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="fixed bottom-8 left-8 z-40">
        <div class="flex flex-col space-y-3">
            <!-- Add Project FAB -->
            <button @click="openModal('addProject')"
                    class="w-14 h-14 rounded-2xl gradient-bg text-white flex items-center justify-center shadow-lg shadow-indigo-500/30 transform hover:scale-110 transition-all-300 group"
                    title="Add Project">
                <i class="fas fa-plus"></i>
                <span class="absolute -top-8 left-1/2 transform -translate-x-1/2 px-3 py-1 rounded-lg text-xs font-medium bg-slate-900 text-white opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                    Add Project
                </span>
            </button>

            <!-- Add Skill FAB -->
            <button @click="openModal('addSkill')"
                    class="w-14 h-14 rounded-2xl glass-effect text-slate-700 dark:text-slate-300 flex items-center justify-center shadow-lg transform hover:scale-110 transition-all-300 group"
                    title="Add Skill">
                <i class="fas fa-cogs"></i>
                <span class="absolute -top-8 left-1/2 transform -translate-x-1/2 px-3 py-1 rounded-lg text-xs font-medium bg-slate-900 text-white opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                    Add Skill
                </span>
            </button>
        </div>
    </div>

    <script>
        function portfolio() {
            return {
                // State
                isLoading: true,
                isDark: true,
                mobileMenu: false,
                activeSection: 'home',
                scrollProgress: 0,
                isAtTop: true,
                showToast: false,
                toastMessage: '',
                toastType: 'success',
                customTech: '',
                activeSkillCategory: 'all',
                activeProjectFilter: 'all',
                dragOver: false,
                selectedProject: null,
                isSending: false,
                emailConfigured: false,

                // Data
                navItems: [
                    { name: 'Home', href: '#home' },
                    { name: 'Skills', href: '#skills' },
                    { name: 'Projects', href: '#projects' },
                    { name: 'Contact', href: '#contact' }
                ],

                skills: [],
                projects: [],
                portfolioYear: localStorage.getItem('portfolioYear') || new Date().getFullYear(),

                skillCategories: ['frontend', 'backend', 'database', 'tools', 'design'],
                projectFilters: ['web', 'mobile', 'api', 'desktop'],

                techStackPreview: ['React', 'Laravel', 'Vue.js', 'Node.js', 'MySQL', 'Tailwind'],

                newSkill: {
                    name: '',
                    category: 'frontend',
                    level: 50,
                    years: 1,
                    projects: 0,
                    icon: 'fas fa-code'
                },

                newProject: {
                    name: '',
                    description: '',
                    type: 'web',
                    technologies: [],
                    image: '',
                    demoUrl: '',
                    sourceUrl: ''
                },

                contactForm: {
                    name: '',
                    email: '',
                    subject: '',
                    message: '',
                    success: '',
                    error: ''
                },

                socialLinks: [
                    { name: 'github', icon: 'fab fa-github', url: 'https://github.com' },
                    { name: 'linkedin', icon: 'fab fa-linkedin', url: 'https://linkedin.com' },
                    { name: 'twitter', icon: 'fab fa-twitter', url: 'https://twitter.com' },
                    { name: 'instagram', icon: 'fab fa-instagram', url: 'https://instagram.com' }
                ],

                defaultTechnologies: [
                    'HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'React', 'Vue.js',
                    'Node.js', 'MySQL', 'MongoDB', 'Tailwind', 'Bootstrap', 'Git',
                    'Docker', 'AWS', 'REST API', 'GraphQL', 'Firebase', 'Python'
                ],

                // Computed Properties
                get filteredSkills() {
                    if (this.activeSkillCategory === 'all') {
                        return this.skills;
                    }
                    return this.skills.filter(skill => skill.category === this.activeSkillCategory);
                },

                get filteredProjects() {
                    if (this.activeProjectFilter === 'all') {
                        return this.projects;
                    }
                    return this.projects.filter(project => project.type === this.activeProjectFilter);
                },

                get averageSkillLevel() {
                    if (this.skills.length === 0) return 0;
                    const total = this.skills.reduce((sum, skill) => sum + skill.level, 0);
                    return Math.round(total / this.skills.length);
                },

                get totalProjectCount() {
                    return this.skills.reduce((total, skill) => total + skill.projects, 0);
                },

                get topSkills() {
                    return [...this.skills]
                        .sort((a, b) => b.level - a.level)
                        .slice(0, 5);
                },

                get totalExperienceYears() {
                    const startYear = 2023;
                    const currentYear = new Date().getFullYear();
                    const experience = currentYear - startYear;
                    return experience > 0 ? experience : 1;
                },

                get currentYear() {
                    return new Date().getFullYear();
                },

                // Modals
                modals: {
                    projectDetail: false,
                    addProject: false,
                    addSkill: false
                },

                // Methods
                init() {
                    // Initialize animations
                    this.initAnimations();

                    // Load sample data
                    this.loadSampleData();

                    // Load from localStorage
                    this.loadFromStorage();

                    // Setup event listeners
                    this.setupEventListeners();

                    // Set theme
                    const savedTheme = localStorage.getItem('theme');
                    this.isDark = savedTheme ? savedTheme === 'dark' : true;
                    document.body.classList.toggle('dark-mode', this.isDark);

                    // Simulate loading
                    setTimeout(() => {
                        this.isLoading = false;
                        this.initParticles();
                    }, 2000);
                },

                initAnimations() {
                    // Add animation classes on scroll
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                            }
                        });
                    }, {
                        threshold: 0.1,
                        rootMargin: '0px 0px -50px 0px'
                    });

                    // Observe all cards
                    document.querySelectorAll('.card-hover').forEach(card => {
                        observer.observe(card);
                    });
                },

                initParticles() {
                    const container = document.getElementById('particles');
                    if (!container) return;

                    const particleCount = 50;

                    for (let i = 0; i < particleCount; i++) {
                        const particle = document.createElement('div');
                        particle.classList.add('particle');

                        // Random properties
                        const size = Math.random() * 4 + 1;
                        const posX = Math.random() * 100;
                        const posY = Math.random() * 100;
                        const duration = Math.random() * 20 + 10;
                        const delay = Math.random() * 5;

                        particle.style.width = `${size}px`;
                        particle.style.height = `${size}px`;
                        particle.style.left = `${posX}%`;
                        particle.style.top = `${posY}%`;
                        particle.style.opacity = Math.random() * 0.5 + 0.1;
                        particle.style.animation = `floating ${duration}s ease-in-out ${delay}s infinite`;

                        container.appendChild(particle);
                    }
                },

                loadSampleData() {
                    // Sample skills with experience starting from 2023
                    if (this.skills.length === 0) {
                        const currentYear = new Date().getFullYear();
                        const baseExperience = currentYear - 2023;

                        this.skills = [
                            { id: 1, name: 'React', category: 'frontend', level: 95, years: baseExperience - 1, projects: 15, icon: 'fab fa-react' },
                            { id: 2, name: 'Vue.js', category: 'frontend', level: 90, years: baseExperience - 1, projects: 12, icon: 'fab fa-vuejs' },
                            { id: 3, name: 'JavaScript', category: 'frontend', level: 98, years: baseExperience, projects: 25, icon: 'fab fa-js' },
                            { id: 4, name: 'TypeScript', category: 'frontend', level: 85, years: baseExperience - 1, projects: 10, icon: 'fas fa-code' },
                            { id: 5, name: 'Laravel', category: 'backend', level: 92, years: baseExperience, projects: 18, icon: 'fab fa-laravel' },
                            { id: 6, name: 'Node.js', category: 'backend', level: 88, years: baseExperience - 1, projects: 14, icon: 'fab fa-node-js' },
                            { id: 7, name: 'PHP', category: 'backend', level: 90, years: baseExperience, projects: 16, icon: 'fab fa-php' },
                            { id: 8, name: 'Python', category: 'backend', level: 80, years: baseExperience - 1, projects: 8, icon: 'fab fa-python' },
                            { id: 9, name: 'MySQL', category: 'database', level: 85, years: baseExperience, projects: 12, icon: 'fas fa-database' },
                            { id: 10, name: 'MongoDB', category: 'database', level: 78, years: baseExperience - 1, projects: 9, icon: 'fas fa-leaf' },
                            { id: 11, name: 'PostgreSQL', category: 'database', level: 75, years: baseExperience - 1, projects: 7, icon: 'fas fa-server' },
                            { id: 12, name: 'Docker', category: 'tools', level: 82, years: baseExperience - 1, projects: 11, icon: 'fab fa-docker' },
                            { id: 13, name: 'Git', category: 'tools', level: 95, years: baseExperience, projects: 22, icon: 'fab fa-git-alt' },
                            { id: 14, name: 'AWS', category: 'tools', level: 75, years: baseExperience - 1, projects: 8, icon: 'fab fa-aws' },
                            { id: 15, name: 'Figma', category: 'design', level: 70, years: baseExperience - 1, projects: 6, icon: 'fab fa-figma' },
                            { id: 16, name: 'Tailwind CSS', category: 'frontend', level: 96, years: baseExperience - 1, projects: 14, icon: 'fas fa-palette' }
                        ];
                    }

                    // Sample projects
                    if (this.projects.length === 0) {
                        this.projects = [
                            {
                                id: 1,
                                name: 'E-Commerce Platform',
                                description: 'Full-featured e-commerce platform with payment integration, inventory management, and customer dashboard. Built with Laravel and Vue.js.',
                                type: 'web',
                                technologies: ['Laravel', 'Vue.js', 'MySQL', 'Redis', 'AWS', 'Stripe'],
                                image: 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                demoUrl: 'https://ecommerce-demo.devport.com',
                                sourceUrl: 'https://github.com/devport/ecommerce'
                            },
                            {
                                id: 2,
                                name: 'Task Management App',
                                description: 'Collaborative task management application with real-time updates, team collaboration, and project tracking features.',
                                type: 'web',
                                technologies: ['React', 'Node.js', 'MongoDB', 'Socket.io', 'Tailwind'],
                                image: 'https://images.unsplash.com/photo-1540350394557-8d14678e7f91?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                demoUrl: 'https://taskapp.devport.com',
                                sourceUrl: 'https://github.com/devport/taskapp'
                            },
                            {
                                id: 3,
                                name: 'API Gateway Service',
                                description: 'Microservices API gateway with authentication, rate limiting, and request routing capabilities for distributed systems.',
                                type: 'api',
                                technologies: ['Node.js', 'Express', 'JWT', 'Redis', 'Docker', 'Kubernetes'],
                                image: 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                demoUrl: 'https://api.devport.com',
                                sourceUrl: 'https://github.com/devport/api-gateway'
                            },
                            {
                                id: 4,
                                name: 'Mobile Finance Tracker',
                                description: 'Cross-platform mobile application for personal finance tracking with budget planning and expense analytics.',
                                type: 'mobile',
                                technologies: ['React Native', 'Firebase', 'Redux', 'Chart.js', 'TypeScript'],
                                image: 'https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                demoUrl: 'https://play.google.com/store/apps/details?id=com.devport.finance',
                                sourceUrl: 'https://github.com/devport/finance-tracker'
                            },
                            {
                                id: 5,
                                name: 'Real-time Chat Application',
                                description: 'Web-based real-time chat application with multiple rooms, file sharing, and video calling capabilities.',
                                type: 'web',
                                technologies: ['Vue.js', 'Socket.io', 'Express', 'MongoDB', 'WebRTC'],
                                image: 'https://images.unsplash.com/photo-1545235617-9465d2a55698?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                demoUrl: 'https://chat.devport.com',
                                sourceUrl: 'https://github.com/devport/chat-app'
                            },
                            {
                                id: 6,
                                name: 'CRM System',
                                description: 'Customer relationship management system with lead tracking, sales pipeline, and reporting dashboard for businesses.',
                                type: 'web',
                                technologies: ['Laravel', 'Vue.js', 'MySQL', 'Bootstrap', 'Chart.js'],
                                image: 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                demoUrl: 'https://crm.devport.com',
                                sourceUrl: 'https://github.com/devport/crm-system'
                            }
                        ];
                    }
                },

                loadFromStorage() {
                    const savedSkills = localStorage.getItem('portfolioSkills');
                    const savedProjects = localStorage.getItem('portfolioProjects');
                    const savedYear = localStorage.getItem('portfolioYear');

                    if (savedSkills) this.skills = JSON.parse(savedSkills);
                    if (savedProjects) this.projects = JSON.parse(savedProjects);
                    if (savedYear) this.portfolioYear = parseInt(savedYear);
                },

                saveToStorage() {
                    localStorage.setItem('portfolioSkills', JSON.stringify(this.skills));
                    localStorage.setItem('portfolioProjects', JSON.stringify(this.projects));
                    localStorage.setItem('portfolioYear', this.portfolioYear);
                },

                setupEventListeners() {
                    // Scroll progress
                    window.addEventListener('scroll', () => {
                        // Progress bar
                        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                        this.scrollProgress = (winScroll / height) * 100;

                        // Active section
                        this.updateActiveSection();

                        // Check if at top
                        this.isAtTop = window.scrollY < 50;
                    });
                },

                updateActiveSection() {
                    const sections = ['home', 'skills', 'projects', 'contact'];
                    const scrollPosition = window.scrollY + 100;

                    for (const section of sections) {
                        const element = document.getElementById(section);
                        if (element) {
                            const top = element.offsetTop;
                            const bottom = top + element.offsetHeight;

                            if (scrollPosition >= top && scrollPosition < bottom) {
                                this.activeSection = section;
                                break;
                            }
                        }
                    }
                },

                scrollTo(sectionId) {
                    const element = document.getElementById(sectionId);
                    if (element) {
                        element.scrollIntoView({ behavior: 'smooth' });
                        this.activeSection = sectionId;
                        this.mobileMenu = false;
                    }
                },

                toggleTheme() {
                    this.isDark = !this.isDark;
                    localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                    document.body.classList.toggle('dark-mode', this.isDark);
                },

                // UI Helpers
                getSkillCategoryColor(category) {
                    const colors = {
                        frontend: 'bg-gradient-to-br from-blue-500 to-indigo-600',
                        backend: 'bg-gradient-to-br from-green-500 to-emerald-600',
                        database: 'bg-gradient-to-br from-purple-500 to-violet-600',
                        tools: 'bg-gradient-to-br from-yellow-500 to-orange-600',
                        design: 'bg-gradient-to-br from-pink-500 to-rose-600'
                    };
                    return colors[category] || 'bg-gradient-to-br from-gray-500 to-slate-600';
                },

                getCategoryIcon(category) {
                    const icons = {
                        frontend: 'fas fa-code',
                        backend: 'fas fa-server',
                        database: 'fas fa-database',
                        tools: 'fas fa-tools',
                        design: 'fas fa-palette'
                    };
                    return icons[category] || 'fas fa-cogs';
                },

                getProficiencyLevel(level) {
                    if (level >= 90) return 'Expert';
                    if (level >= 70) return 'Advanced';
                    if (level >= 50) return 'Intermediate';
                    return 'Beginner';
                },

                // Skill Methods
                addNewSkill() {
                    if (!this.newSkill.name.trim()) {
                        this.showToastMessage('Please enter skill name', 'error');
                        return;
                    }

                    const newSkill = {
                        id: Date.now(),
                        name: this.newSkill.name.trim(),
                        category: this.newSkill.category,
                        level: parseInt(this.newSkill.level),
                        years: parseFloat(this.newSkill.years) || this.totalExperienceYears,
                        projects: parseInt(this.newSkill.projects) || 0,
                        icon: this.getCategoryIcon(this.newSkill.category)
                    };

                    this.skills.push(newSkill);
                    this.saveToStorage();
                    this.showToastMessage('Skill added successfully!', 'success');
                    this.resetNewSkillForm();
                    this.closeModal('addSkill');
                },

                resetNewSkillForm() {
                    this.newSkill = {
                        name: '',
                        category: 'frontend',
                        level: 50,
                        years: this.totalExperienceYears,
                        projects: 0,
                        icon: 'fas fa-code'
                    };
                },

                confirmDeleteSkill(skillId) {
                    if (confirm('Are you sure you want to delete this skill?')) {
                        this.skills = this.skills.filter(skill => skill.id !== skillId);
                        this.saveToStorage();
                        this.showToastMessage('Skill deleted successfully', 'success');
                    }
                },

                // Project Methods
                viewProject(projectId) {
                    this.selectedProject = this.projects.find(p => p.id === projectId);
                    this.openModal('projectDetail');
                },

                addNewProject() {
                    if (!this.newProject.name.trim() || !this.newProject.description.trim()) {
                        this.showToastMessage('Please fill in all required fields', 'error');
                        return;
                    }

                    const newProject = {
                        id: Date.now(),
                        name: this.newProject.name.trim(),
                        description: this.newProject.description.trim(),
                        type: this.newProject.type,
                        technologies: [...this.newProject.technologies],
                        image: this.newProject.image || 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        demoUrl: this.newProject.demoUrl.trim(),
                        sourceUrl: this.newProject.sourceUrl.trim()
                    };

                    this.projects.push(newProject);
                    this.saveToStorage();
                    this.showToastMessage('Project added successfully!', 'success');
                    this.resetNewProjectForm();
                    this.closeModal('addProject');
                },

                resetNewProjectForm() {
                    this.newProject = {
                        name: '',
                        description: '',
                        type: 'web',
                        technologies: [],
                        image: '',
                        demoUrl: '',
                        sourceUrl: ''
                    };
                    this.customTech = '';
                },

                confirmDeleteProject(projectId) {
                    if (confirm('Are you sure you want to delete this project?')) {
                        this.projects = this.projects.filter(project => project.id !== projectId);
                        this.saveToStorage();
                        this.showToastMessage('Project deleted successfully', 'success');
                        if (this.modals.projectDetail) this.closeModal('projectDetail');
                    }
                },

                triggerImageUpload() {
                    document.getElementById('projectImage').click();
                },

                handleImageUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        if (file.size > 2 * 1024 * 1024) {
                            this.showToastMessage('Image size should be less than 2MB', 'error');
                            return;
                        }

                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.newProject.image = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },

                handleImageDrop(event) {
                    event.preventDefault();
                    this.dragOver = false;

                    const file = event.dataTransfer.files[0];
                    if (file && file.type.startsWith('image/')) {
                        if (file.size > 2 * 1024 * 1024) {
                            this.showToastMessage('Image size should be less than 2MB', 'error');
                            return;
                        }

                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.newProject.image = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        this.showToastMessage('Please drop an image file', 'error');
                    }
                },

                removeProjectImage() {
                    this.newProject.image = '';
                },

                toggleTechSelection(tech) {
                    const index = this.newProject.technologies.indexOf(tech);
                    if (index === -1) {
                        this.newProject.technologies.push(tech);
                    } else {
                        this.newProject.technologies.splice(index, 1);
                    }
                },

                addCustomTech() {
                    if (this.customTech.trim() && !this.newProject.technologies.includes(this.customTech.trim())) {
                        this.newProject.technologies.push(this.customTech.trim());
                        this.customTech = '';
                    }
                },

                // Contact Form
                async submitContact() {
                    if (!this.contactForm.name.trim() || !this.contactForm.email.trim() ||
                        !this.contactForm.subject.trim() || !this.contactForm.message.trim()) {
                        this.contactForm.error = 'Please fill in all fields';
                        return;
                    }

                    // Validate email
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(this.contactForm.email)) {
                        this.contactForm.error = 'Please enter a valid email address';
                        return;
                    }

                    this.isSending = true;
                    this.contactForm.error = '';

                    // Simulate API call
                    setTimeout(() => {
                        this.contactForm.success = 'Message sent successfully! I\'ll get back to you soon.';
                        this.isSending = false;

                        // Reset form
                        setTimeout(() => {
                            this.contactForm = {
                                name: '',
                                email: '',
                                subject: '',
                                message: '',
                                success: '',
                                error: ''
                            };
                        }, 3000);
                    }, 1500);
                },

                // CV Download
                downloadCV() {
                    this.showToastMessage('Downloading CV...', 'success');
                    // In a real app, this would trigger a file download
                },

                openYearEditor() {
                    this.editingYear = this.portfolioYear;
                    this.openModal('editYear');
                },

                // Modal Methods
                openModal(modalName) {
                    this.closeAllModals();
                    this.modals[modalName] = true;
                    document.body.style.overflow = 'hidden';
                },

                closeModal(modalName) {
                    this.modals[modalName] = false;
                    document.body.style.overflow = '';
                },

                closeAllModals() {
                    Object.keys(this.modals).forEach(key => {
                        this.modals[key] = false;
                    });
                    document.body.style.overflow = '';
                },

                // Toast Notification
                showToastMessage(message, type = 'success') {
                    this.toastMessage = message;
                    this.toastType = type;
                    this.showToast = true;

                    setTimeout(() => {
                        this.showToast = false;
                    }, 5000);
                }
            }
        }
    </script>
</body>
</html>
