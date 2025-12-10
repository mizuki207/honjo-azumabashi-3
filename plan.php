<?php include(dirname(__FILE__) . '/config/config.php'); ?>
<?php
$title = 'PLAN｜';
$og_type = 'article';
$og_url = 'plan.php';
include(dirname(__FILE__) . '/inc/head.php');
?>
</head>

<body id="plan">
  <?php include(dirname(__FILE__) . '/inc/header.php'); ?>

  <section class="main com-main">
    <figure class="main_img m_op">
      <img src="<?php echo getImagePath_honjo_azumabashi_3('plan/plan_fv'); ?>" alt="PLAN" decoding="async">
      <figcaption class="com-cap black">image photo</figcaption>
    </figure>
    <h1 class="com-main_txt m_op">PLAN</h1>
  </section>


  <section class="intro_type_wrap intro_type_wrap-b1 has_ani">
    <div class="intro_type_txt --b1">
      <div class="com-content m_down">
        <figure class="type">
          <img src="<?php echo getImagePath_honjo_azumabashi_3('plan/a-type_txt'); ?>" alt="A1 TYPE" loading="lazy" decoding="async">
        </figure>
        <p class="com-ttl">上質な心地よさに憩う<br class="_sp">モダンインテリア。</p>
        <p class="com-lead">
          オフホワイトのフローリングと壁紙が、家具の色合いを引き立たせるインテリア。<br>
          住まい手の個性と、優雅に調和する住空間を描きました。
        </p>
      </div>
    </div>
    <figure class="m_down">
      <img src="<?php echo getImagePath_honjo_azumabashi_3('plan/a_type'); ?>" alt="A1タイプのインテリア" loading="lazy" decoding="async">
      <figcaption class="com-cap"></figcaption>
    </figure>
    <div class="intro_type_txt --b2">
      <div class="com-content m_down">
        <figure class="type">
          <img src="<?php echo getImagePath_honjo_azumabashi_3('plan/d-type_txt'); ?>" alt="D TYPE" loading="lazy" decoding="async">
        </figure>
        <p class="com-ttl">悠々とした時間が流れる、<br class="_sp">贅沢な住空間。</p>
        <p class="com-lead">
          のびやかな広さを確保したLDKと、陽光を招き入れるワイドサッシの窓。<br>
          悠々とした奥行きのある空間が、贅沢なライフシーンを創出します。        
        </p>
      </div>
    </div>
    <figure class="m_down">
      <img src="<?php echo getImagePath_honjo_azumabashi_3('plan/d_type'); ?>" alt="Dタイプのインテリア" loading="lazy" decoding="async">
      <figcaption class="com-cap"></figcaption>
    </figure>
  </section>

  <section class="btn_wrap m_op has_ani">
    <div class="com-content">
      <div class="btn_box">
        <a href="<?php echo h($path_link); ?>/type_a" class="m_op m_op_d1">
          <p class="type">A<small>TYPE</small></p>
          <p class="ldk">1R</p>
          <p class="spec_ttl">専有面積</p>
          <p class="size">28.00<span>㎡</span><small>（約8.47坪）</small></p>
          <p class="com-note">※MB面積含む</p>
          <p class="note">
            バルコニー面積<br>
            4.11㎡（約1.24坪）
          </p>
          <p class="more">MORE</p>
        </a>
        <a href="<?php echo h($path_link); ?>/type_b" class="m_op m_op_d2">
          <p class="type">B<small>TYPE</small></p>
          <p class="ldk">1R</p>
          <p class="spec_ttl">専有面積</p>
          <p class="size">26.92<span>㎡</span><small>（約8.14坪）</small></p>
          <p class="com-note">※MB面積含む</p>
          <p class="note">
            バルコニー面積<br>
            3.61㎡（約1.09坪）
          </p>
          <p class="more">MORE</p>
        </a>
        <a href="<?php echo h($path_link); ?>/type_c" class="m_op m_op_d3">
          <p class="type">C<small>TYPE</small></p>
          <p class="ldk">1R</p>
          <p class="spec_ttl">専有面積</p>
          <p class="size">28.03<span>㎡</span><small>（約8.47坪）</small></p>
          <p class="com-note">※MB面積含む</p>
          <p class="note">
            バルコニー面積<br>
            3.17㎡（約0.95坪）
          </p>
          <p class="more">MORE</p>
        </a>
        <a href="<?php echo h($path_link); ?>/type_d" class="m_op m_op_d4">
          <p class="type">D<small>TYPE</small></p>
          <p class="ldk">2LDK</p>
          <p class="spec_ttl">専有面積</p>
          <p class="size">57.37<span>㎡</span><small>（約17.35坪）</small></p>
          <p class="com-note">※MB面積含む</p>
          <p class="note">
            バルコニー面積<br>
            5.16㎡（約1.56坪）
          </p>
          <p class="more">MORE</p>
        </a>
      </div>
    </div>
  </section>

  <footer>
  <?php
  $note = "※掲載の完成予想CGは、計画段階の図面を基に描き起こしたもので、実際とは一部異なる場合があります。";
  include(dirname(__FILE__) . '/inc/footer.php');
  ?>
  <script type="text/javascript" src="<?php echo h($path_js); ?>/jquery.inview.min.js"></script>
  <script>
    const options = {
      root: null,
      threshold: 0.1,
      rootMargin: '0px 0px -100px 0px'
    };
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          if (entry.target.classList.contains('has_ani')) {
            entry.target.classList.add('has_ani_on')
          }
        }
      });
    }, options);
    const elements = document.querySelectorAll('.has_ani');
    elements.forEach((element) => {
      // 初期状態で既にビューポート内にある要素もチェック
      const rect = element.getBoundingClientRect();
      const isInViewport = rect.top < window.innerHeight && rect.bottom > 0;
      if (isInViewport && !element.classList.contains('has_ani_on')) {
        element.classList.add('has_ani_on');
      }
      observer.observe(element);
    });
  </script>
  </footer>
  </div>

</body>

</html>