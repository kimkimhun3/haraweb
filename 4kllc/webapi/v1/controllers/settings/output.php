<?php
require_once(dirname(__FILE__) . "/../../model/output.php");

class OutputController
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
    LogOut("INFO", "Output Getting Start");
    $output =  new Output();
    $rtn = array("result" => 0, "data" => $output);
    LogOut("INFO", "Output Getting End");
    return $rtn;
  }

  public function put()
  {
    global $obj, $arrLang_en;
    LogOut("INFO", "Output Setting Start");
    $put = $this->request_body;
    if (empty($put) || !is_array($put)) {
      $put = array();
    }
    LogOut("INFO", "body:" . json_encode($put));
    $output = new Output();
    //Check the contents of the parameter
    $paramcheckrtn = array();
    $paramcheckrtn[] = $output->set_output_type($put["output_type"] ?? "");
    $paramcheckrtn[] = $output->set_volume($put["volume"] ?? "");
    $paramcheckrtn[] = $output->set_display($put["display"] ?? "");
    $paramcheckrtn[] = $output->set_backcolor($put["backcolor"] ?? "");
    $paramcheckrtn[] = $output->set_resize($put["resize"] ?? "");
    $paramcheckrtn[] = $output->set_max_display($put["max_display"] ?? "");
    $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
      return $value !== null;
    });
    if (count($paramcheckrtn) > 0) {
      throw new InvalidParamException(array_values($paramcheckrtn));
    }

    //Set a Data for object
    $rtn = setDevCtl($output->display,$output->backcolor);
    if (!$rtn[0]) {
      $errmsg = $rtn[2];
      if ($rtn[1] == "090") {
        $errmsg = "Display settings are not possible. If you want to change the settings, please reboot.";
      }
      throw new llcException((int)$rtn[1], "Output Setting Error", $errmsg);
    }
    $isRun = checkStatus("");
    if ($isRun) {
      throw new llcException(400, "Setting Error", $arrLang_en["message"]["dec_error"]);
    }
    $obj = getSettingData();
    $obj["Dec"]["output_id"] = $output->output_type;
    $obj["Dec"]["audio_volume"] = $output->volume;
    $obj["Dec"]["display_setup"] = $output->display;
    $obj["Dec"]["backcolor"] = $output->backcolor;
    $obj["Dec"]["resize"] = $output->resize;
    $obj["Dec"]["max_display"] = $output->max_display;
    writeSettingData($obj);
    $rtn = array("result" => 0);
    LogOut("INFO", "Output Setting End");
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
