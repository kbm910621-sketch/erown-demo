<?php
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";

if (!isset($_POST['ev_uid']) || empty($_POST['ev_uid'])) {
    die("잘못된 접근입니다. ev_uid 값이 없습니다.");
}

$ev_uid = mysqli_real_escape_string($conn, $_POST['ev_uid']);

// ✅ 기존 데이터 조회
$sql = "SELECT * FROM event WHERE ev_uid = '$ev_uid'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("쿼리 실행 실패: " . mysqli_error($conn)); // SQL 실행 오류 확인
}

$row = mysqli_fetch_array($result, MYSQLI_ASSOC);
if (!$row) {
    die("데이터를 찾을 수 없습니다. 이미 삭제되었거나 존재하지 않습니다.");
}

// ✅ 기존 첨부파일 삭제
for ($i = 0; $i < 5; $i++) {
    if (!empty($row["ev_file$i"])) {
        $file_path = "uploads/" . $row["ev_file$i"];
        if (file_exists($file_path) && is_file($file_path)) {
            unlink($file_path);
        }
    }
}

// ✅ 데이터 삭제
$sql_delete = "DELETE FROM event WHERE ev_uid = '$ev_uid'";
$result_delete = mysqli_query($conn, $sql_delete);

if (!$result_delete) {
    die("삭제 실패: " . mysqli_error($conn)); // 삭제 실패 시 오류 메시지 출력
}

if (mysqli_affected_rows($conn) == 0) {
    die("삭제할 데이터가 없습니다. 이미 삭제되었거나 존재하지 않습니다.");
}

echo "<script>alert('삭제되었습니다.'); location.href='list.php';</script>";
?>
