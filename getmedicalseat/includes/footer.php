    <?php
// Include database connection for news functionality
require_once __DIR__ . '/db.php';
$db = getDB();
?>
    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Logo & About -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="<?php echo BASE_URL; ?>assets/images/Logo GMS.png" alt="Get Medical Seat Logo" class="h-10 w-auto object-contain">
                    </div>
                    <p class="text-gray-400 text-sm">Your trusted partner in finding the perfect medical education path</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="https://www.instagram.com/getyourmedicalseat?igsh=emJnOWdxdHE4eGVi" target="_blank" class="text-gray-400 hover:text-white transition-colors hover:scale-110 transform duration-200">
                            <i class="fab fa-instagram h-5 w-5"></i>
                        </a>
                        <a href="https://www.facebook.com/share/1DYEfDdbVx/" target="_blank" class="text-gray-400 hover:text-white transition-colors hover:scale-110 transform duration-200">
                            <i class="fab fa-facebook h-5 w-5"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="<?php echo BASE_URL; ?>" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>about" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="<?php echo BASE_URL; ?>courses" class="text-gray-400 hover:text-white transition-colors">Courses</a></li>
                        <li><a href="<?php echo BASE_URL; ?>colleges" class="text-gray-400 hover:text-white transition-colors">Colleges</a></li>
                        <li><a href="<?php echo BASE_URL; ?>contact" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Courses -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Our Courses</h3>
                    <ul class="space-y-2">
                        <?php foreach (array_slice($courses, 0, 5) as $course): ?>
                        <li><a href="<?php echo BASE_URL; ?>courses" class="text-gray-400 hover:text-white transition-colors"><?php echo $course['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-location-dot h-5 w-5 text-teal-500 mt-0.5"></i>
                            <span class="text-gray-400 text-sm"><?php echo OFFICE_ADDRESS; ?></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-phone h-5 w-5 text-teal-500"></i>
                            <span class="text-gray-400 text-sm"><?php echo CONTACT_PHONE; ?></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-envelope h-5 w-5 text-teal-500"></i>
                            <span class="text-gray-400 text-sm"><?php echo CONTACT_EMAIL; ?></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-comment-dots h-5 w-5 text-teal-500"></i>
                            <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>" target="_blank" class="text-gray-400 hover:text-white transition-colors text-sm">WhatsApp</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400 text-sm">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Floating WhatsApp + News Widget -->
    <div class="fixed bottom-4 right-4 z-50 flex flex-col items-end space-y-3">
        <!-- News Widget -->
        <div id="news-widget" class="bg-white rounded-lg shadow-xl border border-gray-200 w-80 max-h-96 overflow-hidden hidden">
            <div class="bg-teal-600 text-white px-4 py-3 flex justify-between items-center">
                <h4 class="font-semibold flex items-center">
                    <i class="fas fa-bell h-4 w-4 mr-2"></i>
                    Latest News
                </h4>
                <button id="close-news" class="text-white hover:text-gray-200">
                    <i class="fas fa-times h-4 w-4"></i>
                </button>
            </div>
            <div class="overflow-y-auto max-h-80 p-4 space-y-3">
                <?php
                $news_items = [];
                $result = $db->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 10");
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $news_items[] = $row;
                    }
                }
                
                foreach ($news_items as $news):
                    $is_new = (strtotime($news['created_at']) > strtotime('-7 days'));
                ?>
                <div class="border-b border-gray-100 pb-3 last:border-0">
                    <div class="flex items-start justify-between">
                        <h5 class="text-sm font-medium text-gray-800 pr-2"><?php echo $news['title']; ?></h5>
                        <?php if ($is_new): ?>
                        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">NEW</span>
                        <?php endif; ?>
                    </div>
                    <div class="mt-2 flex items-center space-x-2">
                        <?php if ($news['external_link']): ?>
                        <a href="<?php echo $news['external_link']; ?>" target="_blank" class="text-teal-600 text-xs hover:underline flex items-center news-link" data-link="<?php echo $news['external_link']; ?>">
                            <i class="fas fa-external-link-alt h-3 w-3 mr-1"></i>
                            Read More
                        </a>
                        <?php endif; ?>
                        <?php if ($news['pdf_file']): ?>
                        <a href="<?php echo UPLOADS_URL . 'pdfs/' . $news['pdf_file']; ?>" download class="text-teal-600 text-xs hover:underline flex items-center news-pdf" data-pdf="<?php echo UPLOADS_URL . 'pdfs/' . $news['pdf_file']; ?>">
                            <i class="fas fa-download h-3 w-3 mr-1"></i>
                            Download PDF
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (empty($news_items)): ?>
                <p class="text-gray-500 text-sm text-center py-4">No news available</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- News Toggle Button -->
        <button id="news-toggle" class="bg-teal-600 text-white rounded-full p-3 shadow-lg hover:bg-teal-700 transition-all duration-300 hover:scale-110">
            <i class="fas fa-bell h-6 w-6"></i>
        </button>
        
        <!-- WhatsApp Button -->
        <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>" target="_blank" class="bg-green-500 text-white rounded-full p-4 shadow-lg hover:bg-green-600 transition-all duration-300 hover:scale-110 flex items-center justify-center animate-pulse hover:animate-none group" title="Chat on WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 5.403h-.004c-1.586.001-3.146-.424-4.508-1.229l-.323-.193-3.35.88.895-3.266-.235-.373a9.318 9.318 0 01-1.419-5.014c.001-5.166 4.206-9.361 9.379-9.361 2.507 0 4.863.976 6.635 2.75a9.295 9.295 0 012.739 6.621c-.002 5.167-4.209 9.365-9.378 9.365M19.066 4.93A11.18 11.18 0 0011.512.001c-6.175 0-11.206 5.027-11.209 11.2 0 1.971.513 3.893 1.488 5.573L.723 23.28l6.59-1.73a11.19 11.19 0 005.353 1.362h.005c6.175 0 11.206-5.027 11.209-11.2a11.143 11.143 0 00-3.273-7.913"/>
            </svg>
            <span class="max-w-0 overflow-hidden group-hover:max-w-xs group-hover:ml-2 transition-all duration-300 whitespace-nowrap text-sm font-medium">Chat Now</span>
        </a>
    </div>
    
    <!-- Popup Enquiry Form -->
    <div id="popup-form" class="fixed inset-0 z-50 hidden">
        <div class="popup-overlay absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative transform transition-all duration-300 scale-95 opacity-0" id="popup-content">
                <button id="close-popup" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times h-6 w-6"></i>
                </button>
                <div class="p-8">
                    <div class="text-center mb-6">
                        <div class="bg-teal-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-graduation-cap text-3xl text-teal-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Get Free Counseling</h3>
                        <p class="text-gray-600 mt-2">Fill in your details and our experts will guide you</p>
                    </div>
                    <form id="enquiry-popup-form" method="POST" action="<?php echo BASE_URL; ?>includes/submit-enquiry.php">
                        <input type="hidden" name="form_type" value="popup">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                                <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all" placeholder="Enter your name">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                                <input type="tel" name="phone" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all" placeholder="Enter your phone number">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                                <select name="state_id" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all">
                                    <option value="">Select State</option>
                                    <?php foreach ($states as $state): ?>
                                    <option value="<?php echo $state['id']; ?>"><?php echo $state['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Course *</label>
                                <select name="course_id" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all">
                                    <option value="">Select Course</option>
                                    <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo $course['id']; ?>"><?php echo $course['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-gradient-to-r from-teal-600 to-teal-500 text-white font-semibold py-3 rounded-lg hover:from-teal-700 hover:to-teal-600 transition-all duration-300 transform hover:scale-[1.02]">
                                Submit Enquiry
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Make showPopup globally available
    function showPopup() {
        const popup = document.getElementById('popup-form');
        const popupContent = document.getElementById('popup-content');
        
        if (!popup || !popupContent) return;
        
        // Reset popup state completely
        popupContent.classList.remove('scale-100', 'opacity-100');
        popupContent.classList.add('scale-95', 'opacity-0');
        popup.classList.add('hidden');
        
        // Clear any existing college_id and course_id inputs
        const form = document.getElementById('enquiry-popup-form');
        if (form) {
            const collegeInputs = form.querySelectorAll('input[name="college_id"]');
            collegeInputs.forEach(input => input.remove());
            const courseInputs = form.querySelectorAll('input[name="course_id"]');
            courseInputs.forEach(input => input.remove());

            const titleElement = popupContent.querySelector('h3');
            if (titleElement) {
                titleElement.textContent = 'Get Free Counseling';
            }
        }
        
        setTimeout(() => {
            popup.classList.remove('hidden');
            setTimeout(() => {
                popupContent.classList.remove('scale-95', 'opacity-0');
                popupContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }, 10);
    }
    
    // Make hidePopup globally available
    function hidePopup() {
        const popup = document.getElementById('popup-form');
        const popupContent = document.getElementById('popup-content');
        
        if (!popup || !popupContent) return;
        
        popupContent.classList.remove('scale-100', 'opacity-100');
        popupContent.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            popup.classList.add('hidden');

            const form = document.getElementById('enquiry-popup-form');
            if (form) {
                form.reset();

                const titleElement = popupContent.querySelector('h3');
                if (titleElement) {
                    titleElement.textContent = 'Get Free Counseling';
                }

                const collegeInputs = form.querySelectorAll('input[name="college_id"]');
                collegeInputs.forEach(input => input.remove());

                const courseInputs = form.querySelectorAll('input[name="course_id"]');
                courseInputs.forEach(input => input.remove());
            }
        }, 300);
    }
    
    document.addEventListener('DOMContentLoaded', function() {

        // Mobile Menu
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    
        
       // Popup Form
    const popup = document.getElementById('popup-form');
    const popupContent = document.getElementById('popup-content');
    if (popup && popupContent) {
        // ✅ PHP se exact home page detect
        const isHomePage = <?php echo isset($is_home) ? 'true' : 'false'; ?>;
        // ✅ Session control (ek baar hi show)
        const alreadyShown = sessionStorage.getItem('popupShown');
        if (isHomePage && !alreadyShown) {
            setTimeout(() => {
                popup.classList.remove("hidden");
                setTimeout(() => {
                    popupContent.classList.remove('scale-95', 'opacity-0');
                    popupContent.classList.add('scale-100', 'opacity-100');
                }, 50);
            }, 2500);
            sessionStorage.setItem('popupShown', 'true');
        }
    }
        
        // ✅ FIXED CLOSE BUTTON
        document.addEventListener('click', function(e) {
            if (e.target.closest('#close-popup')) {
                e.preventDefault();
                hidePopup();
            }
        });
        
        // ✅ SAFE CLICK OUTSIDE
        if (popup) {
            popup.addEventListener('click', (e) => {
                if (e.target === popup || e.target.classList.contains('popup-overlay')) {
                    hidePopup();
                }
            });
        }
        
        // News Widget
        const newsWidget = document.getElementById('news-widget');
        const newsToggle = document.getElementById('news-toggle');
        const closeNews = document.getElementById('close-news');
        
        if (newsToggle && newsWidget) {
            newsToggle.addEventListener('click', () => {
                newsWidget.classList.toggle('hidden');
            });
        }
        
        if (closeNews && newsWidget) {
            closeNews.addEventListener('click', () => {
                newsWidget.classList.add('hidden');
            });
        }
        
        // News links
        document.querySelectorAll('.news-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.getAttribute('data-link');
                if (url) window.open(url, '_blank');
            });
        });
        
        document.querySelectorAll('.news-pdf').forEach(pdf => {
            pdf.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.getAttribute('data-pdf');
                if (url) window.open(url, '_blank');
            });
        });
        
        // Form submit loading
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', async () => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="animate-spin inline-block mr-2">⟳</span> Processing...';
                }
            });
        });
    });
</script>
</body>
</html>
