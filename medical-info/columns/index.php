<?php
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";
require_once dirname(__FILE__) . "/repository.php";

$categories = medinfo_get_column_categories();
$cat_counts = medinfo_get_column_category_counts();
$all_published = medinfo_get_published_columns();
$total_count = count($all_published);

$requested_cat = isset($_GET['category']) ? trim((string)$_GET['category']) : '';
$active_cat = in_array($requested_cat, $categories, true) ? $requested_cat : '';
$columns = medinfo_get_published_columns($active_cat);

$custom_page_title = ($active_cat !== '')
    ? $active_cat . " - 생생치과 진료 가이드 | 광주 상무지구 치과 생생치과의원"
    : "생생치과 진료 가이드 | 광주 상무지구 치과 생생치과의원";
$custom_meta_desc = "전남광주통합특별시 서구 상무지구 생생치과의원의 진료 가이드 목록입니다. 임플란트, 치아교정, 신경치료, 자연치아 보존, 치주질환, 구강건강관리 등 환자들이 자주 묻는 질문과 실제 진단·치료 기준을 정리해 안내합니다.";
$custom_meta_keywords = "생생치과 진료 가이드, 광주 치과, 광주 상무지구 치과, 임플란트 과정, 플라젠 신경치료, 치아교정 진단, 자연치아 보존, 치주질환, 구강건강관리";
$custom_canonical_path = "/medical-info/columns/index.php";
$custom_og_type = "website";
$custom_extra_css = array("/css/medical-info.css");

$schema_base_url = "http://livelivedental.com";
if (isset($conn) && $conn) {
    $kw_res = mysqli_query($conn, "SELECT key_ch2 FROM keyword LIMIT 1");
    if ($kw_res) {
        $kw_row = mysqli_fetch_array($kw_res);
        if (!empty($kw_row['key_ch2'])) {
            $schema_base_url = rtrim($kw_row['key_ch2'], '/');
        }
    }
}
$list_full_url = $schema_base_url . "/medical-info/columns/index.php";

$item_list_elements = array();
foreach ($all_published as $idx => $col_item) {
    $item_list_elements[] = array(
        "@type" => "ListItem",
        "position" => $idx + 1,
        "url" => $schema_base_url . "/medical-info/columns/view.php?id=" . (int)$col_item['id'],
        "name" => $col_item['title']
    );
}

$structured_data = array(
    "@context" => "https://schema.org",
    "@graph" => array(
        array(
            "@type" => "CollectionPage",
            "@id" => $list_full_url . "#collection",
            "url" => $list_full_url,
            "name" => $custom_page_title,
            "description" => $custom_meta_desc,
            "inLanguage" => "ko-KR",
            "isPartOf" => array("@id" => $schema_base_url . "/#dentist"),
            "mainEntity" => array(
                "@type" => "ItemList",
                "itemListElement" => $item_list_elements
            )
        ),
        array(
            "@type" => "BreadcrumbList",
            "itemListElement" => array(
                array(
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "홈",
                    "item" => $schema_base_url . "/"
                ),
                array(
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "치과 진료정보",
                    "item" => $schema_base_url . "/medical-info/index.php"
                ),
                array(
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => "생생치과 진료 가이드",
                    "item" => $list_full_url
                )
            )
        )
    )
);
$custom_json_ld = medinfo_json_encode($structured_data);

include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/head.php";
?>

<body>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/blank.php"; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/skip.php"; ?>

<div id="wrap">

    <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/header.php"; ?>

    <main id="container" class="medinfo_main">
        <section class="medinfo_hero">
            <div class="medinfo_inner">
                <nav class="medinfo_breadcrumb" aria-label="현재 위치">
                    <a href="/index.php">홈</a>
                    <span aria-hidden="true">›</span>
                    <a href="/medical-info/index.php">치과 진료정보</a>
                    <span aria-hidden="true">›</span>
                    <span>생생치과 진료 가이드</span>
                </nav>
                <span class="medinfo_eyebrow">SAENGSAENG DENTAL CLINIC · TREATMENT GUIDE</span>
                <h1>생생치과 진료 가이드</h1>
                <p class="medinfo_hero_lead">
                    치과 진료와 치료에 대한 궁금증을 풀어드립니다. 환자들이 자주 묻는 질문을 중심으로 실제 진단 장비, 치료 절차 및 보존 기준을 정리한 안내 모음입니다.
                </p>
                <div class="medinfo_cta_row">
                    <a href="/medical-info/index.php" class="medinfo_btn_sub">← 치과 진료정보 전체로 돌아가기</a>
                </div>
            </div>
        </section>

        <section class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_cat_tabs" role="navigation" aria-label="진료 가이드 카테고리">
                    <a href="/medical-info/columns/index.php" class="medinfo_cat_tab<?php echo ($active_cat === '') ? ' is_active' : ''; ?>">
                        전체 <span class="medinfo_cat_count">(<?php echo (int)$total_count; ?>)</span>
                    </a>
                    <?php foreach ($categories as $cat) {
                        $cnt = isset($cat_counts[$cat]) ? (int)$cat_counts[$cat] : 0;
                        $is_cur = ($active_cat === $cat);
                    ?>
                    <a href="/medical-info/columns/index.php?category=<?php echo urlencode($cat); ?>" class="medinfo_cat_tab<?php echo $is_cur ? ' is_active' : ''; ?>">
                        <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
                        <span class="medinfo_cat_count">(<?php echo $cnt; ?>)</span>
                    </a>
                    <?php } ?>
                </div>

                <?php if (!empty($columns)) { ?>
                <ul class="medinfo_col_archive_list">
                    <?php foreach ($columns as $col) { ?>
                    <li class="medinfo_col_archive_item">
                        <a href="/medical-info/columns/view.php?id=<?php echo (int)$col['id']; ?>" class="medinfo_col_archive_link">
                            <div>
                                <span class="medinfo_col_cat"><?php echo htmlspecialchars($col['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="medinfo_col_archive_body">
                                <h2><?php echo htmlspecialchars($col['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                <p><?php echo htmlspecialchars($col['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                            <time datetime="<?php echo htmlspecialchars($col['published_at'], ENT_QUOTES, 'UTF-8'); ?>" class="medinfo_col_archive_date"><?php echo htmlspecialchars($col['published_at'], ENT_QUOTES, 'UTF-8'); ?></time>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
                <?php } else { ?>
                <div class="medinfo_empty_box">
                    선택하신 카테고리에 공개된 진료 가이드가 아직 등록되지 않았습니다.<br>
                    전체 목록이나 <a href="/medical-info/index.php">치과 진료정보 종합 안내</a>에서 진료 분야별 상세 내용을 확인하실 수 있습니다.
                </div>
                <?php } ?>
            </div>
        </section>
    </main>

    <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/footer.php"; ?>

</div>

</body>
</html>
