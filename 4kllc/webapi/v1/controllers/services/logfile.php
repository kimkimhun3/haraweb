<?php
require_once(dirname(__FILE__) . "/../../../config/settingdata.php");

class LogfileController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function get($type = "app")
  {
    global $typefilename, $log_app, $zippassword;
    //Log Write
    LogOut("INFO", "Logfile Getting Start");
    $zipFileName = "syslog";
    $search = "/var/log/messages*";
    // Zipクラスロード
    $zip = new ZipArchive();
    if (file_exists("C:/xampp/htdocs/debug.txt")) { //debug
      $search = "C:/xampp/htdocs/4kllc_config/filestream.txt";
      $zipFileName = "application".date("_YmdHis") . ".zip";
      $zipTmpDir = "C:/tmp/zip/logs/";
      if ($zip->open($zipTmpDir . $zipFileName, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        $fileContent = file_get_contents($search);
        $zip->addFromString(basename($search), $fileContent);
      }
    } else {
      if ($type != "sys") {
        $search = "/home/root/.LOG_temp";
        if (file_get_contents($typefilename) == 1) {
          $search = $log_app;
        }
        setLogFlush();
        $zipFileName = "application";
      }
      // Zipファイル一時保存ディレクトリ
      $zipTmpDir = "/tmp/zip/logs/";
      if (!file_exists($zipTmpDir)) {
        mkdir($zipTmpDir, 0777, true);
      }
      $zipFileName .= date("_YmdHis") . ".zip";
      // Zipファイルを新規作成、または存在すれば上書きで開く
      if ($zip->open($zipTmpDir . $zipFileName, ZIPARCHIVE::CREATE | ZIPARCHIVE::OVERWRITE) === false) {
        throw new llcException(500, "Log File ERROR!", "Fatal Error occurred");
      }
    }
    // 処理制限時間を外す
    set_time_limit(0);
    $files = glob($search);

    if (!file_exists("C:/xampp/htdocs/debug.txt")) {
      if ($type != "sys") {
        if (file_get_contents($typefilename) == 1) {
          $files2 = glob("/media/sd-mmcblk0p3/log/apl_*");
          foreach ($files2 as $file) {
            array_push($files, $file);
          }
        }
      }
    }

    $filetxt = "";
    foreach ($files as $file) {
      $filetxt .= " " . $file;
    }
    @$zip->close();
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
    //-- readfile()の前に出力バッファリングを無効化する ※詳細は後述
    while (ob_get_level()) {
      ob_end_clean();
    }
    //-- 出力
    readfile($zipTmpDir . $zipFileName);
    unlink($zipTmpDir . $zipFileName);

    LogOut("INFO", "Logfile Getting End");
    exit;
  }
}
