<?php
require 'config.php';
$page_title = 'Contact Support - LearnHub';
$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $body) {
        $stmt = $conn->prepare('INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $email, $subject, $body);
        $stmt->execute();
        $message = 'Your message has been sent successfully. Our support team will get back to you soon.';
        $status = 'success';
    } else {
        $message = 'Please ensure all fields are filled out correctly with a valid email.';
        $status = 'error';
    }
}
include 'includes/header.php';
?>
<section class="page-hero contact-hero">
    <div>
        <span class="eyebrow">Student Support</span>
        <h1>We are here to help you succeed.</h1>
        <p>Whether you have a question about a course syllabus, need help with your account, or are stuck on a coding problem, our academic support team is ready to assist you.</p>
    </div>
</section>

<section class="section contact-layout">
    <div class="contact-side">
        <h2>How can we assist you today?</h2>
        <p>Providing clear details helps our instructors and support staff answer your questions more effectively.</p>
        <div class="contact-cards">
            <div><strong>Course Guidance</strong><span>Not sure where to start? We can help you pick the right track.</span></div>
            <div><strong>Technical Help</strong><span>Experiencing errors in your code? Share the details for debugging support.</span></div>
            <div><strong>Account Issues</strong><span>Need help with enrollment, payments, or login issues? Let us know.</span></div>
        </div>
    </div>
    <form class="form-box contact-form" method="post">
        <h2>Send Us a Message</h2>
        <?php if ($message): ?>
            <div class="alert <?php echo $status; ?>"><?php echo e($message); ?></div>
        <?php endif; ?>
        <div class="form-grid">
            <label>Full Name <input type="text" name="name" placeholder="John Doe" required></label>
            <label>Email Address <input type="email" name="email" placeholder="john@example.com" required></label>
            <label>Subject <input type="text" name="subject" placeholder="E.g., Question about PHP Course" required></label>
            <label>Your Message <textarea name="message" placeholder="Please describe your question or issue in detail..." required></textarea></label>
            <button type="submit" class="btn">Submit Message</button>
        </div>
    </form>
</section>

<section class="section faq-section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Quick Answers</span>
            <h2>Frequently Asked Questions</h2>
        </div>
    </div>
    <div class="faq-grid">
        <details open>
            <summary>How quickly will I get a response?</summary>
            <p>Our support team and instructors typically respond to all student inquiries within 24 hours during business days.</p>
        </details>
        <details>
            <summary>Can instructors look at my code?</summary>
            <p>Yes! If you are stuck on a course project, you can paste your code snippets in the message box for our mentors to review.</p>
        </details>
        <details>
            <summary>Are the courses suitable for absolute beginners?</summary>
            <p>Absolutely. Our introductory tracks start from the very basics of HTML and CSS before moving into programming.</p>
        </details>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
