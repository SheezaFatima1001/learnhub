<?php
require 'config.php';
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM courses WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if (!$course) {
    http_response_code(404);
    die('Course not found.');
}

$page_title = $course['title'] . ' - LearnHub';
include 'includes/header.php';
?>
<section class="hero">
    <div>
        <h1><?php echo e($course['title']); ?></h1>
        <p><?php echo e($course['description']); ?></p>
        <span class="price">
            <?php if (isset($course['discount']) && $course['discount'] > 0): ?>
                <del style="font-size: 0.8em; opacity: 0.7;">Rs <?php echo number_format($course['price']); ?></del>
                Rs <?php echo number_format($course['price'] - ($course['price'] * $course['discount'] / 100)); ?>
            <?php else: ?>
                Rs <?php echo number_format($course['price']); ?>
            <?php endif; ?>
        </span>
        <p>
            <span class="badge <?php echo $course['stock'] > 0 ? 'in-stock' : 'out-stock'; ?>">
                <?php echo $course['stock'] > 0 ? $course['stock'] . ' seats available' : 'Out of Stock'; ?>
            </span>
        </p>
        <div class="actions">
            <?php if ($course['stock'] > 0): ?>
                <a class="btn" href="cart.php?action=add&id=<?php echo (int) $course['id']; ?>">Add to Cart</a>
            <?php else: ?>
                <button disabled>Out of Stock</button>
            <?php endif; ?>
            <a class="btn btn-light" href="courses.php">Back to Courses</a>
        </div>
    </div>
    <img class="detail-image" src="<?php echo e($course['image'] ?: 'assets/img/course-placeholder.jpg'); ?>" alt="<?php echo e($course['title']); ?>">
</section>

<!-- Syllabus Section -->
<section class="section syllabus-section" style="max-width: 800px; margin: 40px auto; padding: 0 16px;">
    <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 20px; text-align: center;">Course Curriculum (Syllabus)</h2>
    <div style="background: var(--paper); border: 1px solid var(--line); border-radius: 16px; padding: 32px; box-shadow: var(--shadow);">
        <?php if (!empty($course['syllabus'])): ?>
            <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 16px;">
                <?php 
                $modules = explode("\n", $course['syllabus']);
                foreach ($modules as $module): 
                    if (trim($module) === '') continue;
                    $parts = explode(":", $module, 2);
                    if (count($parts) === 2):
                ?>
                    <li style="display: flex; gap: 12px; align-items: start;">
                        <span style="background: #e7f3f1; color: var(--teal); font-weight: 800; padding: 4px 10px; border-radius: 8px; font-size: 13px; white-space: nowrap;"><?php echo e(trim($parts[0])); ?></span>
                        <span style="font-size: 15px; font-weight: 500; color: var(--ink); padding-top: 2px;"><?php echo e(trim($parts[1])); ?></span>
                    </li>
                <?php else: ?>
                    <li style="display: flex; gap: 12px; align-items: center; font-size: 15px; font-weight: 500; color: var(--ink);">
                        <span style="width: 8px; height: 8px; background: var(--teal); border-radius: 50%; display: inline-block;"></span>
                        <?php echo e(e($module)); ?>
                    </li>
                <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p style="text-align: center; color: var(--muted);">Syllabus details will be updated soon.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
