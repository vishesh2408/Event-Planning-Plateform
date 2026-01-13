<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', config('app.name', 'Laravel')); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Vite assets -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script>
        // Apply persisted theme preference early
        try {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {
            // ignore (private mode)
        }
    </script>
</head>
<body class="bg-gray-900 text-gray-200 transition-colors duration-500 font-sans antialiased">
    <!-- Mobile overlay shown when sidebar is open on small screens -->
    <div id="sidebarOverlay" class="hidden fixed inset-0 bg-black/40 z-30 md:hidden"></div>

    <div class="min-h-screen flex flex-col md:flex-row">

        

        <aside id="sidebar" class="fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 z-40 bg-[#1a2332] text-gray-200 shadow-lg transition-transform duration-300 ease-in-out overflow-y-auto rounded-r-2xl sidebar-width flex flex-col">
            <div class="logo hidden md:flex items-center sidebar-logo p-4 border-b border-gray-700">
                <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-500 to-sky-500 mr-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1 class="text-xl font-bold tracking-wide">EVENTLY</h1>
            </div>
            <nav class="mt-4 space-y-1 px-4">
                <?php if(auth()->user()->role === 'guest'): ?>
                    
                    <a href="<?php echo e(route('guest.events')); ?>" class="sidebar-item <?php echo e(request()->routeIs('guest.events') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-calendar-event icon-lg"></i>
                        <span class="ml-1">Event Info</span>
                    </a>
                    <a href="<?php echo e(route('guest.rsvp')); ?>" class="sidebar-item <?php echo e(request()->routeIs('guest.rsvp') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-check2-square icon-lg"></i>
                        <span class="ml-1">RSVP</span>
                    </a>
                    <a href="<?php echo e(route('guest.seating')); ?>" class="sidebar-item <?php echo e(request()->routeIs('guest.seating') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-layout-wtf icon-lg"></i>
                        <span class="ml-1">My Seat</span>
                    </a>
                    <a href="<?php echo e(route('guest.notifications')); ?>" class="sidebar-item <?php echo e(request()->routeIs('guest.notifications') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-bell icon-lg"></i>
                        <span class="ml-1">Notifications</span>
                    </a>
                    
                <?php elseif(auth()->user()->role === 'vendor'): ?>
                    
                    <a href="<?php echo e(route('vendor.events')); ?>" class="sidebar-item <?php echo e(request()->routeIs('vendor.events') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-briefcase icon-lg"></i>
                        <span class="ml-1">My Events</span>
                    </a>
                    <a href="<?php echo e(route('vendor.tasks')); ?>" class="sidebar-item <?php echo e(request()->routeIs('vendor.tasks') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-list-check icon-lg"></i>
                        <span class="ml-1">Tasks</span>
                    </a>
                    <a href="<?php echo e(route('vendor.uploads')); ?>" class="sidebar-item <?php echo e(request()->routeIs('vendor.uploads') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-upload icon-lg"></i>
                        <span class="ml-1">Upload Files</span>
                    </a>
                    <a href="<?php echo e(route('vendor.ratings')); ?>" class="sidebar-item <?php echo e(request()->routeIs('vendor.ratings') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-star icon-lg"></i>
                        <span class="ml-1">Ratings</span>
                    </a>
                    <a href="<?php echo e(route('vendor.messages')); ?>" class="sidebar-item <?php echo e(request()->routeIs('vendor.messages') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-chat-dots icon-lg"></i>
                        <span class="ml-1">Messages</span>
                    </a>
                    
                <?php elseif(auth()->user()->role === 'admin'): ?>
                    
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.dashboard') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-speedometer2 icon-lg"></i>
                        <span class="ml-1">Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('admin.users')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.users') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-people icon-lg"></i>
                        <span class="ml-1">Users</span>
                    </a>
                    <a href="<?php echo e(route('admin.planners')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.planners') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-person-badge icon-lg"></i>
                        <span class="ml-1">Planners</span>
                    </a>
                    <a href="<?php echo e(route('admin.guests')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.guests') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-person icon-lg"></i>
                        <span class="ml-1">Guests</span>
                    </a>
                    <a href="<?php echo e(route('admin.vendors.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.vendors.*') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-building icon-lg"></i>
                        <span class="ml-1">Vendors</span>
                    </a>
                    <a href="<?php echo e(route('admin.events')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.events') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-calendar-event icon-lg"></i>
                        <span class="ml-1">Events</span>
                    </a>
                    <a href="<?php echo e(route('admin.reports')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.reports') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-bar-chart icon-lg"></i>
                        <span class="ml-1">Reports</span>
                    </a>
                    <a href="<?php echo e(route('admin.activity-logs')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.activity-logs') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-clock-history icon-lg"></i>
                        <span class="ml-1">Logs</span>
                    </a>
                    <a href="<?php echo e(route('admin.settings.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.settings.*') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-gear icon-lg"></i>
                        <span class="ml-1">Settings</span>
                    </a>
                    
                <?php else: ?>
                    
                    <a href="<?php echo e(route('planner.dashboard')); ?>" class="sidebar-item <?php echo e(request()->routeIs('planner.dashboard') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-speedometer2 icon-lg"></i>
                        <span class="ml-1">Dashboard</span>
                    </a>
                    
                    <div class="relative nav-flyout" data-dropdown>
                        <button type="button" class="w-full flex items-center justify-between py-2.5 px-2 rounded-lg hover:bg-gray-800 text-gray-200" data-dropdown-toggle>
                            <span class="flex items-center">
                                <i class="bi bi-calendar-event icon-lg"></i>
                                <span class="ml-1">Events</span>
                            </span>
                            <i class="bi bi-chevron-right text-gray-500 transition-transform" data-dropdown-chevron></i>
                        </button>
                        <div class="nav-flyout-panel hidden" data-dropdown-panel>
                            <a href="<?php echo e(route('events.index')); ?>" class="nav-flyout-link <?php echo e(request()->routeIs('events.index') ? 'bg-gray-800 text-white' : ''); ?>">All Events</a>
                            <a href="<?php echo e(route('events.create')); ?>" class="nav-flyout-link <?php echo e(request()->routeIs('events.create') ? 'bg-gray-800 text-white' : ''); ?>">Create Event</a>
                            <a href="<?php echo e(route('calendar')); ?>" class="nav-flyout-link <?php echo e(request()->routeIs('calendar') ? 'bg-gray-800 text-white' : ''); ?>">Calendar</a>
                        </div>
                    </div>

                    <div class="relative nav-flyout" data-dropdown>
                        <button type="button" class="w-full flex items-center justify-between py-2.5 px-2 rounded-lg hover:bg-gray-800 text-gray-200" data-dropdown-toggle>
                            <span class="flex items-center">
                                <i class="bi bi-people icon-lg"></i>
                                <span class="ml-1">Guests</span>
                            </span>
                            <i class="bi bi-chevron-right text-gray-500 transition-transform" data-dropdown-chevron></i>
                        </button>
                        <div class="nav-flyout-panel hidden" data-dropdown-panel>
                            <a href="<?php echo e(route('guests.index')); ?>" class="nav-flyout-link <?php echo e(request()->routeIs('guests.*') ? 'bg-gray-800 text-white' : ''); ?>">All Guests</a>
                            <a href="<?php echo e(route('guests.create')); ?>" class="nav-flyout-link">Add Guest</a>
                        </div>
                    </div>

                    <div class="relative nav-flyout" data-dropdown>
                        <button type="button" class="w-full flex items-center justify-between py-2.5 px-2 rounded-lg hover:bg-gray-800 text-gray-200" data-dropdown-toggle>
                            <span class="flex items-center">
                                <i class="bi bi-people-fill icon-lg"></i>
                                <span class="ml-1">Vendors</span>
                            </span>
                            <i class="bi bi-chevron-right text-gray-500 transition-transform" data-dropdown-chevron></i>
                        </button>
                        <div class="nav-flyout-panel hidden" data-dropdown-panel>
                            <a href="<?php echo e(route('vendors.index')); ?>" class="nav-flyout-link <?php echo e(request()->routeIs('vendors.*') ? 'bg-gray-800 text-white' : ''); ?>">All Vendors</a>
                            <a href="<?php echo e(route('vendors.create')); ?>" class="nav-flyout-link">Add Vendor</a>
                        </div>
                    </div>

                    <a href="<?php echo e(route('planner.budgets')); ?>" class="sidebar-item <?php echo e(request()->routeIs('planner.budgets') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-currency-dollar icon-lg"></i>
                        <span class="ml-1">Budget</span>
                    </a>

                    <a href="<?php echo e(route('planner.seating')); ?>" class="sidebar-item <?php echo e(request()->routeIs('planner.seating') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-layout-wtf icon-lg"></i>
                        <span class="ml-1">Seating</span>
                    </a>

                    <a href="<?php echo e(route('planner.timelines')); ?>" class="sidebar-item <?php echo e(request()->routeIs('planner.timelines') ? 'sidebar-item-active' : ''); ?>">
                        <i class="bi bi-clock-history icon-lg"></i>
                        <span class="ml-1">Timeline</span>
                    </a>

                    <div class="relative nav-flyout" data-dropdown>
                        <button type="button" class="w-full flex items-center justify-between py-2.5 px-2 rounded-lg hover:bg-gray-800 text-gray-200" data-dropdown-toggle>
                            <span class="flex items-center">
                                <i class="bi bi-chat-dots icon-lg"></i>
                                <span class="ml-1">Messages</span>
                            </span>
                            <i class="bi bi-chevron-right text-gray-500 transition-transform" data-dropdown-chevron></i>
                        </button>
                        <div class="nav-flyout-panel hidden" data-dropdown-panel>
                            <a href="<?php echo e(route('messages.index')); ?>" class="nav-flyout-link">Inbox</a>
                            <a href="<?php echo e(route('messages.create')); ?>" class="nav-flyout-link">Compose</a>
                        </div>
                    </div>
                <?php endif; ?>

            </nav>
        </aside>

        <div class="flex-1 content-area ml-0 md:ml-[18rem] app-content-scroll no-scrollbar">

                <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between md:gap-6 p-4 sticky top-0 z-30 bg-[#1a2332] border-b border-gray-800 shadow-lg">
                    <div class="flex items-start md:items-center gap-4 flex-1 min-w-0">
                        <!-- Sidebar toggle (mobile) -->
                        <button id="toggleSidebar" aria-expanded="false" aria-label="Toggle sidebar menu" class="md:hidden inline-flex items-center justify-center p-2 rounded-lg bg-gray-700 hover:bg-gray-600 transition-colors">
                            <i class="bi bi-list text-2xl text-gray-200"></i>
                        </button>

                        <div class="flex-1 min-w-0">
                            <?php echo $__env->yieldContent('header'); ?>
                        </div>
                    </div>

                    <div class="w-full md:w-auto md:min-w-[320px] lg:min-w-[360px] relative">
                        <label for="global-search" class="sr-only">Search</label>
                        <input
                            id="global-search"
                            name="search"
                            type="search"
                            placeholder="Search anything..."
                            autocomplete="off"
                            class="w-full bg-gray-900/40 border border-gray-700 placeholder-gray-400 text-gray-100 rounded-full px-5 py-2.5 focus-visible:border-emerald-400 focus-visible:ring-2 focus-visible:ring-emerald-400 focus-visible:ring-offset-2 focus-visible:ring-offset-gray-900 transition"
                        />
                        <!-- Search Results Dropdown -->
                        <div id="search-results" class="hidden absolute top-full left-0 right-0 mt-2 bg-gray-800 border border-gray-700 rounded-lg shadow-xl max-h-[400px] overflow-y-auto z-[100]">
                            <div id="search-results-content" class="py-2">
                                <!-- Results will be populated here -->
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 flex-shrink-0">
                    <!-- Role Badge -->
                    <?php if(auth()->guard()->check()): ?>
                        <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full border border-gray-700 bg-gray-800/50">
                            <?php if(auth()->user()->role === 'guest'): ?>
                                <i class="bi bi-person text-amber-400"></i>
                                <span class="text-xs font-medium text-amber-400">GUEST</span>
                            <?php elseif(auth()->user()->role === 'vendor'): ?>
                                <i class="bi bi-building text-purple-400"></i>
                                <span class="text-xs font-medium text-purple-400">VENDOR</span>
                            <?php elseif(auth()->user()->role === 'admin'): ?>
                                <i class="bi bi-shield-check text-red-400"></i>
                                <span class="text-xs font-medium text-red-400">ADMIN</span>
                            <?php else: ?>
                                <i class="bi bi-person-badge text-emerald-400"></i>
                                <span class="text-xs font-medium text-emerald-400">PLANNER</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Notifications dropdown -->
                    <div class="relative">
                        <?php
                            $user = Auth::user();
                            $notificationCollection = collect();
                            $unreadCount = 0;

                            if ($user && \Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                                $notificationCollection = $user->notifications()->latest()->limit(10)->get();
                                $unreadCount = $user->unreadNotifications()->count();
                            }
                        ?>
                        <button id="notification-toggle" class="relative p-2 rounded-full hover:bg-gray-800 focus-visible:ring-2 focus-visible:ring-emerald-400">
                            <i class="bi bi-bell icon-lg"></i>
                            <?php if($unreadCount > 0): ?>
                                <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center"><?php echo e($unreadCount); ?></span>
                            <?php endif; ?>
                        </button>
                        <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-gray-800 rounded-lg shadow-lg z-[100]">
                            <div class="p-4 border-b border-gray-700 flex items-center justify-between">
                                <h3 class="font-semibold">Notifications</h3>
                                <span class="text-xs text-gray-400"><?php echo e($unreadCount); ?> unread</span>
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                <?php $__empty_1 = true; $__currentLoopData = $notificationCollection; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="block p-4 border-b border-gray-700 last:border-b-0">
                                        <div class="font-medium"><?php echo e($notification->data['title'] ?? 'Update'); ?></div>
                                        <div class="text-sm text-gray-400"><?php echo e($notification->data['message'] ?? 'No details provided.'); ?></div>
                                        <div class="text-xs text-gray-500 mt-1"><?php echo e($notification->created_at->diffForHumans()); ?></div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="p-6 text-center text-sm text-gray-400">No notifications yet.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php if(auth()->guard()->check()): ?>
                        <div class="relative" data-dropdown>
                            <button
                                type="button"
                                class="flex items-center gap-2 rounded-full bg-gray-900/50 px-3 py-1.5 text-sm text-gray-200 hover:text-white focus-visible:ring-2 focus-visible:ring-emerald-400"
                                data-dropdown-toggle
                                aria-haspopup="true"
                                aria-expanded="false"
                            >
                                <span>Hi, <?php echo e(Auth::user()->name); ?></span>
                                <img src="<?php echo e(Auth::user()->avatar_url); ?>" alt="Profile photo" class="h-8 w-8 rounded-full object-cover" loading="lazy">
                                <i class="bi bi-chevron-down text-xs opacity-70"></i>
                            </button>
                            <div class="hidden absolute right-0 mt-2 w-52 rounded-2xl border border-gray-800 bg-gray-900/95 backdrop-blur-sm p-2 shadow-2xl z-[100]" data-dropdown-panel>
                                <a href="<?php echo e(route('profile.edit')); ?>" class="block rounded-lg px-3 py-2 text-sm text-gray-200 hover:bg-gray-800">Profile</a>
                                <a href="<?php echo e(route('settings.index')); ?>" class="block rounded-lg px-3 py-2 text-sm text-gray-200 hover:bg-gray-800">Settings</a>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full text-left rounded-lg px-3 py-2 text-sm text-red-400 hover:bg-gray-800">Logout</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center gap-2">
                            <a href="<?php echo e(route('login')); ?>" class="px-4 py-2 text-sm font-medium text-gray-900 bg-white rounded-full shadow hover:bg-gray-100">Login</a>
                            <a href="<?php echo e(route('register')); ?>" class="text-sm text-gray-300 hover:text-white">Register</a>
                        </div>
                    <?php endif; ?>
                </div>
            </header>

            <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                <?php if(session('success')): ?>
                    <div class="card border border-green-700/30 text-green-300 p-4 mb-4">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="card border border-red-700/30 text-red-300 p-4 mb-4">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>
            </div>

            <main class="py-6 px-4 sm:px-6 lg:px-8">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile sidebar toggle functionality with overlay and aria
            const toggleBtn = document.getElementById('toggleSidebar');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            console.log('Sidebar elements:', { toggleBtn, sidebar, overlay });

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    console.log('Toggle button clicked!');
                    console.log('Sidebar classes before:', sidebar.className);
                    
                    // Toggle translate classes
                    const isHidden = sidebar.classList.contains('-translate-x-full');
                    
                    if (isHidden) {
                        sidebar.classList.remove('-translate-x-full');
                        sidebar.classList.add('translate-x-0');
                    } else {
                        sidebar.classList.add('-translate-x-full');
                        sidebar.classList.remove('translate-x-0');
                    }

                    // Toggle overlay visibility on small screens
                    if (overlay) {
                        if (isHidden) {
                            overlay.classList.remove('hidden');
                            overlay.classList.add('block');
                        } else {
                            overlay.classList.add('hidden');
                            overlay.classList.remove('block');
                        }
                    }

                    // Update aria-expanded for assistive tech
                    toggleBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                    
                    console.log('Sidebar classes after:', sidebar.className);
                });
            } else {
                console.error('Toggle button or sidebar not found!');
            }

            // Close sidebar when overlay is clicked (mobile)
            if (overlay && sidebar && toggleBtn) {
                overlay.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');
                    overlay.classList.add('hidden');
                    overlay.classList.remove('block');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                });
            }

            // Collapsible menu functionality (buttons with data-toggle="collapse")
            const collapseToggles = document.querySelectorAll('[data-toggle="collapse"]');
            collapseToggles.forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-target');
                    const target = document.getElementById(targetId);
                    if (!target) return;
                    target.classList.toggle('hidden');
                    const chev = btn.querySelector('.chev');
                    if (chev) {
                        chev.classList.toggle('bi-chevron-down');
                        chev.classList.toggle('bi-chevron-up');
                    }
                });
            });

            // Notification dropdown
            const notificationToggle = document.getElementById('notification-toggle');
            const notificationDropdown = document.getElementById('notification-dropdown');
            if (notificationToggle && notificationDropdown) {
                notificationToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    notificationDropdown.classList.toggle('hidden');
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', (e) => {
                    if (!notificationToggle.contains(e.target) && !notificationDropdown.contains(e.target)) {
                        notificationDropdown.classList.add('hidden');
                    }
                });
            }

            // Profile dropdown functionality
            const profileDropdowns = document.querySelectorAll('[data-dropdown]');
            profileDropdowns.forEach(dropdown => {
                const toggle = dropdown.querySelector('[data-dropdown-toggle]');
                const panel = dropdown.querySelector('[data-dropdown-panel]');
                
                if (toggle && panel) {
                    toggle.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const isHidden = panel.classList.contains('hidden');
                        
                        // Close all other dropdowns
                        document.querySelectorAll('[data-dropdown-panel]').forEach(p => {
                            if (p !== panel) p.classList.add('hidden');
                        });
                        
                        // Toggle current dropdown
                        panel.classList.toggle('hidden', !isHidden);
                        toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                    });
                    
                    // Close dropdown when clicking outside
                    document.addEventListener('click', (e) => {
                        if (!dropdown.contains(e.target)) {
                            panel.classList.add('hidden');
                            toggle.setAttribute('aria-expanded', 'false');
                        }
                    });
                }
            });

            // Add active state to sidebar items
            const sidebarItems = document.querySelectorAll('.sidebar-item');
            sidebarItems.forEach(item => {
                if (item.classList.contains('sidebar-item-active')) {
                    item.classList.add('bg-gray-800', 'text-white');
                } else {
                    item.addEventListener('mouseenter', () => {
                        item.classList.add('bg-gray-800');
                    });
                    item.addEventListener('mouseleave', () => {
                        item.classList.remove('bg-gray-800');
                    });
                }
            });

            // Global Search Functionality
            const searchInput = document.getElementById('global-search');
            const searchResults = document.getElementById('search-results');
            const searchResultsContent = document.getElementById('search-results-content');
            let searchTimeout = null;

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const query = e.target.value.trim();
                    
                    // Clear previous timeout
                    clearTimeout(searchTimeout);
                    
                    // If query is empty, hide results
                    if (query.length < 2) {
                        searchResults.classList.add('hidden');
                        return;
                    }
                    
                    // Debounce search (wait 300ms after user stops typing)
                    searchTimeout = setTimeout(() => {
                        performSearch(query);
                    }, 300);
                });

                // Hide results when clicking outside
                document.addEventListener('click', function(e) {
                    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                        searchResults.classList.add('hidden');
                    }
                });

                // Show results when focusing on input with existing query
                searchInput.addEventListener('focus', function() {
                    if (searchInput.value.trim().length >= 2 && searchResultsContent.children.length > 0) {
                        searchResults.classList.remove('hidden');
                    }
                });
            }

            function performSearch(query) {
                // Show loading state
                searchResultsContent.innerHTML = '<div class="px-4 py-3 text-gray-400 text-sm">Searching...</div>';
                searchResults.classList.remove('hidden');

                // Make AJAX request
                fetch(`<?php echo e(route('search')); ?>?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.results.length > 0) {
                            displayResults(data.results);
                        } else {
                            searchResultsContent.innerHTML = '<div class="px-4 py-3 text-gray-400 text-sm">No results found</div>';
                        }
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        searchResultsContent.innerHTML = '<div class="px-4 py-3 text-red-400 text-sm">Search failed. Please try again.</div>';
                    });
            }

            function displayResults(results) {
                let html = '';
                
                results.forEach(result => {
                    const iconClass = getIconClass(result.icon);
                    const typeColor = getTypeColor(result.type);
                    
                    html += `
                        <a href="${result.url}" class="block px-4 py-3 hover:bg-gray-700 transition border-b border-gray-700 last:border-0">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full ${typeColor} flex items-center justify-center">
                                    <i class="bi bi-${result.icon} text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-gray-100 font-medium text-sm truncate">${result.title}</div>
                                    <div class="text-gray-400 text-xs mt-0.5 truncate">${result.subtitle}</div>
                                </div>
                            </div>
                        </a>
                    `;
                });
                
                searchResultsContent.innerHTML = html;
            }

            function getTypeColor(type) {
                const colors = {
                    'user': 'bg-blue-500/20 text-blue-400',
                    'event': 'bg-emerald-500/20 text-emerald-400',
                    'planner': 'bg-purple-500/20 text-purple-400',
                    'vendor': 'bg-amber-500/20 text-amber-400',
                    'guest': 'bg-cyan-500/20 text-cyan-400',
                    'task': 'bg-orange-500/20 text-orange-400',
                    'notification': 'bg-pink-500/20 text-pink-400'
                };
                return colors[type] || 'bg-gray-500/20 text-gray-400';
            }

            function getIconClass(icon) {
                return `bi-${icon}`;
            }
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/layouts/app.blade.php ENDPATH**/ ?>