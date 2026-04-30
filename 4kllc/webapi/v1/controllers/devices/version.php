<?php
require_once(dirname(__FILE__) . "/../../../config/settingdata.php");

class VersionController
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
    LogOut("INFO", "Version Getting Data Start");
    $version = getVersion();
    $data = array(
      "soft" => $version[0],
      "hard" => $version[3] . "-" . $version[2],
    );
    $rtn = array("result" => 0, "data" => $data);
    LogOut("INFO", "Version Getting Data End");
    return $rtn;
  }
}
