<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Planner | Seamless Experiences</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Glassmorphism Classes */
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-dark {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Animated Text Gradient */
        .animated-gradient {
            background: linear-gradient(to right, #818cf8, #f472b6, #818cf8);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: shine 4s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        /* Hover Effects */
        .card-hover:hover {
            transform: translateY(-8px);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        }

        /* Hero Canvas Styles */
        #hero-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .progress-fill {
            width: 0%;
            animation: fillProgress 2s ease-out forwards;
        }

        @keyframes fillProgress {
            to { width: 75%; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 overflow-x-hidden">

    <!-- NAVIGATION - Updated: Added gap and padding for better spacing -->
    <header id="main-header" class="fixed w-full z-50 transition-all duration-500 py-6">
        <div class="container mx-auto flex items-center justify-between px-6 lg:px-12">
            <div class="flex items-center md:pr-12"> <!-- Added right padding to logo container -->
                <h1 class="text-2xl font-extrabold tracking-tighter text-white">EVENT<span class="text-indigo-400">LY</span></h1>
            </div>
            
            <nav class="hidden md:flex items-center gap-12"> <!-- Increased gap from 8 to 12 -->
                <ul class="flex space-x-10 text-sm font-semibold text-slate-300"> <!-- Increased space-x from 8 to 10 -->
                    <li><a href="#features" class="hover:text-white transition-colors">Features</a></li>
                    <li><a href="#gallery" class="hover:text-white transition-colors">Gallery</a></li>
                    <li><a href="#testimonials" class="hover:text-white transition-colors">Testimonials</a></li>
                    <li><a href="#pricing" class="hover:text-white transition-colors">Pricing</a></li>
                    <li><a href="#contact" class="hover:text-white transition-colors">Contact</a></li>
                </ul>
                <div class="flex items-center gap-6 border-l border-white/10 pl-10"> <!-- Increased pl and gap -->
                    <a href="<?php echo e(route('login')); ?>" class="text-sm font-semibold text-slate-300 hover:text-white">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-pink-500/30 transition-all">Register</a>
                </div>
            </nav>

            <button id="mobile-toggle" class="md:hidden text-white text-2xl">
                <i class="fas fa-bars-staggered"></i>
            </button>
        </div>
    </header>

    <!-- MOBILE MENU -->
    <div id="mobile-menu" class="fixed inset-0 z-[60] bg-slate-950/95 backdrop-blur-xl translate-x-full transition-transform duration-500 md:hidden flex flex-col items-center justify-center gap-8">
        <button id="mobile-close" class="absolute top-8 right-8 text-white text-3xl"><i class="fas fa-times"></i></button>
        <ul class="flex flex-col items-center gap-6 text-xl font-bold text-white">
            <li><a href="#features" class="hover:text-pink-400">Features</a></li>
            <li><a href="#gallery" class="hover:text-pink-400">Gallery</a></li>
            <li><a href="#testimonials" class="hover:text-pink-400">Testimonials</a></li>
            <li><a href="#pricing" class="hover:text-pink-400">Pricing</a></li>
            <li><a href="#contact" class="hover:text-pink-400">Contact</a></li>
        </ul>
        <div class="flex flex-col gap-4 w-full px-12">
            <a href="<?php echo e(route('login')); ?>" class="w-full text-center py-4 text-white font-bold border border-white/20 rounded-2xl">Login</a>
            <a href="<?php echo e(route('register')); ?>" class="w-full text-center py-4 bg-pink-500 text-white font-bold rounded-2xl shadow-xl">Register</a>
        </div>
    </div>

    <!-- HERO SECTION WITH CANVAS -->
    <section class="relative min-h-screen bg-slate-950 flex items-center pt-20 overflow-hidden" id="hero">
        <canvas id="hero-canvas"></canvas>
        
        <div class="absolute top-1/4 -left-20 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 -right-20 w-96 h-96 bg-pink-600/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="container mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center relative z-10">
            <div data-aos="fade-right">
                <span class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full bg-white/5 border border-white/10 text-indigo-400 text-xs font-bold tracking-widest uppercase mb-8">
                    Unlock Stress-Free Planning
                </span>
                <h2 class="text-6xl lg:text-8xl font-black text-white leading-[0.9] tracking-tighter mb-8">
                    Your Vision <br> 
                    <span class="animated-gradient">Our Reality.</span>
                </h2>
                <p class="text-xl text-slate-400 mb-10 max-w-lg leading-relaxed font-medium">
                    From intimate gatherings to grand celebrations, our digital command center ensures every detail is perfectly connected.
                </p>
                <div class="flex flex-col sm:flex-row gap-5">
                    <a href="#pricing" class="group bg-pink-500 text-white px-10 py-5 rounded-2xl font-bold text-center hover:bg-pink-600 hover:scale-105 transition-all flex items-center justify-center gap-3 shadow-2xl shadow-pink-500/20">
                        Get Started <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

            <!-- DASHBOARD UI PREVIEW -->
            <div class="hidden lg:block" data-aos="zoom-in-up">
                <div class="relative">
                    <div class="glass-dark rounded-[2.5rem] p-10 border border-white/10 shadow-3xl">
                        <div class="flex items-center justify-between mb-10">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-bold text-lg">Event Command</h4>
                                    <p class="text-slate-500 text-xs">Active Planning Node</p>
                                </div>
                            </div>
                            <span class="bg-emerald-500/20 text-emerald-400 text-[10px] px-3 py-1 rounded-full font-bold uppercase tracking-widest">Live Sync</span>
                        </div>

                        <div class="grid grid-cols-2 gap-6 mb-10">
                            <div class="bg-white/5 rounded-2xl p-5 border border-white/5">
                                <p class="text-slate-500 text-xs font-bold uppercase mb-2">Total RSVP</p>
                                <p class="text-3xl font-black text-white">1,248</p>
                            </div>
                            <div class="bg-white/5 rounded-2xl p-5 border border-white/5">
                                <p class="text-slate-500 text-xs font-bold uppercase mb-2">Budget Status</p>
                                <p class="text-3xl font-black text-white">On Track</p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <div class="flex justify-between text-xs font-bold text-slate-400 mb-2 uppercase">
                                    <span>Planning Progress</span>
                                    <span>75%</span>
                                </div>
                                <div class="h-2 w-full bg-white/5 rounded-full overflow-hidden">
                                    <div class="h-full bg-indigo-500 progress-fill rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section id="features" class="py-32 bg-slate-950 relative overflow-hidden">
        <div class="absolute top-1/4 -left-20 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 -right-20 w-96 h-96 bg-pink-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-20" data-aos="fade-up">
                <h2 class="text-5xl font-black text-white tracking-tight leading-tight mb-6">Key Features</h2>
                <p class="text-slate-400 font-medium">Industry-leading tools built for high-performance event professionals.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="card-hover p-10 rounded-[2.5rem] glass-dark group" data-aos="fade-up">
                    <div class="w-16 h-16 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-2xl mb-8 group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h4 class="text-2xl font-extrabold mb-4 text-white">Event Planning</h4>
                    <p class="text-slate-400 leading-relaxed font-medium">Organize your events, set timelines, and manage tasks effortlessly.</p>
                </div>

                <!-- Card 2 -->
                <div class="card-hover p-10 rounded-[2.5rem] glass-dark group" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 rounded-2xl bg-pink-500 text-white flex items-center justify-center text-2xl mb-8 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-500">
                        <i class="fas fa-users-gear"></i>
                    </div>
                    <h4 class="text-2xl font-extrabold mb-4 text-white">Guest Management</h4>
                    <p class="text-slate-400 leading-relaxed font-medium">Track RSVP status and organize your guest list seamlessly across devices.</p>
                </div>

                <!-- Card 3 -->
                <div class="card-hover p-10 rounded-[2.5rem] glass-dark group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-500 text-white flex items-center justify-center text-2xl mb-8 group-hover:scale-110 transition-all duration-500">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4 class="text-2xl font-extrabold mb-4 text-white">Vendor Cloud</h4>
                    <p class="text-slate-400 leading-relaxed font-medium">Easily manage and communicate with vendors for your event in one portal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials" class="py-32 bg-slate-950 overflow-hidden relative">
        <div class="absolute top-1/3 left-1/4 w-96 h-96 bg-pink-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-1/3 right-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-20" data-aos="fade-up">
                <h3 class="text-indigo-400 font-bold tracking-widest uppercase text-xs mb-4">Voices of Success</h3>
                <h2 class="text-5xl font-black text-white tracking-tight">What Our Clients Say</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Vishesh -->
                <div class="card-hover p-8 rounded-[2.5rem] glass-dark transition-all" data-aos="fade-up">
                    <div class="flex gap-1 text-pink-500 mb-6 text-sm">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-slate-400 font-medium mb-8 italic">"This platform made our event planning so easy! We were able to track everything and stay on budget."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-indigo-600/30 flex items-center justify-center text-indigo-400 font-bold">V</div>
                        <div>
                            <h5 class="font-bold text-white">Vishesh</h5>
                            <p class="text-xs text-slate-500">CEO, Acme Celebrations</p>
                        </div>
                    </div>
                </div>

                <!-- Sahil -->
                <div class="card-hover p-8 rounded-[2.5rem] glass-dark transition-all" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex gap-1 text-pink-500 mb-6 text-sm">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="text-slate-400 font-medium mb-8 italic">"An amazing experience! The guest management tool was a lifesaver for our large event."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-pink-600/30 flex items-center justify-center text-pink-400 font-bold">S</div>
                        <div>
                            <h5 class="font-bold text-white">Sahil</h5>
                            <p class="text-xs text-slate-500">Wedding Planner</p>
                        </div>
                    </div>
                </div>

                <!-- Vishal -->
                <div class="card-hover p-8 rounded-[2.5rem] glass-dark transition-all" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex gap-1 text-pink-500 mb-6 text-sm">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-slate-400 font-medium mb-8 italic">"A great platform that simplified everything for our event. Definitely recommend it!"</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-emerald-600/30 flex items-center justify-center text-emerald-400 font-bold">V</div>
                        <div>
                            <h5 class="font-bold text-white">Vishal</h5>
                            <p class="text-xs text-slate-500">Event Coordinator</p>
                        </div>
                    </div>
                </div>

                <!-- Abhishek -->
                <div class="card-hover p-8 rounded-[2.5rem] glass-dark transition-all" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex gap-1 text-pink-500 mb-6 text-sm">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-slate-400 font-medium mb-8 italic">"The automated reporting tools gave our clients total peace of mind throughout the project."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-amber-600/30 flex items-center justify-center text-amber-400 font-bold">A</div>
                        <div>
                            <h5 class="font-bold text-white">Abhishek</h5>
                            <p class="text-xs text-slate-500">Event Lead</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GALLERY -->
    <section class="py-32 bg-slate-950 relative" id="gallery">
        <div class="absolute top-1/2 left-1/3 w-96 h-96 bg-emerald-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <h2 class="text-4xl font-black text-center mb-16 animated-gradient">Our Past Events</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="rounded-[2rem] shadow-lg overflow-hidden h-64 group" data-aos="zoom-in">
                    <img src="https://placehold.co/600x400/C084FC/FFFFFF?text=Corporate+Gala" alt="Corporate Gala" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="rounded-[2rem] shadow-lg overflow-hidden h-64 group" data-aos="zoom-in" data-aos-delay="100">
                    <img src="https://placehold.co/600x400/F87171/FFFFFF?text=Summer+Wedding" alt="Summer Wedding" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="rounded-[2rem] shadow-lg overflow-hidden h-64 group" data-aos="zoom-in" data-aos-delay="200">
                    <img src="https://placehold.co/600x400/FB923C/FFFFFF?text=Music+Festival" alt="Music Festival" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section id="pricing" class="py-32 bg-slate-950 text-white">
        <div class="container mx-auto px-6 text-center mb-20" data-aos="fade-up">
            <h2 class="text-5xl font-black mb-6 tracking-tight">Pricing Plans</h2>
            <p class="text-slate-400 font-medium">Investment models designed for every scale of celebration.</p>
        </div>

        <div class="container mx-auto px-6 grid md:grid-cols-3 gap-8">
            <div class="glass p-12 rounded-[2.5rem] card-hover" data-aos="fade-right">
                <h4 class="text-lg font-bold mb-2">Basic Plan</h4>
                <div class="text-5xl font-black mb-8">₹299<span class="text-sm font-medium text-slate-500 uppercase tracking-widest ml-2">/mo</span></div>
                <ul class="space-y-4 mb-10 text-slate-400 text-sm">
                    <li><i class="fas fa-check text-indigo-500 mr-3"></i> Event Planning</li>
                    <li><i class="fas fa-check text-indigo-500 mr-3"></i> 100 Guest Management</li>
                    <li><i class="fas fa-check text-indigo-500 mr-3"></i> Email Support</li>
                </ul>
                <a href="#register" class="block w-full text-center py-4 rounded-2xl border border-white/20 hover:bg-white hover:text-slate-950 font-bold transition-all">Sign Up</a>
            </div>

            <div class="bg-indigo-600 p-12 rounded-[2.5rem] card-hover relative shadow-3xl shadow-indigo-600/20" data-aos="zoom-in">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-pink-500 text-[10px] font-black uppercase px-4 py-1.5 rounded-full tracking-widest">Popular</div>
                <h4 class="text-lg font-bold mb-2">Premium Plan</h4>
                <div class="text-5xl font-black mb-8">₹599<span class="text-sm font-medium text-indigo-300 uppercase tracking-widest ml-2">/mo</span></div>
                <ul class="space-y-4 mb-10 text-indigo-100 text-sm">
                    <li><i class="fas fa-check text-white mr-3"></i> Everything in Basic</li>
                    <li><i class="fas fa-check text-white mr-3"></i> Budget Tracking</li>
                    <li><i class="fas fa-check text-white mr-3"></i> Vendor Management</li>
                    <li><i class="fas fa-check text-white mr-3"></i> 500 Guests</li>
                </ul>
                <a href="#register" class="block w-full text-center py-4 rounded-2xl bg-white text-indigo-600 font-bold transition-all shadow-xl">Sign Up</a>
            </div>

            <div class="glass p-12 rounded-[2.5rem] card-hover" data-aos="fade-left">
                <h4 class="text-lg font-bold mb-2">Enterprise Plan</h4>
                <div class="text-5xl font-black mb-8">₹999<span class="text-sm font-medium text-slate-500 uppercase tracking-widest ml-2">/mo</span></div>
                <ul class="space-y-4 mb-10 text-slate-400 text-sm">
                    <li><i class="fas fa-check text-indigo-500 mr-3"></i> Everything in Premium</li>
                    <li><i class="fas fa-check text-indigo-500 mr-3"></i> Custom Integrations</li>
                    <li><i class="fas fa-check text-indigo-500 mr-3"></i> 24/7 Support</li>
                </ul>
                <a href="#register" class="block w-full text-center py-4 rounded-2xl border border-white/20 hover:bg-white hover:text-slate-950 font-bold transition-all">Sign Up</a>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="py-32 bg-slate-950 relative">
        <div class="absolute top-1/4 right-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 left-1/4 w-96 h-96 bg-pink-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <h2 class="text-5xl font-black mb-6 tracking-tight text-white">Get in Touch</h2>
                    <p class="text-slate-400 mb-8 text-lg font-medium">Ready to start planning your next masterpiece? Our team is standing by.</p>
                    
                    <div class="space-y-6 mb-12">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-indigo-600/30 flex items-center justify-center text-indigo-400"><i class="fas fa-envelope"></i></div>
                            <span class="font-bold text-white">hello@evently.com</span>
                        </div>
                    </div>
                </div>

                <div class="glass-dark p-10 rounded-[2.5rem] shadow-2xl" data-aos="fade-left">
                    <form action="#" method="POST" class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2">Name</label>
                            <input type="text" name="name" placeholder="Your Name" class="w-full px-6 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 outline-none transition-all" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2">Email</label>
                            <input type="email" name="email" placeholder="Your Email" class="w-full px-6 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 outline-none transition-all" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2">Message</label>
                            <textarea name="message" rows="4" placeholder="Your Message" class="w-full px-6 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 outline-none transition-all" required></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg hover:bg-indigo-700 transition-all">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-white py-24">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-3xl font-black tracking-tighter mb-4">EVENTLY</h1>
            <p class="text-indigo-400 font-bold mb-10">Your Event, Our Priority. © 2025 Event Planner</p>
            
            <div class="flex justify-center gap-8 mb-16 text-2xl">
                <a href="#" class="text-slate-500 hover:text-pink-500 transition-colors"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-slate-500 hover:text-pink-500 transition-colors"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="text-slate-500 hover:text-pink-500 transition-colors"><i class="fab fa-instagram"></i></a>
            </div>

            <!-- Facilities List -->
            <div class="max-w-4xl mx-auto border-t border-white/10 pt-16">
                <ul class="grid grid-cols-2 md:grid-cols-4 gap-6 text-slate-400 text-sm font-medium">
                    <li>Venue Selection</li>
                    <li>Catering Services</li>
                    <li>Decor & Design</li>
                    <li>Entertainment</li>
                    <li>Photography & Videography</li>
                    <li>Guest Accommodation</li>
                    <li>Transportation</li>
                    <li>Event Staffing</li>
                    <li>Audio Visual</li>
                    <li>Security Services</li>
                </ul>
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ duration: 1000, once: true });
            initCanvas();
            handleHeader();
            handleMobileMenu();
        });

        function handleHeader() {
            const header = document.getElementById('main-header');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 80) {
                    header.classList.add('glass-dark', 'py-3', 'shadow-2xl');
                    header.classList.remove('py-6');
                } else {
                    header.classList.remove('glass-dark', 'py-3', 'shadow-2xl');
                    header.classList.add('py-6');
                }
            });
        }

        function handleMobileMenu() {
            const toggle = document.getElementById('mobile-toggle');
            const menu = document.getElementById('mobile-menu');
            const close = document.getElementById('mobile-close');
            
            toggle.addEventListener('click', () => menu.classList.remove('translate-x-full'));
            close.addEventListener('click', () => menu.classList.add('translate-x-full'));
            
            menu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => menu.classList.add('translate-x-full'));
            });
        }

        function initCanvas() {
            const canvas = document.getElementById('hero-canvas');
            const ctx = canvas.getContext('2d');
            let particles = [];
            let mouse = { x: null, y: null };

            function setSize() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }

            window.addEventListener('resize', setSize);
            window.addEventListener('mousemove', (e) => {
                mouse.x = e.x;
                mouse.y = e.y;
            });

            class Particle {
                constructor() {
                    this.reset();
                }
                reset() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.vx = (Math.random() - 0.5) * 0.4;
                    this.vy = (Math.random() - 0.5) * 0.4;
                    this.radius = Math.random() * 2 + 1;
                }
                update() {
                    this.x += this.vx;
                    this.y += this.vy;
                    if (this.x < 0 || this.x > canvas.width) this.vx *= -1;
                    if (this.y < 0 || this.y > canvas.height) this.vy *= -1;
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(129, 140, 248, 0.4)';
                    ctx.fill();
                }
            }

            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                particles.forEach((p, i) => {
                    p.update();
                    p.draw();
                    for (let j = i + 1; j < particles.length; j++) {
                        const p2 = particles[j];
                        const dist = Math.hypot(p.x - p2.x, p.y - p2.y);
                        if (dist < 150) {
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(p2.x, p2.y);
                            ctx.strokeStyle = `rgba(129, 140, 248, ${1 - dist / 150})`;
                            ctx.lineWidth = 0.5;
                            ctx.stroke();
                        }
                    }
                    if (mouse.x) {
                        const mDist = Math.hypot(p.x - mouse.x, p.y - mouse.y);
                        if (mDist < 200) {
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.strokeStyle = `rgba(244, 114, 182, ${1 - mDist / 200})`;
                            ctx.stroke();
                        }
                    }
                });
                requestAnimationFrame(animate);
            }

            setSize();
            for (let i = 0; i < 70; i++) particles.push(new Particle());
            animate();
        }
    </script>
</body>
</html><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/landing.blade.php ENDPATH**/ ?>