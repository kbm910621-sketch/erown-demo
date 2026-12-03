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
