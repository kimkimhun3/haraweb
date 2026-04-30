<?php
require_once(dirname(__FILE__) . "/../../function/function.php");
$json = file_get_contents($language_filepath . "en.json"); //指定したファイルの要素をすべて取得する
$json = mb_convert_encoding($json, 'UTF8', 'ASCII,JIS,UTF-8,EUC-JP,SJIS-win');
$arrLang_en = json_decode($json, true);
$tokenFile  = "/usr/share/apache2/default-site/token_list.txt";
$rockfilename = "/usr/share/apache2/default-site/request.lock";
if (file_exists("C:/xampp/htdocs/debug.txt")) { //debug
  $tokenFile  = $webdirectrypath . "/token_list.txt";
}
$maxTokens = 3; // 最大許可するトークン数
$tokenLifetime = 3600; // トークン有効期限（秒）1hour
//$tokenLifetime = 60; // トークン有効期限（秒）1min
//$lockFilePath = __DIR__ . "/webapi/request.lock";
define('JWT_ISSUER', 'http://localhost/webapi');
define('JWT_EXPIRES', $tokenLifetime); 
define('JWT_ALG', 'RS256');

function readSettingData($key, $value = "")
{
  global $setting_filepath;
  $obj = getSettingData($setting_filepath);
  $result = false;
  if ($obj !== false) {
    switch ($key) {
      case "network":
        $result = $obj[$obj["mode"]]["network"];
        break;
      case "enc":
        $result = $obj["Enc"];
        break;
      case "dec":
        $result = $obj["Dec"];
        break;
      case "id":
        $keyIndex = array_search($value, array_column($obj[$obj["mode"]]["data"], 'id'));
        if ($keyIndex !== false) {
          $result = $obj[$obj["mode"]]["data"][$keyIndex];
        }
        break;
      case "default_data":
        if ($obj["mode"] == "Enc" && ($value == "P2P" || $value == "RTSP" || $value == "SRT")) {
          $result = $obj[$obj["mode"]]["default_data"][$value];
        }
        if ($obj["mode"] == "Dec" && ($value == "P2P" || $value == "SRT")) {
          $result = $obj[$obj["mode"]]["default_data"][$value];
        }
        break;
      case "ipfilter":
      case "time":
      case "user":
      case "debug":
      case "language":
      case "tnludp":
        $result = $obj[$key];
        break;
      default:
        break;
    }
  }
  return $result;
}

function customErrorHandler($errno, $errstr, $errfile, $errline){
  ini_set('display_errors', 'Off');
  if (error_reporting() === 0) {
    return;
  }
  $response_code = 500;
  header("Content-Type: application/json; charset=utf-8", true, $response_code);
  throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
}