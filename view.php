<!--view.php-->
<!--view.php-->
<?php
require_once 'auth.php';
require_login();
include 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  http_response_code(400);
  exit('Invalid id');
}

$stmt = $conn->prepare("SELECT id, title, author, content, created_at FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
  http_response_code(404);
  exit('Not Found');
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></title>
  <style>
    body { font-family: Arial; margin: 40px; }
    .content { white-space: pre-line; margin-top: 20px; }
  </style>
</head>
<body>
  <h1><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
  <p><b>작성자:</b> <?php echo htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8'); ?></p>
  <p><b>작성일:</b> <?php echo htmlspecialchars($post['created_at'], ENT_QUOTES, 'UTF-8'); ?></p>
  <hr>
  <div class="content"><?php echo nl2br(htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8')); ?></div>
  <hr>

  <a href="main.php">← 목록으로</a>
  &nbsp;|&nbsp;

  <form action="delete.php" method="post" style="display:inline;" onsubmit="return confirm('정말 삭제하시겠습니까?');">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="id" value="<?php echo (int)$post['id']; ?>">
    <button type="submit">삭제</button>
  </form>
</body>
</html>
