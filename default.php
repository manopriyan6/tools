<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToolsBySoftpool.in | Access Premium Online SaaS Tools & Utilities</title>
    <meta name="description" content="ToolsBySoftpool.in, a product of Softpool Technologies, provides easy, reliable, and efficient online subscription-based tools for individuals and businesses. Access powerful tools seamlessly.">
    <meta name="keywords" content="ToolsBySoftpool, Softpool Technologies, online SaaS tools, group buy alternatives, affordable subscription tools, digital utilities">
    <link rel="canonical" href="https://www.toolsbysoftpool.in">
    
    <!-- FAVICON: Updated to use the new image URL -->
    <link rel="icon" type="image/png" href="https://digisandesh.store/img/Softpool1.png">

    <!-- Using Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* Custom styles and font imports */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap');
        
        :root {
            --primary-dark: #1e1e1e; /* Deep dark background */
            --secondary-dark: #2a2a2a; /* Slightly lighter dark for elements */
            --accent-gold: #FFC300; /* Gold/Amber for primary CTAs */
            --text-color: #f0f0f0; /* Light text for dark background */
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-color);
            background-color: var(--primary-dark);
        }

        /* Hero Section Styling (Dark background with image overlay) */
        .hero-section {
            background-color: var(--primary-dark);
            min-height: 90vh; /* Responsive height */
            position: relative;
            overflow: hidden;
        }

        .dark-radial-gradient {
            background-image: radial-gradient(at 20% 50%, #301740 0%, #1e1e1e 80%);
        }

        /* Tool Slider Styling */
        .tool-slider-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none; /* Firefox */
        }
        .tool-slider-container::-webkit-scrollbar {
            display: none; /* Chrome, Safari */
        }
        .tool-card-premium {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            min-width: 150px;
        }
        .tool-card-premium:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
        }

        /* Testimonial Section Styling */
        .testimonial-quotemark {
            font-size: 4rem;
            line-height: 1;
            color: var(--accent-gold);
            opacity: 0.8;
        }
        .testimonial-avatar-stack img {
            transition: transform 0.2s ease, border-color 0.2s ease;
            cursor: pointer;
        }
        .testimonial-avatar-stack img:hover {
            transform: translateY(-5px);
        }
        .testimonial-avatar-stack img.active {
            border: 4px solid var(--accent-gold);
            transform: scale(1.05);
        }

        /* Custom Toast Notification for Alert Replacement */
        .custom-toast {
            visibility: hidden;
            min-width: 250px;
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 8px;
            padding: 12px;
            position: fixed;
            z-index: 9999;
            left: 50%;
            bottom: 30px;
            transform: translateX(-50%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            opacity: 0;
            transition: visibility 0s, opacity 0.5s linear;
        }
        .custom-toast.show {
            visibility: visible;
            opacity: 1;
        }

        /* Policy Modal Styling */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 10000;
            display: none;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
            padding: 20px; /* Padding for mobile view */
        }
        .modal-overlay.open {
            display: flex;
            opacity: 1;
        }
        .modal-content-box {
            background-color: var(--secondary-dark);
            max-width: 900px;
            width: 95%;
            max-height: 90vh;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            padding: 2rem;
            overflow-y: auto;
            position: relative;
            transform: translateY(20px);
            transition: transform 0.3s ease-in-out;
        }
        .modal-overlay.open .modal-content-box {
            transform: translateY(0);
        }

        /* Ensure all sections look good on dark theme */
        .package-card {
            background-color: var(--secondary-dark);
            color: var(--text-color);
            border-color: #3a3a3a;
        }
        .package-card h3 {
            color: var(--accent-gold);
        }
        .package-card li {
            color: var(--text-color);
        }
        .packages-grid > div:nth-child(2) { /* Highlight Best Seller */
            border-top-color: #25D366 !important;
        }

        @media (max-width: 767px) {
            .hero-content {
                text-align: center;
            }
            .hero-image-overlay {
                display: none; /* Hide complex overlays on mobile for clarity */
            }
            .testimonial-section-inner {
                flex-direction: column;
            }
            .testimonial-image-wrapper {
                order: -1; /* Image first on mobile */
                margin-bottom: 2rem;
            }
            .testimonial-content {
                text-align: center;
            }
            .testimonial-avatar-stack {
                justify-content: center;
            }
        }
    </style>
</head>
<body class="bg-gray-900">
    <!-- Custom Toast Notification -->
    <div id="custom-toast" class="custom-toast"></div>

    <!-- Hero Section (Dark Theme, High Contrast) -->
    <div class="hero-section dark-radial-gradient">
        <!-- Navigation Bar -->
        <nav class="p-4 md:p-6 shadow-xl bg-primary-dark/50 backdrop-blur-sm">
            <div class="container mx-auto max-w-7xl flex justify-between items-center">
                <a href="/" class="flex items-center space-x-2">
                    <!-- Logo: PNG Image + Brand Name -->
                    <img src="https://digisandesh.store/img/Softpool1.png" alt="ToolsBySoftpool Logo" class="h-8 w-auto" onerror="this.onerror=null; this.src='https://placehold.co/120x32/FFC300/1e1e1e?text=Softpool+Logo';">
                    <span class="text-2xl font-extrabold text-white">ToolsBySoftpool</span>
                </a>
                <div class="flex items-center space-x-4">
                    <a href="https://app.toolsbysoftpool.in/signup" class="bg-amber-500 text-gray-900 px-5 py-2 rounded-lg font-bold hover:bg-amber-600 transition duration-300 shadow-md">
                        Signup Now
                    </a>
                    <a href="https://app.toolsbysoftpool.in/login" class="text-white font-semibold px-4 py-2 hover:bg-white/10 rounded-lg transition duration-300 hidden md:inline-block">
                        Login
                    </a>
                </div>
            </div>
        </nav>
        
        <!-- Hero Content & Image -->
        <div class="container mx-auto max-w-7xl px-4 py-16 lg:py-24 flex flex-col lg:flex-row items-center justify-between gap-12">
            <!-- Left Side: Text Content -->
            <div class="lg:w-1/2 hero-content text-center lg:text-left mb-8 lg:mb-0">
                <p class="text-amber-500 font-bold mb-3 uppercase tracking-widest text-sm">A Product of Softpool Technologies</p>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight mb-6">
                    Unlock The World's Best SaaS Utilities. Future-Proof Your Growth.
                </h1>
                <p class="text-lg text-gray-300 mb-8 max-w-lg lg:max-w-none mx-auto lg:mx-0">
                    Get instant, one-click access to powerful online tools and utilities through a seamless, affordable subscription experience.
                </p>
                <a href="https://app.toolsbysoftpool.in/signup" class="inline-block bg-amber-500 text-gray-900 px-8 py-3 rounded-xl font-extrabold text-lg hover:bg-amber-600 transition duration-300 shadow-lg hero-button">
                    Start Saving Today <i class="fas fa-arrow-right ml-2"></i>
                </a>

                <!-- Statistics Overlay -->
                <div class="flex flex-col sm:flex-row gap-6 mt-12 items-center justify-center lg:justify-start">
                    <div class="text-left">
                        <p class="text-3xl font-bold text-white">40+</p>
                        <p class="text-gray-400 text-sm">Premium Tools</p>
                    </div>
                    <div class="h-10 w-px bg-gray-700 hidden sm:block"></div>
                    <div class="text-left">
                        <p class="text-3xl font-bold text-white">99.9%</p>
                        <p class="text-gray-400 text-sm">Uptime Reliability</p>
                    </div>
                    <div class="h-10 w-px bg-gray-700 hidden sm:block"></div>
                    <div class="text-left">
                        <p class="text-3xl font-bold text-white">6Y+</p>
                        <p class="text-gray-400 text-sm">Since 2018</p>
                    </div>
                </div>
            </div>
            
            <!-- Right Side: Image with Dynamic Overlays -->
            <div class="lg:w-1/2 relative flex justify-center lg:justify-end">
                <div class="relative w-full max-w-md lg:max-w-lg">
                    <!-- Main Image -->
                    <img src="https://digisandesh.store/img/hero-img.png" alt="ToolsBySoftpool Dashboard Mockup" class="w-full h-auto rounded-xl shadow-2xl transition duration-500 hover:rotate-1 hover:scale-[1.02] transform" onerror="this.onerror=null; this.src='https://placehold.co/600x400/1e1e1e/FFC300?text=ToolsBySoftpool+Image';">
                    
                    <!-- Top Overlay: Sales Trend Mockup -->
                    <div class="hero-image-overlay absolute top-10 left-[-20%] lg:left-[-15%] p-4 bg-white rounded-xl shadow-xl border-t-4 border-amber-500 transform -rotate-2 hidden sm:block">
                        <h6 class="text-sm font-semibold text-gray-800">Sales Trend</h6>
                        <p class="text-xl font-bold text-green-600">68% Up</p>
                        <!-- Simple chart SVG placeholder -->
                        <svg width="100" height="40" viewBox="0 0 100 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 35 L25 15 L45 25 L65 10 L85 30 L95 20" stroke="#FFC300" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <!-- Bottom Overlay: Review Badge -->
                    <div class="hero-image-overlay absolute bottom-5 right-[-10%] lg:right-[-15%] p-4 bg-white rounded-xl shadow-xl transform rotate-3 hidden sm:block">
                        <div class="flex items-center">
                            <span class="text-2xl text-yellow-500 mr-2">★★★★★</span>
                        </div>
                        <p class="text-gray-800 text-sm font-semibold">5 Star Service</p>
                        <p class="text-xs text-gray-500 mt-1">Backed by Softpool Technologies</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Tools Slider Section -->
    <div class="py-16 bg-gray-900 border-t border-gray-800">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center mb-10">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white">The Tools That Drive Growth</h2>
                <p class="text-gray-400 mt-2">Access the industry's most powerful SEO and Marketing software instantly.</p>
            </div>
            
            <!-- Tool Slider Container (Horizontal Scroll on Mobile) -->
            <div class="tool-slider-container flex space-x-6 pb-4">
                <!-- Tool Card 1: Ahrefs -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-secondary-dark rounded-xl shadow-lg border border-gray-700 text-center">
                    <i class="fas fa-link text-4xl text-red-500 mb-3"></i>
                    <h5 class="text-lg font-bold text-white">Ahrefs</h5>
                    <p class="text-xs text-gray-400">SEO Backlink King</p>
                </div>
                <!-- Tool Card 2: Semrush -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-secondary-dark rounded-xl shadow-lg border border-gray-700 text-center">
                    <i class="fas fa-chart-line text-4xl text-blue-500 mb-3"></i>
                    <h5 class="text-lg font-bold text-white">Semrush</h5>
                    <p class="text-xs text-gray-400">Competitive Analysis</p>
                </div>
                <!-- Tool Card 3: Jasper AI -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-secondary-dark rounded-xl shadow-lg border border-gray-700 text-center">
                    <i class="fas fa-robot text-4xl text-amber-500 mb-3"></i>
                    <h5 class="text-lg font-bold text-white">Jasper AI</h5>
                    <p class="text-xs text-gray-400">Content Creation</p>
                </div>
                <!-- Tool Card 4: Canva Pro -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-secondary-dark rounded-xl shadow-lg border border-gray-700 text-center">
                    <i class="fas fa-paint-brush text-4xl text-pink-500 mb-3"></i>
                    <h5 class="text-lg font-bold text-white">Canva Pro</h5>
                    <p class="text-xs text-gray-400">Design Unlimited</p>
                </div>
                <!-- Tool Card 5: Grammarly -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-secondary-dark rounded-xl shadow-lg border border-gray-700 text-center">
                    <i class="fas fa-book-open text-4xl text-green-500 mb-3"></i>
                    <h5 class="text-lg font-bold text-white">Grammarly</h5>
                    <p class="text-xs text-gray-400">Writing Assistant</p>
                </div>
                <!-- Tool Card 6: Moz Pro -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-secondary-dark rounded-xl shadow-lg border border-gray-700 text-center">
                    <i class="fas fa-chart-bar text-4xl text-indigo-500 mb-3"></i>
                    <h5 class="text-lg font-bold text-white">Moz Pro</h5>
                    <p class="text-xs text-gray-400">Local & Domain SEO</p>
                </div>
                <!-- Tool Card 7: SpyFu -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-secondary-dark rounded-xl shadow-lg border border-gray-700 text-center">
                    <i class="fas fa-search-dollar text-4xl text-teal-500 mb-3"></i>
                    <h5 class="text-lg font-bold text-white">SpyFu</h5>
                    <p class="text-xs text-gray-400">Ad & SEO Secrets</p>
                </div>
                <!-- Tool Card 8: Surfer SEO -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-secondary-dark rounded-xl shadow-lg border border-gray-700 text-center">
                    <i class="fas fa-pen-fancy text-4xl text-purple-500 mb-3"></i>
                    <h5 class="text-lg font-bold text-white">Surfer SEO</h5>
                    <p class="text-xs text-gray-400">Content Optimizer</p>
                </div>
                
                <!-- NEW: Many More Tools / Contact Us Card -->
                <div class="tool-card-premium flex-shrink-0 p-4 bg-amber-500/10 rounded-xl shadow-lg border-2 border-amber-500 border-dashed text-center flex items-center justify-center min-w-[200px]">
                    <a href="https://wa.me/919385661495?text=Hello%20ToolsBySoftpool,%20I%20am%20interested%20in%20tools%20not%20listed%20on%20your%20website." target="_blank" class="block">
                        <i class="fab fa-whatsapp text-4xl text-green-500 mb-3"></i>
                        <h5 class="text-lg font-bold text-white">And Many More Tools...</h5>
                        <p class="text-xs text-gray-300 mt-1 font-semibold underline">Ask us on WhatsApp</p>
                    </a>
                </div>
            </div>
        </div>
    </div>


    <!-- Services Section -->
    <div class="py-20 bg-gray-800 border-t border-gray-700">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center mb-16">
                <p class="text-amber-500 font-semibold mb-2 uppercase tracking-widest">Why ToolsBySoftpool?</p>
                <h2 class="text-3xl md:text-5xl font-extrabold text-white">Backed by Softpool Technologies for Reliability</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="entry bg-secondary-dark p-8 rounded-xl shadow-xl border-t-4 border-amber-500 transform transition duration-300 hover:scale-[1.03]">
                    <i class="fa fa-mouse-pointer text-4xl text-amber-500 mb-4 bg-gray-700 p-3 rounded-full"></i>
                    <h5 class="font-bold text-xl mb-3 text-white">One-Click Seamless Access</h5>
                    <p class="text-gray-400 text-sm">Get instant access to our premium tools with just one click. No technical complexity, fast and secure.</p>
                </div>
                <div class="entry bg-secondary-dark p-8 rounded-xl shadow-xl border-t-4 border-amber-500 transform transition duration-300 hover:scale-[1.03]">
                    <i class="fab fa-paypal text-4xl text-amber-500 mb-4 bg-gray-700 p-3 rounded-full"></i>
                    <h5 class="font-bold text-xl mb-3 text-white">Affordable Subscription</h5>
                    <p class="text-gray-400 text-sm">Access top-tier SaaS tools at the lowest rates. Ensuring productivity, speed, and simplicity.</p>
                </div>
                <div class="entry bg-secondary-dark p-8 rounded-xl shadow-xl border-t-4 border-amber-500 transform transition duration-300 hover:scale-[1.03]">
                    <i class="fa fa-check-circle text-4xl text-amber-500 mb-4 bg-gray-700 p-3 rounded-full"></i>
                    <h5 class="font-bold text-xl mb-3 text-white">Reliable 99.9% Uptime</h5>
                    <p class="text-gray-400 text-sm">Built with quality and performance in mind, ensuring your tools are always available when you need them.</p>
                </div>
                <div class="entry bg-secondary-dark p-8 rounded-xl shadow-xl border-t-4 border-amber-500 transform transition duration-300 hover:scale-[1.03]">
                    <i class="fa fa-credit-card text-4xl text-amber-500 mb-4 bg-gray-700 p-3 rounded-full"></i>
                    <h5 class="font-bold text-xl mb-3 text-white">Secure Payments via PhonePe</h5>
                    <p class="text-gray-400 text-sm">Payments are securely processed, offering peace of mind for your transactions.</p>
                </div>
                <div class="entry bg-secondary-dark p-8 rounded-xl shadow-xl border-t-4 border-amber-500 transform transition duration-300 hover:scale-[1.03]">
                    <i class="fab fa-weixin text-4xl text-amber-500 mb-4 bg-gray-700 p-3 rounded-full"></i>
                    <h5 class="font-bold text-xl mb-3 text-white">Dedicated Support</h5>
                    <p class="text-gray-400 text-sm">Reliable support is provided by Softpool Technologies' industry professionals for any service concerns.</p>
                </div>
                <div class="entry bg-secondary-dark p-8 rounded-xl shadow-xl border-t-4 border-amber-500 transform transition duration-300 hover:scale-[1.03]">
                    <i class="fa fa-user-secret text-4xl text-amber-500 mb-4 bg-gray-700 p-3 rounded-full"></i>
                    <h5 class="font-bold text-xl mb-3 text-white">Security & Simplicity</h5>
                    <p class="text-gray-400 text-sm">Built by experts in software development with focus on security and simplicity of use.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Packages Section -->
    <div class="py-20 bg-primary-dark">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center mb-16">
                <p class="text-amber-500 font-semibold mb-2 uppercase tracking-widest">Pricing</p>
                <h2 class="text-3xl md:text-5xl font-extrabold text-white">Choose Your Ideal Plan</h2>
                <p class="text-gray-400 mt-3">All plans come with instant access and reliable support from Softpool Technologies.</p>
            </div>
            
            <!-- Packages Grid (Responsive: 1 col mobile, 2 col tablet, 3 col desktop) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 packages-grid">

                <!-- Student Plan -->
                <div class="package-card p-8 rounded-xl shadow-2xl border-t-4 border-gray-500 flex flex-col">
                    <h3 class="text-3xl font-extrabold text-white mb-2">Student</h3>
                    <p class="text-gray-400 text-sm mb-6 flex-grow">Perfect for academic research and personal projects.</p>
                    <div class="text-4xl font-extrabold text-white mb-6">₹299 <span class="text-xl text-gray-500 font-normal">/month</span></div>
                    <ul class="text-sm text-gray-300 space-y-3 mb-8">
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Premium Plagiarism Checker</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Basic SEO Analyzer</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Advanced Grammar Check</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Research Tools Access</li>
                    </ul>
                    <a href="https://app.toolsbysoftpool.in/signup?plan=student" class="mt-auto w-full inline-block bg-gray-500 text-white py-3 rounded-lg font-bold hover:bg-gray-600 transition duration-300 text-center shadow-lg">
                        Choose Student
                    </a>
                </div>

                <!-- Freelancer Plan (Best Seller) -->
                <div class="package-card p-8 rounded-xl shadow-2xl border-t-4 border-green-500 flex flex-col relative scale-[1.03] lg:scale-100 lg:col-span-1 md:col-span-2 md:row-span-1">
                    <div class="absolute top-0 right-0 -mt-3 -mr-3 bg-amber-500 text-gray-900 text-xs font-black py-1 px-4 rounded-full uppercase tracking-wider shadow-xl transform rotate-3">BEST VALUE</div>
                    <h3 class="text-3xl font-extrabold text-green-500 mb-2">Freelancer</h3>
                    <p class="text-gray-400 text-sm mb-6 flex-grow">Essential tools to scale your client SEO and content business.</p>
                    <div class="text-4xl font-extrabold text-white mb-6">₹499 <span class="text-xl text-gray-500 font-normal">/month</span></div>
                    <ul class="text-sm text-gray-300 space-y-3 mb-8">
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Ahrefs/Semrush (Shared)</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Premium Keyword Research Tools</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> SEO Audit & Rank Tracker</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Content Writing AI Access</li>
                    </ul>
                    <a href="https://app.toolsbysoftpool.in/signup?plan=freelancer" class="mt-auto w-full inline-block bg-green-500 text-white py-3 rounded-lg font-bold hover:bg-green-600 transition duration-300 text-center shadow-lg">
                        Choose Freelancer
                    </a>
                </div>

                <!-- Power User Plan -->
                <div class="package-card p-8 rounded-xl shadow-2xl border-t-4 border-purple-500 flex flex-col">
                    <h3 class="text-3xl font-extrabold text-purple-500 mb-2">Power User</h3>
                    <p class="text-gray-400 text-sm mb-6 flex-grow">The full suite for serious professionals and small agencies.</p>
                    <div class="text-4xl font-extrabold text-white mb-6">₹999 <span class="text-xl text-gray-500 font-normal">/month</span></div>
                    <ul class="text-sm text-gray-300 space-y-3 mb-8">
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Ahrefs & Semrush (Shared)</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Jasper/Writesonic (Full)</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Canva Pro & Freepik</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Surfer SEO / Frase Access</li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i> Moz Pro, SpyFu Included</li>
                    </ul>
                    <a href="https://app.toolsbysoftpool.in/signup?plan=power_user" class="mt-auto w-full inline-block bg-purple-500 text-white py-3 rounded-lg font-bold hover:bg-purple-600 transition duration-300 text-center shadow-lg">
                        Choose Power User
                    </a>
                </div>
                
            </div>
        </div>
    </div>
    
    <!-- Testimonial Section -->
    <div class="py-20 bg-gray-900 border-t border-gray-800">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 testimonial-section-inner items-center">
                
                <!-- Left Side: Testimonial Content -->
                <div class="testimonial-content lg:pr-10">
                    <p class="text-amber-500 font-semibold mb-3 uppercase tracking-widest border-b border-amber-500 inline-block pb-1">Testimonial</p>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-8">What They're Talking About Us?</h2>
                    
                    <div class="relative">
                        <p class="testimonial-quotemark absolute -top-8 -left-8 font-serif">“</p>
                        <p id="review-text" class="text-xl italic text-gray-300 mb-8 pl-6 leading-relaxed">Seller was polite, fast and understanding... answered all of my questions with patience and care, highly recommended.</p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                        <div class="mb-6 sm:mb-0">
                            <p id="review-author" class="text-xl font-bold text-white">DigitaTemple</p>
                            <p id="review-title" class="text-amber-500 text-sm">SEO Strategist</p>
                        </div>

                        <!-- Avatar Stack & Navigation -->
                        <div class="flex items-center space-x-4">
                            <div class="testimonial-avatar-stack flex -space-x-4 border-2 border-gray-800 rounded-full p-1 bg-gray-700">
                                <!-- Avatars will be injected here by JavaScript -->
                            </div>
                            
                            <div class="flex space-x-2">
                                <button id="prev-review" class="w-10 h-10 bg-gray-700 text-white rounded-full hover:bg-amber-500 hover:text-gray-900 transition flex items-center justify-center">
                                    <i class="fas fa-arrow-left"></i>
                                </button>
                                <button id="next-review" class="w-10 h-10 bg-gray-700 text-white rounded-full hover:bg-amber-500 hover:text-gray-900 transition flex items-center justify-center">
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Featured Testimonial Image -->
                <div class="testimonial-image-wrapper flex justify-center lg:justify-start relative">
                    <div class="w-80 h-80 md:w-96 md:h-96 relative">
                        <!-- Background Circle for effect -->
                        <div class="absolute inset-0 bg-amber-500 opacity-20 rounded-full transform scale-110"></div>
                        <!-- Main Image Container -->
                        <div class="relative w-full h-full rounded-full border-8 border-amber-500 overflow-hidden shadow-2xl">
                            <img id="featured-image" 
                                src="https://digisandesh.store/img/Team1.png" 
                                alt="Featured Customer" 
                                class="w-full h-full object-cover"
                                onerror="this.onerror=null; this.src='https://placehold.co/400x400/FFC300/1e1e1e?text=Happy+User';"
                            >
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <!-- Footer Section -->
    <footer class="bg-secondary-dark text-white py-12 border-t border-gray-700">
        <div class="container mx-auto max-w-7xl text-center px-4">
            <h2 class="text-3xl font-bold mb-4 text-amber-500">ToolsBySoftpool.in</h2>
            <p class="max-w-3xl mx-auto text-gray-400 text-sm leading-relaxed mb-8">ToolsBySoftpool.in is an innovative SaaS platform by Softpool Technologies, providing easy, reliable, and efficient online subscription tools.</p>
            
            <div class="h-px bg-gray-700 w-full md:w-2/3 mx-auto mb-8"></div>
            
            <ul class="flex justify-center space-x-6 flex-wrap text-sm mb-8 font-semibold">
                <!-- Links updated to use new modal data keys -->
                <li><a href="#" data-policy="about" class="policy-link text-gray-400 hover:text-amber-500 transition duration-300">About Us</a></li>
                <li><a href="#" data-policy="terms" class="policy-link text-gray-400 hover:text-amber-500 transition duration-300">Terms</a></li>
                <li><a href="#" data-policy="refund" class="policy-link text-gray-400 hover:text-amber-500 transition duration-300">Refund Policy</a></li>
                <li><a href="#" data-policy="privacy" class="policy-link text-gray-400 hover:text-amber-500 transition duration-300">Privacy Policy</a></li>
                <li><a href="#" data-policy="contact" class="policy-link text-gray-400 hover:text-amber-500 transition duration-300">Contact</a></li>
            </ul>
            
            <!-- Social Icons -->
            <div class="flex justify-center space-x-6 mb-8 text-xl">
                <a href="#" class="text-gray-400 hover:text-amber-500 transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-gray-400 hover:text-amber-500 transition"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-gray-400 hover:text-amber-500 transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-gray-400 hover:text-amber-500 transition"><i class="fab fa-linkedin-in"></i></a>
            </div>

            <p class="text-gray-500 text-xs mt-4">&copy; 2018-2025 Softpool Technologies. All rights reserved.</p>
        </div>
    </footer>

    <!-- WhatsApp Widget -->
    <!-- Updated WhatsApp number based on Contact Policy data -->
    <div class="fixed bottom-6 right-6 z-50">
        <a href="https://wa.me/919385661495?text=Hello%20ToolsBySoftpool,%20I%20have%20a%20question%20about%20your%20services." target="_blank" aria-label="Chat on WhatsApp" class="w-14 h-14 bg-green-500 text-white rounded-full flex items-center justify-center text-3xl shadow-2xl transition duration-300 hover:scale-110">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- Policy Modal (Popup) Structure -->
    <div id="policy-modal" class="modal-overlay">
        <div class="modal-content-box">
            <button id="close-modal" class="absolute top-4 right-4 text-gray-400 hover:text-amber-500 text-3xl transition" aria-label="Close Policy Modal">
                &times;
            </button>
            <h3 id="modal-title" class="text-4xl font-extrabold mb-6 text-white border-b border-gray-700 pb-3"></h3>
            <div id="modal-body" class="text-gray-300 space-y-4 leading-relaxed text-sm md:text-base">
                <!-- Content will be injected here by JavaScript -->
            </div>
        </div>
    </div>

    <!-- JavaScript for Dynamic Functionality -->
    <script>
        // Custom Toast Notification function (Replaces alert())
        function showToast(message) {
            const toast = document.getElementById('custom-toast');
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // --- Testimonial Carousel Logic ---
        const testimonials = [
            { id: 0, text: "Seller was polite, fast and understanding... answered all of my questions with patience and care, highly recommended.", author: "DigitaTemple", title: "SEO Strategist", avatar: "https://digisandesh.store/img/Team1.png", mainImage: "https://digisandesh.store/img/Team1.png" },
            { id: 1, text: "Unbelievable value for money! The uptime is truly 99.9%, and the support team resolves issues instantly. A must-have for every digital marketer.", author: "Ravi Sharma", title: "Freelance SEO Expert", avatar: "https://digisandesh.store/img/Team2.png", mainImage: "https://digisandesh.store/img/Team2.png" },
            { id: 2, text: "The one-click access is a game-changer. No annoying extensions or complex setup. I access Ahrefs and Semrush every day without fail.", author: "Priya Singh", title: "Content Manager", avatar: "https://digisandesh.store/img/Team3.png", mainImage: "https://digisandesh.store/img/Team3.png" },
            { id: 3, text: "I run a small agency, and the Power User plan saves us thousands monthly. Highly professional and secure service. ToolsBySoftpool is our secret weapon.", author: "Akash Patel", title: "Agency Owner", avatar: "https://digisandesh.store/img/Team4.png", mainImage: "https://digisandesh.store/img/Team4.png" },
            { id: 4, text: "Excellent customer service! I had an issue late at night, and they responded and fixed it within 10 minutes. Top-tier support.", author: "Noor Khan", title: "Blogger", avatar: "https://digisandesh.store/img/Team5.png", mainImage: "https://digisandesh.store/img/Team5.png" },
            { id: 5, text: "Best platform for cheap Ahrefs account access. Reliable, fast, and constantly adding new tools. Highly recommend for new businesses.", author: "Vivek Dutta", title: "Startup Founder", avatar: "https://digisandesh.store/img/Team6.png", mainImage: "https://digisandesh.store/img/Team6.png" },
        ];

        let currentReviewIndex = 0;

        const reviewTextElement = document.getElementById('review-text');
        const reviewAuthorElement = document.getElementById('review-author');
        const reviewTitleElement = document.getElementById('review-title');
        const featuredImageElement = document.getElementById('featured-image');
        const avatarStackElement = document.querySelector('.testimonial-avatar-stack');
        const prevReviewButton = document.getElementById('prev-review');
        const nextReviewButton = document.getElementById('next-review');

        function updateReview(index) {
            const review = testimonials[index];
            if (!review) return;

            reviewTextElement.textContent = review.text.replace('ToolsSandesh', 'ToolsBySoftpool'); // Ensure name is updated
            reviewAuthorElement.textContent = review.author;
            reviewTitleElement.textContent = review.title;
            
            featuredImageElement.src = review.mainImage;
            featuredImageElement.onerror = function() {
                this.src = 'https://placehold.co/400x400/FFC300/1e1e1e?text=Happy+User';
            };

            document.querySelectorAll('.testimonial-avatar').forEach(img => {
                img.classList.remove('active');
            });
            const activeAvatar = document.querySelector(`.testimonial-avatar[data-index="${index}"]`);
            if (activeAvatar) {
                activeAvatar.classList.add('active');
            }
        }

        function setupAvatars() {
            avatarStackElement.innerHTML = '';
            testimonials.forEach((review, index) => {
                const img = document.createElement('img');
                img.src = review.avatar;
                img.alt = review.author;
                img.classList.add('w-10', 'h-10', 'rounded-full', 'object-cover', 'ring-2', 'ring-gray-700', 'hover:ring-amber-500', 'testimonial-avatar');
                img.setAttribute('data-index', index);

                img.onerror = function() {
                    this.src = 'https://placehold.co/40x40/3a3a3a/FFC300?text=' + review.author.charAt(0);
                    this.style.backgroundColor = 'var(--secondary-dark)';
                    this.style.color = 'var(--accent-gold)';
                };

                img.addEventListener('click', () => {
                    currentReviewIndex = index;
                    updateReview(currentReviewIndex);
                });

                avatarStackElement.appendChild(img);
            });
            updateReview(currentReviewIndex); 
        }
        
        prevReviewButton.addEventListener('click', () => {
            currentReviewIndex = (currentReviewIndex - 1 + testimonials.length) % testimonials.length;
            updateReview(currentReviewIndex);
        });

        nextReviewButton.addEventListener('click', () => {
            currentReviewIndex = (currentReviewIndex + 1) % testimonials.length;
            updateReview(currentReviewIndex);
        });

        document.addEventListener("DOMContentLoaded", setupAvatars);

        // --- "Get Started" Button Logic ---
        document.querySelector('.hero-section .hero-button').addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = 'https://app.toolsbysoftpool.in/signup';
        });


        // --- Policy Modal Logic ---
        const policyContent = {
            'about': {
                title: "About ToolsBySoftpool.in",
                body: `<p><strong>ToolsBySoftpool.in</strong> is an innovative SaaS platform created by Softpool Technologies, designed to provide easy, reliable, and efficient online subscription-based tools for individuals, creators, and businesses.</p>
                       <p>Developed and operated by Manopriyan P. Our goal is to help users access powerful online utilities through a seamless subscription experience, ensuring productivity, speed, and simplicity without technical complexity.</p>
                       <p>Backed by Softpool Technologies, a growing digital solutions company with expertise in software development, web technologies, and digital transformation, ToolsBySoftpool.in is built with quality, security, and performance in mind.</p>
                       <h4 class="text-xl font-bold text-amber-500 mt-6 mb-2">Our Mission</h4>
                       <p>To make advanced digital tools accessible to everyone through simple, affordable, subscription-based online services.</p>
                       <h4 class="text-xl font-bold text-amber-500 mt-6 mb-2">Our Vision</h4>
                       <p>To become one of India's most trusted platforms for online utility tools and subscription-based solutions.</p>
                       <h4 class="text-xl font-bold text-amber-500 mt-6 mb-2">Why Choose ToolsBySoftpool?</h4>
                       <ul class="list-disc list-inside space-y-2 ml-4">
                           <li>Easy-to-use online tools</li>
                           <li>Fast and secure platform</li>
                           <li>Reliable support</li>
                           <li>Affordable subscription plans</li>
                           <li>Built and backed by industry professionals</li>
                       </ul>
                       <p class="mt-4">ToolsBySoftpool.in — A product of Softpool Technologies.</p>`
            },
            'contact': {
                title: "Contact Us",
                body: `<p>We’re here to help you with any questions, support needs, or service-related concerns.</p>
                       <ul class="list-disc list-inside space-y-2 ml-4">
                           <li><strong>Email:</strong> <a href="mailto:mail@softpooltech.in" class="text-amber-500 hover:underline">mail@softpooltech.in</a></li>
                           <li><strong>Phone:</strong> <a href="tel:+919385661495" class="text-amber-500 hover:underline">+91 93856 61495</a></li>
                           <li><strong>Business Hours:</strong> Monday – Friday (9:00 AM – 6:00 PM IST)</li>
                       </ul>
                       <h4 class="text-xl font-bold text-amber-500 mt-6 mb-2">Registered Address:</h4>
                       <address class="not-italic text-gray-400 space-y-1">
                           <p>Softpool Technologies</p>
                           <p>No:1/222 Softpool Technologies</p>
                           <p>Rajaji Salai, Pudupakkam</p>
                           <p>Inside Lakshya Gardens</p>
                           <p>Kelambakkam, Chennai</p>
                           <p>Tamil Nadu 603103</p>
                       </address>
                       <p class="mt-4">ToolsBySoftpool.in is a product of Softpool Technologies.</p>`
            },
            'terms': {
                title: "Terms & Conditions (Last Updated: November 2025)",
                body: `<p>These Terms & Conditions govern your use of ToolsBySoftpool.in, a product owned and operated by Softpool Technologies. By accessing, browsing, registering, or purchasing a subscription on the Platform, you agree to these Terms.</p>
                       <ol class="list-decimal list-inside space-y-3 ml-4">
                           <li><strong>Account Registration</strong>
                               <ul class="list-disc list-inside ml-4"><li>Users must create an account using email or phone.</li><li>You must provide accurate and updated information.</li><li>You are responsible for activities under your account.</li></ul>
                           </li>
                           <li><strong>Subscription & Access</strong>
                               <ul class="list-disc list-inside ml-4"><li>ToolsBySoftpool.in offers digital tools via paid subscriptions.</li><li>Access is only for the subscribed period.</li><li>Sharing or reselling access is prohibited.</li></ul>
                           </li>
                           <li><strong>Payments</strong>
                               <ul class="list-disc list-inside ml-4"><li>Payments are securely processed through PhonePe.</li><li>Fees must be paid in advance.</li><li>Subscription activates only after successful payment.</li></ul>
                           </li>
                           <li><strong>No Refund Policy</strong>
                               <ul class="list-disc list-inside ml-4"><li>No refunds after purchase.</li><li>Refund only if the service is completely non-functional for 24 hours or more, confirmed by our team.</li></ul>
                           </li>
                           <li><strong>User Obligations</strong>
                               <p>You must not: Use the platform for illegal activity, Reverse-engineer or misuse tools, Interfere with platform security.</p>
                           </li>
                           <li><strong>Intellectual Property:</strong> All content belongs to Softpool Technologies. You receive limited usage rights and may not copy or redistribute content.</li>
                           <li><strong>Third-Party Links:</strong> We are not responsible for external websites or their policies.</li>
                           <li><strong>Limitation of Liability:</strong> The platform is provided “as is”. We are not liable for downtime or external network issues.</li>
                           <li><strong>Indemnification:</strong> You agree to indemnify Softpool Technologies from claims arising from misuse or breach of Terms.</li>
                           <li><strong>Governing Law:</strong> Governed by Indian law. Disputes fall under Chennai, Tamil Nadu jurisdiction.</li>
                           <li><strong>Contact Information:</strong> Email: mail@softpooltech.in | Phone: +91 93856 61495</li>
                       </ol>`
            },
            'privacy': {
                title: "Privacy Policy (Last Updated: November 2025)",
                body: `<p>ToolsBySoftpool.in, owned by Softpool Technologies, is committed to protecting your privacy.</p>
                       <ol class="list-decimal list-inside space-y-3 ml-4">
                           <li><strong>Information We Collect:</strong> Name, Email, Phone Number, Login and usage details, Device/IP information.</li>
                           <li><strong>How We Use Your Information:</strong> To create and manage your account, provide subscription services, communicate updates, improve user experience, and for security and fraud prevention. We do not sell your data.</li>
                           <li><strong>Payment Information:</strong> Payments handled by PhonePe. We do not store your bank/card details.</li>
                           <li><strong>Data Security:</strong> We use reasonable security practices to protect your data.</li>
                           <li><strong>User Rights:</strong> You may request data correction, deletion, or access. Email: <a href="mailto:mail@softpooltech.in" class="text-amber-500 hover:underline">mail@softpooltech.in</a></li>
                           <li><strong>Cookies & Analytics:</strong> Used to improve website performance and usage insights.</li>
                           <li><strong>Children’s Privacy:</strong> Not intended for users under 13 years old.</li>
                           <li><strong>Changes to Policy:</strong> Policy may be updated; continued use means acceptance.</li>
                       </ol>`
            },
            'refund': {
                title: "Refund & Cancellation Policy (Last Updated: November 2025)",
                body: `<ol class="list-decimal list-inside space-y-3 ml-4">
                           <li><strong>No Refund Policy:</strong>
                               <p>All subscription purchases are final. No refunds after access is granted.</p>
                           </li>
                           <li><strong>Service Downtime Exception:</strong>
                               <p>Refund may be considered only if the service is completely non-functional for **24 consecutive hours** and is verified by our technical team. Partial downtime or device issues do not qualify.</p>
                           </li>
                           <li><strong>Cancellation:</strong>
                               <p>You may cancel anytime. No refunds for unused subscription time.</p>
                           </li>
                           <li><strong>Refund Contact:</strong>
                               <p>Email: <a href="mailto:mail@softpooltech.in" class="text-amber-500 hover:underline">mail@softpooltech.in</a> | Phone: <a href="tel:+919385661495" class="text-amber-500 hover:underline">+91 93856 61495</a></p>
                           </li>
                       </ol>`
            }
        };

        const policyModal = document.getElementById('policy-modal');
        const modalTitle = document.getElementById('modal-title');
        const modalBody = document.getElementById('modal-body');
        const closeModalButton = document.getElementById('close-modal');

        function openPolicyModal(policyName) {
            const content = policyContent[policyName];
            if (!content) return;

            modalTitle.textContent = content.title;
            modalBody.innerHTML = content.body; 

            policyModal.classList.add('open');
            document.body.style.overflow = 'hidden'; 
        }

        function closePolicyModal() {
            policyModal.classList.remove('open');
            document.body.style.overflow = ''; 
        }

        document.querySelectorAll('.policy-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const policy = e.currentTarget.getAttribute('data-policy');
                openPolicyModal(policy);
            });
        });

        closeModalButton.addEventListener('click', closePolicyModal);
        policyModal.addEventListener('click', (e) => {
            if (e.target === policyModal) {
                closePolicyModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && policyModal.classList.contains('open')) {
                closePolicyModal();
            }
        });
    </script>
</body>
</html>