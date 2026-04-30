<?php
include_once 'function.php';
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}
header("Content-type: text/html; charset=UTF-8");

$msg = $arrLang["message"]["jsonfile_error"];
if (isset($_FILES["selectfiles"])) {
  $filecheck = true;
  if (!file_exists($tmp_settingfolder)) {
    mkdir($tmp_settingfolder, 0777, true);
  }
  for ($i = 0; $i < count($_FILES["selectfiles"]["name"]); $i++) {
    if (!is_uploaded_file($_FILES['selectfiles']['tmp_name'][$i])) {
      $filecheck = false;
      break;
    }
    $rtn = move_uploaded_file($_FILES['selectfiles']['tmp_name'][$i], $tmp_settingfolder . $_FILES['selectfiles']['name'][$i]);
    if (!$rtn) {
      $filecheck = false;
      break;
    }
    if (pathinfo($tmp_settingfolder . $_FILES['selectfiles']['name'][$i], PATHINFO_EXTENSION) == "zip") {
      $zip = new ZipArchive();
      if ($zip->open($tmp_settingfolder . $_FILES['selectfiles']['name'][$i]) === true) {
        if ($zip->setPassword($zippassword)) {
          if ($zip->extractTo($tmp_settingfolder) === true) {
            $zip->close();
          } else { //this file cannot unzip
            $msg = "This file cannot unzip";
            $filecheck = false;
            break;
          }
        } else {
          $msg = "This file's password is invalid";
          $filecheck = false;
          break;
        }
      } else { //this file cannot open
        $msg = "This file cannot open";
        $filecheck = false;
        break;
      }
    }
  }
  if (!$filecheck) {
    echo $msg;
    exit;
  }

  //ファイル置換処理実行
  $result = setNewSetting();
  if ($result[0]) {
    $result = setRestart();
  }
  header("Content-type: application/json; charset=UTF-8");
  echo json_encode($result);
  exit;
} else if (isset($_POST["export"])) {
  $zipFileName = "settingfiles_" . date("_YmdHis") . ".zip";
  // Zipクラスロード
  $zip = new ZipArchive();
  // Zipファイル一時保存ディレクトリ
  $zipTmpDir = "/tmp/zip/settings/";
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
  $files = glob($setting_folder1 . "/{*.conf,*.def}", GLOB_BRACE);
  $zip->close();
  $filetxt = "";
  foreach ($files as $file) {
    $filetxt .= " " . $file;
  }
  exec("zip -rjP $zippassword " . " " . $zipTmpDir . $zipFileName . $filetxt);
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
  //-- readfile()の前に出力バッファリングを無効化する ※詳細は後述
  while (ob_get_level()) {
    ob_end_clean();
  }
  //-- 出力
  readfile($zipTmpDir . $zipFileName);
  unlink($zipTmpDir . $zipFileName);
  //-- 最後に終了させるのを忘れない
  exit;
} else if (isset($_POST["default"])) {
  //ファイル置換処理実行
  $result = setDefSetting();
  if ($result[0]) {
    $result = setRestart();
  }
  header("Content-type: application/json; charset=UTF-8");
  echo json_encode($result);
  exit;
}
