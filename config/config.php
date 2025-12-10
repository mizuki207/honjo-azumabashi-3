<?php
// WordPressの環境を読み�む
require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

// エラーチェック *公開時はコメントアウト
// ini_set('display_errors', 1);
// ini_set('error_reporting', E_ALL);

// URL
$_url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . $_SERVER["REQUEST_URI"];

// ローカル環境かどうかを判定して適切なパスを設定
$path = get_stylesheet_directory_uri() . '/reluxia/honjo-azumabashi-3';

// external_link
$link_request = "https://www.fudealcreation.com/contact";
$link_reserve = "https://www.fudealcreation.com/contact";
$link_brand = "https://www.fudealcreation.com/reluxia";

// create_path
$path_css   = $path . '/assets/css';
$path_js    = $path . '/assets/js';
$path_img   = $path . '/assets/img';

$path_link  = home_url() . '/reluxia/honjo-azumabashi-3';

function h($s)
{
  return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}


// 先頭でwebpサポートの判定関数を定義
function supportsWebp_r75()
{
  // Accept headerでwebpサポートを確認
  if (isset($_SERVER['HTTP_ACCEPT'])) {
    return strpos($_SERVER['HTTP_ACCEPT'], 'image/webp') !== false;
  }
  return false;
}

// 画像パスを生成する関数
function getImagePath_r75($relativePath)
{
  $path_img = get_stylesheet_directory_uri() . '/reluxia/honjo-azumabashi-3/assets/img';

  // サーバーのドキュメントルートからの絶対パスを構築
  // $_SERVER['DOCUMENT_ROOT']を使用せず、物理パスを直接指定
  $baseDir = dirname(__DIR__) . '/assets/img/';
  $fullPath = $baseDir . ltrim($relativePath, '/');

  // ファイルの存在確認をより厳密に行う
  // 1. SVGのチェック
  if (is_file($fullPath . '.svg')) {
    return $path_img . '/' . ltrim($relativePath, '/') . '.svg';
  }

  // 2. WebPのチェック（ブラウザがサポートしている場合）
  if (supportsWebp_r75() && is_file($fullPath . '.webp')) {
    return $path_img . '/' . ltrim($relativePath, '/') . '.webp';
  }

  // 3. その他の形式をチェック
  $extensions = ['.png', '.jpg', '.jpeg'];
  foreach ($extensions as $ext) {
    if (is_file($fullPath . $ext)) {
      return $path_img . '/' . ltrim($relativePath, '/') . $ext;
    }
  }

  // デフォルトのJPG
  return $path_img . '/' . ltrim($relativePath, '/') . '.jpg';
}

// 画像パスを生成する関数（getImagePath_honjo_azumabashi_3）
function getImagePath_honjo_azumabashi_3($relativePath)
{
  $path_img = get_stylesheet_directory_uri() . '/reluxia/honjo-azumabashi-3/assets/img';

  // サーバーのドキュメントルートからの絶対パスを構築
  // WordPressの標準関数を使用してリモート環境でも確実に動作
  $baseDir = get_stylesheet_directory() . '/reluxia/honjo-azumabashi-3/assets/img/';
  $relativePath = ltrim($relativePath, '/');
  $fullPath = $baseDir . $relativePath;

  // ファイルの存在確認をより厳密に行う
  // 1. SVGのチェック
  if (is_file($fullPath . '.svg')) {
    return $path_img . '/' . $relativePath . '.svg';
  }

  // 2. WebPのチェック（ブラウザがサポートしている場合、かつファイルが存在する場合）
  if (supportsWebp_r75() && is_file($fullPath . '.webp')) {
    return $path_img . '/' . $relativePath . '.webp';
  }

  // 3. その他の形式をチェック（PNG, JPG, JPEGの順）
  $extensions = ['.png', '.jpg', '.jpeg'];
  foreach ($extensions as $ext) {
    $filePath = $fullPath . $ext;
    if (is_file($filePath)) {
      return $path_img . '/' . $relativePath . $ext;
    }
  }

  // デフォルトのJPG（ファイルが存在しない場合でもパスを返す）
  return $path_img . '/' . $relativePath . '.jpg';
}

// OGP画像用の画像パスを生成する関数（webpを優先、SNSクローラー対応）
function getOgImagePath_r75($relativePath)
{
  $path_img = get_stylesheet_directory_uri() . '/reluxia/honjo-azumabashi-3/assets/img';

  // サーバーのドキュメントルートからの絶対パスを構築
  $baseDir = dirname(__DIR__) . '/assets/img/';
  $fullPath = $baseDir . ltrim($relativePath, '/');

  // 1. WebPのチェック（OGP画像ではwebpを優先）
  if (is_file($fullPath . '.webp')) {
    return $path_img . '/' . ltrim($relativePath, '/') . '.webp';
  }

  // 2. その他の形式をチェック
  $extensions = ['.png', '.jpg', '.jpeg'];
  foreach ($extensions as $ext) {
    if (is_file($fullPath . $ext)) {
      return $path_img . '/' . ltrim($relativePath, '/') . $ext;
    }
  }

  // デフォルトのJPG
  return $path_img . '/' . ltrim($relativePath, '/') . '.jpg';
}

// OGP画像用の画像パスを生成する関数（getOgImagePath_honjo_azumabashi_3）
function getOgImagePath_honjo_azumabashi_3($relativePath)
{
  $path_img = get_stylesheet_directory_uri() . '/reluxia/honjo-azumabashi-3/assets/img';

  // サーバーのドキュメントルートからの絶対パスを構築
  // WordPressの標準関数を使用してリモート環境でも確実に動作
  $baseDir = get_stylesheet_directory() . '/reluxia/honjo-azumabashi-3/assets/img/';
  $fullPath = $baseDir . ltrim($relativePath, '/');

  // 1. WebPのチェック（OGP画像ではwebpを優先）
  if (is_file($fullPath . '.webp')) {
    return $path_img . '/' . ltrim($relativePath, '/') . '.webp';
  }

  // 2. その他の形式をチェック
  $extensions = ['.png', '.jpg', '.jpeg'];
  foreach ($extensions as $ext) {
    if (is_file($fullPath . $ext)) {
      return $path_img . '/' . ltrim($relativePath, '/') . $ext;
    }
  }

  // デフォルトのJPG
  return $path_img . '/' . ltrim($relativePath, '/') . '.jpg';
}


// ーーーーーーーーーーーーーーーーーー
// 空室情報へのリンクを取得する
// ーーーーーーーーーーーーーーーーーー
$availability_url = '';
$current_post_title = "本城吾妻橋Ⅲ";  // 物件名を設定

// assets カスタム投稿タイプから同じパーマリンク(r75)の投稿を検索
$args = array(
  'post_type' => 'assets',
  'posts_per_page' => -1 // すべての投稿を取得
);

$assets_query = new WP_Query($args);

if ($assets_query->have_posts()) {
  while ($assets_query->have_posts()) {
    $assets_query->the_post();
    // パーマリンクを取得
    $permalink = get_permalink();
    // r75 を含むパーマリンクかチェック
    if (strpos($permalink, '/honjo-azumabashi-3/') !== false) {
      // ACFフィールドから availability_url を取得
      $temp_url = get_field('availability_url');
      // URLが有効な場合のみ設定
      if (!empty($temp_url) && filter_var($temp_url, FILTER_VALIDATE_URL)) {
        $availability_url = $temp_url;
        break; // 該当の投稿が見つかったらループを抜ける
      }
    }
  }
  wp_reset_postdata();  // クエリをリセット
}

// URLが空の場合はデフォルトの検索URLを設定
if (empty($availability_url)) {
  $availability_url = 'https://www.fudeal-community.jp/rental/?keyword=' . urlencode($current_post_title);
}
