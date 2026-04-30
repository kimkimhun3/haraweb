<?php

class StatisticsController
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
    LogOut("INFO", "Statistics Getting Start");
    $rtn = $this->getStatistics();
    LogOut("INFO", "Statistics Getting End");
    return $rtn;
  }
  public function postClear(){
    return $this->post("clear");
  }
  public function post($type): array
  {
    global $arrLang_en,$obj;
    LogOut("INFO", "Statistics $type Start");
    $rtn = array("result" => 0);
    switch($type){
      case "clear":
        //実行状態確認
        $kind = "PE";
        if($obj["mode"] == "Dec"){
          $kind = "PD";
        }
        $status = getTypeStatus($kind);
        if (!(in_array("RN", $status) || in_array("EC", $status))) {
          throw new llcException(400,"Setting Error",$arrLang_en["message"]["p2p_not_active"]);
        }
        $result = clearStatistics();
        if(!$result[0]){
          $rtn["type"] = "Setting Error";
          $rtn["title"] = $result[2];
        }
        break;
    }
    LogOut("INFO", "Statistics $type End");
    return $rtn;
  }
  public function options(): array
  {
    header("Access-Control-Allow-Methods: OPTIONS,PUT");
    header("Access-Control-Allow-Headers: Content-Type");
    return [];
  }

  private function getStatistics()
  {
    $statistics = [];
    $result = doCommand("STS-read", "");
    if ($result[0]) {
      if (count($result) > 1) {
        array_shift($result);
        $result = array_values($result);
        foreach ($result as $index => $value) {
          $rtn = [];
          if (!is_array($value)) continue;
          $kind = strtolower($value[1]);
          $view = 1;
          if (preg_match('/STS_(\d+)/', $value[0], $matches)) {
            $view = $matches[1];
          } else {
            continue;
          }
          if (count($value) < 5) {
            continue;
          }
          $rtn["kind"] = $kind;
          $rtn["view"] = (int)$view;
          $dataArray = explode(',', $value[4]);
          if ($kind == "p2p-v-send" || $kind == "p2p-a-send") {
            if (count($dataArray) < 2) {
              continue;
            }
            $rtn["a"] = $dataArray[0];
            $rtn["b"] = $dataArray[1];
          } else if ($kind == "rtsp-v-send" || $kind == "rtsp-a-send") {
            if (count($dataArray) < 2) {
              continue;
            }
            $rtn["c"] = $dataArray[0];
            $rtn["b"] = $dataArray[1];
          } else if ($kind == "srt-ts-send") {
            if (count($dataArray) < 3) {
              continue;
            }
            $rtn["c"] = $dataArray[0];
            $rtn["b"] = $dataArray[1];
            $rtn["d"] = $dataArray[2];
          } else if ($kind == "p2p-v-recv" || $kind == "p2p-a-recv") {
            if (count($dataArray) < 4) {
              continue;
            }
            $rtn["e"] = $dataArray[0];
            $rtn["f"] = $dataArray[1];
            $rtn["g"] = $dataArray[2];
            $rtn["h"] = $dataArray[3];
            $rtn["i"] = $dataArray[4];
            $rtn["j"] = $dataArray[5];
          } else if ($kind == "srt-ts-recv") {
            if (count($dataArray) < 5) {
              continue;
            }
            $rtn["e"] = $dataArray[0];
            $rtn["f"] = $dataArray[1];
            $rtn["g"] = $dataArray[2];
            $rtn["h"] = $dataArray[3];
            $rtn["d"] = $dataArray[4];
          }
          $statistics[] = $rtn;
        }
      }
    }
    return array("result" => 0, "data" => $statistics);
  }
}
