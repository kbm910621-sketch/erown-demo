<?include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/db_conn.php";?>
<?include_once $_SERVER['DOCUMENT_ROOT'] . "/lib/common.php";?>

<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/head.php";?>

<body>

<!--blank_layer-->
<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/blank.php";?>
<!--//blank_layer-->
<!--skip-->
<?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/skip.php";?>
<!--//skip-->

<!--wrap-->
<div id="wrap">

    <!--header-->
    <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/header.php";?>
    <!--//header-->
    <!--visual-->
    <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/visual.php";?>
    <!--//visual-->
    <!--lnb-->
    <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/lnb.php";?>
    <!--//lnb-->

	<!--container-->
	<div id="c04_container">
        <!--inner-->
        <div class="inner">

    		<!--title-->
            <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/title.php";?>
    		<!--//title-->

            <!--content-->
            <section class="content_c04 wow fadeInUp">
                <div class="d_01_textbox">
                    <h3>임플란트의 장기적인 유지를 위해서는</h3>
                    <p>정확한 진단, 정교한 수술, 체계적인 사후 관리가 조화를 이루어야 합니다.</br>
                        정기적인 검진과 철저한 구강 관리를 통해 </br>
                        건강한 구강 상태를 지속적으로 유지하는 것이 중요합니다.
                    </p>
                    <img src="/images/c04_bg01.jpg" alt="image">
                </div>   
            </section>
            
            <section class="content wow fadeInUp">
                <div class="sub_wrap">
                    <ul class="doc_text_img">
                        <li class="impl_text wow fadeInUp">
                            <img src="/images/c04_btn01.png" alt="img">
                            <p>정밀한 진단으로 최적의 치료 계획</p>
                        </li>

                        <li class="impl_text wow fadeIndown">
                            <img src="/images/c04_btn02.png" alt="img">
                            <p>숙련된 의료진의 성공적인 임플란트</p>
                        </li>

                        <li class="impl_text wow fadeInUp">
                            <img src="/images/c04_btn03.png" alt="img">
                            <p>정기 검진으로 지속적인 구강 관리</p>
                        </li>
                    </ul>
                </div>
            </section>

            <!--//content-->

        </div>
        <!--//inner-->
    </div>
    <!--//container-->
    <div class="sub_footer">
        <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/sub-footer.php";?>
    </div>
    <!--footer-->
    <?include_once $_SERVER['DOCUMENT_ROOT'] . "/inc/footer.php";?>
    <!--//footer-->

</div>
<!--//wrap-->

</body>
</html>
