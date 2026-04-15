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

// Get statistics
$stats = [
    'colleges' => $db->query("SELECT COUNT(*) as count FROM colleges")->fetch_assoc()['count'],
    'courses' => $db->query("SELECT COUNT(*) as count FROM courses")->fetch_assoc()['count'],
    'states' => $db->query("SELECT COUNT(*) as count FROM states")->fetch_assoc()['count'],
    'cities' => $db->query("SELECT COUNT(*) as count FROM cities")->fetch_assoc()['count'],
    'enquiries' => $db->query("SELECT COUNT(*) as count FROM enquiries WHERE status = 'new'")->fetch_assoc()['count'],
    'contacts' => $db->query("SELECT COUNT(*) as count FROM contacts WHERE status = 'new'")->fetch_assoc()['count'],
    'news' => $db->query("SELECT COUNT(*) as count FROM news")->fetch_assoc()['count'],
];

// Get recent enquiries
$recent_enquiries = [];
$result = $db->query("SELECT e.*, c.name as course_name, s.name as state_name FROM enquiries e LEFT JOIN courses c ON e.course_id = c.id LEFT JOIN states s ON e.state_id = s.id ORDER BY e.created_at DESC LIMIT 5");
while ($row = $result->fetch_assoc()) {
    $recent_enquiries[] = $row;
}

// Get recent contacts
$recent_contacts = [];
$result = $db->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
while ($row = $result->fetch_assoc()) {
    $recent_contacts[] = $row;
}

$page_title = 'Dashboard';
require_once 'includes/admin-header.php';
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Colleges -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Colleges</p>
                <p class="text-3xl font-bold text-gray-800"><?php echo $stats['colleges']; ?></p>
            </div>
            <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center">
                <svg class="h-6 w-6 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
        </div>
        <a href="colleges.php" class="text-teal-600 text-sm hover:text-teal-700 mt-4 inline-block">Manage Colleges &rarr;</a>
    </div>
    
    <!-- Courses -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Courses</p>
                <p class="text-3xl font-bold text-gray-800"><?php echo $stats['courses']; ?></p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
        </div>
        <a href="courses.php" class="text-blue-600 text-sm hover:text-blue-700 mt-4 inline-block">Manage Courses &rarr;</a>
    </div>
    
    <!-- Enquiries -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">New Enquiries</p>
                <p class="text-3xl font-bold text-gray-800"><?php echo $stats['enquiries']; ?></p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </div>
        </div>
        <a href="enquiries.php" class="text-yellow-600 text-sm hover:text-yellow-700 mt-4 inline-block">View Enquiries &rarr;</a>
    </div>
    
    <!-- Contacts -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">New Messages</p>
                <p class="text-3xl font-bold text-gray-800"><?php echo $stats['contacts']; ?></p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
        </div>
        <a href="contacts.php" class="text-purple-600 text-sm hover:text-purple-700 mt-4 inline-block">View Messages &rarr;</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Enquiries -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-800">Recent Enquiries</h2>
        </div>
        <div class="divide-y">
            <?php if (empty($recent_enquiries)): ?>
            <p class="p-6 text-gray-500 text-center">No enquiries yet</p>
            <?php else: ?>
                <?php foreach ($recent_enquiries as $enquiry): ?>
                <div class="p-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium text-gray-800"><?php echo $enquiry['name']; ?></p>
                            <p class="text-sm text-gray-500"><?php echo $enquiry['phone']; ?></p>
                            <div class="flex items-center space-x-2 mt-1 text-sm">
                                <span class="bg-teal-100 text-teal-700 px-2 py-0.5 rounded"><?php echo $enquiry['course_name'] ?? 'N/A'; ?></span>
                                <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded"><?php echo $enquiry['state_name'] ?? 'N/A'; ?></span>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400"><?php echo date('M d', strtotime($enquiry['created_at'])); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="p-4 border-t bg-gray-50">
            <a href="enquiries.php" class="text-teal-600 text-sm hover:text-teal-700">View All Enquiries &rarr;</a>
        </div>
    </div>
    
    <!-- Recent Contacts -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-800">Recent Messages</h2>
        </div>
        <div class="divide-y">
            <?php if (empty($recent_contacts)): ?>
            <p class="p-6 text-gray-500 text-center">No messages yet</p>
            <?php else: ?>
                <?php foreach ($recent_contacts as $contact): ?>
                <div class="p-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium text-gray-800"><?php echo $contact['name']; ?></p>
                            <p class="text-sm text-gray-500"><?php echo $contact['email']; ?></p>
                            <p class="text-sm text-gray-600 mt-1 line-clamp-1"><?php echo substr($contact['message'], 0, 60); ?>...</p>
                        </div>
                        <span class="text-xs text-gray-400"><?php echo date('M d', strtotime($contact['created_at'])); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="p-4 border-t bg-gray-50">
            <a href="contacts.php" class="text-teal-600 text-sm hover:text-teal-700">View All Messages &rarr;</a>
        </div>
    </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
