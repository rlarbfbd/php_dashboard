<!--db.php-->
<?php
$conn = mysqli_connect("localhost", "root", ""); // 서버 연결

if ($conn) {
    // echo "DB 접속 성공<br>";
    mysqli_select_db($conn, "board"); // DB 선택
} else {
	echo "DB 연결 실패";
    die("DB 연결 실패: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>

