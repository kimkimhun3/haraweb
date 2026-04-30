<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");

class Outstreams
{
  public $id = 0;
  public $label = "";
  public $v_codec = "";
  public $coding_mode = "";
  public $resolution = "";
  public $resolution_w = "";
  public $resolution_h = "";
  public $v_bitrate = "";
  public $v_bitrate_custom = "";
  public $v_framerate = "";
  public $a_codec = "";
  public $a_bitrate = "";
  public $a_bitrate_custom = "";
  public $intra_type = "";
  public $minq = "";
  public $paramcheckrtn =array();

  public function __construct($id=null,$rtn=null){
    if (!empty($id)) {
      $this->id = (int)$id;
      if (isset($rtn["desc"])) $this->label = $rtn["desc"];
      if(!isset($rtn["v_codec"]) || $rtn["v_codec"] === ""){
        throw new llcException(400, "Unsettled ID", "[ID:" . $id . "] is not set.");
      }
      if (isset($rtn["v_codec"])) $this->v_codec = $rtn["v_codec"];
      if (isset($rtn["coding_mode"])) $this->coding_mode = $rtn["coding_mode"];
      if (isset($rtn["resolution"])) $this->resolution = $rtn["resolution"];
      if (isset($rtn["resolution_w"])) $this->resolution_w = $rtn["resolution_w"];
      if (isset($rtn["resolution_h"])) $this->resolution_h = $rtn["resolution_h"];
      if (isset($rtn["v_bitrate"])) $this->v_bitrate = $rtn["v_bitrate"];
      if (isset($rtn["v_bitrate_custom"])) $this->v_bitrate_custom = $rtn["v_bitrate_custom"];
      if (isset($rtn["v_framerate"])) $this->v_framerate = $rtn["v_framerate"];
      if (isset($rtn["a_codec"])) $this->a_codec = $rtn["a_codec"];
      if (isset($rtn["a_bitrate"])) $this->a_bitrate = $rtn["a_bitrate"];
      if (isset($rtn["a_bitrate_custom"])) $this->a_bitrate_custom = $rtn["a_bitrate_custom"];
      if (isset($rtn["intra_type"])) $this->intra_type = $rtn["intra_type"];
      if (isset($rtn["minq"])) $this->minq = (int)$rtn["minq"];
      if ($this->resolution != "custom") {
        unset($this->resolution_w, $this->resolution_h);
      } else {
        $this->resolution_w = (int)$this->resolution_w;
        $this->resolution_h = (int)$this->resolution_h;
      }
      if ($this->v_bitrate != "custom") {
        unset($this->v_bitrate_custom);
      } else {
        $this->v_bitrate_custom = (int)$this->v_bitrate_custom;
      }
      if ($this->a_bitrate != "custom") {
        unset($this->a_bitrate_custom);
      } else {
        $this->a_bitrate_custom = (int)$this->a_bitrate_custom;
      }
      if ($this->v_codec == "none") {
        unset($this->coding_mode, $this->v_bitrate, $this->v_bitrate_custom, $this->resolution, $this->resolution_h, $this->resolution_w, $this->v_framerate);
      }
      if ($this->a_codec == "none") {
        unset($this->a_bitrate, $this->a_bitrate_custom);
      }
    }
  }
  public function getCommonVariable(){
    if(isset($this->label)){$member["label"] = $this->label;}
    $member["v_codec"] = $this->v_codec;
    if(isset($this->coding_mode)){$member["coding_mode"] = $this->coding_mode;}
    if(isset($this->resolution)){$member["resolution"] = $this->resolution;}
    if(isset($this->resolution_w)){$member["resolution_w"] = $this->resolution_w;}
    if(isset($this->resolution_h)){$member["resolution_h"] = $this->resolution_h;}
    if(isset($this->v_bitrate)){$member["v_bitrate"] = $this->v_bitrate;}
    if(isset($this->v_bitrate_custom)){$member["v_bitrate_custom"] = $this->v_bitrate_custom;}
    if(isset($this->v_framerate)){$member["v_framerate"] = $this->v_framerate;}
    $member["a_codec"] = $this->a_codec;
    if(isset($this->a_bitrate)){$member["a_bitrate"] = $this->a_bitrate;}
    if(isset($this->a_bitrate_custom)){$member["a_bitrate_custom"] = $this->a_bitrate_custom;}
    return $member;
  }
  public function getCommonVariable2(){
    $member["intra_type"] = $this->intra_type;
    $member["minq"] = $this->minq;
    return $member;
  }
  public function set_id_p2p($id)
  {
    if (!is_int($id) || !numberCheck($id, 1, 4)) {
      return array("id", "must be 1-4.");
    } else {
      $this->id = $id;
    }
  }
  public function set_id_rtsp($id)
  {
    if (!is_int($id) || !numberCheck($id, 11, 12)) {
      return array("id", "must be 11-12.");
    } else {
      $this->id = $id;
    }
  }
  public function set_id_srt($id)
  {
    if (!is_int($id) || !numberCheck($id, 21, 22)) {
      return array("id", "must be 21-22.");
    } else {
      $this->id = $id;
    }
  }
  public function set_label($label){
    global $arrLang_en;
    if(mb_strlen($label, 'UTF-8') > 16){
      return array("label", $arrLang_en["validation"]["string16"]);
    }
    $this->label = htmlspecialchars($label,ENT_QUOTES,'UTF-8');
  }
  public function set_v_codec($v_codec)
  {
    global $arrEncVCodec;
    if (in_array($v_codec, $arrEncVCodec,true)) {
      $this->v_codec = $v_codec;
    } else {
      return array("v_codec", "The following strings can be specified:" . implode(",", $arrEncVCodec));
    }
  }
  public function set_coding_mode($coding_mode)
  {
    if($this->v_codec == "none"){
      return;
    }
    global $arr_coding_mode;
    if (!in_array($coding_mode, $arr_coding_mode,true)) {
      return array("coding_mode", "The following strings can be specified:" . implode(",", $arr_coding_mode));
    }
    $this->coding_mode = $coding_mode;
  }
  public function set_resolution($hdmi_in, $resolution)
  {
    global $arrEncVCodec, $arrResolution_3840, $arrResolution_1920;
    if($hdmi_in == "auto"){
      $this->resolution = "auto";
      return;
    }
    if($this->v_codec == "none"){
      return;
    }
    
    $arrReso = array("auto");
    if ($hdmi_in == "3840") {
      $arrReso = $arrResolution_3840;
    } else if ($hdmi_in == "1920") {
      $arrReso = $arrResolution_1920;
    }
    if (!in_array($resolution, $arrReso,true)) {
      return array("resolution", "The following strings can be specified:" . implode(",", $arrReso));
    } 
    $this->resolution = $resolution;
  }
  public function set_resolution_w($hdmi_in_w, $resolution_w)
  {
    if($this->v_codec == "none"){
      return;
    }
    if($this->resolution != "custom"){
      return;
    }
    if (!is_int($resolution_w) || !numberCheck($resolution_w, 128, $hdmi_in_w) || $resolution_w % 32 != 0) {
      return array("resolution_w", "must be between 128 and $hdmi_in_w");
    } else {
      $this->resolution_w = (int)$resolution_w;
    }
  }
  public function set_resolution_h($hdmi_in_h, $resolution_h)
  {
    if($this->v_codec == "none"){
      return;
    }
    if($this->resolution != "custom"){
      return;
    }
    if (!is_int($resolution_h) || !numberCheck($resolution_h, 90, $hdmi_in_h) || $resolution_h % 2 != 0) {
      return array("resolution_h", "must be between 90 and $hdmi_in_h");
    } else {
      $this->resolution_h = (int)$resolution_h;
    }
  }
  public function set_v_bitrate($v_bitrate)
  {
    if($this->v_codec == "none"){
      return;
    }
    global $arrVBit;
    if (in_array($v_bitrate, $arrVBit)) {
      if ($v_bitrate == "custom") {
        $this->v_bitrate = $v_bitrate;
      } else {
        $this->v_bitrate = (int)$v_bitrate;
        $this->v_bitrate = (string)$this->v_bitrate;
      }
    } else {
      return array("v_bitrate", "The following strings can be specified:" . implode(",", $arrVBit));
    }
  }
  public function set_v_bitrate_custom($v_bitrate_custom)
  {
    if($this->v_codec == "none"){
      return;
    }
    if($this->v_bitrate != "custom"){
      return;
    }
    global $arrLang_en;
    if (!is_int($v_bitrate_custom) || !numberCheck($v_bitrate_custom, 20, 25000)) {
      return array("v_bitrate_custom", $arrLang_en["validation"]["vbit"]);
    }
    $this->v_bitrate_custom = (int)$v_bitrate_custom;
  }
  public function set_v_framerate($fps, $v_framerate)
  {
    if($this->v_codec == "none"){
      return;
    }
    global $arrFps_25, $arrFps_30, $arrFps_50, $arrFps_60,$arrFps_under1;
    if($fps == "auto"){
      $this->v_framerate = "auto";
    }else{
      $arrFps = array("auto");
      if ($fps == "25") {
        $arrFps = $arrFps_25;
      } else if ($fps == "30") {
        $arrFps = $arrFps_30;
      } else if ($fps == "50" || $fps == "50i") {
        $arrFps = $arrFps_50;
      } else if ($fps == "60" || $fps == "60i") {
        $arrFps = $arrFps_60;
      }
      if($this->coding_mode == "lfn" && $v_framerate != "auto"){
        return array("v_framerate", "When coding_mode is 'lfn', only auto can be set.");
      }
      /*if($this->a_codec != "none" && in_array($v_framerate,$arrFps_under1,true)){
        return array("v_framerate", "When a_codec is not 'none', fps below 1 cannot be set.");
      }*/
      if ($v_framerate === "auto" || (is_numeric($v_framerate) && in_array((int)$v_framerate, $arrFps, true)) || in_array($v_framerate,$arrFps_under1,true)) {
        $this->v_framerate = (string)$v_framerate;
      } else {
        return array("v_framerate", "The following strings can be specified: " . implode(",", array_merge($arrFps, $arrFps_under1)));
      }
    }
  }
  public function set_a_codec($a_codec)
  {
    global $arrACodec,$arrFps_under1;
    if ($this->v_codec == "none" && $a_codec == "none") {
      return array("a_codec", "must not be 'none' when v_codec is 'none'.");
    }
    if(in_array($this->v_framerate,$arrFps_under1,true)){
      if($a_codec != "none"){
        return array("a_codec", "can not use when v_framerate is less than or equal to 1.");
      }
    }
    if (in_array($a_codec, $arrACodec,true)) {
      $this->a_codec = $a_codec;
    } else {
      return array("a_codec", "The following strings can be specified:" . implode(",", $arrACodec));
    }
  }
  public function set_a_bitrate($a_bitrate)
  {
    if($this->a_codec == "none"){
      return;
    }
    global $arrABit_Opus, $arrABit_AAC;
    $arrAbit = $arrABit_Opus;
    if ($this->a_codec == "aac") {
      $arrAbit = $arrABit_AAC;
    }else{
      if($this->id < 5){
        array_unshift($arrAbit,8);
      }
    }
    if (in_array($a_bitrate, $arrAbit)) {
      if ($a_bitrate == "custom") {
        $this->a_bitrate = $a_bitrate;
      } else {
        $this->a_bitrate = (int)$a_bitrate;
        $this->a_bitrate = (string)$this->a_bitrate;
      }
    } else {
      return array("a_bitrate", "The following strings can be specified:" . implode(",", $arrAbit));
    }
  }
  public function set_a_bitrate_custom($a_bitrate_custom)
  {
    if($this->a_codec == "none"){
      return;
    }
    if($this->a_bitrate != "custom"){
      return;
    }
    global $arrLang_en;
    if (!is_int($a_bitrate_custom) || !abitValueCheck($a_bitrate_custom, $this->a_codec, true)) {
      return array("a_bitrate_custom", $arrLang_en["validation"]["avit"]);
    }
    $this->a_bitrate_custom = (int)$a_bitrate_custom;
  }
  public function set_intra_type($intra_type)
  {
    global $arrIntra;
    if (in_array($intra_type, $arrIntra,true)) {
      $this->intra_type = $intra_type;
    } else {
      return array("intra_type", "The following strings can be specified:" . implode(",", $arrIntra));
    }
  }
  public function set_minq($minq)
  {
    global $arrLang_en;
    if (!is_int($minq) || !numberCheck($minq, 0, 51)) {
      return array("minq", $arrLang_en["validation"]["minq"]);
    }
    $this->minq = (int)$minq;
  }
  function set_address1($address,$child)
  {
    global $arrLang_en;
    if (strlen($address) > 32) {
      return array("address1", $arrLang_en["validation"]["string32"]);
    }
    if (validateIPorDomain($address)) {
      $child->address1 = $address;
    } else {
      return array("address1", $arrLang_en["validation"]["ip_domain"]);
    }
  }
  function set_multiple_delivery($multiple_delivery,$child)
  {
    if ($multiple_delivery === true || $multiple_delivery === false) {
      $child->multiple_delivery = $multiple_delivery;
    } else {
      return array("multiple_delivery", "must be true or false.");
    }
  }
  function set_dport1($dport,$child)
  {
    global $arrLang_en;
    if (!is_int($dport) || !portValueCheck($dport, true)) {
      return array("dport1", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
    }
    $child->dport1 = (int)$dport;
  }
  function set_storage_file($storage_file,$child)
  {
    global $arrStorage,$arrFps_under1;
    if (!in_array($storage_file, $arrStorage)) {
      return array("storage_file", "The following strings can be specified:" . implode(",", $arrStorage));
    }
    if(in_array($this->v_framerate,$arrFps_under1,true)){
      if($storage_file != "off"){
        return array("storage_file", "must be 'off' when v_framerate is less than or equal to 1.");
      }
    }
    if ($this->intra_type == "slice") {
      if ($storage_file != "off") {
        return array("storage_file", "must be 'off' when intra_type is 'slice'.");
      }
    }
    $child->storage_file =(string)$storage_file;
  }
  function set_storage_path($storage_path,$child)
  {
    if ($child->storage_file != "off" && $storage_path === "") {
      return array("storage_path", "need a path.");
    }
    $child->storage_path = $storage_path;
  }
  function set_ip_dscp($ip_dscp,$child)
  {
    global $arrLang_en;
    if (!is_int($ip_dscp) || !numberCheck($ip_dscp, 0, 63)) {
      return array("ip_dscp", $arrLang_en["validation"]["dscp"]);
    }
    $child->ip_dscp = (int)$ip_dscp;
  }
  function set_ttl($ttl,$child)
  {
    global $arrLang_en;
    if (!is_int($ttl) || !numberCheck($ttl, 1, 255)) {
      return array("ttl", $arrLang_en["validation"]["ttl"]);
    }
    $child->ttl = (int)$ttl;
  }
  function set_address2($address,$child)
  {
    global $arrLang_en;
    if ($child->multiple_delivery === true) {
      if (strlen($address) > 32) {
        return array("address2", $arrLang_en["validation"]["string32"]);
      }
      if (validateIPorDomain($address)) {
        $child->address2 = $address;
      } else {
        return array("address2", $arrLang_en["validation"]["ip_domain"]);
      }
    }
  }
  function set_dport2($dport,$child)
  {
    global $arrLang_en;
    if ($child->multiple_delivery === true) {
      if (is_int($dport) && portValueCheck($dport, true)) {
        $child->dport2 = (int)$dport;
      } else {
        return array("dport2", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
      }
    }
  }
  function set_address_port3($address, $dport,$child)
  {
    global $arrLang_en;
    if ($child->multiple_delivery === true) {
      if($address === "" && $dport === ""){
        $child->dport3 = "";
        $child->address3 = "";
        return;
      }
      if (($address !== "" && $dport === "") || ($address === "" && $dport !== "")) {
        return array("address3 and dport3", "need both.");
      }
      if (strlen($address) > 32) {
        return array("address3", $arrLang_en["validation"]["string32"]);
      }
      if (validateIPorDomain($address)) {
        $child->address3 = $address;
      } else {
        return array("address3", $arrLang_en["validation"]["ip_domain"]);
      }
      if (is_int($dport) && portValueCheck($dport, true)) {
        $child->dport3 = (int)$dport;
      } else {
        return array("dport3", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
      }
    }
  }
  function set_address_port4($address, $dport,$child)
  {
    global $arrLang_en;
    if ($child->multiple_delivery === true) {
      if($address === "" && $dport === ""){
        $child->dport4 = "";
        $child->address4 = "";
        return;
      }
      if (($address !== "" && $dport === "") || ($address === "" && $dport !== "")) {
        return array("address4 and dport4", "need both.");
      }
      if (strlen($address) > 32) {
        return array("address4", $arrLang_en["validation"]["string32"]);
      }
      if (validateIPorDomain($address)) {
        $child->address4 = $address;
      } else {
        return array("address4", $arrLang_en["validation"]["ip_domain"]);
      }
      if (!is_int($dport) || !portValueCheck($dport, true)) {
        return array("dport4", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
      }
      $child->dport4 = (int)$dport;
    }
  }
  function set_ts_alignment($ts_alignment,$child)
  {
    global $arrTsAlignment;
    if (!is_int($ts_alignment) || !in_array($ts_alignment, $arrTsAlignment,true)) {
      return array("ts_alignment", "The following strings can be specified:" . implode(",", $arrTsAlignment));
    }
    $child->ts_alignment = (int)$ts_alignment;
  }
  function check_start_id($start_id,$num){
    if (!is_int($start_id) || (!numberCheck($start_id, 0, 4) && !numberCheck($start_id, 11, 12) && !numberCheck($start_id, 21, 22))) {
      return array("start_id".$num, "must be 0-4,11-12,21-22.");
    }
    if($start_id > 0){
      $rtn = readSettingData("id", $start_id);
      if($rtn["v_codec"] === ""){
        return array("start_id".$num,"[ID:" . $start_id . "] is not set.");
      }
    }
  }
  function check_active_id($id){
    if (!is_int($id) || (!numberCheck($id, 0, 4) && !numberCheck($id, 11, 12) && !numberCheck($id, 21, 22))) {
      return array("id", "must be 0-4,11-12,21-22.");
    }
  }
  public function getResoFps(){
    $inputInfo = getDevCtl();
    $reso = "auto";
    $reso_h = "2160";
    $fps = "auto";
    if ($inputInfo["status"]) {
      if (in_array($inputInfo["fps"], array("25", "30", "50", "i50", "60", "i60"))) {
        $fps = $inputInfo["fps"];
      }
      if (in_array($inputInfo["width"], array(1920, 3840))) {
        $reso = $inputInfo["width"];
        $reso_h = $inputInfo["height"];
      }
    }
    return array($reso,$reso_h,$fps);
  }

  public function checkParam($put){
    $reso = $this->getResoFps();
    $this->paramcheckrtn[] = $this->set_label($put["label"] ?? "");
    $this->paramcheckrtn[] = $this->set_v_codec($put["v_codec"] ?? "");
    $this->paramcheckrtn[] = $this->set_coding_mode($put["coding_mode"] ?? "");
    $this->paramcheckrtn[] = $this->set_resolution($reso[0], $put["resolution"] ?? "");
    $this->paramcheckrtn[] = $this->set_resolution_w($reso[0], $put["resolution_w"] ?? "");
    $this->paramcheckrtn[] = $this->set_resolution_h($reso[1], $put["resolution_h"] ?? "");
    $this->paramcheckrtn[] = $this->set_v_bitrate($put["v_bitrate"] ?? "");
    $this->paramcheckrtn[] = $this->set_v_bitrate_custom($put["v_bitrate_custom"] ?? "");
    $this->paramcheckrtn[] = $this->set_v_framerate($reso[2], $put["v_framerate"] ?? "");
    $this->paramcheckrtn[] = $this->set_a_codec($put["a_codec"] ?? "");
    $this->paramcheckrtn[] = $this->set_a_bitrate($put["a_bitrate"] ?? "");
    $this->paramcheckrtn[] = $this->set_a_bitrate_custom($put["a_bitrate_custom"] ?? "");
    
    $this->paramcheckrtn[] = $this->set_minq($put["minq"] ?? "");
  }
  public function writeSettings($key,&$obj){
    $obj["Enc"]["data"][$key]["desc"] = $this->label;
    $obj["Enc"]["data"][$key]["v_codec"] = $this->v_codec;
    if ($this->v_codec != "none") {
      $obj["Enc"]["data"][$key]["coding_mode"] = $this->coding_mode;
      $obj["Enc"]["data"][$key]["resolution"] = $this->resolution;
      if ($this->resolution == "custom") {
        $obj["Enc"]["data"][$key]["resolution_w"] = (int)$this->resolution_w;
        $obj["Enc"]["data"][$key]["resolution_h"] = (int)$this->resolution_h;
      }
      $obj["Enc"]["data"][$key]["v_bitrate"] = $this->v_bitrate;
      if ($this->v_bitrate == "custom") {
        $obj["Enc"]["data"][$key]["v_bitrate_custom"] = (int)$this->v_bitrate_custom;
      }
      $obj["Enc"]["data"][$key]["v_framerate"] = $this->v_framerate;
    }
    $obj["Enc"]["data"][$key]["a_codec"] = $this->a_codec;
    if ($this->a_codec != "none") {
      $obj["Enc"]["data"][$key]["a_bitrate"] = $this->a_bitrate;
      if ($this->a_bitrate == "custom") {
        $obj["Enc"]["data"][$key]["a_bitrate_custom"] = (int)$this->a_bitrate_custom;
      }
    }
    $obj["Enc"]["data"][$key]["intra_type"] = $this->intra_type;
    $obj["Enc"]["data"][$key]["minq"] = (int)$this->minq;
  }
  public function checkCollectId($id){
    $run_status = checkStatus($id);
    if(!$run_status){
      return array("id","The following strings can be specified: 1,2,3,4,11,12,21,22");
    }
  }
}
