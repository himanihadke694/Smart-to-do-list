<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartTask - Smart To-Do List</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!--  NAVBAR  -->

<header class="navbar">
    <a href="index.html" class="logo">
        <div class="logo-box">
            <i class="fa-solid fa-check"></i>
        </div>

        <div class="logo-text">
            <h2>Smart<span>Task</span></h2>
            <p>Smart To-Do List</p>
        </div>

    </a>

    <button class="menu-btn" id="menuBtn">
        <i class="fa-solid fa-bars"></i>
    </button>


    <nav id="navMenu">
        <a href="#home" class="active">Home</a>
        <a href="#features">Features</a>
        <a href="#how-it-works">How It Works</a>
        <a href="#benefits">Benefits</a>
        <a href="#contact">Contact</a>
    </nav>

    <div class="nav-buttons">
        <a href="login.php" class="login-btn">
            Login
        </a>
        <a href="register.php" class="get-started-btn">
            Get Started
        </a>
    </div>
</header>


<!--  HERO / LANDING  -->
<section class="hero" id="home">
    <div class="hero-content">
        <span class="small-title">
            <i class="fa-solid fa-bolt"></i>
            SMART TASK MANAGEMENT
        </span>
        <h1>
            Plan Smart.<br>
            Stay Organized.<br>
            <span>Achieve More.</span>
        </h1>


        <p class="hero-description">
            SmartTask helps you organize your daily tasks,
            set priorities, track your progress and stay
            focused on what matters most.
        </p>

        <div class="hero-buttons">
            <a href="register.php" class="primary-btn">
                Get Started 
                <i class="fa-solid fa-arrow-right"></i>
            </a>


            <a href="#how-it-works" class="secondary-btn">
                <span class="play-btn">
                    <i class="fa-solid fa-play"></i>
                </span>
                How It Works
            </a>
        </div>


        <!-- SMALL FEATURES -->
        <div class="quick-features">
            <div class="quick-item">
                <div class="quick-icon green">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <h4>Easy to Use</h4>
                    <p>
                        Simple task management
                    </p>
                </div>
            </div>


            <div class="quick-item">
                <div class="quick-icon orange">
                    <i class="fa-solid fa-bullseye"></i>
                </div>
                <div>
                    <h4>Stay Focused</h4>
                    <p>
                        Prioritize your work
                    </p>
                </div>
            </div>

            <div class="quick-item">
                <div class="quick-icon green">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div>
                    <h4>Track Progress</h4>
                    <p>
                        Monitor your productivity
                    </p>
                </div>
            </div>
        </div>
    </div>


     <!-- LANDING PAGE VISUAL 
    <div class="hero-visual">
        <div class="visual-card">
            <div class="visual-header">
                <div>
                    <h3>SmartTask</h3>
                    <p>Your productivity starts here.</p>
                </div>
                <div class="visual-user">
                    <i class="fa-regular fa-user"></i>
                </div>
            </div>


            <div class="visual-content">
                <div class="empty-visual">
                    <div class="empty-visual-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>

                    <h3>Your Tasks</h3>
                    <p>
                        Login to manage your tasks,
                        priorities and progress.
                    </p>
                    <a href="login.php" class="visual-login">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login to Continue
                    </a>
                </div>
            </div>
        </div>
 -->

 <!-- ===== BENEFITS / FLOATING CARDS SECTION ===== -->
<section class="smart-benefits">
    <div class="benefits-container">



</section>


<!--  FEATURES  -->
<section class="features-section" id="features">
    <div class="section-heading">
        <span>FEATURES</span>
        <h2>Everything You Need to Stay Productive</h2>
        <p>
            SmartTask gives you simple tools to organize
            your work and manage your time.
        </p>
    </div>

    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon green">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <h3>Task Management</h3>
            <p>
                Create, update, complete and manage
                your tasks from one place.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon orange">
                <i class="fa-solid fa-flag"></i>
            </div>
            <h3>Task Priority</h3>
            <p>
                Set priorities so you can focus
                on your most important work.
            </p>
        </div>
        <div class="feature-card">
            <div class="feature-icon green">
                <i class="fa-regular fa-calendar"></i>
            </div>
            <h3>Due Dates</h3>
            <p>
                Set deadlines and keep track
                of your upcoming tasks.
            </p>
        </div>
        <div class="feature-card">
            <div class="feature-icon orange">
                <i class="fa-solid fa-chart-column"></i>
            </div>
            <h3>Progress Tracking</h3>
            <p>
                Monitor completed and pending
                tasks to understand your progress.
            </p>
        </div>
    </div>
</section>


<!--HOW IT WORKS -->
<section class="how-section" id="how-it-works">
    <div class="section-heading">
        <span>HOW IT WORKS</span>
        <h2>Manage Your Tasks in Three Simple Steps</h2>
        <p>
            Getting started with SmartTask is quick and easy.
        </p>
    </div>

    <div class="steps-container">
        <div class="step-card">
            <div class="step-number">
                01
            </div>
            <div class="step-icon green">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h3>Create Your Account</h3>
            <p>
                Register your account and
                get started with SmartTask.
            </p>
        </div>
        <div class="step-card">
            <div class="step-number">
                02
            </div>
            <div class="step-icon orange">
                <i class="fa-solid fa-plus"></i>
            </div>
            <h3>Add Your Tasks</h3>
            <p>
                Add your daily activities,
                priorities and deadlines.
            </p>
        </div>
        <div class="step-card">
            <div class="step-number">
                03
            </div>
            <div class="step-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h3>Complete & Track</h3>
            <p>
                Complete your work and
                track your productivity.
            </p>
        </div>
    </div>
</section>


<!--  BENEFITS  -->

<section class="benefits-section" id="benefits">
    <div class="benefits-content">
        <div class="benefits-text">
            <span class="section-label">
                WHY SMARTTASK
            </span>
            <h2>
                Make Your Day More
                <span>Productive</span>
            </h2>
            <p>
                Stop worrying about forgotten tasks.
                SmartTask keeps your work organized
                so you can focus on achieving your goals.
            </p>
            <div class="benefit-list">
                <div class="benefit-item">
                    <div class="benefit-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h4>Simple & Easy</h4>
                        <p>
                            Clean and user-friendly interface.
                        </p>
                    </div>
                </div>
                <div class="benefit-item"  style='width:150px height:150px'>
                    <div class="benefit-check">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <div>
                        <h4>Stay Organized</h4>
                        <p>
                            Keep all your tasks in one place.
                        </p>
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-check">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <div>
                        <h4>Better Productivity</h4>
                        <p>
                            Focus on important work and deadlines.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="benefits-visual">
            <div class="productivity-card">
                <div class="productivity-icon">
                    <i class="fa-solid fa-rocket"></i>
                </div>
                <h3>
                    Your Productivity
                </h3>
                <p>
                    Starts with one task.
                </p>
                <div class="productivity-line"></div>
                <i class="fa-solid fa-arrow-up-right-dots"></i>
            </div>
        </div>
    </div>
</section>


<!--  CTA  -->

<section class="cta-section" id="contact">
    <div class="cta-box">
        <div class="cta-icon">
            <i class="fa-solid fa-rocket"></i>
        </div>
        <h2>
            Ready to Organize Your Day?
        </h2>
        <p>
            Start using SmartTask and take control
            of your daily tasks.
        </p>
        <a href="register.php" class="cta-btn">
            Get Started 
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>


<!--  FOOTER  -->

<footer>
    <div class="footer-main">
        <a href="index.html" class="footer-logo">
            <div class="logo-box">
                <i class="fa-solid fa-check"></i>
            </div>

            <div>
                <h3>Smart<span>Task</span></h3>
                <p>Smart To-Do List</p>
            </div>
        </a>

        <p>
            © 2026 SmartTask. All rights reserved.
        </p>
    </div>
</footer>


<script src="script.js"></script>

</body>
</html>