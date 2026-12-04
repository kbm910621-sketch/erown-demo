<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/gnb_set.php";?>
<?
//페이지 타이틀
$sql = "SELECT * FROM title";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);


$pageName = basename($_SERVER['PHP_SELF']); //페이지이름
$dirPage = strtolower(dirname($_SERVER['PHP_SELF'])); //폴더이름

if(strstr($pageName,"index")){
    $page_title = $row['tit_ch1'];
}else if(strstr($dirPage,"a_type")){
    $page_title = $row['tit_ch2'];
}else if(strstr($dirPage,"b_type")){
    $page_title = $row['tit_ch3'];
}else if(strstr($dirPage,"c_type")){
    $page_title = $row['tit_ch4'];
}else if(strstr($dirPage,"d_type")){
    $page_title = $row['tit_ch5'];
}else if(strstr($dirPage,"e_type")){
    $page_title = $row['tit_ch6'];
}else if(strstr($dirPage,"board")){
    $page_title = $row['tit_ch13'];
}else{
    $page_title = $row['tit_ch1'];
}

if(empty($page_title)){
    $page_title = $row['tit_ch1'];
}

//페이지 키워드
$sql = "SELECT * FROM keyword";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);

$key_title = $row['key_ch1'];
$key_url = $row['key_ch2'];
$key_img = $row['key_ch3'];
$key_word = $row['key_ch4'];
$key_desc = $row['key_ch5'];

$site_base_url = !empty($key_url) ? rtrim($key_url, '/') : 'https://livelivedental.com';
if ($site_base_url === 'http://livelivedental.com' || $site_base_url === 'http://www.livelivedental.com') {
    $site_base_url = str_replace('http://', 'https://', $site_base_url);
}
$head_title = !empty($custom_page_title) ? $custom_page_title : $page_title;
$head_keywords = !empty($custom_meta_keywords) ? $custom_meta_keywords : $key_word;
$head_canonical = !empty($custom_canonical_url) ? $custom_canonical_url : (!empty($custom_canonical_path) ? $site_base_url . $custom_canonical_path : $site_base_url . '/');
$head_desc = !empty($custom_meta_desc) ? $custom_meta_desc : $key_desc;
$head_og_type = !empty($custom_og_type) ? $custom_og_type : 'website';
$head_og_title = !empty($custom_og_title) ? $custom_og_title : (!empty($custom_page_title) ? $custom_page_title : $key_title);
$head_og_desc = !empty($custom_og_desc) ? $custom_og_desc : $head_desc;
$head_og_url = !empty($custom_og_url) ? $custom_og_url : $head_canonical;
$head_og_image = !empty($custom_og_image) ? $custom_og_image : $key_img;
?>

<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, width=device-width" />
<meta name="format-detection" content="telephone=no" /><!-- 전화번호 자동링크 없애기 -->
<meta name="naver-site-verification" content="b35fbcc7c1687dd25672aa3caa4d171e5b3f8a76" />

<link rel="canonical" href="<?=htmlspecialchars($head_canonical, ENT_QUOTES, 'UTF-8')?>">
<link rel="alternate" type="application/rss+xml" title="생생치과의원 진료정보 RSS" href="<?=htmlspecialchars($site_base_url . '/rss.xml', ENT_QUOTES, 'UTF-8')?>">

<meta name="keywords" content="<?=htmlspecialchars($head_keywords, ENT_QUOTES, 'UTF-8')?>"><!-- 키워드 제공 -->
<meta name="description" content="<?=htmlspecialchars($head_desc, ENT_QUOTES, 'UTF-8')?>"><!-- 요약정보 -->
<meta name="robots" content="all"><!-- 검색로봇 -->

<meta property="og:type" content="<?=htmlspecialchars($head_og_type, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:title" content="<?=htmlspecialchars($head_og_title, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:description" content="<?=htmlspecialchars($head_og_desc, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:image" content="<?=htmlspecialchars($head_og_image, ENT_QUOTES, 'UTF-8')?>">
<meta property="og:url" content="<?=htmlspecialchars($head_og_url, ENT_QUOTES, 'UTF-8')?>">
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<link type="text/css" rel="stylesheet" href="/css/import.css">
<?php if(!empty($custom_extra_css)){
    foreach((array)$custom_extra_css as $extra_css_href){ ?>
<link type="text/css" rel="stylesheet" href="<?=htmlspecialchars($extra_css_href, ENT_QUOTES, 'UTF-8')?>">
<?php }} ?>
<link type="text/css" rel="stylesheet" href="/css/jquery-ui.css">
<link type="text/css" rel="stylesheet" href="/css/animate.css">
<script src="/js/jquery-1.12.4.js"></script>
<script src="/js/jquery-ui.js"></script>
<script src="/js/design.js"></script>
<script src="/js/checkform.js"></script>
<script src="/js/wow.min.js"></script>
<script src="/js/jquery.bxslider.js"></script>
<link rel="shortcut icon" href="/images/ge.ico" type="image/x-icon">
<title><?=htmlspecialchars($head_title, ENT_QUOTES, 'UTF-8')?></title>
<?php if(!empty($custom_json_ld)){ ?>
<script type="application/ld+json">
<?=$custom_json_ld?>
</script>
<?php } ?>
</head>
