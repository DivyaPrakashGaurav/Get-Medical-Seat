<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: " . ADMIN_URL);
    exit;
}

$db = getDB();
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Update status
if ($action === 'status' && $id > 0) {
    $status = sanitize($_GET['status'] ?? 'new');
    $stmt = $db->prepare("UPDATE enquiries SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    setFlashMessage("Status updated", "success");
    header("Location: enquiries.php");
    exit;
}

// Delete
if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare("DELETE FROM enquiries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlashMessage("Enquiry deleted", "success");
    header("Location: enquiries.php");
    exit;
}

// Get all enquiries with details
$enquiries = [];
$result = $db->query("SELECT e.*, c.name as course_name, s.name as state_name, co.name as college_name FROM enquiries e LEFT JOIN courses c ON e.course_id = c.id LEFT JOIN states s ON e.state_id = s.id LEFT JOIN colleges co ON e.college_id = co.id ORDER BY e.created_at DESC");
while ($row = $result->fetch_assoc()) {
    $enquiries[] = $row;
}

$page_title = 'Enquiries';
require_once 'includes/admin-header.php';
?>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-6 border-b">
        <h3 class="text-lg font-bold text-gray-800">All Enquiries</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name/Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">State</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">College</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Form Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($enquiries as $enquiry): ?>
                <tr class="hover:bg-gray-50 <?php echo $enquiry['status'] === 'new' ? 'bg-yellow-50' : ''; ?>">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800"><?php echo $enquiry['name']; ?></div>
                        <div class="text-sm text-gray-500"><?php echo $enquiry['phone']; ?></div>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?php echo $enquiry['course_name'] ?? 'N/A'; ?></td>
                    <td class="px-6 py-4 text-gray-600"><?php echo $enquiry['state_name'] ?? 'N/A'; ?></td>
                    <td class="px-6 py-4 text-gray-600"><?php echo $enquiry['college_name'] ?? 'N/A'; ?></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700 uppercase"><?php echo $enquiry['form_type']; ?></span>
                    </td>
                    <td class="px-6 py-4">
                        <select onchange="window.location='enquiries.php?action=status&id=<?php echo $enquiry['id']; ?>&status='+this.value" class="text-sm border border-gray-300 rounded px-2 py-1">
                            <option value="new" <?php echo $enquiry['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                            <option value="contacted" <?php echo $enquiry['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                            <option value="resolved" <?php echo $enquiry['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                        </select>
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-sm"><?php echo date('M d, Y H:i', strtotime($enquiry['created_at'])); ?></td>
                    <td class="px-6 py-4">
                        <a href="enquiries.php?action=delete&id=<?php echo $enquiry['id']; ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (empty($enquiries)): ?>
    <div class="p-8 text-center text-gray-500">No enquiries found</div>
    <?php endif; ?>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
