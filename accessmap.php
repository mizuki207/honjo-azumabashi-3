<?php include(dirname(__FILE__) . '/config/config.php'); ?>
<?php
$title = '現地案内図｜';
$og_type = 'article';
$og_url = 'accessmap.php';
include(dirname(__FILE__) . '/inc/head.php');
?>
</head>

<body id="accessmap">

  <?php include(dirname(__FILE__) . '/inc/header.php'); ?>

  <section class="main com-main">
    <figure class="main_img m_op">
      <img src="<?php echo getImagePath_r76('accessmap/map_fv'); ?>" alt="現地案内図" decoding="async">
      <figcaption class="com-cap black">image photo
      </figcaption>
    </figure>
    <h1 class="com-main_txt m_op">MAP</h1>
  </section>

  <section class="sec1">
    <h2 class="accessmap_ttl m_down">現地案内図</h2>
    <div class="com-content accessmap_cont">
      <figure class="map m_op">
        <img src="<?php echo getImagePath_r76('accessmap/access_map'); ?>" alt="現地案内図" loading="lazy" decoding="async">
      </figure>

      <ul class="accessmap_btn m_op m_op_d1">
        <li><a href="javascript:void(0);" onClick="window.print();" class="btn_over"><img src="<?php echo h($path_img); ?>/common/icon_print.svg" alt="印刷" loading="lazy" decoding="async">印刷する</a></li>
        <li><a href="https://maps.app.goo.gl/P9L8un3xFrEQJRJA9" class="btn_over" target="_blank" rel="noopener noreferrer"><img src="<?php echo h($path_img); ?>/common/icon_map.svg" alt="Googleマップ" loading="lazy" decoding="async">Googlemapで見る</a></li>
      </ul>
    </div>
  </section>

  <footer>
  <?php
  $note = "";
  // 注意書きを非表示にするため配列を空にする
  $note_lines = [];
  include(dirname(__FILE__) . '/inc/footer.php');
  ?>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/jquery.inview.min.js"></script>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/page.js"></script>
  </footer>
</body>

</html>