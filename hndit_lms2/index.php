<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HNDIT LMS — Higher National Diploma in Information Technology, ATI Kegalle. Access course materials, assignments, and announcements.">
    <title>HNDIT LMS - Kegalle</title>
    <link rel="icon" type="image/png" href="assets/images/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="landing-page">
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

    <!-- Public Navbar -->
    <header class="public-navbar" id="publicNavbar">
        <a href="index.php" class="public-nav-logo">
            <i class="fas fa-graduation-cap"></i> HNDIT LMS
        </a>

        <button class="public-nav-toggle" id="publicNavToggle" aria-label="Toggle menu" aria-expanded="false">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="public-nav-links" id="publicNavLinks" role="list">
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#how-it-works">How It Works</a></li>
            <li><a href="#programs">Programs</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="https://hndit-kegalle.blogspot.com" target="_blank"><i class="fas fa-blog"></i> Study Blog</a></li>
        </ul>

        <div class="public-nav-actions">
            
            <a href="login.php" class="lms-btn lms-btn-primary" style="flex:unset;min-width:unset;padding:10px 20px;font-size:0.88rem;">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="login.php" class="lms-btn lms-btn-primary lms-btn-mobile" style="flex:unset;min-width:unset;padding:8px 14px;font-size:0.82rem;">
                <i class="fas fa-sign-in-alt"></i>
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="landing-hero" id="home">
        <div class="slider-container">
            <div class="parallax-wrapper">
                <div class="slide active" style="background-image:url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1920&q=80');"></div>
                <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1920&q=80');"></div>
            </div>
            <div class="slider-overlay"></div>
        </div>

        <div class="landing-slider-dots" id="landingSliderDots" role="tablist" aria-label="Hero slideshow"></div>

        <a href="#features" class="scroll-hint" aria-label="Scroll to features">
            <span>Explore</span>
            <i class="fas fa-chevron-down"></i>
        </a>

        <div class="landing-content">
            <div class="lms-laptop-icon">
                <svg viewBox="0 0 180 120" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
                    <rect x="30" y="12" width="120" height="82" rx="10" stroke="#60a5fa" stroke-width="8" fill="rgba(0,0,0,0.35)"/>
                    <path d="M8 94h164c4 0 8 3 8 7v2H4v-2c0-4 4-7 8-7z" fill="#60a5fa"/>
                    <path d="M4 103c0 5 8 9 20 9h132c12 0 20-4 20-9H4z" fill="#60a5fa"/>
                    <line x1="8" y1="102" x2="172" y2="102" stroke="#3b82f6" stroke-width="2"/>
                </svg>
            </div>
            <div class="lms-subtitle">HNDIT LMS KEGALLE</div>
            <h1 class="lms-title">Welcome to <span class="gradient-text">HNDIT LMS</span></h1>
            <p class="lms-desc">
                A comprehensive Learning Management System for Higher National Diploma in Information Technology students and lecturers at ATI Kegalle.
            </p>
            <div class="lms-buttons">
                <a href="login.php" class="lms-btn lms-btn-primary"><i class="fas fa-sign-in-alt"></i> Login to Dashboard</a>
                <a href="register.php" class="lms-btn lms-btn-secondary"><i class="fas fa-user-plus"></i> Create Account</a>
                <a href="https://hndit-kegalle.blogspot.com" target="_blank" class="lms-btn lms-btn-secondary"><i class="fas fa-blog"></i> Study Blog</a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="landing-section" id="features">
        <div class="section-inner">
            <div class="section-header reveal">
                <span class="section-label">Platform Features</span>
                <h2 class="section-title">Everything You Need to Succeed</h2>
                <p class="section-desc">Access lectures, submit assignments, track grades, and stay updated — all in one modern portal.</p>
            </div>
            <div class="features-grid">
                <div class="glass-panel feature-card reveal reveal-delay-1">
                    <div class="feature-icon"><i class="fas fa-book-open"></i></div>
                    <h3>Course Materials</h3>
                    <p>Browse lecture notes, slides, and resources organized by semester and subject code.</p>
                </div>
                <div class="glass-panel feature-card reveal reveal-delay-2">
                    <div class="feature-icon"><i class="fas fa-tasks"></i></div>
                    <h3>Assignments</h3>
                    <p>View deadlines, download briefs, and upload submissions directly through the portal.</p>
                </div>
                <div class="glass-panel feature-card reveal reveal-delay-3">
                    <div class="feature-icon"><i class="fas fa-bullhorn"></i></div>
                    <h3>Announcements</h3>
                    <p>Stay informed with real-time updates from lecturers and the administration.</p>
                </div>
                <div class="glass-panel feature-card reveal reveal-delay-4">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Results & GPA</h3>
                    <p>Track your academic performance, view marks, and monitor your semester GPA.</p>
                </div>
                <div class="glass-panel feature-card reveal reveal-delay-5">
                    <div class="feature-icon"><i class="fas fa-award"></i></div>
                    <h3>Mahapola Scholarship</h3>
                    <p>Get comprehensive eligibility details, application steps, updates, and downloadable forms.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section class="landing-section alt-bg" id="about">
        <div class="section-inner about-split">
            <div class="about-content reveal">
                <span class="section-label">About HNDIT</span>
                <h3>Empowering Future IT Professionals</h3>
                <p>
                    The Higher National Diploma in Information Technology (HNDIT) at Advanced Technological Institute, Kegalle
                    prepares students with hands-on skills in software development, networking, databases, and web technologies.
                </p>
                <p>
                    This LMS portal connects students and lecturers in a seamless digital environment — making learning
                    accessible, organized, and efficient.
                </p>
                <ul class="about-list">
                    <li><i class="fas fa-check-circle"></i> SLIATE-accredited HNDIT program</li>
                    <li><i class="fas fa-check-circle"></i> 4-semester structured curriculum</li>
                    <li><i class="fas fa-check-circle"></i> Industry-focused practical training</li>
                    <li><i class="fas fa-check-circle"></i> Digital-first learning experience</li>
                </ul>
                <a href="register.php" class="glass-btn"><i class="fas fa-user-plus"></i> Join as Student</a>
            </div>
            <div class="about-image reveal reveal-delay-2" style="background-image:url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80');"></div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="landing-section" id="how-it-works">
        <div class="section-inner">
            <div class="section-header reveal">
                <span class="section-label">Getting Started</span>
                <h2 class="section-title">How It Works</h2>
                <p class="section-desc">Get up and running in minutes — from registration to accessing your course materials.</p>
            </div>
            <div class="steps-grid">
                <div class="glass-panel step-card reveal reveal-delay-1">
                    <div class="step-num">1</div>
                    <h3>Create Account</h3>
                    <p>Register with your student details and SLIATE registration number.</p>
                </div>
                <div class="glass-panel step-card reveal reveal-delay-2">
                    <div class="step-num">2</div>
                    <h3>Login to Portal</h3>
                    <p>Access your personalized dashboard with all semester resources.</p>
                </div>
                <div class="glass-panel step-card reveal reveal-delay-3">
                    <div class="step-num">3</div>
                    <h3>Explore Materials</h3>
                    <p>Browse lecture notes, slides, and resources by semester and subject.</p>
                </div>
                <div class="glass-panel step-card reveal reveal-delay-4">
                    <div class="step-num">4</div>
                    <h3>Submit & Track</h3>
                    <p>Upload assignments, view results, and stay on top of deadlines.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs -->
    <section class="landing-section" id="programs">
        <div class="section-inner">
            <div class="section-header reveal">
                <span class="section-label">Curriculum</span>
                <h2 class="section-title">Four Semesters of Excellence</h2>
                <p class="section-desc">A progressive journey from fundamentals to advanced IT specializations.</p>
            </div>
            <div class="sem-preview-grid">
                <a href="login.php" class="glass-panel sem-preview-card reveal reveal-delay-1" style="--sem-color:#3b82f6;">
                    <div class="sem-num">Module 01</div>
                    <h4>1st Semester</h4>
                    <p>Programming fundamentals, communication skills, and IT essentials.</p>
                </a>
                <a href="login.php" class="glass-panel sem-preview-card reveal reveal-delay-2" style="--sem-color:#10b981;">
                    <div class="sem-num">Module 02</div>
                    <h4>2nd Semester</h4>
                    <p>Object-oriented programming, databases, and web design basics.</p>
                </a>
                <a href="login.php" class="glass-panel sem-preview-card reveal reveal-delay-3" style="--sem-color:#f59e0b;">
                    <div class="sem-num">Module 03</div>
                    <h4>3rd Semester</h4>
                    <p>Advanced web development, networking, and software engineering.</p>
                </a>
                <a href="login.php" class="glass-panel sem-preview-card reveal reveal-delay-4" style="--sem-color:#8b5cf6;">
                    <div class="sem-num">Module 04</div>
                    <h4>4th Semester</h4>
                    <p>Project work, emerging technologies, and industry preparation.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="landing-section alt-bg">
        <div class="section-inner">
            <div class="stats-row reveal">
                <div class="glass-panel stat-block">
                    <div class="stat-num">4</div>
                    <div class="stat-label">Semesters</div>
                </div>
                <div class="glass-panel stat-block">
                    <div class="stat-num">24+</div>
                    <div class="stat-label">Subjects</div>
                </div>
                <div class="glass-panel stat-block">
                    <div class="stat-num">100%</div>
                    <div class="stat-label">Digital Access</div>
                </div>
                <div class="glass-panel stat-block">
                    <div class="stat-num">24/7</div>
                    <div class="stat-label">Portal Availability</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="landing-section">
        <div class="section-inner">
            <div class="cta-banner glass-panel reveal">
                <h2>Ready to Start Learning?</h2>
                <p>Log in to access your dashboard or create a new student account today.</p>
                <div class="lms-buttons" style="margin:0 auto;">
                    <a href="login.php" class="lms-btn lms-btn-primary"><i class="fas fa-sign-in-alt"></i> Student Login</a>
                    <a href="register.php" class="lms-btn lms-btn-secondary"><i class="fas fa-user-plus"></i> Register Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer" id="contact" role="contentinfo">
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="brand-logos">
                    <div class="brand-logo-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="brand-shield-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="brand-name">SLIATE <span>HNDIT</span></div>
                </div>
                <p class="brand-tagline">
                    Empowering the next generation of IT professionals with practical skills and industry-ready knowledge.
                </p>
                <div class="footer-social-row">
                    <a href="#" class="social-icon-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon-btn" aria-label="X / Twitter"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="social-icon-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon-btn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div>
                <h4 class="footer-col-title">Quick Links</h4>
                <ul class="footer-links-list">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-col-title">Contact Us</h4>
                <ul class="footer-contact-list">
                    <li>
                        <div class="contact-icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-text">Advanced Technological Institute,<br>Kegalle Road, Kegalle District.</div>
                    </li>
                    <li>
                        <div class="contact-icon-wrap"><i class="fas fa-phone-alt"></i></div>
                        <div class="contact-text"><a href="tel:0352222000">035 222 2000</a></div>
                    </li>
                    <li>
                        <div class="contact-icon-wrap"><i class="fas fa-envelope"></i></div>
                        <div class="contact-text"><a href="mailto:info@sliate.ac.lk">info@sliate.ac.lk</a></div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom-wrapper">
            <div class="footer-bottom-bar">
                <span class="footer-copyright">&copy; 2026 SLIATE HNDIT. All rights reserved.</span>
                <span class="footer-credit">
                    Built with <span class="heart">&#9829;</span> by
                    <span class="footer-credit-name">Ravindu</span>
                </span>
                <div class="footer-extra-links">
                    <a href="https://www.sliate.ac.lk" target="_blank" rel="noopener noreferrer">SLIATE</a>
                    <a href="https://www.sliate.ac.lk/kegalle" target="_blank" rel="noopener noreferrer">ATI Kegalle</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/slider.js"></script>
    <script src="assets/js/main.js"></script>

    <!-- Crosshair Cursor Animation -->
    <div id="ch-cursor">
        <div id="ch-line-h"></div>
        <div id="ch-line-v"></div>
        <div id="ch-circle"></div>
        <div id="ch-dot"></div>
    </div>

    <style>
        @media (pointer: fine) {
            *, *::before, *::after { cursor: none !important; }
        }

        #ch-cursor {
            display: none;
            position: fixed;
            top: 0; left: 0;
            pointer-events: none;
            z-index: 99999;
        }

        /* Horizontal line */
        #ch-line-h {
            position: fixed;
            top: 0; left: 0;
            width: 100vw;
            height: 1px;
            background: linear-gradient(to right,
                transparent 0%,
                rgba(244, 114, 182, 0) 30%,
                rgba(244, 114, 182, 0.45) 45%,
                rgba(244, 114, 182, 0.45) 55%,
                rgba(244, 114, 182, 0) 70%,
                transparent 100%
            );
            transform: translateY(0px);
            transition: opacity 0.2s ease;
            pointer-events: none;
        }

        /* Vertical line */
        #ch-line-v {
            position: fixed;
            top: 0; left: 0;
            width: 1px;
            height: 100vh;
            background: linear-gradient(to bottom,
                transparent 0%,
                rgba(244, 114, 182, 0) 30%,
                rgba(244, 114, 182, 0.45) 45%,
                rgba(244, 114, 182, 0.45) 55%,
                rgba(244, 114, 182, 0) 70%,
                transparent 100%
            );
            transform: translateX(0px);
            transition: opacity 0.2s ease;
            pointer-events: none;
        }

        /* Outer circle */
        #ch-circle {
            position: fixed;
            width: 32px;
            height: 32px;
            border: 1.5px solid rgba(244, 114, 182, 0.75);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.2s ease, height 0.2s ease, border-color 0.2s ease, opacity 0.2s ease;
            pointer-events: none;
        }

        /* Center dot */
        #ch-dot {
            position: fixed;
            width: 5px;
            height: 5px;
            background: #f472b6;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: transform 0.1s ease, background 0.2s ease;
            pointer-events: none;
        }

        /* Hover state */
        body.cursor-hover #ch-circle {
            width: 48px;
            height: 48px;
            border-color: rgba(244, 114, 182, 1);
        }
        body.cursor-hover #ch-dot {
            transform: translate(-50%, -50%) scale(1.8);
            background: #ec4899;
        }
        body.cursor-hover #ch-line-h,
        body.cursor-hover #ch-line-v {
            opacity: 0.4;
        }

        /* Click state */
        body.cursor-click #ch-circle {
            width: 22px;
            height: 22px;
            border-color: rgba(244, 114, 182, 1);
        }
        body.cursor-click #ch-dot {
            transform: translate(-50%, -50%) scale(0.5);
        }
    </style>

    <script>
        (function () {
            if (!window.matchMedia('(pointer: fine)').matches) return;

            const cursor  = document.getElementById('ch-cursor');
            const lineH   = document.getElementById('ch-line-h');
            const lineV   = document.getElementById('ch-line-v');
            const circle  = document.getElementById('ch-circle');
            const dot     = document.getElementById('ch-dot');

            cursor.style.display = 'block';

            document.addEventListener('mousemove', (e) => {
                const x = e.clientX, y = e.clientY;
                lineH.style.transform  = `translateY(${y}px)`;
                lineV.style.transform  = `translateX(${x}px)`;
                circle.style.left = x + 'px';
                circle.style.top  = y + 'px';
                dot.style.left    = x + 'px';
                dot.style.top     = y + 'px';
            });

            const hoverTargets = 'a, button, [role="button"], input, textarea, select, label, .feature-card, .sem-preview-card, .step-card, .stat-block, .social-icon-btn';
            document.addEventListener('mouseover', (e) => {
                if (e.target.closest(hoverTargets)) document.body.classList.add('cursor-hover');
            });
            document.addEventListener('mouseout', (e) => {
                if (e.target.closest(hoverTargets)) document.body.classList.remove('cursor-hover');
            });

            document.addEventListener('mousedown', () => document.body.classList.add('cursor-click'));
            document.addEventListener('mouseup',   () => document.body.classList.remove('cursor-click'));

            document.addEventListener('mouseleave', () => { cursor.style.opacity = '0'; lineH.style.opacity = '0'; lineV.style.opacity = '0'; });
            document.addEventListener('mouseenter', () => { cursor.style.opacity = '1'; lineH.style.opacity = '1'; lineV.style.opacity = '1'; });
        })();
    </script>
</body>
</html>
