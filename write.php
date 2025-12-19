<!--write.php-->
<!--write.php-->
<?php
require_once 'auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title>글 작성</title>
  <style>
    body { font-family: Arial; margin: 40px; }
    input, textarea { width: 100%; padding: 10px; margin-top: 10px; }
    button { margin-top: 15px; padding: 10px 20px; }
  </style>
</head>
<body>
  <h1>새 글 작성</h1>
  <p><b>작성자:</b> <?php echo htmlspecialchars(current_username(), ENT_QUOTES, 'UTF-8'); ?></p>

  <form action="insert.php" method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

    <label>제목</label><br>
    <input type="text" name="title" required><br>

    <label>내용</label><br>
    <textarea name="content" rows="6" required></textarea><br>

    <button type="submit">등록</button>
  </form>

  <br>
  <a href="main.php">← 목록으로</a>
</body>
</html>
