<?php
require_once(dirname(__FILE__) . "/../../model/datetime.php");
require_once(dirname(__FILE__) . "/../../../config/paramlist.php");
class DatetimeController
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
    LogOut("INFO", "Datetime Getting Start");
    $time = new Time();
    $rtn = array("result" => 0, "data" => $time);
    LogOut("INFO", "Datetime Getting End");
    return $rtn;
  }

  public function put()
  {
    global $time_zone, $obj;
    LogOut("INFO", "DateTime Setting Start");

    $put = $this->request_body;
    if (empty($put) || !is_array($put)) {
      $put = array();
    }
    LogOut("INFO", "body:" . json_encode($put));
    $time = new Time();
    $paramcheckrtn = array();
    $paramcheckrtn[] = $time->set_time_zone($put["time_zone"] ?? "");
    $paramcheckrtn[] = $time->set_current_time($put["current_time"] ?? "");
    $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
      return $value !== null;
    });
    if (count($paramcheckrtn) > 0) {
      throw new InvalidParamException(array_values($paramcheckrtn));
    }
    ///////update network/////////////////////
    $obj = getSettingData();
    $obj["time"]["time_zone"] = $put["time_zone"];
    writeSettingData($obj);
    $result = setRTCctl($time->current_time, $time->time_zone);
    if (!$result[0]) {
      throw new llcException((int)$result[1], "Setting Error", $result[2]);
    }
    $rtn = array("result" => 0);
    LogOut("INFO", "DateTime Setting End");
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
