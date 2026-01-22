<!DOCTYPE html>
<html lang="id" x-data="portfolio()" x-init="init()" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPort - Full Stack Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --accent: #10b981;
        }

        * {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }

        .dark-mode {
            background-color: #0f172a;
            color: #f8fafc;
        }

        .light-mode {
            background-color: #ffffff;
            color: #1e293b;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .gradient-bg {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dark-mode .glass-effect {
            background: rgba(15, 23, 42, 0.7);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .dark-mode .card-hover:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .skill-bar {
            height: 8px;
            border-radius: 4px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .dark-mode .skill-bar {
            background: #334155;
        }

        .skill-progress {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 4px;
            transition: width 1.5s ease-in-out;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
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

        .typewriter {
            overflow: hidden;
            border-right: 2px solid var(--primary);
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

        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transform-origin: 0%;
            z-index: 1000;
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
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Selection */
        ::selection {
            background: rgba(99, 102, 241, 0.3);
            color: white;
        }

        .dark-mode ::selection {
            background: rgba(99, 102, 241, 0.5);
        }

        /* Line clamp */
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

        /* Loading animation */
        .loading-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: bold;
            color: white;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Export/Import Panel */
        .data-panel {
            transition: all 0.3s ease;
        }

        .data-panel.collapsed {
            height: 0;
            opacity: 0;
            overflow: hidden;
        }

        .data-panel.expanded {
            height: auto;
            opacity: 1;
        }
    </style>
</head>
<body x-bind:class="isDark ? 'dark-mode' : 'light-mode'" class="min-h-screen">
    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" :style="`transform: scaleX(${scrollProgress / 100})`"></div>

    <!-- Loading Screen -->
    <div x-show="isLoading" x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900">
        <div class="text-center space-y-8">
            <div class="relative">
                <div class="w-32 h-32 mx-auto relative">
                    <div class="absolute inset-0 border-4 border-transparent border-t-indigo-500 rounded-full loading-spinner"></div>
                    <div class="absolute inset-4 border-4 border-transparent border-t-purple-500 rounded-full loading-spinner" style="animation-duration: 1.5s"></div>

                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-20 h-20 gradient-bg rounded-2xl flex items-center justify-center">
                            <i class="fas fa-code text-white text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-white tracking-wider">DEV<span class="gradient-text">PORT</span></h2>
                <div class="typewriter-container">
                    <p class="text-white/80 typewriter">Loading Portfolio...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-40 py-4 transition-all duration-300"
         :class="{'glass-effect shadow-lg': !isAtTop}">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <a href="#home" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 gradient-bg rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                        <i class="fas fa-code text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold gradient-text tracking-tight">DevPort</h1>
                        <p class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Full Stack Developer</p>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-1">
                    <template x-for="(item, index) in navItems" :key="index">
                        <a :href="item.href"
                           class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300"
                           :class="activeSection === item.name.toLowerCase()
                                   ? 'gradient-text font-semibold'
                                   : (isDark ? 'text-slate-300 hover:text-white' : 'text-slate-700 hover:text-slate-900')"
                           @click.prevent="scrollTo(item.href.replace('#', ''))">
                            <span x-text="item.name"></span>
                        </a>
                    </template>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center space-x-3">
                    <!-- Data Management Button -->
                    <div class="relative">
                        <button @click="toggleDataPanel"
                                class="w-12 h-12 rounded-xl glass-effect flex items-center justify-center hover:scale-110 transition-all duration-300"
                                :title="`${totalItems} items in storage`">
                            <i class="fas fa-database"></i>
                            <span x-show="totalItems > 0" class="notification-badge" x-text="totalItems"></span>
                        </button>
                    </div>

                    <!-- Theme Toggle -->
                    <button @click="toggleTheme"
                            class="w-12 h-12 rounded-xl glass-effect flex items-center justify-center hover:scale-110 transition-all duration-300">
                        <i class="fas fa-sun" x-show="!isDark"></i>
                        <i class="fas fa-moon" x-show="isDark"></i>
                    </button>

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenu = !mobileMenu"
                            class="lg:hidden w-12 h-12 rounded-xl glass-effect flex items-center justify-center">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenu" x-transition
                 class="lg:hidden mt-4 p-4 rounded-2xl glass-effect">
                <div class="space-y-2">
                    <template x-for="(item, index) in navItems" :key="index">
                        <a :href="item.href"
                           class="block px-4 py-3 rounded-lg text-sm font-medium transition-all duration-300"
                           :class="activeSection === item.name.toLowerCase()
                                   ? 'gradient-bg text-white'
                                   : (isDark ? 'text-slate-300 hover:bg-slate-800' : 'text-slate-700 hover:bg-slate-100')"
                           @click="mobileMenu = false; scrollTo(item.href.replace('#', ''))">
                            <span x-text="item.name"></span>
                        </a>
                    </template>
                </div>
            </div>

            <!-- Data Management Panel -->
            <div x-show="showDataPanel" x-transition
                 class="mt-4 p-4 rounded-2xl glass-effect data-panel"
                 :class="showDataPanel ? 'expanded' : 'collapsed'">
                <div class="space-y-4">
                    <h3 class="font-bold text-lg gradient-text">Data Management</h3>

                    <div class="grid md:grid-cols-2 gap-4">
                        <!-- Import Data -->
                        <div class="space-y-3">
                            <h4 class="font-medium" :class="isDark ? 'text-slate-300' : 'text-slate-700'">Import Data</h4>
                            <div class="flex space-x-2">
                                <button @click="importSampleData"
                                        class="px-4 py-2 rounded-lg text-sm"
                                        :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                                    Load Sample
                                </button>
                                <button @click="importFromFile"
                                        class="px-4 py-2 rounded-lg text-sm gradient-bg text-white">
                                    <i class="fas fa-file-import mr-2"></i>
                                    Import JSON
                                </button>
                                <input type="file" id="jsonFileInput" @change="handleFileImport" accept=".json" class="hidden">
                            </div>
                        </div>

                        <!-- Export Data -->
                        <div class="space-y-3">
                            <h4 class="font-medium" :class="isDark ? 'text-slate-300' : 'text-slate-700'">Export Data</h4>
                            <div class="flex space-x-2">
                                <button @click="exportToJSON"
                                        class="px-4 py-2 rounded-lg text-sm"
                                        :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                                    <i class="fas fa-file-export mr-2"></i>
                                    Export JSON
                                </button>
                                <button @click="clearAllData"
                                        class="px-4 py-2 rounded-lg text-sm"
                                        :class="isDark ? 'bg-red-900/30 text-red-400 hover:bg-red-800/30' : 'bg-red-100 text-red-700 hover:bg-red-200'">
                                    <i class="fas fa-trash mr-2"></i>
                                    Clear All
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t"
                         :class="isDark ? 'border-slate-700' : 'border-slate-200'">
                        <div class="text-center">
                            <div class="text-lg font-bold gradient-text" x-text="skills.length"></div>
                            <div class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Skills</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold" :class="isDark ? 'text-white' : 'text-slate-900'"
                                 x-text="projects.length"></div>
                            <div class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Projects</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold" :class="isDark ? 'text-white' : 'text-slate-900'"
                                 x-text="totalProjectCount"></div>
                            <div class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Total Projects</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold" :class="isDark ? 'text-white' : 'text-slate-900'"
                                 x-text="averageSkillLevel + '%'"></div>
                            <div class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Avg. Skill Level</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen pt-24 pb-20 flex items-center relative">
        <!-- Background Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-purple-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left Content -->
                <div class="space-y-8">
                    <!-- Badge -->
                    <div class="inline-flex items-center space-x-3 px-4 py-2 rounded-full glass-effect">
                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium gradient-text">Available for Projects</span>
                    </div>

                    <!-- Main Headline -->
                    <div class="space-y-4">
                        <h1 class="text-5xl lg:text-6xl font-bold">
                            <span class="block" :class="isDark ? 'text-white' : 'text-slate-900'">Full Stack</span>
                            <span class="gradient-text">Developer</span>
                        </h1>

                        <p class="text-xl" :class="isDark ? 'text-slate-300' : 'text-slate-600'">
                            Building modern web applications with cutting-edge technologies.
                            Passionate about creating efficient, scalable solutions.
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
                                <div class="text-sm" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Years Experience</div>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-xl" :class="isDark ? 'bg-indigo-500/20' : 'bg-indigo-500/10'"
                                 class="flex items-center justify-center">
                                <i class="fas fa-project-diagram" :class="isDark ? 'text-indigo-400' : 'text-indigo-600'"></i>
                            </div>
                            <div>
                                <div class="text-2xl font-bold" :class="isDark ? 'text-white' : 'text-slate-900'"
                                     x-text="projects.length"></div>
                                <div class="text-sm" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Projects</div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-wrap gap-4 pt-8">
                        <button @click="scrollTo('projects')"
                                class="px-8 py-4 rounded-xl gradient-bg text-white font-medium flex items-center space-x-3 hover:scale-105 transition-transform duration-300">
                            <span>View Projects</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>

                        <button @click="scrollTo('contact')"
                                class="px-8 py-4 rounded-xl glass-effect font-medium flex items-center space-x-3"
                                :class="isDark ? 'text-slate-300 hover:bg-slate-800' : 'text-slate-700 hover:bg-slate-100'">
                            <i class="fas fa-envelope"></i>
                            <span>Contact Me</span>
                        </button>
                    </div>

                    <!-- Storage Indicator -->
                    <div class="pt-8">
                        <div class="flex items-center space-x-3 text-sm"
                             :class="isDark ? 'text-slate-400' : 'text-slate-600'">
                            <i class="fas fa-info-circle"></i>
                            <span>Data is saved in your browser's local storage</span>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Profile -->
                <div class="relative">
                    <!-- Main Profile Image -->
                    <div class="relative w-96 h-96 mx-auto">
                        <div class="absolute inset-0 rounded-full overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                 alt="Profile"
                                 class="w-full h-full object-cover">
                        </div>

                        <!-- Animated Rings -->
                        <div class="absolute inset-0 border-2 border-transparent border-t-indigo-500 rounded-full animate-spin"></div>
                    </div>

                    <!-- Experience Badge -->
                    <div class="absolute bottom-8 right-8">
                        <div class="px-4 py-2 rounded-full gradient-bg text-white text-sm font-bold flex items-center space-x-2 shadow-lg">
                            <i class="fas fa-bolt"></i>
                            <span x-text="`${totalExperienceYears}+ Years`"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-20 relative">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full glass-effect mb-6">
                    <i class="fas fa-cogs text-indigo-500"></i>
                    <span class="text-sm font-medium gradient-text">Expertise</span>
                </div>

                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Technical <span class="gradient-text">Skills</span>
                </h2>

                <p class="text-xl" :class="isDark ? 'text-slate-300' : 'text-slate-600'">
                    Mastering the tools and technologies that power modern web applications
                </p>
            </div>

            <!-- Skills Categories -->
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <template x-for="category in skillCategories" :key="category">
                    <button @click="activeSkillCategory = activeSkillCategory === category ? 'all' : category"
                            class="px-6 py-3 rounded-xl text-sm font-medium transition-all duration-300"
                            :class="activeSkillCategory === category
                                    ? 'gradient-bg text-white'
                                    : (isDark ? 'glass-effect text-slate-300 hover:bg-slate-800' : 'glass-effect text-slate-700 hover:bg-slate-100')">
                        <i :class="getCategoryIcon(category)" class="mr-2"></i>
                        <span x-text="category.charAt(0).toUpperCase() + category.slice(1)"></span>
                        <span class="ml-2 px-2 py-0.5 rounded-full text-xs"
                              :class="isDark ? 'bg-slate-700' : 'bg-slate-100'"
                              x-text="getSkillCountByCategory(category)"></span>
                    </button>
                </template>
            </div>

            <!-- Skills Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
                <template x-for="(skill, index) in filteredSkills" :key="skill.id">
                    <div class="stagger-item"
                         :style="`animation-delay: ${index * 0.1}s`">
                        <div class="h-full p-6 rounded-2xl card-hover"
                             :class="isDark ? 'bg-slate-800/50' : 'bg-white'">
                            <!-- Skill Header -->
                            <div class="flex items-start justify-between mb-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                                         :class="getSkillCategoryColor(skill.category)">
                                        <i :class="skill.icon" class="text-xl text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-lg" :class="isDark ? 'text-white' : 'text-slate-900'"
                                            x-text="skill.name"></h3>
                                        <div class="flex items-center space-x-2 mt-1">
                                            <div class="flex">
                                                <template x-for="i in 5" :key="i">
                                                    <i :class="i <= Math.ceil(skill.level / 20) ? 'fas fa-star text-yellow-500' : 'far fa-star text-slate-400'"
                                                       class="text-xs"></i>
                                                </template>
                                            </div>
                                            <span class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'"
                                                  x-text="getProficiencyLevel(skill.level)"></span>
                                        </div>
                                    </div>
                                </div>
                                <button @click="deleteSkill(skill.id)" class="text-slate-400 hover:text-red-500">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <!-- Skill Progress -->
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span :class="isDark ? 'text-slate-400' : 'text-slate-600'">Proficiency</span>
                                    <span class="font-bold gradient-text" x-text="skill.level + '%'"></span>
                                </div>

                                <div class="skill-bar">
                                    <div class="skill-progress" :style="`width: ${skill.level}%`"></div>
                                </div>
                            </div>

                            <!-- Skill Details -->
                            <div class="grid grid-cols-2 gap-4 mt-6 pt-6"
                                 :class="isDark ? 'border-t border-slate-700' : 'border-t border-slate-200'">
                                <div class="text-center">
                                    <div class="text-lg font-bold gradient-text" x-text="skill.years"></div>
                                    <div class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Years</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-lg font-bold" :class="isDark ? 'text-white' : 'text-slate-900'"
                                         x-text="skill.projects"></div>
                                    <div class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Projects</div>
                                </div>
                            </div>

                            <!-- Edit Button -->
                            <div class="mt-4">
                                <button @click="editSkill(skill)"
                                        class="w-full py-2 rounded-lg text-sm"
                                        :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit Skill
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Add Skill Button -->
            <div class="text-center">
                <button @click="openModal('addSkill')"
                        class="px-8 py-4 rounded-xl gradient-bg text-white font-medium flex items-center space-x-3 mx-auto hover:scale-105 transition-transform duration-300">
                    <i class="fas fa-plus"></i>
                    <span>Add New Skill</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-20 relative">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full glass-effect mb-6">
                    <i class="fas fa-briefcase text-indigo-500"></i>
                    <span class="text-sm font-medium gradient-text">Portfolio</span>
                </div>

                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Featured <span class="gradient-text">Projects</span>
                </h2>

                <p class="text-xl" :class="isDark ? 'text-slate-300' : 'text-slate-600'">
                    A showcase of my recent work and professional accomplishments
                </p>
            </div>

            <!-- Projects Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <template x-for="project in projects" :key="project.id">
                    <div class="rounded-2xl overflow-hidden card-hover"
                         :class="isDark ? 'bg-slate-800/50' : 'bg-white'">
                        <!-- Project Image -->
                        <div class="relative h-48 overflow-hidden">
                            <img :src="project.image"
                                 :alt="project.name"
                                 class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">

                            <!-- Project Type Badge -->
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 rounded-full text-xs font-medium glass-effect text-white"
                                      x-text="project.type.charAt(0).toUpperCase() + project.type.slice(1)"></span>
                            </div>
                        </div>

                        <!-- Project Content -->
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-bold" :class="isDark ? 'text-white' : 'text-slate-900'"
                                    x-text="project.name"></h3>
                                <div class="flex space-x-2">
                                    <button @click="deleteProject(project.id)" class="text-slate-400 hover:text-red-500">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>

                            <p class="text-sm mb-6 line-clamp-3"
                               :class="isDark ? 'text-slate-400' : 'text-slate-600'"
                               x-text="project.description"></p>

                            <!-- Technologies -->
                            <div class="flex flex-wrap gap-2 mb-6">
                                <template x-for="tech in project.technologies.slice(0, 3)" :key="tech">
                                    <span class="px-3 py-1 rounded-lg text-xs glass-effect"
                                          :class="isDark ? 'text-slate-300' : 'text-slate-700'"
                                          x-text="tech"></span>
                                </template>
                                <span x-show="project.technologies.length > 3"
                                      class="px-3 py-1 rounded-lg text-xs glass-effect"
                                      :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                    +<span x-text="project.technologies.length - 3"></span>
                                </span>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-between items-center pt-4"
                                 :class="isDark ? 'border-t border-slate-700' : 'border-t border-slate-200'">
                                <button @click="viewProject(project.id)"
                                        class="px-4 py-2 rounded-lg text-sm font-medium glass-effect"
                                        :class="isDark ? 'text-slate-300 hover:text-white' : 'text-slate-700 hover:text-slate-900'">
                                    View Details
                                </button>
                                <button @click="editProject(project)"
                                        class="px-4 py-2 rounded-lg text-sm"
                                        :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Add Project Button -->
            <div class="text-center mt-16">
                <button @click="openModal('addProject')"
                        class="px-8 py-4 rounded-xl gradient-bg text-white font-medium flex items-center space-x-3 mx-auto hover:scale-105 transition-transform duration-300">
                    <i class="fas fa-plus"></i>
                    <span>Add New Project</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 relative">
        <div class="container mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full glass-effect mb-6">
                    <i class="fas fa-envelope text-indigo-500"></i>
                    <span class="text-sm font-medium gradient-text">Get in Touch</span>
                </div>

                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Let's <span class="gradient-text">Connect</span>
                </h2>

                <p class="text-xl" :class="isDark ? 'text-slate-300' : 'text-slate-600'">
                    Have a project in mind? Let's discuss how we can work together
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 max-w-4xl mx-auto">
                <!-- Contact Information -->
                <div class="space-y-8">
                    <!-- Contact Card -->
                    <div class="p-8 rounded-2xl card-hover"
                         :class="isDark ? 'bg-slate-800/50' : 'bg-white'">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center">
                                <i class="fas fa-envelope-open-text text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg" :class="isDark ? 'text-white' : 'text-slate-900'">Email</h3>
                                <p class="text-sm" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Quick response</p>
                            </div>
                        </div>
                        <p class="text-lg font-medium gradient-text">hello@devport.com</p>
                    </div>

                    <!-- Phone Card -->
                    <div class="p-8 rounded-2xl card-hover"
                         :class="isDark ? 'bg-slate-800/50' : 'bg-white'">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                                 :class="isDark ? 'bg-indigo-500/20' : 'bg-indigo-500/10'">
                                <i class="fas fa-phone" :class="isDark ? 'text-indigo-400' : 'text-indigo-600'"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg" :class="isDark ? 'text-white' : 'text-slate-900'">Phone</h3>
                                <p class="text-sm" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Available</p>
                            </div>
                        </div>
                        <p class="text-lg font-medium" :class="isDark ? 'text-white' : 'text-slate-900'">+62 812 3456 7890</p>
                    </div>

                    <!-- Social Links -->
                    <div class="pt-8">
                        <h4 class="font-bold text-lg mb-6" :class="isDark ? 'text-white' : 'text-slate-900'">Connect</h4>
                        <div class="flex space-x-4">
                            <template x-for="social in socialLinks" :key="social.name">
                                <a :href="social.url" target="_blank"
                                   class="w-12 h-12 rounded-xl glass-effect flex items-center justify-center hover:scale-110 transition-transform duration-300"
                                   :class="isDark ? 'text-slate-300 hover:text-white' : 'text-slate-700 hover:text-slate-900'">
                                    <i :class="social.icon" class="text-lg"></i>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <div class="p-8 rounded-2xl card-hover"
                         :class="isDark ? 'bg-slate-800/50' : 'bg-white'">
                        <form @submit.prevent="submitContact" class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium mb-3"
                                       :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                    Your Name
                                </label>
                                <input type="text" x-model="contactForm.name" required
                                       class="w-full px-4 py-3 rounded-xl"
                                       :class="isDark ? 'bg-slate-800 border-slate-700 text-white' : 'bg-white border-slate-300 text-slate-900'"
                                       placeholder="John Doe">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-3"
                                       :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                    Email Address
                                </label>
                                <input type="email" x-model="contactForm.email" required
                                       class="w-full px-4 py-3 rounded-xl"
                                       :class="isDark ? 'bg-slate-800 border-slate-700 text-white' : 'bg-white border-slate-300 text-slate-900'"
                                       placeholder="john@example.com">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-3"
                                       :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                    Message
                                </label>
                                <textarea rows="6" x-model="contactForm.message" required
                                          class="w-full px-4 py-3 rounded-xl resize-none"
                                          :class="isDark ? 'bg-slate-800 border-slate-700 text-white' : 'bg-white border-slate-300 text-slate-900'"
                                          placeholder="Tell me about your project..."></textarea>
                            </div>

                            <button type="submit"
                                    class="w-full py-4 rounded-xl gradient-bg text-white font-medium hover:scale-105 transition-transform duration-300">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12" :class="isDark ? 'bg-slate-900' : 'bg-slate-50'">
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
                            <p class="text-xs" :class="isDark ? 'text-slate-400' : 'text-slate-600'">Full Stack Developer</p>
                        </div>
                    </div>

                    <p class="text-sm" :class="isDark ? 'text-slate-400' : 'text-slate-600'">
                        © <span x-text="portfolioYear"></span> All rights reserved
                    </p>

                    <p class="text-xs mt-2" :class="isDark ? 'text-slate-500' : 'text-slate-500'">
                        Experience: Since 2023 (<span x-text="totalExperienceYears"></span> years)
                    </p>

                    <p class="text-xs mt-1" :class="isDark ? 'text-slate-500' : 'text-slate-500'">
                        Data stored locally in your browser
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="flex space-x-6">
                    <a href="#skills" class="text-sm transition-colors"
                       :class="isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900'">
                        Skills
                    </a>
                    <a href="#projects" class="text-sm transition-colors"
                       :class="isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900'">
                        Projects
                    </a>
                    <a href="#contact" class="text-sm transition-colors"
                       :class="isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900'">
                        Contact
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- MODALS -->
    <!-- Project Detail Modal -->
    <div x-show="modals.projectDetail" x-transition.opacity
         x-on:keydown.escape.window="closeModal('projectDetail')"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         :class="isDark ? 'bg-black/80' : 'bg-black/60'">
        <div class="w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-2xl"
             :class="isDark ? 'bg-slate-800' : 'bg-white'">
            <div class="p-8">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-3xl font-bold" :class="isDark ? 'text-white' : 'text-slate-900'"
                            x-text="selectedProject ? selectedProject.name : ''"></h3>
                        <div class="flex items-center space-x-4 mt-2">
                            <span class="px-4 py-2 rounded-full text-sm font-medium gradient-bg text-white capitalize"
                                  x-text="selectedProject ? selectedProject.type : ''"></span>
                        </div>
                    </div>
                    <button @click="closeModal('projectDetail')"
                            class="w-12 h-12 rounded-xl flex items-center justify-center"
                            :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Project Content -->
                <div x-show="selectedProject" class="space-y-8">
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
                                <h4 class="text-xl font-bold mb-4" :class="isDark ? 'text-white' : 'text-slate-900'">
                                    Project Overview
                                </h4>
                                <p class="" :class="isDark ? 'text-slate-300' : 'text-slate-600'"
                                   x-text="selectedProject.description"></p>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-8">
                            <!-- Technologies -->
                            <div>
                                <h4 class="text-xl font-bold mb-4" :class="isDark ? 'text-white' : 'text-slate-900'">
                                    Technologies
                                </h4>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="tech in selectedProject.technologies" :key="tech">
                                        <span class="px-4 py-2 rounded-lg text-sm"
                                              :class="isDark ? 'bg-slate-700 text-slate-300' : 'bg-slate-100 text-slate-700'"
                                              x-text="tech"></span>
                                    </template>
                                </div>
                            </div>

                            <!-- Project Links -->
                            <div>
                                <h4 class="text-xl font-bold mb-4" :class="isDark ? 'text-white' : 'text-slate-900'">
                                    Project Links
                                </h4>
                                <div class="space-y-3">
                                    <a :href="selectedProject.demoUrl" x-show="selectedProject.demoUrl" target="_blank"
                                       class="flex items-center justify-between p-4 rounded-xl hover:scale-105 transition-transform duration-300"
                                       :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                                                 :class="isDark ? 'bg-blue-500/20' : 'bg-blue-500/10'">
                                                <i class="fas fa-external-link-alt text-blue-500"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium">Live Demo</p>
                                            </div>
                                        </div>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>

                                    <a :href="selectedProject.sourceUrl" x-show="selectedProject.sourceUrl" target="_blank"
                                       class="flex items-center justify-between p-4 rounded-xl hover:scale-105 transition-transform duration-300"
                                       :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                                                 :class="isDark ? 'bg-slate-600' : 'bg-slate-200'">
                                                <i class="fab fa-github" :class="isDark ? 'text-slate-300' : 'text-slate-700'"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium">Source Code</p>
                                            </div>
                                        </div>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Skill Modal -->
    <div x-show="modals.addSkill" x-transition.opacity
         x-on:keydown.escape.window="closeModal('addSkill')"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         :class="isDark ? 'bg-black/80' : 'bg-black/60'">
        <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl"
             :class="isDark ? 'bg-slate-800' : 'bg-white'">
            <div class="p-8">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-bold" :class="isDark ? 'text-white' : 'text-slate-900'">
                            <span x-text="editingSkill ? 'Edit Skill' : 'Add New Skill'"></span>
                        </h3>
                        <p class="mt-1" :class="isDark ? 'text-slate-400' : 'text-slate-600'">
                            <span x-text="editingSkill ? 'Update your skill details' : 'Expand your technical expertise'"></span>
                        </p>
                    </div>
                    <button @click="closeModal('addSkill')"
                            class="w-12 h-12 rounded-xl flex items-center justify-center"
                            :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Skill Form -->
                <form @submit.prevent="editingSkill ? updateSkill() : addNewSkill()" class="space-y-6">
                    <!-- Skill Name & Category -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-3"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Skill Name
                            </label>
                            <input type="text" x-model="newSkill.name" required
                                   class="w-full px-4 py-3 rounded-xl"
                                   :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'"
                                   placeholder="e.g., React, Laravel, Docker">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-3"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Category
                            </label>
                            <select x-model="newSkill.category" required
                                    class="w-full px-4 py-3 rounded-xl"
                                    :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'">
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
                            <label class="text-sm font-medium"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Proficiency Level
                            </label>
                            <span class="text-lg font-bold gradient-text" x-text="newSkill.level + '%'"></span>
                        </div>

                        <input type="range" x-model="newSkill.level" min="0" max="100" step="5"
                               class="w-full h-2 rounded-lg appearance-none cursor-pointer"
                               :class="isDark ? 'bg-slate-700' : 'bg-slate-300'">

                        <div class="flex justify-between text-xs mt-2"
                             :class="isDark ? 'text-slate-500' : 'text-slate-500'">
                            <span>Beginner</span>
                            <span>Intermediate</span>
                            <span>Advanced</span>
                            <span>Expert</span>
                        </div>
                    </div>

                    <!-- Experience & Projects -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-3"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Years Experience
                            </label>
                            <input type="number" x-model="newSkill.years" min="0" max="50" step="0.5"
                                   class="w-full px-4 py-3 rounded-xl"
                                   :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-3"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Projects Used In
                            </label>
                            <input type="number" x-model="newSkill.projects" min="0" max="100"
                                   class="w-full px-4 py-3 rounded-xl"
                                   :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'">
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 pt-8"
                         :class="isDark ? 'border-t border-slate-700' : 'border-t border-slate-200'">
                        <button type="button" @click="closeModal('addSkill')"
                                class="px-6 py-3 rounded-xl"
                                :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-8 py-3 rounded-xl gradient-bg text-white hover:scale-105 transition-transform duration-300">
                            <span x-text="editingSkill ? 'Update Skill' : 'Add Skill'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add/Edit Project Modal -->
    <div x-show="modals.addProject" x-transition.opacity
         x-on:keydown.escape.window="closeModal('addProject')"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         :class="isDark ? 'bg-black/80' : 'bg-black/60'">
        <div class="w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-2xl"
             :class="isDark ? 'bg-slate-800' : 'bg-white'">
            <div class="p-8">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-bold" :class="isDark ? 'text-white' : 'text-slate-900'">
                            <span x-text="editingProject ? 'Edit Project' : 'Add New Project'"></span>
                        </h3>
                        <p class="mt-1" :class="isDark ? 'text-slate-400' : 'text-slate-600'">
                            <span x-text="editingProject ? 'Update project details' : 'Showcase your work'"></span>
                        </p>
                    </div>
                    <button @click="closeModal('addProject')"
                            class="w-12 h-12 rounded-xl flex items-center justify-center"
                            :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Project Form -->
                <form @submit.prevent="editingProject ? updateProject() : addNewProject()" class="space-y-6">
                    <!-- Project Info -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-3"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Project Name
                            </label>
                            <input type="text" x-model="newProject.name" required
                                   class="w-full px-4 py-3 rounded-xl"
                                   :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-3"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Project Type
                            </label>
                            <select x-model="newProject.type"
                                    class="w-full px-4 py-3 rounded-xl"
                                    :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'">
                                <option value="web">Web Application</option>
                                <option value="mobile">Mobile App</option>
                                <option value="api">API</option>
                                <option value="desktop">Desktop</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium mb-3"
                               :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                            Description
                        </label>
                        <textarea x-model="newProject.description" rows="4" required
                                  class="w-full px-4 py-3 rounded-xl resize-none"
                                  :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'"
                                  placeholder="Describe your project..."></textarea>
                    </div>

                    <!-- Technologies -->
                    <div>
                        <label class="block text-sm font-medium mb-3"
                               :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                            Technologies Used
                        </label>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <template x-for="tech in defaultTechnologies" :key="tech">
                                <button type="button" @click="toggleTechSelection(tech)"
                                        :class="{'gradient-bg text-white': newProject.technologies.includes(tech)}"
                                        class="px-3 py-1 rounded-lg text-sm transition-all duration-300"
                                        :class="!newProject.technologies.includes(tech)
                                                ? (isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200')
                                                : ''">
                                    <span x-text="tech"></span>
                                </button>
                            </template>
                        </div>

                        <!-- Custom Technology Input -->
                        <div class="flex gap-2">
                            <input type="text" x-model="customTech"
                                   placeholder="Add custom technology"
                                   class="flex-1 px-4 py-2 rounded-lg"
                                   :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'">
                            <button type="button" @click="addCustomTech"
                                    class="px-4 py-2 rounded-lg"
                                    :class="isDark ? 'bg-slate-600 text-slate-300 hover:bg-slate-500' : 'bg-slate-200 text-slate-700 hover:bg-slate-300'">
                                Add
                            </button>
                        </div>
                    </div>

                    <!-- Project Links -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-3"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Live Demo URL
                            </label>
                            <input type="url" x-model="newProject.demoUrl"
                                   class="w-full px-4 py-3 rounded-xl"
                                   :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'"
                                   placeholder="https://">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-3"
                                   :class="isDark ? 'text-slate-300' : 'text-slate-700'">
                                Source Code URL
                            </label>
                            <input type="url" x-model="newProject.sourceUrl"
                                   class="w-full px-4 py-3 rounded-xl"
                                   :class="isDark ? 'bg-slate-700 border-slate-600 text-white' : 'bg-white border-slate-300 text-slate-900'"
                                   placeholder="https://github.com/">
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 pt-8"
                         :class="isDark ? 'border-t border-slate-700' : 'border-t border-slate-200'">
                        <button type="button" @click="closeModal('addProject')"
                                class="px-6 py-3 rounded-xl"
                                :class="isDark ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-8 py-3 rounded-xl gradient-bg text-white hover:scale-105 transition-transform duration-300">
                            <span x-text="editingProject ? 'Update Project' : 'Add Project'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div x-show="showToast" x-transition.opacity
         class="fixed bottom-8 right-8 z-50 max-w-sm">
        <div class="p-4 rounded-2xl shadow-lg"
             :class="toastType === 'success'
                     ? (isDark ? 'bg-green-900/90 text-white' : 'bg-green-100 text-green-800')
                     : (isDark ? 'bg-red-900/90 text-white' : 'bg-red-100 text-red-800')">
            <div class="flex items-center space-x-3">
                <i :class="toastType === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"
                   class="text-lg"></i>
                <div class="flex-1">
                    <p class="font-medium" x-text="toastMessage"></p>
                </div>
                <button @click="showToast = false"
                        class="w-6 h-6 rounded-full flex items-center justify-center hover:opacity-70">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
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
                showDataPanel: false,
                customTech: '',
                activeSkillCategory: 'all',
                selectedProject: null,
                editingSkill: null,
                editingProject: null,

                // Data
                navItems: [
                    { name: 'Home', href: '#home' },
                    { name: 'Skills', href: '#skills' },
                    { name: 'Projects', href: '#projects' },
                    { name: 'Contact', href: '#contact' }
                ],

                skills: [],
                projects: [],
                portfolioYear: new Date().getFullYear(),

                skillCategories: ['frontend', 'backend', 'database', 'tools', 'design'],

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
                    message: ''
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

                get totalItems() {
                    return this.skills.length + this.projects.length;
                },

                // Modals
                modals: {
                    projectDetail: false,
                    addProject: false,
                    addSkill: false
                },

                // Methods
                init() {
                    // Load from localStorage
                    this.loadFromStorage();

                    // Setup event listeners
                    this.setupEventListeners();

                    // Set theme
                    const savedTheme = localStorage.getItem('theme');
                    this.isDark = savedTheme ? savedTheme === 'dark' : true;

                    // Simulate loading
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 1500);
                },

                loadFromStorage() {
                    try {
                        const savedSkills = localStorage.getItem('portfolioSkills');
                        const savedProjects = localStorage.getItem('portfolioProjects');
                        const savedYear = localStorage.getItem('portfolioYear');

                        if (savedSkills) {
                            this.skills = JSON.parse(savedSkills);
                        } else {
                            this.loadSampleSkills();
                        }

                        if (savedProjects) {
                            this.projects = JSON.parse(savedProjects);
                        } else {
                            this.loadSampleProjects();
                        }

                        if (savedYear) this.portfolioYear = parseInt(savedYear);
                    } catch (e) {
                        console.log('Error loading from storage:', e);
                        this.loadSampleData();
                    }
                },

                loadSampleData() {
                    this.loadSampleSkills();
                    this.loadSampleProjects();
                },

                loadSampleSkills() {
                    const currentYear = new Date().getFullYear();
                    const baseExperience = currentYear - 2023;

                    this.skills = [
                        { id: 1, name: 'React', category: 'frontend', level: 95, years: baseExperience, projects: 15, icon: 'fab fa-react' },
                        { id: 2, name: 'Vue.js', category: 'frontend', level: 90, years: baseExperience, projects: 12, icon: 'fab fa-vuejs' },
                        { id: 3, name: 'JavaScript', category: 'frontend', level: 98, years: baseExperience, projects: 25, icon: 'fab fa-js' },
                        { id: 4, name: 'TypeScript', category: 'frontend', level: 85, years: baseExperience - 1, projects: 10, icon: 'fas fa-code' },
                        { id: 5, name: 'Laravel', category: 'backend', level: 92, years: baseExperience, projects: 18, icon: 'fab fa-laravel' },
                        { id: 6, name: 'Node.js', category: 'backend', level: 88, years: baseExperience, projects: 14, icon: 'fab fa-node-js' },
                        { id: 7, name: 'PHP', category: 'backend', level: 90, years: baseExperience, projects: 16, icon: 'fab fa-php' },
                        { id: 8, name: 'MySQL', category: 'database', level: 85, years: baseExperience, projects: 12, icon: 'fas fa-database' },
                        { id: 9, name: 'MongoDB', category: 'database', level: 78, years: baseExperience - 1, projects: 9, icon: 'fas fa-leaf' },
                        { id: 10, name: 'Docker', category: 'tools', level: 82, years: baseExperience - 1, projects: 11, icon: 'fab fa-docker' },
                        { id: 11, name: 'Git', category: 'tools', level: 95, years: baseExperience, projects: 22, icon: 'fab fa-git-alt' },
                        { id: 12, name: 'Tailwind CSS', category: 'frontend', level: 96, years: baseExperience - 1, projects: 14, icon: 'fas fa-palette' }
                    ];
                },

                loadSampleProjects() {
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
                        }
                    ];
                },

                saveToStorage() {
                    try {
                        localStorage.setItem('portfolioSkills', JSON.stringify(this.skills));
                        localStorage.setItem('portfolioProjects', JSON.stringify(this.projects));
                        localStorage.setItem('portfolioYear', this.portfolioYear);
                        localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                    } catch (e) {
                        console.log('Error saving to storage:', e);
                        this.showToastMessage('Failed to save data to browser storage', 'error');
                    }
                },

                setupEventListeners() {
                    // Scroll progress
                    window.addEventListener('scroll', () => {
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
                    this.saveToStorage();
                },

                toggleDataPanel() {
                    this.showDataPanel = !this.showDataPanel;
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

                getSkillCountByCategory(category) {
                    return this.skills.filter(skill => skill.category === category).length;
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

                editSkill(skill) {
                    this.editingSkill = skill;
                    this.newSkill = {
                        name: skill.name,
                        category: skill.category,
                        level: skill.level,
                        years: skill.years,
                        projects: skill.projects,
                        icon: skill.icon
                    };
                    this.openModal('addSkill');
                },

                updateSkill() {
                    if (!this.newSkill.name.trim()) {
                        this.showToastMessage('Please enter skill name', 'error');
                        return;
                    }

                    const index = this.skills.findIndex(s => s.id === this.editingSkill.id);
                    if (index !== -1) {
                        this.skills[index] = {
                            ...this.editingSkill,
                            name: this.newSkill.name.trim(),
                            category: this.newSkill.category,
                            level: parseInt(this.newSkill.level),
                            years: parseFloat(this.newSkill.years) || this.totalExperienceYears,
                            projects: parseInt(this.newSkill.projects) || 0,
                            icon: this.getCategoryIcon(this.newSkill.category)
                        };

                        this.saveToStorage();
                        this.showToastMessage('Skill updated successfully!', 'success');
                        this.resetNewSkillForm();
                        this.editingSkill = null;
                        this.closeModal('addSkill');
                    }
                },

                deleteSkill(skillId) {
                    if (confirm('Are you sure you want to delete this skill?')) {
                        this.skills = this.skills.filter(s => s.id !== skillId);
                        this.saveToStorage();
                        this.showToastMessage('Skill deleted successfully!', 'success');
                    }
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
                    this.editingSkill = null;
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
                        image: 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        demoUrl: this.newProject.demoUrl.trim(),
                        sourceUrl: this.newProject.sourceUrl.trim()
                    };

                    this.projects.push(newProject);
                    this.saveToStorage();
                    this.showToastMessage('Project added successfully!', 'success');
                    this.resetNewProjectForm();
                    this.closeModal('addProject');
                },

                editProject(project) {
                    this.editingProject = project;
                    this.newProject = {
                        name: project.name,
                        description: project.description,
                        type: project.type,
                        technologies: [...project.technologies],
                        image: project.image,
                        demoUrl: project.demoUrl,
                        sourceUrl: project.sourceUrl
                    };
                    this.openModal('addProject');
                },

                updateProject() {
                    if (!this.newProject.name.trim() || !this.newProject.description.trim()) {
                        this.showToastMessage('Please fill in all required fields', 'error');
                        return;
                    }

                    const index = this.projects.findIndex(p => p.id === this.editingProject.id);
                    if (index !== -1) {
                        this.projects[index] = {
                            ...this.editingProject,
                            name: this.newProject.name.trim(),
                            description: this.newProject.description.trim(),
                            type: this.newProject.type,
                            technologies: [...this.newProject.technologies],
                            demoUrl: this.newProject.demoUrl.trim(),
                            sourceUrl: this.newProject.sourceUrl.trim()
                        };

                        this.saveToStorage();
                        this.showToastMessage('Project updated successfully!', 'success');
                        this.resetNewProjectForm();
                        this.editingProject = null;
                        this.closeModal('addProject');
                    }
                },

                deleteProject(projectId) {
                    if (confirm('Are you sure you want to delete this project?')) {
                        this.projects = this.projects.filter(p => p.id !== projectId);
                        this.saveToStorage();
                        this.showToastMessage('Project deleted successfully!', 'success');
                    }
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
                    this.editingProject = null;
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
                submitContact() {
                    if (!this.contactForm.name.trim() || !this.contactForm.email.trim() || !this.contactForm.message.trim()) {
                        this.showToastMessage('Please fill in all fields', 'error');
                        return;
                    }

                    // Validate email
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(this.contactForm.email)) {
                        this.showToastMessage('Please enter a valid email address', 'error');
                        return;
                    }

                    // Simulate sending message
                    this.showToastMessage('Message sent successfully! (Simulated - check browser console)', 'success');

                    // Log to console
                    console.log('Contact Form Submission:', this.contactForm);

                    // Reset form
                    this.contactForm = {
                        name: '',
                        email: '',
                        message: ''
                    };
                },

                // Data Management Methods
                importSampleData() {
                    if (confirm('This will replace your current data with sample data. Continue?')) {
                        this.loadSampleData();
                        this.saveToStorage();
                        this.showToastMessage('Sample data loaded successfully!', 'success');
                        this.showDataPanel = false;
                    }
                },

                importFromFile() {
                    document.getElementById('jsonFileInput').click();
                },

                handleFileImport(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        try {
                            const data = JSON.parse(e.target.result);

                            if (data.skills && data.projects) {
                                this.skills = data.skills;
                                this.projects = data.projects;
                                this.saveToStorage();
                                this.showToastMessage('Data imported successfully!', 'success');
                            } else {
                                this.showToastMessage('Invalid data format', 'error');
                            }
                        } catch (error) {
                            this.showToastMessage('Error parsing JSON file', 'error');
                        }
                    };
                    reader.readAsText(file);

                    // Reset input
                    event.target.value = '';
                },

                exportToJSON() {
                    const data = {
                        skills: this.skills,
                        projects: this.projects,
                        exportedAt: new Date().toISOString()
                    };

                    const dataStr = JSON.stringify(data, null, 2);
                    const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);

                    const exportFileDefaultName = `portfolio-backup-${new Date().toISOString().split('T')[0]}.json`;

                    const linkElement = document.createElement('a');
                    linkElement.setAttribute('href', dataUri);
                    linkElement.setAttribute('download', exportFileDefaultName);
                    linkElement.click();

                    this.showToastMessage('Data exported successfully!', 'success');
                },

                clearAllData() {
                    if (confirm('This will delete ALL your skills and projects. This action cannot be undone. Continue?')) {
                        this.skills = [];
                        this.projects = [];
                        this.saveToStorage();
                        this.showToastMessage('All data cleared successfully!', 'success');
                        this.showDataPanel = false;
                    }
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

                    // Reset forms when closing
                    if (modalName === 'addSkill') {
                        this.resetNewSkillForm();
                    } else if (modalName === 'addProject') {
                        this.resetNewProjectForm();
                    }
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
                    }, 3000);
                }
            }
        }
    </script>
</body>
</html>
