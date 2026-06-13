<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';


    $name    = trim($name);
    $email   = trim($email);
    $phone   = trim($phone);
    $message = trim($message);

  
    $data  = "========================\n";
    $data .= "نام: " . $name . "\n";
    $data .= "ایمیل: " . $email . "\n";
    $data .= "تلفن: " . $phone . "\n";
    $data .= "پیام:\n" . $message . "\n";
    $data .= "تاریخ: " . date("Y-m-d H:i:s") . "\n";
    $data .= "========================\n\n";

  
    file_put_contents("messages.txt", $data, FILE_APPEND);

   
    header("Location: index.html?status=success");
    exit;
}

?>