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
    $stmt = $db->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        setFlashMessage("Course deleted successfully", "success");
    } else {
        setFlashMessage("Error deleting course", "error");
    }
    header("Location: courses.php");
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $slug = generateSlug($name);
    $description = sanitize($_POST['description'] ?? '');
    $duration = sanitize($_POST['duration'] ?? '');
    $eligibility = sanitize($_POST['eligibility'] ?? '');
    $career_opportunities = sanitize($_POST['career_opportunities'] ?? '');
    
    if ($action === 'edit' && $id > 0) {
        // Check for duplicate course name (excluding current course)
        $check_stmt = $db->prepare("SELECT id FROM courses WHERE name = ? AND id != ?");
        $check_stmt->bind_param("si", $name, $id);
        $check_stmt->execute();
        $existing = $check_stmt->get_result()->fetch_assoc();
        $check_stmt->close();
        
        if ($existing) {
            setFlashMessage("Course with name '$name' already exists", "error");
        } else {
            $stmt = $db->prepare("UPDATE courses SET name = ?, slug = ?, description = ?, duration = ?, eligibility = ?, career_opportunities = ? WHERE id = ?");
            $stmt->bind_param("ssssssi", $name, $slug, $description, $duration, $eligibility, $career_opportunities, $id);
            
            if ($stmt->execute()) {
                setFlashMessage("Course updated successfully", "success");
            } else {
                setFlashMessage("Error updating course", "error");
            }
            $stmt->close();
        }
    } else {
        // Check for duplicate course name
        $check_stmt = $db->prepare("SELECT id FROM courses WHERE name = ?");
        $check_stmt->bind_param("s", $name);
        $check_stmt->execute();
        $existing = $check_stmt->get_result()->fetch_assoc();
        $check_stmt->close();
        
        if ($existing) {
            setFlashMessage("Course with name '$name' already exists", "error");
        } else {
            $stmt = $db->prepare("INSERT INTO courses (name, slug, description, duration, eligibility, career_opportunities) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $slug, $description, $duration, $eligibility, $career_opportunities);
            
            if ($stmt->execute()) {
                setFlashMessage("Course added successfully", "success");
            } else {
                setFlashMessage("Error adding course", "error");
            }
            $stmt->close();
        }
    }
    
    header("Location: courses.php");
    exit;
}

// Get data for edit
$course = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $course = $stmt->get_result()->fetch_assoc();
}

// Get all courses
$courses = [];
$result = $db->query("SELECT * FROM courses ORDER BY name");
while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}

$page_title = $action === 'edit' ? 'Edit Course' : ($action === 'add' ? 'Add Course' : 'Courses');
require_once 'includes/admin-header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>

<div class="bg-white rounded-xl shadow-md p-8 max-w-4xl">
    <h3 class="text-lg font-bold text-gray-800 mb-6"><?php echo $action === 'edit' ? 'Edit Course' : 'Add New Course'; ?></h3>
    
    <form method="POST" action="">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Course Name *</label>
            <input type="text" name="name" required value="<?php echo $course['name'] ?? ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none"><?php echo $course['description'] ?? ''; ?></textarea>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Duration</label>
                <input type="text" name="duration" value="<?php echo $course['duration'] ?? ''; ?>" placeholder="e.g., 5.5 years" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Eligibility</label>
                <input type="text" name="eligibility" value="<?php echo $course['eligibility'] ?? ''; ?>" placeholder="e.g., 10+2 with PCB" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Career Opportunities</label>
            <textarea name="career_opportunities" rows="3" placeholder="Comma separated list of career options" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none"><?php echo $course['career_opportunities'] ?? ''; ?></textarea>
        </div>
        
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-teal-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-teal-700 transition-colors">
                <?php echo $action === 'edit' ? 'Update Course' : 'Add Course'; ?>
            </button>
            <a href="courses.php" class="border border-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php else: ?>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-6 border-b flex items-center justify-between">
        <h3 class="text-lg font-bold text-gray-800">All Courses</h3>
        <a href="courses.php?action=add" class="bg-teal-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-teal-700 transition-colors flex items-center">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Course
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($courses as $course): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800"><?php echo $course['name']; ?></div>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?php echo $course['duration'] ?: 'N/A'; ?></td>
                    <td class="px-6 py-4 text-gray-500 text-sm"><?php echo $course['slug']; ?></td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <a href="courses.php?action=edit&id=<?php echo $course['id']; ?>" class="text-blue-600 hover:text-blue-800">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <a href="courses.php?action=delete&id=<?php echo $course['id']; ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800">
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
