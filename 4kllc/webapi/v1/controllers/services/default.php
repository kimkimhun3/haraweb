<?php
require_once(dirname(__FILE__) . "/../../../config/settingdata.php");
class DefaultController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function post()
  {
    //Log Write
    LogOut("INFO", "Default Setting Start");
    $rtn = ["result" => 0];
    //ファイル置換処理実行
    $result = setDefSetting();
    if ($result[0]) {
      $result = setRestart();
    } else {
      throw new llcException($result[1], "Setting Error", $result[2]);
    }
    LogOut("INFO", "Default Setting End");
    if (isset($rtn)) {
      return $rtn;
    }
  }
}
