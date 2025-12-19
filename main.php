<!--index.php-->
<!--main.php-->
<?php
require_once 'auth.php';
require_login();
include 'db.php';

$result = $conn->query("SELECT id, title, author, created_at FROM posts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <title>게시판 목록</title>
  <style>
    body { font-family: Arial; margin: 40px; background: #f9f9f9; }
    table { width: 100%; border-collapse: collapse; background: white; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    th { background: #eee; }
    a { text-decoration: none; color: #007bff; }
    a:hover { text-decoration: underline; }
    .topbar { display:flex; justify-content: space-between; align-items:center; margin-bottom: 12px; }
  </style>
</head>
<body>
  <div class="topbar">
    <h1 style="margin:0;">게시판 목록</h1>
    <div>
      <span><?php echo htmlspecialchars(current_username(), ENT_QUOTES, 'UTF-8'); ?>님</span>
      &nbsp;|&nbsp;
      <a href="logout.php">로그아웃</a>
    </div>
  </div>

  <table>
    <tr><th>ID</th><th>제목</th><th>작성자</th><th>작성일</th></tr>
    <?php
    while ($row = $result->fetch_assoc()) {
      $id = (int)$row['id'];
      $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
      $author = htmlspecialchars($row['author'], ENT_QUOTES, 'UTF-8');
      $created_at = htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8');

      echo "<tr>
        <td>{$id}</td>
        <td><a href='view.php?id={$id}'>{$title}</a></td>
        <td>{$author}</td>
        <td>{$created_at}</td>
      </tr>";
    }
    ?>
  </table>

  <br>
  <a href="write.php">새 글 작성</a>
</body>
</html>
