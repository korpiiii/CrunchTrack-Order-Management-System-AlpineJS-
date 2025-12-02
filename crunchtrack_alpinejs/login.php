<?php
require_once 'config.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: ' . url('index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/db.php';
    
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, password, role, status FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                if ($user['status'] === 'suspended') {
                    $error = 'Your account has been suspended';
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    header('Location: ' . url('index.php'));
                    exit;
                }
            } else {
                $error = 'Invalid username or password';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CrunchTrack - Filipino Snack Ordering System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gradient: linear-gradient(135deg, #CE1126 0%, #0038A8 100%);
            --accent-yellow: #FCD116;
            --text-dark: #1a1a2e;
            --text-light: #6b7280;
            --bg-light: #f8f9fb;
            --white: #ffffff;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            overflow-x: hidden;
            background: var(--bg-light);
        }

        .landing-container {
            min-height: 100vh;
            display: flex;
            position: relative;
            overflow: hidden;
        }

        /* Animated background elements */
        .bg-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .shape-1 {
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, #CE1126, #0038A8);
            border-radius: 50%;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .shape-2 {
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, #0038A8, #FCD116);
            border-radius: 50%;
            bottom: 100px;
            right: 50px;
            animation-delay: 5s;
        }

        .shape-3 {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #FCD116, #CE1126);
            border-radius: 50%;
            top: 50%;
            left: 10%;
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(50px, -50px) scale(1.1);
            }
            66% {
                transform: translate(-30px, 30px) scale(0.9);
            }
        }

        /* Left section - Visual side */
        .visual-section {
            flex: 1;
            background: var(--primary-gradient);
            padding: 80px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .floating-icon {
            width: 140px;
            height: 140px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: floatIcon 3s ease-in-out infinite;
            margin-bottom: 30px;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.3));
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .floating-icon i {
            font-size: 80px;
            color: white;
        }

        @keyframes floatIcon {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .visual-text {
            color: var(--white);
            text-align: center;
            max-width: 500px;
        }

        .visual-text h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            animation: slideInLeft 0.8s ease-out;
        }

        .visual-text p {
            font-size: 18px;
            opacity: 0.95;
            line-height: 1.6;
            animation: slideInLeft 0.8s ease-out 0.2s backwards;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 40px;
            animation: slideInLeft 0.8s ease-out 0.4s backwards;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            transition: transform 0.3s ease, background 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.25);
        }

        .feature-card .icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        .feature-card .icon i {
            font-size: 28px;
            color: white;
        }

        .feature-card p {
            font-size: 14px;
            font-weight: 600;
        }

        /* Right section - Content side */
        .content-section {
            flex: 1;
            background: var(--white);
            padding: 80px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .content-wrapper {
            max-width: 500px;
            width: 100%;
            animation: slideInRight 0.8s ease-out;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-icon-main {
            width: 100px;
            height: 100px;
            background: var(--primary-gradient);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            animation: pulse 2s ease-in-out infinite;
            box-shadow: 0 10px 30px rgba(206, 17, 38, 0.3);
        }

        .logo-icon-main i {
            font-size: 50px;
            color: white;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .logo-section h2 {
            font-size: 42px;
            color: var(--text-dark);
            margin-bottom: 12px;
            font-weight: 700;
        }

        .logo-section .tagline {
            font-size: 16px;
            color: var(--text-light);
            font-weight: 500;
        }

        .welcome-message {
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome-message h3 {
            font-size: 28px;
            color: var(--text-dark);
            margin-bottom: 16px;
            font-weight: 600;
        }

        .welcome-message p {
            font-size: 16px;
            color: var(--text-light);
            line-height: 1.6;
        }

        .cta-button {
            width: 100%;
            padding: 18px 32px;
            font-size: 18px;
            font-weight: 600;
            color: var(--white);
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(206, 17, 38, 0.25);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .cta-button:hover::before {
            width: 300px;
            height: 300px;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(206, 17, 38, 0.35);
        }

        .cta-button:active {
            transform: translateY(-1px);
        }

        .cta-button span {
            position: relative;
            z-index: 1;
        }

        .trust-badges {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
            opacity: 0.7;
        }

        .trust-badge {
            text-align: center;
        }

        .trust-badge .icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, rgba(206, 17, 38, 0.1), rgba(0, 56, 168, 0.1));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
        }

        .trust-badge .icon i {
            font-size: 24px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .trust-badge p {
            font-size: 12px;
            color: var(--text-light);
            font-weight: 600;
        }

        /* Modal overlay */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
        }

        /* Login modal */
        .login-modal {
            background: var(--white);
            border-radius: 20px;
            padding: 40px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transform: scale(0.8) translateY(50px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
        }

        .modal-overlay.active .login-modal {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .modal-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 28px;
            color: var(--text-light);
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(0, 0, 0, 0.05);
            color: var(--text-dark);
            transform: rotate(90deg);
        }

        .modal-header h3 {
            font-size: 28px;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .modal-header p {
            font-size: 14px;
            color: var(--text-light);
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            font-size: 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: var(--bg-light);
        }

        .form-input:focus {
            outline: none;
            border-color: #CE1126;
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(206, 17, 38, 0.1);
        }

        .form-input:hover {
            border-color: #cbd5e1;
        }

        .login-button {
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            color: var(--white);
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(206, 17, 38, 0.2);
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(206, 17, 38, 0.3);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .error-message {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.05));
            border: 2px solid rgba(239, 68, 68, 0.3);
            color: #DC2626;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e5e7eb;
        }

        .divider span {
            background: var(--white);
            padding: 0 15px;
            color: var(--text-light);
            font-size: 13px;
            position: relative;
        }

        .demo-hint {
            background: linear-gradient(135deg, rgba(206, 17, 38, 0.05), rgba(0, 56, 168, 0.05));
            padding: 16px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
            border: 1px solid rgba(206, 17, 38, 0.1);
        }

        .demo-hint p {
            font-size: 13px;
            color: var(--text-dark);
            margin: 0;
        }

        .demo-hint strong {
            color: #CE1126;
        }

        /* Responsive design */
        @media (max-width: 968px) {
            .landing-container {
                flex-direction: column;
            }

            .visual-section {
                padding: 60px 40px;
            }

            .content-section {
                padding: 60px 40px;
            }

            .visual-text h1 {
                font-size: 36px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .logo-section h2 {
                font-size: 32px;
            }

            .floating-icon {
                font-size: 80px;
            }
        }

        @media (max-width: 480px) {
            .visual-section, .content-section {
                padding: 40px 20px;
            }

            .login-modal {
                padding: 30px 20px;
            }

            .trust-badges {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <!-- Animated background shapes -->
        <div class="bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>

        <!-- Left Visual Section -->
        <div class="visual-section">
            <div class="floating-icon">
                <i class="fas fa-store"></i>
            </div>
            <div class="visual-text">
                <h1>Experience Filipino Flavors</h1>
                <p>Your complete solution for managing authentic Filipino snack orders with real-time inventory tracking and seamless point-of-sale operations.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <p>Smart POS System</p>
                </div>
                <div class="feature-card">
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <p>Live Analytics</p>
                </div>
                <div class="feature-card">
                    <div class="icon">
                        <i class="fas fa-peso-sign"></i>
                    </div>
                    <p>Peso Currency</p>
                </div>
                <div class="feature-card">
                    <div class="icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <p>Secure Access</p>
                </div>
            </div>
        </div>

        <!-- Right Content Section -->
        <div class="content-section">
            <div class="content-wrapper">
                <div class="logo-section">
                    <div class="logo-icon-main">
                        <i class="fas fa-store"></i>
                    </div>
                    <h2>CrunchTrack</h2>
                    <p class="tagline">Filipino Snack Ordering System</p>
                </div>

                <div class="welcome-message">
                    <h3>Welcome Back!</h3>
                    <p>Manage your Filipino snack business with our modern, intuitive platform designed for efficiency and growth.</p>
                </div>

                <button class="cta-button" id="getStartedBtn">
                    <span>Get Started →</span>
                </button>

                <div class="trust-badges">
                    <div class="trust-badge">
                        <div class="icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <p>Lightning Fast</p>
                    </div>
                    <div class="trust-badge">
                        <div class="icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <p>Easy to Use</p>
                    </div>
                    <div class="trust-badge">
                        <div class="icon">
                            <i class="fas fa-flag"></i>
                        </div>
                        <p>Proudly Filipino</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal-overlay<?php echo !empty($error) ? ' active' : ''; ?>" id="loginModal">
        <div class="login-modal">
            <div class="modal-close" id="closeModal">&times;</div>
            <div class="modal-header">
                <h3>Welcome Back!</h3>
                <p>Sign in to access your account</p>
            </div>
            <form class="login-form" method="POST">
                <?php if (!empty($error)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="form-input" 
                        placeholder="Enter your username"
                        value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                        required
                        autocomplete="username"
                    >
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                </div>
                <button type="submit" class="login-button">Login</button>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        const getStartedBtn = document.getElementById('getStartedBtn');
        const loginModal = document.getElementById('loginModal');
        const closeModal = document.getElementById('closeModal');

        // Open modal
        getStartedBtn.addEventListener('click', () => {
            loginModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        // Close modal on X click
        closeModal.addEventListener('click', () => {
            loginModal.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        // Close modal on overlay click
        loginModal.addEventListener('click', (e) => {
            if (e.target === loginModal) {
                loginModal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && loginModal.classList.contains('active')) {
                loginModal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });

        // Add subtle parallax effect on mouse move
        document.addEventListener('mousemove', (e) => {
            const shapes = document.querySelectorAll('.shape');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;

            shapes.forEach((shape, index) => {
                const speed = (index + 1) * 20;
                const x = mouseX * speed;
                const y = mouseY * speed;
                shape.style.transform = `translate(${x}px, ${y}px)`;
            });
        });

        // Smooth scroll reveal animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all animated elements
        document.querySelectorAll('.feature-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>
