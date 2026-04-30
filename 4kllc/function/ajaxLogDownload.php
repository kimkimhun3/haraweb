<?php
header("Content-type: text/html; charset=UTF-8");

include_once 'function.php';

if (!isset($_POST['log_kind'])) {
  echo "Invalid Access!";
  exit;
}
$search = "";
$zipFileName = "";


if (file_exists("C:/xampp/htdocs/debug.txt")) { //FOR DEBUG
  if ($_POST['log_kind'] == 1) {
    $zipFileName = "syslog";
  } else {
    $zipFileName = "application";
  }
  $search = "C:/Users/yamas/Downloads/*.png";
} else {
  if ($_POST['log_kind'] == 1) {
    $zipFileName = "syslog";
    $search = "/var/log/messages*";
  } else {
    $search = "/home/root/.LOG_temp";
    if (file_get_contents($typefilename) == 1) {
      $search = $log_app;
    }

    setLogFlush();
    $zipFileName = "application";
  }
}

$zipFileName .= date("_YmdHis") . ".zip";
// Zipクラスロード
$zip = new ZipArchive();

// Zipファイル一時保存ディレクトリ
$zipTmpDir = "/tmp/zip/logs/";
if (!file_exists($zipTmpDir)) {
  mkdir($zipTmpDir, 0777, true);
}
// Zipファイルを新規作成、または存在すれば上書きで開く
if ($zip->open($zipTmpDir . $zipFileName, ZIPARCHIVE::CREATE | ZIPARCHIVE::OVERWRITE) === false) {
  echo "Log File ERROR!";
  exit;
}

// 処理制限時間を外す
set_time_limit(0);
$files = glob($search);
if (!file_exists("C:/xampp/htdocs/debug.txt")) {
  if ($_POST['log_kind'] != 1) {
    if (file_get_contents($typefilename) == 1) {
      $files2 = glob("/media/sd-mmcblk0p3/log/apl_*");
      foreach ($files2 as $file) {
        array_push($files, $file);
      }
    }
  }
}

$zip->close();
$filetxt = "";
foreach ($files as $file) {
  $filetxt .= " " . $file;
}

exec("zip -rjP $zippassword " . $zipTmpDir . $zipFileName . $filetxt);
mb_http_output("pass");
//-- Content-Type
header('Content-Type: application/octet-stream;charset=UTF-8');

//-- ウェブブラウザが独自にMIMEタイプを判断する処理を抑止する
header('X-Content-Type-Options: nosniff');

//-- ダウンロードファイルのサイズ
header('Content-Length: ' . filesize($zipTmpDir . $zipFileName));

//-- ダウンロード時のファイル名
header('Content-Disposition: attachment; filename="' . basename($zipFileName) . '"');

//-- keep-aliveを無効にする
header('Connection: close');

//-- readfile()の前に出力バッファリングを無効化する
while (ob_get_level()) {
  ob_end_clean();
}

//-- 出力
readfile($zipTmpDir . $zipFileName);
unlink($zipTmpDir . $zipFileName);
//-- 最後に終了させるのを忘れない
exit;
