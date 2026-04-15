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
    $stmt = $db->prepare("UPDATE contacts SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    setFlashMessage("Status updated", "success");
    header("Location: contacts.php");
    exit;
}

// Delete
if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlashMessage("Message deleted", "success");
    header("Location: contacts.php");
    exit;
}

// Get all contacts
$contacts = [];
$result = $db->query("SELECT * FROM contacts ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}

$page_title = 'Messages';
require_once 'includes/admin-header.php';
?>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-6 border-b">
        <h3 class="text-lg font-bold text-gray-800">All Contact Messages</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($contacts as $contact): ?>
                <tr class="hover:bg-gray-50 <?php echo $contact['status'] === 'new' ? 'bg-yellow-50' : ''; ?>">
                    <td class="px-6 py-4 font-medium text-gray-800"><?php echo $contact['name']; ?></td>
                    <td class="px-6 py-4 text-gray-600 text-sm"><?php echo $contact['email']; ?></td>
                    <td class="px-6 py-4 text-gray-600 text-sm"><?php echo $contact['phone'] ?: 'N/A'; ?></td>
                    <td class="px-6 py-4 text-gray-600 text-sm max-w-xs">
                        <div class="truncate" title="<?php echo htmlspecialchars($contact['message']); ?>">
                            <?php echo substr($contact['message'], 0, 50); ?>...
                        </div>
                        <button onclick="showFullMessage(<?php echo $contact['id']; ?>)" class="text-teal-600 hover:text-teal-800 text-xs mt-1">
                            View Full
                        </button>
                    </td>
                    <td class="px-6 py-4">
                        <select onchange="window.location='contacts.php?action=status&id=<?php echo $contact['id']; ?>&status='+this.value" class="text-sm border border-gray-300 rounded px-2 py-1">
                            <option value="new" <?php echo $contact['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                            <option value="read" <?php echo $contact['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                            <option value="replied" <?php echo $contact['status'] === 'replied' ? 'selected' : ''; ?>>Replied</option>
                        </select>
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-sm"><?php echo date('M d, Y H:i', strtotime($contact['created_at'])); ?></td>
                    <td class="px-6 py-4">
                        <a href="contacts.php?action=delete&id=<?php echo $contact['id']; ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800">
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
    
    <?php if (empty($contacts)): ?>
    <div class="p-8 text-center text-gray-500">No messages found</div>
    <?php endif; ?>
</div>

<!-- Modal for full message -->
<div id="messageModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold text-gray-800">Message Details</h3>
                <button onclick="closeMessageModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div id="messageContent" class="space-y-4">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
// Store contact data in JavaScript
const contacts = <?php echo json_encode($contacts); ?>;

function showFullMessage(contactId) {
    const contact = contacts.find(c => c.id === contactId);
    if (!contact) return;
    
    const content = `
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-500">Name</label>
                <p class="font-semibold text-gray-800">${contact.name}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Email</label>
                <p class="text-gray-800">${contact.email}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Phone</label>
                <p class="text-gray-800">${contact.phone || 'N/A'}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Date</label>
                <p class="text-gray-800">${new Date(contact.created_at).toLocaleString()}</p>
            </div>
        </div>
        <div>
            <label class="text-sm text-gray-500">Message</label>
            <div class="bg-gray-50 p-4 rounded-lg mt-1 max-h-64 overflow-y-auto">
                <p class="text-gray-800 whitespace-pre-wrap break-words">${contact.message}</p>
            </div>
        </div>
        <div>
            <label class="text-sm text-gray-500">Status</label>
            <select onchange="updateStatus(${contact.id}, this.value)" class="mt-1 text-sm border border-gray-300 rounded px-2 py-1">
                <option value="new" ${contact.status === 'new' ? 'selected' : ''}>New</option>
                <option value="read" ${contact.status === 'read' ? 'selected' : ''}>Read</option>
                <option value="replied" ${contact.status === 'replied' ? 'selected' : ''}>Replied</option>
            </select>
        </div>
    `;
    
    document.getElementById('messageContent').innerHTML = content;
    document.getElementById('messageModal').classList.remove('hidden');
}

function closeMessageModal() {
    document.getElementById('messageModal').classList.add('hidden');
}

function updateStatus(contactId, status) {
    window.location.href = `contacts.php?action=status&id=${contactId}&status=${status}`;
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeMessageModal();
    }
});

// Close modal on background click
document.getElementById('messageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeMessageModal();
    }
});
</script>

<?php require_once 'includes/admin-footer.php'; ?>
