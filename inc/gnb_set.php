<?php
$pageName = basename($_SERVER['PHP_SELF']); //페이지이름
$dirPage = strtolower(dirname($_SERVER['PHP_SELF'])); //폴더이름

//서브메뉴 사용여부
$use_depth = "depth_active"; //서브메뉴 사용 안할땐 주석처리

//메뉴 개수
$main_cnt = "6"; //최대 11
$sub_cnt_1 = "3"; //최대 10
$sub_cnt_2 = "5";
$sub_cnt_3 = "5";
$sub_cnt_4 = "4";
$sub_cnt_5 = "4";
$sub_cnt_6 = "5";
// $sub_cnt_7 = "9";
// $sub_cnt_8 = "9";
// $sub_cnt_9 = "9";
// $sub_cnt_10 = "9";
// $sub_cnt_11 = "9";
$sub_cnt_12 = "3";

//메인 메뉴 링크 설정
$gnb_folder_1 = "/contents/a_type/a_1";
$gnb_folder_2 = "/contents/b_type/b_1";
$gnb_folder_3 = "/contents/c_type/c_1";
$gnb_folder_4 = "/contents/d_type/d_1";
$gnb_folder_5 = "/contents/e_type/e_1";
$gnb_folder_6 = "/contents/f_type/f_1";
// $gnb_folder_7 = "/contents/g_type/g_1";
// $gnb_folder_8 = "/contents/h_type/h_1";
// $gnb_folder_9 = "/contents/i_type/i_1";
// $gnb_folder_10 = "/contents/j_type/j_1";
// $gnb_folder_11 = "/contents/k_type/k_1";
$gnb_folder_12 = "/board/notice/list.php";

$sub_folder_1 = "/contents/a_type/a_";
$sub_folder_2 = "/contents/b_type/b_";
$sub_folder_3 = "/contents/c_type/c_";
$sub_folder_4 = "/contents/d_type/d_";
$sub_folder_5 = "/contents/e_type/e_";
$sub_folder_6 = "/contents/f_type/f_";
// $sub_folder_7 = "/contents/g_type/g_";
// $sub_folder_8 = "/contents/h_type/h_";
// $sub_folder_9 = "/contents/i_type/i_";
// $sub_folder_10 = "/contents/j_type/j_";
// $sub_folder_11 = "/contents/k_type/k_";
$sub_folder_12 = "/board/notice/list.php";

$bbs_folder_1 = "/board/notice/list.php";
$bbs_folder_2 = "/board/gallery/list.php";
// $bbs_folder_3 = "/board/faq/list.php";
$bbs_folder_4 = "/board/event/list.php";
// $bbs_folder_5 = "/board/estmate/write.php";
// $bbs_folder_6 = "/board/user/list.php";

//메인 메뉴명
$name_gnb_1 ="생생치과";
$name_gnb_2 ="환자중심진료";
$name_gnb_3 ="임플란트";
$name_gnb_4 ="치아교정";
$name_gnb_5 ="심미치료";
$name_gnb_6 ="자연치아살리기";
// $name_gnb_7 ="G_type";
// $name_gnb_8 ="H_type";
// $name_gnb_9 ="I_type";
// $name_gnb_10 ="J_type";
// $name_gnb_11 ="K_type";
$name_gnb_12 ="치과소식";

//서브A 메뉴명
$name_gnb_sub_11 ="의료진 소개";
$name_gnb_sub_12 ="진료안내/오시는길";
$name_gnb_sub_13 ="병원 둘러보기";
// $name_gnb_sub_14 ="a4";
// $name_gnb_sub_15 ="a5";
// $name_gnb_sub_16 ="a6";
// $name_gnb_sub_17 ="a7";
// $name_gnb_sub_18 ="a8";
// $name_gnb_sub_19 ="a9";
// $name_gnb_sub_110 ="a10";

//서브B 메뉴명
$name_gnb_sub_21 ="1:1맞춤케어";
$name_gnb_sub_22 ="디지털 진료시스템";
$name_gnb_sub_23 ="소통과 공감";
$name_gnb_sub_24 ="엄격한 감염관리";
$name_gnb_sub_25 ="평생주치의 시스템";
// $name_gnb_sub_26 ="b6";
// $name_gnb_sub_27 ="b7";
// $name_gnb_sub_28 ="b8";
// $name_gnb_sub_29 ="b9";
// $name_gnb_sub_210 ="b10";

//서브C 메뉴명
$name_gnb_sub_31 ="생생임플란트";
$name_gnb_sub_32 ="임플란트의 필요성";
$name_gnb_sub_33 ="안전한 수술시스템";
$name_gnb_sub_34 ="수술 후 관리";
$name_gnb_sub_35 ="건강보험혜택";
// $name_gnb_sub_36 ="c6";
// $name_gnb_sub_37 ="c7";
// $name_gnb_sub_38 ="c8";
// $name_gnb_sub_39 ="c9";
// $name_gnb_sub_310 ="c10";

//서브D 메뉴명
$name_gnb_sub_41 ="생생치과 교정";
$name_gnb_sub_42 ="교정정밀 진단";
$name_gnb_sub_43 ="교정장치 종류";
$name_gnb_sub_44 ="유지관리";
// $name_gnb_sub_45 ="유지관리";
// $name_gnb_sub_46 ="d6";
// $name_gnb_sub_47 ="d7";
// $name_gnb_sub_48 ="d8";
// $name_gnb_sub_49 ="d9";
// $name_gnb_sub_410 ="d10";

//서브E 메뉴명
$name_gnb_sub_51 ="생생심미치료";
$name_gnb_sub_52 ="치아성형";
$name_gnb_sub_53 ="우윳빛 치아미백";
$name_gnb_sub_54 ="잇몸성형";
// $name_gnb_sub_55 ="e5";
// $name_gnb_sub_56 ="e6";
// $name_gnb_sub_57 ="e7";
// $name_gnb_sub_58 ="e8";
// $name_gnb_sub_59 ="e9";
// $name_gnb_sub_510 ="e10";

//서브F 메뉴명
$name_gnb_sub_61 ="자연치아 보존";
$name_gnb_sub_62 ="플라젠신경치료";
$name_gnb_sub_63 ="스케일링";
$name_gnb_sub_64 ="충치치료";
$name_gnb_sub_65 ="사랑니발치";
// $name_gnb_sub_67 ="f7";
// $name_gnb_sub_68 ="f8";
// $name_gnb_sub_69 ="f9";
// $name_gnb_sub_610 ="f10";

//서브G 메뉴명
// $name_gnb_sub_71 ="g1";
// $name_gnb_sub_72 ="g2";
// $name_gnb_sub_73 ="g3";
// $name_gnb_sub_74 ="g4";
// $name_gnb_sub_75 ="g5";
// $name_gnb_sub_76 ="g6";
// $name_gnb_sub_77 ="g7";
// $name_gnb_sub_78 ="g8";
// $name_gnb_sub_79 ="g9";
// $name_gnb_sub_710 ="g10";

//서브H 메뉴명
// $name_gnb_sub_81 ="h1";
// $name_gnb_sub_82 ="h2";
// $name_gnb_sub_83 ="h3";
// $name_gnb_sub_84 ="h4";
// $name_gnb_sub_85 ="h5";
// $name_gnb_sub_86 ="h6";
// $name_gnb_sub_87 ="h7";
// $name_gnb_sub_88 ="h8";
// $name_gnb_sub_89 ="h9";
// $name_gnb_sub_810 ="h10";

//서브I 메뉴명
// $name_gnb_sub_91 ="i1";
// $name_gnb_sub_92 ="i2";
// $name_gnb_sub_93 ="i3";
// $name_gnb_sub_94 ="i4";
// $name_gnb_sub_95 ="i5";
// $name_gnb_sub_96 ="i6";
// $name_gnb_sub_97 ="i7";
// $name_gnb_sub_98 ="i8";
// $name_gnb_sub_99 ="i9";
// $name_gnb_sub_910 ="i10";

//서브J 메뉴명
// $name_gnb_sub_101 ="j1";
// $name_gnb_sub_102 ="j2";
// $name_gnb_sub_103 ="j3";
// $name_gnb_sub_104 ="j4";
// $name_gnb_sub_105 ="j5";
// $name_gnb_sub_106 ="j6";
// $name_gnb_sub_107 ="j7";
// $name_gnb_sub_108 ="j8";
// $name_gnb_sub_109 ="j9";
// $name_gnb_sub_1010 ="j10";

//서브K 메뉴명
// $name_gnb_sub_111 ="k1";
// $name_gnb_sub_112 ="k2";
// $name_gnb_sub_113 ="k3";
// $name_gnb_sub_114 ="k4";
// $name_gnb_sub_115 ="k5";
// $name_gnb_sub_116 ="k6";
// $name_gnb_sub_117 ="k7";
// $name_gnb_sub_118 ="k8";
// $name_gnb_sub_119 ="k9";
// $name_gnb_sub_1110 ="k10";

//서브 게시판 메뉴명
$name_gnb_subl_1 ="치과일상";
$name_gnb_subl_2 ="공지사항";
$name_gnb_subl_4 ="구강건강정보";


//비주얼 문구
$visual_txt_a1 ="내가족을 치료한다는마음으로 치료하겠습니다";
// $visual_txt_a2 ="";

$visual_txt_b1 ="맞춤 진료를 통해 세심한 구강 관리의 첫걸음을 시작하세요";
// $visual_txt_b2 ="b 언제나 환자의 입장에서 생각하고 최상의 의료서비스를 제공하겠습니다.";

$visual_txt_c1 ="심미적이고 기능적인면에서 자연치아와 유사하게";
$visual_txt_c2 ="시술하는 것을 목표로 하고 있습니다.";

$visual_txt_d1 ="올바른 교합은 저작 기능을 향상시키고 ";
$visual_txt_d2 ="구강 건강을 유지하는데 중요한 역할을 합니다.";

$visual_txt_e1 ="자연스럽고 아름다운 치아와 조화를 이루는 미소를 만드는 치료입니다";
// $visual_txt_e2 ="언제나 환자의 입장에서 생각하고 최상의 의료서비스를 제공하겠습니다.";

$visual_txt_f1 ="자연치아를 보존하는것이 치과 치료의 기본 원칙입니다.";
// $visual_txt_f2 ="자연치아를 보존하는것이 치과 치료의 기본 원칙입니다.";

$visual_txt_g1 ="다년간의 종합병원 진료에서의 풍부한 임상경험을 바탕으로 ";
$visual_txt_g2 ="언제나 환자의 입장에서 생각하고 최상의 의료서비스를 제공하겠습니다.";

$visual_txt_h1 ="다년간의 종합병원 진료에서의 풍부한 임상경험을 바탕으로 ";
$visual_txt_h2 ="언제나 환자의 입장에서 생각하고 최상의 의료서비스를 제공하겠습니다.";

$visual_txt_i1 ="다년간의 종합병원 진료에서의 풍부한 임상경험을 바탕으로 ";
$visual_txt_i2 ="언제나 환자의 입장에서 생각하고 최상의 의료서비스를 제공하겠습니다.";

$visual_txt_j1 ="다년간의 종합병원 진료에서의 풍부한 임상경험을 바탕으로 ";
$visual_txt_j2 ="언제나 환자의 입장에서 생각하고 최상의 의료서비스를 제공하겠습니다.";

$visual_txt_k1 ="다년간의 종합병원 진료에서의 풍부한 임상경험을 바탕으로 ";
$visual_txt_k2 ="언제나 환자의 입장에서 생각하고 최상의 의료서비스를 제공하겠습니다.";

$visual_txt_l1 ="생생치과에서는 최상의 서비스를 제공하기 위해 항상 노력하고 있습니다.";
// $visual_txt_l2 ="커뮤니티 언제나 환자의 입장에서 생각하고 최상의 의료서비스를 제공하겠습니다.";



//gnb 메인메뉴
if(strstr($dirPage,"a_type")){
    $path_current = "$name_gnb_1";
    $visual_subtxt_1 = "$visual_txt_a1";
    $visual_subtxt_2 = "$visual_txt_a2";
    $sub_bg = "sub_bg_a";
    $gnb_on_1 = "on";
    $depth2_on = 1;
}else if(strstr($dirPage,"b_type")){
    $path_current = "$name_gnb_2";
    $visual_subtxt_1 = "$visual_txt_b1";
    $visual_subtxt_2 = "$visual_txt_b2";
    $sub_bg = "sub_bg_b";
    $gnb_on_2 = "on";
    $depth2_on = 1;
}else if(strstr($dirPage,"c_type")){
    $path_current = "$name_gnb_3";
    $visual_subtxt_1 = "$visual_txt_c1";
    $visual_subtxt_2 = "$visual_txt_c2";
    $sub_bg = "sub_bg_c";
    $gnb_on_3 = "on";
    $depth2_on = 1;
}else if(strstr($dirPage,"d_type")){
    $path_current = "$name_gnb_4";
    $visual_subtxt_1 = "$visual_txt_d1";
    $visual_subtxt_2 = "$visual_txt_d2";
    $sub_bg = "sub_bg_d";
    $gnb_on_4 = "on";
    $depth2_on = 1;
}else if(strstr($dirPage,"e_type")){
    $path_current = "$name_gnb_5";
    $visual_subtxt_1 = "$visual_txt_e1";
    $visual_subtxt_2 = "$visual_txt_e2";
    $sub_bg = "sub_bg_e";
    $gnb_on_5 = "on";
    $depth2_on = 1;
}else if(strstr($dirPage,"f_type")){
    $path_current = "$name_gnb_6";
    $visual_subtxt_1 = "$visual_txt_f1";
    $visual_subtxt_2 = "$visual_txt_f2";
    $sub_bg = "sub_bg_f";
    $gnb_on_6 = "on";
    $depth2_on = 1;
}else if(strstr($dirPage,"board")){
    $path_current = "$name_gnb_12";
    $visual_subtxt_1 = "$visual_txt_l1";
    $visual_subtxt_2 = "$visual_txt_l2";
    $sub_bg = "sub_bg_l";
    $gnb_on_12 = "on";
    $depth2_on = 1;
}

//gnb 서브메뉴 a
if(strstr($pageName,"a_1")){
    $path_sub = "$name_gnb_sub_11";
    $sub_on_11 = "on";
}else if(strstr($pageName,"a_2")){
    $path_sub = "$name_gnb_sub_12";
    $sub_on_12 = "on";
}else if(strstr($pageName,"a_3")){
    $path_sub = "$name_gnb_sub_13";
    $sub_on_13 = "on";
}else if(strstr($pageName,"a_4")){
    $path_sub = "$name_gnb_sub_14";
    $sub_on_14 = "on";
}else if(strstr($pageName,"a_5")){
    $path_sub = "$name_gnb_sub_15";
    $sub_on_15 = "on";
}else if(strstr($pageName,"a_6")){
    $path_sub = "$name_gnb_sub_16";
    $sub_on_16 = "on";
}else if(strstr($pageName,"a_7")){
    $path_sub = "$name_gnb_sub_17";
    $sub_on_17 = "on";
}else if(strstr($pageName,"a_8")){
    $path_sub = "$name_gnb_sub_18";
    $sub_on_18 = "on";
}else if(strstr($pageName,"a_9")){
    $path_sub = "$name_gnb_sub_19";
    $sub_on_19 = "on";
}else if(strstr($pageName,"a_10")){
    $path_sub = "$name_gnb_sub_110";
    $sub_on_110 = "on";
}

//gnb 서브메뉴 b
if(strstr($pageName,"b_1")){
    $path_sub = "$name_gnb_sub_21";
    $sub_on_21 = "on";
}else if(strstr($pageName,"b_2")){
    $path_sub = "$name_gnb_sub_22";
    $sub_on_22 = "on";
}else if(strstr($pageName,"b_3")){
    $path_sub = "$name_gnb_sub_23";
    $sub_on_23 = "on";
}else if(strstr($pageName,"b_4")){
    $path_sub = "$name_gnb_sub_24";
    $sub_on_24 = "on";
}else if(strstr($pageName,"b_5")){
    $path_sub = "$name_gnb_sub_25";
    $sub_on_25 = "on";
}else if(strstr($pageName,"b_6")){
    $path_sub = "$name_gnb_sub_26";
    $sub_on_26 = "on";
}else if(strstr($pageName,"b_7")){
    $path_sub = "$name_gnb_sub_27";
    $sub_on_27 = "on";
}else if(strstr($pageName,"b_8")){
    $path_sub = "$name_gnb_sub_28";
    $sub_on_28 = "on";
}else if(strstr($pageName,"b_9")){
    $path_sub = "$name_gnb_sub_29";
    $sub_on_29 = "on";
}else if(strstr($pageName,"b_10")){
    $path_sub = "$name_gnb_sub_210";
    $sub_on_210 = "on";
}

//gnb 서브메뉴 c
if(strstr($pageName,"c_1")){
    $path_sub = "$name_gnb_sub_31";
    $sub_on_31 = "on";
}else if(strstr($pageName,"c_2")){
    $path_sub = "$name_gnb_sub_32";
    $sub_on_32 = "on";
}else if(strstr($pageName,"c_3")){
    $path_sub = "$name_gnb_sub_33";
    $sub_on_33 = "on";
}else if(strstr($pageName,"c_4")){
    $path_sub = "$name_gnb_sub_34";
    $sub_on_34 = "on";
}else if(strstr($pageName,"c_5")){
    $path_sub = "$name_gnb_sub_35";
    $sub_on_35 = "on";
}else if(strstr($pageName,"c_6")){
    $path_sub = "$name_gnb_sub_36";
    $sub_on_36 = "on";
}else if(strstr($pageName,"c_7")){
    $path_sub = "$name_gnb_sub_37";
    $sub_on_37 = "on";
}else if(strstr($pageName,"c_8")){
    $path_sub = "$name_gnb_sub_38";
    $sub_on_38 = "on";
}else if(strstr($pageName,"c_9")){
    $path_sub = "$name_gnb_sub_39";
    $sub_on_39 = "on";
}else if(strstr($pageName,"c_10")){
    $path_sub = "$name_gnb_sub_310";
    $sub_on_310 = "on";
}

//gnb 서브메뉴 d
if(strstr($pageName,"d_1")){
    $path_sub = "$name_gnb_sub_41";
    $sub_on_41 = "on";
}else if(strstr($pageName,"d_2")){
    $path_sub = "$name_gnb_sub_42";
    $sub_on_42 = "on";
}else if(strstr($pageName,"d_3")){
    $path_sub = "$name_gnb_sub_43";
    $sub_on_43 = "on";
}else if(strstr($pageName,"d_4")){
    $path_sub = "$name_gnb_sub_44";
    $sub_on_44 = "on";
}else if(strstr($pageName,"d_5")){
    $path_sub = "$name_gnb_sub_45";
    $sub_on_45 = "on";
}else if(strstr($pageName,"d_6")){
    $path_sub = "$name_gnb_sub_46";
    $sub_on_46 = "on";
}else if(strstr($pageName,"d_7")){
    $path_sub = "$name_gnb_sub_47";
    $sub_on_47 = "on";
}else if(strstr($pageName,"d_8")){
    $path_sub = "$name_gnb_sub_48";
    $sub_on_48 = "on";
}else if(strstr($pageName,"d_9")){
    $path_sub = "$name_gnb_sub_49";
    $sub_on_49 = "on";
}else if(strstr($pageName,"d_10")){
    $path_sub = "$name_gnb_sub_410";
    $sub_on_410 = "on";
}

//gnb 서브메뉴 e
if(strstr($pageName,"e_1")){
    $path_sub = "$name_gnb_sub_51";
    $sub_on_51 = "on";
}else if(strstr($pageName,"e_2")){
    $path_sub = "$name_gnb_sub_52";
    $sub_on_52 = "on";
}else if(strstr($pageName,"e_3")){
    $path_sub = "$name_gnb_sub_53";
    $sub_on_53 = "on";
}else if(strstr($pageName,"e_4")){
    $path_sub = "$name_gnb_sub_54";
    $sub_on_54 = "on";
}else if(strstr($pageName,"e_5")){
    $path_sub = "$name_gnb_sub_55";
    $sub_on_55 = "on";
}else if(strstr($pageName,"e_6")){
    $path_sub = "$name_gnb_sub_56";
    $sub_on_56 = "on";
}else if(strstr($pageName,"e_7")){
    $path_sub = "$name_gnb_sub_57";
    $sub_on_57 = "on";
}else if(strstr($pageName,"e_8")){
    $path_sub = "$name_gnb_sub_58";
    $sub_on_58 = "on";
}else if(strstr($pageName,"e_9")){
    $path_sub = "$name_gnb_sub_59";
    $sub_on_59 = "on";
}else if(strstr($pageName,"e_10")){
    $path_sub = "$name_gnb_sub_510";
    $sub_on_510 = "on";
}

//gnb 서브메뉴 f
if(strstr($pageName,"f_1")){
    $path_sub = "$name_gnb_sub_61";
    $sub_on_61 = "on";
}else if(strstr($pageName,"f_2")){
    $path_sub = "$name_gnb_sub_62";
    $sub_on_62 = "on";
}else if(strstr($pageName,"f_3")){
    $path_sub = "$name_gnb_sub_63";
    $sub_on_63 = "on";
}else if(strstr($pageName,"f_4")){
    $path_sub = "$name_gnb_sub_64";
    $sub_on_64 = "on";
}else if(strstr($pageName,"f_5")){
    $path_sub = "$name_gnb_sub_65";
    $sub_on_65 = "on";
}else if(strstr($pageName,"f_6")){
    $path_sub = "$name_gnb_sub_66";
    $sub_on_66 = "on";
}else if(strstr($pageName,"f_7")){
    $path_sub = "$name_gnb_sub_67";
    $sub_on_67 = "on";
}else if(strstr($pageName,"f_8")){
    $path_sub = "$name_gnb_sub_68";
    $sub_on_68 = "on";
}else if(strstr($pageName,"f_9")){
    $path_sub = "$name_gnb_sub_69";
    $sub_on_69 = "on";
}else if(strstr($pageName,"f_10")){
    $path_sub = "$name_gnb_sub_610";
    $sub_on_610 = "on";
}

//gnb 서브메뉴 게시판
if(strstr($dirPage,"notice")){
    $path_sub = "$name_gnb_subl_1";
    $sub_on_bd1 = "on";
}else if(strstr($dirPage,"gallery")){
    $path_sub = "$name_gnb_subl_2";
    $sub_on_bd2 = "on";
}else if(strstr($dirPage,"event")){
    $path_sub = "$name_gnb_subl_4";
    $sub_on_bd4 = "on";
}
?>
