<?php
require_once(dirname(__FILE__) . "/../../model/ipfilter.php");
require_once(dirname(__FILE__) . "/../../../config/paramlist.php");
require_once(dirname(__FILE__) . "/../../../../function/encdeccommand.php");

class IpfilterController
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
    LogOut("INFO", "Ipfilter Getting Data Start");
    $ipfilter = new Ipfilter(true);
    $array_ipfilter = (array)$ipfilter;
    if (!$ipfilter->use_flag) {
      array_pop($array_ipfilter);
    }
    $rtn = array("result" => 0, "data" => $array_ipfilter);
    LogOut("INFO", "Ipfilter Getting Data End");
    return $rtn;
  }

  public function put()
  {
    global $obj, $arrLang_en;
    $put = $this->request_body;
    LogOut("INFO", "Ipfilter Setting Start");
    if (empty($put) || !is_array($put)) {
      $put = array();
    }
    LogOut("INFO", "body:" . json_encode($put));
    $ipfilter = new Ipfilter();
    $paramcheckrtn[] = $ipfilter->set_use_flag($put["use_flag"] ?? "");
    $paramcheckrtn[] = $ipfilter->set_address_list($put["address_list"] ?? array());
    $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
      return $value !== null;
    });
    if (count($paramcheckrtn) > 0) {
      throw new InvalidParamException(array_values($paramcheckrtn));
    }
    //EncDec,udptunneling,snmp Status check
    $tnlsts = getTNLsts();
    $snmp_sts = $obj[$obj["mode"]]["network"]["snmp"]?? false;
    if(checkStatus("") || in_array(1, $tnlsts["runsts"]) || $snmp_sts){
      $txt = "udp_snmp_run_error_".strtolower($obj["mode"]);
      throw new llcException(400,"Setting Error",$arrLang_en["message"][$txt]);
    }
    //setting data modify
    $use_flag = "off";
    if ($ipfilter->use_flag) {
      $use_flag = "on";
    }
    $data = [];
    for ($i = 0; $i < 5; $i++) {
      $tmp = array("use_flag" => false, "ipaddress" => "");
      $data[] = $tmp;
    }
    if ($ipfilter->use_flag) {
      $num = 0;
      foreach ($ipfilter->address_list as $ip) {
        $data[$num]["use_flag"] = true;
        $data[$num]["ipaddress"] = $ip;
        $num++;
      }
    }

    $rtn = ["result" => 0];
    ///////update network/////////////////////
    $obj = getSettingData();
    $obj["ipfilter"]["use_flag"] = $use_flag;
    $obj["ipfilter"]["data"] = $data;
    writeSettingData($obj);

    $result = setIpfilter();
    if (!$result[0]) {
      throw new llcException($result[1], "Setting Error", $result[2]);
    } else {
      $rtn = array("result" => 0);
    }

    LogOut("INFO", "Ipfilter Setting End");
    if (isset($rtn)) {
      return $rtn;
    }
  }

  public function options(): array
  {
    header("Access-Control-Allow-Methods: OPTIONS,GET,PUT");
    header("Access-Control-Allow-Headers: Content-Type");
    return [];
  }

  private function is_set($value): bool
  {
    return !(is_null($value) || $value === "");
  }
}

function ex_explode($word_array, $str)
{
  $return = array();

  //文字列を配列に入れる
  $array = array($str);

  //分割文字ごとにforeach
  foreach ($word_array as $value1) {

    //文字列の配列を分割
    foreach ($array as $key => $value2) {
      $return = array_merge($return, explode($value1, $value2));

      //配列の最後になったら初期化
      if (count($array) - 1 === $key) {
        $array = $return;
        $return = array();
      }
    }
  }
  return $array;
}
