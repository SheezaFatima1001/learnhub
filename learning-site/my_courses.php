<?php
require 'config.php';
require_user('Please login to view your enrolled courses.');

$page_title = 'My Courses - LearnHub';
include 'includes/header.php';

// Fetch purchased courses
$stmt = $conn->prepare('
    SELECT c.*, o.created_at as purchase_date, o.id as order_id 
    FROM order_items oi 
    JOIN orders o ON oi.order_id = o.id 
    JOIN courses c ON oi.course_id = c.id 
    WHERE o.user_id = ? 
    ORDER BY o.id DESC
');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$purchased = $stmt->get_result();
?>

<section class="section" style="min-height: 60vh;">
    <div class="section-title">
        <h1>My Enrolled Courses</h1>
        <p>A list of all educational courses you have registered for.</p>
    </div>
    
    <?php if ($purchased->num_rows > 0): ?>
        <div class="course-grid">
            <?php while ($course = $purchased->fetch_assoc()): ?>
                <div class="course-card">
                    <div style="position: relative; overflow: hidden;">
                        <img class="course-image" src="<?php echo e($course['image'] ?: 'assets/img/course-placeholder.jpg'); ?>" alt="<?php echo e($course['title']); ?>">
                    </div>
                    <div class="course-body">
                        <div class="course-meta" style="margin-bottom: 8px;">
                            <span class="badge in-stock" style="background: #e7f3f1; color: var(--teal); border: 1px solid #d1eae5; font-weight: 800; font-size: 11px;">Enrolled</span>
                        </div>
                        <h3><?php echo e($course['title']); ?></h3>
                        <p><?php echo e(substr($course['description'], 0, 100)); ?>...</p>
                        <p style="font-size: 12px; color: var(--muted); margin-top: 10px; font-weight: 600;">
                            Enrolled on: <?php echo date('M d, Y', strtotime($course['purchase_date'])); ?>
                        </p>
                        <div class="actions" style="margin-top: auto; padding-top: 16px; display: flex; gap: 8px;">
                            <a class="btn btn-small" style="flex: 2; text-align: center;" href="course.php?id=<?php echo (int) $course['id']; ?>">Access Materials</a>
                            <a class="btn btn-small btn-light" style="flex: 1; text-align: center; font-weight: bold;" href="invoice.php?id=<?php echo (int) $course['order_id']; ?>" target="_blank">Invoice</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 60px 20px; background: var(--paper); border-radius: 16px; border: 1px solid var(--line); max-width: 600px; margin: 40px auto; box-shadow: var(--shadow);">
            <h2 style="font-size: 22px; font-weight: 700; margin-bottom: 8px;">No Courses Enrolled Yet</h2>
            <p style="color: var(--muted); margin-bottom: 24px;">You have not registered for any courses yet. Browse our course list to start learning!</p>
            <a class="btn" href="courses.php">Browse Courses</a>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
