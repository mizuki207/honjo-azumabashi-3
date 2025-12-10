<?php include(dirname(__FILE__) . '/config/config.php'); ?>
<?php
$title = 'ACCESS｜';
$og_type = 'article';
$og_url = 'access.php';
include(dirname(__FILE__) . '/inc/head.php');
?>
<link rel="stylesheet" type="text/css" href="<?php echo h($path_css); ?>/library/scroll-hint.css" media="all">
</head>

<body id="access" cz-shortcut-listen="true">
  <!-- Google Tag Manager (noscript) -->
  <!-- End Google Tag Manager (noscript) -->

  <div id="wrapper">
    <!-- headerここから -->
    <header>
      <h1 class="header_logo"><a href="<?php echo h($path_link); ?>/"><img src="<?php echo h($path_img); ?>/common/h_logo.svg" alt="RELUXIA本所吾妻橋Ⅲ" decoding="async"></a></h1>
      <ul class="header_nav">
        <li><a href="<?php echo h($availability_url); ?>" target="_blank"><img src="<?php echo h($path_img); ?>/common/nav_outline.svg" alt="空室情報" loading="lazy" decoding="async">空室情報</a></li>
        <li><a href="<?php echo h($path_link); ?>/outline"><img src="<?php echo h($path_img); ?>/common/nav_outline.svg" alt="物件概要" loading="lazy" decoding="async">物件概要</a></li>
        <li><a href="<?php echo h($path_link); ?>/accessmap"><img src="<?php echo h($path_img); ?>/common/nav_map.svg" alt="現地案内図" loading="lazy" decoding="async">現地案内図</a></li>
        <li><a href="tel:0120705709"><img src="<?php echo h($path_img); ?>/common/nav_tel.svg" alt="電話" loading="lazy" decoding="async">TEL</a></li>
        <li><a href="<?php echo h($link_request); ?>" target="_blank"><img src="<?php echo h($path_img); ?>/common/nav_req.svg" alt="お問い合わせ" loading="lazy" decoding="async"><span>お問い合わせ</span></a></li>
      </ul>

      <nav>
        <ul>
          <li class="nav_index"><a href="<?php echo h($path_link); ?>/">トップ</a></li>
          <li class="nav_location"><a href="<?php echo h($path_link); ?>/location">ロケーション</a></li>
          <li class="nav_access"><a href="<?php echo h($path_link); ?>/access">アクセス</a></li>
          <li class="nav_design"><a href="<?php echo h($path_link); ?>/design">デザイン</a></li>
          <li class="nav_plan"><a href="<?php echo h($path_link); ?>/plan">間取り</a></li>
          <li class="nav_equipment"><a href="<?php echo h($path_link); ?>/equipment">設備仕様</a></li>
          <li class="nav_brand"><a href="<?php echo h($link_brand); ?>" target="_blank">ブランド</a></li>
          <li class="nav_availability"><a href="<?php echo h($availability_url); ?>" target="_blank">空室情報</a></li>
        </ul>
      </nav>
    </header>

    <div class="sp_menu"><span></span></div>
    <!-- headerここまで -->

    <div class="load_all">
      <div class="load_wrap">
        <div class="load">
          <div class="load_l"></div>
        </div>
      </div>
    </div>

    <section class="main com-main">
      <figure class="main_img m_op">
        <img src="<?php echo getImagePath_honjo_azumabashi_3('access/access_fv'); ?>" alt="ACCESS" decoding="async">
        <figcaption class="com-cap black">image photo</figcaption>
      </figure>
      <h2 class="com-main_txt m_op">ACCESS</h2>
    </section>

    <section class="access_wrap">
      <div class="access_head">
        <div class="access_head_wrap">
          <h2 class="access_ttl m_down">
            <figure>
              <img src="<?php echo getImagePath_honjo_azumabashi_3('access/access_ttl_cursive'); ?>" alt="SMOOTH ACCESS" loading="lazy" decoding="async">
            </figure>
          </h2>
          <p class="access_head_ttl m_down">
            都心へ20分圏の
            <br class="_sp">パワフルアクセス。
          </p>
          <p class="access_head_subtitle m_down">
            「東京」駅や「上野」駅など、都心主要駅へ20分圏の軽快なアクセス。<br class="_pc">
            「錦糸町」駅・「日本橋」駅などビジネスエリアへも、わずか10分圏内。<br class="_pc">
            人気エリアへ自在に行き来できる、洗練されたアーバンライフが叶います。
          </p>
        </div>
      </div>
      <div class="access_content">
        <figure class="access_content_partition_pc m_op">
          <img src="<?php echo getImagePath_honjo_azumabashi_3('access/access_content_partition'); ?>" alt="京成押上線「京成立石」駅からの路線図" loading="lazy" decoding="async">
        </figure>
        <div class="access_map_wrap">
          <div class="com-content w1000">
            <div class="map_img_wrap scroll-hint">
              <figure class="map_img js-scrollable m_op m_op_on">
                <img src="<?php echo getImagePath_honjo_azumabashi_3('access/train_map'); ?>" alt="京成押上線「京成立石」駅からの路線図" loading="lazy" decoding="async">
              </figure>
              <div class="scroll-hint-icon-wrap" data-target="scrollable-icon">
                <span class="scroll-hint-icon scroll-hint-icon-white">
                  <div class="scroll-hint-text">スクロールできます</div>
                </span>
              </div>
              <div class="scroll-hint-icon-wrap" data-target="scrollable-icon">
                <span class="scroll-hint-icon scroll-hint-icon-white">
                  <div class="scroll-hint-text">スクロールできます</div>
                </span>
              </div>
            </div>
            <div class="train_access_text_wrap">
              <figure class="train_access_text_img m_op m_op_on">
                <img src="<?php echo getImagePath_honjo_azumabashi_3('access/train_access_text'); ?>" alt="電車アクセス情報" loading="lazy" decoding="async">
              </figure>
            </div>
            <div class="map_head_wrap m_down m_down_on">
              <p class="com-lead map_head">
                都営地下鉄浅草線<br class="_sp">
                <span>「本所吾妻橋」</span>駅より
              </p>
            </div>
            <div class="map_txt_wrap">
              <figure class="map_txt_footer_img m_op m_op_on">
                <picture>
                  <source media="(max-width: 768px)" srcset="<?php echo getImagePath_honjo_azumabashi_3('access/map_txt_footer_img_sp'); ?>">
                  <img src="<?php echo getImagePath_honjo_azumabashi_3('access/map_txt_footer_img'); ?>" alt="本所吾妻橋駅からの路線図" loading="lazy" decoding="async">
                </picture>
              </figure>
              <p class="com-note map_txt_footer m_op m_op_on">
                ※上記の電車所要時間は通勤時もので、乗換・待ち時間を含みます。<br>※情報は2025年9月現在のものです。
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <figure class="access_content_partition_pc m_op m_op_on">
      <img src="<?php echo getImagePath_honjo_azumabashi_3('access/access_content_partition4'); ?>" alt="京成押上線「京成立石」駅からの路線図" loading="lazy" decoding="async">
    </figure>

    <section class="sim_wrap">
      <div class="sim_content">
        <div class="com-content sim">
          <h2 class="sim_ttl m_down m_down_on">
            <figure>
              <img src="<?php echo getImagePath_honjo_azumabashi_3('access/sim_ttl'); ?>" alt="SIMULATION" loading="lazy" decoding="async">
            </figure>
          </h2>
          <figure class="sim_list m_op">
            <picture>
              <source media="(max-width: 768px)" srcset="<?php echo getImagePath_honjo_azumabashi_3('access/simu_sp'); ?>">
              <img src="<?php echo getImagePath_honjo_azumabashi_3('access/simu_pc'); ?>" alt="通勤・退勤シュミレーション表" loading="lazy" decoding="async">
            </picture>
          </figure>
          <p class="com-note sim_note m_op m_op_d1">
            ※各シミュレーションは<time datetime="2025-09">2025年9月</time>現在の時刻表に基づいています。<br>
            ※各シミュレーションは出発時間の遅い経路を取り上げているため、TRAIN ACCESSとルートが異なるものがあります。
          </p>
          <figure class="sim_pc m_op m_op_d2 m_op_on">
            <img src="<?php echo getImagePath_honjo_azumabashi_3('access/simu_pc'); ?>" alt="SIMULATION（平日）" loading="lazy" decoding="async">
          </figure>
        </div>
      </div>
    </section>

    <section class="taxi_info">
      <div class="taxi_content">
        <div>
          <figure class="taxi_img m_op m_op_on">
            <picture>
              <source media="(max-width: 767px)" srcset="<?php echo h($path_img); ?>/access/taxi_img.webp">
              <img src="<?php echo getImagePath_honjo_azumabashi_3('access/taxi_img_pc'); ?>" alt="タクシー情報" loading="lazy" decoding="async">
            </picture>
          </figure>
        </div>
        <div class="m_down taxi m_down_on">
          <h2 class="taxi_info_ttl m_down m_down_on">
            <figure>
              <img src="<?php echo getImagePath_honjo_azumabashi_3('access/taxi_info_ttl'); ?>" alt="TAXI INFORMATION" loading="lazy" decoding="async">
            </figure>
          </h2>
          <div class="taxi_content_wrap">
            <div class="taxi_content">
              <figure class="taxi_info_img m_op m_op_on">
                <picture>
                  <source media="(max-width: 767px)" srcset="<?php echo getImagePath_honjo_azumabashi_3('access/taxi_content_sp'); ?>">
                  <img src="<?php echo getImagePath_honjo_azumabashi_3('access/taxi_content_pc'); ?>" alt="タクシー情報" loading="lazy" decoding="async">
                </picture>
              </figure>
            </div>
          </div>
          <p class="com-note m_op m_op_on">
            ※料金は「東京ハイヤー・タクシー協会」ホームページにて計算。
            普通深夜料金・初乗り運賃1,096mまで500円、以後255mごとに100円加算。道路状況により異なります。<br>
            1円単位は切り上げ。深夜料金は22時〜5時の間に乗車した場合（一部地域は23時〜5時）で算出しています。
          </p>
        </div>
      </div>
    </section>

  <footer>
  <?php
  $note = "※情報は2025年3月現在のものです。";
  include(dirname(__FILE__) . '/inc/footer.php');
  ?>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/jquery.inview.min.js"></script>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/scroll-hint.min.js"></script>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/jquery-ui-1.8.23.custom.min.js"></script>
  <script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
  <script>
    new ScrollHint('.js-scrollable', {
      scrollHintIconAppendClass: 'scroll-hint-icon-white', // white-icon will appear
      applyToParents: true,
      i18n: {
        scrollable: 'スクロールできます'
      }
    });
  </script>
  </footer>

  </div>
</body>

</html>
