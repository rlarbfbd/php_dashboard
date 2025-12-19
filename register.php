<!--register.php-->
<?php
require_once 'db.php';
require_once 'auth.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token'] ?? '');

    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($username === '' || $password === '' || $password2 === '') {
        $err = '모든 항목을 입력하세요.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) {
        $err = '아이디는 4~20자의 영문, 숫자, _ 만 가능합니다.';
    } elseif (strlen($password) < 8) {
        $err = '비밀번호는 8자 이상이어야 합니다.';
    } elseif ($password !== $password2) {
        $err = '비밀번호가 일치하지 않습니다.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");

        try {
            $stmt->bind_param("ss", $username, $hash);
            $stmt->execute();

            // 자동 로그인
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$conn->insert_id;
            $_SESSION['username'] = $username;

            header("Location: main.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $err = '이미 사용 중인 아이디입니다.';
        }
    }
}
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>회원가입</title>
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
      width:100%; max-width:420px; background:#fff;
      border:1px solid var(--border); border-radius:14px;
      box-shadow: 0 10px 30px rgba(0,0,0,.06);
      padding:22px;
    }
    h1 { font-size:22px; margin:0 0 6px; }
    .sub { color:var(--muted); margin:0 0 18px; font-size:14px; }
    label { display:block; font-size:13px; margin:14px 0 6px; }
    input {
      width:100%; padding:12px;
      border:1px solid var(--border); border-radius:10px;
      font-size:14px; outline:none;
    }
    input:focus { border-color:#c9c9c9; box-shadow:0 0 0 3px rgba(0,0,0,.04); }
    .btn {
      width:100%; margin-top:16px;
      padding:12px; border:0; border-radius:10px;
      background:#111; color:#fff; font-size:14px; cursor:pointer;
    }
    .btn:hover { opacity:.92; }
    .err {
      margin:10px 0 0; padding:10px 12px;
      border:1px solid #ffd2d2; background:#fff3f3; color:#b00020;
      border-radius:10px; font-size:13px;
    }
    .links {
      margin-top:14px; text-align:center;
      font-size:13px; color:var(--muted);
    }
    .links a { color:#111; text-decoration:none; }
    .links a:hover { text-decoration:underline; }
  </style>
</head>
<body>
  <main class="card" role="main" aria-label="회원가입">
    <h1>회원가입</h1>
    <p class="sub">새 계정을 생성하세요.</p>

    <?php if ($err): ?>
      <div class="err"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

      <label for="username">아이디</label>
      <input id="username" name="username" maxlength="20" required>

      <label for="password">비밀번호</label>
      <input id="password" type="password" name="password" required>

      <label for="password2">비밀번호 확인</label>
      <input id="password2" type="password" name="password2" required>

      <button class="btn" type="submit">회원가입</button>
    </form>

    <div class="links">
      이미 계정이 있으신가요? <a href="login.php">로그인</a>
    </div>
  </main>
</body>
</html>
