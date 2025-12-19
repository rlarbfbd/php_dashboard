<!--insert.php-->
<!--insert.php-->
<?php
require_once 'auth.php';
require_login();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Method Not Allowed');
}

verify_csrf($_POST['csrf_token'] ?? '');

$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$author = current_username();

if ($title === '' || $content === '') {
  http_response_code(400);
  exit('필수 항목 누락');
}

$stmt = $conn->prepare("INSERT INTO posts (title, author, content) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $title, $author, $content);
$stmt->execute();
$stmt->close();

header("Location: main.php");
exit;
?>
