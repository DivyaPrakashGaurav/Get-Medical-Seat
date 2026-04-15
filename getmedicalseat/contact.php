<?php
$page_title = 'Contact Us';
$meta_description = 'Contact Medical College Counseling for expert guidance on medical admissions. Reach us via phone, WhatsApp, or email.';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-teal-600 to-teal-700 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4">Contact Us</h1>
        <p class="text-teal-100 text-lg max-w-2xl mx-auto">Get in touch with our expert counselors for personalized guidance</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Get In Touch</h2>
                <p class="text-gray-600 mb-8">Have questions about medical college admissions? Our team is here to help you with expert guidance and personalized counseling.</p>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-map-marker-alt text-xl text-teal-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Office Address</h3>
                            <p class="text-gray-600"><?php echo OFFICE_ADDRESS; ?></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-phone text-xl text-teal-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Phone</h3>
                            <p class="text-gray-600"><?php echo CONTACT_PHONE; ?><br>Call us for immediate assistance</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-envelope text-xl text-teal-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Email</h3>
                            <p class="text-gray-600"><?php echo CONTACT_EMAIL; ?></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fab fa-whatsapp text-xl text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">WhatsApp</h3>
                            <p class="text-gray-600"><?php echo CONTACT_PHONE; ?></p>
                            <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>" target="_blank" class="inline-flex items-center text-green-600 font-semibold mt-2 hover:text-green-700">
                                <i class="fas fa-external-link-alt text-sm mr-1"></i>
                                Chat Now
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="mt-8">
                    <h3 class="font-semibold text-gray-800 mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
                        <a href="https://www.instagram.com/getyourmedicalseat?igsh=emJnOWdxdHE4eGVi" target="_blank" class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full flex items-center justify-center text-white hover:scale-110 transition-all duration-300 shadow-lg">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="https://www.facebook.com/share/1DYEfDdbVx/" target="_blank" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white hover:scale-110 transition-all duration-300 shadow-lg">
                            <i class="fab fa-facebook text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="bg-gray-50 rounded-2xl p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Send Message</h2>
                <?php echo showFlashMessage(); ?>
                <form method="POST" action="<?php echo BASE_URL; ?>includes/submit-enquiry.php">
                    <input type="hidden" name="form_type" value="contact">
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                            <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all" placeholder="Enter your name">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                            <input type="email" name="email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all" placeholder="Enter your email">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                            <input type="tel" name="phone" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all" placeholder="Enter your phone number">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
                            <textarea name="message" required rows="4" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all resize-none" placeholder="How can we help you?"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-gradient-to-r from-teal-600 to-teal-500 text-white font-semibold py-4 rounded-lg hover:from-teal-700 hover:to-teal-600 transition-all duration-300 hover:scale-[1.02]">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Our Location</h2>
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg">
            <iframe 
                src="https://www.google.com/maps?q=MIG+10+Gautam+Nagar+Bhopal+Madhya+Pradesh+India&output=embed"
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                class="w-full">
            </iframe>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Frequently Asked Questions</h2>
        <div class="space-y-4">
            <details class="bg-gray-50 rounded-lg p-4 cursor-pointer">
                <summary class="font-semibold text-gray-800">How can you help with medical admissions?</summary>
                <p class="text-gray-600 mt-3">We provide end-to-end guidance including college selection, application assistance, documentation support, and seat booking through management/NRI quota.</p>
            </details>
            <details class="bg-gray-50 rounded-lg p-4 cursor-pointer">
                <summary class="font-semibold text-gray-800">Do you charge for counseling?</summary>
                <p class="text-gray-600 mt-3">Initial counseling is free. We charge a nominal service fee only when you secure admission through our assistance.</p>
            </details>
            <details class="bg-gray-50 rounded-lg p-4 cursor-pointer">
                <summary class="font-semibold text-gray-800">Which states do you cover?</summary>
                <p class="text-gray-600 mt-3">We currently provide counseling for medical colleges in Madhya Pradesh, Uttar Pradesh, and Rajasthan.</p>
            </details>
            <details class="bg-gray-50 rounded-lg p-4 cursor-pointer">
                <summary class="font-semibold text-gray-800">What courses do you provide counseling for?</summary>
                <p class="text-gray-600 mt-3">We cover MBBS, BDS, BAMS, BHMS, BUMS, BPT, and Nursing courses.</p>
            </details>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
