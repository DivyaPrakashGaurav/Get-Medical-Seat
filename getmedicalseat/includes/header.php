<?php
// Set session settings BEFORE starting session (only if session not active)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

// Get current page for active navigation
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Fetch courses for dropdowns
$courses = [];
$db = getDB();
$result = $db->query("SELECT id, name, slug FROM courses ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

// Fetch states for dropdowns
$states = [];
$result = $db->query("SELECT id, name FROM states ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $states[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>assets/images/favicon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME . ' - ' . SITE_TAGLINE; ?></title>
    <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : 'Find top medical colleges for MBBS, BDS, BAMS, BHMS, BUMS, BPT and Nursing across Madhya Pradesh, Uttar Pradesh and Rajasthan. Expert counseling services for medical admissions.'; ?>">
    <meta name="keywords" content="<?php echo isset($meta_keywords) ? $meta_keywords : 'medical colleges, MBBS, BDS, BAMS, BHMS, BUMS, BPT, Nursing, medical admission, NEET counseling'; ?>">
    <meta name="author" content="<?php echo SITE_NAME; ?>">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME; ?>">
    <meta property="og:description" content="<?php echo isset($meta_description) ? $meta_description : 'Find top medical colleges across India'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo BASE_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:image" content="<?php echo BASE_URL . 'assets/images/og-image.jpg'; ?>">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-slider { position: relative; overflow: hidden; }
        .hero-slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; transition: opacity 0.5s ease-in-out; }
        .hero-slide.active { opacity: 1; position: relative; }
        .popup-overlay { backdrop-filter: blur(5px); }
        .college-card:hover { transform: translateY(-8px); }
        .course-card:hover { transform: scale(1.02); }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 2px; background: #0d9488; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo Area -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?php echo BASE_URL; ?>" class="flex items-center group">
                        <img src="<?php echo BASE_URL; ?>assets/images/Logo GMS.png" alt="Get Medical Seat Logo" class="h-12 w-auto object-contain group-hover:scale-105 transition-transform duration-300">
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo BASE_URL; ?>" class="nav-link text-gray-700 hover:text-teal-600 font-medium transition-colors duration-300 <?php echo $current_page == 'index' ? 'text-teal-600' : ''; ?>">Home</a>
                    <a href="<?php echo BASE_URL; ?>about" class="nav-link text-gray-700 hover:text-teal-600 font-medium transition-colors duration-300 <?php echo $current_page == 'about' ? 'text-teal-600' : ''; ?>">About</a>
                    <a href="<?php echo BASE_URL; ?>courses" class="nav-link text-gray-700 hover:text-teal-600 font-medium transition-colors duration-300 <?php echo $current_page == 'courses' ? 'text-teal-600' : ''; ?>">Courses</a>
                    <a href="<?php echo BASE_URL; ?>colleges" class="nav-link text-gray-700 hover:text-teal-600 font-medium transition-colors duration-300 <?php echo $current_page == 'colleges' ? 'text-teal-600' : ''; ?>">Colleges</a>
                    <a href="<?php echo BASE_URL; ?>contact" class="nav-link text-gray-700 hover:text-teal-600 font-medium transition-colors duration-300 <?php echo $current_page == 'contact' ? 'text-teal-600' : ''; ?>">Contact</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-700 hover:text-teal-600 focus:outline-none">
                        <i class="fas fa-bars h-6 w-6"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="<?php echo BASE_URL; ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-teal-600 hover:bg-teal-50">Home</a>
                <a href="<?php echo BASE_URL; ?>about" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-teal-600 hover:bg-teal-50">About</a>
                <a href="<?php echo BASE_URL; ?>courses" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-teal-600 hover:bg-teal-50">Courses</a>
                <a href="<?php echo BASE_URL; ?>colleges" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-teal-600 hover:bg-teal-50">Colleges</a>
                <a href="<?php echo BASE_URL; ?>contact" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-teal-600 hover:bg-teal-50">Contact</a>
            </div>
        </div>
    </nav>
