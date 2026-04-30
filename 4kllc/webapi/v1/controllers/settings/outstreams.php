<?php
//require_once(dirname(__FILE__) . "/../../model/outstreams.php");
require_once(dirname(__FILE__) . "/../../model/outstreamsP2P.php");
require_once(dirname(__FILE__) . "/../../model/outstreamsP2P-ts.php");
require_once(dirname(__FILE__) . "/../../model/outstreamsRTSP.php");
require_once(dirname(__FILE__) . "/../../model/outstreamsSRT.php");
require_once(dirname(__FILE__) . "/../../../../function/encdeccommand.php");

class OutstreamsController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function delete($id){
    global $obj,$arrLang_en;
    LogOut("INFO", "Outstreams Delete Start [ID:".$id."]");
    if ($id == 1 || $id == 11 || $id == 21) {
      throw new llcException(400, "Setting Error", $arrLang_en["message"]["ng_id_delete_def_enc"]);
    }
    if ($obj["Enc"]["start_id"] == $id || $obj["Enc"]["active_id"] == $id) {
      throw new llcException(400, "Setting Error", $arrLang_en["message"]["ng_id_delete"]);
    }
    $result = Delete($id);
    if (!$result) {
      throw new llcException(500, "[ID:" . $id . "]Setting Data is invalid", $arrLang_en["message"]["settingdata_invalid"]);
    }
    LogOut("INFO", "Outstreams Delete End");
    return ["result" => 0];
  }
  

  public function getStatus(){
    return $this->get("status");
  }
  public function getStartID(){
    return $this->get("startid");
  }
  public function getCngc(){
    return $this->get("cngc");
  }
  public function getAllID(){
    return $this->get("all");
  }
  public function getID($id){
    return $this->get($id);
  }
  public function get($seg1)
  {
    global $obj,$isVH4;
    if($seg1 === "startid" || $seg1 === "status" || $seg1 === "cngc" || $seg1 === "all"){
      $type = $seg1;
    }else{
      $type = "id";
      $seg1 = (int)$seg1;
    }
    LogOut("INFO", "[$type]Outstreams Getting Start");
    switch ($type) {
      case "cngc":
        //check of running p2p
        if($obj["Enc"]["active_id"] == 0 || $obj["Enc"]["active_id"] > 4){
          throw new llcException(400, "unexecuted", "P2P Encoder Not Executed");
        }
        if(!$obj["Enc"]["data"][$obj["Enc"]["active_id"]-1]["cngc"]){
          throw new llcException(400, "uncongestible", "[ID:".$obj["Enc"]["active_id"]."]Congestion setting is off");
        }
        $run_status = getRunStatus("PE");
        if(!$run_status["isRun"]){
          throw new llcException(400, "unexecuted", "P2P Encoder Not Executed");
        }
        $rtn = $this->getCngcData();
        break;
      case "startid":
        $data = array("start_id" => $obj["Enc"]["start_id"]);
        if($obj["submode"] === "ME"){
          if(!isset($obj["Enc"]["start_id2"])){
            $obj["Enc"]["start_id2"] = 0;
          }
          $data["start_id2"] = $obj["Enc"]["start_id2"];
        }
        $rtn = array("result" => 0, "data" => $data);
        break;
      case "status":
        $run_status = getRunStatus();
        if(!$isVH4){
          $_sts = array_map(fn($arr) => $arr[0], $run_status["status"]);
        }
        $rtn = array("result" => 0, "data" => array("active_id" => (int)$obj["Enc"]["active_id"], "status" => $_sts,"two_way_status"=>$run_status["twoway"]));
        break;
      case "id":
        $outstreams = null;
        if ($seg1 == 1 || $seg1 == 2 || $seg1 == 3 || $seg1 == 4) {
          $outstreams = new OutstreamsP2P($seg1);
          if($outstreams->format == "ts"){
            $outstreams = new OutstreamsP2P_ts($seg1);
          }
        } else if ($seg1 == 11 || $seg1 == 12) {
          $outstreams = new OutstreamsRTSP($seg1);
        } else {
          $outstreams = new OutstreamsSRT($seg1);
        }
        $rtndata = $outstreams->getVariable();
        $rtn = array("result" => 0, "data" => $rtndata);
        break;
      case "all":
        $rtndatas = [];
        foreach($obj["Enc"]["data"] as $data){
          if($data["v_codec"] !== ""){
            if($data["id"] > 20){
              $outstreams = new OutstreamsSRT($data["id"]);
            }else if($data["id"] > 10){
              $outstreams = new OutstreamsRTSP($data["id"]);
            }else{
              if($data["format"] == "ts"){
                $outstreams = new OutstreamsP2P_ts($data["id"]);
              }else{
                $outstreams = new OutstreamsP2P($data["id"]);
              }
            }
            $rtndata = $outstreams->getVariable();
            $rtndatas[] = $rtndata;
          }
        }
        $rtn = array("result" => 0, "data" => $rtndatas);
        break;
      default:
        throw new Exception("", 404);
        break;
    }
    LogOut("INFO", "[$type]Outstreams Getting End");
    if (isset($rtn)) {
      return $rtn;
    }
  }

  public function postRun($id){
    return $this->post("run",$id);
  }

  public function post($type,$id=0){
    global $obj, $arrLang_en;
    LogOut("INFO", "Outstreams ".$type." Start ID:".$id);
    if($type == "run"){
      if ($id == 0) {
        setBGDend();
        setRUNclr();
        ////////////////stream start///////////////////
      } else {
        $mydata = isSetID($id);
        $isOnTwoWayFlg = false;
        if (!$mydata) {
          throw new llcException(400, "Unsettled ID", "[ID:" . $id . "] is not set.");
        }
        if ($id < 10) {
          $kind = "PE";
          $cmd_name = "";
          $paramTxt = "";
          if($mydata["format"] == "ts"){
            $cmd_name = "TS2-enc";
            $paramTxt = TS2_enc($id);
          }else{
            $cmd_name = "P2P-enc";
            $paramTxt = P2P_enc($id);
            if ($mydata["two_way_audio"] == "on") {
              $isOnTwoWayFlg = true;
              $paramTxtforTwoWayAudio = setP2PdecForEnc($id);
            }
          }
        } else if ($id < 20) {
          $kind = "RS";
          $cmd_name = "RTSP-srv";
          $paramTxt = RTSP_srv($id);
        } else if ($id < 30) {
          $kind = "SS";
          $cmd_name = "SRT-srv";
          $paramTxt = SRT_srv($id);
        }
        if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
          throw new llcException(500, "[ID:" . $id . "]Setting Data is invalid", $arrLang_en["message"]["settingdata_invalid"]);
        }
        setBGDend();
        if ($isOnTwoWayFlg) {
          $result_twoway = doEncDec("PD", "P2P-dec", $paramTxtforTwoWayAudio[1]);
          if (!$result_twoway[0]) {
            $obj[$obj["mode"]]["active_id"] = (int)$id;
            writeSettingData($obj);
            throw new llcException((int)$result_twoway[2], "[ID:" . $id . "]Two-way Audio Error", "Two-way Audio:" . $result_twoway[3]);
          }
        }
        $result_enc = doEncDec($kind, $cmd_name, $paramTxt[1]);
        if (!$result_enc[0] && $result_enc[1] != "EC" && ($isOnTwoWayFlg && $result_twoway[0])) {
          $result_end = setBGDend("PD");
          $obj["Enc"]["active_id"] = 0;
          writeSettingData($obj);
        }
        if (!$result_enc[0]) {
          $obj[$obj["mode"]]["active_id"] = (int)$id;
          writeSettingData($obj);
          throw new llcException((int)$result_enc[2], "[ID:" . $id . "]Failed to start Encoder.", $result_enc[3]);
        }
      }
      $obj[$obj["mode"]]["active_id"] = (int)$id;
      writeSettingData($obj);
      $rtn = array("result" => 0);
    }else{
      throw new Exception("",404);
    }
    
    LogOut("INFO", "Outstreams Run end");
    return $rtn;
  }
  public function putStartID(){
    return $this->put("startid");
  }
  public function putID($id){
    return $this->put("id",$id);
  }
  public function put($type, $id = 0)
  {
    global $obj, $arrLang_en;
    LogOut("INFO", "[$type]Outstreams Setting Start");
    switch ($type) {
      case "startid":
        $put = $this->request_body;
        $start_id1 = $put["start_id"]??"";
        $start_id2 = $put["start_id2"]??"";
        $outstreams = new Outstreams();
        $paramcheckrtn = array();
        $paramcheckrtn[] = $outstreams->check_start_id($start_id1,"");
        if($obj["submode"] == "ME"){
          $paramcheckrtn[] = $outstreams->check_start_id($start_id2,2);
        }
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        $obj = getSettingData();
        if($obj["submode"] == "ME"){
          $obj["Enc"]["start_id2"] = (int)$start_id2;
        }
        $obj["Enc"]["start_id"] = (int)$start_id1;
        writeSettingData($obj);
        $rtn = ["result" => 0];
        LogOut("INFO", "[startid] body:" . json_encode($put));
        break;
      case "active":
        $put = $this->request_body;
        $outstreams = new Outstreams();
        $id = $put["id"]??"";
        LogOut("INFO", "[ active ]id:" . $id);
        $paramcheckrtn[] = $outstreams->check_active_id($id);
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        if ($id == 0) {
          setBGDend();
          setRUNclr();
          ////////////////stream start///////////////////
        } else {
          $mydata = isSetID($id);
          $isOnTwoWayFlg = false;
          if (!$mydata) {
            throw new llcException(400, "Unsettled ID", "[ID:" . $id . "] is not set.");
          }
          if ($id < 10) {
            $kind = "PE";
            $cmd_name = "";
            $paramTxt = "";
            if($mydata["format"] == "ts"){
              $cmd_name = "TS2-enc";
              $paramTxt = TS2_enc($id);
            }else{
              $cmd_name = "P2P-enc";
              $paramTxt = P2P_enc($id);
              if ($mydata["two_way_audio"] == "on") {
                $isOnTwoWayFlg = true;
                $paramTxtforTwoWayAudio = setP2PdecForEnc($id);
              }
            }
          } else if ($id < 20) {
            $kind = "RS";
            $cmd_name = "RTSP-srv";
            $paramTxt = RTSP_srv($id);
          } else if ($id < 30) {
            $kind = "SS";
            $cmd_name = "SRT-srv";
            $paramTxt = SRT_srv($id);
          }
          if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
            throw new llcException(500, "[ID:" . $id . "]Setting Data is invalid", $arrLang_en["message"]["settingdata_invalid"]);
          }
          setBGDend();
          if ($isOnTwoWayFlg) {
            $result_twoway = doEncDec("PD", "P2P-dec", $paramTxtforTwoWayAudio[1]);
            if (!$result_twoway[0]) {
              throw new llcException((int)$result_twoway[2], "[ID:" . $id . "]Two-way Audio Error", "Two-way Audio:" . $result_twoway[3]);
            }
          }
          $result_enc = doEncDec($kind, $cmd_name, $paramTxt[1]);
          if (!$result_enc[0] && $result_enc[1] != "EC" && ($isOnTwoWayFlg && $result_twoway[0])) {
            $result_end = setBGDend("PD");
            $obj["Enc"]["active_id"] = 0;
            writeSettingData($obj);
          }
          if (!$result_enc[0]) {
            throw new llcException((int)$result_enc[2], "[Active-ID:" . $id . "]Failed to start Encoder.", $result_enc[3]);
          }
        }
        $obj[$obj["mode"]]["active_id"] = (int)$id;
        writeSettingData($obj);
        $rtn = ["result" => 0];
        LogOut("INFO", "[active] body:" . json_encode($put));
        break;
      case "id":
        //run check
        if ($this->isActive($id)) {
          throw new llcException(400,"Setting Error",$arrLang_en["message"]["enc_error"]);
        }
        $put = $this->request_body;
        $outstreams = null;
        if ($id < 5) {
          $put["format"] = $put["format"]?? "";
          if($put["format"] === "" || ($put["format"] !== "ts" && $put["format"] !== "rtp")){
            $invalid_params[] = array("format", "The following strings can be specified: 'rtp','ts'.");
            throw new InvalidParamException($invalid_params);
          }
          if($put["format"] == "ts"){
            $outstreams = new OutstreamsP2P_ts();
          }else{
            $outstreams = new OutstreamsP2P();
          }
        } else if ($id == 11 || $id == 12) {
          $outstreams = new OutstreamsRTSP();
        } else if ($id == 21 || $id == 22) {
          $outstreams = new OutstreamsSRT();
        }
        $outstreams->id = $id;
        $paramcheckrtn = $outstreams->checkParam($put);
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        //update settingdata
        $this->updateData($outstreams);
        LogOut("INFO", "[ID Setting]ID:".$id." body:" . json_encode($put));
        $rtn = ["result" => 0];
        break;
      default:
        throw new Exception("", 404);
        break;
    }
    LogOut("INFO", "[$type]Outstreams Setting End");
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

  private function toObject($array)
  {
    $obj = new stdClass;
    foreach ($array as $k => $v) {
      $obj->{$k} = $v;
    }
    return $obj;
  }

  private function updateData($outstreams)
  {
    $obj = getSettingData();
    $tmp = $obj["Enc"]["data"];
    $no = array_column($tmp, 'id');
    $key = array_search($outstreams->id, $no);
    if($key === false){
      throw new Exception("",500);
    }
    $outstreams->writeSettings($key,$obj);
  }

  /**
   * 指定IDのActiveチェック
   * @param [int] ID
   * @return bool true:active false:not active
   */
  private function isActive($id)
  {
    $run_status = checkStatus($id);
    return $run_status;
  }

  /**
   * 輻輳データ取得
   * @return 
   */
  private function getCngcData()
  {
    $cngc = ["LEVEL"=>6,"BITRATE"=>array(0,0,0,0,0,0),"FPS"=>array(0,0,0,0,0,0),"MAXIDX"=>6,"NOWIDX"=>6,"STS"=>"","V-BITRATE"=>0,"CNGEVT"=>0,"NOWDT"=>array(0,0,0)];
    $result = getCngData();
    if ($result["status"]) {
      $cngc["LEVEL"] = $result["LEVEL"];
      $cngc["BITRATE"] = $result["BITRATE"];
      $cngc["FPS"] = $result["FPS"];
      $cngc["MAXIDX"] = $result["MAXIDX"];
      $cngc["NOWIDX"] = $result["NOWIDX"];
      $cngc["STS"] = $result["STS"];
      $cngc["V-BITRATE"] = $result["V-BITRATE"];
      $cngc["CNGEVT"] = $result["CNGEVT"];
      $cngc["NOWDT"] = $result["NOWDT"];
      $cngc["SENSITIV"] = $result["SENSITIV"];
      $cngc["RTTDELTA"] = $result["RTTDELTA"];
      return array("result"=>0,"data"=>$cngc);
    }else{
      throw new llcException($result["errnum"], "Get Cngc Error", $result["msg"]);
    }
  }
}
