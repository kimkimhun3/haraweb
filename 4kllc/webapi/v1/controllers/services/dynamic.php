<?php
require_once(dirname(__FILE__) . "/../../../../function/function.php");

class DynamicController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function get()
  {
    LogOut("INFO", "Dynamic Getting Start");
    $dmc = getsetDMCctl("");
    $rtn = array("result" => 0, "data" => $dmc);
    LogOut("INFO", "Dynamic Getting End");
    return $rtn;
  }

  public function post($seg1)
  {
    global $arrLang_en;
    LogOut("INFO", "[$seg1]Dynamic Setting Start");
    $post = $this->request_body;
    $param = "";
    if ($seg1 == "video") {
      $paramcheckrtn[] = $this->set_bitrate($post["bitrate"]?? "");
      $paramcheckrtn[] = $this->set_fps($post["fps"]?? "");
      $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
        return $value !== null;
      });
      if (count($paramcheckrtn) > 0) {
        throw new InvalidParamException(array_values($paramcheckrtn));
      }
      if (isset($post["bitrate"])) {
        $param .= "--bitrate=" . $post["bitrate"];
      }
      if (isset($post["fps"])) {
        $param .= " --fps=" . $post["fps"];
      }
    } else {
      $paramcheckrtn[] = $this->set_roi($post["roi"]?? "");
      $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
        return $value !== null;
      });
      if (count($paramcheckrtn) > 0) {
        throw new InvalidParamException(array_values($paramcheckrtn));
      }
      $param = "--roi=";
      if (count($post["roi"]) === 0) {
        $param = "roi=none";
      } else {
        foreach ($post["roi"] as $value) {
          if (substr($param, -1) == '=') {
            $param .= $value;
          } else {
            $param .= "," . $value;
          }
        }
      }
    }
    //P2P running check
    $dmc = getsetDMCctl("");
    $isP2PRun = $dmc["set"];
    if (!$isP2PRun) {
      throw new llcException(400, "Dynamic Control Error", $arrLang_en["message"]["p2p_notactive"]);
    }
    //Dynamic Conrtol
    $result = getsetDMCctl($param);
    if (!$result[0]) {
      throw new llcException($result[1], "Setting Error", $result[2]);
    }
    LogOut("INFO", "[$seg1]Dynamic Setting End");
    return $rtn = array("result" => 0);
  }

  private function isValueValid($value)
  {
    // 正規表現パターンを定義
    $pattern = '/^[0-8]:[1-3]$/';

    // 正規表現で値をチェック
    if (preg_match($pattern, $value)) {
      return true; // フォーマットが一致する場合
    } else {
      return false; // フォーマットが一致しない場合
    }
  }
  private function set_bitrate($bitrate){
    if (!numberCheck($bitrate, 40, 25000)) {
      return array("bitrate", "must be between 40 and 25000.");
    }
  }
  private function set_fps($fps){
    if (!numberCheck($fps, 2, 60)) {
      return array("fps", "must be between 2 and 60.");
    }
  }
  private function set_roi($roi){
    global $arrLang_en;
    if (!is_array($roi)) {
      return array("roi",  "Array required");
    }
    foreach ($roi as $value) {
      if (!$this->isValueValid($value)) {
        return array("roi",  $arrLang_en["validation"]["avit"]);
      }
    }
  }
}
