<?php
require_once(dirname(__FILE__) . "/../../../config/settingdata.php");

class UsbmemController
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
    LogOut("INFO", "Usbmem Status Start");
    $usb_cap = getUsbcap(false);
    $rtn = array("result" => 0, "data" => array("storage_percent" => $usb_cap));  
    LogOut("INFO", "Usbmem Status End");
    return $rtn;
  }
  public function post():array
  {
    //Log Write
    LogOut("INFO", "Usbmem Retreival Start");
    $rtn = ["result" => 0];
    $result = setUSBrem();
    if (!$result[0]) {
      $rtn = array(
        "result" => (int)$result[1],
        "type" => "Setting Error",
        "title" => $result[2]
      );
    }
    //Log Write
    LogOut("INFO", "Usbmem Retreival End");
    return $rtn;
  }
}
