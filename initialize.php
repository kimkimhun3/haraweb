<?php
$shell_path = '/shell/';
$protofolder1 = "/media/card/setting_1";
$protofolder2 = "/media/card/setting_2";
$realfolder1 = "/media/sd-mmcblk0p6";
$realfolder2 = "/media/sd-mmcblk0p7";

//wait to use a command
shell_exec("sudo " . $shell_path . "RDY-wait.sh");
shell_exec("sudo " . $shell_path . "LOG-out.sh --exe=fix --log=\"[WEB][INFO][Initialize] ------------------------------START---------------------------------\"");

//Check the machine type
exec("sudo " . $shell_path . "ENV-get.sh", $arr, $res);
$type = 0;
if ($res == 0) {
  $rtn = array_values(preg_split("/ /", $arr[0]));
  if (count($rtn) > 1) {
    $type = $rtn[1];
  }
}

shell_exec("sudo echo " . $type . " > /usr/share/apache2/default-site/htdocs/4kllc/type.txt");

$folder1 = $realfolder1;
$folder2 = $realfolder2;
if ($type == 0) {
  $folder1 = $protofolder1;
  $folder2 = $protofolder2;
}
$param = "--file=" . $folder1 . "," . $folder2;
shell_exec("sudo " . $shell_path . "SETTING-get.sh " . $param);

if (file_exists("C:/xampp/htdocs/debug.txt")) {
  require_once "./function/encdeccommand.php";
} else {
  require_once '/usr/share/apache2/default-site/htdocs/4kllc/function/encdeccommand.php';
}
LogOut("INFO", "[Initialize] ENV-type :" . $type);
LogOut("INFO", "[Initialize] Shell Path :" . $command_path);
LogOut("INFO", "[Initialize] Application File Path :" . $setting_filepath);

//get a mode type(1:encord,0:decord)
$modeType = getSWread();

//get Version and submode
$submode = setSubMode($modeType);
$startType = 0;
if($submode == "ME"){
  if($modeType == "Enc"){
    $startType = 1;
  }
  $modeType = "Enc";
}
LogOut("INFO", "[Initialize] Mode Type :" . $modeType);
LogOut("INFO", "[Initialize] Submode :" . $submode);

$obj = getSettingData();

//get start id
$start_id = 0;
if($submode == "ME"){
  $result_led = setLed();
  if($startType == 1){
    $start_id = $obj["Enc"]["start_id"];
  }else{
    $start_id = $obj["Enc"]["start_id2"];
  }
}else{
  $start_id = $obj[$modeType]["start_id"];
}
LogOut("INFO", "[Initialize] StartID :" . $start_id);

//set a setting for display in Dec
if ($modeType == "Dec") {
  $result = setDevCtl();
}

//set a setting for network
$result = setNetwork($modeType);

//set a setting for ipfilter
$result = setIpfilter();

//DDNS
if (array_key_exists('ddns', $obj[$modeType]["network"])) {
  if ($obj[$modeType]["network"]["ddns"] > 0) {
    $result_ddns = setDDNS($modeType);
  }
}
//SNMP
if (!array_key_exists('snmp', $obj[$modeType]["network"]) || ($obj[$modeType]["network"]["snmp"] != true && $obj[$modeType]["network"]["snmp"] != false)) {
  $obj[$modeType]["network"]["snmp"] = false;
}
$result_snmp = setSNMP($modeType);

//ENC or DEC
if ($submode == "" || $submode == "ME") {
  $active_id = 0;
  //Active Enc or Dec!
  if ($start_id != 0) {
    $tmp = $obj[$modeType]["data"];
    $key = array_search($start_id, array_column($obj[$modeType]["data"], 'id'));
    //to check that id is settinged
    $mydata =  $tmp[$key];
    $cmd = "BGD-run";
    $paramTxt = array(false, "invalid data");
    $isOnTwoWayFlg = false;
    $paramTxtforTwoWayAudio = array(false, "invalid data");
    $active_sp = 1;
    if ($modeType == "Enc") {
      if ($start_id < 10) {
        $kind = "PE";
        if (!array_key_exists("format", $mydata)) {
          $mydata["format"] = "rtp";
        }
        if ($mydata["format"] == "ts") {
          $cmd_name = "TS2-enc";
          $paramTxt = TS2_enc($start_id);
        } else {
          $cmd_name = "P2P-enc";
          $paramTxt = P2P_enc($start_id);
          if (array_key_exists('a_codec', $mydata) && $mydata["a_codec"] != "none"){
            if (array_key_exists('two_way_audio', $mydata) && $mydata["two_way_audio"] == "on") {
              $isOnTwoWayFlg = true;
              $paramTxtforTwoWayAudio = setP2PdecForEnc($start_id);
            }
          }
        }
      } else if ($start_id < 20) {
        $kind = "RS";
        $cmd_name = "RTSP-srv";
        $paramTxt = RTSP_srv($start_id);
      } else if ($start_id < 30) {
        $kind = "SS";
        $cmd_name = "SRT-srv";
        $paramTxt = SRT_srv($start_id);
      } else if ($start_id < 40) {
        $kind = "WR";
        $cmd_name = "Webrtc-enc";
        $paramTxt = Webrtc_enc($start_id);
      } 
      
      if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
        LogOut("ERROR", "[ID:$start_id]Setting Data is invalid");
      } else {
        $active_id = $start_id;
        if ($isOnTwoWayFlg) {
          $paramTxtforTwoWayAudio[1] = "--kind=PD1 \"" . $command_path . "P2P-dec.sh " . $paramTxtforTwoWayAudio[1] . "\"";
          $result_twoway = doCommand($cmd, $paramTxtforTwoWayAudio[1]);
        }
        if (($isOnTwoWayFlg && $result_twoway[0]) || !$isOnTwoWayFlg) {
          $paramTxt[1] = "--kind=" . $kind .  " \"" . $command_path . $cmd_name . ".sh " . $paramTxt[1] . "\"";
          $result_enc = doCommand($cmd, $paramTxt[1]);
          if (!$result_enc[0] && $result_enc[1] != "EC" && $isOnTwoWayFlg) {
            $result_end = setBGDend("PD");
          }
        }
      }
    } else if ($modeType == "Dec") {
      $auto_disp_w = 0;
      $auto_disp_h = 0;
      $auto_disp_fps = 0;
      if (array_key_exists('display_setup', $obj["Dec"]) && $obj["Dec"]["display_setup"] == "auto") {
        $monidata = getMonists();
        if ($monidata[0] && $monidata[2] != "--") {
          $auto_disp_w = $monidata[2];
          $auto_disp_h = $monidata[3];
          $auto_disp_fps = $monidata[4];
        }
      }
      if ($start_id < 10) {
        $kind = "PD";
        $cmd_name = "P2P-dec";
        $paramTxt = P2P_dec($start_id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
        $num = 0;
        if ($mydata["show_pattern"] == 4) {
          $num = 1;
        }
        if(array_key_exists("a_codec", $mydata["layer"][$num]) && $mydata["layer"][$num]["a_codec"] != "none"){
          if (array_key_exists("two_way_audio", $mydata["layer"][$num]) && $mydata["layer"][$num]["two_way_audio"] == "on") {
            $isOnTwoWayFlg = true;
            $paramTxtforTwoWayAudio = setP2PencForDec($start_id);
          }
        }
      } else if ($start_id < 30) {
        $kind = "SC";
        $cmd_name = "SRT-clt";
        $paramTxt = SRT_clt($start_id, $auto_disp_w, $auto_disp_h, $auto_disp_fps);
      }
      if (!$paramTxt[0] || ($isOnTwoWayFlg && !$paramTxtforTwoWayAudio[0])) {
        LogOut("ERROR", "[ID:$start_id]Setting Data is invalid");
      } else {
        $active_id = $start_id;
        $obj["Dec"]["active_sp"] = $mydata["show_pattern"];
        if ($isOnTwoWayFlg) {
          $paramTxtforTwoWayAudio[1] = "--kind=PE \"" . $command_path . "P2P-enc.sh " . $paramTxtforTwoWayAudio[1] . "\"";
          $result_twoway = doCommand($cmd, $paramTxtforTwoWayAudio[1]);
          if (!$result_twoway[0]) {
            LogOut("ERROR", "Two Way Audio ERROR!!!");
          }
        }
        if (!$isOnTwoWayFlg || ($isOnTwoWayFlg && $result_twoway[0])) {
          //do command
          foreach ($paramTxt[1] as $param) {
            $param[1] = "--kind=" . $kind . $param[0] . " \"" . $command_path . $cmd_name . ".sh " . $param[1] . "\"";
            $result = doCommand($cmd, $param[1]);
          }
        }
      }
    }
  }

  //Update $active_id 
  $obj[$modeType]["active_id"] = (int)$active_id;
} else if ($submode == "GM") {
  $start = $obj["GM"]["start"];
  if ($start != null && $start) {
    LogOut("INFO", "[Initialize] GM Start : true");
    $result = goTsEnc();
  }
}

////////udp tunneling 2023/08/04 //////
if (!array_key_exists("tnludp", $obj)) {
  initialize_tnludp(false);
}
$tnlsts = getTNLsts();
$tnludp_active = $obj["tnludp"]["start"];
foreach ($tnludp_active as $key => $value) {
  if($key+1 <= $tnlsts["ch"]){
    if ($value == 1) {
      $result_tnludp = tnl_run_ch($key + 1);
    }
  }
}

if($modeType == "Enc"){
  $obj["Enc"]["input_id"] = (int)$obj[$modeType]["input_id"];
}else{
  $obj["Dec"]["active_view"] = 0;
  $obj["Dec"]["output_id"] = (int)$obj[$modeType]["output_id"];
  $obj["Dec"]["audio_volume"] = (int)$obj[$modeType]["audio_volume"];
  if(!array_key_exists("backcolor",$obj["Dec"])){
    $obj["Dec"]["backcolor"] = 1;
  }else{
    $obj["Dec"]["backcolor"] = (int)$obj["Dec"]["backcolor"];
  }
}

///////////////////////////////////////
$write_result = writeSettingData($obj);
//Log
LogOut("INFO", "[Initialize] --------------------------------END--------------------------------");
exit;
