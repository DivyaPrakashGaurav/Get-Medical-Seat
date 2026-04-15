// Modal Component
class Modal {
    constructor() {
        this.modal = null;
        this.overlay = null;
        this.content = null;
        this.closeBtn = null;
        this.isOpen = false;
        this.init();
    }

    init() {
        // Create modal elements
        this.overlay = document.createElement('div');
        this.overlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 hidden transition-opacity duration-300';

        this.modal = document.createElement('div');
        this.modal.className = 'fixed inset-0 flex items-center justify-center z-50 pointer-events-none';

        this.content = document.createElement('div');
        this.content.className = 'bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0 pointer-events-auto';

        this.closeBtn = document.createElement('button');
        this.closeBtn.className = 'absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors';
        this.closeBtn.innerHTML = `
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        `;

        this.modal.appendChild(this.content);
        document.body.appendChild(this.overlay);
        document.body.appendChild(this.modal);

        // Event listeners
        this.closeBtn.addEventListener('click', () => this.close());
        this.overlay.addEventListener('click', () => this.close());
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isOpen) this.close();
        });
    }

    open(content) {
        // Reset modal state completely
        this.overlay.classList.remove('hidden');
        this.modal.classList.remove('pointer-events-none');
        this.content.classList.remove('scale-100', 'opacity-100');
        this.content.classList.add('scale-95', 'opacity-0');

        // Clear previous content
        this.content.innerHTML = '';

        // Set new content
        this.content.innerHTML = content;
        this.content.appendChild(this.closeBtn);

        // Animate in
        setTimeout(() => {
            this.overlay.classList.add('bg-opacity-50');
            this.content.classList.remove('scale-95', 'opacity-0');
            this.content.classList.add('scale-100', 'opacity-100');
        }, 10);

        this.isOpen = true;
        document.body.style.overflow = 'hidden';
    }

    close() {
        // Animate out
        this.overlay.classList.remove('bg-opacity-50');
        this.content.classList.remove('scale-100', 'opacity-100');
        this.content.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            this.overlay.classList.add('hidden');
            this.modal.classList.add('pointer-events-none');
            // Reset content to clean state
            this.content.innerHTML = '';
        }, 300);

        this.isOpen = false;
        document.body.style.overflow = '';
    }
}

// Initialize modal
const modal = new Modal();

// API endpoints
const API = {
    getCollegeDetails: async (collegeId) => {
        const response = await fetch(`includes/api/college-details.php?id=${collegeId}`);
        if (!response.ok) throw new Error('Failed to fetch college details');
        return await response.json();
    },

    getCourseDetails: async (courseId) => {
        const response = await fetch(`includes/api/course-details.php?id=${courseId}`);
        if (!response.ok) throw new Error('Failed to fetch course details');
        return await response.json();
    }
};

// Show college details modal
async function showCollegeDetails(collegeId) {
    try {
        const college = await API.getCollegeDetails(collegeId);

        const content = `
            <div class="relative">
                <div class="bg-gradient-to-r from-teal-600 to-teal-700 p-6 rounded-t-2xl">
                    <h2 class="text-2xl font-bold text-white mb-2">${college.name}</h2>
                    <div class="flex items-center text-teal-100 text-sm">
                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        ${college.city_name}, ${college.state_name}
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-sm text-gray-500 mb-1">Type</div>
                            <div class="font-semibold capitalize">
                                <span class="${college.college_type === 'government' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'} px-2 py-1 rounded-full text-xs">
                                    ${college.college_type}
                                </span>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-sm text-gray-500 mb-1">Established</div>
                            <div class="font-semibold">${college.established_year || 'N/A'}</div>
                        </div>
                    </div>
                    
                    ${college.fees ? `
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2">Fees</h3>
                        <p class="text-gray-600">${college.fees}</p>
                    </div>
                    ` : ''}
                    
                    ${college.seats ? `
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2">Seats Available</h3>
                        <p class="text-gray-600">${college.seats}</p>
                    </div>
                    ` : ''}
                    
                    ${college.description ? `
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2">About</h3>
                        <p class="text-gray-600 leading-relaxed">${college.description}</p>
                    </div>
                    ` : ''}
                    
                    ${college.courses && college.courses.length > 0 ? `
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2">Courses Offered</h3>
                        <div class="flex flex-wrap gap-2">
                            ${college.courses.map(course => `
                                <span class="bg-teal-100 text-teal-800 px-3 py-1 rounded-full text-sm">${course.name}</span>
                            `).join('')}
                        </div>
                    </div>
                    ` : ''}
                    
                    <div class="flex gap-3">
                        <button onclick="modal.close()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        `;

        modal.open(content);
    } catch (error) {
        console.error('Error fetching college details:', error);
        modal.open(`
            <div class="p-6 text-center">
                <div class="text-red-600 mb-4">Error loading college details</div>
                <button onclick="modal.close()" class="bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                    Close
                </button>
            </div>
        `);
    }
}

// Show enquiry form modal - reuse existing popup
function showEnquiryForm(collegeId, collegeName, courseId, courseName) {
    const popup = document.getElementById('popup-form');
    const popupContent = document.getElementById('popup-content');
    const form = document.getElementById('enquiry-popup-form');

    if (!popup || !popupContent || !form) {
        console.error('Popup form not found');
        return;
    }

    // Add college_id to form if provided
    if (collegeId) {
        // Remove existing college_id input if any
        const existingInput = form.querySelector('input[name="college_id"]');
        if (existingInput) {
            existingInput.remove();
        }

        // Add new college_id input
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'college_id';
        input.value = collegeId;
        form.appendChild(input);
    }

    // Add course_id to form if provided
    if (courseId) {
        // Remove existing course_id input if any
        const existingInput = form.querySelector('input[name="course_id"]');
        if (existingInput) {
            existingInput.remove();
        }

        // Add new course_id input
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'course_id';
        input.value = courseId;
        form.appendChild(input);
    }

    // Update popup title if college or course name provided
    let title = 'Get Free Counseling';
    if (collegeName) {
        title = `Enquire about ${collegeName}`;
    } else if (courseName) {
        title = `Enquire about ${courseName}`;
    }

    const titleElement = popupContent.querySelector('h3');
    if (titleElement) {
        titleElement.textContent = title;
    }

    // Show popup using existing function
    if (typeof showPopup === 'function') {
        showPopup();
    } else {
        // Fallback - show popup manually
        popup.classList.remove('hidden');
        setTimeout(() => {
            popupContent.classList.remove('scale-95', 'opacity-0');
            popupContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
}

// Show course details modal
async function showCourseDetails(courseId) {
    try {
        const course = await API.getCourseDetails(courseId);

        const content = `
            <div class="relative">
                <div class="bg-gradient-to-r from-teal-600 to-teal-700 p-6 rounded-t-2xl">
                    <h2 class="text-2xl font-bold text-white mb-2">${course.name}</h2>
                    <div class="text-teal-100 text-sm">
                        ${course.duration || 'Duration not specified'}
                    </div>
                </div>
                
                <div class="bg-white p-6">
                    ${course.description ? `
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2">About</h3>
                        <p class="text-gray-600 leading-relaxed">${course.description}</p>
                    </div>
                    ` : ''}
                    
                    ${course.duration ? `
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2">Duration</h3>
                        <p class="text-gray-600">${course.duration}</p>
                    </div>
                    ` : ''}
                    
                    ${course.eligibility ? `
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2">Eligibility Criteria</h3>
                        <p class="text-gray-600 leading-relaxed">${course.eligibility}</p>
                    </div>
                    ` : ''}
                    
                    ${course.career_opportunities ? `
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-2">Career Opportunities</h3>
                        <p class="text-gray-600 leading-relaxed">${course.career_opportunities}</p>
                    </div>
                    ` : ''}
                    
                    <div class="flex gap-3">
                        <button onclick="modal.close()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        `;

        modal.open(content);
    } catch (error) {
        console.error('Error fetching course details:', error);
        modal.open(`
            <div class="p-6 text-center">
                <div class="text-red-600 mb-4">Error loading course details</div>
                <button onclick="modal.close()" class="bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                    Close
                </button>
            </div>
        `);
    }
}

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', function () {
    // Auto-open enquiry popup on page load
    const popup = document.getElementById('popup-form');
    const popupContent = document.getElementById('popup-content');

    if (popup && popupContent) {
        popup.classList.remove("hidden");
        popupContent.classList.remove('scale-95', 'opacity-0');
        popupContent.classList.add('scale-100', 'opacity-100');
    }

    // News click handlers
    document.querySelectorAll('.news-link').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const url = this.getAttribute('data-link');
            if (url) {
                window.open(url, '_blank');
            }
        });
    });

    document.querySelectorAll('.news-pdf').forEach(pdf => {
        pdf.addEventListener('click', function (e) {
            e.preventDefault();
            const url = this.getAttribute('data-pdf');
            if (url) {
                window.open(url, '_blank');
            }
        });
    });
});

// Add click handlers to course cards
document.querySelectorAll('.course-card[data-course-id]').forEach(card => {
    card.addEventListener('click', function (e) {
        if (!e.target.closest('a')) {
            const courseId = this.dataset.courseId;
            showCourseDetails(courseId);
        }
    });
});
