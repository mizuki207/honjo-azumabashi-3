// 必要なパッケージを読み込み
const gulp = require("gulp");
const sass = require("gulp-sass")(require("sass"));
const sourcemaps = require("gulp-sourcemaps");
const imagemin = require("gulp-imagemin");
const webp = require("gulp-webp");

// Sassのコンパイルタスク
function compileSass() {
  return gulp
    .src("../assets/css/**/*.scss")
    .pipe(sourcemaps.init())
    .pipe(
      sass({
        outputStyle: "expanded",
      }).on("error", sass.logError)
    )
    .pipe(sourcemaps.write("./maps"))
    .pipe(gulp.dest("../assets/css"));
}

// ファイル監視タスク
function watchSass() {
  return gulp.watch("../assets/css/**/*.scss", compileSass);
}

// 画像圧縮タスク
function compressImages() {
  return Promise.all([
    // 通常の画像圧縮
    gulp
      .src("../assets/img/_base/**/*.{jpg,jpeg,png,gif,svg}")
      .pipe(
        imagemin([
          imagemin.gifsicle({ interlaced: true }),
          imagemin.mozjpeg({ quality: 75, progressive: true }),
          imagemin.optipng({ optimizationLevel: 5 }),
          imagemin.svgo({
            plugins: [{ removeViewBox: false }, { cleanupIDs: false }],
          }),
        ])
      )
      .pipe(gulp.dest("../assets/img")),

    // WebP形式での出力
    gulp
      .src("../assets/img/_base/**/*.{jpg,jpeg,png}")
      .pipe(
        webp({
          quality: 75, // 品質設定（0-100）
          method: 6, // 圧縮レベル（0-6）
        })
      )
      .pipe(gulp.dest("../assets/img")),
  ]);
}

// 画像の監視タスク
function watchImages() {
  return gulp.watch(
    "../assets/img/_base/**/*.{jpg,jpeg,png,gif,svg}",
    compressImages
  );
}

// Gulp 4の書き方でタスクを登録
exports.sass = compileSass;
exports.watch = watchSass;
exports.images = compressImages;
exports.watchImages = watchImages;
exports.default = gulp.series(
  gulp.parallel(compileSass, compressImages),
  gulp.parallel(watchSass, watchImages)
);
