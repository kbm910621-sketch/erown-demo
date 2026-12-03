<?php
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";

$notice_title = chkXSS($_POST['notice_title']);
$notice_description = chkXSS($_POST['notice_description']);
$notice_author = $_SESSION['MName'];

$file = array('', '', ''); // 기본적으로 3개의 파일을 비워둠

//파일전송
if(isset($_FILES['userfile']['name'][0]) && $_FILES['userfile']['name'][0]){ 
    $total = count($_FILES['userfile']['name']); 
    for($i=0; $i<$total; $i++) {
        $target_name = strtolower($_FILES['userfile']['name'][$i]);
        $size = $_FILES['userfile']['size'][$i];

        if($size > 5242880){
            alert("용량은 5MB 이하");
        }

        if($size > 0){ 
            $file_exp = explode(".",$target_name);
            $file_name = $file_exp[count($file_exp)-2]; 
            $file_type = $file_exp[count($file_exp)-1]; 

            $img_type = array("jpg", "jpeg", "gif", "png");
            if(array_search($file_type, $img_type) === false){
                alert("이미지가 아닙니다");
            }

            $rantime = date("mdhis", time());
            $new_filename = chr(rand(97,122)).chr(rand(97,122)).$rantime.rand(1,9).rand(1,9).".".$file_type;
            
            $dir="uploads/";  
            if(move_uploaded_file($_FILES["userfile"]["tmp_name"][$i], $dir.$new_filename)) {
                chmod($dir.$new_filename, 0777); 
                $file[$i] = $new_filename; // 파일이 있으면 배열에 추가
            }
        }
    }
}
//쿼리전송
$sql = "
INSERT INTO notice
(notice_title, notice_description, notice_author, notice_file0, notice_file1, notice_file2, notice_regdate)
VALUES (
    '$notice_title',
    '$notice_description',
    '$notice_author',
    '".(isset($file[0]) ? $file[0] : '')."',
    '".(isset($file[1]) ? $file[1] : '')."',
    '".(isset($file[2]) ? $file[2] : '')."',
    NOW()
)
";


$result = mysqli_query($conn, $sql);
if($result === false){
    echo '저장하는 과정에서 문제가 생겼습니다.<br>';
    echo '오류: ' . mysqli_error($conn); // MySQL 오류 메시지 출력
} else {
    echo "<script type='text/javascript'>alert('글을 작성했습니다');";
    echo "location.href='list.php';";
    echo "</script>";
}
?>
