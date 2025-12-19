<!--login.php-->
<?php
require_once 'db.php';
require_once 'auth.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token'] ?? '');

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $err = '아이디 또는 비밀번호가 올바르지 않습니다.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: main.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>로그인</title>
  <style>
    :root { --border:#e6e6e6; --text:#111; --muted:#666; --bg:#f6f7f9; }
    * { box-sizing: border-box; }
    body {
      margin:0; font-family: system-ui, -apple-system, "Segoe UI", Arial, sans-serif;
      background: var(--bg); color: var(--text);
      min-height: 100vh; display:flex; align-items:center; justify-content:center;
      padding: 24px;
    }
    .card {
      width: 100%; max-width: 420px; background:#fff;
      border:1px solid var(--border); border-radius: 14px;
      box-shadow: 0 10px 30px rgba(0,0,0,.06);
      padding: 22px;
    }
    h1 { font-size: 22px; margin: 0 0 6px; }
    .sub { color: var(--muted); margin: 0 0 18px; font-size: 14px; }
    label { display:block; font-size: 13px; margin: 14px 0 6px; color:#333; }
    input {
      width:100%; padding: 12px 12px;
      border:1px solid var(--border); border-radius: 10px;
      font-size: 14px; outline: none; background:#fff;
    }
    input:focus { border-color:#c9c9c9; box-shadow: 0 0 0 3px rgba(0,0,0,.04); }
    .btn {
      width:100%; margin-top: 16px;
      padding: 12px 14px; border:0; border-radius: 10px;
      background:#111; color:#fff; font-size: 14px; cursor: pointer;
    }
    .btn:hover { opacity: .92; }
    .err {
      margin: 10px 0 0; padding: 10px 12px;
      border:1px solid #ffd2d2; background:#fff3f3; color:#b00020;
      border-radius: 10px; font-size: 13px;
    }
    .links { margin-top: 14px; text-align:center; font-size: 13px; color: var(--muted); }
    .links a { color:#111; text-decoration:none; }
    .links a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <main class="card" role="main" aria-label="로그인">
    <h1>로그인</h1>
    <p class="sub">아이디와 비밀번호를 입력하세요.</p>

    <?php if ($err): ?>
      <div class="err"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

      <label for="username">아이디</label>
      <input id="username" name="username" required maxlength="20" autofocus>

      <label for="password">비밀번호</label>
      <input id="password" type="password" name="password" required>

      <button class="btn" type="submit">로그인</button>
    </form>

    <div class="links">
      계정이 없으신가요? <a href="register.php">회원가입</a>
    </div>
  </main>
</body>
</html>
