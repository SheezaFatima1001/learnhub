<?php
require '../config.php';
require_admin();
$id = (int) ($_GET['id'] ?? 0);
$page_title = $id ? 'Edit Course - LearnHub' : 'Add Course - LearnHub';
$error = '';
$course = ['title' => '', 'description' => '', 'price' => '', 'discount' => '0', 'stock' => '', 'image' => '', 'syllabus' => ''];

if ($id) {
    $stmt = $conn->prepare('SELECT * FROM courses WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $course = $stmt->get_result()->fetch_assoc();

    if (!$course) {
        die('Course not found.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $discount = (int) ($_POST['discount'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $syllabus = trim($_POST['syllabus'] ?? '');

    if (!$title || !$description || $price < 0 || $stock < 0) {
        $error = 'Please enter valid course details.';
    } elseif ($id) {
        $stmt = $conn->prepare('UPDATE courses SET title = ?, description = ?, price = ?, discount = ?, stock = ?, image = ?, syllabus = ? WHERE id = ?');
        $stmt->bind_param('ssdiissi', $title, $description, $price, $discount, $stock, $image, $syllabus, $id);
        $stmt->execute();
        header('Location: courses.php');
        exit;
    } else {
        $stmt = $conn->prepare('INSERT INTO courses (title, description, price, discount, stock, image, syllabus) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssdiiss', $title, $description, $price, $discount, $stock, $image, $syllabus);
        $stmt->execute();
        header('Location: courses.php');
        exit;
    }
}

include 'includes/header.php';
?>
<section class="admin-section">
    <form class="form-box" method="post">
        <h1><?php echo $id ? 'Edit Course' : 'Add Course'; ?></h1>
        <?php if ($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>
        <div class="form-grid">
            <label>Title <input type="text" name="title" value="<?php echo e($course['title']); ?>" required></label>
            <label>Description <textarea name="description" required><?php echo e($course['description']); ?></textarea></label>
            <label>Syllabus (One topic per line, e.g. "Module 1: Introduction") <textarea name="syllabus" rows="5"><?php echo e($course['syllabus'] ?? ''); ?></textarea></label>
            <label>Price <input type="number" name="price" min="0" step="0.01" value="<?php echo e($course['price']); ?>" required></label>
            <label>Discount (%) <input type="number" name="discount" min="0" max="100" value="<?php echo e($course['discount']); ?>" required></label>
            <label>Stock <input type="number" name="stock" min="0" value="<?php echo e($course['stock']); ?>" required></label>
            <label>Image URL <input type="text" name="image" value="<?php echo e($course['image']); ?>"></label>
            <button type="submit">Save Course</button>
            <a class="btn btn-light" href="courses.php">Cancel</a>
        </div>
    </form>
</section>
<?php include 'includes/footer.php'; ?>
