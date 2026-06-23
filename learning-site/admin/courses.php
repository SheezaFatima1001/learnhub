<?php
require '../config.php';
require_admin();
$page_title = 'Manage Courses - LearnHub';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM courses WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: courses.php');
    exit;
}

$courses = $conn->query('SELECT * FROM courses ORDER BY id DESC');
include 'includes/header.php';
?>
<section class="admin-section">
    <div class="section-title">
        <h1>Courses</h1>
        <a class="btn" href="course_form.php">Add Course</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($course = $courses->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo e($course['title']); ?></td>
                        <td>Rs <?php echo number_format($course['price']); ?></td>
                        <td><?php echo isset($course['discount']) ? (int) $course['discount'] . '%' : '0%'; ?></td>
                        <td><?php echo (int) $course['stock']; ?></td>
                        <td>
                            <span class="badge <?php echo $course['stock'] > 0 ? 'in-stock' : 'out-stock'; ?>">
                                <?php echo $course['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a class="btn btn-small btn-light" href="course_form.php?id=<?php echo (int) $course['id']; ?>">Edit</a>
                            <a class="btn btn-small btn-danger" href="courses.php?delete=<?php echo (int) $course['id']; ?>" onclick="return confirm('Delete this course?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
