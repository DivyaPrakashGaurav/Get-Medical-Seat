<?php
// Set session settings BEFORE any session_start (only if not active)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/config.php';
require_once 'includes/db.php';

// Error handling
try {
    $db = getDB();
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Always show courses listing page
$page_title = 'Medical Courses';
$meta_description = 'Explore medical courses including MBBS, BDS, BAMS, BHMS, BUMS, BPT and Nursing. Find detailed information about duration, eligibility, and career opportunities.';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-teal-600 to-teal-700 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4">Medical Courses</h1>
        <p class="text-teal-100 text-lg max-w-2xl mx-auto">Explore various medical courses and find the right path for your healthcare career</p>
    </div>
</section>

<!-- Courses Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            // Fetch all courses
            $courses = [];
            $result = $db->query("SELECT * FROM courses ORDER BY name");
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $courses[] = $row;
                }
            }
            ?>
            <?php foreach ($courses as $course): ?>
            <div class="course-card bg-white rounded-xl overflow-hidden shadow-lg border border-gray-100 transition-all duration-300 hover:shadow-2xl hover:scale-[1.02] hover:-translate-y-2 group cursor-pointer" data-course-id="<?php echo $course['id']; ?>">
                <div class="bg-gradient-to-r from-teal-600 to-teal-500 p-6 group-hover:from-teal-700 group-hover:to-teal-600 transition-all duration-300">
                    <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-graduation-cap text-3xl text-white"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white"><?php echo $course['name']; ?></h2>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-4 line-clamp-3"><?php echo substr(htmlspecialchars($course['description'] ?? ''), 0, 120); ?>...</p>
                    
                    <?php if (!empty($course['duration'])): ?>
                    <div class="flex items-center text-gray-700 mb-3">
                        <i class="fas fa-clock text-sm mr-2 text-teal-600"></i>
                        <span class="text-sm font-medium"><?php echo $course['duration']; ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($course['eligibility'])): ?>
                    <div class="flex items-center text-gray-700 mb-4">
                        <i class="fas fa-award text-sm mr-2 text-teal-600"></i>
                        <span class="text-sm line-clamp-1"><?php echo substr(htmlspecialchars($course['eligibility']), 0, 50); ?>...</span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex space-x-3">
                        <button onclick="showCourseDetails(<?php echo $course['id']; ?>)" class="flex-1 bg-teal-600 text-white text-center font-semibold py-3 rounded-lg hover:bg-teal-700 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                            View Details
                        </button>
                        <a href="<?php echo BASE_URL; ?>colleges?course=<?php echo strtolower($course['name']); ?>" class="flex-1 border-2 border-teal-600 text-teal-600 text-center font-semibold py-3 rounded-lg hover:bg-teal-600 hover:text-white transition-all duration-300 hover:scale-105 hover:shadow-lg">
                            Colleges
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Need Help Choosing?</h2>
        <p class="text-gray-600 text-lg mb-8">Our expert counselors can help you select the right course based on your interests and career goals.</p>
        <button onclick="showPopup()" class="bg-teal-600 text-white font-semibold px-8 py-4 rounded-lg hover:bg-teal-700 transition-all duration-300 hover:scale-105">
            Get Free Counseling
        </button>
    </div>
</section>

<script src="<?php echo BASE_URL; ?>assets/js/modal.js"></script>

<?php require_once 'includes/footer.php'; ?>
