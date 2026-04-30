<?php
require_once(dirname(__FILE__) . "/../../model/input.php");
require_once(dirname(__FILE__) . "/../../../../function/encdeccommand.php");

class InputController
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
    LogOut("INFO", "Input Getting Start");
    $input =  new Input();
    $rtn = array("result" => 0, "data" => $input);
    LogOut("INFO", "Input Getting End");
    return $rtn;
  }

  public function put()
  {
    global $obj, $arrLang_en;
    LogOut("INFO", "Input Setting Start");
    $put = $this->request_body;
    if (empty($put) || !is_array($put)) {
      $put = array();
    }
    LogOut("INFO", "body:" . json_encode($put));
    $input = new input();
    $moniSts = getDevCtl()["status"];
    if (!$moniSts) {
      throw new llcException(400, "Hdmi-in Fail", $arrLang_en["message"]["resolution_notfound"]);
    }
    //Check the contents of the parameter
    $paramcheckrtn = array();
    $paramcheckrtn[] = $input->set_input_type($put["input_type"] ?? "");
    $paramcheckrtn[] = $input->set_volume($put["volume"] ?? "");
    $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
      return $value !== null;
    });
    if (count($paramcheckrtn) > 0) {
      throw new InvalidParamException(array_values($paramcheckrtn));
    }
    if ($input->input_type == "usb") {
      $usb_status = getUsbAudio("in");
      if (!$usb_status) {
        throw new llcException(400, "Unconnected USB driver", $arrLang_en["message"]["ng_device"]);
      }
    }
    $isRun = checkStatus("");
    if ($isRun) {
      throw new llcException(400, "Setting Error", $arrLang_en["message"]["enc_error"]);
    }

    $obj["Enc"]["input_id"] = $input->input_type;
    $obj["Enc"]["audio_volume"] = $input->volume;
    writeSettingData($obj);
    $rtn = ["result" => 0];
    LogOut("INFO", "Input Setting End");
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
