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

// Handle Delete
if ($action === 'delete' && $id > 0) {
    // Delete associated files
    $stmt = $db->prepare("SELECT pdf_file, image FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if ($result) {
        if ($result['pdf_file'] && file_exists(UPLOADS_PATH . 'pdfs/' . $result['pdf_file'])) {
            unlink(UPLOADS_PATH . 'pdfs/' . $result['pdf_file']);
        }
        if ($result['image'] && file_exists(UPLOADS_PATH . 'images/' . $result['image'])) {
            unlink(UPLOADS_PATH . 'images/' . $result['image']);
        }
    }
    
    $stmt = $db->prepare("DELETE FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlashMessage("News item deleted successfully", "success");
    header("Location: news.php");
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $slug = generateSlug($title);
    $external_link = sanitize($_POST['external_link'] ?? '');
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    
    $pdf_file = '';
    $image = '';
    
    // Handle PDF Upload
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
        $pdf_name = time() . '_' . basename($_FILES['pdf_file']['name']);
        $pdf_path = UPLOADS_PATH . 'pdfs/' . $pdf_name;
        
        // Ensure directory exists
        if (!is_dir(UPLOADS_PATH . 'pdfs/')) {
            mkdir(UPLOADS_PATH . 'pdfs/', 0777, true);
        }
        
        if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdf_path)) {
            $pdf_file = $pdf_name;
        }
    }
    
    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        $img_path = UPLOADS_PATH . 'images/' . $img_name;
        
        // Ensure directory exists
        if (!is_dir(UPLOADS_PATH . 'images/')) {
            mkdir(UPLOADS_PATH . 'images/', 0777, true);
        }
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $img_path)) {
            $image = $img_name;
        }
    }
    
    if ($action === 'edit' && $id > 0) {
        // Get existing files
        $stmt = $db->prepare("SELECT pdf_file, image FROM news WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        
        // Keep old files if not replaced
        if (empty($pdf_file)) $pdf_file = $existing['pdf_file'];
        if (empty($image)) $image = $existing['image'];
        
        $stmt = $db->prepare("UPDATE news SET title = ?, slug = ?, external_link = ?, is_new = ?, pdf_file = ?, image = ? WHERE id = ?");
        $stmt->bind_param("sssiisi", $title, $slug, $external_link, $is_new, $pdf_file, $image, $id);
        $stmt->execute();
        setFlashMessage("News updated successfully", "success");
    } else {
        $stmt = $db->prepare("INSERT INTO news (title, slug, external_link, is_new, pdf_file, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiss", $title, $slug, $external_link, $is_new, $pdf_file, $image);
        $stmt->execute();
        setFlashMessage("News added successfully", "success");
    }
    
    header("Location: news.php");
    exit;
}

// Get data for edit
$news_item = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $news_item = $stmt->get_result()->fetch_assoc();
}

// Get all news
$news_list = [];
$result = $db->query("SELECT * FROM news ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    $news_list[] = $row;
}

$page_title = $action === 'edit' ? 'Edit News' : ($action === 'add' ? 'Add News' : 'News');
require_once 'includes/admin-header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>

<div class="bg-white rounded-xl shadow-md p-8 max-w-4xl">
    <h3 class="text-lg font-bold text-gray-800 mb-6"><?php echo $action === 'edit' ? 'Edit News' : 'Add News Item'; ?></h3>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
            <input type="text" name="title" required value="<?php echo $news_item['title'] ?? ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">External Link (Optional)</label>
            <input type="url" name="external_link" value="<?php echo $news_item['external_link'] ?? ''; ?>" placeholder="https://example.com" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">PDF File</label>
                <?php if (isset($news_item['pdf_file']) && $news_item['pdf_file']): ?>
                <div class="mb-2 p-3 bg-gray-100 rounded-lg flex items-center justify-between">
                    <span class="text-sm truncate"><?php echo $news_item['pdf_file']; ?></span>
                    <a href="<?php echo UPLOADS_URL . 'pdfs/' . $news_item['pdf_file']; ?>" target="_blank" class="text-teal-600 text-sm">View</a>
                </div>
                <?php endif; ?>
                <input type="file" name="pdf_file" accept=".pdf" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                <?php if (isset($news_item['image']) && $news_item['image']): ?>
                <div class="mb-2">
                    <img src="<?php echo UPLOADS_URL . 'images/' . $news_item['image']; ?>" class="h-20 w-20 object-cover rounded-lg">
                </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
            </div>
        </div>
        
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_new" <?php echo (isset($news_item['is_new']) && $news_item['is_new']) ? 'checked' : 'checked'; ?> class="mr-2">
                <span class="text-sm font-medium text-gray-700">Mark as NEW</span>
            </label>
        </div>
        
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-teal-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-teal-700 transition-colors">
                <?php echo $action === 'edit' ? 'Update News' : 'Add News'; ?>
            </button>
            <a href="news.php" class="border border-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php else: ?>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-6 border-b flex items-center justify-between">
        <h3 class="text-lg font-bold text-gray-800">All News</h3>
        <a href="news.php?action=add" class="bg-teal-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-teal-700 transition-colors flex items-center">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add News
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Files</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($news_list as $news): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800 max-w-xs truncate"><?php echo $news['title']; ?></div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <?php if ($news['pdf_file']): ?>
                            <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded">PDF</span>
                            <?php endif; ?>
                            <?php if ($news['external_link']): ?>
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded">Link</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($news['is_new']): ?>
                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">NEW</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-sm"><?php echo date('M d, Y', strtotime($news['created_at'])); ?></td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <a href="news.php?action=edit&id=<?php echo $news['id']; ?>" class="text-blue-600 hover:text-blue-800">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <a href="news.php?action=delete&id=<?php echo $news['id']; ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800">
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
