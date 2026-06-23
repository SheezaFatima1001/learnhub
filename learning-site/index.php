<?php
require 'config.php';
$page_title = 'Home - LearnHub';
$courses = $conn->query('SELECT * FROM courses ORDER BY id DESC LIMIT 3');
include 'includes/header.php';
?>
<section class="hero">
    <div>
        <span class="eyebrow">Interactive Learning Platform</span>
        <h1>Master Web Development with Project-Based Courses.</h1>
        <p>Join LearnHub to build real-world skills. Learn HTML, CSS, PHP, and MySQL by building complete, functional websites from scratch with expert guidance.</p>
        <div class="actions">
            <a class="btn" href="courses.php">Browse Courses</a>
            <a class="btn btn-light" href="about.php">Our Methodology</a>
        </div>
        <div class="hero-metrics">
            <div><strong>Expert</strong><span>Instructors</span></div>
            <div><strong>Practical</strong><span>Projects</span></div>
            <div><strong>Lifetime</strong><span>Access</span></div>
        </div>
    </div>
    <div class="hero-visual" aria-label="Student learning online">
        <div class="hero-card">
            <span>Popular Track</span>
            <strong>Full Stack Web Developer</strong>
            <p>Master frontend design and backend database logic.</p>
        </div>
    </div>
</section>

<section class="section trust-strip">
    <div>
        <strong>Structured Curriculum</strong>
        <span>Step-by-step lessons designed for beginners and intermediate learners.</span>
    </div>
    <div>
        <strong>Hands-On Practice</strong>
        <span>Write actual code instead of just watching theoretical videos.</span>
    </div>
    <div>
        <strong>Community Support</strong>
        <span>Get answers to your technical questions from experienced mentors.</span>
    </div>
</section>

<section class="section experience-section">
    <div class="section-title">
        <div>
            <span class="eyebrow">How You Will Learn</span>
            <h2>A proven path to coding mastery.</h2>
        </div>
        <p>Our educational model ensures you understand the concepts and can apply them independently.</p>
    </div>
    <div class="experience-grid">
        <div><span>01</span><h3>Watch & Learn</h3><p>Follow along with clear, concise video instructions and detailed course materials.</p></div>
        <div><span>02</span><h3>Write Code</h3><p>Apply what you learn immediately through interactive coding exercises and challenges.</p></div>
        <div><span>03</span><h3>Build Projects</h3><p>Combine your skills to build real applications like e-commerce carts and admin panels.</p></div>
        <div><span>04</span><h3>Get Certified</h3><p>Complete your track to earn a certificate and build a professional portfolio.</p></div>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Course Catalog</span>
            <h2>Featured Learning Tracks</h2>
        </div>
        <a class="btn btn-small btn-light" href="courses.php">View All Courses</a>
    </div>
    <div class="course-grid">
        <?php while ($course = $courses->fetch_assoc()): ?>
            <article class="course-card">
                <div style="position: relative; overflow: hidden;">
                    <img class="course-image" src="<?php echo e($course['image'] ?: 'assets/img/course-placeholder.jpg'); ?>" alt="<?php echo e($course['title']); ?>">
                </div>
                <div class="course-body">
                    <h3><?php echo e($course['title']); ?></h3>
                    <p><?php echo e(substr($course['description'], 0, 100)); ?>...</p>
                    <div class="course-footer">
                        <span class="price">
                            <?php if (isset($course['discount']) && $course['discount'] > 0): ?>
                                <del style="font-size: 0.8em; opacity: 0.7;">Rs <?php echo number_format($course['price']); ?></del><br>
                                Rs <?php echo number_format($course['price'] - ($course['price'] * $course['discount'] / 100)); ?>
                            <?php else: ?>
                                Rs <?php echo number_format($course['price']); ?>
                            <?php endif; ?>
                        </span>
                        <span class="badge <?php echo $course['stock'] > 0 ? 'in-stock' : 'out-stock'; ?>">
                            <?php echo $course['stock'] > 0 ? 'Enrollment Open' : 'Class Full'; ?>
                        </span>
                    </div>
                    <a class="btn" href="course.php?id=<?php echo (int) $course['id']; ?>">View Course Syllabus</a>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<section class="section cta-band">
    <div>
        <span class="eyebrow">Start Your Journey</span>
        <h2>Transform your career with in-demand technical skills.</h2>
    </div>
    <a class="btn btn-dark" href="register.php">Sign Up for Free</a>
</section>
<?php include 'includes/footer.php'; ?>
