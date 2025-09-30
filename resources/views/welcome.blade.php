<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Welcome</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #0a192f 0%, #112240 25%, #1a365d 50%, #2d4a8a 75%, #3c5aa6 100%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            color: #e6f1ff;
        }

        .container-fluid {
            padding: 0;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-grid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(10, 25, 47, 0.9) 1px, transparent 1px),
                linear-gradient(90deg, rgba(10, 25, 47, 0.9) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(64, 156, 255, 0.1);
            animation: float 15s infinite ease-in-out;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            left: 80%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 80%;
            left: 20%;
            animation-delay: 4s;
        }

        .shape:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 30%;
            left: 70%;
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }

        /* Header Section */
        .header-section {
            padding: 2rem 0;
            position: relative;
            z-index: 1;
        }

        .police-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .police-logo i {
            font-size: 4rem;
            color: #64ffda;
            background: rgba(10, 25, 47, 0.7);
            padding: 1.5rem;
            border-radius: 50%;
            border: 2px solid #64ffda;
            box-shadow: 0 0 20px rgba(100, 255, 218, 0.3);
        }

        .main-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 0.5rem;
            color: #e6f1ff;
            text-shadow: 0 0 10px rgba(100, 255, 218, 0.5);
            letter-spacing: 2px;
        }

        .subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #a8b2d1;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .security-badge {
            display: inline-block;
            background: rgba(10, 25, 47, 0.7);
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            border: 1px solid #64ffda;
            color: #64ffda;
            font-weight: 600;
            box-shadow: 0 0 15px rgba(100, 255, 218, 0.2);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(100, 255, 218, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(100, 255, 218, 0); }
            100% { box-shadow: 0 0 0 0 rgba(100, 255, 218, 0); }
        }

        /* Card Section */
        .card-section {
            padding: 2rem 0 4rem;
            position: relative;
            z-index: 1;
        }

        .card {
            background: rgba(10, 25, 47, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid #233554;
            border-radius: 15px;
            padding: 2.5rem 2rem;
            box-shadow: 0 10px 30px rgba(2, 12, 27, 0.7);
            transition: all 0.3s ease;
            max-width: 800px;
            margin: 0 auto;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(2, 12, 27, 0.8);
            border-color: #64ffda;
        }

        .card h3 {
            color: #e6f1ff;
            margin-bottom: 1.5rem;
            font-weight: 600;
            text-align: center;
        }

        .card p {
            color: #a8b2d1;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            text-align: center;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin: 2.5rem 0;
        }

        .feature-item {
            text-align: center;
            padding: 1.5rem 1rem;
            background: rgba(23, 42, 70, 0.6);
            border-radius: 10px;
            border: 1px solid #233554;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(100, 255, 218, 0.2), transparent);
            transition: left 0.5s;
        }

        .feature-item:hover::before {
            left: 100%;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            border-color: #64ffda;
            box-shadow: 0 5px 15px rgba(100, 255, 218, 0.2);
        }

        .feature-item i {
            font-size: 2.5rem;
            color: #64ffda;
            margin-bottom: 1rem;
        }

        .feature-item p {
            color: #e6f1ff;
            font-size: 0.95rem;
            margin: 0;
            font-weight: 500;
        }

        /* Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
            margin: 2.5rem 0;
        }

        .action-btn {
            padding: 1rem 2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 1rem;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0a192f 0%, #112240 50%, #1a365d 100%);
            color: #64ffda;
            border: 1px solid #64ffda;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #112240 0%, #1a365d 50%, #233554 100%);
            color: #e6f1ff;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(100, 255, 218, 0.3);
        }

        .btn-outline-light {
            background: transparent;
            color: #64ffda;
            border: 1px solid #64ffda;
        }

        .btn-outline-light:hover {
            background: rgba(100, 255, 218, 0.1);
            color: #e6f1ff;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(100, 255, 218, 0.2);
        }

        .system-info {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #233554;
        }

        .system-info p {
            color: #8892b0;
            font-size: 0.9rem;
            margin: 0;
            text-align: center;
        }

        .system-info i {
            color: #64ffda;
            margin-right: 0.5rem;
        }

        /* Developer Info */
        .developer-info {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(10, 25, 47, 0.9);
            padding: 1rem;
            text-align: center;
            color: #a8b2d1;
            font-size: 0.9rem;
            border-top: 1px solid #233554;
            z-index: 10;
        }

        .developer-info div {
            display: inline-block;
            margin: 0 1rem;
        }

        .developer-info strong {
            color: #64ffda;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.2rem;
            }

            .main-title {
                font-size: 2rem;
            }

            .subtitle {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 768px) {
            .header-section {
                padding: 1.5rem 0;
            }

            .card-section {
                padding: 1.5rem 0 3rem;
            }

            .card {
                padding: 2rem 1.5rem;
            }

            .police-logo i {
                font-size: 3rem;
                padding: 1rem;
            }

            .developer-info div {
                display: block;
                margin: 0.3rem 0;
            }
        }

        @media (max-width: 576px) {
            .features-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .main-title {
                font-size: 1.8rem;
            }

            .subtitle {
                font-size: 1rem;
            }

            .card {
                padding: 1.5rem 1rem;
            }

            .action-btn {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="bg-grid"></div>
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
    </div>

    <!-- Header Section -->
    <section class="header-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <!-- Police Logo -->
                    <div class="police-logo">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <h1 class="main-title">
                        SBHQ ADMIN DATABASE
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Card Section -->
    <section class="card-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="card">
                        @auth
                            <div class="text-center">
                                <h3>
                                    <i class="fas fa-user-shield"></i>
                                    Welcome Back, {{ Auth::user()->name_with_initials }}
                                </h3>
                                <p>
                                    You are successfully logged into the SBHQ Administration System.
                                </p>
                                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg action-btn">
                                    <i class="fas fa-tachometer-alt"></i>
                                    Access Dashboard
                                </a>
                            </div>
                        @else
                            <div class="welcome-content">
                                <h3>
                                    Welcome to SBHQ Admin Database
                                </h3>

                                <div class="features-grid">
                                    <div class="feature-item">
                                        <i class="fas fa-users-cog"></i>
                                        <p>Make Administration Easy</p>
                                    </div>

                                    <div class="feature-item">
                                        <i class="fas fa-chart-line"></i>
                                        <p>Prepare Reports</p>
                                    </div>
                                    <div class="feature-item">
                                        <i class="fas fa-download"></i>
                                        <p>Download & Print</p>
                                    </div>
                                </div>

                                <div class="action-buttons">
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg action-btn">
                                        <i class="fas fa-sign-in-alt"></i>
                                        Login to Database
                                    </a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg action-btn">
                                            <i class="fas fa-user-plus"></i>
                                            Create New Account
                                        </a>
                                    @endif
                                </div>

                                <div class="system-info">
                                    <p>
                                        <i class="fas fa-shield-alt"></i>
                                        Secure Access • Real-time Updates • Complete Administration
                                    </p>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Developer Info -->
    <div class="developer-info">
        <div><strong>Developed by:</strong> PC 93037 SMM MADHUSHANTHA</div>
        <div><strong>Tel:</strong> 0707793037</div>
        <div><strong>Website:</strong> ezofz.web.lk</div>
    </div>

    <!-- JavaScript for enhanced interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add typing effect to welcome message
            const welcomeTitle = document.querySelector('.welcome-content h3');
            if (welcomeTitle) {
                const originalText = welcomeTitle.textContent;
                welcomeTitle.textContent = '';
                let i = 0;

                setTimeout(function() {
                    const typeWriter = setInterval(function() {
                        if (i < originalText.length) {
                            welcomeTitle.textContent += originalText.charAt(i);
                            i++;
                        } else {
                            clearInterval(typeWriter);
                        }
                    }, 100);
                }, 500);
            }

            // Add hover effects to feature items
            const featureItems = document.querySelectorAll('.feature-item');
            featureItems.forEach(function(item, index) {
                // Add staggered animation delay
                item.style.animationDelay = (index * 0.1) + 's';

                // Enhanced hover effects
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                });

                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Enhanced button interactions
            const actionButtons = document.querySelectorAll('.action-btn');
            actionButtons.forEach(function(button) {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });

                // Add click ripple effect
                button.addEventListener('click', function(e) {
                    let ripple = document.createElement('span');
                    ripple.style.position = 'absolute';
                    ripple.style.borderRadius = '50%';
                    ripple.style.background = 'rgba(100, 255, 218, 0.6)';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.animation = 'ripple 0.6s linear';
                    ripple.style.left = (e.clientX - e.target.getBoundingClientRect().left) + 'px';
                    ripple.style.top = (e.clientY - e.target.getBoundingClientRect().top) + 'px';

                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });

        // Add ripple animation CSS
        const rippleStyle = document.createElement('style');
        rippleStyle.innerHTML = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(rippleStyle);
    </script>
</body>
</html>
