<?php
// send-message.php - SIMPLIFIED VERSION

// Check if form was submitted
if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])) {
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
    // Your email
    $to = "editorathi1@gmail.com";
    $subject = "Portfolio Contact: $name";
    
    // Email body
    $body = "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Message: $message\n";
    
    // Email headers
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    
    // Send email
    if(mail($to, $subject, $body, $headers)) {
        header("Location: thank-you.html");
        exit;
    } else {
        header("Location: error.html");
        exit;
    }
} else {
    header("Location: index.html");
    exit;
}
?>