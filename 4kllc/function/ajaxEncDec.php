<?php
require_once 'encdeccommand.php';
session_start();

header("Content-type: application/json; ctypeharset=UTF-8");
$result = array("result"=>false, "errnum"=>-1, "msg"=>"Invalid Access!");
//Paramater Check
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo json_encode($result);
  exit;
}
if(isset($_POST["loginkeep"]) && $_POST["loginkeep"] == "true"){
  //authorizeチェックなし
}else{
  if (!isLogin()) {
    header('HTTP/1.0 401 Unauthorized');
    die();
  }
}

$mode = $obj["mode"];
if (
  !isset($_POST['id'])
  || !isset($_POST['type'])
  || ($_POST['type'] != "start" && $_POST['type'] != "active" && $_POST["type"] != "delete" && $_POST['type'] != "stop" && $_POST['type'] != "selectView")
  || ($_POST["id"] != 0 && array_search($_POST["id"], array_column($obj[$mode]["data"], 'id')) === false)
  || ($_POST['type'] == "selectView" && (!isset($_POST["view"]) || !numberCheck($_POST["view"],1,4)))
  ){
  echo json_encode($result);
  exit;
}

$id = $_POST["id"];

if($_POST['type'] == "start" && $obj["mode"] == "Enc" && $obj["submode"] == "ME"){
  if(
    !isset($_POST['id2'])
    || ($_POST["id2"] != 0 && array_search($_POST["id2"], array_column($obj[$mode]["data"], 'id')) === false)){
    echo json_encode($result);
    exit;
  }
}
if ($_POST["type"] == "delete") {
  $start_id2 = 0;
  if($obj["submode"] == "ME"){
    $start_id2 = $obj["Enc"]["start_id2"];
  }
  if($obj[$mode]["start_id"] == $id|| $start_id2 == $id){
    $result["msg"] = $arrLang["message"]["ng_id_delete"];
    echo json_encode($result);
    exit;
  }
  if($obj[$mode]["active_id"] == $id){
    $run_status = getRunStatus();
    if($run_status["isRun"]){
      $result["msg"] = $arrLang["message"]["ng_id_delete"];
      echo json_encode($result);
      exit;
    }
  }
  if ($mode == "Enc" && ($id == 1  || $id == 11 || $id == 21 || $id == 31)
  ) {
    $result["msg"] = $arrLang["message"]["ng_id_delete_def_enc"];
    echo json_encode($result);
    exit;
  }
  if ($mode == "Dec") {
    if (
      !isset($_POST["layer"])
      || (($id == 1 || $id == 21) && $_POST["layer"] <= 1)
    ) {
      $result["msg"] = $arrLang["message"]["ng_id_delete_def_dec"];
      echo json_encode($result);
      exit;
    }
  }
}

//Delete the Setting Data
if ($_POST["type"] == "delete") {
  $result = array("result"=>false, "errnum"=>-1, "msg"=>$arrLang["message"]["delete_error"]); 
  if($obj[$mode]["active_id"] == $id){
    //status clear
    $result_clr = setRUNclr();
  } 
  if ($mode == "Dec") {
    LogOut("INFO", "ID:" . $id . " Layer:" . $_POST["layer"] . " Data Clear Start");
    $rtn = Delete($id, $_POST["layer"]);
    LogOut("INFO", "ID:" . $id . " Layer:" . $_POST["layer"] . " Data Clear End --result:" . $rtn);
  } else {
    LogOut("INFO", "ID:" . $id . " Data Clear Start");
    $rtn = Delete($id);
    LogOut("INFO", "ID:" . $id . " Data Clear End --result:" . $rtn);
  }
  if ($rtn) {
    $result = array("result"=>true, "errnum"=>0, "msg"=>$arrLang["message"]["delete_done"]);
  }
  echo json_encode($result);
  exit;
}

////////////////////Start ID Setting///////////////
if ($_POST["type"] == "start") {
  if($obj["mode"] == "Enc" && $obj["submode"] == "ME"){
    LogOut("INFO", "start ID Setting Start.---->ID:" . $id.",ID2:".$_POST["id2"]);
  }else{
    LogOut("INFO", "start ID Setting Start.---->ID:" . $id);
  }
  //////Save Start_id to Setting File///////
  $obj[$mode]["start_id"] = (int)$_POST['id'];
  if($obj["mode"] == "Enc" && $obj["submode"] == "ME"){
    $obj[$mode]["start_id2"] = (int)$_POST['id2'];
  }
  writeSettingData($obj);
  $result = array("result"=>true, "errnum"=>0,"start"=>(int)$_POST['id'], "msg"=>$arrLang["message"]["result_ok"]);
  echo json_encode($result);
  LogOut("INFO", "start ID Setting End");
  exit;
}

////////////////////Stop Setting///////////////
if ($_POST["type"] == "stop") {
  LogOut("INFO", $_POST["type"] . " Stop Setting Start.---->");
  $result_end = setBGDend();
  $result_clr = setRUNclr();
  if (!$result_clr[0]) {
    $result["msg"] =  $result_clr[2];
  } else {
    //////Save Start_id or Active_id to Setting File///////
    $result["result"] = true;
    $result["errnum"] = 0;
    $result["active_id"] = 0;
    $result["msg"] =  $arrLang["message"]["result_stop"];
    $status["PE"] = array("IS","IS","IS","IS");
    $status["RS"] = array("IS","IS","IS","IS");
    $status["SS"] = array("IS","IS","IS","IS");
    $status["WR"] = array("IS","IS","IS","IS");
    $result["twoway"] = "IS";
    $result["storage"] = false;
    $result["status"] = $status;
    $obj[$mode]["active_id"] = 0;
    if($mode == "Dec"){
      $obj["Dec"]["active_view"] = 0;
    }
    writeSettingData($obj);
  }
  echo json_encode($result);
  LogOut("INFO", "Stop Setting End");
  exit;
}

////////////////////Active ID Setting///////////////
if ($_POST["type"] == "active" && $id > 0) {
  LogOut("INFO", "Active ID Setting Start.---->ID:" . $id);
  $result = array("result"=>false, "errnum"=>-1, "msg"=>$arrLang["message"]["settingdata_invalid"]);
  //Active ID Setting
  $auto_disp_w = 0;
  $auto_disp_h = 0;
  $auto_disp_fps = 0;
  $tmp = (array)$obj[$mode]["data"];
  $key = array_search($id, array_column($tmp, 'id'));
  //to check that id is settinged
  $mydata =  $tmp[$key];
  $cmd = "BGD-run";

  $paramTxt = array(false, "Invalid Data");
  $isOnTwoWayFlg = false;
  $paramTxtforTwoWayAudio = array(false, "Invalid Data");
  if ($mode == "Enc") {
    if ($id < 10) {
      $kind = "PE";
      if (!array_key_exists("format", $mydata)) {
        $mydata["format"] = "rtp";
      }
      if ($mydata["format"] == "rtp") {
        $cmd_name = "P2P-enc";
        $paramTxt = P2P_enc($id);
        if ($mydata["a_codec"] != "none" && $mydata["two_way_audio"] == "on") {
          $isOnTwoWayFlg = true;
          $paramTxtforTwoWayAudio = setP2PdecForEnc($id);
        }
      } else {
        $cmd_name = "TS2-enc";
        $paramTxt = TS2_enc($id);
      }
    } else if ($id < 20) {
      $kind = "RS";
      $cmd_name = "RTSP-srv";
      $paramTxt = RTSP_srv($id);
    } else if ($id < 30) {
      $kind = "SS";
      $cmd_name = "SRT-srv";
      $paramTxt = SRT_srv($id);
    } else if ($id < 40) {
        $kind = "WR";
        $cmd_name = "Webrtc-enc";
        $paramTxt = Webrtc_enc($id);
    }

    if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
      LogOut("DEBUG","paramTxt[0]:".var_export($paramTxt[0],true));
      LogOut("DEBUG","isOnTwoWayFlg:".var_export($isOnTwoWayFlg));
      if($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0]){
        LogOut("DEBUG","paramTxtforTwoWayAudio[0]:".$paramTxtforTwoWayAudio[2]);
      }
      echo json_encode($result);
      exit;
    }

    //Background ALL Stop
    setBGDend();
    $result_clr = setRUNclr();
    if (!$result_clr[0]) {
      $result["msg"] = $result_clr[2];
      echo json_encode($result);
      exit;
    }
    $obj["Enc"]["active_id"] = (int)$id;
    writeSettingData($obj);
    $result["active"] = (int)$id;
    if ($isOnTwoWayFlg) {
      $paramTxtforTwoWayAudio[1] = "--kind=PD1 \"" . $command_path . "P2P-dec.sh " . $paramTxtforTwoWayAudio[1] . "\"";
      $result_twoway = doCommand($cmd, $paramTxtforTwoWayAudio[1]);
      if (!$result_twoway[0]) {
        $result["errnum"] = $result_twoway[2];
        $result["msg"] = "Two-way Audio:" . $result_twoway[3];
        LogOut("INFO", $_POST["type"] . " ID Setting End");
        echo json_encode($result);
        exit;
      }
    }

    $paramTxt[1] = "--kind=" . $kind .  " \"" . $command_path . $cmd_name . ".sh " . $paramTxt[1] . "\"";
    $result_enc = doCommand($cmd, $paramTxt[1]);
    if (!$result_enc[0]) {
      if ($result_enc[1] != "EC" && ($isOnTwoWayFlg && $result_twoway[0])) {
        $result_end = setBGDend("PD");
      }
      $result["result"] = false;
      $result["errnum"] = $result_enc[2];
      $result["msg"] = $result_enc[3];
    } else {
      $result["result"] = true;
      $result["errnum"] = 0;
      $result["msg"] = $arrLang["message"]["start"];
    }
  } else if ($mode == "Dec") {
    $key = array_search($id, array_column((array)$obj["Dec"]["data"], 'id'));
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
      if ($obj["Dec"]["data"][$key]["show_pattern"] == 4) {
        $num = 1;
      }
      if ($mydata["layer"][$num]["a_codec"] != "none" && $mydata["layer"][$num]["two_way_audio"] == "on") {
        $isOnTwoWayFlg = true;
        $paramTxtforTwoWayAudio = setP2PencForDec($_POST['id']);
      }
    } else if ($id < 30) {
      $kind = "SC";
      $cmd_name = "SRT-clt";
      $paramTxt = SRT_clt($id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
    }
    
    if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
      LogOut("DEBUG","paramTxt[0]:".var_export($paramTxt[0],true));
      LogOut("DEBUG","isOnTwoWayFlg:".var_export($isOnTwoWayFlg));
      if($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0]){
        LogOut("DEBUG","paramTxtforTwoWayAudio[0]:".$paramTxtforTwoWayAudio[2]);
      }
      echo json_encode($result);
      LogOut("INFO", "active ID Setting End");
      exit;
    }

    //Background ALL Stop
    setBGDend();
    $result_clr = setRUNclr();
    if (!$result_clr[0]) {
      LogOut("INFO", $_POST["type"] . " ID Setting End");
      $result["msg"] = $result_clr[2];
      echo json_encode($result);
      exit;
    }
    $obj["Dec"]["active_id"] = (int)$_POST['id'];
    $obj["Dec"]["active_sp"] = (int)$obj["Dec"]["data"][$key]["show_pattern"];
    $obj["Dec"]["active_view"] = 0;
    writeSettingData($obj);
    $result["active"] = (int)$id;
    if ($isOnTwoWayFlg) {
      $paramTxtforTwoWayAudio[1] = "--kind=PE \"" . $command_path . "P2P-enc.sh " . $paramTxtforTwoWayAudio[1] . "\"";
      $result_twoway = doCommand($cmd, $paramTxtforTwoWayAudio[1]);
      if (!$result_twoway[0]) {
        $result["errnum"] = $result_twoway[2];
        $result["msg"] = "Two-way Audio:" . $result_twoway[3];
        LogOut("INFO", $_POST["type"] . " ID Setting End");
        echo json_encode($result);
        exit;
      }
    }

    $arrResult = array();
    //do command
    foreach ($paramTxt[1] as $param) {
      $param[1] = "--kind=" . $kind . $param[0] . " \"" . $command_path . $cmd_name . ".sh " . $param[1] . "\"";
      $result = doCommand($cmd, $param[1]);
      array_splice($result, 1, 0, $param[0]);
      array_push($arrResult, $result);
    }
    $decmsg = "";
    foreach ($arrResult as $decresult) {
      if (!$decresult[0] && $decresult[1] == "1" && $decresult[2] != "EC" && ($isOnTwoWayFlg && $result_twoway[0])) {
        $result_end = setBGDend("PE");
      }
      if (!$decresult[0]) {
        if ($obj["Dec"]["data"][$key]["show_pattern"] != 1) {
          $decmsg .= "<img src='$root/image/view_" . $decresult[1] . ".png' style='margin-right:10px;'>";
        }
        $decmsg .= $decresult[4] . "<br>";
      }
    }
    if ($decmsg == "") {
      $result = array("result"=>true, "errnum"=>0, "msg"=>$arrLang["message"]["start"]);
    } else {
      $result = array("result"=>false, "errnum"=>-2, "msg"=>$decmsg);
    }
  }
  //Log Write
  LogOut("INFO", "active ID Setting End");
  $result["active"] = $id;
  echo json_encode($result);
  exit;
}

///4分割表示時に指定viewを1画面表示する DEC専用
if($_POST["type"] == "selectView"){
  LogOut("INFO", "selectView Setting Start.---->ID:" . $id." View:".$_POST["view"]);
  $result = array("result"=>false, "errnum"=>-1, "msg"=>$arrLang["message"]["settingdata_invalid"]);
  //Active ID Setting
  $auto_disp_w = 0;
  $auto_disp_h = 0;
  $auto_disp_fps = 0;
  $tmp = (array)$obj["Dec"]["data"];
  $key = array_search($id, array_column($tmp, 'id'));
  //to check that id is settinged
  $mydata =  $tmp[$key];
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
    if($_POST["view"] == 1){
      if ($mydata["layer"][1]["a_codec"] != "none" && $mydata["layer"][1]["two_way_audio"] == "on") {
        $isOnTwoWayFlg = true;
        $paramTxtforTwoWayAudio = setP2PencForDec($_POST['id']);
      }
    }
  }else{
    $kind = "SC";
    $cmd_name = "SRT-clt";
    $paramTxt = SRT_clt($id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
  }
  if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
    LogOut("DEBUG","paramTxt[0]:".var_export($paramTxt[0],true));
    LogOut("DEBUG","isOnTwoWayFlg:".var_export($isOnTwoWayFlg));
    if($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0]){
      LogOut("DEBUG","paramTxtforTwoWayAudio[0]:".$paramTxtforTwoWayAudio[2]);
    }
    echo json_encode($result);
    LogOut("INFO", "selectView Setting End");
    exit;
  }
  
  //Background ALL Stop
  setBGDend();
  $obj["Dec"]["active_id"] = (int)$_POST['id'];
  $obj["Dec"]["active_view"] = (int)$_POST['view'];
  writeSettingData($obj);

  if ($isOnTwoWayFlg) {
    $paramTxtforTwoWayAudio[1] = "--kind=PE \"" . $command_path . "P2P-enc.sh " . $paramTxtforTwoWayAudio[1] . "\"";
    $result_twoway = doCommand($cmd, $paramTxtforTwoWayAudio[1]);
    if (!$result_twoway[0]) {
      $result["errnum"] = $result_twoway[2];
      $result["msg"] = "Two-way Audio:" . $result_twoway[3];
      LogOut("INFO", $_POST["type"] . " ID Setting End");
      echo json_encode($result);
      exit;
    }
  }
  //do command
  $viewParam =  array_values(array_filter($paramTxt[1], function($element) {
    return $element[0] === (int)$_POST["view"];
  }));
  $param = "--kind=" . $kind . $viewParam[0][0] . " \"" . $command_path . $cmd_name . ".sh " . $viewParam[0][1] . "\"";
  $param = preg_replace('/(--layer=)\d\b/', '${1}' . 0, $param);//--layer=0に変更
  $decresult = doCommand($cmd, $param);
  if (!$decresult[0] && $decresult[2] != "EC" && ($isOnTwoWayFlg && $result_twoway[0])) {
    $result_end = setBGDend("PE");
  }
  if (!$decresult[0]) {
    $result["msg"] = $decresult[3] ;
    $result["errnum"] = $decresult[2];
  }else{
    $result["result"] = true;
    $result["msg"] =$arrLang["message"]["start"];
    $result["errnum"] = 0;
  }
  LogOut("INFO", "selectView Setting End");
  echo json_encode($result);
  exit;
}
