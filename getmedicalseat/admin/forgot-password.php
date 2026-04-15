<?php
// Set session settings BEFORE starting session (only if not active)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
require_once '../includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Please enter your email address';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        $db = getDB();
        
        // Check if email exists
        $stmt = $db->prepare("SELECT id, username FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        
        if (!$admin) {
            $error = 'Email address not found in our system';
        } else {
            // Generate secure random token
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database
            $stmt = $db->prepare("UPDATE admins SET reset_token = ?, token_expiry = ? WHERE id = ?");
            $stmt->bind_param("ssi", $token, $expiry, $admin['id']);
            $stmt->execute();
            $stmt->close();
            
            // For localhost testing - display the reset link
            $reset_link = ADMIN_URL . "reset-password.php?token=" . $token;
            $success = "Password reset link has been generated for testing:<br><br>"
                      . "<a href='$reset_link' class='text-teal-600 underline'>$reset_link</a><br><br>"
                      . "In production, this would be sent via email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - <?php echo SITE_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md mx-4">
        <div class="text-center mb-8">
            <div class="h-16 w-16 bg-teal-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 012 8.242m-4 0a6 6 0 00-8.242 8.242m4 0a6 6 0 00-8.242-8.242m4 0a2 2 0 00-2-2m-4 0a2 2 0 00-2 2m8 0V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v6m4 0v6m0-6v6a2 2 0 002 2h4a2 2 0 002-2v-6" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Forgot Password</h1>
            <p class="text-gray-600 text-sm mt-1">Enter your email to reset password</p>
        </div>
        
        <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            <?php echo $success; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!$success): ?>
        <form method="POST" action="">
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition-all" placeholder="Enter your email">
                </div>
                <button type="submit" class="w-full bg-teal-600 text-white font-semibold py-3 rounded-lg hover:bg-teal-700 transition-all duration-300">
                    Send Reset Link
                </button>
            </div>
        </form>
        <?php endif; ?>
        
        <div class="mt-6 text-center">
            <a href="index.php" class="text-teal-600 hover:text-teal-700 text-sm">
                &larr; Back to Login
            </a>
        </div>
    </div>
</body>
</html>
