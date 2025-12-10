<?php
// 重複防止：cbtn_wrapが既に出力されていないかチェック
if (!isset($GLOBALS['cbtn_wrap_rendered'])) {
  $GLOBALS['cbtn_wrap_rendered'] = true;
?>
<section class="cbtn_wrap">
  <div class="com-content cbtn">
    <ul class="cbtn_list m_down">
      <li class="cbtn_item cbtn_item-location m_op m_op_d1">
        <a href="<?php echo h($path_link); ?>/location">
          <div class="cbtn_txt">
            <p class="cbtn_ttl">LOCATION</p>
            <p class="cbtn_sub">
              ロケーション
            </p>
            <p class="cbtn_more">
              view more
            </p>
          </div>
          <p class="com-cap">
            image photo
          </p>
        </a>
      </li>
      <li class="cbtn_item cbtn_item-access m_op m_op_d2">
        <a href="<?php echo h($path_link) ?>/access">
          <div class="cbtn_txt">
            <p class="cbtn_ttl">ACCESS</p>
            <p class="cbtn_sub">
              アクセス
            </p>
            <p class="cbtn_more">
              view more
            </p>
          </div>
          <p class="com-cap">
            image photo
          </p>
        </a>
      </li>
      <li class="cbtn_item cbtn_item-design m_op m_op_d3">
        <a href="<?php echo h($path_link) ?>/design">
          <div class="cbtn_txt">
            <p class="cbtn_ttl">DESIGN</p>
            <p class="cbtn_sub">
              デザイン
            </p>
            <p class="cbtn_more">
              view more
            </p>
          </div>
          <p class="com-cap">
            image photo
          </p>
        </a>
      </li>
      <li class="cbtn_item cbtn_item-plan m_op m_op_d4">
        <a href="<?php echo h($path_link) ?>/plan">
          <div class="cbtn_txt">
            <p class="cbtn_ttl">PLAN</p>
            <p class="cbtn_sub">
              間取り
            </p>
            <p class="cbtn_more">
              view more
            </p>
          </div>
          <p class="com-cap">
            image photo
          </p>
        </a>
      </li>
      <li class="cbtn_item cbtn_item-equipment m_op m_op_d5">
        <a href="<?php echo h($path_link) ?>/equipment">
          <div class="cbtn_txt">
            <p class="cbtn_ttl">EQUIPMENT</p>
            <p class="cbtn_sub">
              設備・仕様
            </p>
            <p class="cbtn_more">
              view more
            </p>
          </div>
          <p class="com-cap">
            image photo
          </p>
        </a>
      </li>
      <li class="cbtn_item cbtn_item-brand m_op m_op_d6">
        <a href="<?php echo h($link_brand); ?>" target="_blank">
          <div class="cbtn_txt">
            <p class="cbtn_ttl">BRAND</p>
            <p class="cbtn_sub">
              ブランド
            </p>
            <p class="cbtn_more">
              view more
            </p>
          </div>
          <p class="com-cap">
            image photo
          </p>
        </a>
      </li>
    </ul>
  </div>
</section>
<?php } ?>

