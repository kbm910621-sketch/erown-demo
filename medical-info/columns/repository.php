<?php
/**
 * 생생치과 진료 가이드 데이터 저장소 어댑터 (PHP 5.2+ 호환)
 *
 * 기존 구강건강정보 게시판(/board/event/) DB와 완전히 분리된 구조입니다.
 * 추후 이로운마케팅 전용 관리자 글쓰기 기능 구축 시 본 파일의 저장소 백엔드만
 * JSON 파일에서 전용 DB 테이블로 교체하면 목록·상세·진료정보·사이트맵에 동일하게 연동됩니다.
 */

define('MEDINFO_COLUMNS_DATA_FILE', dirname(__FILE__) . '/data/columns.json');

/**
 * 허용된 진료 가이드 카테고리 목록을 반환합니다.
 */
function medinfo_get_column_categories() {
    return array(
        '임플란트',
        '치아교정',
        '신경치료',
        '자연치아 보존',
        '치주질환',
        '구강건강관리'
    );
}

/**
 * PHP 5.2 환경에서도 경고 없이 동작하는 UTF-8 JSON 직렬화 헬퍼입니다.
 */
function medinfo_json_encode($value) {
    if (defined('JSON_UNESCAPED_UNICODE') && defined('JSON_UNESCAPED_SLASHES') && defined('JSON_PRETTY_PRINT')) {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
    return medinfo_json_encode_fallback($value);
}

function medinfo_json_encode_fallback($value) {
    if (is_null($value)) {
        return 'null';
    }
    if (is_bool($value)) {
        return $value ? 'true' : 'false';
    }
    if (is_int($value) || is_float($value)) {
        return (string)$value;
    }
    if (is_string($value)) {
        $search = array("\\", "\"", "\n", "\r", "\t", "\x08", "\x0c", "</");
        $replace = array("\\\\", "\\\"", "\\n", "\\r", "\\t", "\\b", "\\f", "<\\/");
        return '"' . str_replace($search, $replace, $value) . '"';
    }
    if (is_array($value)) {
        $is_list = true;
        $idx = 0;
        foreach ($value as $k => $v) {
            if ($k !== $idx) {
                $is_list = false;
                break;
            }
            $idx++;
        }
        $parts = array();
        if ($is_list) {
            foreach ($value as $v) {
                $parts[] = medinfo_json_encode_fallback($v);
            }
            return '[' . implode(',', $parts) . ']';
        }
        foreach ($value as $k => $v) {
            $parts[] = medinfo_json_encode_fallback((string)$k) . ':' . medinfo_json_encode_fallback($v);
        }
        return '{' . implode(',', $parts) . '}';
    }
    return '""';
}

/**
 * 저장소에서 전체 원시 칼럼 배열을 읽어옵니다.
 */
function medinfo_load_raw_columns() {
    if (!file_exists(MEDINFO_COLUMNS_DATA_FILE)) {
        return array();
    }
    $json = file_get_contents(MEDINFO_COLUMNS_DATA_FILE);
    if ($json === false || $json === '') {
        return array();
    }
    $decoded = json_decode($json, true);
    if (!is_array($decoded)) {
        return array();
    }
    return $decoded;
}

/**
 * 칼럼 최신순 정렬 비교 함수 (PHP 5.2 호환을 위해 명명된 함수 사용).
 */
function medinfo_compare_columns($a, $b) {
    $da = isset($a['published_at']) ? $a['published_at'] : '';
    $db = isset($b['published_at']) ? $b['published_at'] : '';
    if ($da === $db) {
        $ia = isset($a['id']) ? (int)$a['id'] : 0;
        $ib = isset($b['id']) ? (int)$b['id'] : 0;
        if ($ib === $ia) {
            return 0;
        }
        return ($ib > $ia) ? 1 : -1;
    }
    return strcmp($db, $da);
}

/**
 * 실제 발행(published) 상태이고 본문이 작성된 칼럼만 최신순으로 반환합니다.
 * 미작성(draft) 또는 본문이 비어 있는 항목은 노출하지 않습니다.
 */
function medinfo_get_published_columns($category = '', $limit = 0) {
    $all = medinfo_load_raw_columns();
    $allowed_categories = medinfo_get_column_categories();
    $filter_cat = trim((string)$category);
    if ($filter_cat !== '' && !in_array($filter_cat, $allowed_categories, true)) {
        $filter_cat = '';
    }

    $published = array();
    foreach ($all as $item) {
        if (!is_array($item)) {
            continue;
        }
        $status = isset($item['status']) ? $item['status'] : '';
        $body = isset($item['body_sections']) ? $item['body_sections'] : array();
        if ($status !== 'published' || empty($item['id']) || empty($item['title']) || empty($body)) {
            continue;
        }
        if ($filter_cat !== '' && (!isset($item['category']) || $item['category'] !== $filter_cat)) {
            continue;
        }
        $published[] = $item;
    }

    usort($published, 'medinfo_compare_columns');

    if ((int)$limit > 0) {
        return array_slice($published, 0, (int)$limit);
    }
    return $published;
}

/**
 * 특정 번호(id)의 공개 칼럼 상세 데이터를 반환합니다.
 */
function medinfo_get_published_column_by_id($id) {
    $target_id = (int)$id;
    if ($target_id <= 0) {
        return null;
    }
    $columns = medinfo_get_published_columns();
    foreach ($columns as $col) {
        if ((int)$col['id'] === $target_id) {
            return $col;
        }
    }
    return null;
}

/**
 * 카테고리별 공개 칼럼 수를 집계합니다.
 */
function medinfo_get_column_category_counts() {
    $counts = array();
    foreach (medinfo_get_column_categories() as $cat) {
        $counts[$cat] = 0;
    }
    foreach (medinfo_get_published_columns() as $col) {
        $cat = isset($col['category']) ? $col['category'] : '';
        if (isset($counts[$cat])) {
            $counts[$cat]++;
        }
    }
    return $counts;
}

/**
 * XML 1.0 특수문자 이스케이프 (PHP 5.2 호환: ENT_XML1 미사용).
 */
function medinfo_xml_escape($str) {
    return str_replace(
        array('&', '<', '>', '"', "'"),
        array('&amp;', '&lt;', '&gt;', '&quot;', '&apos;'),
        (string)$str
    );
}

/**
 * DB 설정 도메인 또는 기본 운영 도메인을 반환합니다 (https://livelivedental.com 정규화).
 */
function medinfo_get_site_base_url($conn = null) {
    $base_url = "https://livelivedental.com";
    if ($conn) {
        $kw_res = @mysqli_query($conn, "SELECT key_ch2 FROM keyword LIMIT 1");
        if ($kw_res) {
            $kw_row = @mysqli_fetch_array($kw_res);
            if (!empty($kw_row['key_ch2'])) {
                $base_url = rtrim($kw_row['key_ch2'], '/');
                if ($base_url === "http://livelivedental.com" || $base_url === "http://www.livelivedental.com") {
                    $base_url = str_replace("http://", "https://", $base_url);
                }
            }
        }
    }
    return $base_url;
}

/**
 * 사이트맵 XML 문자열을 생성합니다 (정적 sitemap.xml 및 동적 sitemap.php 공용).
 */
function medinfo_build_sitemap_xml($base_url) {
    $base_url = rtrim((string)$base_url, '/');
    $today = date('Y-m-d');
    $published_columns = medinfo_get_published_columns();

    $static_urls = array(
        array('loc' => $base_url . '/', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '1.0'),
        array('loc' => $base_url . '/medical-info/index.php', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'),
        array('loc' => $base_url . '/medical-info/columns/index.php', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.85'),
        array('loc' => $base_url . '/contents/a_type/a_1.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/a_type/a_2.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/a_type/a_3.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/b_type/b_1.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/b_type/b_2.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/b_type/b_3.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/b_type/b_4.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/b_type/b_5.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/c_type/c_1.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.75'),
        array('loc' => $base_url . '/contents/c_type/c_3.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/c_type/c_4.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/c_type/c_5.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/d_type/d_1.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.75'),
        array('loc' => $base_url . '/contents/d_type/d_2.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/d_type/d_3.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/d_type/d_4.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/e_type/e_1.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/e_type/e_2.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/e_type/e_3.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/e_type/e_4.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/f_type/f_1.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.75'),
        array('loc' => $base_url . '/contents/f_type/f_2.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.75'),
        array('loc' => $base_url . '/contents/f_type/f_3.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/f_type/f_4.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'),
        array('loc' => $base_url . '/contents/f_type/f_5.php', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7')
    );

    foreach ($published_columns as $col) {
        $col_lastmod = !empty($col['updated_at']) ? $col['updated_at'] : (!empty($col['published_at']) ? $col['published_at'] : $today);
        $static_urls[] = array(
            'loc' => $base_url . '/medical-info/columns/view.php?id=' . (int)$col['id'],
            'lastmod' => $col_lastmod,
            'changefreq' => 'monthly',
            'priority' => '0.8'
        );
    }

    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach ($static_urls as $u) {
        $xml .= "    <url>\n";
        $xml .= "        <loc>" . medinfo_xml_escape($u['loc']) . "</loc>\n";
        $xml .= "        <lastmod>" . medinfo_xml_escape($u['lastmod']) . "</lastmod>\n";
        $xml .= "        <changefreq>" . medinfo_xml_escape($u['changefreq']) . "</changefreq>\n";
        $xml .= "        <priority>" . medinfo_xml_escape($u['priority']) . "</priority>\n";
        $xml .= "    </url>\n";
    }
    $xml .= "</urlset>\n";
    return $xml;
}

/**
 * RSS 2.0 XML 문자열을 생성합니다 (정적 rss.xml 및 동적 rss.php 공용).
 */
function medinfo_build_rss_xml($base_url) {
    $base_url = rtrim((string)$base_url, '/');
    $published_columns = medinfo_get_published_columns();
    $now_rfc = date('r');

    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    $xml .= "<rss version=\"2.0\" xmlns:atom=\"http://www.w3.org/2005/Atom\">\n";
    $xml .= "  <channel>\n";
    $xml .= "    <title>생생치과의원 진료정보 및 진료 가이드</title>\n";
    $xml .= "    <link>" . medinfo_xml_escape($base_url . "/medical-info/index.php") . "</link>\n";
    $xml .= "    <description>전남광주통합특별시 서구 상무지구에서 13년간 진료해 온 생생치과의원 진료정보 및 Q&amp;A 가이드입니다.</description>\n";
    $xml .= "    <language>ko</language>\n";
    $xml .= "    <lastBuildDate>" . medinfo_xml_escape($now_rfc) . "</lastBuildDate>\n";
    $xml .= "    <atom:link href=\"" . medinfo_xml_escape($base_url . "/rss.xml") . "\" rel=\"self\" type=\"application/rss+xml\" />\n";

    $xml .= "    <item>\n";
    $xml .= "      <title>생생치과 진료정보 종합 안내</title>\n";
    $xml .= "      <link>" . medinfo_xml_escape($base_url . "/medical-info/index.php") . "</link>\n";
    $xml .= "      <description>통합치의학과 전문의 박현우 대표원장 진료, 주요 진료 분야, 디지털 진단 장비, 감염관리 기준 및 내원 안내</description>\n";
    $xml .= "      <pubDate>" . medinfo_xml_escape($now_rfc) . "</pubDate>\n";
    $xml .= "      <guid>" . medinfo_xml_escape($base_url . "/medical-info/index.php") . "</guid>\n";
    $xml .= "    </item>\n";

    foreach ($published_columns as $col) {
        $col_url = $base_url . "/medical-info/columns/view.php?id=" . (int)$col['id'];
        $pub_ts = !empty($col['published_at']) ? strtotime($col['published_at'] . " 09:00:00 +0900") : time();
        if ($pub_ts === false) {
            $pub_ts = time();
        }
        $xml .= "    <item>\n";
        $xml .= "      <title>" . medinfo_xml_escape($col['title']) . "</title>\n";
        $xml .= "      <link>" . medinfo_xml_escape($col_url) . "</link>\n";
        $xml .= "      <category>" . medinfo_xml_escape($col['category']) . "</category>\n";
        $xml .= "      <description>" . medinfo_xml_escape($col['summary']) . "</description>\n";
        $xml .= "      <pubDate>" . medinfo_xml_escape(date('r', $pub_ts)) . "</pubDate>\n";
        $xml .= "      <guid>" . medinfo_xml_escape($col_url) . "</guid>\n";
        $xml .= "    </item>\n";
    }

    $xml .= "  </channel>\n";
    $xml .= "</rss>\n";
    return $xml;
}

/**
 * 추후 관리자 기능에서 글 저장 시 정적 sitemap.xml / rss.xml 파일을 동기화할 때 호출하는 헬퍼입니다.
 */
function medinfo_sync_static_feeds($base_url = "https://livelivedental.com") {
    $root = dirname(dirname(dirname(__FILE__)));
    $smap_ok = @file_put_contents($root . "/sitemap.xml", medinfo_build_sitemap_xml($base_url));
    $rss_ok = @file_put_contents($root . "/rss.xml", medinfo_build_rss_xml($base_url));
    return ($smap_ok !== false && $rss_ok !== false);
}

