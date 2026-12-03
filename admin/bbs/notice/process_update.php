<?php
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";

$notice_uid = $_POST['notice_uid'];
$notice_title = chkXSS($_POST['notice_title']);
$notice_description = chkXSS($_POST['notice_description']);

// 데이터베이스에서 현재 업로드된 파일 확인
$sql = "SELECT notice_file0, notice_file1, notice_file2 FROM notice WHERE notice_uid = '$notice_uid'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);


// 파일 삭제 처리
for ($i = 0; $i < 3; $i++) {
    // 삭제 요청이 있는지 확인
    if (isset($_POST['delete_file' . $i]) && $_POST['delete_file' . $i] == '1') {
        // 파일 삭제 로직
        // ...

        // 해당 파일 필드를 NULL로 설정
        $sql = "UPDATE notice SET notice_file{$i} = NULL WHERE notice_uid = '$notice_uid'";
        mysqli_query($conn, $sql);
    } else {
        // 삭제 요청이 없을 경우, 파일을 유지하도록 처리
        // 필요에 따라 추가 로직을 구현할 수 있습니다.
    }
}


// 업로드된 파일 수 계산
$uploaded_files = 0;
for ($i = 0; $i < 3; $i++) {
    if (!empty($row['notice_file' . $i])) {
        $uploaded_files++;
    }
}

// 파일 업로드 처리
foreach ($_FILES['userfile']['name'] as $key => $name) {
    if (!empty($name)) {
        $target_name = strtolower($name);
        $size = $_FILES['userfile']['size'][$key];

        // 파일 사이즈 체크
        if ($size > 5242880) {
            alert("용량은 5MB 이하로 업로드 해주세요.");
            continue;
        }

        // 파일 확장자 및 이름 처리
        $file_exp = explode(".", $target_name);
        $file_type = end($file_exp);
        $img_type = array("jpg", "jpeg", "gif", "png");

        if (!in_array($file_type, $img_type)) {
            alert("이미지 파일만 업로드 가능합니다.");
            continue;
        }

        $rantime = date("mdhis");
        $new_file_name = chr(rand(97, 122)) . chr(rand(97, 122)) . $rantime . rand(10, 99) . "." . $file_type;
        $dir = "uploads/";
        $upload_path = $dir . $new_file_name;

        if (move_uploaded_file($_FILES["userfile"]["tmp_name"][$key], $upload_path)) {
            chmod($upload_path, 0777);

            // 새로운 파일명 DB에 저장
            $file_db = 'notice_file' . $uploaded_files;
            $sql = "UPDATE notice SET $file_db = '$new_file_name' WHERE notice_uid = '$notice_uid'";
            mysqli_query($conn, $sql);

            // 업로드된 파일 수 증가
            $uploaded_files++;
        } else {
            alert("파일 업로드에 실패하였습니다.");
        }
    }
}



//쿼리전송
$sql = "
UPDATE notice
SET
    notice_title = '$notice_title',
    notice_description = '$notice_description'
WHERE
    notice_uid = '$notice_uid'
";

$result = mysqli_query($conn, $sql);
if($result === false){
    echo '저장하는 과정에서 문제가 생겼습니다.';
    error_log(mysqli_error($conn));
} else {
    echo "<script type='text/javascript'>alert('글을 수정했습니다');";
    echo "location.href='list.php';";
    echo "</script>";
    //header('location: author.php'); //redirect
}
?>
