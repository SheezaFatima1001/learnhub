<?php
require 'config.php';
$page_title = 'What We Offer - LearnHub';
include 'includes/header.php';
?>
<section class="page-hero services-hero">
    <div>
        <span class="eyebrow">Platform Features</span>
        <h1>Everything you need for a complete learning experience.</h1>
        <p>LearnHub provides a comprehensive suite of educational tools designed to take you from a complete beginner to a confident web developer.</p>
        <div class="actions">
            <a class="btn" href="courses.php">Browse Courses</a>
        </div>
    </div>
    <div class="service-summary">
        <div><strong>Video Lectures</strong><span>High-definition, clear instruction</span></div>
        <div><strong>Project Files</strong><span>Downloadable source code</span></div>
        <div><strong>Mentorship</strong><span>Direct access to instructors</span></div>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <h2>What's Included in Your Learning Journey</h2>
        <p>Our platform goes beyond just video tutorials by offering interactive and practical tools.</p>
    </div>
    <div class="grid">
        <div class="service-card">
            <span class="service-icon">01</span>
            <h3>Comprehensive Syllabuses</h3>
            <p>Carefully structured curriculums that cover both front-end aesthetics and back-end database architecture.</p>
        </div>
        <div class="service-card">
            <span class="service-icon">02</span>
            <h3>Interactive Coding</h3>
            <p>Follow along and build functional applications like login systems, shopping carts, and dynamic dashboards.</p>
        </div>
        <div class="service-card">
            <span class="service-icon">03</span>
            <h3>Resource Library</h3>
            <p>Get access to cheat sheets, code snippets, and design assets to speed up your personal projects.</p>
        </div>
        <div class="service-card">
            <span class="service-icon">04</span>
            <h3>Student Dashboard</h3>
            <p>Track your progress, view your enrolled courses, and access your certificates from a centralized hub.</p>
        </div>
        <div class="service-card">
            <span class="service-icon">05</span>
            <h3>Portfolio Building</h3>
            <p>Every course culminates in a final project that you can confidently showcase to potential employers.</p>
        </div>
        <div class="service-card">
            <span class="service-icon">06</span>
            <h3>Career Guidance</h3>
            <p>Learn how to present your skills, write a technical resume, and prepare for web development interviews.</p>
        </div>
    </div>
</section>

<section class="section packages-section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Learning Paths</span>
            <h2>Find the right track for your goals.</h2>
        </div>
        <p>Whether you want to build simple websites or complex web apps, we have a path for you.</p>
    </div>
    <div class="package-grid">
        <div class="package-card">
            <span>Beginner</span>
            <h3>Web Design Basics</h3>
            <p>Learn the foundations of the web. Master HTML semantics, CSS styling, and responsive mobile-first design.</p>
            <strong>HTML & CSS</strong>
            <a class="btn btn-light" href="courses.php">View Courses</a>
        </div>
        <div class="package-card featured-package">
            <span>Intermediate</span>
            <h3>Backend Fundamentals</h3>
            <p>Bring your websites to life. Learn how to handle form data, create user sessions, and connect to databases.</p>
            <strong>PHP & MySQL</strong>
            <a class="btn" href="courses.php">Start Learning</a>
        </div>
        <div class="package-card">
            <span>Advanced</span>
            <h3>Full-Stack Mastery</h3>
            <p>Build enterprise-level projects. Develop complex administrative panels, secure APIs, and e-commerce carts.</p>
            <strong>Complete Stack</strong>
            <a class="btn btn-light" href="contact.php">Ask an Advisor</a>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
