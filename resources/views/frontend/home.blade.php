<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetCoders - Professional IT Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #667eea;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .scroll-smooth {
            scroll-behavior: smooth;
        }
        
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="scroll-smooth">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold gradient-bg bg-clip-text text-transparent">FleetCoders</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="nav-link text-gray-700 hover:text-purple-600 font-medium">Home</a>
                    <a href="#services" class="nav-link text-gray-700 hover:text-purple-600 font-medium">Services</a>
                    <a href="#about" class="nav-link text-gray-700 hover:text-purple-600 font-medium">About</a>
                    <a href="#contact" class="nav-link text-gray-700 hover:text-purple-600 font-medium">Contact</a>
                </div>
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-700 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <a href="#home" class="block px-4 py-2 text-gray-700 hover:bg-purple-50">Home</a>
            <a href="#services" class="block px-4 py-2 text-gray-700 hover:bg-purple-50">Services</a>
            <a href="#about" class="block px-4 py-2 text-gray-700 hover:bg-purple-50">About</a>
            <a href="#contact" class="block px-4 py-2 text-gray-700 hover:bg-purple-50">Contact</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="gradient-bg pt-24 pb-20 px-4">
        <div class="max-w-7xl mx-auto text-center text-white">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 fade-in">Professional IT Solutions</h1>
            <p class="text-xl md:text-2xl mb-8 fade-in opacity-90">Enhancing your business potential through innovative technological solutions and a robust digital presence.</p>
            <div class="fade-in">
                <a href="#contact" class="bg-white text-purple-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition duration-300 inline-block">Get Started</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 px-4 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4 fade-in">Our Services</h2>
                <p class="text-xl text-gray-600 fade-in">Comprehensive IT solutions tailored to your needs</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service Card 1 -->
                <div class="bg-white rounded-xl p-8 shadow-lg card-hover fade-in">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Server Management</h3>
                    <p class="text-gray-600 mb-4">Expert server administration, monitoring, and optimization to ensure maximum uptime and performance for your infrastructure.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>24/7 Server Monitoring</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Security & Updates</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Performance Optimization</span>
                        </li>
                    </ul>
                </div>

                <!-- Service Card 2 -->
                <div class="bg-white rounded-xl p-8 shadow-lg card-hover fade-in">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Custom Coding</h3>
                    <p class="text-gray-600 mb-4">Bespoke software development solutions built with modern technologies to solve your unique business challenges.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Full-Stack Development</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>API Integration</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Custom Applications</span>
                        </li>
                    </ul>
                </div>

                <!-- Service Card 3 -->
                <div class="bg-white rounded-xl p-8 shadow-lg card-hover fade-in">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Content Management</h3>
                    <p class="text-gray-600 mb-4">Efficient content management systems and strategies to keep your digital presence fresh and engaging.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>CMS Development</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Content Strategy</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Digital Asset Management</span>
                        </li>
                    </ul>
                </div>

                <!-- Service Card 4 -->
                <div class="bg-white rounded-xl p-8 shadow-lg card-hover fade-in">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Web Development</h3>
                    <p class="text-gray-600 mb-4">Modern, responsive websites and web applications that deliver exceptional user experiences across all devices.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Responsive Design</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>E-commerce Solutions</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Progressive Web Apps</span>
                        </li>
                    </ul>
                </div>

                <!-- Service Card 5 -->
                <div class="bg-white rounded-xl p-8 shadow-lg card-hover fade-in">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">IT Security</h3>
                    <p class="text-gray-600 mb-4">Comprehensive security solutions to protect your digital assets and ensure business continuity.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Security Audits</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Data Protection</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Incident Response</span>
                        </li>
                    </ul>
                </div>

                <!-- Service Card 6 -->
                <div class="bg-white rounded-xl p-8 shadow-lg card-hover fade-in">
                    <div class="w-16 h-16 gradient-bg rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">IT Consulting</h3>
                    <p class="text-gray-600 mb-4">Strategic IT guidance to help your business leverage technology for growth and competitive advantage.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Technology Assessment</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>Digital Transformation</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">✓</span>
                            <span>IT Strategy Planning</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 px-4 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="fade-in">
                    <h2 class="text-4xl font-bold text-gray-800 mb-6">About FleetCoders</h2>
                    <p class="text-lg text-gray-600 mb-4">We are a team of dedicated IT professionals committed to delivering excellence in every project. With years of experience and a passion for technology, we help businesses transform their digital infrastructure.</p>
                    <p class="text-lg text-gray-600 mb-6">Our mission is to provide reliable, scalable, and innovative IT solutions that drive business growth and efficiency.</p>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Expert Team</h4>
                                <p class="text-gray-600">Certified professionals with industry expertise</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Fast Delivery</h4>
                                <p class="text-gray-600">Quick turnaround without compromising quality</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">24/7 Support</h4>
                                <p class="text-gray-600">Always available when you need us</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="fade-in">
                    <div class="bg-gradient-to-br from-purple-100 to-blue-100 rounded-2xl p-8">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                                <div class="text-4xl font-bold gradient-bg bg-clip-text text-transparent mb-2">500+</div>
                                <div class="text-gray-600">Projects Completed</div>
                            </div>
                            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                                <div class="text-4xl font-bold gradient-bg bg-clip-text text-transparent mb-2">200+</div>
                                <div class="text-gray-600">Happy Clients</div>
                            </div>
                            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                                <div class="text-4xl font-bold gradient-bg bg-clip-text text-transparent mb-2">10+</div>
                                <div class="text-gray-600">Years Experience</div>
                            </div>
                            <div class="bg-white rounded-xl p-6 text-center shadow-lg">
                                <div class="text-4xl font-bold gradient-bg bg-clip-text text-transparent mb-2">24/7</div>
                                <div class="text-gray-600">Support Available</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 px-4 gradient-bg">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12 fade-in">
                <h2 class="text-4xl font-bold text-white mb-4">Get In Touch</h2>
                <p class="text-xl text-white opacity-90">Ready to start your project? Contact us today!</p>
            </div>
            
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12 fade-in">
                <form id="contact-form" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Name</label>
                            <input type="text" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition" placeholder="Your Name" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Email</label>
                            <input type="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition" placeholder="your@email.com" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Service Interested In</label>
                        <select class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition">
                            <option>Select a service</option>
                            <option>Server Management</option>
                            <option>Custom Coding</option>
                            <option>Content Management</option>
                            <option>Web Development</option>
                            <option>IT Security</option>
                            <option>IT Consulting</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Message</label>
                        <textarea rows="5" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition" placeholder="Tell us about your project..." required></textarea>
                    </div>
                    <button type="submit" class="w-full gradient-bg text-white px-8 py-4 rounded-lg font-semibold text-lg hover:opacity-90 transition duration-300">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4 gradient-bg bg-clip-text text-transparent">FleetCoders</h3>
                    <p class="text-gray-400">Professional IT services for modern businesses.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Services</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#services" class="hover:text-purple-400 transition">Server Management</a></li>
                        <li><a href="#services" class="hover:text-purple-400 transition">Custom Coding</a></li>
                        <li><a href="#services" class="hover:text-purple-400 transition">Web Development</a></li>
                        <li><a href="#services" class="hover:text-purple-400 transition">IT Consulting</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Company</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#about" class="hover:text-purple-400 transition">About Us</a></li>
                        <li><a href="#contact" class="hover:text-purple-400 transition">Contact</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Careers</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561c.587-.931 2.028-1.92 4.176-1.92 4.465 0 5.287 2.937 5.287 6.759v7.052zM2.894 7.312h3.588V20.45H2.894zM4.688 2C3.504 2 2.5 3.004 2.5 4.188c0 1.184 1.004 2.188 2.188 2.188s2.188-1.004 2.188-2.188C6.876 3.004 5.872 2 4.688 2z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; <span id="year"></span> FleetCoders. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking on a link
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // Smooth scrolling for all anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = 80;
                    const targetPosition = target.offsetTop - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Fade-in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Form submission
        const contactForm = document.getElementById('contact-form');
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Thank you for your message! We will get back to you soon.');
            contactForm.reset();
        });

        // Add active state to navigation links
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section[id]');
            const scrollY = window.pageYOffset;

            sections.forEach(section => {
                const sectionHeight = section.offsetHeight;
                const sectionTop = section.offsetTop - 100;
                const sectionId = section.getAttribute('id');
                const navLink = document.querySelector(`nav a[href="#${sectionId}"]`);

                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    navLink?.classList.add('text-purple-600');
                } else {
                    navLink?.classList.remove('text-purple-600');
                }
            });
        });

          document.getElementById("year").textContent = new Date().getFullYear();
    </script>
</body>
</html>