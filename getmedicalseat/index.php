<?php
$is_home = true;
$page_title = 'Home';
$meta_description = 'Find top medical colleges for MBBS, BDS, BAMS, BHMS, BUMS, BPT and Nursing across India. Expert counseling services for medical admissions.';
require_once 'includes/header.php';

// Fetch top colleges for slider
$top_colleges = [];
$result = $db->query("SELECT c.*, s.name as state_name, ci.name as city_name FROM colleges c JOIN states s ON c.state_id = s.id JOIN cities ci ON c.city_id = ci.id WHERE c.is_top_college = 1 ORDER BY c.established_year DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $top_colleges[] = $row;
    }
}

// Fetch featured colleges
$featured_colleges = [];
$result = $db->query("SELECT c.*, s.name as state_name, ci.name as city_name FROM colleges c JOIN states s ON c.state_id = s.id JOIN cities ci ON c.city_id = ci.id WHERE c.is_featured = 1 ORDER BY c.id DESC LIMIT 6");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $featured_colleges[] = $row;
    }
}

// Fetch courses
$courses_list = [];
$result = $db->query("SELECT * FROM courses ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses_list[] = $row;
    }
}

// Fetch testimonials from database
$testimonials = [];
$result = $db->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY created_at DESC LIMIT 6");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $testimonials[] = $row;
    }
}
?>

<!-- Hero Slider Section -->
<section class="hero-slider h-[500px] md:h-[600px] relative bg-gray-900">
    <?php if (!empty($top_colleges)): ?>
        <?php foreach ($top_colleges as $index => $college): ?>
        <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent z-10"></div>
            <?php 
            $college_images = isset($college['images']) ? json_decode($college['images'], true) : null;
            $college_image = !empty($college_images) ? UPLOADS_URL . 'colleges/' . $college_images[0] : BASE_URL . 'assets/images/college-placeholder.jpg';
            ?>
            <img src="<?php echo $college_image; ?>" alt="<?php echo $college['name']; ?>" class="absolute inset-0 w-full h-full object-cover opacity-60">
            <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
                <div class="max-w-2xl">
                    <span class="inline-block bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-full mb-4">
                        Est. <?php echo $college['established_year']; ?>
                    </span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
                        <?php echo $college['name']; ?>
                    </h1>
                    <p class="text-gray-300 text-lg mb-6 line-clamp-3">
                        <?php echo isset($college['description']) ? substr($college['description'], 0, 150) : ''; ?>...
                    </p>
                    <div class="flex items-center space-x-4 text-gray-400 mb-8">
                        <span class="flex items-center"><i class="fas fa-map-marker-alt text-sm mr-1"></i> <?php echo $college['city_name'] . ', ' . $college['state_name']; ?></span>
                        <span class="flex items-center capitalize"><i class="fas fa-hospital text-sm mr-1"></i> <?php echo $college['college_type']; ?></span>
                    </div>
                    <a href="<?php echo BASE_URL; ?>colleges" class="inline-flex items-center bg-teal-600 text-white font-semibold px-8 py-4 rounded-lg hover:bg-teal-700 transition-all duration-300 hover:scale-105">
                        View Details
                        <i class="fas fa-arrow-right text-xl ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Slider Controls -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-30 flex space-x-3">
            <?php foreach ($top_colleges as $index => $college): ?>
            <button class="slider-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all <?php echo $index === 0 ? 'bg-white w-8' : ''; ?>" data-slide="<?php echo $index; ?>"></button>
            <?php endforeach; ?>
        </div>
        
        <button id="prev-slide" class="absolute left-4 top-1/2 transform -translate-y-1/2 z-30 bg-white/20 hover:bg-white/30 text-white p-3 rounded-full transition-all">
            <i class="fas fa-chevron-left text-xl"></i>
        </button>
        <button id="next-slide" class="absolute right-4 top-1/2 transform -translate-y-1/2 z-30 bg-white/20 hover:bg-white/30 text-white p-3 rounded-full transition-all">
            <i class="fas fa-chevron-right text-xl"></i>
        </button>
    <?php else: ?>
        <!-- Default Hero -->
        <div class="hero-slide active">
            <div class="absolute inset-0 bg-gradient-to-r from-teal-900 via-teal-800 to-teal-700"></div>
            <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
                <div class="max-w-2xl">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
                        Your Gateway to Medical Education
                    </h1>
                    <p class="text-gray-300 text-lg mb-8">
                        Find top medical colleges for MBBS, BDS, BAMS, BHMS, BUMS, MD and MS across India. Expert counseling services to help you secure your dream medical career.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="<?php echo BASE_URL; ?>colleges" class="inline-flex items-center bg-white text-teal-700 font-semibold px-8 py-4 rounded-lg hover:bg-gray-100 transition-all duration-300 hover:scale-105">
                            Explore Colleges
                            <i class="fas fa-search text-xl ml-2"></i>
                        </a>
                        <a href="<?php echo BASE_URL; ?>courses" class="inline-flex items-center border-2 border-white text-white font-semibold px-8 py-4 rounded-lg hover:bg-white hover:text-teal-700 transition-all duration-300">
                            View Courses
                            <i class="fas fa-stethoscope text-xl ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- Banner Section -->
<section class="py-8 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-2xl overflow-hidden shadow-xl">
            <img src="<?php echo BASE_URL; ?>assets/images/banner.jpg" alt="Medical Admission Banner" class="w-full h-[200px] md:h-[300px] object-cover" onerror="this.style.display='none'">
            <div class="absolute inset-0 bg-gradient-to-r from-teal-900/90 to-teal-700/70 flex items-center">
                <div class="px-8 md:px-12 max-w-2xl">
                    <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">NEET 2025 Counseling Started!</h2>
                    <p class="text-teal-100 mb-6">Get expert guidance for your medical admission. Our counselors are here to help you secure a seat in top medical colleges.</p>
                    <a href="<?php echo BASE_URL; ?>colleges" class="inline-flex items-center bg-white text-teal-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100 transition-all duration-300">
                        Explore Colleges
                        <i class="fas fa-arrow-right text-xl ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="bg-teal-600 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="text-white">
                <div class="text-4xl font-bold mb-2">7+</div>
                <div class="text-teal-200">Medical Courses</div>
            </div>
            <div class="text-white">
                <div class="text-4xl font-bold mb-2">80+</div>
                <div class="text-teal-200">Partner Colleges</div>
            </div>
            <div class="text-white">
                <div class="text-4xl font-bold mb-2">4</div>
                <div class="text-teal-200">States Covered</div>
            </div>
            <div class="text-white">
                <div class="text-4xl font-bold mb-2">5000+</div>
                <div class="text-teal-200">Students Helped</div>
            </div>
        </div>
    </div>
</section>

<!-- Top Colleges Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Featured Medical Colleges</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Discover top-rated medical institutions across Madhya Pradesh, Uttar Pradesh and Rajasthan</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($featured_colleges as $college): 
                $college_images = isset($college['images']) ? json_decode($college['images'], true) : null;
                $college_image = !empty($college_images) ? UPLOADS_URL . 'colleges/' . $college_images[0] : BASE_URL . 'assets/images/college-placeholder.jpg';
            ?>
            <div class="college-card bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 transition-all duration-300 hover:shadow-2xl hover:scale-105 hover:-translate-y-2 group cursor-pointer" onclick="window.location.href='<?php echo BASE_URL; ?>colleges'">
                <div class="relative h-48 overflow-hidden">
                    <img src="<?php echo $college_image; ?>" alt="<?php echo $college['name']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="<?php echo $college['college_type'] === 'government' ? 'bg-green-600' : 'bg-blue-600'; ?> text-white text-xs font-semibold px-3 py-1 rounded-full uppercase shadow-md">
                            <?php echo $college['college_type']; ?>
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-gray-500 text-sm mb-2">
                        <i class="fas fa-map-marker-alt text-sm mr-1"></i>
                        <?php echo $college['city_name'] . ', ' . $college['state_name']; ?>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-teal-600 transition-colors">
                        <?php echo $college['name']; ?>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        Est. <?php echo $college['established_year'] ?? 'N/A'; ?> • <?php echo isset($college['description']) ? substr($college['description'], 0, 80) : ''; ?>...
                    </p>
                    <a href="<?php echo BASE_URL; ?>colleges" class="inline-flex items-center text-teal-600 font-semibold hover:text-teal-700 transition-colors hover:scale-105">
                        View Details
                        <i class="fas fa-arrow-right text-sm ml-1 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($featured_colleges)): ?>
        <div class="text-center py-12">
            <p class="text-gray-500">No colleges found. Please check back later.</p>
        </div>
        <?php endif; ?>
        
        <div class="text-center mt-12">
            <a href="<?php echo BASE_URL; ?>colleges" class="inline-flex items-center bg-teal-600 text-white font-semibold px-8 py-4 rounded-lg hover:bg-teal-700 transition-all duration-300 hover:scale-105">
                View All Colleges
                <i class="fas fa-arrow-right text-xl ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Medical Courses We Offer</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Explore various medical courses and find the right path for your healthcare career</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($courses_list as $course): ?>
            <a href="<?php echo BASE_URL; ?>courses" class="course-card bg-white rounded-xl p-6 shadow-md border border-gray-100 transition-all duration-300 hover:shadow-xl hover:scale-105 hover:-translate-y-2 group cursor-pointer">
                <div class="w-14 h-14 bg-teal-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-teal-600 transition-all duration-300 group-hover:scale-110">
                    <i class="fas fa-book-medical text-2xl text-teal-600 group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-teal-600 transition-colors"><?php echo $course['name']; ?></h3>
                <p class="text-gray-600 text-sm mb-4 line-clamp-2"><?php echo isset($course['description']) ? substr($course['description'], 0, 80) : ''; ?>...</p>
                <div class="flex items-center text-teal-600 font-semibold text-sm">
                    Learn More
                    <i class="fas fa-arrow-right text-sm ml-1 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Why Choose Us?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">We provide comprehensive support for your medical education journey</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-graduate text-2xl text-teal-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Expert Counselors</h3>
                <p class="text-gray-600 text-sm">Get guidance from experienced education counselors</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-hospital text-2xl text-teal-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Top Colleges</h3>
                <p class="text-gray-600 text-sm">Access to best medical colleges across multiple states</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-award text-2xl text-teal-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Admission Support</h3>
                <p class="text-gray-600 text-sm">End-to-end assistance for admission process</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-2xl text-teal-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">24/7 Support</h3>
                <p class="text-gray-600 text-sm">Round the clock assistance via WhatsApp and calls</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Frequently Asked Questions</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Find answers to common questions about medical admissions</p>
        </div>
        
        <div class="space-y-4">
            <!-- FAQ Item 1 -->
            <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="font-semibold text-gray-800">How to get medical admission?</span>
                    <i class="fas fa-chevron-down text-xl text-gray-500 faq-icon transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-600">To get medical admission, you need to qualify NEET exam first. After qualifying, participate in counseling conducted by MCC or state authorities. Choose your preferred colleges based on your NEET score and rank. Submit required documents for verification and complete the admission process by paying fees.</p>
                </div>
            </div>
            
            <!-- FAQ Item 2 -->
            <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="font-semibold text-gray-800">What is NEET counselling?</span>
                    <i data-lucide="chevron-down" class="text-xl text-gray-500 faq-icon transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-600">NEET counselling is the process where qualified NEET candidates register, fill choices of colleges and courses, and get seats based on their merit rank. It includes online registration, choice filling, seat allotment rounds, and document verification.</p>
                </div>
            </div>
            
            <!-- FAQ Item 3 -->
            <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="font-semibold text-gray-800">How to choose the best medical college?</span>
                    <i class="fas fa-chevron-down text-xl text-gray-500 faq-icon transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-600">Consider factors like NIRF ranking, infrastructure, faculty experience, hospital facilities, patient flow for practical exposure, research opportunities, hostel facilities, placement record, and fee structure. Government colleges generally offer better value and exposure.</p>
                </div>
            </div>
            
            <!-- FAQ Item 4 -->
            <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="font-semibold text-gray-800">What documents are required for admission?</span>
                    <i data-lucide="chevron-down" class="text-xl text-gray-500 faq-icon transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-600">Required documents include NEET scorecard, NEET admit card, 10th and 12th mark sheets and certificates, identity proof (Aadhar/PAN), domicile certificate, caste certificate (if applicable), passport size photos, and allotment letter.</p>
                </div>
            </div>
            
            <!-- FAQ Item 5 -->
            <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="font-semibold text-gray-800">What is the fee structure for MBBS?</span>
                    <i class="fas fa-chevron-down text-xl text-gray-500 faq-icon transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-600">Government medical colleges charge around ₹10,000-50,000 per year. Private medical colleges range from ₹5-25 lakhs per year. Deemed universities may charge higher. Additional expenses include hostel, books, and exam fees.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Counseling Process Section (Final Clean UI) -->
<section class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Heading -->
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                Counseling Process
            </h2>
            <p class="text-gray-600 text-lg">
                Complete step-by-step guide for medical admission
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-12">

            <!-- All India -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                
                <h3 class="text-2xl font-bold text-teal-600 mb-8 text-center">
                    All India Counseling
                </h3>

                <div class="space-y-8">

                    <!-- Step -->
                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">1</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Registration</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Visit the official MCC website and register using your NEET roll number, rank, and personal details. After registration, login credentials will be generated.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">2</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Edit Registration</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                If any mistake is made during registration, you can edit and correct your details such as personal information, category, or documents.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">3</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Choice Filling</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Select your preferred colleges and courses based on your NEET rank. You can choose multiple options in order of priority.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">4</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Choice Locking</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Finalize and lock your selected choices before the deadline. Once locked, no further changes can be made.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">5</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Allotment Result</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Seats are allotted based on your rank, category, and selected preferences. You can check the result online.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">6</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Document Verification</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Visit the allotted college and verify your original documents to confirm admission.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- State Counseling -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                
                <h3 class="text-2xl font-bold text-teal-600 mb-8 text-center">
                    State Counseling
                </h3>

                <div class="space-y-8">

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">1</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Registration</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Register on the official state counseling portal by submitting your NEET details and domicile information.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">2</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Verification</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Documents are verified either online or at designated centers, including caste certificate, domicile, and mark sheets.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">3</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Choice Filling</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Fill your preferred colleges based on eligibility, rank, and seat availability.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">4</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Choice Locking</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Lock your final choices to proceed with the allotment process.
                            </p>
                        </div>
                    </div>

                    <div class="group flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-[42px] h-[42px] flex items-center justify-center rounded-full bg-teal-600 text-white font-bold text-sm">5</div>
                        <div>
                            <h4 class="font-semibold text-gray-800 group-hover:text-teal-600">Allotment</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Seats are allotted based on merit, reservation criteria, and selected preferences. You can accept or upgrade your seat.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- Student Feedback Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Student Testimonials</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Hear from students who achieved their medical dreams with our guidance</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="bg-gray-50 rounded-xl p-8 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                <div class="flex items-center mb-4">
                    <?php if ($testimonial['student_image']): ?>
                    <img src="<?php echo UPLOADS_URL . 'testimonials/' . $testimonial['student_image']; ?>" alt="<?php echo $testimonial['student_name']; ?>" class="w-12 h-12 rounded-full object-cover mr-4">
                    <?php else: ?>
                    <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-xl text-teal-600"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h4 class="font-bold text-gray-800"><?php echo $testimonial['student_name']; ?></h4>
                        <p class="text-sm text-teal-600"><?php echo $testimonial['course']; ?> - <?php echo $testimonial['college']; ?></p>
                    </div>
                </div>
                <div class="flex text-yellow-400 mb-3">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star text-sm <?php echo $i <= $testimonial['rating'] ? 'fill-current' : ''; ?>"></i>
                    <?php endfor; ?>
                </div>
                <p class="text-gray-600 text-sm">"<?php echo $testimonial['feedback']; ?>"</p>
            </div>
            <?php endforeach; ?>
            <?php if (empty($testimonials)): ?>
            <div class="col-span-3 text-center py-8 text-gray-500">No testimonials yet.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-teal-600 to-teal-700">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Start Your Medical Journey?</h2>
        <p class="text-teal-100 text-lg mb-8">Get free counseling from our experts and take the first step towards your dream medical career</p>
        <div class="flex flex-wrap justify-center gap-4">
            <button onclick="showPopup()" class="bg-white text-teal-700 font-semibold px-8 py-4 rounded-lg hover:bg-gray-100 transition-all duration-300 hover:scale-105">
                Get Free Counseling
            </button>
            <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>" target="_blank" class="bg-green-500 text-white font-semibold px-8 py-4 rounded-lg hover:bg-green-600 transition-all duration-300 hover:scale-105 inline-flex items-center">
                <i data-lucide="message-circle" class="text-xl mr-2"></i>
                Chat on WhatsApp
            </a>
        </div>
    </div>
</section>

<script>
    // Hero Slider
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slider-dot');
    let currentSlide = 0;
    const totalSlides = slides.length;
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            if (dots[i]) dots[i].classList.remove('bg-white', 'w-8');
        });
        
        if (slides[index]) {
            slides[index].classList.add('active');
        }
        if (dots[index]) {
            dots[index].classList.add('bg-white', 'w-8');
        }
        currentSlide = index;
    }
    
    function nextSlide() {
        const next = (currentSlide + 1) % totalSlides;
        showSlide(next);
    }
    
    function prevSlide() {
        const prev = (currentSlide - 1 + totalSlides) % totalSlides;
        showSlide(prev);
    }
    
    // Auto-slide every 5 seconds
    let slideInterval = setInterval(nextSlide, 5000);
    
    // Button controls
    const prevBtn = document.getElementById('prev-slide');
    const nextBtn = document.getElementById('next-slide');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            clearInterval(slideInterval);
            prevSlide();
            slideInterval = setInterval(nextSlide, 5000);
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            clearInterval(slideInterval);
            nextSlide();
            slideInterval = setInterval(nextSlide, 5000);
        });
    }
    
    // Dot controls
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            clearInterval(slideInterval);
            showSlide(index);
            slideInterval = setInterval(nextSlide, 5000);
        });
    });
    // FAQ Accordion
    document.querySelectorAll('.faq-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const content = button.nextElementSibling;
            const icon = button.querySelector('.faq-icon');
            
            // Toggle current
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
            
            // Close others (optional - remove this block to allow multiple open)
            document.querySelectorAll('.faq-content').forEach(otherContent => {
                if (otherContent !== content && !otherContent.classList.contains('hidden')) {
                    otherContent.classList.add('hidden');
                    otherContent.previousElementSibling.querySelector('.faq-icon').classList.remove('rotate-180');
                }
            });
        });
    });
</script>

<script src="<?php echo BASE_URL; ?>assets/js/modal.js"></script>

<?php require_once 'includes/footer.php'; ?>
