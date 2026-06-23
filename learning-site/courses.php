<?php
require 'config.php';
$page_title = 'Course Catalog - LearnHub';
$courses = $conn->query('SELECT * FROM courses ORDER BY id DESC');
include 'includes/header.php';
?>
<section class="page-hero courses-hero">
    <div>
        <span class="eyebrow">Course Catalog</span>
        <h1>Expand your skills with our expert-led courses.</h1>
        <p>Browse our collection of comprehensive web development courses. Whether you are a beginner or looking to advance your backend skills, we have a course for you.</p>
    </div>
</section>

<section class="section" style="padding-bottom: 0;">
    <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center; justify-content: space-between; background: var(--paper); border: 1px solid var(--line); padding: 16px 24px; border-radius: 16px; box-shadow: var(--shadow-sm);">
        <div class="category-filters" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button class="btn btn-small filter-btn active" data-filter="all" style="padding: 8px 16px; font-size: 13px; font-weight: 700;">All Courses</button>
            <button class="btn btn-small btn-light filter-btn" data-filter="design" style="padding: 8px 16px; font-size: 13px; font-weight: 700;">Design & Frontend</button>
            <button class="btn btn-small btn-light filter-btn" data-filter="php" style="padding: 8px 16px; font-size: 13px; font-weight: 700;">PHP & Laravel</button>
            <button class="btn btn-small btn-light filter-btn" data-filter="database" style="padding: 8px 16px; font-size: 13px; font-weight: 700;">Databases</button>
        </div>
        <div style="position: relative; flex: 1; max-width: 300px; min-width: 200px;">
            <input type="text" id="courseSearch" placeholder="Search courses..." style="width: 100%; padding: 10px 16px; border: 1px solid var(--line); border-radius: 10px; font-size: 14px; font-weight: 600; background: var(--paper); color: var(--ink);">
        </div>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <h2>Available Enrollments</h2>
        <p>Each course includes video lessons, project files, and instructor support.</p>
    </div>
    <div class="course-grid">
        <?php while ($course = $courses->fetch_assoc()): ?>
            <article class="course-card" data-title="<?php echo e(strtolower($course['title'])); ?>" data-category="<?php
                $title_lower = strtolower($course['title']);
                if (strpos($title_lower, 'php') !== false || strpos($title_lower, 'laravel') !== false) {
                    echo 'php';
                } elseif (strpos($title_lower, 'database') !== false || strpos($title_lower, 'sql') !== false) {
                    echo 'database';
                } else {
                    echo 'design';
                }
            ?>">
                <div style="position: relative; overflow: hidden;">
                    <img class="course-image" src="<?php echo e($course['image'] ?: 'assets/img/course-placeholder.jpg'); ?>" alt="<?php echo e($course['title']); ?>">
                    <?php if ($course['stock'] <= 0): ?>
                        <div style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.9); color: white; padding: 4px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">Class Full</div>
                    <?php endif; ?>
                </div>
                <div class="course-body">
                    <div class="course-meta">
                        <span>Video Lessons</span>
                        <span>Certificate Included</span>
                    </div>
                    <h3><?php echo e($course['title']); ?></h3>
                    <p><?php echo e(substr($course['description'], 0, 90)); ?>...</p>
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
                            <?php echo $course['stock'] > 0 ? 'Open for Enrollment' : 'Waitlist Only'; ?>
                        </span>
                    </div>
                    <div class="actions" style="margin-top: auto; padding-top: 14px;">
                        <a class="btn btn-light" style="flex: 1;" href="course.php?id=<?php echo (int) $course['id']; ?>">View Syllabus</a>
                        <?php if ($course['stock'] > 0): ?>
                            <a class="btn" style="flex: 2;" href="cart.php?action=add&id=<?php echo (int) $course['id']; ?>">Enroll Now</a>
                        <?php else: ?>
                            <button disabled style="flex: 2;">Unavailable</button>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('courseSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const courseCards = document.querySelectorAll('.course-card');

    let currentFilter = 'all';
    let searchQuery = '';

    function filterCourses() {
        courseCards.forEach(card => {
            const title = card.getAttribute('data-title') || '';
            const category = card.getAttribute('data-category') || '';
            
            const matchesSearch = title.includes(searchQuery);
            const matchesFilter = currentFilter === 'all' || category === currentFilter;

            if (matchesSearch && matchesFilter) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', function(e) {
        searchQuery = e.target.value.toLowerCase().trim();
        filterCourses();
    });

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => {
                b.classList.remove('active');
                b.classList.add('btn-light');
            });
            this.classList.add('active');
            this.classList.remove('btn-light');

            currentFilter = this.getAttribute('data-filter');
            filterCourses();
        });
    });
});
</script>
<?php include 'includes/footer.php'; ?>
