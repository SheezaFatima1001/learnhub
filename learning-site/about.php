<?php
require 'config.php';
$page_title = 'About Us - LearnHub';
include 'includes/header.php';
?>
<section class="page-hero about-hero">
    <div>
        <span class="eyebrow">Our Mission</span>
        <h1>Making professional web development accessible to everyone.</h1>
        <p>LearnHub was created with a simple goal: to bridge the gap between theoretical coding tutorials and real-world software development. We provide the tools, curriculum, and mentorship you need to succeed.</p>
        <div class="actions">
            <a class="btn" href="courses.php">View Our Courses</a>
        </div>
    </div>
    <div class="feature-panel">
        <strong>Education Designed for the Real World</strong>
        <p>We focus on teaching the exact technologies that employers are looking for, ensuring that your learning time directly translates into career opportunities.</p>
    </div>
</section>

<section class="section split-section">
    <div>
        <span class="eyebrow">Our Educational Approach</span>
        <h2>Learn by doing. Grow by building.</h2>
        <p>Traditional education relies heavily on memorization. At LearnHub, we believe in active learning. Every lesson is tied to a practical outcome, allowing you to build a robust portfolio as you progress through the curriculum.</p>
    </div>
    <div class="timeline">
        <div><strong>1. Conceptualize</strong><span>Understand the core theory and logic behind the code.</span></div>
        <div><strong>2. Implement</strong><span>Write the code alongside your instructor in real-time.</span></div>
        <div><strong>3. Troubleshoot</strong><span>Learn how to read error logs and debug effectively.</span></div>
        <div><strong>4. Master</strong><span>Apply your knowledge to independent assignments.</span></div>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Why Choose Us</span>
            <h2>A platform built specifically for your success.</h2>
        </div>
        <p>We provide a supportive environment that encourages experimentation and growth.</p>
    </div>
    <div class="value-grid">
        <div class="value-card">
            <strong>Clear Instruction</strong>
            <p>Complex topics are broken down into easily digestible lessons by experienced educators.</p>
        </div>
        <div class="value-card">
            <strong>Practical Assignments</strong>
            <p>Test your knowledge with quizzes and coding challenges designed to reinforce learning.</p>
        </div>
        <div class="value-card">
            <strong>Source Code Access</strong>
            <p>Download complete project files to compare your work and study best practices.</p>
        </div>
        <div class="value-card">
            <strong>Active Community</strong>
            <p>Join a network of fellow learners to collaborate, share ideas, and stay motivated.</p>
        </div>
    </div>
</section>

<section class="section stats-band">
    <div><strong>1000+</strong><span>Active Students</span></div>
    <div><strong>50+</strong><span>Hours of Video</span></div>
    <div><strong>24/7</strong><span>Platform Access</span></div>
    <div><strong>PHP 8</strong><span>Modern Stack</span></div>
</section>
<?php include 'includes/footer.php'; ?>
