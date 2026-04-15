<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

// Get parameters
$state_id = isset($_GET['state']) ? intval($_GET['state']) : 0;
$city_id = isset($_GET['city']) ? intval($_GET['city']) : 0;
$course_id = isset($_GET['course']) ? intval($_GET['course']) : 0;
$college_type = isset($_GET['type']) ? sanitize($_GET['type']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Always show colleges listing page
$page_title = 'Medical Colleges';
$meta_description = 'Find top medical colleges for MBBS, BDS, BAMS, BHMS, BUMS, BPT and Nursing across India. Filter by state, city, course, and type.';
require_once 'includes/header.php';
?>

<!-- Colleges Hero -->
<section class="bg-gradient-to-r from-teal-600 to-teal-700 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4">Medical Colleges</h1>
            <p class="text-teal-100 text-lg">Find top medical colleges across India with detailed information and admission guidance</p>
        </div>
    </div>
</section>

<!-- Colleges Listing -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- Filters Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Filter Colleges</h3>
                    
                    <form method="GET" class="space-y-4">
                        <!-- State Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
                            <select name="state" id="state-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                <option value="">All States</option>
                                <?php
                                $states = [];
                                $result = $db->query("SELECT id, name FROM states ORDER BY name");
                                while ($row = $result->fetch_assoc()) {
                                    $states[] = $row;
                                }
                                foreach ($states as $state):
                                ?>
                                <option value="<?php echo $state['id']; ?>" <?php echo $state_id == $state['id'] ? 'selected' : ''; ?>>
                                    <?php echo $state['name']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- City Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                            <select name="city" id="city-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                <option value="">All Cities</option>
                                <?php
                                if ($state_id > 0) {
                                    $cities = [];
                                    $stmt = $db->prepare("SELECT id, name FROM cities WHERE state_id = ? ORDER BY name");
                                    $stmt->bind_param("i", $state_id);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    while ($row = $result->fetch_assoc()) {
                                        $cities[] = $row;
                                    }
                                    $stmt->close();
                                    foreach ($cities as $city):
                                    ?>
                                    <option value="<?php echo $city['id']; ?>" <?php echo $city_id == $city['id'] ? 'selected' : ''; ?>>
                                        <?php echo $city['name']; ?>
                                    </option>
                                    <?php endforeach;
                                }
                                ?>
                            </select>
                        </div>
                        
                        <!-- Course Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                            <select name="course" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                <option value="">All Courses</option>
                                <?php
                                $courses = [];
                                $result = $db->query("SELECT id, name FROM courses ORDER BY name");
                                while ($row = $result->fetch_assoc()) {
                                    $courses[] = $row;
                                }
                                foreach ($courses as $course):
                                ?>
                                <option value="<?php echo $course['id']; ?>" <?php echo $course_id == $course['id'] ? 'selected' : ''; ?>>
                                    <?php echo $course['name']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Type Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">College Type</label>
                            <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                <option value="">All Types</option>
                                <option value="government" <?php echo $college_type === 'government' ? 'selected' : ''; ?>>Government</option>
                                <option value="private" <?php echo $college_type === 'private' ? 'selected' : ''; ?>>Private</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full bg-teal-600 text-white py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                            Apply Filters
                        </button>
                        
                        <a href="<?php echo BASE_URL; ?>colleges" class="block w-full bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors text-center">
                            Clear Filters
                        </a>
                    </form>
                </div>
            </div>
            
            <!-- Colleges Grid -->
            <div class="lg:col-span-3">
                <?php
                // Build query
                $where_conditions = [];
                $params = [];
                $types = '';
                
                if ($state_id > 0) {
                    $where_conditions[] = "c.state_id = ?";
                    $params[] = $state_id;
                    $types .= 'i';
                }
                
                if ($city_id > 0) {
                    $where_conditions[] = "c.city_id = ?";
                    $params[] = $city_id;
                    $types .= 'i';
                }
                
                if ($course_id > 0) {
                    $where_conditions[] = "EXISTS (SELECT 1 FROM college_courses cc WHERE cc.college_id = c.id AND cc.course_id = ?)";
                    $params[] = $course_id;
                    $types .= 'i';
                }
                
                if (!empty($college_type)) {
                    $where_conditions[] = "c.college_type = ?";
                    $params[] = $college_type;
                    $types .= 's';
                }
                
                if (!empty($search)) {
                    $where_conditions[] = "(c.name LIKE ? OR c.description LIKE ?)";
                    $params[] = "%$search%";
                    $params[] = "%$search%";
                    $types .= 'ss';
                }
                
                $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
                
                $query = "SELECT c.*, s.name as state_name, ci.name as city_name FROM colleges c 
                         JOIN states s ON c.state_id = s.id 
                         JOIN cities ci ON c.city_id = ci.id 
                         $where_clause 
                         ORDER BY c.is_featured DESC, c.name";
                
                $stmt = $db->prepare($query);
                if (!empty($params)) {
                    $stmt->bind_param($types, ...$params);
                }
                $stmt->execute();
                $result = $stmt->get_result();
                
                $colleges = [];
                while ($row = $result->fetch_assoc()) {
                    $colleges[] = $row;
                }
                $stmt->close();
                ?>
                
                <!-- Results Header -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        <?php echo count($colleges); ?> College<?php echo count($colleges) !== 1 ? 's' : ''; ?> Found
                    </h2>
                </div>
                
                <?php if (!empty($colleges)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($colleges as $college): 
                        $college_images = isset($college['images']) ? json_decode($college['images'], true) : null;
                        $college_image = !empty($college_images) ? UPLOADS_URL . 'colleges/' . $college_images[0] : BASE_URL . 'assets/images/college-placeholder.jpg';
                    ?>
                    <div class="college-card bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 transition-all duration-300 hover:shadow-2xl hover:scale-[1.03] hover:-translate-y-2 group cursor-pointer" data-college-id="<?php echo $college['id']; ?>">
                        <div class="relative h-52 overflow-hidden">
                            <img src="<?php echo $college_image; ?>" alt="<?php echo $college['name']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute top-4 left-4">
                                <span class="<?php echo $college['college_type'] === 'government' ? 'bg-green-600' : 'bg-blue-600'; ?> text-white text-xs font-semibold px-3 py-1.5 rounded-full uppercase shadow-md">
                                    <?php echo $college['college_type']; ?>
                                </span>
                            </div>
                            <?php if ($college['is_featured']): ?>
                            <div class="absolute top-4 right-4">
                                <span class="bg-yellow-500 text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-md">
                                    Featured
                                </span>
                            </div>
                            <?php endif; ?>
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                                <div class="text-white text-sm font-medium">
                                    <i data-lucide="map-pin" class="h-4 w-4 inline mr-1"></i>
                                    <?php echo $college['city_name'] . ', ' . $college['state_name']; ?>
                                </div>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-teal-600 transition-colors">
                                <?php echo $college['name']; ?>
                            </h3>
                            <?php if ($college['established_year']): ?>
                            <div class="flex items-center text-sm text-gray-600 mb-3">
                                <i data-lucide="calendar" class="h-4 w-4 mr-1 text-teal-500"></i>
                                Est. <?php echo $college['established_year']; ?>
                            </div>
                            <?php endif; ?>
                            <div class="flex items-center justify-between mt-4">
                                <button onclick="showCollegeDetails(<?php echo $college['id']; ?>)" class="inline-flex items-center bg-teal-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-teal-700 transition-all duration-300 hover:scale-105 shadow-md hover:shadow-lg">
                                    View Details
                                    <i data-lucide="arrow-right" class="h-4 w-4 ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="bg-white rounded-xl p-12 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="search-x" class="h-12 w-12 text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">No Colleges Found</h3>
                    <p class="text-gray-600 mb-4">Try adjusting your filters or search criteria</p>
                    <a href="<?php echo BASE_URL; ?>colleges" class="inline-flex items-center text-teal-600 font-semibold hover:text-teal-700">
                        Clear all filters
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script src="<?php echo BASE_URL; ?>assets/js/modal.js"></script>
<script>
    // Dynamic city loading based on state selection
    document.getElementById('state-filter').addEventListener('change', function() {
        const stateId = this.value;
        const citySelect = document.getElementById('city-filter');
        
        if (stateId) {
            fetch('<?php echo BASE_URL; ?>includes/get-cities.php?state_id=' + stateId)
                .then(response => response.json())
                .then(data => {
                    citySelect.innerHTML = '<option value="">All Cities</option>';
                    data.forEach(city => {
                        citySelect.innerHTML += `<option value="${city.id}">${city.name}</option>`;
                    });
                });
        } else {
            citySelect.innerHTML = '<option value="">All Cities</option>';
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>
