<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
require_once '../includes/db.php';

// Check admin authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: " . ADMIN_URL);
    exit;
}

$db = getDB();
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle Delete
if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare("DELETE FROM colleges WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        setFlashMessage("College deleted successfully", "success");
    } else {
        setFlashMessage("Error deleting college", "error");
    }
    header("Location: colleges.php");
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $slug = generateSlug($name);
    $state_id = intval($_POST['state_id'] ?? 0);
    $city_id = intval($_POST['city_id'] ?? 0);
    $established_year = intval($_POST['established_year'] ?? 0);
    $college_type = sanitize($_POST['college_type'] ?? 'private');
    $description = sanitize($_POST['description'] ?? '');
    $fees = sanitize($_POST['fees'] ?? '');
    $seats = sanitize($_POST['seats'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_top_college = isset($_POST['is_top_college']) ? 1 : 0;
    $course_ids = $_POST['course_ids'] ?? [];
    
    // Handle image upload
    $college_image = '';
    if (isset($_FILES['college_image']) && $_FILES['college_image']['error'] === 0) {
        $upload_dir = '../uploads/colleges/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_ext = strtolower(pathinfo($_FILES['college_image']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $file_name = uniqid() . '_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['college_image']['tmp_name'], $target_path)) {
                $college_image = $file_name;
            }
        }
    }
    
    if ($action === 'edit' && $id > 0) {
        // Update existing
        $stmt = $db->prepare("UPDATE colleges SET name = ?, slug = ?, state_id = ?, city_id = ?, established_year = ?, college_type = ?, description = ?, fees = ?, seats = ?, is_featured = ?, is_top_college = ? WHERE id = ?");
        $stmt->bind_param("ssiiissssiii", $name, $slug, $state_id, $city_id, $established_year, $college_type, $description, $fees, $seats, $is_featured, $is_top_college, $id);
        
        if ($stmt->execute()) {
            // Update courses
            $db->query("DELETE FROM college_courses WHERE college_id = $id");
            foreach ($course_ids as $course_id) {
                $course_stmt = $db->prepare("INSERT INTO college_courses (college_id, course_id) VALUES (?, ?)");
                $course_stmt->bind_param("ii", $id, $course_id);
                $course_stmt->execute();
            }
            setFlashMessage("College updated successfully", "success");
        } else {
            setFlashMessage("Error updating college", "error");
        }
    } else {
        // Insert new
        $images_json = $college_image ? json_encode([$college_image]) : NULL;
        $stmt = $db->prepare("INSERT INTO colleges (name, slug, state_id, city_id, established_year, college_type, description, fees, seats, images, is_featured, is_top_college) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiiisssssii", $name, $slug, $state_id, $city_id, $established_year, $college_type, $description, $fees, $seats, $images_json, $is_featured, $is_top_college);
        
        if ($stmt->execute()) {
            $new_id = $db->insert_id;
            // Insert courses
            foreach ($course_ids as $course_id) {
                $course_stmt = $db->prepare("INSERT INTO college_courses (college_id, course_id) VALUES (?, ?)");
                $course_stmt->bind_param("ii", $new_id, $course_id);
                $course_stmt->execute();
            }
            setFlashMessage("College added successfully", "success");
        } else {
            setFlashMessage("Error adding college", "error");
        }
    }
    
    header("Location: colleges.php");
    exit;
}

// Get data for edit
$college = null;
$selected_courses = [];
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare("SELECT * FROM colleges WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $college = $stmt->get_result()->fetch_assoc();
    
    // Get selected courses
    $course_result = $db->query("SELECT course_id FROM college_courses WHERE college_id = $id");
    while ($row = $course_result->fetch_assoc()) {
        $selected_courses[] = $row['course_id'];
    }
}

// Get all colleges
$colleges = [];
$result = $db->query("SELECT c.*, s.name as state_name, ci.name as city_name FROM colleges c JOIN states s ON c.state_id = s.id JOIN cities ci ON c.city_id = ci.id ORDER BY c.id DESC");
while ($row = $result->fetch_assoc()) {
    $colleges[] = $row;
}

// Get states, cities, courses for dropdowns
$states = [];
$result = $db->query("SELECT * FROM states ORDER BY name");
while ($row = $result->fetch_assoc()) {
    $states[] = $row;
}

$cities = [];
if ($college) {
    // When editing, load cities for the selected state
    $stmt = $db->prepare("SELECT * FROM cities WHERE state_id = ? ORDER BY name");
    $stmt->bind_param("i", $college['state_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $cities[] = $row;
    }
} else {
    // When adding, load all cities initially
    $result = $db->query("SELECT * FROM cities ORDER BY name");
    while ($row = $result->fetch_assoc()) {
        $cities[] = $row;
    }
}

$all_courses = [];
$result = $db->query("SELECT * FROM courses ORDER BY name");
while ($row = $result->fetch_assoc()) {
    $all_courses[] = $row;
}

$page_title = $action === 'edit' ? 'Edit College' : ($action === 'add' ? 'Add College' : 'Colleges');
require_once 'includes/admin-header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>

<div class="bg-white rounded-xl shadow-md p-8 max-w-4xl">
    <h3 class="text-lg font-bold text-gray-800 mb-6"><?php echo $action === 'edit' ? 'Edit College' : 'Add New College'; ?></h3>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">College Name *</label>
                <input type="text" name="name" required value="<?php echo $college['name'] ?? ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Established Year</label>
                <input type="number" name="established_year" value="<?php echo $college['established_year'] ?? ''; ?>" min="1800" max="<?php echo date('Y'); ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">College Image</label>
                <input type="file" name="college_image" accept="image/*" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
                <?php if (isset($college['images']) && $college['images']):
                    $images = json_decode($college['images'], true);
                    if (!empty($images)): ?>
                <p class="text-sm text-gray-500 mt-1">Current: <img src="<?php echo UPLOADS_URL . 'colleges/' . $images[0]; ?>" class="h-10 w-10 rounded object-cover inline-block ml-2"></p>
                <?php endif; endif; ?>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                <select name="state_id" id="state_select" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
                    <option value="">Select State</option>
                    <?php foreach ($states as $state): ?>
                    <option value="<?php echo $state['id']; ?>" <?php echo (isset($college['state_id']) && $college['state_id'] == $state['id']) ? 'selected' : ''; ?>><?php echo $state['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                <select name="city_id" id="city_select" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
                    <option value="">Select City</option>
                    <?php foreach ($cities as $city): ?>
                    <option value="<?php echo $city['id']; ?>" <?php echo (isset($college['city_id']) && $college['city_id'] == $city['id']) ? 'selected' : ''; ?>><?php echo $city['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                <select name="college_type" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
                    <option value="government" <?php echo (isset($college['college_type']) && $college['college_type'] === 'government') ? 'selected' : ''; ?>>Government</option>
                    <option value="private" <?php echo (isset($college['college_type']) && $college['college_type'] === 'private') ? 'selected' : ''; ?>>Private</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Courses Offered *</label>
                <div class="mt-2 space-y-2 max-h-40 overflow-y-auto border border-gray-200 rounded-lg p-3">
                    <?php foreach ($all_courses as $course): ?>
                    <label class="flex items-center">
                        <input type="checkbox" name="course_ids[]" value="<?php echo $course['id']; ?>" <?php echo in_array($course['id'], $selected_courses) ? 'checked' : ''; ?> class="mr-2">
                        <span class="text-sm"><?php echo $course['name']; ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none"><?php echo $college['description'] ?? ''; ?></textarea>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fees</label>
                <textarea name="fees" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none" placeholder="Fee structure details"><?php echo $college['fees'] ?? ''; ?></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Seats</label>
                <textarea name="seats" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none" placeholder="Available seats"><?php echo $college['seats'] ?? ''; ?></textarea>
            </div>
        </div>
        
        <div class="flex items-center space-x-6 mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_featured" <?php echo (isset($college['is_featured']) && $college['is_featured']) ? 'checked' : ''; ?> class="mr-2">
                <span class="text-sm font-medium text-gray-700">Featured College</span>
            </label>
            <label class="flex items-center">
                <input type="checkbox" name="is_top_college" <?php echo (isset($college['is_top_college']) && $college['is_top_college']) ? 'checked' : ''; ?> class="mr-2">
                <span class="text-sm font-medium text-gray-700">Show in Hero Slider</span>
            </label>
        </div>
        
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-teal-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-teal-700 transition-colors">
                <?php echo $action === 'edit' ? 'Update College' : 'Add College'; ?>
            </button>
            <a href="colleges.php" class="border border-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    // Dynamic city loading
    document.getElementById('state_select').addEventListener('change', function() {
        const stateId = this.value;
        const citySelect = document.getElementById('city_select');
        
        if (stateId) {
            fetch('../includes/get-cities.php?state_id=' + stateId)
                .then(response => response.json())
                .then(data => {
                    citySelect.innerHTML = '<option value="">Select City</option>';
                    data.forEach(city => {
                        citySelect.innerHTML += `<option value="${city.id}">${city.name}</option>`;
                    });
                });
        } else {
            citySelect.innerHTML = '<option value="">Select City</option>';
        }
    });
</script>

<?php else: ?>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-6 border-b flex items-center justify-between">
        <h3 class="text-lg font-bold text-gray-800">All Colleges</h3>
        <a href="colleges.php?action=add" class="bg-teal-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-teal-700 transition-colors flex items-center">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add College
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">College</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Featured</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($colleges as $college): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800"><?php echo $college['name']; ?></div>
                        <div class="text-sm text-gray-500">Est. <?php echo $college['established_year'] ?: 'N/A'; ?></div>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?php echo $college['city_name'] . ', ' . $college['state_name']; ?></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full <?php echo $college['college_type'] === 'government' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700'; ?>">
                            <?php echo ucfirst($college['college_type']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($college['is_featured']): ?>
                        <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Featured</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <a href="colleges.php?action=edit&id=<?php echo $college['id']; ?>" class="text-blue-600 hover:text-blue-800">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <a href="colleges.php?action=delete&id=<?php echo $college['id']; ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php endif; ?>

<?php require_once 'includes/admin-footer.php'; ?>
