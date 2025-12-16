<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayrollPro | Modern Payroll Management System</title>
    <meta name="description" content="Streamline your payroll processing with PayrollPro. Automated calculations, tax compliance, and real-time reporting for businesses of all sizes.">
    <meta name="keywords" content="payroll, HR software, payroll management, employee management, salary processing">
    <meta name="author" content="PayrollPro">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    
    <style>
        :root {
            --primary-50: #eff6ff;
            --primary-100: #dbeafe;
            --primary-200: #bfdbfe;
            --primary-300: #93c5fd;
            --primary-400: #60a5fa;
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --primary-700: #1d4ed8;
            --primary-800: #1e40af;
            --primary-900: #1e3a8a;
            
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            
            --success-500: #10b981;
            --warning-500: #f59e0b;
            --error-500: #ef4444;
            
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: var(--gray-800);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--gray-100);
            z-index: 1000;
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: var(--shadow-lg);
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-600);
        }

        .logo-icon {
            width: 2.5rem;
            height: 2.5rem;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        .nav-link {
            color: var(--gray-700);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary-600);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -0.25rem;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-500);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            padding: 0.625rem 1.5rem;
            border-radius: var(--radius-lg);
            font-weight: 500;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            color: white;
            box-shadow: var(--shadow-md);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-secondary {
            background: white;
            color: var(--primary-600);
            border: 2px solid var(--primary-100);
        }

        .btn-secondary:hover {
            background: var(--primary-50);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            padding: 12rem 0 8rem;
            position: relative;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                rgba(59, 130, 246, 0.05) 0%, 
                rgba(29, 78, 216, 0.05) 100%);
            z-index: -1;
        }

        .hero-content {
            max-width: 48rem;
            margin: 0 auto;
            text-align: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--primary-50);
            color: var(--primary-700);
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 2rem;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.1;
            color: var(--gray-900);
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--gray-900), var(--primary-700));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--gray-600);
            margin-bottom: 3rem;
            max-width: 40rem;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 4rem;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 4rem;
            margin-top: 4rem;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-600);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Features Section */
        .section {
            padding: 6rem 0;
        }

        .section-header {
            text-align: center;
            max-width: 48rem;
            margin: 0 auto 4rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: var(--gray-600);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            background: white;
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-200);
        }

        .feature-icon {
            width: 3rem;
            height: 3rem;
            background: var(--primary-50);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            color: var(--primary-600);
            font-size: 1.5rem;
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 1rem;
        }

        .feature-description {
            color: var(--gray-600);
            line-height: 1.7;
        }

        /* Demo Section */
        .demo {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-800));
            color: white;
            padding: 6rem 0;
            border-radius: var(--radius-2xl);
            margin: 4rem auto;
            position: relative;
            overflow: hidden;
        }

        .demo::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .demo-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 48rem;
            margin: 0 auto;
        }

        .demo-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .demo-subtitle {
            font-size: 1.125rem;
            opacity: 0.9;
            margin-bottom: 3rem;
        }

        /* Testimonials */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .testimonial-card {
            background: white;
            border-radius: var(--radius-xl);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-100);
        }

        .testimonial-content {
            color: var(--gray-700);
            font-style: italic;
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            background: var(--primary-100);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-600);
            font-weight: 600;
        }

        .author-info h4 {
            font-weight: 600;
            color: var(--gray-900);
        }

        .author-info p {
            color: var(--gray-600);
            font-size: 0.875rem;
        }

        /* Pricing */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .pricing-card {
            background: white;
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            box-shadow: var(--shadow-md);
            border: 2px solid var(--gray-100);
            transition: all 0.3s ease;
            position: relative;
        }

        .pricing-card.featured {
            border-color: var(--primary-500);
            transform: scale(1.05);
            box-shadow: var(--shadow-xl);
        }

        .pricing-card.featured .pricing-badge {
            background: var(--primary-500);
            color: white;
        }

        .pricing-badge {
            position: absolute;
            top: -0.75rem;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary-100);
            color: var(--primary-700);
            padding: 0.5rem 1.5rem;
            border-radius: var(--radius-full);
            font-size: 0.875rem;
            font-weight: 600;
        }

        .pricing-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .pricing-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .pricing-description {
            color: var(--gray-600);
            font-size: 0.95rem;
        }

        .pricing-price {
            text-align: center;
            margin-bottom: 2rem;
        }

        .price-amount {
            font-size: 3rem;
            font-weight: 700;
            color: var(--gray-900);
        }

        .price-period {
            color: var(--gray-600);
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 2rem;
        }

        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            color: var(--gray-700);
        }

        .pricing-features li::before {
            content: '✓';
            color: var(--success-500);
            font-weight: bold;
        }

        /* Footer */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section h3 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: var(--gray-400);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid var(--gray-800);
            padding-top: 2rem;
            text-align: center;
            color: var(--gray-400);
            font-size: 0.875rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-cta {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-links {
                display: none;
            }
            
            .hero-stats {
                gap: 2rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* Accessibility */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        :focus-visible {
            outline: 2px solid var(--primary-500);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="/" class="logo">
                <div class="logo-icon">P</div>
                <span>PayrollPro</span>
            </a>
            
            <ul class="nav-links">
                <li><a href="#features" class="nav-link">Features</a></li>
                <li><a href="#pricing" class="nav-link">Pricing</a></li>
                <li><a href="#testimonials" class="nav-link">Testimonials</a></li>
                <li><a href="#demo" class="nav-link">Demo</a></li>
                <li><a href="{{ route('login') }}" class="nav-link">Sign In</a></li>
            </ul>
            
            <div class="nav-buttons">
                <a href="{{ route('login') }}" class="btn btn-secondary">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="container hero-content animate-fade-in-up">
            <div class="hero-badge">
                <span>✨</span>
                Trusted by 5,000+ businesses worldwide
            </div>
            
            <h1 class="hero-title">
                Modern Payroll Management,<br>
                Simplified for Everyone
            </h1>
            
            <p class="hero-subtitle">
                Automate payroll processing, ensure tax compliance, and empower your HR team with 
                our all-in-one payroll solution. Built for businesses of all sizes.
            </p>
            
            <div class="hero-cta">
                <a href="{{ route('register') }}" class="btn btn-primary">
                    Start Free Trial
                    <span>→</span>
                </a>
                <a href="#demo" class="btn btn-secondary">
                    Watch Demo
                    <span>▶</span>
                </a>
            </div>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">99.9%</div>
                    <div class="stat-label">Uptime Guarantee</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">5 min</div>
                    <div class="stat-label">Average Setup Time</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Customer Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" id="features">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Everything You Need in One Platform</h2>
                <p class="section-subtitle">Streamline your payroll process with our comprehensive suite of tools</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3 class="feature-title">Automated Payroll</h3>
                    <p class="feature-description">
                        Process payroll in minutes with automated calculations, tax filings, 
                        and direct deposits. Reduce errors and save time.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3 class="feature-title">Real-time Analytics</h3>
                    <p class="feature-description">
                        Get insights into your payroll expenses, overtime trends, 
                        and workforce costs with interactive dashboards and reports.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3 class="feature-title">Bank-level Security</h3>
                    <p class="feature-description">
                        Enterprise-grade security with 256-bit encryption, 
                        SOC 2 compliance, and regular security audits to protect your data.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">⚖️</div>
                    <h3 class="feature-title">Tax Compliance</h3>
                    <p class="feature-description">
                        Stay compliant with automatic tax calculations, filings, 
                        and updates for federal, state, and local regulations.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3 class="feature-title">Employee Self-Service</h3>
                    <p class="feature-description">
                        Empower employees with access to payslips, tax documents, 
                        and benefits information through a secure portal.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">🔄</div>
                    <h3 class="feature-title">Seamless Integration</h3>
                    <p class="feature-description">
                        Connect with your existing HR, accounting, and time tracking 
                        systems through our robust API and pre-built integrations.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo Section -->
    <section class="demo" id="demo">
        <div class="container demo-content">
            <h2 class="demo-title">See PayrollPro in Action</h2>
            <p class="demo-subtitle">
                Watch how PayrollPro transforms payroll management from a chore 
                into a strategic advantage for your business.
            </p>
            <a href="#" class="btn btn-primary" style="background: white; color: var(--primary-700);">
                Watch Product Demo
                <span>▶</span>
            </a>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section" id="testimonials">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Trusted by Industry Leaders</h2>
                <p class="section-subtitle">See what our customers have to say about PayrollPro</p>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        "PayrollPro cut our payroll processing time by 70%. The automation 
                        and compliance features are game-changers for our growing team."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">SC</div>
                        <div class="author-info">
                            <h4>Sarah Chen</h4>
                            <p>CFO, TechGrowth Inc.</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        "The employee self-service portal reduced HR inquiries by 80%. 
                        Our team loves the transparency and ease of access."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">MJ</div>
                        <div class="author-info">
                            <h4>Michael Johnson</h4>
                            <p>HR Director, RetailCorp</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        "As a small business owner, PayrollPro gave me peace of mind 
                        with tax compliance. It's intuitive, reliable, and saves me hours each month."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">RD</div>
                        <div class="author-info">
                            <h4>Robert Davis</h4>
                            <p>Owner, Davis Consulting</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section class="section" id="pricing">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Simple, Transparent Pricing</h2>
                <p class="section-subtitle">Choose the plan that fits your business needs</p>
            </div>
            
            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-badge">Starter</div>
                    <div class="pricing-header">
                        <h3 class="pricing-title">For Small Teams</h3>
                        <p class="pricing-description">Perfect for businesses with up to 10 employees</p>
                    </div>
                    <div class="pricing-price">
                        <div class="price-amount">$29</div>
                        <div class="price-period">per month</div>
                    </div>
                    <ul class="pricing-features">
                        <li>Up to 10 employees</li>
                        <li>Basic payroll processing</li>
                        <li>Tax filing for one state</li>
                        <li>Email support</li>
                        <li>Basic reports</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-secondary w-full">Get Started</a>
                </div>
                
                <div class="pricing-card featured">
                    <div class="pricing-badge">Most Popular</div>
                    <div class="pricing-header">
                        <h3 class="pricing-title">Professional</h3>
                        <p class="pricing-description">Ideal for growing businesses</p>
                    </div>
                    <div class="pricing-price">
                        <div class="price-amount">$79</div>
                        <div class="price-period">per month</div>
                    </div>
                    <ul class="pricing-features">
                        <li>Up to 50 employees</li>
                        <li>Advanced payroll automation</li>
                        <li>Multi-state tax filing</li>
                        <li>Priority support</li>
                        <li>Advanced analytics</li>
                        <li>API access</li>
                        <li>HR integrations</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-primary w-full">Try Free for 14 Days</a>
                </div>
                
                <div class="pricing-card">
                    <div class="pricing-badge">Enterprise</div>
                    <div class="pricing-header">
                        <h3 class="pricing-title">For Large Organizations</h3>
                        <p class="pricing-description">Custom solutions for enterprises</p>
                    </div>
                    <div class="pricing-price">
                        <div class="price-amount">Custom</div>
                        <div class="price-period">tailored pricing</div>
                    </div>
                    <ul class="pricing-features">
                        <li>Unlimited employees</li>
                        <li>Full automation suite</li>
                        <li>Global tax compliance</li>
                        <li>24/7 dedicated support</li>
                        <li>Custom integrations</li>
                        <li>On-premise deployment</li>
                        <li>SLA guarantee</li>
                    </ul>
                    <a href="#contact" class="btn btn-secondary w-full">Contact Sales</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div class="container">
            <div class="demo" style="margin: 0;">
                <div class="demo-content">
                    <h2 class="demo-title">Ready to Transform Your Payroll?</h2>
                    <p class="demo-subtitle">
                        Join thousands of businesses that trust PayrollPro with their payroll processing.
                        Start your free trial today.
                    </p>
                    <div class="hero-cta" style="margin-bottom: 0;">
                        <a href="{{ route('register') }}" class="btn btn-primary" style="background: white; color: var(--primary-700);">
                            Start Free Trial
                            <span>→</span>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-secondary" style="background: transparent; border: 2px solid white; color: white;">
                            Sign In
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <a href="/" class="logo" style="color: white; margin-bottom: 1.5rem; display: inline-block;">
                        <div class="logo-icon">P</div>
                        <span>PayrollPro</span>
                    </a>
                    <p style="color: var(--gray-400); margin-bottom: 1.5rem;">
                        Modern payroll management for modern businesses.
                    </p>
                </div>
                
                <div class="footer-section">
                    <h3>Product</h3>
                    <ul class="footer-links">
                        <li><a href="#features">Features</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#demo">Demo</a></li>
                        <li><a href="#">API Documentation</a></li>
                        <li><a href="#">Status</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Company</h3>
                    <ul class="footer-links">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Press</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Legal</h3>
                    <ul class="footer-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                        <li><a href="#">GDPR</a></li>
                        <li><a href="#">Compliance</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 PayrollPro. All rights reserved.</p>
                <p style="margin-top: 0.5rem; font-size: 0.75rem; color: var(--gray-500);">
                    PayrollPro is a registered trademark. All other trademarks are property of their respective owners.
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar scroll effect
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Intersection Observer for animations
            const observerOptions = {
                threshold: 0.1,