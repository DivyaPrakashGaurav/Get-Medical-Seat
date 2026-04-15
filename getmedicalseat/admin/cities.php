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

if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare("DELETE FROM cities WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlashMessage("City deleted successfully", "success");
    header("Location: cities.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $state_id = intval($_POST['state_id'] ?? 0);
    $name = sanitize($_POST['name'] ?? '');
    $slug = generateSlug($name);
    
    if ($action === 'edit' && $id > 0) {
        $stmt = $db->prepare("UPDATE cities SET state_id = ?, name = ?, slug = ? WHERE id = ?");
        $stmt->bind_param("issi", $state_id, $name, $slug, $id);
        $stmt->execute();
        setFlashMessage("City updated successfully", "success");
    } else {
        $stmt = $db->prepare("INSERT INTO cities (state_id, name, slug) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $state_id, $name, $slug);
        $stmt->execute();
        setFlashMessage("City added successfully", "success");
    }
    header("Location: cities.php");
    exit;
}

$city = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare("SELECT * FROM cities WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $city = $stmt->get_result()->fetch_assoc();
}

$cities = [];
$result = $db->query("SELECT c.*, s.name as state_name FROM cities c JOIN states s ON c.state_id = s.id ORDER BY c.name");
while ($row = $result->fetch_assoc()) {
    $cities[] = $row;
}

$states = [];
$result = $db->query("SELECT * FROM states ORDER BY name");
while ($row = $result->fetch_assoc()) {
    $states[] = $row;
}

$page_title = $action === 'edit' ? 'Edit City' : ($action === 'add' ? 'Add City' : 'Cities');
require_once 'includes/admin-header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="bg-white rounded-xl shadow-md p-8 max-w-2xl">
    <h3 class="text-lg font-bold text-gray-800 mb-6"><?php echo $action === 'edit' ? 'Edit City' : 'Add New City'; ?></h3>
    <form method="POST">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
            <select name="state_id" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
                <option value="">Select State</option>
                <?php foreach ($states as $state): ?>
                <option value="<?php echo $state['id']; ?>" <?php echo (isset($city['state_id']) && $city['state_id'] == $state['id']) ? 'selected' : ''; ?>><?php echo $state['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">City Name *</label>
            <input type="text" name="name" required value="<?php echo $city['name'] ?? ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 outline-none">
        </div>
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-teal-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-teal-700"><?php echo $action === 'edit' ? 'Update' : 'Add'; ?></button>
            <a href="cities.php" class="border border-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-50">Cancel</a>
        </div>
    </form>
</div>
<?php else: ?>
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-6 border-b flex items-center justify-between">
        <h3 class="text-lg font-bold text-gray-800">All Cities</h3>
        <a href="cities.php?action=add" class="bg-teal-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-teal-700 flex items-center">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add City
        </a>
    </div>
    <table class="w-full">
        <thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">City</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">State</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
        <tbody class="divide-y">
            <?php foreach ($cities as $c): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800"><?php echo $c['name']; ?></td>
                <td class="px-6 py-4 text-gray-600"><?php echo $c['state_name']; ?></td>
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-2">
                        <a href="cities.php?action=edit&id=<?php echo $c['id']; ?>" class="text-blue-600 hover:text-blue-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                        <a href="cities.php?action=delete&id=<?php echo $c['id']; ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once 'includes/admin-footer.php'; ?>
