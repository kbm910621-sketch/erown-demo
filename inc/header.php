<header id="header" class="<?=$use_depth?>">
    <!--inner-->
    <div class="inner">
        <h1 class="logo"><a href="/index.php">사이트로고</a></h1>
        <div class="mobile_hamburger">
            <p class="gnb_menutitle">메뉴</p>
            <button class="gnb_open">메뉴<span class="stic_1"></span><span class="stic_2"></span><span class="stic_3"></span></button>
        </div>
        <!--gnb-->
        <nav id="gnb">
            <button class="gnb_close">닫기<span class="stic_1"></span><span class="stic_2"></span></button>
            <!--main_menu-->
            <div class="main_menu">
                <ul>
                    <?php
                	$i = 1;
                	while($i<=$main_cnt)
                	{

                        $gnb_on = ${'gnb_on_'.$i};
                        $gnb_name = ${'name_gnb_'.$i};
                        $link_first = ${'gnb_folder_'.$i};
                        $link_end = '.php';
                        $gnb_link = $link_first.$link_end;
                        $gnb_sub_cnt = ${'sub_cnt_'.$i};
                    ?>
                        <li class="depth1 <?=$gnb_on?>">
                            <a href="<?=$gnb_link?>"><?=$gnb_name?></a>
                            <ul class="depth2">
                                <?php
                                for($j=1; $j<=$gnb_sub_cnt; $j++)
                            	{
                                    $sub_name = ${'name_gnb_sub_'.$i.$j};
                                    $sub_on = ${'sub_on_'.$i.$j};
                                    $sub_first = ${'sub_folder_'.$i};
                                    $sub_link = $sub_first.$j.$link_end;
                                ?>
                                    <li class="<?=$sub_on?>"><a href="<?=$sub_link?>"><?=$sub_name?></a></li>
                                <?php }?>
                            </ul>
                        </li>
                    <?php $i++; }?>
                    <li class="depth1 <?=$gnb_on_12?>">
                        <a href="/board/notice/list.php">치과소식</a>
                        <ul class="depth2">
                            <li class="<?=$sub_on_bd1?>"><a href="<?=$bbs_folder_1?>"><?=$name_gnb_subl_1?></a></li>
                            <li class="<?=$sub_on_bd2?>"><a href="<?=$bbs_folder_2?>"><?=$name_gnb_subl_2?></a></li>
                            <li class="<?=$sub_on_bd4?>"><a href="<?=$bbs_folder_4?>"><?=$name_gnb_subl_4?></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
            <!--//main_menu-->
        </nav>
        <!--//gnb-->
    </div>
    <!--//inner-->
    <div class="gnb_bar"></div>
</header>
