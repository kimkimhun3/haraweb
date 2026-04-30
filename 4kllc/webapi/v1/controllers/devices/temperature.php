<?php
require_once(dirname(__FILE__) . "/../../../config/settingdata.php");

class TemperatureController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function get(): array
  {
    LogOut("INFO", "Temperature Getting Data Start");
    $temp = getTemperature();
    $rtn = array("result" => 0, "data" => array("temperature" => $temp));
    LogOut("INFO", "Temperature Getting Data End");
    return $rtn;
  }
}
