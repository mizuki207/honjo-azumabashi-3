<?php if (!is_page('r76')): ?>
  <?php include(dirname(__FILE__) . '/cbtn.php'); ?>
<?php endif; ?>

<?php
if (!isset($GLOBALS['fbtn_wrap_rendered'])) {
  $GLOBALS['fbtn_wrap_rendered'] = true;
?>
<section class="fbtn_wrap">
  <div class="com-content">
    <ul class="fbtn">
      <li><a href="<?php echo h($link_request); ?>" target="_blank" class="btn_over"><span>お問い合わせ <img src="<?php echo h($path_img); ?>/common/btn_more_white.svg" alt="" loading="lazy" decoding="async"></span></a></li>
    </ul>
  </div>
</section>
<?php } ?>

<div class="footer_call">
  <div class="com-content">
    <p>お問い合わせは フュディアルクリエーション</p>
    <ul>
      <li><a href="tel:0120705709"><img src="<?php echo h($path_img); ?>/common/f_call.svg" alt="お問い合わせは フュディアルクリエーション/0120-705-709" loading="lazy" decoding="async"></a></li>
      <li>
        <address>
          〒106-6243　東京都港区六本木3-2-1 <br class="_sp">住友不動産六本木グランドタワー43F<br>
          TEL : <a href="tel:0364355717">03-6435-5717</a> ／ FAX : 03-6435-5718<br>
          <a href="https://www.fudealcreation.com/personalinfo" target="_blank">個人情報保護方針</a>
        </address>
      </li>
    </ul>
  </div>
</div>

  <?php if (isset($note) && !empty($note)): ?>
  <div class="footer_com-note">
    <div class="com-content">
      <p class="com-note"><?php echo nl2br(h($note)); ?></p>
    </div>
  </div>
  <?php else: ?>
  <div class="footer_com-note is-hidden">
    <div class="com-content">
      <?php foreach ($note_lines as $value) : ?>
        <?php if ($value === '') continue; ?>
        <p class="com-note"><?php echo h($value); ?></p>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

<div class="footer_link">
  <ul class="com-content">
    <li class="act"><a href="./">トップ</a></li>
    <li><a href="<?php echo h($path_link); ?>/location">ロケーション</a></li>
    <li><a href="<?php echo h($path_link); ?>/access">アクセス</a></li>
    <li><a href="<?php echo h($path_link); ?>/design">デザイン</a></li>
    <li><a href="<?php echo h($path_link); ?>/plan">間取り</a></li>
    <li><a href="<?php echo h($path_link); ?>/equipment">設備仕様</a></li>
    <li><a href="<?php echo h($link_brand); ?>" target="_blank">ブランド</a></li>
  </ul>
</div>

<div class="footer_logo">
  <ul>
    <li><a href="https://www.fudealcreation.com/" target="_blank"><img src="<?php echo h($path_img); ?>/common/f_logo1.svg" alt="フュディアルクリエーション" loading="lazy" decoding="async"></a></li>
    <li><a href="https://www.fudeal-community.jp/" target="_blank"><img src="<?php echo h($path_img); ?>/common/f_logo2.svg" alt="フュディアルコミュニティ" loading="lazy" decoding="async"></a></li>
  </ul>
  <p>© 2025 Fudeal Creation Co., Ltd.</p>
</div>

<div id="pagetop"><img src="<?php echo h($path_img); ?>/common/btn_toppage.svg" alt="トップへ戻る" loading="lazy" decoding="async"></div>

<script type="text/javascript" src="<?php echo h($path_js); ?>/jquery.inview.min.js"></script>
<script type="text/javascript" src="<?php echo h($path_js); ?>/common.js"></script>