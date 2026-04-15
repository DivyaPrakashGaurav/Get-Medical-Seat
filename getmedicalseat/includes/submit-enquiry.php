<?php
// Set session settings BEFORE any session_start (only if not active)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_type = sanitize($_POST['form_type'] ?? 'popup');
    
    if ($form_type === 'popup' || $form_type === 'college') {
        // Handle Enquiry Form
        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $state_id = intval($_POST['state_id'] ?? 0);
        $course_id = intval($_POST['course_id'] ?? 0);
        $college_id = !empty($_POST['college_id']) ? intval($_POST['college_id']) : null;
        
        // Validation
        $errors = [];
        if (empty($name)) $errors[] = "Name is required";
        if (empty($phone) || !preg_match('/^[0-9]{10}$/', $phone)) $errors[] = "Valid 10-digit phone number is required";
        if (empty($state_id)) $errors[] = "State is required";
        if (empty($course_id)) $errors[] = "Course is required";
        
        // Validate college_id exists if provided
        if ($college_id !== null) {
            $db_check = getDB();
            $stmt_check = $db_check->prepare("SELECT id FROM colleges WHERE id = ?");
            $stmt_check->bind_param("i", $college_id);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            if ($result_check->num_rows === 0) {
                $college_id = null; // College doesn't exist, set to NULL
            }
            $stmt_check->close();
        }
        
        if (empty($errors)) {
            $db = getDB();
            
            // Use prepared statement with NULL handling for college_id
            if ($college_id === null) {
                $stmt = $db->prepare("INSERT INTO enquiries (name, phone, state_id, course_id, college_id, form_type) VALUES (?, ?, ?, ?, NULL, ?)");
                $stmt->bind_param("ssiis", $name, $phone, $state_id, $course_id, $form_type);
            } else {
                $stmt = $db->prepare("INSERT INTO enquiries (name, phone, state_id, course_id, college_id, form_type) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssiiss", $name, $phone, $state_id, $course_id, $college_id, $form_type);
            }
            
            if ($stmt->execute()) {
                setFlashMessage("Thank you! Your enquiry has been submitted successfully. We will contact you shortly.", "success");
            } else {
                setFlashMessage("Sorry, there was an error submitting your enquiry. Please try again. Error: " . $stmt->error, "error");
            }
            
            $stmt->close();
        } else {
            setFlashMessage(implode("<br>", $errors), "error");
        }
        
        // Redirect back
        $redirect = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header("Location: " . $redirect);
        exit;
        
    } elseif ($form_type === 'contact') {
        // Handle Contact Form
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $message = sanitize($_POST['message'] ?? '');
        
        // Validation
        $errors = [];
        if (empty($name)) $errors[] = "Name is required";
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
        if (empty($message)) $errors[] = "Message is required";
        
        if (empty($errors)) {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $message);
            
            if ($stmt->execute()) {
                setFlashMessage("Thank you! Your message has been sent successfully. We will get back to you soon.", "success");
            } else {
                setFlashMessage("Sorry, there was an error sending your message. Please try again.", "error");
            }
            
            $stmt->close();
        } else {
            setFlashMessage(implode("<br>", $errors), "error");
        }
        
        header("Location: " . BASE_URL . "contact");
        exit;
    }
}

// If not POST request, redirect to home
header("Location: " . BASE_URL);
exit;
?>
