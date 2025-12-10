<!DOCTYPE HTML>
<html lang="ja">

<head prefix="og: http://ogp.me/ns#">
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <?php
  // ページごとのOGP設定
  // $og_urlが設定されていて空でない場合はそれを使用、なければbasename($_SERVER['PHP_SELF'])を使用
  $current_page = (isset($og_url) && !empty($og_url)) ? basename($og_url) : basename($_SERVER['PHP_SELF']);

  // デフォルト値
  $default_og_title = '＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション';
  $default_og_description = 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。';
  $default_og_image = 'og/og_img';
  $default_page_title = '＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション';

  // ページごとのOGP設定（必要に応じて追加）
  $page_og_settings = array(
    'index.php' => array(
      'title' => '＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
    'access.php' => array(
      'title' => 'ACCESS｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img',
    ),
    'location.php' => array(
      'title' => 'LOCATION｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
    'design.php' => array(
      'title' => 'DESIGN｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
    'plan.php' => array(
      'title' => 'PLAN｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img',
      'page_title' => 'PLAN｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション'
    ),
    'type_a.php' => array(
      'title' => 'A1type｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img',
    ),
    'equipment.php' => array(
      'title' => 'EQUIPMENT｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img',
      'page_title' => 'EQUIPMENT｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション'
    ),
    'outline.php' => array(
      'title' => '物件概要｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
    'accessmap.php' => array(
      'title' => '現地案内図｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
    'type_a.php' => array(
      'title' => 'A1 \' type｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
    'type_b.php' => array(
      'title' => 'B type｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
    'type_c.php' => array(
      'title' => 'C type｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
    'type_d.php' => array(
      'title' => 'D type｜＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）｜都営地下鉄浅草線「本所吾妻橋駅」徒歩4分｜フュディアルクリエーションの新築分譲マンション',
      'description' => 'RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）は浅草線「本所吾妻橋駅」徒歩4分、東武スカイツリーライン「押上駅」徒歩14分「とうきょうスカイツリー駅」徒歩11分「浅草駅」徒歩13分に立する、フュディアルクリエーションの新築分譲マンションです。',
      'image' => 'og/og_img'
    ),
  );

  // 現在のページの設定を取得（なければデフォルト値を使用）
  $og_title = isset($page_og_settings[$current_page]['title'])
    ? $page_og_settings[$current_page]['title']
    : (isset($og_title) ? $og_title : h($title) . $default_og_title);

  $og_description = isset($page_og_settings[$current_page]['description'])
    ? $page_og_settings[$current_page]['description']
    : (isset($og_description) ? $og_description : h($title) . $default_og_description);

  $og_image = isset($page_og_settings[$current_page]['image'])
    ? $page_og_settings[$current_page]['image']
    : (isset($og_image) ? $og_image : $default_og_image);

  // OGP画像のwebp対応（webpファイルが存在する場合は優先）
  $og_image_path = getOgImagePath_honjo_azumabashi_3($og_image);

  // ページタイトルの取得（OGPタイトルとは別に管理）
  $page_title = isset($page_og_settings[$current_page]['page_title'])
    ? $page_og_settings[$current_page]['page_title']
    : (isset($page_title) ? $page_title : $default_page_title);

  // 変数が設定されていない場合のデフォルト値
  if (!isset($og_type)) $og_type = 'website';
  if (!isset($og_url)) $og_url = $current_page;
  ?>
  <meta property="og:url" content="<?php echo h($path_link); ?>/<?php echo h($og_url); ?>" />
  <meta property="og:type" content="<?php echo h($og_type); ?>" />
  <meta property="og:title" content="<?php echo h($og_title); ?>" />
  <meta property="og:description" content="<?php echo h($og_description); ?>" />
  <meta property="og:site_name" content="＜公式＞RELUXIA本所吾妻橋Ⅲ（リルシア本所吾妻橋Ⅲ）" />
  <meta property="og:image" content="<?php echo h($og_image_path); ?>" />

  <!-- Google Tag Manager -->
  <!-- End Google Tag Manager -->

  <meta name="robots" content="noindex, nofollow">
  <meta name="keywords" content="<?php echo h($title); ?>RELUXIA本所吾妻橋Ⅲ,リルシア本所吾妻橋Ⅲ,フュディアルクリエーション" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,shrink-to-fit=no">
  <title><?php echo h($og_title); ?></title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.2/jquery.min.js"></script>
  <link rel="stylesheet" type="text/css" href="<?php echo h($path_css); ?>/style.css?<?php echo time(); ?>" media="all">
  <script type="text/javascript" src="<?php echo h($path_js); ?>/modernizr.custom.79639.js"></script>