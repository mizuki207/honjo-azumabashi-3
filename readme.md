# WordPress テーマ「Arkhe」用の子テーマテンプレート

<!-- reluxia対応 -->

## 画像

https://www.figma.com/design/yh0somAGANUvi059KotrW9/Reluxia_%E4%BA%80%E6%88%B8?node-id=1-169&t=CJMPeJpULJR7UMu5-1

基本的に画像は 2 倍サイズで出力
ただし、1 辺が 1980px を超える場合は 1 倍で取得

## SASS の書き方

・ID でくくる
・基本&\_で結合しない
・バリエーション追加の際は&.--2 みたいに表現

## サンプル

```scss
#location {
  .spot_main {
    display: flex;
    align-items: center;
    gap: 40px;
    margin-bottom: 40px;

    @media screen and (max-width: $media_sp) {
      flex-direction: column;
      gap: 20px;
    }

    // 以下は可能
    &.--2 {
      test
    }
  }
}
```

## equipment.php / _equipment.scss の整理

### SCSSファイルの構造整理
- セクションごとにコメントを追加（`// ============================================`形式）
- 空のルールセットを削除
- セクション分けを明確化
  - Base styles
  - equip_list_wrap section
  - oneR section
  - security_wrap section
  - facisani-section
  - struct_bg section
  - smart_wrap section

### PHPファイルの構造整理
- 主要セクションにHTMLコメントを追加
  - Main visual
  - Equipment list section
  - KITCHEN / BATHROOM
  - SANITARY/LAVATORY section
  - SECURITY section
  - FACILITIES section
  - STRUCTURE section
  - SMART section
- インデントと空行を統一
- DOM構造を整理
