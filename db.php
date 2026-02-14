<?php
$servername = "localhost";
$username = "root"; // معمولا root تو لوکال
$password = ""; // معمولا خالی تو XAMPP
$dbname = "products_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("اتصال نشد! مشکل: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>