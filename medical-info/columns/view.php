<?php
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";
require_once dirname(__FILE__) . "/repository.php";

$col_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$col = medinfo_get_published_column_by_id($col_id);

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

$custom_extra_css = array("/css/medical-info.css");

if (!$col) {
    if (function_exists('http_response_code')) {
        http_response_code(404);
    } else {
        header("HTTP/1.0 404 Not Found");
    }
    $custom_page_title = "진료 가이드를 찾을 수 없습니다 | 생생치과의원";
    $custom_meta_desc = "요청하신 생생치과 진료 가이드 문서를 찾을 수 없거나 아직 공개되지 않았습니다.";
    $custom_canonical_path = "/medical-info/columns/index.php";
    $custom_og_type = "website";
} else {
    $col_url_path = "/medical-info/columns/view.php?id=" . (int)$col['id'];
    $col_full_url = $schema_base_url . $col_url_path;
    $custom_page_title = !empty($col['meta_title']) ? $col['meta_title'] : ($col['title'] . " | 생생치과 진료 가이드");
    $custom_meta_desc = !empty($col['meta_description']) ? $col['meta_description'] : $col['summary'];
    $custom_meta_keywords = !empty($col['keywords']) ? $col['keywords'] : ($col['category'] . ", 생생치과, 치과 진료 가이드");
    $custom_canonical_path = $col_url_path;
    $custom_og_type = "article";

    $published_iso = (!empty($col['published_at']) ? $col['published_at'] : date('Y-m-d')) . "T09:00:00+09:00";
    $modified_iso = (!empty($col['updated_at']) ? $col['updated_at'] : (!empty($col['published_at']) ? $col['published_at'] : date('Y-m-d'))) . "T09:00:00+09:00";

    $structured_data = array(
        "@context" => "https://schema.org",
        "@graph" => array(
            array(
                "@type" => "Article",
                "@id" => $col_full_url . "#article",
                "mainEntityOfPage" => array(
                    "@type" => "WebPage",
                    "@id" => $col_full_url
                ),
                "headline" => $col['title'],
                "description" => $custom_meta_desc,
                "articleSection" => $col['category'],
                "datePublished" => $published_iso,
                "dateModified" => $modified_iso,
                "inLanguage" => "ko-KR",
                "author" => array(
                    "@type" => "Dentist",
                    "@id" => $schema_base_url . "/#dentist",
                    "name" => "생생치과의원"
                ),
                "publisher" => array(
                    "@type" => "Dentist",
                    "@id" => $schema_base_url . "/#dentist",
                    "name" => "생생치과의원",
                    "url" => $schema_base_url . "/"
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
                        "item" => $schema_base_url . "/medical-info/columns/index.php"
                    ),
                    array(
                        "@type" => "ListItem",
                        "position" => 4,
                        "name" => $col['title'],
                        "item" => $col_full_url
                    )
                )
            )
        )
    );
    $custom_json_ld = medinfo_json_encode($structured_data);
}

$all_columns = medinfo_get_published_columns();
$other_columns = array();
foreach ($all_columns as $item) {
    if (!$col || (int)$item['id'] !== (int)$col['id']) {
        $other_columns[] = $item;
    }
}
$other_columns = array_slice($other_columns, 0, 4);

include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/head.php";
?>

<body>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/blank.php"; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/skip.php"; ?>

<div id="wrap">

    <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/header.php"; ?>

    <main id="container" class="medinfo_main">
        <?php if (!$col) { ?>
        <section class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_empty_box">
                    <h1>요청하신 진료 가이드를 찾을 수 없습니다.</h1>
                    <p>삭제되었거나 아직 공개되지 않은 안내 문서일 수 있습니다.</p>
                    <div class="medinfo_cta_row" style="justify-content:center;">
                        <a href="/medical-info/columns/index.php" class="medinfo_btn_primary">진료 가이드 전체보기</a>
                        <a href="/medical-info/index.php" class="medinfo_btn_sub">치과 진료정보 보기</a>
                    </div>
                </div>
            </div>
        </section>
        <?php } else { ?>
        <section class="medinfo_hero">
            <div class="medinfo_inner">
                <div class="medinfo_article_wrap">
                    <nav class="medinfo_breadcrumb" aria-label="현재 위치">
                        <a href="/index.php">홈</a>
                        <span aria-hidden="true">›</span>
                        <a href="/medical-info/index.php">치과 진료정보</a>
                        <span aria-hidden="true">›</span>
                        <a href="/medical-info/columns/index.php">생생치과 진료 가이드</a>
                        <span aria-hidden="true">›</span>
                        <span><?php echo htmlspecialchars($col['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </nav>
                    <div class="medinfo_article_header">
                        <a href="/medical-info/columns/index.php?category=<?php echo urlencode($col['category']); ?>" class="medinfo_col_cat"><?php echo htmlspecialchars($col['category'], ENT_QUOTES, 'UTF-8'); ?></a>
                        <h1><?php echo htmlspecialchars($col['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                        <p class="medinfo_article_lead"><?php echo htmlspecialchars($col['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="medinfo_article_meta">
                            <span>등록일: <time datetime="<?php echo htmlspecialchars($col['published_at'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($col['published_at'], ENT_QUOTES, 'UTF-8'); ?></time></span>
                            <span>의료기관: 생생치과의원 (상무역 4번 출구 인근)</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="medinfo_sec">
            <div class="medinfo_inner">
                <article class="medinfo_article_wrap medinfo_article_body">
                    <?php foreach ($col['body_sections'] as $sec) { ?>
                    <section class="medinfo_article_sec">
                        <h2><?php echo htmlspecialchars($sec['h2'], ENT_QUOTES, 'UTF-8'); ?></h2>
                        <?php if (!empty($sec['paragraphs'])) {
                            foreach ($sec['paragraphs'] as $para) { ?>
                        <p><?php echo htmlspecialchars($para, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php }
                        } ?>
                        <?php if (!empty($sec['h3_blocks'])) {
                            foreach ($sec['h3_blocks'] as $sub) { ?>
                        <div class="medinfo_article_sub">
                            <h3><?php echo htmlspecialchars($sub['h3'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <?php if (!empty($sub['paragraphs'])) {
                                foreach ($sub['paragraphs'] as $sub_p) { ?>
                            <p><?php echo htmlspecialchars($sub_p, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php }
                            } ?>
                            <?php if (!empty($sub['bullets'])) { ?>
                            <ul class="medinfo_bullet">
                                <?php foreach ($sub['bullets'] as $b) { ?>
                                <li><?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php } ?>
                            </ul>
                            <?php } ?>
                        </div>
                        <?php }
                        } ?>
                    </section>
                    <?php } ?>

                    <blockquote class="medinfo_disclaimer">
                        장비와 자료는 진단의 정확도를 높이기 위한 보조 도구이며, 이 글은 일반 정보 안내입니다. 개인 구강 상태에 대한 판단과 치료 방법은 내원 진료를 통해 결정되어야 합니다.
                    </blockquote>

                    <?php if (!empty($col['related_links'])) { ?>
                    <aside class="medinfo_related_box" aria-label="관련 진료 안내">
                        <h2>관련 진료 페이지 및 안내</h2>
                        <div class="medinfo_sublinks">
                            <?php foreach ($col['related_links'] as $rlink) { ?>
                            <a href="<?php echo htmlspecialchars($rlink['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($rlink['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                            <?php } ?>
                            <a href="/medical-info/index.php">생생치과 진료정보 전체보기</a>
                        </div>
                    </aside>
                    <?php } ?>

                    <aside class="medinfo_handoff_box" aria-label="예약 및 상담 안내">
                        <p class="medinfo_handoff_head">진료 상담 및 내원 안내</p>
                        <p class="medinfo_handoff_note">생생치과의원 · 전남광주통합특별시 서구 상무중앙로 7, 4층 401호 (상무역 4번 출구 인근) · 전화 062-382-0275</p>
                        <div class="medinfo_cta_row">
                            <a href="tel:062-382-0275" class="medinfo_btn_primary">전화 062-382-0275</a>
                            <a href="https://naver.me/59v3NWES" target="_blank" rel="noopener noreferrer" class="medinfo_btn_sub">네이버 예약</a>
                            <a href="http://pf.kakao.com/_sUMxfn" target="_blank" rel="noopener noreferrer" class="medinfo_btn_sub">카카오톡 상담</a>
                        </div>
                    </aside>

                    <nav class="medinfo_article_footer_nav" aria-label="진료 가이드 이동">
                        <a href="/medical-info/columns/index.php" class="medinfo_btn_sub">← 진료 가이드 목록으로</a>
                        <a href="/medical-info/index.php#location" class="medinfo_btn_primary">진료시간·예약 안내 보기</a>
                    </nav>
                </article>
            </div>
        </section>

        <?php if (!empty($other_columns)) { ?>
        <section class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_article_wrap">
                    <div class="medinfo_sec_head">
                        <div>
                            <span class="medinfo_sec_num">MORE GUIDES</span>
                            <h2>다른 생생치과 진료 가이드</h2>
                        </div>
                        <a href="/medical-info/columns/index.php" class="medinfo_more_link">전체보기 →</a>
                    </div>
                    <div class="medinfo_col_preview_grid">
                        <?php foreach ($other_columns as $other) { ?>
                        <article class="medinfo_col_preview_item">
                            <a href="/medical-info/columns/view.php?id=<?php echo (int)$other['id']; ?>" class="medinfo_col_preview_link">
                                <div class="medinfo_col_meta_row">
                                    <span class="medinfo_col_cat"><?php echo htmlspecialchars($other['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <time datetime="<?php echo htmlspecialchars($other['published_at'], ENT_QUOTES, 'UTF-8'); ?>" class="medinfo_col_date"><?php echo htmlspecialchars($other['published_at'], ENT_QUOTES, 'UTF-8'); ?></time>
                                </div>
                                <h3><?php echo htmlspecialchars($other['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p><?php echo htmlspecialchars($other['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </a>
                        </article>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>
        <?php } ?>
        <?php } ?>
    </main>

    <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/footer.php"; ?>

</div>

</body>
</html>
