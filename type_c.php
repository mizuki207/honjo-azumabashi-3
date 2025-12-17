<?php include(dirname(__FILE__) . '/config/config.php'); ?>
<?php
$title = 'C type｜PLAN｜';
$og_type = 'article';
$og_url = "type_a2d.php";
include(dirname(__FILE__) . '/inc/head.php');
?>
</head>

<body id="type">

  <?php include(dirname(__FILE__) . '/inc/header.php'); ?>

  <section class="main com-main">
    <figure class="main_img m_op">
      <img src="<?php echo getImagePath_r75('plan/plan_fv'); ?>" alt="C TYPE" decoding="async">
      <figcaption class="com-cap black">image photo</figcaption>
    </figure>
    <h1 class="com-main_txt m_op">PLAN</h1>
  </section>

  <section class="type_wrap a_type m_op">
    <div class="com-content">
      <h2 style="display: none;">C type</h2>
      <div class="spec-wrap m_op m_op_d1">
        <p class="type">C<br><small>TYPE</small></p>
        <div class="spec_info">
          <div class="up">
            <p class="ldk">1R</p>
            <p class="roomsize">専有面積／<span class="size1">28.03</span>㎡（<span
                class="size2">約8.47</span>坪）<span class="com-note">※MB面積含む</span><br>バルコニー面積／3.17㎡（約0.95坪）
            </p>
          </div>
          <div class="down">
            <p class="roomnum">
              ROOM NUMBER/203.303.403.502.602.702.<br class="_sp">
              802.902.1002.1102.1202
            </p>
          </div>
        </div>
      </div>
      <figure class="type_img m_op m_op_d2">
        <img src="<?php echo h($path_img); ?>/plan/c.svg" alt="C TYPE 間取り図" loading="lazy" decoding="async">
      </figure>
    </div>
    <a href="javascript:void(0);" onClick="window.print();" class="btn_over btn_print">印刷する</a>
  </section>
  <footer>
  <?php
    $note = "";
    $note_lines = [];
  include(dirname(__FILE__) . '/inc/footer.php');
  ?>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/jquery.inview.min.js"></script>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/page.js"></script>
  </footer>
</body>

</html>