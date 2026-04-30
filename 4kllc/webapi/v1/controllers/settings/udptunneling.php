<?php
require_once(dirname(__FILE__) . "/../../model/udptunneling.php");

class UdptunnelingController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function getCh($ch = null){
    if($ch != null){
      $ch = (int)$ch;
    }
    return $this->get("ch",$ch);
  }
  public function getLog($ch = 1){
    return $this->get("log",$ch);
  }
  public function getStatus(){
    return $this->get("status");
  }
  public function get($seg1, $seg2 = null): array
  {
    LogOut("INFO", "[$seg1]Udptunneling Getting Start");
    $tnlsts = getTNLsts();
    if ($seg1 == "ch") {
      $num = $tnlsts["ch"];
      $start = 1;
      $end = $tnlsts["ch"];
      if($seg2 != null){//ch specification
        if((int)$seg2 > $tnlsts["ch"]){
          throw new llcException(400,"Udptunneling Error","[ch".$seg2."] exceeds the number of configurable channels(".$num.")");
        }
        $start = (int)$seg2;
        $end = (int)$seg2;
      }
      for ($i = $start; $i <= $end; $i++) {
        $udptunneling =  new Udptunneling($i);
        $result[] = $udptunneling;
      }
      $rtn = array("result" => 0, "data" => $result);
    }else if($seg1 === "log"){
      if ($seg2 == null) {
        $ch = 1;
      } else {
        $ch = (int)$seg2;
      }
      $tnlsts = getTNLsts();
      if($ch > $tnlsts["ch"]){
        throw new llcException(400,"Udptunneling Error","[ch".$ch."] exceeds the number of configurable channels(".$tnlsts["ch"].")");
      }
      $result = tnl_log("get", $ch);
      if ($result[0]) {
        array_shift($result);
        $resultArray = $result;
        /*
        $resultArray = array();
        foreach ($result as $childArray) {
          foreach($childArray as $child){
            $resultArray[] = implode(' ', (array)$child);
          }
        }*/
      } else {
        throw new llcException((int)$result[1], "Udptunneling Log Get Error", $result[2]);
      }
      $rtn = array("result" => 0, "data" => $resultArray[0]);
    }else if($seg1 === "status"){
      $tnlsts = getTNLsts();
      if ($tnlsts["ch"] < 4) {
        for ($h = $tnlsts["ch"]; $h < 4; $h++) {
          unset($tnlsts["runsts"][$h]);
          unset($tnlsts["devsts"][$h]);
          unset($tnlsts["devname"][$h]);
          unset($tnlsts["start"][$h]);
          unset($tnlsts["active"][$h]);
        }
      }
      $tnlsts["startch"] = $tnlsts["start"];
      $tnlsts["activech"] = $tnlsts["active"];
      unset($tnlsts["start"], $tnlsts["active"],$tnlsts["activech"]);
      $result = $tnlsts;
      $rtn = array("result" => 0, "data" => $result);
    } else {
      throw new Exception("", 404);
    }
    LogOut("INFO", "[$seg1]Udptunneling Getting End");
    return $rtn;
  }

  public function postLogClr($ch = 1){
    return $this->post("logclr",$ch);
  }
  public function postActive(){
    return $this->post("active");
  }
  public function postAllStop(){
    return $this->post("allstop");
  }
  public function post($seg1, $seg2 = 1)
  {
    LogOut("INFO", "Udptunneling " . $seg1 . " Start");
    switch ($seg1) {
      case "active":
        $post = $this->request_body;
        $tnlsts = getTNLsts();
        $udptunneling = new Udptunneling(0);
        $paramcheckrtn[] = null;
        $paramcheckrtn[] = $udptunneling->set_startactivech($post["ch"] ?? "", $tnlsts["ch"]);
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        for($i = $tnlsts["ch"]; $i < 4; $i++){
          $post["ch"][$i] = 0;
        }
        $activech = $post["ch"];
        $result_stop = tnl_allstop();
        foreach ($activech as $key => $value) {
          if ($value === 1) {
            $result = tnl_run_ch($key + 1);
            if (!$result[0]) {
              throw new llcException($result[1], "UdpTunneling Error", $result[2]);
            }
          }
        }
        $rtn = ["result" => 0];
        break;
      case "allstop":
        $result = tnl_allstop();
        if (!$result[0]) {
          throw new llcException($result[1], "UdpTunneling All Stop Error", $result[2]);
        }
        $rtn = ["result" => 0];
        break;
      case "logclr":
        $type = "clr";
        $result = tnl_log($type, $seg2);
        if (!$result[0]) {
          throw new llcException($result[1], "UdpTunneling Log Clear Error", $result[2]);
        }
        $rtn = ["result" => 0];
        break;
    }
    if (isset($rtn)) {
      return $rtn;
    }
    LogOut("INFO", "Udptunneling " . $seg1 . " End");
  }

  public function putCh($ch){
    return $this->put("ch",(int)$ch);
  }
  public function putStartCh(){
    return $this->put("startch");
  }
  public function put($seg1,$seg2=null)
  {
    global $obj;
    LogOut("INFO", "Udptunneling $seg1 Setting Start");
    $put = $this->request_body;
    LogOut("INFO", "body:" . json_encode($put));
    switch ($seg1) {
      case "startch":
        $tnlsts = getTNLsts();
        $udptunneling = new Udptunneling(0);
        $paramcheckrtn[] = null;
        $paramcheckrtn[] = $udptunneling->set_startactivech($put["ch"] ?? "", $tnlsts["ch"]);
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        for($i = $tnlsts["ch"]; $i < 4; $i++){
          $put["ch"][$i] = 0;
        }
        $obj["tnludp"]["start"] = $put["ch"];
        writeSettingData($obj);
        $rtn = ["result" => 0];
        break;
      case "ch":    
        $udptunneling = new Udptunneling(0);
        $paramcheckrtn[] = null;
        $paramcheckrtn[] = $udptunneling->set_iface($put["iface"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_end($put["end"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_endtxt($put["endtxt"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_speed($put["speed"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_data($put["data"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_parity($put["parity"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_stop($put["stop"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_flow($put["flow"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_address($put["address"] ?? "");
        $paramcheckrtn[] = $udptunneling->set_port($put["port"] ?? "");
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        $tnlsts = getTNLsts();
        if($tnlsts["ch"] < $seg2){
          throw new llcException(400,"Udptunneling Error","[ch{$seg2}] exceeds the number of configurable channels({$tnlsts["ch"]})");
        }
        unset($udptunneling->ch);
        $obj["tnludp"]["ch" . $seg2] = (array)$udptunneling;
        $obj["tnludp"]["ch" . $seg2]["ip"] = $udptunneling->address;
        unset($obj["tnludp"]["ch" . $seg2]["address"],);
        writeSettingData($obj);
        $rtn = ["result" => 0];
        break;
      default:
        throw new Exception("", 404);
        break;
    }
    LogOut("INFO", "Udptunneling $seg1 Setting End");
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
