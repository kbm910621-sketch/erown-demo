<?php
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";

$ev_title = chkXSS($_POST['ev_title']);
$ev_description = chkXSS($_POST['ev_description']);
$ev_author = $_SESSION['MName'];

$file = array(); // 업로드된 파일을 담을 배열

// 파일 업로드 처리
if (isset($_FILES['userfile']['name'][0]) && $_FILES['userfile']['name'][0] != "") {
    $total = count($_FILES['userfile']['name']); // 전체 파일 업로드 수
    for ($i = 0; $i < $total; $i++) {
        $target_name = strtolower($_FILES['userfile']['name'][$i]);
        $size = $_FILES['userfile']['size'][$i];

        // 파일 사이즈 체크 (5MB 이하)
        if ($size > 5242880) {
            echo "<script>alert('용량은 5MB 이하로 업로드해주세요.');</script>";
            exit;
        }

        // 파일이 실제로 존재할 경우
        if ($size > 0) {
            $file_exp = explode(".", $target_name); // 파일명과 확장자 구분
            $file_type = end($file_exp); // 확장자만 가져오기

            // 이미지 파일 확장자 체크
            $img_type = array("jpg", "jpeg", "gif", "png");
            if (!in_array($file_type, $img_type)) {
                echo "<script>alert('이미지 파일만 업로드 가능합니다.');</script>";
                exit;
            }

            $rantime = date("mdhis", time()); // 날짜 (월,일,시간,분,초)
            $file_name = chr(rand(97, 122)) . chr(rand(97, 122)) . $rantime . rand(1, 9) . rand(1, 9) . "." . $file_type; // 파일명 생성

            $dir = "uploads/"; // 업로드할 디렉터리 지정
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true); // 디렉토리가 없다면 생성
            }

            if (move_uploaded_file($_FILES["userfile"]["tmp_name"][$i], $dir . $file_name)) {
                chmod($dir . $file_name, 0777); // 파일 권한 설정
                $file[] = $file_name; // 업로드된 파일명을 배열에 저장
            } else {
                echo "<script>alert('파일 업로드 중 문제가 발생했습니다.');</script>";
                exit;
            }
        }
    }
}


// 쿼리 출력
$sql = "
INSERT INTO event
(ev_title, ev_description, ev_author, ev_file0, ev_regdate)
VALUES (
    '$ev_title',
    '$ev_description',
    '$ev_author',
    '$file[0]',

    NOW()
)
";


$result = mysqli_query($conn, $sql);
if ($result === false) {
    echo '저장하는 과정에서 문제가 생겼습니다.';
    echo 'MySQL 오류: ' . mysqli_error($conn); // 오류 메시지 확인
    error_log(mysqli_error($conn));
} else {
    echo "<script type='text/javascript'>alert('글을 작성했습니다');";
    echo "location.href='list.php';";
    echo "</script>";
}
?>



// 쿼리 출력
$sql = "
INSERT INTO event
(ev_title, ev_description, ev_author, ev_file0, ev_file1, ev_regdate)
VALUES (
    '$ev_title',
    '$ev_description',
    '$ev_author',
    '$file[0]',
    '$file[1]',
    NOW()
)
";