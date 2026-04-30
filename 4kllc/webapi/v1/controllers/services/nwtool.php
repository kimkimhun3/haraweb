<?php 
require_once(dirname(__FILE__) . "/../../model/nwtool.php");
require_once(dirname(__FILE__) . "/../../../../function/function.php");
class NwtoolController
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
    LogOut("INFO", "Nwtool Getting Ping Status Data Start");
    $nwtool = new Nwtool();
    $sts = $nwtool->set_status();
    LogOut("INFO", "Nwtool Getting Ping Status Data End");
    return array("result" => 0, "data" => array("status"=>$sts));
  }

  public function postPacket($type){
    return $this->post("packet",$type);
  }
  public function postPing(){
    return $this->post("ping");
  }
  public function post($type,$seg1=null): array
  {
    global $obj;
    $put = $this->request_body;
    $nwtool = new Nwtool();
    $rtn = array("result"=>0);
    LogOut("INFO", "[$type]Nwtool Getting Data Start");
    switch ($type) {
      /*
      case "bandwidth":
        if($seg1 == "cancel"){
          $result = cancelBandwidth();
        }else{
          $paramcheckrtn[] = $nwtool->set_port($put["port"] ?? "");
          if ($obj["mode"] == "Enc") {
            $paramcheckrtn[] = $nwtool->set_address($put["address"] ?? "");
            $paramcheckrtn[] = $nwtool->set_size($put["size"] ?? "");
            $paramcheckrtn[] = $nwtool->set_bandwidth($put["bandwidth"] ?? "");
          }
          $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
            return $value !== null;
          });
          if (count($paramcheckrtn) > 0) {
            throw new InvalidParamException(array_values($paramcheckrtn));
          }
          if ($obj["mode"] == "Enc") {
            $result = setBandwidth($put['address'], $put['port'], 0, $put['size'], $put['bandwidth']);
          } else {
            $result = setBandwidth("", $put['port']);
          }
          if($result[0] || (!$result[0] && $result[1] == 262)){
            do {
              $result = getBandwidth(); // 関数を呼び出す
              if ($result["rtn"]) {
                if ($result["sts"] == 2) {
                  // 結果が2の場合にレスポンスを設定
                  $rtn["data"]["ave"] = (int)$result["data"][0];
                  $rtn["data"]["jitter"] = $result["data"][1];
                  $rtn["data"]["lost"] = $result["data"][2];
                  break; // ループ終了
                }
              } else {
                $rtn["result"] = (int)$result["errnum"];
                $rtn["type"] = "Setting Error";
                $rtn["title"] = $result["msg"];
                break; // rtnがfalseの場合はループ終了
              }
              usleep(3000000); // 短い待機時間を挿入3秒（調整可能）
            } while ($result["sts"] == 1);
          }else{
            $rtn["result"] = (int)$result["errnum"];
            $rtn["type"] = "Setting Error";
            $rtn["title"] = $result["msg"];
          }
        }
        break;*/
      case "ping":
        $paramcheckrtn[] = $nwtool->set_address($put["address"] ?? "");
        $paramcheckrtn[] = $nwtool->set_packetsize($put["size"] ?? "");
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        $result = setJitter($put['address'], 5, $put['size']);
        if($result[0]){
          $rtn["data"]["lost"] = $result["data"][0];
          $rtn["data"]["min"] = $result["data"][1];
          $rtn["data"]["ave"] = $result["data"][2];
          $rtn["data"]["max"] = $result["data"][3];
        }else{
          $rtn["result"] = $result["errnum"];
          $rtn["type"] = "Setting Error";
          $rtn["title"] = $result["msg"];
        }
        break;
      case "packet":
        $filename = "";
        if($seg1 === "start"){
          $paramcheckrtn[] = $nwtool->set_filename($put["filename"] ?? "");
          $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
            return $value !== null;
          });
          if (count($paramcheckrtn) > 0) {
            throw new InvalidParamException(array_values($paramcheckrtn));
          }
          $filename = $put["filename"];
        }
        $result = $nwtool->set_capture($seg1,$filename);
        if(!$result[0]){
          $rtn["result"] = (int)$result["errnum"];
          $rtn["type"] = "Setting Error";
          $rtn["title"] = $result["msg"];
        }
        break;
      default:
        throw new Exception("", 404);
        break;
    }
    LogOut("INFO", "[$type]Nwtool Getting Data End");
    return $rtn;
  }
}