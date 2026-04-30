<?php

class LedController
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
    global $obj;
    if($obj["submode"] !== "ME"){
      throw new Exception("", 403);
    }
    LogOut("INFO", "LED Getting Data Start");
    if(!isset($obj["ME"])){
      $obj["ME"]["led"] = true;
    }    
    $rtn = array("result" => 0, "data" => array("status" => $obj["ME"]["led"]));
    LogOut("INFO", "LED Getting Data End");
    return $rtn;
  }

  public function postLed($type = "on"){
    return $this->post($type);
  }
  public function post($type): array
  {
    global $obj;
    if($obj["submode"] !== "ME"){
      throw new Exception("", 403);
    }
    LogOut("INFO", "LED Setting Data Start");
    $rtn = array("result" => 0);
    $type = ($type == 'on') ? true : false;
    $result = setLed($type);
    if(!$result[0]){
      $rtn["type"] = "Setting Error";
      $rtn["title"] = $result[2];
    }else{
      $obj["ME"]["led"] = $type;
      writeSettingData($obj);
    }
    LogOut("INFO", "LED Setting Data End");
    return $rtn;
  }
}
