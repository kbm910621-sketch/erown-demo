<?php
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";
include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";
require_once dirname(__FILE__) . "/columns/repository.php";

$recent_columns = medinfo_get_published_columns('', 4);

$custom_page_title = "생생치과 진료정보 종합 안내 | 광주 상무지구 치과 생생치과의원";
$custom_meta_desc = "전남광주통합특별시 서구 상무지구 한자리 13년 광주 치과 생생치과의원 진료정보 종합 안내. 보건복지부 인증 통합치의학과 전문의 박현우 대표원장 진료, 임플란트·치아교정·심미치료·자연치아 보존 및 플라젠 신경치료, 3D CT·i700 구강스캐너·큐레이(Q-ray)·압력 제어 마취 보조 장비, 치아보험 청구 안내·일요일 진료 및 오시는 길.";
$custom_meta_keywords = "생생치과, 생생치과의원, 광주 치과, 광주 상무지구 치과, 전남광주통합특별시 서구 치과, 박현우 원장, 통합치의학과 전문의, 임플란트, 치아교정, 심미치료, 플라젠 신경치료, 큐레이 진단, 자연치아 보존, i700 구강스캐너, 3D CT, 일요일 진료, 치아보험 청구 안내";
$custom_canonical_path = "/medical-info/index.php";
$custom_og_type = "article";
$custom_extra_css = array("/css/medical-info.css");

// 운영 도메인 조회 (DB 설정값과 sitemap.xml 일관성 유지)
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
$page_full_url = $schema_base_url . "/medical-info/index.php";

$faq_items = array(
    array(
        "q" => "생생치과는 누가 상담과 진료를 진행하나요?",
        "a" => "생생치과의원은 보건복지부 인증 통합치의학과 전문의인 박현우 대표원장이 상담부터 진단, 치료 계획 수립 및 진료까지 직접 진행합니다."
    ),
    array(
        "q" => "평일·주말 진료시간과 점심시간, 휴진일은 어떻게 되나요?",
        "a" => "생생치과의원의 진료시간은 평일(월~금) 오전 9시~오후 6시, 토요일 오전 9시~오후 1시, 일요일 오전 10시~오후 1시입니다. 평일 내원이 어려운 분들을 위해 일요일에도 오전 진료를 운영하며, 점심시간은 오후 12시 30분~오후 2시이고 공휴일은 휴진입니다."
    ),
    array(
        "q" => "예약을 했는데도 대기 시간이 발생할 수 있나요?",
        "a" => "네, 예약 시간이라도 앞서 진료 중인 환자의 치료 내용과 시술 경과에 따라 대기 시간이 변동되거나 길어질 수 있습니다. 생생치과의원은 예약 순서를 기준으로 원활한 진료 흐름을 유지하기 위해 노력하고 있습니다."
    ),
    array(
        "q" => "치아보험 청구 절차를 병원에서 안내받을 수 있나요?",
        "a" => "네, 가능합니다. 생생치과의원은 치아보험 청구에 필요한 서류와 절차를 원내 데스크에서 안내하는 원-스톱 청구 지원 안내를 운영하고 있습니다."
    ),
    array(
        "q" => "자가용 방문 시 위치와 주차 안내는 어떻게 되나요?",
        "a" => "생생치과의원은 전남광주통합특별시 서구 상무중앙로 7(상무역 4번 출구 인근 상무타워) 4층 401호에 있습니다. 자가용 방문 시 건물 뒤편 지하 1·2층 주차장을 이용하실 수 있으며, 건물 주차장 만차 시에는 세정아울렛 주차장 이용 및 주차비 일부 지원이 가능합니다."
    ),
    array(
        "q" => "손상된 치아는 바로 발치하나요, 자연치아 보존 치료를 먼저 고려하나요?",
        "a" => "자연치아 보존 치료를 우선으로 검토합니다. 치아와 잇몸 상태를 진단한 뒤 잇몸관리, 충치치료, 신경치료, 치아재식술 등 자연치아를 유지할 수 있는 치료 옵션을 먼저 고려하고, 보존이 어려운 경우에 발치 및 임플란트를 계획합니다."
    ),
    array(
        "q" => "플라젠(PLAZEN) 신경치료는 어떤 경우에 활용되나요?",
        "a" => "충치 진행, 치아 균열(금), 치주 염증, 외상 등으로 근관치료(신경치료)가 필요한 경우 표준 근관 성형·세척·충전 치료를 시행하면서 저온 플라즈마 장비(PLAZEN)를 근관 내부 위생 관리 보조 목적으로 함께 활용합니다."
    ),
    array(
        "q" => "임플란트 치료 전에는 어떤 진단과 준비 과정을 거치나요?",
        "a" => "시술 전 3D CT 영상 검사와 i700 디지털 구강 스캐너로 골조직, 신경 위치, 인접 치아와의 각도를 분석합니다. 이후 1:1 예약제를 통해 진료 시간을 확보하고 개인별 구강 상태에 맞춘 지대주와 지르코니아 보철 계획을 수립합니다."
    ),
    array(
        "q" => "만 65세 이상 임플란트와 스케일링 건강보험은 어떻게 적용되나요?",
        "a" => "국민건강보험 기준에 따라 만 65세 이상 건강보험 가입자 중 부분 무치악 환자는 본인부담률 30%로 앞니·어금니 구분 없이 평생 최대 2개까지 임플란트 건강보험 적용 대상이 될 수 있으며(2025년 2월부터 지르코니아 보철 포함), 성인 스케일링은 연 1회 건강보험 적용 대상입니다. 실제 적용 여부는 내원 시 구강 상태와 자격 요건 확인 후 안내됩니다."
    ),
    array(
        "q" => "진료 기구 소독과 감염 관리는 어떤 방식으로 진행되나요?",
        "a" => "환자별로 개별 멸균 처리된 기구를 사용하는 1인 1기구 원칙과 정수·정화 수질 관리 시스템을 운영합니다. 핸드피스는 1차 알코올 표면 소독, 2차 살균액 처리, 세척 및 개별 포장, 3차 고압증기 멸균·건조 과정을 거쳐 전용 보관함에 보관합니다."
    )
);

$faq_schema_entities = array();
foreach ($faq_items as $faq) {
    $faq_schema_entities[] = array(
        "@type" => "Question",
        "name" => $faq["q"],
        "acceptedAnswer" => array(
            "@type" => "Answer",
            "text" => $faq["a"]
        )
    );
}

$structured_data = array(
    "@context" => "https://schema.org",
    "@graph" => array(
        array(
            "@type" => "Dentist",
            "@id" => $schema_base_url . "/#dentist",
            "name" => "생생치과의원",
            "url" => $schema_base_url . "/",
            "telephone" => "+82-62-382-0275",
            "image" => $schema_base_url . "/images/main_sub_bg_02.png",
            "address" => array(
                "@type" => "PostalAddress",
                "addressCountry" => "KR",
                "addressRegion" => "전남광주통합특별시",
                "addressLocality" => "서구",
                "streetAddress" => "상무중앙로 7, 4층 401호"
            ),
            "geo" => array(
                "@type" => "GeoCoordinates",
                "latitude" => 35.1474753,
                "longitude" => 126.8479959
            ),
            "openingHoursSpecification" => array(
                array(
                    "@type" => "OpeningHoursSpecification",
                    "dayOfWeek" => array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday"),
                    "opens" => "09:00",
                    "closes" => "18:00"
                ),
                array(
                    "@type" => "OpeningHoursSpecification",
                    "dayOfWeek" => "Saturday",
                    "opens" => "09:00",
                    "closes" => "13:00"
                ),
                array(
                    "@type" => "OpeningHoursSpecification",
                    "dayOfWeek" => "Sunday",
                    "opens" => "10:00",
                    "closes" => "13:00"
                )
            ),
            "medicalSpecialty" => array("Implantology", "Orthodontics", "CosmeticDentistry", "Endodontics", "PreventiveDentistry"),
            "founder" => array(
                "@type" => "Person",
                "name" => "박현우",
                "jobTitle" => "대표원장 · 보건복지부 인증 통합치의학과 전문의"
            ),
            "sameAs" => array(
                "https://blog.naver.com/nodie007",
                "https://www.instagram.com/livelive0275",
                "https://naver.me/59v3NWES"
            )
        ),
        array(
            "@type" => "MedicalWebPage",
            "@id" => $page_full_url . "#webpage",
            "url" => $page_full_url,
            "name" => $custom_page_title,
            "description" => $custom_meta_desc,
            "inLanguage" => "ko-KR",
            "isPartOf" => array("@id" => $schema_base_url . "/#dentist"),
            "about" => array("@id" => $schema_base_url . "/#dentist")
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
                    "item" => $page_full_url
                )
            )
        ),
        array(
            "@type" => "FAQPage",
            "mainEntity" => $faq_schema_entities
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
        <!-- 페이지 헤더 -->
        <section class="medinfo_hero">
            <div class="medinfo_inner">
                <nav class="medinfo_breadcrumb" aria-label="현재 위치">
                    <a href="/index.php">홈</a>
                    <span aria-hidden="true">›</span>
                    <span>치과 진료정보</span>
                </nav>
                <span class="medinfo_eyebrow">SAENGSAENG DENTAL CLINIC · MEDICAL INFORMATION</span>
                <h1>생생치과 진료정보 종합 안내</h1>
                <p class="medinfo_hero_lead">
                    전남광주통합특별시 서구 상무지구 한자리에서 13년간 진료해 온 광주 치과 생생치과의원의 의료진 자격, 주요 진료 분야,
                    디지털 진단 및 보조 장비, 감염관리 절차, 내원 안내를 투명하고 정확하게 정리한 종합 의료정보 페이지입니다.
                </p>

                <div class="medinfo_facts">
                    <div class="medinfo_fact_item">
                        <span class="medinfo_fact_label">의료기관명</span>
                        <span class="medinfo_fact_val">생생치과의원</span>
                    </div>
                    <div class="medinfo_fact_item">
                        <span class="medinfo_fact_label">대표원장 · 전문과목</span>
                        <span class="medinfo_fact_val">박현우 원장 (통합치의학과 전문의)</span>
                    </div>
                    <div class="medinfo_fact_item">
                        <span class="medinfo_fact_label">소재지</span>
                        <span class="medinfo_fact_val">전남광주통합특별시 서구 상무중앙로 7, 4층 401호</span>
                    </div>
                    <div class="medinfo_fact_item">
                        <span class="medinfo_fact_label">예약 및 문의전화</span>
                        <span class="medinfo_fact_val">062-382-0275</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 섹션 앵커 내비게이션 -->
        <nav class="medinfo_toc" aria-label="진료정보 목차">
            <div class="medinfo_inner">
                <ul class="medinfo_toc_list">
                    <li><a href="#intro">01. 기본정보</a></li>
                    <li><a href="#doctor">02. 대표원장</a></li>
                    <li><a href="#departments">03. 진료분야</a></li>
                    <li><a href="#equipment">04. 의료장비</a></li>
                    <li><a href="#implant">05. 임플란트</a></li>
                    <li><a href="#preservation">06. 자연치아·신경치료</a></li>
                    <li><a href="#infection">07. 감염관리</a></li>
                    <li><a href="#faq">08. FAQ</a></li>
                    <li><a href="#location">09. 진료시간·위치</a></li>
                    <li><a href="#media">10. 언론·방송</a></li>
                    <li><a href="#columns">11. 진료 가이드</a></li>
                </ul>
            </div>
        </nav>

        <!-- 01. 생생치과 소개 및 기본정보 -->
        <section id="intro" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 01</span>
                        <h2>생생치과 소개 및 기본정보</h2>
                        <p class="medinfo_sec_sub">상무지구 한자리에서 13년간 치아 보존과 책임 진료를 원칙으로 진료해 온 의료기관입니다.</p>
                    </div>
                    <a href="/contents/a_type/a_3.php" class="medinfo_more_link">병원 둘러보기 →</a>
                </div>

                <div class="medinfo_intro_grid">
                    <dl class="medinfo_dl">
                        <dt>의료기관명</dt>
                        <dd>생생치과의원</dd>
                        <dt>종별</dt>
                        <dd>치과의원</dd>
                        <dt>대표자</dt>
                        <dd>박현우 (보건복지부 인증 통합치의학과 전문의)</dd>
                        <dt>진료 연혁</dt>
                        <dd>상무지구 한자리에서 13년간 지속 진료 (정기검진·사후관리 지향)</dd>
                        <dt>주소</dt>
                        <dd>전남광주통합특별시 서구 상무중앙로 7, 4층 401호 (상무역 4번 출구 인근 상무타워 4층)</dd>
                        <dt>전화번호</dt>
                        <dd>062-382-0275</dd>
                        <dt>주요 진료분야</dt>
                        <dd>임플란트, 치아교정(전체·부분교정), 심미치료(치아성형·미백·잇몸성형), 자연치아 보존·신경치료·일반진료</dd>
                        <dt>진료 공간 특징</dt>
                        <dd>환자 심리를 고려한 미술작품 전시 진료 공간 운영</dd>
                        <dt>편의·주말 진료</dt>
                        <dd>치아보험 청구 절차 데스크 안내 · 일요일 오전 진료(10:00~13:00) 운영</dd>
                    </dl>

                    <div class="medinfo_philo_box">
                        <h3>생생치과의 핵심 진료 원칙</h3>
                        <ul class="medinfo_bullet">
                            <li><strong>자연치아 보존 우선:</strong> 발치와 임플란트를 바로 선택하기 전에 자연치아를 살릴 수 있는 보존적 치료 방법을 우선적으로 검토합니다.</li>
                            <li><strong>진단 자료 기반 계획:</strong> 3D CT와 구강 촬영 등 진단 자료를 바탕으로 환자에게 필요한 치료 계획을 수립하고 설명합니다.</li>
                            <li><strong>대표원장 직접 상담·진료:</strong> 진단부터 치료 계획 안내, 시술과 사후 관리까지 박현우 대표원장이 직접 진료합니다.</li>
                            <li><strong>장기 유지관리 중시:</strong> 치료 완료 이후에도 정기 검진과 사후 관리 시스템을 통해 구강 상태를 지속적으로 점검합니다.</li>
                        </ul>
                    </div>
                </div>

                <div class="medinfo_prose">
                    <h3>광주 치과(상무지구 생생치과의원) 내원 전, 무엇부터 확인해야 할까</h3>
                    <p>
                        광주에서 치과를 알아볼 때 가장 먼저 확인해야 할 점은 현재 본인의 구강 상태에서 어떤 진료가 필요한지 정리하고,
                        그 진료를 담당하는 의료진의 자격과 보유 진단 장비, 진료 절차를 살피는 것입니다.
                    </p>
                    <p>
                        생생치과의원은 전남광주통합특별시 서구 상무중앙로 7(상무타워 4층) 한자리에서 13년간 진료해 온 치과의원으로,
                        내원 전 확인하시면 도움이 되는 진료 기준과 준비 사항을 아래와 같이 정리했습니다.
                    </p>

                    <h4>1. 어떤 진료를 다루고, 누가 상담·진료하는가</h4>
                    <p>
                        치과 진료는 임플란트, 치아교정(전체·부분교정), 심미 보철·치아미백, 자연치아 보존·신경치료·치주 관리 등 세부 영역으로 나뉩니다.
                        생생치과의원은 보건복지부 인증 통합치의학과 전문의인 박현우 대표원장이 초진 상담부터 진단, 치료 계획 안내 및 사후 관리까지 직접 진행합니다.
                    </p>

                    <h4>2. 진단을 어떤 장비와 기준으로 설명하는가</h4>
                    <p>
                        치아 뿌리 주변 잇몸뼈 상태나 신경관 위치, 인접 치아 간격처럼 육안으로 확인하기 어려운 부분은 영상·스캔 자료를 통해 살펴야 합니다.
                        내원 시 아래 항목이 진료 과정에 포함되는지 확인해 보실 수 있습니다.
                    </p>
                    <ul class="medinfo_bullet">
                        <li>3D 디지털 영상장비(3D CT) 및 i700 3D 구강스캐너 촬영 데이터 활용 여부</li>
                        <li>초기 충치·균열 확인을 돕는 큐레이(Q-ray) 구강카메라 등 진단 결과의 화면 설명 여부</li>
                        <li>발치 전 자연치아를 보존할 수 있는 치료(충치·신경·잇몸 치료) 우선 검토 여부</li>
                    </ul>

                    <h4>3. 위생 관리와 주말·예약 운영은 어떠한가</h4>
                    <p>
                        환자별로 개별 멸균된 기구를 사용하는 1인 1기구 원칙과 핸드피스 5단계 고압증기 멸균, 정수·정화 수질 관리 시스템 운영 여부를 확인하실 수 있습니다.
                        평일 내원이 어려운 분들을 위해 토요일(09:00~13:00)과 일요일(10:00~13:00) 진료를 운영하며, 예약 시간이라도 앞선 환자분의 진료 내용에 따라 대기 시간이 변동될 수 있음을 사전에 안내합니다.
                    </p>

                    <h4>4. 방문 전 미리 정리하면 좋은 네 가지</h4>
                    <ul class="medinfo_bullet">
                        <li><strong>현재 증상과 시작 시점:</strong> 언제부터, 어떤 상황(찬 음식, 씹을 때 등)에서 불편감이 있는지</li>
                        <li><strong>복용 중인 약과 전신 질환:</strong> 혈압약, 당뇨약, 골다공증약, 항혈전제 등 복용 약물 정보</li>
                        <li><strong>과거 치과 치료 이력:</strong> 기존 신경치료, 발치, 보철물 장착 시기</li>
                        <li><strong>타 기관 소견(해당 시):</strong> 다른 곳에서 받은 검사 결과나 안내받은 치료 계획</li>
                    </ul>

                    <blockquote class="medinfo_disclaimer">
                        이 글은 일반 정보 안내이며, 개인 구강 상태에 대한 판단과 치료 계획은 내원 진료를 통해 이루어져야 합니다.
                    </blockquote>
                </div>
            </div>
        </section>

        <!-- 02. 대표원장 소개 및 전문의 자격, 주요 약력 -->
        <section id="doctor" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 02</span>
                        <h2>대표원장 소개 및 전문의 자격·주요 약력</h2>
                        <p class="medinfo_sec_sub">통합치의학과 전문의 박현우 대표원장이 직접 상담하고 진료합니다.</p>
                    </div>
                    <a href="/contents/a_type/a_1.php" class="medinfo_more_link">의료진 소개 자세히 보기 →</a>
                </div>

                <div class="medinfo_doctor_grid">
                    <div class="medinfo_doctor_photo">
                        <img src="/images/main_sub_bg_02.png" alt="생생치과의원 박현우 대표원장">
                    </div>

                    <div class="medinfo_doctor_info">
                        <span class="medinfo_doctor_role">대표원장 · 통합치의학과 전문의</span>
                        <h3>박현우 대표원장</h3>
                        <p class="medinfo_doctor_quote">
                            지속적인 연구와 풍부한 임상 경험을 바탕으로 환자 개개인의 구강 상태와 성향,
                            치료 여건을 종합적으로 고려한 맞춤형 치료 계획을 제시합니다.
                        </p>

                        <ul class="medinfo_career_list">
                            <li>보건복지부 인증 전문의 (통합치의학과)</li>
                            <li>전) 동서하나로치과 대표원장</li>
                            <li>현) 전남대학교 치의학전문대학원 외래 교수</li>
                            <li>(사)대한치과교정연구회 정회원</li>
                            <li>MTA 부분교정 프로슈머</li>
                            <li>TTM교정연구회 정회원</li>
                            <li>TMD임상연구회 정회원</li>
                            <li>듀플로 임플란트 임상자문의</li>
                            <li>스누콘 임플란트 임상자문의</li>
                            <li>메가젠 임플란트 임상자문의</li>
                            <li>오스템 임플란트 임상자문의</li>
                            <li>SNUC ABUTMENT SYSTEM 프로슈머</li>
                            <li>물방울 LASER 프로슈머</li>
                        </ul>
                    </div>
                </div>

                <div class="medinfo_two_col medinfo_mt20">
                    <div class="medinfo_panel">
                        <h3>전남대학교 치의학전문대학원 외래교수 활동</h3>
                        <p>
                            전남대학교 치의학전문대학원 외래교수(2023.09.01~2024.08.31, 2024.09.01~2025.08.31 위촉패 수여)로 임명되어
                            치과의사와 치의학자 양성을 위한 교육·임상 교류를 이어가고 있습니다.
                        </p>
                    </div>
                    <div class="medinfo_panel">
                        <h3>언론 칼럼 기고 및 방송 출연</h3>
                        <ul class="medinfo_bullet">
                            <li><strong>아시아경제 칼럼 기고:</strong> 「[기고] 디지털기기 활용 임플란트 시술 어디까지 아시나요」 (2025.07.03 게재)</li>
                            <li><strong>라디오 방송 출연:</strong> 광주 TVN 교통방송 ‘명사초청’ 프로그램 출연</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 03. 주요 진료 분야 -->
        <section id="departments" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 03</span>
                        <h2>주요 진료 분야</h2>
                        <p class="medinfo_sec_sub">자연치아 보존부터 임플란트, 교정, 심미치료까지 단계별 진료 안내 페이지와 연결됩니다.</p>
                    </div>
                </div>

                <div class="medinfo_dept_grid">
                    <article class="medinfo_card">
                        <div>
                            <h3>임플란트</h3>
                            <p class="medinfo_card_desc">
                                자연치아 보존이 어려운 경우 3D CT 진단과 디지털 데이터를 기반으로 식립 계획을 세우고,
                                개인 맞춤형 지대주와 지르코니아 보철을 적용합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>1:1 예약제 기반 시술 시간 확보</li>
                                <li>SNUC 임플란트·블루다이아몬드 임플란트</li>
                                <li>만 65세 이상 건강보험 적용 안내</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/c_type/c_1.php">생생임플란트</a>
                            <a href="/contents/c_type/c_3.php">수술 시스템 안내</a>
                            <a href="/contents/c_type/c_4.php">수술 후 관리</a>
                            <a href="/contents/c_type/c_5.php">건강보험혜택</a>
                        </div>
                    </article>

                    <article class="medinfo_card">
                        <div>
                            <h3>치아교정</h3>
                            <p class="medinfo_card_desc">
                                치아 배열과 교합 상태, 얼굴 전체의 균형을 고려한 교정 진료를 진행하며
                                전체교정과 앞니 부분교정 중 구강 구조에 적합한 장치를 선택합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>메탈교정(금속 브라켓 방식) · 세라믹교정(치아색 유사 장치)</li>
                                <li>클리피씨교정(자가결찰 장치) · 투명교정(탈착식 장치)</li>
                                <li>MTA 앞니 부분교정 및 고정식·가철식 유지장치 관리</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/d_type/d_1.php">생생치과 교정</a>
                            <a href="/contents/d_type/d_2.php">교정정밀 진단</a>
                            <a href="/contents/d_type/d_3.php">교정장치 종류</a>
                            <a href="/contents/d_type/d_4.php">유지관리</a>
                        </div>
                    </article>

                    <article class="medinfo_card">
                        <div>
                            <h3>심미치료</h3>
                            <p class="medinfo_card_desc">
                                치아 형태·색상뿐 아니라 치아와 잇몸의 조화 및 기능적 건강을 함께 고려해
                                치아 삭제량을 신중히 결정하는 심미 보철과 미백 진료를 시행합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>치아성형: 라미네이트·올세라믹</li>
                                <li>치아 색상·법랑질 상태에 맞춘 전문가 치아미백</li>
                                <li>치은절제술 기반 잇몸성형</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/e_type/e_1.php">생생심미치료</a>
                            <a href="/contents/e_type/e_2.php">치아성형</a>
                            <a href="/contents/e_type/e_3.php">치아미백 안내</a>
                            <a href="/contents/e_type/e_4.php">잇몸성형</a>
                        </div>
                    </article>

                    <article class="medinfo_card">
                        <div>
                            <h3>자연치아 살리기 · 일반진료</h3>
                            <p class="medinfo_card_desc">
                                충치·치수염·잇몸질환 진행 단계에 맞춰 치아를 보존하는 치료를 우선하며,
                                예방 중심 스케일링과 매복 사랑니 발치 진료를 제공합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>플라젠(PLAZEN) 보조 활용 신경치료</li>
                                <li>큐레이(Q-ray) 확인 및 단계별 충치 치료</li>
                                <li>사랑니 발치 및 연 1회 건강보험 스케일링</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/f_type/f_1.php">자연치아 보존</a>
                            <a href="/contents/f_type/f_2.php">플라젠신경치료</a>
                            <a href="/contents/f_type/f_3.php">충치치료</a>
                            <a href="/contents/f_type/f_4.php">사랑니발치</a>
                            <a href="/contents/f_type/f_5.php">스케일링</a>
                        </div>
                    </article>

                    <article class="medinfo_card">
                        <div>
                            <h3>환자중심 진료 시스템</h3>
                            <p class="medinfo_card_desc">
                                대표원장 1:1 설명과 상담을 기반으로 환자가 치료 과정과 예상 경과를 충분히 이해하고
                                진료를 받을 수 있는 환경을 운영합니다.
                            </p>
                            <ul class="medinfo_bullet">
                                <li>구강 촬영 기반 1:1 맞춤 상담</li>
                                <li>1인 1기구 고압증기 멸균 감염관리</li>
                                <li>정기검진 기반 장기 유지관리</li>
                            </ul>
                        </div>
                        <div class="medinfo_sublinks">
                            <a href="/contents/b_type/b_1.php">1:1 맞춤케어</a>
                            <a href="/contents/b_type/b_3.php">소통과 공감</a>
                            <a href="/contents/b_type/b_4.php">감염관리 기준</a>
                            <a href="/contents/b_type/b_5.php">사후관리 안내</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- 04. 의료장비 및 디지털 진료 시스템 -->
        <section id="equipment" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 04</span>
                        <h2>의료장비 및 디지털 진료 시스템</h2>
                        <p class="medinfo_sec_sub">정밀 진단과 환자 편의, 위생 관리를 위해 도입·활용 중인 실제 보유 장비 안내입니다.</p>
                    </div>
                    <a href="/contents/b_type/b_2.php" class="medinfo_more_link">디지털 진료시스템 보기 →</a>
                </div>

                <div class="medinfo_equip_grid">
                    <article class="medinfo_equip_card">
                        <div class="medinfo_equip_thumb">
                            <img src="/images/b02_bg01.jpg" alt="생생치과 i700 3D 디지털 구강 스캐너">
                        </div>
                        <div class="medinfo_equip_body">
                            <h3>i700 3D 구강 스캐너</h3>
                            <p>치아와 잇몸 상태를 3D로 스캔하여 구강 데이터를 신속하게 채득하는 디지털 구강 스캐너 장비입니다.</p>
                            <ul class="medinfo_bullet">
                                <li>고무 인상재 본뜨기 과정 없이 구강 내부를 디지털 스캔으로 채득</li>
                                <li>고온 멸균(오토클레이브) 가능한 스캐너 팁 사용</li>
                            </ul>
                        </div>
                    </article>

                    <article class="medinfo_equip_card">
                        <div class="medinfo_equip_thumb">
                            <img src="/images/b02_bg02.jpg" alt="생생치과 3D CT 디지털 영상 진단 장비">
                        </div>
                        <div class="medinfo_equip_body">
                            <h3>3D 디지털 영상장비 (3D CT)</h3>
                            <p>진단에 앞서 치아와 잇몸, 턱뼈 상태, 신경 위치를 입체적으로 확인하는 3차원 영상 진단 장비입니다.</p>
                            <ul class="medinfo_bullet">
                                <li>임플란트, 사랑니 발치, 치아교정 계획 수립에 활용</li>
                                <li>신속한 촬영으로 환자의 검사 편의성 고려</li>
                            </ul>
                        </div>
                    </article>

                    <article class="medinfo_equip_card">
                        <div class="medinfo_equip_thumb">
                            <img src="/images/b02_bg03.jpg" alt="생생치과 압력 제어 마취 보조 시스템 NoPain">
                        </div>
                        <div class="medinfo_equip_body">
                            <h3>압력 제어 마취 보조 시스템 (NoPain)</h3>
                            <p>시술 시 마취액 주입 압력과 속도를 제어해 국소 부위에 소량씩 일정하게 주입하는 전동식 마취 보조 장비입니다.</p>
                            <ul class="medinfo_bullet">
                                <li>주사 시 급격한 압력 변화를 줄여 일정한 속도로 주입</li>
                                <li>주사 마취에 예민한 환자나 소아 환자의 진료 협조도 고려</li>
                            </ul>
                        </div>
                    </article>

                    <article class="medinfo_equip_card">
                        <div class="medinfo_equip_thumb">
                            <img src="/images/plazen_device.png" alt="생생치과 플라젠 PLAZEN 신경치료 의료기기">
                        </div>
                        <div class="medinfo_equip_body">
                            <h3>플라젠(PLAZEN) 3D RCT 시스템</h3>
                            <p>표준 근관치료(근관 성형·세척·충전)를 우선 시행하면서 근관 내부의 위생 관리를 돕기 위해 도입한 저온 플라즈마 보조 장비입니다.</p>
                            <ul class="medinfo_bullet">
                                <li>복잡한 구조와 미세한 근관 치료 시 세척·소독 보조 활용</li>
                                <li>환자 상태와 진료 계획에 따른 근관 관리 지원</li>
                            </ul>
                        </div>
                    </article>
                </div>

                <div class="medinfo_notice_bar medinfo_mt20">
                    <h3>큐레이(Q-ray · Qraypen C) 디지털 구강카메라 진단</h3>
                    <p>
                        육안으로 확인하기 어려운 초기 충치나 치아 균열, 기존 보철물 주변 상태 등을 큐레이(Q-ray) 장비를 활용해
                        보다 세밀하게 관찰하고 진단 자료로 활용합니다.
                    </p>
                </div>
            </div>
        </section>

        <!-- 05. 임플란트 진단·수술·사후관리 시스템 -->
        <section id="implant" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 05</span>
                        <h2>임플란트 진단 · 수술 · 사후관리 시스템</h2>
                        <p class="medinfo_sec_sub">정확한 사전 진단부터 맞춤형 보철, 수술 후 정기검진까지 체계적으로 진행합니다.</p>
                    </div>
                    <a href="/contents/c_type/c_1.php" class="medinfo_more_link">임플란트 자세히 보기 →</a>
                </div>

                <div class="medinfo_step_grid">
                    <div class="medinfo_step_card">
                        <span class="medinfo_step_badge">STEP 01 · 정밀 진단</span>
                        <h3>3D CT 분석 및 1:1 상담</h3>
                        <p>3차원 CT와 디지털 스캔 데이터를 통해 골조직, 신경 위치, 인접 치아 각도를 파악하고 대표원장이 직접 1:1 상담으로 계획을 세웁니다.</p>
                    </div>
                    <div class="medinfo_step_card">
                        <span class="medinfo_step_badge">STEP 02 · 맞춤 식립</span>
                        <h3>1:1 예약제 · 맞춤 보철</h3>
                        <p>수술 당일 충분한 진료 시간을 확보해 진행하며, 개인 맞춤형 지대주와 생체 친화적 지르코니아 보철, SNUC·블루다이아몬드 임플란트를 상태에 맞게 적용합니다.</p>
                    </div>
                    <div class="medinfo_step_card">
                        <span class="medinfo_step_badge">STEP 03 · 위생 환경</span>
                        <h3>1인 1기구 멸균 시스템</h3>
                        <p>구강 내 사용되는 모든 수술 기구는 고압증기 멸균 후 개별 패킹하여 사용하며, 석션팁 등 일회용 기구는 1회 사용 후 폐기합니다.</p>
                    </div>
                    <div class="medinfo_step_card">
                        <span class="medinfo_step_badge">STEP 04 · 사후 관리</span>
                        <h3>정기검진 및 사후 관리</h3>
                        <p>수술 후에도 주기적인 검진과 교합·잇몸 상태 확인을 이어가며 임플란트를 장기적으로 유지할 수 있도록 관리합니다.</p>
                    </div>
                </div>

                <div class="medinfo_notice_bar">
                    <h3>만 65세 이상 임플란트 건강보험 적용 기준 안내</h3>
                    <p>
                        국민건강보험 기준에 따라 만 65세 이상 건강보험 가입자 중 부분 무치악 환자는 본인부담률 30%로 앞니·어금니 구분 없이 1인당 평생 최대 2개까지 건강보험 임플란트 적용 대상이 될 수 있습니다(2025년 2월부터 지르코니아 보철 적용). 실제 적용 여부는 구강 상태 및 자격 기준 확인 후 안내됩니다.
                        (<a href="/contents/c_type/c_5.php">건강보험 적용 기준 상세 보기</a>)
                    </p>
                </div>
            </div>
        </section>

        <!-- 06. 자연치아 보존 및 플라젠 신경치료 -->
        <section id="preservation" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 06</span>
                        <h2>자연치아 보존 및 플라젠 신경치료</h2>
                        <p class="medinfo_sec_sub">발치 전 치아를 살릴 수 있는 모든 보존적 치료를 우선적으로 검토합니다.</p>
                    </div>
                    <a href="/contents/f_type/f_2.php" class="medinfo_more_link">플라젠 신경치료 보기 →</a>
                </div>

                <div class="medinfo_two_col">
                    <div class="medinfo_panel">
                        <h3>단계별 자연치아 보존 원칙</h3>
                        <p>
                            치아가 손상되었을 때 곧바로 발치하기보다 자연치아의 기능과 구조를 지키는 치료를 먼저 시행합니다.
                            큐레이(Q-ray) 디지털 구강카메라를 활용한 초기 충치 정밀 확인과 정기 스케일링을 통한 잇몸 관리를 기본으로,
                            손상 정도에 따라 충치치료(레진·인레이·크라운), 신경치료, 치경부 마모증 치료, 치아재식술을 단계적으로 고려합니다.
                        </p>
                        <ul class="medinfo_bullet">
                            <li><strong>1단계:</strong> 치아 기능 회복을 위한 정밀 신경치료</li>
                            <li><strong>2단계:</strong> 법랑질·상아질·치수 진행 단계에 맞춘 충치 치료</li>
                            <li><strong>3단계:</strong> 치경부 마모증 및 치주 상태 보존 관리</li>
                        </ul>
                        <div class="medinfo_sublinks">
                            <a href="/contents/f_type/f_1.php">자연치아 보존 자세히 보기</a>
                            <a href="/contents/f_type/f_3.php">충치 단계별 치료 보기</a>
                        </div>
                    </div>

                    <div class="medinfo_panel">
                        <h3>플라젠(PLAZEN) 활용 신경치료</h3>
                        <p>
                            깊은 충치, 치아 균열, 잇몸 염증 또는 외상으로 치수(신경·혈관 조직)에 염증이 발생한 경우 근관치료가 필요합니다.
                            생생치과는 근관 성형·세척·충전으로 이어지는 표준 근관치료를 우선 시행하며, 플라젠 장비를 보조적으로 활용해 미세한 근관 내부의 위생 관리에 활용합니다.
                        </p>
                        <ul class="medinfo_bullet">
                            <li>감염 치수 확인 및 손상 신경조직 제거</li>
                            <li>표준 근관 세척·소독 및 저온 플라즈마(PLAZEN) 보조 위생 관리</li>
                            <li>생체 친화 재료를 이용한 근관 충전 마무리 및 보철 보호</li>
                        </ul>
                        <div class="medinfo_sublinks">
                            <a href="/contents/f_type/f_2.php">플라젠 신경치료 상세 안내</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 07. 환자 중심 진료 및 감염관리 시스템 -->
        <section id="infection" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 07</span>
                        <h2>환자 중심 진료 및 감염관리 시스템</h2>
                        <p class="medinfo_sec_sub">1:1 상담과 1인 1기구·고압증기 멸균 기준으로 위생적인 진료 환경을 유지합니다.</p>
                    </div>
                    <a href="/contents/b_type/b_4.php" class="medinfo_more_link">감염관리 시스템 보기 →</a>
                </div>

                <div class="medinfo_panel">
                    <h3>감염 예방 기준 및 핸드피스 멸균 5단계</h3>
                    <p>
                        환자 간 교차 감염을 예방하기 위해 모든 환자에게 개별 멸균된 기구를 사용하는 '1인 1기구 원칙'을 준수하며,
                        정수·정화 수질 관리 시스템과 대기실·진료실 소독 관리, 지속적인 직원 감염 예방 교육을 시행하고 있습니다.
                    </p>
                    <ul class="medinfo_flow_list">
                        <li>
                            <strong>01. 1차 표면 소독</strong>
                            <span>소독용 알코올을 사용하여 외부 오염 물질 제거</span>
                        </li>
                        <li>
                            <strong>02. 2차 살균 처리</strong>
                            <span>살균액을 활용해 표면 세균 소독 처리</span>
                        </li>
                        <li>
                            <strong>03. 세척 · 개별 포장</strong>
                            <span>흐르는 물로 세척 후 위생적 개별 포장 진행</span>
                        </li>
                        <li>
                            <strong>04. 3차 고압증기 멸균</strong>
                            <span>멸균기를 이용해 고압증기 멸균 및 건조 처리</span>
                        </li>
                        <li>
                            <strong>05. 전용 보관 관리</strong>
                            <span>소독 및 멸균 완료 기구를 전용 보관함에 위생 보관</span>
                        </li>
                    </ul>
                </div>

                <div class="medinfo_two_col medinfo_mt20">
                    <div class="medinfo_panel">
                        <h3>치아보험 청구 절차 안내</h3>
                        <p>
                            치아보험 청구에 필요한 서류와 절차를 환자분들이 원활하게 확인하실 수 있도록
                            원내 데스크에서 원-스톱 청구 절차 안내를 지원하고 있습니다.
                        </p>
                        <ul class="medinfo_bullet">
                            <li>치료 후 보험 청구에 필요한 서류·절차 데스크 안내 가능</li>
                            <li>개인 가입 보험 약관에 따른 청구 방법 확인 지원</li>
                        </ul>
                    </div>
                    <div class="medinfo_panel">
                        <h3>예약 순서 및 대기시간 안내</h3>
                        <p>
                            치과 예약 제도는 정해진 예약 순서를 기준으로 진행되나,
                            앞에 진료 중인 환자분의 치료 내용과 시술 진행에 따라 대기 시간이 길어지거나 변동될 수 있습니다.
                        </p>
                        <ul class="medinfo_bullet">
                            <li>예약 순서 기준 진료 및 치료별 대기 변동 사전 안내</li>
                            <li>충분한 설명과 차분한 진료를 위한 사전 양해 안내</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 08. 자주 묻는 질문 (FAQ) -->
        <section id="faq" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 08</span>
                        <h2>자주 묻는 질문 (FAQ)</h2>
                        <p class="medinfo_sec_sub">진료 방식, 시간·주차, 건강보험 적용, 감염관리에 대해 자주 묻는 질문과 답변입니다.</p>
                    </div>
                </div>

                <div class="medinfo_faq_list">
                    <?php foreach ($faq_items as $idx => $faq) { ?>
                    <details class="medinfo_faq_item"<?php echo ($idx === 0) ? ' open' : ''; ?>>
                        <summary><?php echo htmlspecialchars($faq["q"], ENT_QUOTES, "UTF-8"); ?></summary>
                        <div class="medinfo_faq_ans">
                            <?php echo htmlspecialchars($faq["a"], ENT_QUOTES, "UTF-8"); ?>
                        </div>
                    </details>
                    <?php } ?>
                </div>
            </div>
        </section>

        <!-- 09. 진료시간, 위치, 주차 및 예약 안내 -->
        <section id="location" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 09</span>
                        <h2>진료시간 · 위치 · 주차 및 예약 안내</h2>
                        <p class="medinfo_sec_sub">평일 및 주말(토·일요일) 진료시간과 상무지구 오시는 길, 주차 이용 안내입니다.</p>
                    </div>
                    <a href="/contents/a_type/a_2.php" class="medinfo_more_link">진료안내/오시는길 자세히 보기 →</a>
                </div>

                <div class="medinfo_table_wrap">
                    <table class="medinfo_table">
                        <tbody>
                            <tr>
                                <th scope="row">평일 (월~금)</th>
                                <td>오전 09:00 ~ 오후 06:00</td>
                                <th scope="row">점심시간</th>
                                <td>오후 12:30 ~ 오후 02:00</td>
                            </tr>
                            <tr>
                                <th scope="row">토요일</th>
                                <td>오전 09:00 ~ 오후 01:00</td>
                                <th scope="row">일요일</th>
                                <td>오전 10:00 ~ 오후 01:00 (평일 내원이 어려운 분 대상 주말 진료 / 공휴일 휴진)</td>
                            </tr>
                            <tr>
                                <th scope="row">병원 위치</th>
                                <td colspan="3">전남광주통합특별시 서구 상무중앙로 7, 4층 401호 (지하철 상무역 4번 출구, 상무타워 스타벅스 건물 4층)</td>
                            </tr>
                            <tr>
                                <th scope="row">주차 안내</th>
                                <td colspan="3">건물 뒤편 지하 1·2층 이용 가능 (토·일요일 여유) · 건물 만차 시 세정아울렛 주차 이용 (주차비 일부 지원)</td>
                            </tr>
                            <tr>
                                <th scope="row">예약 · 상담</th>
                                <td colspan="3">전화 <a href="tel:062-382-0275">062-382-0275</a> · 네이버 예약 · 카카오톡 1:1 상담 (앞 환자 치료 내용에 따라 대기 변동 가능 · 치아보험 청구 데스크 문의)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="medinfo_cta_row">
                    <a href="https://naver.me/59v3NWES" target="_blank" rel="noopener noreferrer" class="medinfo_btn_primary">네이버 예약 바로가기</a>
                    <a href="http://pf.kakao.com/_sUMxfn" target="_blank" rel="noopener noreferrer" class="medinfo_btn_sub">카카오톡 상담하기</a>
                    <a href="https://place.map.kakao.com/267624748" target="_blank" rel="noopener noreferrer" class="medinfo_btn_sub">카카오맵 위치 보기</a>
                </div>
            </div>
        </section>

        <!-- 10. 언론·방송 -->
        <section id="media" class="medinfo_sec medinfo_sec_alt">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 10</span>
                        <h2>언론·방송</h2>
                        <p class="medinfo_sec_sub">박현우 대표원장의 실제 언론 기고 기사 및 라디오 방송 출연 출처를 확인하실 수 있습니다.</p>
                    </div>
                </div>

                <div class="medinfo_media_grid">
                    <article class="medinfo_media_card">
                        <div>
                            <span class="medinfo_col_tag is_accent">언론 기고 · 아시아경제 (2025.07.03)</span>
                            <h3>[기고] 디지털기기 활용 임플란트 시술 어디까지 아시나요</h3>
                            <p>박현우 광주 생생치과 대표원장이 아시아경제 기고를 통해 3D CT 등 디지털 기기가 임플란트 진단부터 보철 과정까지 활용되는 흐름을 소개했습니다.</p>
                        </div>
                        <a href="https://view.asiae.co.kr/article/2025070315304082367" target="_blank" rel="noopener noreferrer" class="medinfo_ext_link">아시아경제 기사 원문 보기 →</a>
                    </article>

                    <article class="medinfo_media_card">
                        <div>
                            <span class="medinfo_col_tag is_accent">방송 출연 · TBN 전남광주교통방송</span>
                            <h3>《tbn차차차》 명사의 내 노래를 부탁해 - 박현우 대표원장 출연</h3>
                            <p>한국도로교통공단 TBN 전남광주교통방송 《tbn차차차》 ‘명사의 내 노래를 부탁해’ 코너에 광주서구치과의사회 총무이사·생생치과 박현우 대표원장이 출연한 방송입니다.</p>
                        </div>
                        <a href="https://www.youtube.com/watch?v=ica85dSLlas" target="_blank" rel="noopener noreferrer" class="medinfo_ext_link">TBN 공식 유튜브 방송 보기 →</a>
                    </article>
                </div>
            </div>
        </section>

        <!-- 11. 생생치과 진료 가이드 -->
        <section id="columns" class="medinfo_sec">
            <div class="medinfo_inner">
                <div class="medinfo_sec_head">
                    <div>
                        <span class="medinfo_sec_num">SECTION 11</span>
                        <h2>생생치과 진료 가이드</h2>
                        <p class="medinfo_sec_sub">치과 진료와 치료에 대한 궁금증을 풀어드립니다.</p>
                    </div>
                    <a href="/medical-info/columns/index.php" class="medinfo_more_link">전체보기 →</a>
                </div>

                <?php if (!empty($recent_columns)) { ?>
                <div class="medinfo_col_preview_grid">
                    <?php foreach ($recent_columns as $col) { ?>
                    <article class="medinfo_col_preview_item">
                        <a href="/medical-info/columns/view.php?id=<?php echo (int)$col['id']; ?>" class="medinfo_col_preview_link">
                            <div class="medinfo_col_meta_row">
                                <span class="medinfo_col_cat"><?php echo htmlspecialchars($col['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <time datetime="<?php echo htmlspecialchars($col['published_at'], ENT_QUOTES, 'UTF-8'); ?>" class="medinfo_col_date"><?php echo htmlspecialchars($col['published_at'], ENT_QUOTES, 'UTF-8'); ?></time>
                            </div>
                            <h3><?php echo htmlspecialchars($col['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($col['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </a>
                    </article>
                    <?php } ?>
                </div>
                <?php } else { ?>
                <div class="medinfo_empty_box">등록된 진료 가이드가 아직 없습니다.</div>
                <?php } ?>
            </div>
        </section>
    </main>

    <?php include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/footer.php"; ?>

</div>

</body>
</html>
