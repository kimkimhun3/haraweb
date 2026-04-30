<?php
require_once(dirname(__FILE__) . "/../../model/instreamsP2P.php");
require_once(dirname(__FILE__) . "/../../model/instreamsSRT.php");
require_once(dirname(__FILE__) . "/../../../../function/encdeccommand.php");

class InstreamsController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function delete($id,$view){
    global $obj,$arrLang_en;
    LogOut("INFO", "Instreams Delete Start [ID:".$id." VIEW:".$view."]");
    if (($id == 1 || $id == 21) && ($view == 0 || $view == 1)) {
      throw new llcException(400, "Setting Error", $arrLang_en["message"]["ng_id_delete_def_dec"]);
    }
    if ($obj["Dec"]["start_id"] == $id || $obj["Dec"]["active_id"] == $id) {
      throw new llcException(400, "Setting Error", $arrLang_en["message"]["ng_id_delete"]);
    }
    $return = Delete($id, $view);
    if (!$return) {
      throw new llcException(500, "[ID:" . $id . "]Setting Data is invalid", $arrLang_en["message"]["settingdata_invalid"]);
    }
    LogOut("INFO", "Instreams Delete End");
    return ["result" => 0];
  }

  public function postSwitch(){
    return $this->post("switch");
  }
  public function postLayout($view){
    return $this->post("layout",(int)$view);
  }
  public function postRun($id){
    return $this->post("run",(int)$id);
  }
  public function post($type,$param1=0){
    global $obj,$arrLang_en,$command_path;
    LogOut("INFO", "Instreams ".$type." start");
    switch($type){
      case "layout":
        $view = $param1;
        //active ID取得
        $id = $obj["Dec"]["active_id"];
        if($id == 0 || !checkStatus($id)){
          throw new llcException(400,"Setting Error",$arrLang_en["message"]["dec_not_run"]);
        }
        $auto_disp_w = 0;
        $auto_disp_h = 0;
        $auto_disp_fps = 0;
        $tmp = (array)$obj["Dec"]["data"];
        $key = array_search($id, array_column($tmp, 'id'));
        if($key === false){
          throw new llcException(500, "[ID:" . $id . "]Setting Data is invalid", $arrLang_en["message"]["settingdata_invalid"]);
        }
        //to check that id is settinged
        $mydata =  $tmp[$key];
        if($mydata["show_pattern"] != 4){
          throw new llcException(400,"Setting Error",$arrLang_en["message"]["dec_active_single"]);
        }
        if($mydata["layer"][$view]["v_codec"] === ""){
          throw new llcException(400, "[View:" . $view . "]Setting Data is invalid", $arrLang_en["message"]["ng_id"]);
        }
        $cmd = "BGD-run";

        $paramTxt = array(false, "Invalid Data");
        $isOnTwoWayFlg = false;
        $paramTxtforTwoWayAudio = array(false, "Invalid Data");
        if ($obj["Dec"]["display_setup"] == "auto") {
          $monidata = getMonists();
          if ($monidata[0] && $monidata[2] != "--") { //monitor data is nothing.
            $auto_disp_w = $monidata[2];
            $auto_disp_h = $monidata[3];
            $auto_disp_fps = $monidata[4];
          }
        }
        if ($id < 10) {
          $kind = "PD";
          $cmd_name = "P2P-dec";
          $paramTxt = P2P_dec($id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
          if($view == 1){
            if ($mydata["layer"][1]["a_codec"] != "none" && $mydata["layer"][1]["two_way_audio"] == "on") {
              $isOnTwoWayFlg = true;
              $paramTxtforTwoWayAudio = setP2PencForDec($id);
            }
          }
        }else{
          $kind = "SC";
          $cmd_name = "SRT-clt";
          $paramTxt = SRT_clt($id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
        }
        if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
          throw new llcException(500, "[ID:" . $id . "]Setting Data is invalid", $arrLang_en["message"]["settingdata_invalid"]);
        }
        //Background ALL Stop
        setBGDend();
        $obj["Dec"]["active_view"] = $view;
        writeSettingData($obj);
        if ($isOnTwoWayFlg) {
          $paramTxtforTwoWayAudio[1] = "--kind=PE \"" . $command_path . "P2P-enc.sh " . $paramTxtforTwoWayAudio[1] . "\"";
          $result_twoway = doCommand($cmd, $paramTxtforTwoWayAudio[1]);
          if (!$result_twoway[0]) {
            throw new llcException($result_twoway[1], "Setting Error", $result_twoway[2]);
          }
        }
        //do command
        $viewParam =  array_values(array_filter($paramTxt[1], function($element) use ($view) {
          return $element[0] === $view;
        }));
        $param = "--kind=" . $kind . $viewParam[0][0] . " \"" . $command_path . $cmd_name . ".sh " . $viewParam[0][1] . "\"";
        $param = preg_replace('/(--layer=)\d\b/', '${1}' . 0, $param);//--layer=0に変更
        $decresult = doCommand($cmd, $param);
        if (!$decresult[0] && $decresult[2] != "EC" && ($isOnTwoWayFlg && $result_twoway[0])) {
          $result_end = setBGDend("PE");
        }
        if (!$decresult[0]) {
          throw new llcException($decresult[2], "Setting Error", $decresult[3]);
        }
        $rtn = ["result" => 0];
        break;
      case "run":
        $id = $param1;
        $invalid_params = array();
        $code = 400;
        $obj["Dec"]["active_view"] = 0;
        $show_pattern = 1;
        if ($id == 0) {
          setBGDend();
          setRUNclr();
          ////////////////stream start///////////////////
        } else {
          $mydata = isSetID($param1);
          if (!$mydata) {
            throw new llcException(400, "Unsettled ID", "[ID:" . $id . "] is not set.");
          }
          $show_pattern = (int)$mydata["show_pattern"];
          $auto_disp_w = 0;
          $auto_disp_h = 0;
          $auto_disp_fps = 0;
          $isOnTwoWayFlg = false;
          if ($obj["Dec"]["display_setup"] == "auto") {
            $monidata = getMonists();
            if ($monidata[0] && $monidata[2] != "--") { //monitor data is nothing.
              $auto_disp_w = $monidata[2];
              $auto_disp_h = $monidata[3];
              $auto_disp_fps = $monidata[4];
            }
          }
          if ($id < 10) {
            $kind = "PD";
            $cmd_name = "P2P-dec";
            $paramTxt = P2P_dec($id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
            $num = 0;
            if ($mydata["show_pattern"] == 4) {
              $num = 1;
            }
            if ($mydata["layer"][$num]["two_way_audio"] == "on") {
              $isOnTwoWayFlg = true;
              $paramTxtforTwoWayAudio = setP2PencForDec($id);
            }
          } else if ($id < 30) {
            $kind = "SC";
            $cmd_name = "SRT-clt";
            $paramTxt = SRT_clt($id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
          }
          if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
            throw new llcException(500, "[ID:" . $id . "]Setting Data is invalid", $arrLang_en["message"]["settingdata_invalid"]);
          }
          //Background ALL Stop
          setBGDend();
          setRUNclr();
          if ($isOnTwoWayFlg) {
            $result_twoway = doEncDec("PE", "P2P-enc", $paramTxtforTwoWayAudio[1]);
            if (!$result_twoway[0]) {
              $obj["Dec"]["active_id"] = (int)$id;
              writeSettingData($obj);
              throw new llcException((int)$result_twoway[2], "[ID:" . $id . "]Two-way Audio Error", "Two-way Audio:" . $result_twoway[3]);
            }
          }

          //do command
          $title = "Look at the errors in each View.";
          $rtn = ["result" => 0];
          foreach ($paramTxt[1] as $param) {
            $result = doEncDec($kind, $cmd_name, $param[1]);
            if (!$result[0]) {
              if ($param[0] == 1 && $result[2] != "EC" && ($isOnTwoWayFlg && $result_twoway[0])) {
                $result_end = setBGDend("PE");
              }
              if (count($invalid_params) == 0) {
                $code = (int)$result[2];
              }
              if ($mydata["show_pattern"] != 1) {
                array_push($invalid_params, array("view:" . $param[0], "[" . $result[2] . "]" . $result[3]));
              } else {
                $title = $result[3];
              }
            }
          }
        }
        //Save Active_id to Setting File
        $obj["Dec"]["active_id"] = (int)$id;
        $obj["Dec"]["active_sp"] = $show_pattern;
        $obj["Dec"]["active_view"] = 0;
        writeSettingData($obj);
        if ($code < 400) {
          throw new llcException($code, "[ID:" . $id . "]Failed to activate Decoder.", $title, $invalid_params);
        }
        $rtn = ["result" => 0];
        break;
      case "switch":
        $put = $this->request_body;
        $instreams = new Instreams();
        $instreams->P2P_Switch($put,$obj);
        $result = goSwitch($instreams->switchtxt);
        if ($result[0]) {
          $rtn = ["result" => 0];
        } else {
          throw new llcException((int)$result[1], "Setting Error", $result[2]);
        }
        break;
    }
    LogOut("INFO", "Instreams ".$type." end");
    return $rtn;
  }

  public function getID($id= null){
    $type = "id";
    if($id == null){
      $id = "id_all";
    }
    return $this->get($id,$type);
  }
  public function getView($id,$view= null){
    $id = (int)$id;
    $type = "id";
    if($view == null){
      $type = "view_all";
    }else{
      $type = (int)$view;
    }
    return $this->get($id,$type);
  }
  public function getStatus(){
    return $this->get("status");
  }
  public function getStartID(){
    return $this->get("startid");
  }
  public function get($seg1 = null, $seg2 = null)
  {
    global $obj;
    if($seg2 === "view_all"){
      $type = $seg2;
    }else if ($this->idcheck("", (int)$seg1)) {
      $type = "id";
    } else if ($seg1 != null) {
      $type = $seg1;
    }
    LogOut("INFO", "[" . $type . "]Instreams Getting Start");
    switch ($type) {
      case "startid":
        $rtn = array("result" => 0, "data" => array("start_id" => (int)$obj["Dec"]["start_id"]));
        break;
      case "status":
        $active_id = $obj["Dec"]["active_id"];
        $run_status = getRunStatus();
        $streams = getStmsts();
        $status = $run_status["status"];
        $data = array("active_id" => (int)$active_id, "status" => $status,"two_way_status"=>$run_status["twoway"],"streams"=>$streams);
        $rtn = array("result" => 0, "data" => $data);
        break;
      case "showpattern":
        if (!$this->is_set($seg2) || ((int)$seg2 !== 1 && (int)$seg2 !== 2 && (int)$seg2 !== 3 && (int)$seg2 !== 4 && (int)$seg2 !== 21 && (int)$seg2 !== 22)) {
          throw new Exception("",404);
        }
        $rtn = readSettingData("id", $seg2);
        $show_pattern = $rtn["show_pattern"];
        $rtn = array("result" => 0, "data" => array("showpattern" => (int)$show_pattern));
        break;
      case "id":
        if (!numberCheck($seg2, 0, 4)) {
          throw new Exception("",404);
        }
        $instreams = null;
        if ($seg1 == 1 || $seg1 == 2 || $seg1 == 3 || $seg1 == 4) {
          $instreams = new InstreamsP2P($seg1, $seg2);
        } else {
          $instreams = new InstreamsSRT($seg1, $seg2);
        }
        $rtndata = $instreams->getVariable();
        if($rtndata["v_codec"] === ""){
          throw new llcException(400, "Unsettled View", "[ID:" . $seg1 . ",View:".$seg2."] is not set.");
        }
        unset($rtndata["id"]);
        $rtn = array("result" => 0, "data" => $rtndata);
        break;
      case "id_all":
        $id_list = [1,2,3,4,21,22];
        $ids=[];
        foreach($id_list as $id){
          $views=[];
          for ($i = 0; $i < 5; $i++) {
            $instreams = null;
            if ($id == 1 || $id == 2 || $id == 3 || $id == 4) {
              $instreams = new InstreamsP2P($id, $i);
            } else {
              $instreams = new InstreamsSRT($id, $i);
            }
            if($instreams->v_codec === "")continue;
            $rtndata = $instreams->getVariable();
            unset($rtndata["id"]);
            $views[] = $rtndata;
          }
          if(count($views) > 0){
            $rtn = readSettingData("id", (int)$id);
            $ids[] = array("id"=>$id,"show_pattern"=>(int)$rtn["show_pattern"],"views"=>$views);
          }
        }
        $rtn = array("result" => 0, "data" => $ids);
        break;
      case "view_all":
        $views=[];
        for ($i = 0; $i < 5; $i++) {
          $instreams = null;
          if ($seg1 == 1 || $seg1 == 2 || $seg1 == 3 || $seg1 == 4) {
            $instreams = new InstreamsP2P($seg1, $i);
          } else {
            $instreams = new InstreamsSRT($seg1, $i);
          }
          if($instreams->v_codec === "")continue;
          $rtndata = $instreams->getVariable();
          unset($rtndata["id"]);
          $views[] = $rtndata;
        }
        if(count($views) === 0){
          throw new llcException(400, "Unsettled ID", "[ID:" . $seg1 . "] is not set.");
        }
        $rtn = readSettingData("id", (int)$seg1);
        $data["id"] = (int)$seg1;
        $data["show_pattern"] = $rtn["show_pattern"];
        $data["views"] = $views;
        $rtn = array("result" => 0, "data" => $data);
        break;
      default:
        throw new Exception("",404);
        break;
    }
    LogOut("INFO", "[" . $type . "] Instreams Getting End");
    if (isset($rtn)) {
      return $rtn;
    }
  }

  public function putView($id,$view){
    return $this->put("id",(int)$id,(int)$view);
  }
  public function putStartID(){
    return $this->put("startid");
  }
  public function putShowPattern($id,$show_pattern = 1){
    return $this->put("showpattern",$id,$show_pattern);
  }
  public function put($type, $id = null, $param = null)
  {
    global $obj, $arrLang_en;
    LogOut("INFO", "[$type]Instreams Setting Start");
    switch ($type) {
      case "showpattern":
        //run check
        if ($this->isActive($id)) {
          throw new llcException(400,"Setting Error",$arrLang_en["message"]["dec_error"]);
        }
        $rtn = array("result" => 0);
        $this->updateShowPattern($id, $param);
        break;
      case "startid":
        $put = $this->request_body;
        $id = $put["start_id"]??"";
        $instreams = new Instreams();
        $paramcheckrtn[] = $instreams->check_start_id($id);
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        if ($id > 0) {
          if(!isSetID($id)){
            throw new llcException(400, "Unsettled ID", "[ID:" . $id . "] is not set.");
          }
        }
        $obj = getSettingData();
        $obj["Dec"]["start_id"] = (int)$id;
        writeSettingData($obj);
        $rtn = ["result" => 0];
        break;
      case "id":
        //run check
        if ($this->isActive($id)) {
          throw new llcException(400,"Setting Error",$arrLang_en["message"]["dec_error"]);
        }
        $put = $this->request_body;
        $instreams = null;
        if ($id === 21 || $id === 22) {
          $instreams = new InstreamsSRT();
        }else{
          $instreams = new InstreamsP2P();
        }
        //Check the contents of the parameters
        $instreams->id = $id;
        $instreams->view = $param;
        $paramcheckrtn = $instreams->checkParam($put);
        $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
          return $value !== null;
        });
        if (count($paramcheckrtn) > 0) {
          throw new InvalidParamException(array_values($paramcheckrtn));
        }
        //update settingdata
        $this->updateData($instreams);
        LogOut("INFO", "[" . $type . "]body:" . json_encode($put));
        $rtn = ["result" => 0];
        break;
      default:
        throw new Exception("", 404);
        break;
    }
    if (!is_null($id)) {
      LogOut("INFO", "[" . $type . "]id:" . $id);
    }
    LogOut("INFO", "[$type]Instreams Setting End");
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

  private function idcheck($type, $id, $view = 0)
  {
    if (is_numeric($id)) {
      $id = (int)$id;
    }
    if (is_numeric($view)) {
      $view = (int)$view;
    }
    if (!is_int($id) || !is_int($view)) {
      return false;
    }
    if ($type == "p2p") {
      if ($id != 1 && $id != 2 && $id != 3 && $id != 4) {
        return false;
      }
    } else if ($type == "srt") {
      if ($id != 21 && $id != 22) {
        return false;
      }
    } else if ($type == "delete") {
      if ($id != 1 && $id != 2 && $id != 3 && $id != 4 && $id != 21 && $id != 22) {
        return false;
      }
      if (!numberCheck($view, 0, 4)) {
        return false;
      }
    } else if ($type == "startid" || $type == "active") {
      if ($id != 0 && $id != 1 && $id != 2 && $id != 3 && $id != 4 && $id != 21 && $id != 22) {
        return false;
      }
    } else {
      if ($id != 1 && $id != 2 && $id != 3 && $id != 4 && $id != 21 && $id != 22) {
        return false;
      }
    }
    return true;
  }

  private function updateData($Instreams)
  {
    $obj = getSettingData();
    $tmp = $obj["Dec"]["data"];
    $no_p = array_column($tmp, 'id');
    $key_p = array_search($Instreams->id, $no_p);
    if($key_p === false){
      throw new Exception("",500);
    }
    $mydata_p =  $obj["Dec"]["data"][$key_p];
    $no = array_column($mydata_p['layer'], 'id');
    $key = array_search($Instreams->view, $no);
    if($key === false){
      throw new Exception("",500);
    }
    $Instreams->writeSettings($key_p,$key,$obj);
  }
  private function updateShowPattern($id, $pattern)
  {
    $obj = getSettingData();
    $tmp = $obj["Dec"]["data"];
    $no_p = array_column($tmp, 'id');
    $key_p = array_search($id, $no_p);
    if($key_p === false){
      throw new Exception("",500);
    }
    $obj["Dec"]["data"][$key_p]["show_pattern"] = (int)$pattern;
    writeSettingData($obj);
  }

  /**
   * 指定IDのActiveチェック
   * @param [int] ID
   * @return bool true:active false:not active
   */
  private function isActive($id)
  {
    /*
    $obj = getSettingData();
    $active_id = $obj["Dec"]["active_id"];
    $hasECorRN = false;
    if ((int)$active_id === (int)$id) {
      $run_status = getRunStatus();
      foreach ($run_status["status"] as $status) {
        if ($status === "EC" || $status === "RN") {
          $hasECorRN = true;
          break;
        }
      }
    }
    return $hasECorRN;*/
    $run_status = checkStatus($id);
    return $run_status;
  }
}
