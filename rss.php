<?php
header("Content-Type: application/rss+xml; charset=utf-8");
require_once dirname(__FILE__) . "/medical-info/columns/repository.php";

$feed_conn = null;
if (file_exists(dirname(__FILE__) . "/lib/db_conn.php")) {
    @include_once dirname(__FILE__) . "/lib/db_conn.php";
    if (isset($conn) && $conn) {
        $feed_conn = $conn;
    }
}
$base_url = medinfo_get_site_base_url($feed_conn);
echo medinfo_build_rss_xml($base_url);
