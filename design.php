<?php include(dirname(__FILE__) . '/config/config.php'); ?>
<?php
$title = 'DESIGN｜';
$og_type = 'article';
$og_url = 'design.php';

// グローバルの画像パス共通関数にラップ
function design_img($relative)
{
  return getImagePath_r76($relative);
}

include(dirname(__FILE__) . '/inc/head.php');
?>
</head>

<body id="design">
  <?php include(dirname(__FILE__) . '/inc/header.php'); ?>

  <section class="main com-main">
    <figure class="main_img m_op">
      <img src="<?php echo design_img('design/design_fv'); ?>" alt="DESIGN" decoding="async">
      <figcaption class="com-cap black">image photo</figcaption>
    </figure>
    <h1 class="com-main_txt m_op">DESIGN</h1>
  </section>
  <section class="facade">
    <div class="facade_content">
      <figure class="img_facade m_op m_op_on">
        <img src="<?php echo design_img('design/facade_building'); ?>" alt="外観完成予想CG" loading="lazy" decoding="async">
        <figcaption class="com-cap">外観完成予想CG</figcaption>
      </figure>
      <div class="com-content t_center m_down m_down_on">
        <h2>
          <figure>
            <img src="<?php echo design_img('design/facade_ttl'); ?>" alt="Elegant and Urban FACADE &amp; APPROACH" loading="lazy" decoding="async">
          </figure>
        </h2>
        <p class="com-ttl m_op m_op_on">
          上質な質感を纏う、凛とした佇まい。<br class="_pc">
          端正な風格を漂わせるファサード。
        </p>
        <p class="com-lead">
          上質感のある外壁と、洗練された建築美、堂々とした佇まいが<br>
          品格のある表情を描き出すファサードデザイン。<br class="_pc">
          スクエアなフォルムに凛とした雰囲気を纏った、別格の存在感を演出しています。
        </p>
      </div>
    </div>
  </section>
  <section class="approach">
    <div class="approach_ttl_wrap">
      <h3>APPROACH</h3>
    </div>
    <figure class="img_facade_style m_op">
      <img src="<?php echo design_img('design/facade_style'); ?>" alt="外観完成予想CG" loading="lazy" decoding="async">
    </figure>
  </section>
  <section class="material">
    <div class="material_inner m_op">
      <h2 class="com-ttl m_down">
        <figure>
          <img src="<?php echo getImagePath_r76('design/material_ttl'); ?>" alt="質感・表情にこだわったマテリアル" loading="lazy" decoding="async">
        </figure>
      </h2>
      <div class="t_center m_down">
        <p class="material_ttl m_op m_op_d1">
          高級感漂う上質なマテリアル
        </p>
        <p class="material_lead m_op m_op_d2">
          グレーを基調にした落ち着いたカラースキーム。<br class="_pc">
          ひとつひとつ表情の異なる大理石調のタイルが、洗練された高級感を演出します。
        </p>
      </div>
      <figure class="img_material m_op">
        <img src="<?php echo design_img('design/material_item'); ?>" alt="エントランス完成予想CG" loading="lazy" decoding="async">
      </figure>
    </div>
    <div class="com-content t_center">
      <h2 class="com-ttl m_down">
        <figure>
          <img src="<?php echo design_img('design/approach_individual_ttl'); ?>" alt="Individual AND ARTISTIC" loading="lazy" decoding="async">
        </figure>
      </h2>
      <p class="com-lead m_op m_op_d1">
       気品あふれる迎賓空間となるエントランスホール。
      </p>
      <p class="com-txt m_op m_op_d2">
        深みのあるグレーの大判タイルを基調に、<br class="_pc">
        奥行きのあるエントランス扉とホール空間、操作盤を設えた柱の立体造形が<br class="_pc">
        シックで落ち着きのある迎賓空間を描くエントランスホール。<br>
        訪れる人々を、私邸空間へと優雅に迎え入れます。
      </p>
    </div>
    <figure class="img_approach m_op">
      <img src="<?php echo design_img('design/entrance_03'); ?>" alt="エントランス完成予想CG" loading="lazy" decoding="async">
      <figcaption class="com-cap">エントランスホール完成予想CG</figcaption>
    </figure>
  </section>

  <footer>
  <?php
  $note = "※掲載の完成予想CGは、設計段階の図面を基に描き起こしたもので、実際とは一部異なる場合があります。";
  include(dirname(__FILE__) . '/inc/footer.php');
  ?>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/jquery.inview.min.js"></script>
  </footer>
  </div>
</body>

</html>