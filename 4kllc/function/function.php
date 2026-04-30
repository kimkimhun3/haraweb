<?php

use JetBrains\PhpStorm\Language;
///////////Don't change/////////////
$webdirectrypath = "/usr/share/apache2/default-site/htdocs/4kllc";
$language_filepath = "/usr/share/apache2/default-site/language-";
$setting_org_filepath = "/usr/share/apache2/default-site/apl_setting.conf";
$typefilename = $webdirectrypath . "/type.txt";
$root = "";
$timeout = 900;
$superusername = "hytec-6061";
$superuserpass = '$2y$10$P2VLGTqHVWyXcR3fSSUUl.mUKKYNNMG0RZ286qXq9QvlpHqFWBJrG';
$tmp_settingfolder = "/tmp/settings/";
$tmp_uploadfolder = "/tmp/uploads/";
$zippassword = "llc-4000";
$protofolder1 = "/media/card/setting_1";
$protofolder2 = "/media/card/setting_2";
$realfolder1 = "/media/sd-mmcblk0p6";
$realfolder2 = "/media/sd-mmcblk0p7";
$command_path = "/shell/";
////////////////////////////////////

$setting_folder1 = $protofolder1;
$setting_folder2 = $protofolder2;
$log_app = "/home/root/.LOG_temp";
$storagepath = "Record";

if (file_exists($typefilename)) {
  if (file_get_contents($typefilename) == 1) { //real type
    $setting_folder1 = $realfolder1;
    $setting_folder2 = $realfolder2;
    $log_app = "/media/sd-mmcblk0p3/log/backup/apl_*";
  }
}

$setting_filepath = $setting_folder1 . '/apl_setting.conf';

if (file_exists("C:/xampp/htdocs/debug.txt")) { //FOR DEBUG
  ini_set('display_errors', 'on');
  $webdirectrypath = dirname(__DIR__);
  $setting_filepath = $webdirectrypath . "/apl_setting.conf";
  $language_filepath = $webdirectrypath . "/language-";
  $debugfolder = $_SERVER['DOCUMENT_ROOT'] . $root;
  $setting_org_filepath = $webdirectrypath . "/apl_setting.conf";
  $timeout = 86400;
}

if (file_exists($typefilename)) {
  if (!file_exists($setting_filepath)) {
    LogOut("FATAL", $setting_filepath . ' is not exist.');
    http_response_code(500);
    die();
  }
  if (file_get_contents($typefilename) == 1) { //real type
    if (!is_writable($setting_filepath)) {
      LogOut("FATAL", $setting_filepath . ' is not writable.');
      http_response_code(500);
      die();
    }
  } else {
    if (!file_exists($setting_org_filepath) || !is_writable($setting_org_filepath)) {
      LogOut("FATAL", $setting_org_filepath . ' is not exist or is not writable.');
      http_response_code(500);
      die();
    }
  }
}

$obj = getSettingData();
$arrLang = getLangData();
if (!array_key_exists('version', $obj)) {
  $version = getVersion();
  $obj["version"] = $version[0];
}
if (!array_key_exists("tnludp", $obj)) {
  initialize_tnludp(false);
}
$isVH4 = isVH4();

/**
 * クライアントのブラウザ設定に基づいて使用する言語を検出する関数。
 * クライアントのブラウザが送信する HTTP_ACCEPT_LANGUAGE ヘッダーを解析し、
 * サポートする言語リストの中から最適な言語を選択します。
 * @param array $available_languages サポートする言語コードの配列（例: ['en', 'jp']）。
 * @param string $default サポートする言語リストに一致しない場合のデフォルト言語コード。
 *                        デフォルト値は 'jp'。
 * @return string 使用する言語コード。サポートする言語リストに基づいて選択され、
 *                一致する言語がない場合はデフォルト値を返します。
 */
function detectClientLanguage($available_languages, $default = 'jp') {
  if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
    // クライアントの言語設定をカンマ区切りで取得
    $languages = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
    foreach ($languages as $lang) {
      // 言語コードのみを抽出（例: "ja-JP;q=0.9" -> "ja")
      $lang = substr($lang, 0, 2);
      // 特別なケース: 'ja' を 'jp' にマッピング
      if ($lang === 'ja') {
        $lang = 'jp';
      }
      if (in_array($lang, $available_languages)) {
          return $lang;
      }
    }
  }
  return $default; // 見つからない場合はデフォルトにフォールバック
}

/**
 * Set value file acquisition
 * @return [json] Set value file information
 */
function getSettingData()
{
  global $setting_filepath;
  $json = file_get_contents($setting_filepath); 
  $json = mb_convert_encoding($json, 'UTF8', 'ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN');
  $obj = json_decode($json, true);
  return $obj;
}

/**
 * Set value file update
 * @param [json] $data Set value file information
 */
function writeSettingData($data)
{
  global $setting_filepath, $setting_org_filepath, $typefilename, $setting_folder1, $setting_folder2;
  $jsonString = preg_replace_callback('/^ +/m', function ($spaces) {
    return str_repeat(' ', strlen($spaces[0]) / 2);
  }, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

  //debug
  if (file_exists("C:/xampp/htdocs/debug.txt")) {
    file_put_contents($setting_filepath, $jsonString,LOCK_EX);
  } else {
    if (file_exists($typefilename)) {
      if (file_get_contents($typefilename) == 1) { //real type
        file_put_contents($setting_filepath, $jsonString,LOCK_EX);
      } else {
        file_put_contents($setting_org_filepath, $jsonString,LOCK_EX);
        exec("sudo cp -f " . $setting_org_filepath . " " . $setting_filepath, $arr, $rtn);
      }
    }
  }
  $result = setSettingRenew();
  return true;
}

/**
 * <LOG-out.sh>log output
 * @param [string] $type log type
 * @param [string] $txt Log Contents
 */
function LogOut($type, $txt)
{
  global $command_path;
  $reference = debug_backtrace();
  //exec("sudo " . $command_path . "LOG-out.sh --exe=fix --log=\"[TEST][TEST]" . var_dump($reference) . "\"");
  $txt = str_replace("\"", "", $txt);
  $com = "WEB";
  if ($type == "INFO") {
    $type = "INFO ";
  }
  if (false !== strpos($reference[count($reference) - 1]["file"], "webapi")) {
    $com = "API";
  }
  if (file_exists("C:/xamppNew/htdocs/debug.txt")) { //debug
    $filename = 'C:/xamppNew/htdocs/4kllc_config/filestream.txt';
    if (!file_exists($filename)) {
      touch($filename);
    }
    $fp = fopen($filename, 'a');
    fwrite($fp, date("Y/m/d H:i:s") . "[" . $com . "][" . $type . "] " . $txt . PHP_EOL);
  } else {
    exec("sudo " . $command_path . "LOG-out.sh --exe=fix --log=\"[" . $com . "][" . $type . "] " . $txt . "\"");
  }
}

/**
 * Shell call execution
 * @return [array()]
 */
function doCommand($cmd, $param)
{
  global $command_path, $obj, $arrLang;
  $result = array(false, 0, "command error");
  $res = 0;
  $logmsg = "[command]" . $cmd;
  if ($param !== "") {
    $logmsg .= " [param]" . $param;
  }
  if($cmd != "CNG-sts"){
    LogOut("DEBUG", $logmsg);
  }
  if (file_exists("C:/xampp/htdocs/debug.txt")) { //debug
    ob_start();
    include "C:/xamppNew/htdocs/4kllc_config/llc_datas.php";
    $text = ob_get_clean();
    echo $text;
  } else {
    exec("sudo " . $command_path . $cmd . ".sh " . $param, $arr, $res);
  }
  if ($res == 0) {
    if ($cmd != "TNL-log" && $cmd != "BAND-meas" && $cmd != "CNG-sts") {
      foreach ($arr as $value) {
        if (strpos($value, "[OK]") === false){
          LogOut("DEBUG", $value);
        }
      }        
    }else{
      if($cmd == "CNG-sts"){
        /////////////debug////////////////////
        $filename = '/usr/share/apache2/default-site/cngc.txt';
        if(file_exists($filename)){
          shell_exec("sudo chmod 0777 $filename");
          $fp = fopen($filename, 'a');
          foreach ($arr as $value) {
            if (strpos($value, "[OK]") === false){
              fwrite($fp, date("Y/m/d H:i:s") . "[WEB][INFO ] " . $value . PHP_EOL);
            }
          }
        }
        /////////////////////////////////////////
      }
    }
  } else {
    LogOut("ERROR", "[response]" . $res);
  }
  /////////////////////////////////////////////////
  $result = array();
  if ($res === 0) {
    $arr_cnt = count($arr);
    array_push($result, true);
    if ($cmd == "BAND-meas" || $cmd == "MONI-listall") {
      for ($i = 0; $i < $arr_cnt - 1; $i++) {
        array_push($result, $arr[$i]);
      }
    } else {
      for ($i = 0; $i < $arr_cnt - 1; $i++) {
        $rtn = array_values(preg_split("/ /", $arr[$i]));
        array_push($result, $rtn);
      }
    }
    if ($cmd == "BGD-run") {
      preg_match('/(?<=\]\[)..?(?=\]:)/', $arr[0], $match);
      $status = $match[0];
      array_push($result, $status);
    }
  } else { //Error
    $arr_cnt = count($arr);
    if ($arr_cnt == 0) {
      $result = array(false, "", "Error!!!");
      return $result;
    }
    $check2 = "/(?<=<)\d+(?=>)/";
    $err_num = 0;
    $err_msg = "";
    preg_match($check2, $arr[$arr_cnt - 1], $match);
    if ($match[0] !== "") {
      $err_num = $match[0];
      $err_msg = substr($arr[$arr_cnt - 1], strpos($arr[$arr_cnt - 1], "<" . $match[0] . ">") + strlen($match[0]) + 3);
    }
    if ($obj["language"] == "jp") {
      $reference = debug_backtrace();
      if (count($reference) >= 2 && false !== strpos($reference[count($reference)-1]["file"], "webapi")) {
      } else {
        $err_msg_jp = getErrorMsgFromNum($err_num);
        if ($err_msg_jp !== "") {
          if (strstr($err_msg_jp, '{0}')) {
            if (preg_match('/(?<=\().*?(?=\))/', $err_msg, $match)) {
              $err_msg_jp = str_replace('{0}', $match[0], $err_msg_jp);
            }
          }
          $err_msg = $err_msg_jp;
        }
      }
    }
    $err_msg = trim($err_msg);
    if (strpos($arr[$arr_cnt - 1], "[OT]") !== false) {
      if ($cmd == "BGD-run") {
        $result = array(false, "", $err_num, $err_msg);
      } else {
        $result = array(false, $err_num, $err_msg);
      }
    } else {
      preg_match('/(?<=\]\[)..?(?=\]:)/', $arr[0], $match);
      $status = $match[0];
      $result = array(false, $status, $err_num, $err_msg);
    }
  }
  return $result;
}

/**
 * <SETTING-get.sh> Obtain information from configuration value file
 * @return [array()]shell result
 */
function SettingGet($type)
{
  global $protofolder1, $protofolder2, $realfolder1, $realfolder2;
  $folder1 = $realfolder1;
  $folder2 = $realfolder2;
  if ($type == 0) {
    $folder1 = $protofolder1;
    $folder2 = $protofolder2;
  }

  $param = "--file=" . $folder1 . "," . $folder2;
  $result = doCommand("SETTING-get", $param);
  return $result;
}

/**
 * Obtain a message with the specified number
 * @param [int] $num: error number    
 */
function getErrorMsgFromNum($num)
{
  global $arrLang;
  if (array_key_exists($num, $arrLang["shell_error_message"])) {
    return $arrLang["shell_error_message"][$num];
  } else {
    return "";
    //return "Error Number <" . $num . "> is not Found.";
  }
}

/**
 * Get the language file
 * @return [object]  
 */
function getLangData()
{
  global $obj, $language_filepath;
  $lang = $obj["language"];
  if ($lang == null || ($lang != "jp" && $lang != "en")) {
    $lang = "en";
    $obj["language"] = "en";
    writeSettingData($obj);
  }
  $json = file_get_contents($language_filepath . $lang . ".json"); //指定したファイルの要素をすべて取得する
  $json = mb_convert_encoding($json, 'UTF8', 'ASCII,JIS,UTF-8,EUC-JP,SJIS-win');
  $arrLang_obj = json_decode($json, true);
  return $arrLang_obj;
}
/**
 * Get the language file
 * @return [object]  
 */
function getLangData_new($val)
{
  global $arrLang, $language_filepath;
  $lang = $val;
  if ($lang == null || ($lang != "jp" && $lang != "en")) {
    $lang = "en";
  }
  $json = file_get_contents($language_filepath . $lang . ".json"); //指定したファイルの要素をすべて取得する
  $json = mb_convert_encoding($json, 'UTF8', 'ASCII,JIS,UTF-8,EUC-JP,SJIS-win');
  $arrLang_obj = json_decode($json, true);
  return $arrLang_obj;
}

/**
 * <MONI-list.sh> Get information on HDMI output destination
 * Note that HDMI-CUT is not returned during decoding, only -- is returned.
 * @return [array()]
 */
function getMonilist()
{
  $result = doCommand("MONI-list", "");
  if ($result[0]) {
    if (count((array)$result[1]) < 2 || $result[1][1] == "--" || $result[1][1] == "") {
      return array(false, "--");
    } else {
      $rtn = preg_split('/[,]/', $result[1][1]);
      $output = array_filter($rtn, function($value) {
        return !is_null($value) && $value !== '' && $value !== false;
    });
      return  array(true, $output);
    }
  }
  return array(false, "--");
}

/**
 * <ENV-get.sh> Obtain information on whether it is a prototype or actual machine
 * 1=actual machine,0=prototype  
 */
function getENVget()
{ //0:prototype 1:jikki
  global $root;
  $result = doCommand("ENV-get", "");
  $rtn = 0;
  if ($result[0]) {
    $rtn = $result[1][1];
  }
  if ($rtn == 0) { //proto type
    if (file_exists("C:/xampp/htdocs/debug.txt")) { //FOR DEBUG
      file_put_contents($_SERVER['DOCUMENT_ROOT'] . $root . "/type.txt", "0",LOCK_EX);
    } else {
      exec("sudo echo 0 /usr/share/apache2/default-site/htdocs/4kllc/type.txt");
    }
  } else {
    exec("sudo echo 1 /usr/share/apache2/default-site/htdocs/4kllc/type.txt");
  }
}

/**
 * <SW-read.sh> Get Mode type(1=Enc,0=Dec)
 * @return [string] Dec or Enc
 */
function getSWread()
{
  $result = doCommand("SW-read", "");
  $txt = "Dec";
  if ($result[0]) {
    if ($result[1][1] == "1") {
      return "Enc";
    }
  }
  return $txt;
}

/**
 * <VER-read.sh> Get version information
 * @return [array()]
 */
function getVersion()
{
  $rtn = array("", "", "", "");
  $result = doCommand("VER-read", "");
  if ($result[0]) {
    $data = preg_split('/[,]/', $result[1][1]);
    for ($i = 0; $i < count($data); $i++) {
      $rtn[$i] = $data[$i];
    }
  }
  if (file_exists("C:/xampp/htdocs/debug.txt")) {
    global $obj;
    $rtn[0] = $obj["version"];
  }
  return $rtn;
}

/**
 * <NW-read.sh> Get network information
 * @param [string] $param: --ip or　--dns
 * @return [string] value
 */
function getNW($param)
{
  $result = doCommand("NW-read", $param);
  $rtn = array("-.-.-.-", "-.-.-.-", "-.-.-.-");
  if ($result[0]) {
    $data = preg_split('/[,]/', $result[1][1]);
    for ($i = 0; $i < count($data); $i++) {
      $rtn[$i] = $data[$i];
    }
  }
  return $rtn;
}

/**
 * IPアドレスを取得し、設定ファイルにセットする
 */
function setIPAddressToSettingFile()
{
  global $obj;
  $myip = getNW("--ip");
  $obj["ipaddress"] = $myip[0];
  writeSettingData($obj);
}

/**
 * <STS-read.sh> P2P Dec 最新の統計情報を取得  
 */
function getStatistics()
{
  global $arrLang, $root, $obj;
  $result = doCommand("STS-read", "");
  if ($result[0]) {
    $show_pattern = 1;
    $key = array_search($obj["Dec"]["active_id"], array_column($obj["Dec"]["data"], 'id'));
    if ($key !== false) {
      if (array_key_exists('show_pattern', $obj["Dec"]["data"][$key])) {
        $show_pattern = $obj["Dec"]["data"][$key]["show_pattern"];
      }
    }
    for ($i = 1; $i < count($result); $i++) {
      $layername = substr($result[$i][0], 5, 1);
      $data = explode(',', $result[$i][1]);
      for ($j = 1; $j < Count($data); $j++) {
        if (is_numeric($data[$j])) {
          $data[$j] = number_format($data[$j]);
        }
      }
      if ($show_pattern == "4") {
        array_unshift($data, "<img src='$root/image/view_" . $layername . ".png'>");
      } else {
        array_unshift($data, "<img src='$root/image/view_0.png'>");
      }
      $result[$i] = $data;
    }
  }
  return $result;
}

/**
 * <STS-clr.sh> Clear Statistics
 * @return [array()]
 */
function clearStatistics(){
  $param = "";
  $result = doCommand("STS-clr", $param);
  return $result;
}
/**
 * <STS-read.sh> Get Statistics 2023/09改定版
 * @return [array()]
 */
function getStatistics_new()
{
  global $arrLang, $root, $obj;
  $result = doCommand("STS-read", "");
  if ($result[0]) {
    $show_pattern = 0;
    $target_id = $obj[$obj["mode"]]["active_id"];
    $filtered_data = array_filter($obj[$obj["mode"]]["data"], function ($item) use ($target_id) {
      return $item['id'] == $target_id;
    });
    if ($obj["mode"] == "Dec") {
      if (!empty($filtered_data)) {
        $found_object = reset($filtered_data);
        if (array_key_exists('show_pattern', $found_object)) {
          $show_pattern = $found_object["show_pattern"];
        }
      }
    }
    $rtn = [];
    array_shift($result);
    $result = array_values($result);
    foreach ($result as $index => $value) {
      if (!is_array($value)) continue;
      $parts = explode('-', $value[1]);
      $kind = "";
      if ($parts[0] == "P2P") {
        if ($parts[2] == "Send") {
          $kind = $parts[0] . $arrLang["contents"]["statistics"]["encoder"];
        } else if ($parts[2] == "Recv") {
          $kind = $parts[0] . $arrLang["contents"]["statistics"]["decoder"];
        }
      } else {
        if ($parts[2] == "Send") {
          $kind = $parts[0] . $arrLang["contents"]["statistics"]["server"];
        } else if ($parts[2] == "Recv") {
          $kind = $parts[0] . $arrLang["contents"]["statistics"]["client"];
        }
      }

      if (preg_match('/STS_(\d+)/', $value[0], $matches)) {
        $layer = $matches[1];
      } else {
        continue;
      }
      if (count($value) < 5) {
        continue;
      }
      $img = "";
      $active_view = $obj["Dec"]["active_view"]??0;
      if($obj["mode"] == "Dec"){
        if($active_view > 0 || $show_pattern == "1"){
          $img = "<img src='$root/image/view_0.png'>";
        }else{
          $img = "<img src='$root/image/view_" . $layer . ".png'>";
        }
      }
      
      /*if ($obj["mode"] == "Dec" && $active_view > 0 && $show_pattern == "4") {
        $img = "<img src='$root/image/view_" . $layer . ".png'>";
      } else if ($show_pattern == "1") {
        $img = "<img src='$root/image/view_0.png'>";
      }*/
      $datakind = "";
      if (preg_match('/-(.*?)-/', $value[1], $match)) {
        if ($match[1] == "V") {
          $datakind = $arrLang["contents"]["common"]["video"];
        } else if ($match[1] == "A") {
          $datakind = $arrLang["contents"]["common"]["audio"];
        } else if ($match[1] == "TS") {
          if ($parts[2] == "Send") {
            $datakind = "TS" . $arrLang["contents"]["statistics"]["send"];
          } else {
            $datakind = "TS" . $arrLang["contents"]["statistics"]["recv"];
          }
        }
      }
      $statistics = [];
      $array_statistics = explode(",", $value[4]);
      switch ($value[1]) {
        case "P2P-V-Send":
        case "P2P-A-Send":
          $modetype = "enc";
          $encdectype = "p2p_enc";
          $statistics["a"] = $array_statistics[0];
          $statistics["b"] = $array_statistics[1];
          break;
        case "RTSP-V-Send":
        case "RTSP-A-Send":
          $modetype = "enc";
          $encdectype = "rtsp";
          $statistics["c"] = $array_statistics[0];
          $statistics["b"] = $array_statistics[1];
          break;
        case "SRT-TS-Send":
          $modetype = "enc";
          $encdectype = "srt_svr";
          $statistics["c"] = $array_statistics[0];
          $statistics["b"] = $array_statistics[1];
          $statistics["d"] = $array_statistics[2];
          break;
        case "P2P-V-Recv":
        case "P2P-A-Recv":
          $modetype = "dec";
          $encdectype = "p2p_dec";
          $statistics["e"] = $array_statistics[0];
          $statistics["f"] = $array_statistics[1];
          $statistics["g"] = $array_statistics[2];
          $statistics["h"] = $array_statistics[3];
          $statistics["i"] = $array_statistics[4];
          $statistics["j"] = $array_statistics[5];
          break;
        case "SRT-TS-Recv":
          $modetype = "dec";
          $encdectype = "srt_clt";
          $statistics["e"] = $array_statistics[0];
          $statistics["f"] = $array_statistics[1];
          $statistics["g"] = $array_statistics[2];
          $statistics["h"] = $array_statistics[3];
          $statistics["d"] = $array_statistics[4];
          break;
      }
      if ($modetype == "enc") {
        $img = "";
      }
      if ($img !== "") {
        $rtn[$modetype][] = array("type" => $encdectype, "layer" => (int)$layer, "kind" => $kind, "datakind" => $datakind, "data" => $statistics, "img" => $img);
      } else {
        $rtn[$modetype][] = array("type" => $encdectype, "layer" => (int)$layer, "kind" => $kind, "datakind" => $datakind, "data" => $statistics);
      }
    }
    return $rtn;
  }
  return $result;
}

/**
 * <USB-audio.sh> Get USB Audio connection status
 * @param [string] $com = in or out
 * @return [bool] true = connect,false = not connect   
 */
function getUsbAudio($com)
{
  $result = doCommand("USB-audio", "");
  $flg = false;
  if ($result[0]) {
    if ($com == "in") {
      if ($result[1][1] == 1) {
        $flg = true;
      }
    } else {
      if ($result[1][2] == 1) {
        $flg = true;
      }
    }
  }
  return $flg;
}

/**
 * <DEV-ctl.sh> Get HDMI input information
 * @return [array()]
 */
/*function getDevCtl()
{
  global $arrLang;
  $result = doCommand("DEV-ctl", "--action=in");
  if ($result[0]) {
    $rtn = array(true, "", "", "", "");
    $txt = preg_split('/[x-]/', $result[1][1]);
    for ($i = 0; $i < count($txt); $i++) {
      $rtn[2 + $i] = $txt[$i];
    }
    return $rtn;
  } else {
    $result[2] = $arrLang["message"]["resolution_notfound"];
  }
  return $result;
}*/
function getDevCtl($ch=0)
{
  global $isVH4,$arrLang;
  if($isVH4){
    return getDevCtl4($ch);
  }
  $result = doCommand("DEV-ctl", "--action=in");
  $rtn = array("status"=>false,"width"=>"","height"=>"","fps"=>"","txt"=>$arrLang["message"]["resolution_notfound"]);
  if ($result[0]) {
    $txt = preg_split('/[x-]/', $result[1][1]);
    if(count($txt) == 3){
      $rtn["status"] = checkHdmiIn($txt);
      $rtn["txt"] = $txt[0]."x".$txt[1]."@".$txt[2];
      $rtn["width"] = $txt[0];
      $rtn["height"] = $txt[1];
      $rtn["fps"] = $txt[2];
    }
  }
  return $rtn;
}

/**
 * <DEV-ctl4.sh> Get HDMI input information
 * @param [string] $ch :0=all,0<channel number
 * @return [array()]
 */
function getDevCtl4($ch=0)
{
  global $arrLang;
  $chs = [];
  for ($i = 0; $i < 4; $i++) {
    $arr = array(
      "status" => false,
      "width" => "",
      "height" => "",
      "fps" => "",
      "txt" => $arrLang["message"]["resolution_notfound"]
    );
    $chs[] = $arr;
  }
  $result = doCommand("DEV-ctl4", "");
  if ($result[0]) {
    $inputArr = explode(",", $result[1][1]);
    for ($i = 0; $i < count($inputArr); $i++) {
      if ($inputArr[$i] == "--") {
        continue;
      }
      $txt = preg_split('/[x-]/', $inputArr[$i]);
      if (count($txt) == 3) {
        $chs[$i]["status"] = checkHdmiIn($txt);
        if ($txt[0] == "1920" && $txt[1] == "1080" && ($txt[2] == "60" || $txt[2] == "50" || $txt[2] == "30" || $txt[2] == "25")) {
          $chs[$i]["width"] = $txt[0];
          $chs[$i]["height"] = $txt[1];
          $chs[$i]["fps"] = $txt[2];
        }
        $chs[$i]["txt"] = $txt[0] . "x" . $txt[1] . "@" . $txt[2];
      }
    }
  }
  if ($ch > 0) {
    $ch_input = $chs[$ch - 1];
    $rtn = $ch_input;
  } else {
    $rtn = array_merge(["status" => $result[0]], $chs);
  }
  return $rtn;
}

/**
 * Get HDMI output information
 * @return [string] output value
 */
function getDisplaySetup()
{
  global $obj, $arrLang;
  $rtn = "";
  $rtn = $obj["Dec"]["display_setup"];
  $rtn = str_replace("-", "@", $rtn);
  if ($rtn == "auto") {
    $rtn = $arrLang["contents"]["common"]["auto"];
  }
  return $rtn;
}

/**
 * Get connection monitor information
 * @return [array()] monitor lists
 */
function getMonists()
{
  $rtn = array(true, "", "--", "MONI-sts", "");
  $result = doCommand("MONI-sts", "");
  if ($result[0]) {
    if ($result[1][1] == "--") {
    } else {
      $txt = preg_split('/[x-]/', $result[1][1]);
      for ($i = 0; $i < count($txt); $i++) {
        $rtn[2 + $i] = $txt[$i];
      }
    }
    return $rtn;
  }
  return $result;
}

/**
 * <RTC-ctl.sh> Reads the date
 * @return [string] time(yyyy/MM/dd H:i:s) or error
 */
function getTime($type = "")
{
  $result = doCommand("RTC-ctl", "--read");
  if ($type == "api") {
  } else {
    if ($result[0]) {
      $result = $result[1][1] . " " . $result[1][2];
    } else {
      $result = "error";
    }
  }
  return $result;
}

/**
 * <USB-cap.sh> Obtain USB usage capacity
 * @return [string] value%
 */
function getUsbcap($type = true)
{
  $result = doCommand("USB-cap", "");
  if ($type) {
    $txt = "--%";
  } else {
    $txt = "--";
  }

  if ($result[0]) {
    $txt = $result[1][1];
    if ($type) {
      $txt .= "%";
    }
  }
  return $txt;
}

/**
 * <TEMP-read.sh> Obtain substrate temperature
 * @return [string] Temperature
 */
function getTemperature()
{
  $result = doCommand("TEMP-read", "");
  if ($result[0]) {
    return $result[1][1];
  }
  return "";
}

/**
 * <DMC-ctl.sh> Obtain dynamic control information,Dynamic control set
 * @param [string] empty＝Reads dynamic control information,value=specified param
 * @return [array()] shell result
 */
function getsetDMCctl($param)
{
  if ($param === "") {
    $result = doCommand("DMC-ctl", "--get");
    $rtn["set"] = false;
    if ($result[0]) {
      if ($result[1][1] == 1) {
        $rtn["set"] = true;
      }
      //encode info
      if (count($result) > 3) {
        $dmc = explode(',', $result[3][1]);
        $start = explode(',', $result[2][1]);
        $rtn["dmc"] = $dmc;
        $rtn["start"] = $start;
      }
      //roi info
      if (count($result) > 4) {
        $roi = explode(',', $result[4][1]);
        $rtn["roi"] = $roi;
      }
    }
    return $rtn;
  } else {
    $result = doCommand("DMC-ctl", $param);
  }
  return $result;
}

/**
 * <DMC-ctl.sh> Enable/disable dynamic control
 * @param [string] on = enable, off= disable
 * @return [array()] shell result
 */
function setDMCset($val)
{
  $result = doCommand("DMC-set", "--set=" . $val);
  return $result;
}

/**
 * <THD-write.sh> Set threshold data
 * @param [string] Value to be set
 * @return [array()] shell result
 */
function setTHDwrite($val)
{
  $result = doCommand("THD-write", $val);
  return $result;
}
/**
 * <THD-read.sh> Read out threshold data
 */
function readTHDwrite()
{
  $result = doCommand("THD-read", "");
  return $result;
}

/**
 * <RUN-sts.sh> Obtains the RUN status of the type for WEBAPI
 * return false = not running, true = running
 */
function IsActiveEncDec($type)
{
  global $obj;
  $active = false;
  $result = doCommand("RUN-sts", "--kind=" . $type);
  $mode = $obj["mode"];
  if ($mode == "Enc") {
    if ($result[0]) {
      if ($result[1][2] == "RN" || $result[1][2] == "EC") {
        $active = true;
      }
    }
  } else {
    if ($result[0]) {
      if (strpos($result[1][2], "RN") !== false || strpos($result[1][2], "EC") !== false) {
        $active = true;
      }
    }
  }
  return $active;
}

/**
 * <RUN-sts.sh> Obtains the RUN status of the specified ID
 * @param [int] id :number or ""(=ALL)
 * @return [bool] true:Acting, false:Not Acting
 */
/*function checkStatus($id)
{
  global $obj;
  $type = $obj["mode"];
  $status = false;
  if ($type == "Enc") {
    if ($id == "") {
      $result = getTypeStatus("EA");
      if(in_array("RN",$result) || in_array("EC",$result)){
        $status = true;
      }
      return $status;
    } else if ($id < 10) {
      $result = getTypeStatus("PE");
    } else if ($id < 20) {
      $result = getTypeStatus("RS");
    } else if ($id < 30) {
      $result = getTypeStatus("SS");
    }
    if (!($result == "RN" || $result == "EC")) {
      $status = false;
    } else {
      if ($obj[$type]["active_id"] == $id) {
        $status = true;
      } else {
        $status = false;
      }
    }
  } else {
    if ($id == "") {
      $result = getTypeStatus("DA");
      foreach ($result as $str) {
        if (strpos($str, "RN") !== false || strpos($str, "EC") !== false) {
          $status = true;
          break;
        }
      }
      return $status;
    } else if ($id == "1" || $id == "2" || $id == "3" || $id == "4") {
      $result = getTypeStatus("PD");
    } else if ($id == "21" || $id == "22") {
      $result = getTypeStatus("SC");
    }
    if (in_array("RN", $result) || in_array("EC", $result)) {
      if ($obj[$type]["active_id"] == $id) {
        $status = true;
      } else {
        $status = false;
      }
    } else {
      $status = false;
    }
  }
  return $status;
}*/
function checkStatus($id)
{
  global $obj;
  $type = $obj["mode"];
  $status = false;
  if ($type == "Enc") {
    if ($id === "") {
      $result = getTypeStatus("EA");
      foreach($result as $eachresult){
        if(in_array("RN",$eachresult) || in_array("EC",$eachresult)){
          $status = true;
          break;
        }
      }
      return $status;
    } else if ($id <= 4) {
      $result = getTypeStatus("PE");
    } else if ($id <= 12) {
      $result = getTypeStatus("RS");
    } else if ($id <= 22) {
      $result = getTypeStatus("SS");
    } else if ($id <= 32) {
      $result = getTypeStatus("WR");
    } else{
      $result = "IS";
    }
    if(in_array("RN",$result) || in_array("EC",$result)){
      if ($obj[$type]["active_id"] == $id) {
        $status = true;
      } else {
        $status = false;
      }
    }else{
      $status = false;
    }
  } else {//Dec
    if ($id === "") {
      $result = getTypeStatus("DA");
      foreach ($result as $str) {
        if (strpos($str, "RN") !== false || strpos($str, "EC") !== false) {
          $status = true;
          break;
        }
      }
      return $status;
    } else if ($id == "1" || $id == "2" || $id == "3" || $id == "4") {
      $result = getTypeStatus("PD");
    } else if ($id == "21" || $id == "22") {
      $result = getTypeStatus("SC");
    }
    if (in_array("RN", $result) || in_array("EC", $result)) {
      if ($obj[$type]["active_id"] == $id) {
        $status = true;
      } else {
        $status = false;
      }
    } else {
      $status = false;
    }
  }
  return $status;
}

function getRunStatus($all = false)
{
  global $obj,$isVH4;
  $type = $obj["mode"];
  $active_id = $obj[$type]["active_id"];
  $run_status_arr = array();
  $status_towwayaudio = "IS";
  $storage = false;
  $isRun = false;
  $active_sp = 1;
  $active_status = array("IS","IS","IS","IS");
  if ($type == "Enc") {
    $status["PE"] = array("IS","IS","IS","IS");
    $status["RS"] = array("IS","IS","IS","IS");
    $status["SS"] = array("IS","IS","IS","IS");
    $status["WR"] = array("IS","IS","IS","IS");
    if ($all) {
      $statusall = getTypeStatus("EA");
      $status_towwayaudio = getTypeStatus("PD_twoway");
      for($i = 0; $i < count($statusall[0]); $i++){
        $status["PE"][$i] = $statusall[0][$i];
      }
      for($i = 0; $i < count($statusall[1]); $i++){
        $status["RS"][$i] = $statusall[1][$i];
      }
      for($i = 0; $i < count($statusall[2]); $i++){
        $status["SS"][$i] = $statusall[2][$i];
      }
      for($i = 0; $i < count($statusall[3]); $i++){
        $status["WR"][$i] = $statusall[3][$i];
      }
      if(!$isVH4){
        $active_data = isSetID($active_id);
        if($active_data !== false){
          if(in_array("RN",$status["PE"]) || in_array("EC",$status["PE"])){
            if (!array_key_exists("format", $active_data)) {
              $active_data["format"] = "rtp";
            }
            if ($active_data["format"] == "rtp" && $active_data["storage_file"] != "off") {
              $storage = true;
            }
          }
        }
      }
      if(!empty(array_diff($status["SS"], array("IS")))){
        $active_status = $status["SS"];
      }else if(!empty(array_diff($status["RS"], array("IS")))){
        $active_status = $status["RS"];
      }else if(!empty(array_diff($status["PE"], array("IS")))){
        $active_status = $status["PE"];
      }else if(!empty(array_diff($status["WR"], array("IS")))){
        $active_status = $status["WR"];
      }
    } else {
      if($active_id == 0){
      }else{
        $kind = "PE";
        if($active_id > 30){
          $kind = "WR";
        }else if($active_id > 20){
          $kind = "SS";
        }else if($active_id > 10){
          $kind = "RS";
        }
        $status_result = getTypeStatus($kind);
        for($i = 0; $i < count($status_result); $i++){
          $status[$kind][$i] = $status_result[$i];
        }
        $active_status = $status[$kind];
        $status_towwayaudio = getTypeStatus("PD_twoway");
        if(!$isVH4){
          $active_data = isSetID($active_id);
          if($active_data !== false){
            if (!array_key_exists("format", $active_data)) {
              $active_data["format"] = "rtp";
            }
            if ($status["PE"] == "RN" || $status["PE"] == "EC") {
              if ($active_data["format"] == "rtp" && $active_data["storage_file"] != "off") {
                $storage = true;
              }
            }
          }
        }
      }
    }
    foreach ($status as $key => $array) {
      if (in_array("RN", $array) || in_array("EC", $array)) {
        $isRun = true;
        break;
      }
    }
    $status = array("PE"=>$status["PE"],"RS"=>$status["RS"],"SS"=>$status["SS"],"WR"=>$status["WR"]);
  } else {//Dec
    if(array_key_exists("active_sp",$obj["Dec"])){
      $active_sp = $obj["Dec"]["active_sp"];
    }
    $status["PD"] = array("IS","IS","IS","IS");
    $status["SC"] = array("IS","IS","IS","IS");
    if ($all) {
      $statusall = getTypeStatus("DA");
      $status_towwayaudio_tmp = getTypeStatus("PE");
      if(is_array($status_towwayaudio_tmp)){
        $status_towwayaudio = $status_towwayaudio_tmp[0];
      }else{
        $status_towwayaudio = $status_towwayaudio_tmp;
      }
      $status["PD"] = (array)explode(",", $statusall[0]);
      $status["SC"] = (array)explode(",", $statusall[1]);
      $active_data = isSetID($active_id);
      if (!empty(array_diff($status["PD"], array("IS")))) {
        if (in_array("RN", $status["PD"]) || in_array("EC", $status["PD"])) {
          if ($active_data["show_pattern"] == 1 && $active_data["layer"][0]["storage_file"] != "off") {
            $storage = true;
          }
        }
      }
    } else {
      if($active_id == 0){
      }else if ($active_id < 10) {
        $status["PD"] = getTypeStatus("PD");
        $active_status = $status["PD"];
        $status_towwayaudio_tmp = getTypeStatus("PE");
        if(is_array($status_towwayaudio_tmp)){
          $status_towwayaudio = $status_towwayaudio_tmp[0];
        }else{
          $status_towwayaudio = $status_towwayaudio_tmp;
        }
        $active_data = isSetID($active_id);
        $active_sp = $active_data["show_pattern"];
        if (in_array("RN", $status) || in_array("EC", $status)) {
          if ($active_data["show_pattern"] == 1 && $active_data["layer"][0]["storage_file"] != "off") {
            $storage = true;
          }
        }
      } else {
        $status["SC"] = getTypeStatus("SC");
        $active_status = $status["SC"];
      }
    }
    if (in_array("RN", $status["PD"]) || in_array("EC", $status["PD"])) {
      $isRun = true;
    }else if(in_array("RN", $status["SC"]) || in_array("EC", $status["SC"])){
      $isRun = true;
    }
    if($active_id > 0 && $active_id < 10){
      $active_status = $status["PD"];
    }else if($active_id > 20 && $active_id < 23){
      $active_status = $status["SC"];
    }
    $status = array("PD"=>$status["PD"],"SC"=>$status["SC"]);
  }
  $run_status_arr["status"] = $status;
  $run_status_arr["twoway"] = $status_towwayaudio;
  $run_status_arr["active_id"] = $active_id;
  $run_status_arr["storage"] = $storage;
  $run_status_arr["mode"] = $type;
  $run_status_arr["isRun"] = $isRun;
  $run_status_arr["active_status"] = $active_status;
  $run_status_arr["active_sp"] = $active_sp;
  return $run_status_arr;
}
/**
 * Get status by type
 * @param [string] kind : PE,RS,SS,PD,SC,EA,DA
 * @return [string] kind:PE,RS,SS  status
 * @return [array] PD,SC,EA,DA status
 */
/*function getTypeStatus($kind)
{
  $type = $kind;
  if (strpos($kind, "twoway") !== false) {
    $type = substr($kind, 0, 2);
  }
  $result = doCommand("RUN-sts", "--kind=" . $type);
  switch ($type) {
    case "PE":
    case "RS":
    case "SS":
      if ($result[0]) {
        $status = $result[1][2];
      }
      break;
    case "PD":
    case "SC":
      if ($result[0]) {
        if (strpos($kind, "twoway") !== false) {
          $status = explode(',', $result[1][2])[0];
        } else {
          $status = explode(',', $result[1][2]);
        }
      }
      break;
    case "EA":
      $status = array($result[1][2], $result[2][2], $result[3][2]);
      break;
    case "DA":
      $status = array($result[1][2], $result[2][2]);
      break;
    default:
      $status[$type] = "IS";
      break;
  }
  return $status;
}*/
function getTypeStatus($kind)
{
  $type = $kind;
  if (strpos($kind, "twoway") !== false) {
    $type = substr($kind, 0, 2);
  }
  $result = doCommand("RUN-sts", "--kind=" . $type);

  switch ($type) {
    case "PE":
    case "RS":
    case "SS":
    case "WR":
      $rtnArr = array("IS","IS","IS","IS");
      if ($result[0]) {
        $status = $result[1][2];
        $statusArr = explode(",",$status);
        for($i = 0; $i < count($statusArr); $i++){
          $rtnArr[$i] = $statusArr[$i];
        }
        if (strpos($kind, "twoway") !== false) {
          $rtnArr = $rtnArr[0];
        }
      }
      break;
    case "PD":
    case "SC":
      if ($result[0]) {
        if (strpos($kind, "twoway") !== false) {
          $rtnArr = explode(',', $result[1][2])[0];
        }else{
          $rtnArr = explode(',', $result[1][2]);
        }
      }
      break;
    case "EA":
      for($i = 1; $i < count($result); $i++){
        $rtnArr[$i-1] = array("IS","IS","IS","IS");
        $statusArr = explode(",",$result[$i][2]);
        for($j = 0; $j < count($statusArr); $j++){
          $rtnArr[$i-1][$j] = $statusArr[$j];
        }
      }
      break;
    case "DA":
      $rtnArr = array($result[1][2], $result[2][2]);
      break;
    default:
      $rtnArr[$type] = array("IS","IS","IS","IS");
      break;
  }
  return $rtnArr;
}

/**
 * Get the format of active-ID
 */
function getFormat()
{
  global $obj;
  $mydata = isSetID($obj[$obj["mode"]]["active_id"]);
  $format = "rtp";
  if ($mydata["format"] == "ts") {
    $format = "ts";
  }
  return $format;
}

/**
 * <RTC-ctl.sh> Set date and time on RTC and system clock
 * @return [array()] shell result
 */
function setRTCctl($time, $zone)
{
  return doCommand("RTC-ctl", "--time=" . $time . "," . $zone);
}

/**
 * <RUN-clr.sh> Clear error condition (EP) with all protocols stopped
 * @return [array()] shell result
 */
function setRUNclr()
{
  return doCommand("RUN-clr", "");
}

/**
 * <PRG-renew.sh> Update file execution
 * @param [string] file path
 * @return [array()] shell result
 */
function setPRGrenew()
{
  global $tmp_uploadfolder;
  $result = doCommand("PRG-renew", "--file=" . $tmp_uploadfolder);
  $dir = glob($tmp_uploadfolder . '*');
  foreach ($dir as $file) {
    //delete file
    unlink($file);
  }
  return $result;
}

/**
 * <PRG-view.sh> Indicates whether the update file contains BOOT.bin
 * @param [string] file path
 * @return [array()] result
 */
function getPRGview()
{
  global $tmp_uploadfolder;
  $result = doCommand("PRG-view", "--file=" . $tmp_uploadfolder);
  $rtn = [0, 0];
  if ($result[0]) {
    $rtn[0] = (int)$result[1][1];
    $rtn[1] = (int)$result[1][2];
  }
  return $rtn;
}
/**
 * <LOG-flush.sh> latest-log-spitting execution
 * @return [array()] shell result
 */
function setLogFlush()
{
  return doCommand("LOG-flush", "");
}

/**
 * <DEV-ctl.sh> HDMI output settings
 * @return [array()] shell result
 */
function setDevCtl($val = "", $color = 1,$resize=true,$max_display = "1920x1080")
{
  $param = "--action=";
  if ($val === "") {
    global $obj;
    if ($obj["Dec"]["display_setup"] == "auto") {
      $param .= "auto";
    } else {
      $param .= "out:" . $obj["Dec"]["display_setup"];
    }
    if (!array_key_exists("backcolor", $obj["Dec"])) {
      $obj["Dec"]["backcolor"] = 1;
    }
    $param .= ":" . $obj["Dec"]["backcolor"];
    if (!array_key_exists("resize", $obj["Dec"])) {
      $obj["Dec"]["resize"] = true;
    }
    if (!array_key_exists("max_display", $obj["Dec"])) {
      $obj["Dec"]["max_display"] = "1920x1080";
    }
    if(!$obj["Dec"]["resize"]){
      $param .= ":--";
    }else{
      $param .= ":".$obj["Dec"]["max_display"];
    }
  } else {
    if ($val == "auto") {
      $param .= "auto";
    } else {
      $param .= "out:" . $val;
    }
    $param .= ":" . $color;
    if(!$resize){
      $param .= ":--";
    }else{
      $param .= ":".$max_display;
    }
  }

  $result = doCommand("DEV-ctl", $param);
  return $result;
}

/**
 * <SETTING-renew.sh> Configuration file 2-sided management setting
 * @return [bool] true or false
 */
function setSettingRenew()
{
  global $setting_folder1, $setting_folder2;
  $result = doCommand("SETTING-renew", "--file=" . $setting_folder1 . "," . $setting_folder2);
  return $result[0];
}

/**
 * <SETTING-get.sh> Manage two sides of a configuration file and generate two sides from one side.
 * @return [bool] true or false
 */
function setSettingGet()
{
  global $setting_folder1, $setting_folder2;
  $result = doCommand("SETTING-get", "--file=" . $setting_folder1 . "," . $setting_folder2);
  return $result[0];
}

/**
 * <BGD-end.sh> Stop all protocol execution processes
 * @return [array()] shell result
 */
function setBGDend($type = "")
{
  if ($type === "") {
    $type = "AL";
  }
  $result = doCommand("BGD-end", "--kind=" . $type);
  return $result;
}

/**
 * <USB-rem.sh> Spit out (Sync) the data and then remove the USB
 * @return [array()] shell result
 */
function setUSBrem()
{
  $result = doCommand("USB-rem", "");
  return $result;
}

/**
 * <RE-start.sh> Restart Execution
 * @return [array()] shell result
 */
function setRestart()
{
  $result = doCommand("RE-start", "web >/dev/null 2>&1 &");
  return $result;
}

/**
 * ENC or DEC execution
 * @return [array()] shell result
 */
function setEncDec($execut_id, $auto_disp_w = 0, $auto_disp_h = 0, $auto_disp_fps = 0)
{
  global $obj, $command_path;
  //$obj = getSettingData();
  $mode = $obj["mode"];
  $tmp = $obj[$mode]["data"];
  $no = array_column($tmp, 'id');
  $key = array_search($execut_id, $no);
  $result = array(false, "", "-9", "");
  $paramTxt = false;

  //No Data of parameter's id
  if ($key === false) {
    $result[3] = "[ID:" . $execut_id . "] No Data";
    return $result;
  }
  $cmd = "BGD-run";
  //Data exsist
  if ($mode == "Enc") {
    $kind = "";
    //get paramaters
    if ($execut_id == 1 || $execut_id == 2 || $execut_id == 3 || $execut_id == 4) {
      $kind = "PE";
      $cmd_name = "P2P-enc";
      $paramTxt = P2P_enc($execut_id);
    } else if ($execut_id == 11 || $execut_id == 12) {
      $kind = "RS";
      $cmd_name = "RTSP-srv";
      $paramTxt = RTSP_srv($execut_id);
    } else if ($execut_id == 21 || $execut_id == 22) {
      $kind = "SS";
      $cmd_name = "SRT-srv";
      $paramTxt = SRT_srv($execut_id);
    } else {
      $result[3] = "[ID:" . $execut_id . "] ID number is invalid.";
      return $result;
    }

    if ($paramTxt[0] === false) {
      $result[3] = "[ID:" . $execut_id . "] " . $paramTxt[1];
      return $result;
    } else {
      $paramTxt[1] = "--kind=" . $kind .  " \"" . $command_path . $cmd_name . ".sh " . $paramTxt[1] . "\"";
      $result = doCommand($cmd, $paramTxt[1]);
      return $result;
    }
    //Decoder    
  } else {
    $kind = "";
    if ($execut_id == 1 || $execut_id == 2 || $execut_id == 3 || $execut_id == 4) {
      $kind = "PD";
      $cmd_name = "P2P-dec";
      $paramTxts = P2P_dec($execut_id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
    } else if ($execut_id == 21 || $execut_id == 22) {
      $kind = "SC";
      $cmd_name = "SRT-clt";
      $paramTxts = SRT_clt($execut_id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
    } else {
      $result[3] = "[ID:" . $execut_id . "] ID number is invalid.";
      return $result;
    }
    if ($paramTxts[0] === false) {
      $result[3] = "[ID:" . $execut_id . "] " . $paramTxts[1];
      return $result;
    } else {
      $arrResult = array();
      //do command
      foreach ($paramTxts[1] as $paramTxt) {
        $paramTxt[1] = "--kind=" . $kind . $paramTxt[0] . " \"" . $command_path . $cmd_name . ".sh " . $paramTxt[1] . "\"";
        $result = doCommand($cmd, $paramTxt[1]);
        array_splice($result, 1, 0, $paramTxt[0]);
        array_push($arrResult, $result);
      }
      return $arrResult;
    }
  }
  return $result;
}

/**
 * <IP-filter.sh> IP Filter Settings
 * @return [array()] result
 */
function setIpfilter()
{
  global $obj;
  //$obj = getSettingData();
  $param = "";
  if ($obj['ipfilter']["use_flag"] == "on") {
    for ($i = 0; $i < Count($obj['ipfilter']["data"]); $i++) {
      if ($obj['ipfilter']["data"][$i]["use_flag"]) {
        if ($param !== "") {
          $param .= "," . $obj['ipfilter']["data"][$i]["ipaddress"];
        } else {
          $param .= $obj['ipfilter']["data"][$i]["ipaddress"];
        }
      }
    }
    $param = "--ip=on:" . $param;
  } else {
    $param = "--ip=off";
  }
  $result = doCommand("IPFILT-ctl", $param);
  return $result;
}

/**
 * <IP-filter.sh> Network Configuration from setting file
 * @param [string] $modeType = Enc or Dec 
 * @param [bool] $ipChangeFlg = true(Do not wait for output) or false(wait for output)
 * @return [array()] result
 */
function setNetwork($modeType)
{
  global $obj;
  if (!array_key_exists($modeType, $obj)) {
    LogOut("FATAL", "apl_setting.conf has no [" . $modeType . "]");
    return array(false, "", "Fatal Error");
  }
  if (!array_key_exists("network", $obj[$modeType])) {
    LogOut("FATAL", "apl_setting.conf has no [network]");
    return array(false, "", "Fatal Error");
  }
  if (!array_key_exists("power_off", $obj[$modeType]["network"]) || ($obj[$modeType]["network"]["power_off"] !== true &&$obj[$modeType]["network"]["power_off"] !== false)) {
    $obj[$modeType]["network"]["power_off"] = false;
  }
  if (!array_key_exists("wtime", $obj[$modeType]["network"]) || !numberCheck($obj[$modeType]["network"]["wtime"], 10, 180)) {
    $obj[$modeType]["network"]["wtime"] = 60;
  }
  if (!array_key_exists("alias_ip", $obj[$modeType]["network"])) {
    $obj[$modeType]["network"]["alias_ip"] = "";
  }
  if (!array_key_exists("alias_snm", $obj[$modeType]["network"])) {
    $obj[$modeType]["network"]["alias_snm"] = "";
  }
  $result = chkNWparam(
    $obj[$modeType]["network"]["ntp_select"],
    $obj[$modeType]["network"]["time_zone"],
    $obj[$modeType]["network"]["interval"],
    $obj[$modeType]["network"]["server_ipaddress"],
    $obj[$modeType]["network"]["ip_auto_select"],
    $obj[$modeType]["network"]["my_ip"],
    $obj[$modeType]["network"]["netmask"],
    $obj[$modeType]["network"]["dgw"],
    $obj[$modeType]["network"]["mtu"],
    $obj[$modeType]["network"]["ip_auto_select2"],
    $obj[$modeType]["network"]["preferred_dns_ip"],
    $obj[$modeType]["network"]["alternate_dns_ip"],
    $obj[$modeType]["network"]["power_off"],
    $obj[$modeType]["network"]["wtime"],
    $obj[$modeType]["network"]["alias_ip"],
    $obj[$modeType]["network"]["alias_snm"]
  );
  if ($result[0]) {
    $param = $result["param"];
    $param .= " >/dev/null 2>&1 &";
    $result = doCommand("NW-ctl", $param);
  }
  return $result;
}

/**<NW-parachk.sh>check the parameters before Network Setting
 * @return [array()] shell results and shell parameter
 */
function chkNWparam($ntp_select, $time_zone, $interval, $server_ipaddress, $ip_auto_select, $my_ip, $netmask, $dgw, $mtu, $ip_auto_select2, $preferred_dns_ip, $alternate_dns_ip,$power_off = false, $wtime = 60, $alias_ip = "", $alias_snm = "")
{
  global $obj;
  $param = " --mtu=" . $mtu;
  if ($ntp_select != "off") {
    $param .= " --ntp=on:" . $time_zone . "," . ($interval * 60) . "," . $server_ipaddress;
  } else {
    $param .= " --ntp=off";
  }
  $dhcpFlg = false;
  if ($ip_auto_select == "dhcp") {
    $param .= " --ip=on";
    $dhcpFlg = true;
  } else {
    $param .= " --ip=off:" . $my_ip . "," . $netmask . "," . $dgw;
  }
  if ($ip_auto_select2 == "dhcp") {
    $param .= " --dns=on";
    $dhcpFlg = true;
  } else {
    $param .= " --dns=off:" . $preferred_dns_ip . "," . $alternate_dns_ip;
  }
  if ($dhcpFlg) {
    if($power_off){
      $param .= " --wtime=" . $wtime;
    }else{
      $param .= " --wtime=0";
    }
  }
  if ($alias_ip !== "" && $alias_snm !== "") {
    $param .= " --alias=on:" . $alias_ip . "," . $alias_snm;
  }
  if ($obj["debug"]["ssh"]) {
    $param .= " --ssh=on:22";
  }
  $result = doCommand("NW-parachk", $param);
  if ($result[0]) {
    $result["param"] = $param;
  }
  return $result;
}

/**<NW-parachk.sh>check the parameters
 **<NW-ctl.sh>Network Setting
 * @return [array()] shell results and shell parameter
 */
function setNetwork_new($param)
{
  global $obj;
  $paramtxt = $param;
  $paramtxt .= " >/dev/null 2>&1 &";
  $result = doCommand("NW-ctl", $paramtxt);
  return $result;
}

/**
 * Jitter measurement
 * @param [string] $ip = ipaddress 
 * @param [int] $cnt = count
 * @param [int] $size = packet size
 * @return [array()] measurement results
 */
function setJitter($ip, $cnt, $size)
{
  $result = doCommand("JITTER-meas", " --count=" . $cnt . " --size=" . $size . " " . $ip);
  if ($result[0]) {
    $data = array($result[1][1], "--", "--", "--");
    if ($result[1][1] !== "100%") { 
      $datatxt = explode(",", $result[1][2]);
      for($i = 0;$i<count($datatxt);$i++){
        $data[$i+1] = $datatxt[$i];
      }
    }
    $result = array(true, "data" => $data);
  } else {
    $result = array(false, "errnum"=>(int)$result[1],"msg" => $result[2]);
  }
  return $result;
}

/**
 * Replace default configuration file with configuration file
 */
function setDefSetting()
{
  global $setting_folder1, $setting_folder2;
  $result = doCommand("SETTING-def", "--file=" . $setting_folder1 . "," . $setting_folder2);
  return $result;
}

/**
 * クライアント指定の設定ファイルを設定ファイルへ置換処理
 */
function setNewSetting()
{
  global $setting_folder1, $setting_folder2, $tmp_settingfolder;
  $result = doCommand("SETTING-put", "--file=" . $setting_folder1 . "," . $setting_folder2 . "," . $tmp_settingfolder);
  $dir = glob($tmp_settingfolder . '*');
  foreach ($dir as $file) {
    //Delete file
    unlink($file);
  }
  return $result;
}

/**
 * Update process for BOOT configuration file
 */
function setBOOTrenew()
{
  global $tmp_uploadfolder;
  $result = doCommand("BOOT-renew", "--file=" . $tmp_uploadfolder);
  $dir = glob($tmp_uploadfolder . '*');
  foreach ($dir as $file) {
    //delete file
    unlink($file);
  }
  return $result;
}

/**
 * Check if the bit rate for the audio codec is in the normal range
 * @param [int] $abit = bitrate
 * @param [string] $acodec = audio codec
 * @return [bool] true=collect, false=invalid
 */
function abitValueCheck($abit, $acodec, $isP2P = false)
{
  $flg = true;
  if ($acodec != "opus" && $acodec != "aac") {
    $flg = false;
  }
  if ($abit === "" || !is_numeric($abit) || !preg_match('/^0$|^-?[1-9][0-9]*$/', $abit)) {
    $flg = false;
  }
  if ($acodec == "opus") {
    $min = 16;
    if ($isP2P) {
      $min = 8;
    }
    if (!numberCheck($abit, $min, 160)) {
      $flg = false;
    }
  } else if ($acodec == "aac") {
    if (!numberCheck($abit, 64, 320)) {
      $flg = false;
    }
  }
  return $flg;
}

/**
 * Check if the specified port number is in the normal range
 * @param [int] $port = port
 * @return [bool] true=collect, false=invalid
 */
function portValueCheck($port, $isP2P = false)
{
  $port = (int)$port;
  if ($port > 65535 || $port < 1 || !preg_match('/^0$|^-?[1-9][0-9]*$/', $port)) {
    return false;
  }
  if ($isP2P) {
    if ($port > 65532){
      return false;
    }
    if ($port % 2 !== 0) {
      return false;
    }
  }
  return true;
}

/**
 * Check IP address and port number
 * @param [string] $ip = ip address
 * @param [int] $port = port
 * @return [bool] true=collect, false=invalid
 */
function dstIpPortCheck($ip, $port)
{
  if ($ip === "" && $port === "") {
    return true;
  }
  if ($ip === "" && $port !== "") {
    return false;
  }
  if ($ip !== "" && $port === "") {
    return false;
  }
  if (!validateIPorDomain($ip)) {
    return false;
  }
  if (!portValueCheck($port)) {
    false;
  }
  return true;
}

/**
 * Numerical upper/lower limit check
 * @param [int] $num = Comparison value
 * @param [int] $min = lower limit
 * @param [int] $max = upper value
 * @return [bool] true=collect, false=invalid
 */
function numberCheck($num, $min, $max)
{
  if (!is_numeric($num) || !preg_match('/^0$|^-?[1-9][0-9]*$/', $num) || $num < $min || $num > $max) {
    return false;
  }
  return true;
}

/**
 * Login Status Check
 * @return [bool] true=collect, false=invalid
 */
function isLogin($keep = false)
{
  global $obj, $timeout, $typefilename,$superusername;
  $session_name = $obj["mode"];
  /*if (file_exists("C:/xampp/htdocs/debug.txt")) { //FOR DEBUG
    if (file_exists($typefilename) && file_get_contents($typefilename) == 1) {
    }else{
      $session_name .= "_p";
    }
    $_SESSION[$session_name] = array("time" => time(), "user" => $superusername);
    return true;
  }*/
  if (file_exists($typefilename) && file_get_contents($typefilename) == 1) {
  }else{
    $session_name .= "_p";
  }
  if (!isset($_SESSION[$session_name])) {
    return false;
  } else {
    if(!$keep){
      if (time() - $_SESSION[$session_name]["time"] > $timeout) {
        LogOut("TIMEOUT", 'Logged out due to inactivity.(' . ((time() - $_SESSION[$session_name]["time"])) . "sec over)");
        SessionLogout();
        return false;
      } else {
        $_SESSION[$session_name]["time"] = time();
        return true;
      }
    }else{
      $_SESSION[$session_name]["time"] = time();
      return true;
    }
  }
  return false;
}
/*
function isLogin($key){
    global $timeout;
    if(!isset($_SESSION[$key])){
        return false;
    }else{
        //auto timeout (seconds)
        if ((time() - $_SESSION[$key]["time"]) > $timeout) {
            LogOut("TIMEOUT",'Logged out due to inactivity.('.((time() - $_SESSION[$key]["time"]))."sec over)");
            SessionLogout2($key);
            return false;
        }else{
            $_SESSION[$key]["time"] = time();
            return true;
        }
    }
}
*/
function getLoginUserData()
{
  /*$software = "";
  if(isset($_SERVER['SERVER_SOFTWARE'])){
    $software = $_SERVER['SERVER_SOFTWARE'];
  }*/
  $userAgent = "";
  if(isset($_SERVER['HTTP_USER_AGENT'])){
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
  }
  $remoteAddr = "";
  if(isset($_SERVER['REMOTE_ADDR'])){
    $remoteAddr = $_SERVER['REMOTE_ADDR'];
  }
  if($remoteAddr === ""){
    if(isset($_SERVER['HTTP_X_FORWARDED_FOR'])){
      $remoteAddr = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
  }
  return array($userAgent, $remoteAddr);
}
/**
 * Login account check
 * @return [bool] true=collect, false=invalid
 */
function isAccount($username, $password)
{
  global $obj, $superusername, $superuserpass;
  $rtn = false;
  $client = getLoginUserData();
  $userAgent = $client[0];
  $remoteAddr = $client[1];
  if ($username == $superusername) {
    if (password_verify($password, $superuserpass)) {
      LogOut("LOGIN", "[USER:********] Login Success");
      $rtn =  true;
    } else {
      LogOut("LOGIN", "[USER:********] Password is invalid");
    }
  } else {
    if ($username == $obj["user"]["username"]) {
      if (password_verify($password, $obj["user"]["password"])) {
        LogOut("LOGIN", "[USER:$username] Login Success");
        $rtn =  true;
      } else {
        LogOut("LOGIN", "[USER:$username] Password is invalid");
      }
    } else {
      LogOut("LOGIN", "[USER:$username] Username is invalid");
    }
  }
  Logout("LOGIN", "remoteAddr:" . $remoteAddr);
  Logout("LOGIN", "userAgent :" . $userAgent);
  return $rtn;
}

/**
 * Obtaining login privileges
 */
function GetAuthType()
{
  global $obj, $superusername,$typefilename;
  $session_name = $obj["mode"];
  if (file_exists($typefilename) && file_get_contents($typefilename) == 1) {
  }else{
    $session_name .= "_p";
  }
  if (isset($_SESSION[$session_name])) {
    if ($_SESSION[$session_name]["user"] == $superusername) {
      return "admin";
    }
  }
  return "user";
}


/**
 * Session logout process
 */
function SessionLogout()
{
  global $obj,$typefilename;
  /*
    if (isset($_COOKIE["PHPSESSID"])) {
        setcookie("PHPSESSID", '', time() - 1800, '/');
    }
    $_SESSION = array();
    session_destroy();
    */
  $client = getLoginUserData();
  $userAgent = $client[0];
  $remoteAddr = $client[1];
  $session_name = $obj["mode"];
  if (file_exists($typefilename) && file_get_contents($typefilename) == 1) {
  }else{
    $session_name .= "_p";
  }
  $user = $_SESSION[$session_name]["user"];
  if (GetAuthType() == "user") {
    LogOut("LOGOUT", "[USER:$user] Logout Sccess");
  } else {
    LogOut("LOGOUT", "[USER:********] Logout Sccess");
  }
  Logout("LOGOUT", "remoteAddr:" . $remoteAddr);
  Logout("LOGOUT", "userAgent :" . $userAgent);
  unset($_SESSION[$session_name]);
}

/**
 * submode setting and configuration file writing process
 */
function setSubMode($mode = "Enc")
{
  global $obj;
  $version = getVersion();
  $appversion = $version[0];
  $submode = substr($appversion, 0, 2);
  $obj["version"] = $appversion;
  if($submode == "ME"){
    $obj["submode"] = "ME";
    $obj["mode"] = "Enc";
    if(!isset($obj["Enc"]["start_id"])){
      $obj["Enc"]["start_id"] = 0;
    }
    if(!isset($obj["Enc"]["start_id2"])){
      $obj["Enc"]["start_id2"] = 0;
    }
  }else if($submode == "VH"){
    $obj["mode"] = "Enc";
    $obj["submode"] = "VH";
    $obj["VH"]["ch"] = getHCH();
    $obj["Enc"]["start_id_VH"] = $obj["Enc"]["start_id_VH"]?? 0;
    if(!array_key_exists("data_4ch",$obj["Enc"])){
      LogOut("ERROR","The key named data_4ch does not exist.");
      $obj["Enc"]["start_id_VH"] = 0;
      for($i = 1; $i <= 4; $i++){
        $ch_datas = array();
        for($j= 1; $j <= 4; $j++){
          $ch_data = $obj["Enc"]["default_data"]["P2P"];
          unset($ch_data["id"]);
          $new_ch_data = ["ch" => $j] + $ch_data;
          $ch_datas[] = $new_ch_data;
        }
        $obj["Enc"]["data_4ch"][] = array("id"=>$i,"channels"=>$ch_datas);
      }
      for($i = 11; $i <= 12; $i++){
        $data = $obj["Enc"]["default_data"]["RTSP"];
        $data["id"] = $i;
        $obj["Enc"]["data_4ch"][] = $data;
      }
      for($i = 21; $i <= 22; $i++){
        $data = $obj["Enc"]["default_data"]["SRT"];
        $data["id"] = $i;
        $obj["Enc"]["data_4ch"][] = $data;
      }
    }
  }else{
	  $obj["mode"] = $mode;
    if(!isset($obj[$mode]["start_id"])){
      $obj[$mode]["start_id"] = 0;
    }
    if ($mode == "Enc") {
      if ($submode == "GM") {
        $obj["submode"] = "GM";
        $obj["language"] = "jp";
        if (empty($obj["GM"]["start"])) {
          $obj["GM"]["start"] = false;
        }
        if (empty($obj["GM"]["ip_address"])) {
          $obj["GM"]["ip_address"] = "";
        }
        if (empty($obj["GM"]["fps"])) {
          $obj["GM"]["fps"] = 3;
        }
        if (empty($obj["GM"]["port"])) {
          $obj["GM"]["port"] = 6000;
        }
      } else {
        $obj["submode"] = "";
      }
    } else {
      $obj["submode"] = "";
    }
  }

  writeSettingData($obj);
  return $obj["submode"];
}

/**
 * submode acquisition from the configuration
 */
function getSubMode()
{
  global $obj;
  $submode = $obj["submode"];
  if ($submode == null || $submode === "") {
    $submode = $obj["mode"];
  }
  return $submode;
}
/**
 * only GM mode!
 */
function goTsEnc()
{
  global $obj, $command_path;
  //$obj = getSettingData();
  $result = array(false, 0, "設定値エラーのため開始できません");
  $fps = $obj["GM"]["fps"];
  $ip = $obj["GM"]["ip_address"];
  $port = $obj["GM"]["port"];
  if (empty($fps) || empty($ip) || empty($port)) {
    return $result;
  }
  $paramTxt = "--fps=" . $fps . " " . $ip . ":" . $port;
  $cmd_name = "TS-enc";
  $cmd = "BGD-run";
  $kind = "PE";
  $paramTxt = "--kind=" . $kind . " \"" . $command_path . $cmd_name . ".sh " . $paramTxt . "\"";
  //Do Enc
  $result = doCommand($cmd, $paramTxt);
  return $result;
}

/**
 * Whether the specified ID exists in the mode type 
 * @param [int] id
 * @return [bool] true=collect, false=invalid
 */
function isExistID($id)
{
  global $obj;
  LogOut("DEBUG", "obj[mode]:" . $obj["mode"]);
  if ($obj["mode"] == "Enc") {
    if ($id == "0" || $id == "1" || $id == "2" || $id == "3" || $id == "4" || $id == "11" || $id == "12" || $id == "21" || $id == "22") {
      return true;
    }
  } else if ($obj["mode"] == "Dec") {
    if ($id == "0" || $id == "1" || $id == "2" || $id == "3" || $id == "4" || $id == "21" || $id == "22") {
      return true;
    }
  }
  return false;
}

/**
 * Whether the string matches the specified type 
 * @param [string] type:symbol or number
 * @return [bool] true=collect, false=invalid
 */
function checkPatternMatch($type, $txt)
{
  if ($txt === "") return true;
  $pattern = "//";
  if ($type == "symbol") {
    $pattern = "/^[0-9A-Za-z]+$/";
  } else if ($type == "number") {
    $pattern = "/^[0-9]+$/";
  }
  return preg_match($pattern, $txt);
}

/**
 * Encoder or Decoder ID Data from ID for WEBAPI
 * @param [int] id
 */
function isSetID($id)
{
  global $obj;
  $mode = $obj["mode"];
  $tmp = $obj[$mode]["data"];
  $key = array_search($id, array_column($obj[$mode]["data"], 'id'));
  if($key === false){
    return false;
  }
  //to check that id is settinged
  $mydata =  $tmp[$key];
  if ($mode == "Enc") {
    if ($mydata["v_codec"] == "") {
      return false;
    }
  } else {
    if ($mydata["show_pattern"] == 1) {
      if ($mydata["layer"][0]["v_codec"] == "") {
        return false;
      }
    } else {
      $setFlg = false;
      foreach ($mydata["layer"] as $layer) {
        if ($layer["id"] == 0) continue;
        if ($layer["v_codec"] !== "") {
          $setFlg = true;
          break;
        }
      }
      if (!$setFlg) {
        return false;
      }
    }
  }
  return $mydata;
}

/**
 * Encoder or Decoder start to active for WEBAPI
 * @param [string] kind : PE,RS,SS,PDx,SCx
 * @param [string] cmd_name : shell name
 * @param [string] param :shell parameter
 */
function doEncDec($kind, $cmd_name, $param)
{
  global $command_path;
  $cmd = "BGD-run";
  $paramTxt = "--kind=" . $kind .  " \"" . $command_path . $cmd_name . ".sh " . $param . "\"";
  $rtn = doCommand($cmd, $paramTxt);
  if (!$rtn[0] && count($rtn) == 3) {
    array_splice($rtn, 1, 0, "");
  }
  return $rtn;
}
/**
 * Check if IP Address and Netmask, Default Gateway and Netmask are the same
 * @param [string] ipAddress
 * @param [string] gateway
 * @param [string] subnetMask
 */
function checkIPandDgw($ipAddress, $gateway, $subnetMask)
{
  $ip_binary = ip2long($ipAddress);
  $dgw_binary = ip2long($gateway);
  $snm_binary = ip2long($subnetMask);
  if (($ip_binary & $snm_binary) != ($dgw_binary & $snm_binary)) {
    return false;
  }
  return true;
}

/**
 * TNL-sts.sh
 * UDPTunneling Status Get
 */
function getTNLsts()
{
  global $obj;
  $tnludp = $obj["tnludp"] ?? "";
  $start = [0, 0, 0, 0];
  $active = [0, 0, 0, 0];
  if ($tnludp !== "") {
    if (is_array($tnludp["start"] ?? "")) {
      $start = $tnludp["start"];
    }
  }
  $result = doCommand("TNL-sts", "");
  $ch = 0;
  $runsts = [0, 0, 0, 0];
  $devsts = [0, 0, 0, 0];
  $devname = ["--", "--", "--", "--"];
  if ($result[0]) {
    $ch = (int)$result[1][1];
    if ($ch < 0 || $ch > 4) {
      $ch = 0;
    }
    for ($i = 0; $i < $ch && $i < 4; $i++) {
      $runsts[$i] = (int)$result[2][$i + 1];
      $devsts[$i] = (int)$result[3][$i + 1];
    }
    $devname_tmp = explode(",", implode(" ", array_slice((array)$result[4], 1)));
    for ($i = 0; $i < count($devname_tmp) && $i < 4; $i++) {
      $devname[$i] = $devname_tmp[$i];
    }
  }
  $result = array("ch" => $ch, "runsts" => $runsts, "devsts" => $devsts, "devname" => $devname, "start" => $start, "active" => $runsts);
  return $result;
}

/**
 * TNL-end.sh
 * UDPTunneling All Stop
 */
function tnl_allstop()
{
  $result = doCommand("TNL-end", "");
  return $result;
}

/**
 * TNL-log.sh
 * @param [string] com:get,clr
 * @param [int] ch
 */
function tnl_log($com, $ch = 1)
{
  $param = "--act=get";
  if ($com == "clr") {
    $param = "--act=clr";
  }
  if ($ch > 0 && $ch <= 4) {
    $param .= " --ch=" . $ch;
  }
  $result = doCommand("TNL-log", $param);
  if ($com == "get" && $result[0]) {
    array_splice($result, 0, 2);
    $logarray = array();
    foreach ($result as $log) {
      $logarray[] = implode(' ', (array)$log);
    }
    $result = array(true, $logarray);
    //$result = array(true, $result);
  }
  return $result;
}

/**
 * TNL-run.sh
 * @param [int] ch
 */
function tnl_run_ch($ch)
{
  global $obj;
  if (!array_key_exists('tnludp', $obj)) {
    $obj["tnludp"] = array("start" => [0, 0, 0, 0], "ch1" => [], "ch2" => [], "ch3" => [], "ch4" => []);
  } else if (!array_key_exists('ch' . $ch, $obj["tnludp"])) {
    $obj["tnludp"]["ch" . $ch] = [];
  }
  $mydata = $obj["tnludp"]["ch" . $ch];
  $param = "";
  $param .= " --ch=" . $ch;
  $iface = "";
  $speed = "";
  $data = "";
  $parity = "";
  $stop = "";
  $flow = "";
  $term = "CHAR:0D";
  $ip = "192.168.25.89";
  if($obj["mode"] == "Dec"){
    $ip = "192.168.25.90";
  }
  $port = "60000";
  if ($mydata != null) {
    if (array_key_exists('iface', $mydata) && $mydata["iface"] !== "") {
      $iface = $mydata["iface"];
    }
    if (array_key_exists('speed', $mydata) && $mydata["speed"] !== "") {
      $speed = $mydata["speed"];
    }
    if (array_key_exists('data', $mydata) && $mydata["data"] !== "") {
      $data = $mydata["data"];
    }
    if (array_key_exists('parity', $mydata) && $mydata["parity"] !== "") {
      $parity = $mydata["parity"];
    }
    if (array_key_exists('stop', $mydata) && $mydata["stop"] !== "") {
      $stop = $mydata["stop"];
    }
    if (array_key_exists('flow', $mydata) && $mydata["flow"] !== "") {
      $flow = $mydata["flow"];
    }
    if (array_key_exists('end', $mydata) && $mydata["end"] !== "") {
      $end = $mydata["end"];
    }
    if (array_key_exists('endtxt', $mydata) && $mydata["endtxt"] !== "") {
      $endtxt = $mydata["endtxt"];
    }
    if ($end == "code") {
      $term = "CHAR:" . $endtxt;
    } else {
      $term = "TIME:" . $endtxt;
    }
    if (array_key_exists('ip', $mydata) && $mydata["ip"] !== "") {
      $ip = $mydata["ip"];
    }
    if (array_key_exists('port', $mydata) && $mydata["port"] !== "") {
      $port = $mydata["port"];
    }
  }
  $result = tnl_run($ch, $iface, $speed, $data, $parity, $stop, $flow, $term, $ip, $port);
  return $result;
}

/**
 * TNL-run.sh
 * @param [int] ch
 * @param [string] iface
 * @param [string] data
 * @param [string] parity
 * @param [string] stop
 * @param [string] flow
 * @param [string] term
 * @param [string] ip
 * @param [string] port
 */
function tnl_run($ch, $iface, $speed, $data, $parity, $stop, $flow, $term, $ip, $port)
{
  $param = "--ch=" . $ch;
  if ($iface !== "") {
    $param .= " --iface=" . $iface;
  }
  if ($speed !== "") {
    $param .= " --speed=" . $speed;
  }
  if ($data !== "") {
    $param .= " --data=" . $data;
  }
  if ($parity !== "") {
    $param .= " --parity=" . $parity;
  }
  if ($stop !== "") {
    $param .= " --stop=" . $stop;
  }
  if ($flow !== "") {
    $param .= " --flow=" . $flow;
  }
  if ($term !== "") {
    $param .= " --term=" . $term;
  }
  $param .= " " . $ip;
  $param .= " " . $port;
  $result = doCommand("TNL-run", $param);
  return $result;
}
/**
 * Bandwidth Cancel
 */
function cancelBandwidth(){
  $result = doCommand("BAND-end","");
  return true;
}
/**
 * Bandwidth Sts
 */
function getBandwidth(){
  $result_sts = doCommand("BAND-sts","");
  if($result_sts[0]){
    $sts = (int)$result_sts[1][1];//0=STOP,1=RUNNING,2=DONE
    $result = array("rtn"=>true,"sts"=>$sts);
    if($sts == 2){//DONE
      $detail = [];
      foreach ($result_sts as $value) {
        if ($value === true|| $value[0] == "[STS]" || $value[0] == "-") {
          continue;
        }
        if($value[0] == "[INFO]"){
          array_shift($value);
          // 各要素からカンマを削除
          $cleanedArray = array_map(function($val) {
            return str_replace(",", "", $val);
          }, $value);
          $result["data"] = $cleanedArray;
          continue;
        }
        if (strpos($value[0], "[INFO]") === false) {
          $arrayTxt = array_filter($value, function($txt) {
            return trim($txt) !== '';
          });
          $detail[] = implode(" ", $arrayTxt);
        }
      }
      $result["detail"] = $detail;
    }
  }else{
    $result = array("rtn"=>false, "errnum"=>(int)$result_sts[1],"msg" => $result_sts[2]);
  }
  return $result;
}
/**
 * Bandwidth
 * @param [string] $ip = ipaddress 
 * @param [int] $port = port number
 * @param [int] $time = measure time
 * @param [int] $data = measure data
 * @param [int] $bandwidth = measure bandwidth
 * @return [array()] 
 */
function setBandwidth($ip = "", $port = "", $time = "", $data = "", $bandwidth = "")
{
  global $obj;
  //BAND-meas initialize
  cancelBandwidth();
  if ($obj["mode"] == "Enc") {
    $result = doCommand("BAND-meas", " --action=clt:" . $ip . ":" . $port . "," . $data . "," . $time . "," . $bandwidth);
  } else {
    $result = doCommand("BAND-meas", " --action=srv:" . $port);
  }
  return $result;
}

/**
 * PKT-cap
 * @param [string] $com 
 * @param [string] $filename
 * @return [array()] 
 */
function pktCapture($com, $filename = "")
{
  global $arrLang;
  switch ($com) {
    case "start":
      $result = doCommand("PKT-capstart", " --file=" . $filename);
      if ($result[0]) {
        $result = array(true, "msg" => $arrLang["message"]["start"]);
      } else {
        $result = array(false, "errnum"=>(int)$result[1],"msg" => $result[2]);
      }
      break;
    case "stop":
      $result = doCommand("PKT-capstop", "");
      if ($result[0]) {
        $result = array(true, "msg" => $arrLang["message"]["result_stop"]);
      } else {
        $result = array(false,"errnum"=>(int)$result[1], "msg" => $result[2]);
      }
      break;
    case "sts":
      $result = doCommand("PKT-capsts", ""); //0:stop,1:capturing
      break;
  }
  return $result;
}

/**
 * PKT-cap
 * @param [string] $com 
 * @param [string] $filename
 * @return [array()] 
 */
function getMoniListAll()
{
  global $arrLang;
  $result = doCommand("MONI-listall", "");
  if ($result[0]) {
    $data = [];
    foreach ($result as $value) {
      if ($value === true) continue;
      if (strpos($value, "--") !== false) {
        return array(false, "", $arrLang["message"]["monilistall_dec_error"]);
      } else if (trim($value) !== "") {
        $value = str_replace(' ', '-', $value);
        $data[] = $value;
      }
    }
    return array(true, $data);
  } else {
    return $result;
  }
}

/**
 * STM-chg
 * @param [string] $param
 * @return [array()] 設定結果配列
 */
function goSwitch($param)
{
  $result = doCommand("STM-chg", $param);
  return $result;
}

/**
 * NTP Status Check
 * @return $sts["status"]:status number,$sts["txt"]:status strings
 */
function getNtpStatus()
{
  global $arrLang;
  $param = "";
  $result = doCommand("NTP-sts", $param);
  $sts1 = 0;
  $sts2 = 1;
  if ($result[0]) {
    if (count((array)$result[1]) == 3) {
      $sts1 = $result[1][1];
      $sts2 = $result[1][2];
    }
  } else {
    $sts1 = 0;
    $sts2 = -1;
  }
  $sts = 3; //0:unexecuted 1:error 2:normal 3:stop
  $sts_txt = $arrLang["contents"]["network"]["st_stop"];
  if ($sts1 == 1) {
    if ($sts2 == 0) {
      $sts = 0;
      $sts_txt = $arrLang["contents"]["network"]["st_unexecuted"];
    } else if ($sts2 == 1) {
      $sts = 1;
      $sts_txt = $arrLang["contents"]["network"]["st_error"];
    } else if ($sts2 == 2) {
      $sts = 2;
      $sts_txt = $arrLang["contents"]["network"]["st_normal"];
    }
  } else {
    if ($sts2 < 0) {
      $sts = 3;
      $sts_txt = $arrLang["contents"]["network"]["st_timeout"];
    }
  }
  return array("status" => $sts, "txt" => $sts_txt);
}

/**
 * DDNS Status Check
 * @return $sts["status"]:status number,$sts["txt"]:status strings
 */
function getDDNSStatus()
{
  global $arrLang;
  $param = "";
  $result = doCommand("DDNS-sts", $param);
  $sts1 = 0;
  $sts2 = 1;
  if ($result[0]) {
    if (count((array)$result[1]) == 3) {
      $sts1 = $result[1][1];
      $sts2 = $result[1][2];
    }
  } else {
    $sts1 = 0;
    $sts2 = -1;
  }
  $sts = 3; //0:unexecuted 1:error 2:normal 3:stop
  $sts_txt = $arrLang["contents"]["network"]["st_stop"];
  if ($sts1 == 1) {
    if ($sts2 == 0) {
      $sts = 0;
      $sts_txt = $arrLang["contents"]["network"]["st_unexecuted"];
    } else if ($sts2 == 1) {
      $sts = 1;
      $sts_txt = $arrLang["contents"]["network"]["st_error"];
    } else if ($sts2 == 2) {
      $sts = 2;
      $sts_txt = $arrLang["contents"]["network"]["st_normal"];
    }
  } else {
    if ($sts2 < 0) {
      $sts = 3;
      $sts_txt = $arrLang["contents"]["network"]["st_timeout"];
    }
  }
  return array("status" => $sts, "txt" => $sts_txt);
}

/**
 * Domain check
 * @param [string] $input 
 * @return [bool] true:correct,false:not correct
 */
function validateIPorDomain($input)
{
  if (strlen($input) > 32 || strlen($input) == 0) {
    return false;
  }
  $domain_pattern = '/^([a-zA-Z0-9]+(-[a-zA-Z0-9]+)?\.)+[a-zA-Z]{2,}$/';
  if (validateIPv4($input)) {
    return true;
  } else if (preg_match($domain_pattern, $input)) {
    return true;
  } else {
    return false;
  }
}

/**
 * IPv4 check
 * @param [string] $ip 
 * @return [bool] true:IPv4,false:not IPv4
 */
function validateIPv4($ip)
{
  // IPv4の正規表現
  $ipv4_pattern = '/^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/';
  if (preg_match($ipv4_pattern, $ip)) {
    return true;
  } else {
    return false;
  }
}

/**
 * DDNS-run,DDNS-end
 * @param [string] $mode 
 * @return [array()] shell result
 */
function setDDNS($mode)
{
  global $obj;
  $param = "";
  $cmd = "DDNS-run";
  $type = $obj[$mode]["network"]["ddns"];
  switch ($type) {
    case 0:
      $cmd = "DDNS-end";
      break;
    case 1:
    case 2:
    case 3:
      $param = "--server=" . $type . " --login=" . $obj[$mode]["network"]["ddns_username"] . ":" . $obj[$mode]["network"]["ddns_password"];
      if ($type == 1) {
        $param .= " --domain=" . $obj[$mode]["network"]["ddns_address"];
      }
      $param .= " --interval=" . $obj[$mode]["network"]["ddns_cycle"];
      break;
  }
  $result = doCommand($cmd, $param);
  return $result;
}
function setDDNS2($ddns,$username="",$password="",$cycle=5,$address="")
{
  $param = "";
  $cmd = "DDNS-run";
  switch ($ddns) {
    case 0:
      $cmd = "DDNS-end";
      break;
    case 1:
    case 2:
    case 3:
      $param .= "--server=".$ddns." --login=" . $username . ":" . $password;
      if ($ddns == 1) {
        $param .= " --domain=" . $address;
      }
      $param .= " --interval=" . $cycle;
      break;
  }
  $result = doCommand($cmd, $param);
  return $result;
}

/**
 * SNMP-ctl
 * @param [string] $mode 
 * @return [array()] 設定結果配列
 */
function setSNMP($mode)
{
  global $obj;
  $param = "";
  if($obj[$mode]["network"]["snmp"]){
    $param .= "--ctl=on";
    if (array_key_exists("snmp_trap_item", $obj[$mode]["network"])) {
      $val = array_reduce($obj[$mode]["network"]["snmp_trap_item"], function ($carry, $item) {
        if ($item == 3) {
          $item = 4;
        }
        return $carry | $item;
      });
      if ($val == null) {
        $val = 0;
      }
      if ($val > 0) {
        $param .= " --sel=" . $val;
      } else {
        $param .= " --sel=0";
      }
    }
    if (array_key_exists("snmp_address", $obj[$mode]["network"])) {
      $param .= " " . $obj[$mode]["network"]["snmp_address"];
    }
  }else{
    $param .= "--ctl=off";
  }
  $cmd = "SNMP-ctl";
  $result = doCommand($cmd, $param);
  return $result;
}
function setSNMP2($snmp,$snmp_address,$snmp_trap_item){
  $param = "";
  if($snmp){
    $param .= "--ctl=on";
    $val = array_reduce($snmp_trap_item, function ($carry, $item) {
      if ($item == 3) {
        $item = 4;
      }
      return $carry | $item;
    });
    if ($val == null) {
      $val = 0;
    }
    if ($val > 0) {
      $param .= " --sel=" . $val;
    } else {
      $param .= " --sel=0";
    }
    $param .= " " . $snmp_address;
  } else {
    $param .= "--ctl=off";
  }
  $cmd = "SNMP-ctl";
  $result = doCommand($cmd, $param);
  return $result;
}


function setWebRTC($turnUrl, $stunUrl, $webserverPort, $serverPort)
{
    global $setting_folder1, $setting_folder2;

    $WEBRTC_DIR  = '/shell';
    $PARAMS_FILE = $WEBRTC_DIR . '/webrtc_parameters.conf';
    $CONF_NAME   = 'webrtc_parameters.conf';

    // ----------------------------------------------------------------
    // Step 1: Ensure /shell directory exists
    // ----------------------------------------------------------------
    if (!is_dir($WEBRTC_DIR)) {
        @mkdir($WEBRTC_DIR, 0777, true);
    }

    // ----------------------------------------------------------------
    // Step 2: Read existing file to preserve other parameters
    // ----------------------------------------------------------------
    $existingLines = [];
    $turnUpdated   = false;
    $stunUpdated   = false;
    $webPortUpdated = false;
    $serverPortUpdated = false;

    if (file_exists($PARAMS_FILE)) {
        $existingLines = @file($PARAMS_FILE, FILE_IGNORE_NEW_LINES);
    }

    // ----------------------------------------------------------------
    // Step 3: Build new content
    // ----------------------------------------------------------------
    $content = '';

    if (!empty($existingLines)) {
        foreach ($existingLines as $line) {
            $trimmedLine = trim($line);

            // Keep comments and empty lines as-is
            if (empty($trimmedLine) || $trimmedLine[0] === '#') {
                $content .= $line . "\n";
                continue;
            }

            if (strpos($trimmedLine, 'turn_url=') === 0) {
                $content .= "turn_url=" . $turnUrl . "\n";
                $turnUpdated = true;
            } elseif (strpos($trimmedLine, 'stun_url=') === 0) {
                $content .= "stun_url=" . $stunUrl . "\n";
                $stunUpdated = true;
            } elseif (strpos($trimmedLine, 'webserver_port=') === 0) {
                $content .= "webserver_port=" . $webserverPort . "\n";
                $webPortUpdated = true;
            } elseif (strpos($trimmedLine, 'server_port=') === 0) {
                $content .= "server_port=" . $serverPort . "\n";
                $serverPortUpdated = true;
            } else {
                // Keep other parameters unchanged
                $content .= $line . "\n";
            }
        }
    }

    // Append any parameters that were not already in the file
    if (!$turnUpdated)       $content .= "turn_url=" . $turnUrl . "\n";
    if (!$stunUpdated)       $content .= "stun_url=" . $stunUrl . "\n";
    if (!$webPortUpdated)    $content .= "webserver_port=" . $webserverPort . "\n";
    if (!$serverPortUpdated) $content .= "server_port=" . $serverPort . "\n";

    // ----------------------------------------------------------------
    // Step 4: Write to /shell/webrtc_parameters.conf
    // ----------------------------------------------------------------
    $writeResult = @file_put_contents($PARAMS_FILE, $content);

    if ($writeResult === false) {
        // Fallback: write via temp file + sudo cp
        $tempFile = '/tmp/webrtc_params_temp_' . time() . '.conf';
        @file_put_contents($tempFile, $content);
        @chmod($tempFile, 0666);
        @shell_exec("sudo cp " . escapeshellarg($tempFile) . " " . escapeshellarg($PARAMS_FILE) . " 2>&1");
        @shell_exec("sudo chmod 666 " . escapeshellarg($PARAMS_FILE));
        @unlink($tempFile);

        if (!file_exists($PARAMS_FILE)) {
            return array(false, "", "Failed to write WebRTC configuration to /shell/");
        }
    } else {
        @chmod($PARAMS_FILE, 0666);
    }

    // ----------------------------------------------------------------
    // Step 5: Copy to SD card setting_1 and setting_2
    //         (same redundancy pattern as SETTING-put.sh)
    // ----------------------------------------------------------------
    $copyFailed = false;

    foreach ([$setting_folder1, $setting_folder2] as $sdPath) {
        if (empty($sdPath)) {
            continue;
        }

        $destFile = rtrim($sdPath, '/') . '/' . $CONF_NAME;

        // Try direct copy first
        $copyResult = @copy($PARAMS_FILE, $destFile);

        if (!$copyResult) {
            // Fallback: sudo cp
            $output = shell_exec(
                "sudo cp " . escapeshellarg($PARAMS_FILE) . " " . escapeshellarg($destFile) . " 2>&1"
            );
            @shell_exec("sudo chmod 666 " . escapeshellarg($destFile));

            if (!file_exists($destFile)) {
                error_log("setWebRTC: Failed to copy to $destFile - $output");
                $copyFailed = true;
            }
        } else {
            @chmod($destFile, 0666);
        }
    }

    // sync to flush SD card writes (same as SETTING-put.sh)
    @shell_exec("sync");
    @shell_exec("sync");
    @shell_exec("sync");

    if ($copyFailed) {
        return array(false, "", "WebRTC config saved to /shell/ but failed to copy to SD card");
    }

    return array(true, "", "WebRTC configuration saved successfully");
}


function isValidSubnetMask($subnetMask)
{
  if (!filter_var($subnetMask, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
    return false;
  }
  if ($subnetMask === "0.0.0.0") {
    return false;
  }
  $subnetMaskParts = explode('.', $subnetMask);
  $subnetMaskBinary = '';
  foreach ($subnetMaskParts as $part) {
    $subnetMaskBinary .= str_pad(decbin($part), 8, '0', STR_PAD_LEFT);
  }
  if (strpos($subnetMaskBinary, '01') !== false) {
    return false;
  }
  $subnetMaskLength = strlen(rtrim($subnetMaskBinary, '0'));
  if ($subnetMaskLength < 0 || $subnetMaskLength > 32) {
    return false;
  }
  return true;
}

/**
 * IP-filter-sts
 * @return [array()] status結果配列
 */
function getIPfilterStatus()
{
  global $obj, $arrLang;
  $sts = array(false, false, false, false, false);
  foreach ($obj["ipfilter"]['data'] as $index => $item) {
    $sts[$index] = $item['use_flag'];
  }
  $count = count(array_filter($obj["ipfilter"]['data'], function ($item) {
    return $item['use_flag'] === true;
  }));
  if ($obj["ipfilter"]["use_flag"] != "on" || $count == 0) {
    $sts = array("use_flag"=>"off",false, false, false, false, false);
    return $sts;
  }
  $param = "";
  $result = doCommand("IPFILT-sts", $param);
  $index = 1;
  if ($result[0]) {
    if($result[1][1] == "off"){
      $sts["use_flag"] = "off";
      if($obj["ipfilter"]["use_flag"] == "on"){
        $obj["ipfilter"]["use_flag"] = "off";
        writeSettingData($obj);
      }
      return $sts;
    }else{
      for ($i = 0; $i < count($sts); $i++) {
        if (!$sts[$i]) {
          continue;
        }
        $v_ret = $result[$index][1];
        if ($v_ret == "----") {//IP Address
          $sts[$i] = array("sts" => 2, "txt" => $arrLang["contents"]["ipfilter"]["sts3"]);//設定完了
        } else {//Domain
          $sts_ret = $result[$index][2];
          if ($sts_ret == "----") {
            $sts[$i] = array("sts" => 1, "txt" => $arrLang["contents"]["ipfilter"]["sts2"]);//変換中
          } else if ($sts_ret == "xxxx") {
            $sts[$i] = array("sts" => 0, "txt" => $arrLang["contents"]["ipfilter"]["sts1"]);//domain不正
          } else {
            $sts[$i] = array("sts" => 2, "txt" => $arrLang["contents"]["ipfilter"]["sts3"], "ip" => $sts_ret);//設定完了
          }
        }
        $index++;
      }
    }
  }else{
    $sts["timeout"] = true;
  }
  $sts["use_flag"] = "on";
  return $sts;
}

function getSettingIp()
{
  global $obj, $arrLang;
  if ($obj[$obj["mode"]]["network"]["ip_auto_select"] == "static") {
    return $obj[$obj["mode"]]["network"]["my_ip"];
  } else {
    return $arrLang["contents"]["common"]["auto"];
  }
}
function initialize_tnludp($flg)
{
  global $obj;
  $obj["tnludp"] = array("start" => [0, 0, 0, 0]);
  for ($i = 1; $i < 5; $i++) {
    if (!array_key_exists("ch" . $i, $obj["tnludp"])) {
      $ch = [];
      $ch["iface"] = "RS232";
      $ch["end"] = "code";
      $ch["endtxt"] = "0D";
      $ch["speed"] = 9600;
      $ch["data"] = 8;
      $ch["parity"] = "none";
      $ch["stop"] = 1;
      $ch["flow"] = "none";
      $ch["ip"] = "";
      $ch["port"] = 60000+(($i-1)*1);
      $obj["tnludp"]["ch" . $i] = $ch;
    }
  }
  if ($flg) {
    writeSettingData($obj);
  }
}

function isHexInRange($hexString)
{
  // 16進数文字列が正しい形式であることを確認
  if (preg_match('/^[0-9A-Fa-f]{2}$/', $hexString)) {
    // 16進数文字列を10進数に変換して範囲内か確認
    $decimalValue = hexdec($hexString);
    return ($decimalValue >= 0x00 && $decimalValue <= 0xFF);
  } else {
    return false; // 正しい16進数文字列でない場合
  }
}

/**
 * CNG-sts.sh
 * @return [array()] 輻輳データ結果配列
 */
function getCngData(){
  $result = doCommand("CNG-sts", "");  
  $rtn["status"] = $result[0];
  $rtn["LEVEL"]=0;
  $rtn["BITRATE"] = array(0,0,0,0,0,0);
  $rtn["FPS"] = array(0,0,0,0,0,0);
  $rtn["MAXIDX"] = 0;
  $rtn["NOWIDX"] = 0;
  $rtn["STS"] = "";
  $rtn["V-BITRATE"] = 0;
  $rtn["CNGEVT"] = 0;
  $rtn["NOWDT"] = array(0,0,0,0);
  $rtn["SENSITIV"] = 1;
  $rtn["RTTDELTA"] = 0;
  if(!$result[0]){
    $rtn["errnum"] = (int)$result[1];
    $rtn["msg"] = $result[2];
    return $rtn;
  }
  foreach($result as $index=>$value){
    $result_int = array("LEVEL","MAXIDX","NOWIDX","V-BITRATE","CNGEVT","SENSITIV","RTTDELTA");
    $result_arr = array("BITRATE","FPS","NOWDT");
    if(is_array($value)){
      preg_match('/\[(.*?)\]/', $value[0], $matches);
      if(isset($matches[1])){
        $enclosedString = $matches[1];
        if (in_array($enclosedString, $result_int)) {
          if($enclosedString == "CNGEVT"){
            $rtn[$enclosedString] = $value[1];
          }else{
            $rtn[$enclosedString] = (int)$value[1];
          }
        }else if (in_array($enclosedString, $result_arr)) {
          $rtn[$enclosedString] = explode(",",$value[1]);
          for($i = 0; $i < count($rtn[$enclosedString]); $i++){
            $rtn[$enclosedString][$i] = (int)$rtn[$enclosedString][$i];
          }
        }else{
          $rtn[$enclosedString] = $value[1];
        }
      }
    }
  }
  return $rtn;
}

/**
 * STM-sts.sh
 * @return [array()] status結果配列
 */
function getStmsts(){
  $cmd = "STM-sts";
  $param = "";
  $result = doCommand($cmd, $param);
  $rtn = array("--","--","--","--");
  if($result[0]){
    for($i = 1; $i < count($result); $i++){
      $rtn[$i-1] = $result[$i][1];
    }
  }
  return $rtn;
}

/**
 * RTCP-sts.sh
 * @return [array()] status結果配列
 */
function getRTCPsts(){
  $cmd = "RTCP-sts";
  $param = "";
  $result = doCommand($cmd, $param);
  $rtn = array();
  if($result[0]){
    for($i = 1; $i < count($result); $i++){
      $rtn[] = $result[$i][1];
    }
  }
  return $rtn;
}

/**
 * LED-ctl.sh
 * @return [array()] status結果配列
 */
function setLed($disp=null){
  global $obj;
  $cmd = "LED-ctl";
  $param = "";
  if($disp === null){
    if(array_key_exists("ME",$obj) && array_key_exists("led",$obj["ME"])){
      $disp = $obj["ME"]["led"];
    }
    if($disp !== true && $disp !== false){
      $obj["ME"]["led"] = true;
      $disp = true;
    }
  }
  if(!$disp){
    $param .= "--act=off";
  }
  $result = doCommand($cmd, $param);
  return $result;
}

/**
 * HCH-read.sh
 * @return [array()] status結果配列
 */
function getHCH($disp=null){
  $cmd = "HCH-read";
  $param = "";
  $result = doCommand($cmd,$param);
  $ch = 1;
  if($result[0] && $result[1][1] == 4){
    $ch = 4;
  }
  return $ch;
}

/**
 * HCH-chg.sh
 * @return [array()] status結果配列
 */
function setHCH($ch){
  $cmd = "HCH-chg";
  $param = "--ch=".$ch;
  $result = doCommand($cmd,$param);
  return $result;
}

function isVH4(){
  global $obj;
  $isVH4 = false;
  if($obj["submode"] == "VH"){
    $ch = $obj["VH"]["ch"]?? 1;
    if($ch == 4){
      $isVH4 = true;
    }
  }
  return $isVH4;
}
function getIDdata($id,$ch_view=0){
  global $obj,$isVH4;
  if($isVH4){
    $tmp = $obj["Enc"]["data_4ch"];
    $no = array_column($tmp, 'id');
    $key = array_search($id, $no);
    if ($key === null || $key === false) {
      return false;
    }
    if($id <= 4){
      $mydata = $obj["Enc"]["data_4ch"][$key]["channels"][$ch_view-1];
      $mydata["id"] = (int)$id;
    }else{
      $mydata = $obj["Enc"]["data_4ch"][$key];
    }
  }else{
    $tmp = $obj[$obj["mode"]]["data"];
    $no = array_column($tmp, 'id');
    $key = array_search($id, $no);
    if ($key === null || $key === false) {
      return false;
    }
    $mydata =  $obj[$obj['mode']]["data"][$key];
  }
  return $mydata;
}

function checkHdmiIn($arrvalue){
  global $isVH4;
  $flg = true;
  if($isVH4){
    if($arrvalue[0] != "1920" || $arrvalue[1] != "1080"){
      $flg = false;
    }
    if($arrvalue[2] != "60" && $arrvalue[2] != "50" && $arrvalue[2] != "30" && $arrvalue[2] != "25"){
      $flg = false;
    }
  }else{
    if($arrvalue[0] != "3840" && $arrvalue[0] != "1920"){
      $flg = false;
    }
    if($arrvalue[0] == "3840" && $arrvalue[1] != "2160"){
      $flg = false;
    }
    if($arrvalue[0] == "1920" && $arrvalue[1] != "1080"){
      $flg = false;
    }
    if($arrvalue[0] == "3840"){
      if($arrvalue[2] != "25" && $arrvalue[2] != "30" && $arrvalue[2] != "50" && $arrvalue[2] != "60"){
        $flg = false;
      }
    }else{
      if($arrvalue[2] != "25" && $arrvalue[2] != "30" && $arrvalue[2] != "50" && $arrvalue[2] != "60" && $arrvalue[2] != "i50" && $arrvalue[2] != "i60"){
        $flg = false;
      }
    }
  }
  return $flg;
}
//整数か文字列型の整数かを判定
function isIntegerLike($value) {
  if (is_int($value)) {
      return true; // すでに整数型
  }
  if (is_string($value) && ctype_digit($value)) {
      return true; // 数字のみの文字列（例: "123"）
  }
  return false;
}
