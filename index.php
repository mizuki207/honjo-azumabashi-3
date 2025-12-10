<?php include(dirname(__FILE__) . '/config/config.php'); ?>
<?php
$title = '';
$og_type = 'website';
$og_url = '';
include(dirname(__FILE__) . '/inc/head.php');
?>
</head>

<body id="index">
  <?php include(dirname(__FILE__) . '/inc/header.php'); ?>
  <main class="main com-main">
    <figure class="main_bg1 m_op">
        <img src="<?php echo getImagePath_honjo_azumabashi_3('top/top_fv') . '?v=1.0'; ?>" alt="RELUXIA本所吾妻橋Ⅲ" decoding="async">
    </figure>
    <h1 class="com-main_txt visually-hidden">RELUXIA本城吾妻橋Ⅲ</h1>
    <section class="main_content">
      <div class="main_content_walking_time has_ani">
        <p>
          <img src="<?php echo getImagePath_honjo_azumabashi_3('top/top_Station_Walking_Time'); ?>" alt="本所吾妻橋Ⅲから周辺スポットまでの所要時間" loading="lazy" decoding="async">
        </p>
      </div>
      <div class="facade_wrap">
        <div class="facade_1_wrap">
          <figure class="facade_1 has_ani ">
            <img src="<?php echo getImagePath_honjo_azumabashi_3('top/facade_1'); ?>" alt="RELUXIA本所吾妻橋Ⅲの外観写真" loading="lazy" decoding="async">
            <figcaption class="com-cap">
              RELUXIA本所吾妻橋Ⅲの外観写真
            </figcaption>
          </figure>
        </div>
        <div class="facade_main">
          <figure class="facade_building has_ani ">
            <img src="<?php echo getImagePath_honjo_azumabashi_3('top/top_Higashikomagata_Exterior'); ?>" alt="外観完成予想CG" loading="lazy" decoding="async">
            <figcaption class="com-cap">
              外観完成予想CG
            </figcaption>
          </figure>
          <div class="facade_txt has_ani ">
            <p class="com-ttl">
              都心人気エリアを謳歌する<br>
              東京イーストライフ。
            </p>
            <p class="com-lead">
              押上エリアを中心に、江戸情緒と都市利便が息づく墨田区。
              都心中枢を身近に利用できる、アクセス性の高さとステイタス感、多彩なエッセンスを満喫できる、うるおいの暮らし。
              確かな価値を誇るアドレスで、優雅なアーバンライフを享受できます。
            </p>
          </div>
        </div>
      </div>
      <div class="main_content_inner">
        <div>
          <h2>
            <img src="<?php echo getImagePath_honjo_azumabashi_3('top/top_TokyoTradFuture'); ?>" alt="Tokyo Trad Future">
          </h2>
          <p class="com-ttl">
            東京の伝統と革新<br class="_sp">
            浅草と押上を享受する優越。
          </p>
          <p class="com-lead">
            東京スカイツリータウン®を日常使いできる立地に加え、<br class="_pc">国内外から観光客が集まる浅草も徒歩圏。<br>
            東京の趣ある文化と、洗練された利便性を享受する羨望のロケーション<br class="_pc">「本所吾妻橋」駅の駅近立地に都市型邸宅が誕生します。
          </p>
        </div>
        <div class="main_content_inner_wrap has_ani">
          <div class="main_content_images">
            <div class="main_content_image_left">
              <figure>
                <img src="<?php echo getImagePath_honjo_azumabashi_3('top/top_Asakusa_Station'); ?>" alt="浅草の街並み" loading="lazy" decoding="async">
              </figure>
            </div>
            <div class="main_content_image_right">
              <div class="main_content_image_top">
                <figure>
                  <img src="<?php echo getImagePath_honjo_azumabashi_3('top/top_Tokyo_Solamachi'); ?>" alt="東京ソラマチ" loading="lazy" decoding="async">
                </figure>
              </div>
              <div class="main_content_image_bottom">
                <figure>
                  <img src="<?php echo getImagePath_honjo_azumabashi_3('top/top_Sensoji_Temple_ThunderGate'); ?>" alt="雷門" loading="lazy" decoding="async">
                </figure>
                <figure>
                  <img class="object_style" src="<?php echo getImagePath_honjo_azumabashi_3('top/top_Skytree_Fireworks'); ?>" alt="東京スカイツリーと花火" loading="lazy" decoding="async">
                </figure>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
      <?php include(dirname(__FILE__) . '/inc/cbtn.php'); ?>
      <?php
      $note = "※航空写真は現地付近を撮影した画像にCG加工を施したものです。
    ※掲載の建物完成予想CGは、計画段階の図面を基に描き起こしたもので、実際とは一部異なる場合があります。
    ※分数・距離はすべて現地からのものです。※徒歩での所要分数は80m=1分での概算です。";
      ?>
  </main>
    <footer>
      <?php
      include(dirname(__FILE__) . '/inc/footer.php');
      ?>
      <script type="text/javascript" src="<?php echo h($path_js); ?>/top.js"></script>
      <script>
        const options = {
          root: null,
          threshold: 0.5,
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
          observer.observe(element);
        });
      </script>
    </footer>
</body>

</html>