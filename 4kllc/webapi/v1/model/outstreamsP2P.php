<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");
require_once(dirname(__FILE__) . "/../model/outstreams.php");
class noData
{
  public $id;
  function __construct($id = 1)
  {
    $this->id = $id;
  }
}

class OutstreamsP2P extends Outstreams
{
  public $format = "rtp";
  public $two_way_audio = "off";
  public $two_way_ip_multi = false;
  public $two_way_ip = "";
  public $two_way_port = "";
  public $two_way_latency = 30;
  public $two_way_volume = 100;
  public $multiple_delivery = false;
  public $address1 = "";
  public $dport1 = "";
  public $sport = "";
  public $address2 = "";
  public $dport2 = "";
  public $address3 = "";
  public $dport3 = "";
  public $address4 = "";
  public $dport4 = "";
  public $function = 0;
  public $cngc = "off";
  public $encryption = false;
  public $ip_dscp = 0;
  public $ttl = 1;
  public $minq = 0;
  public $rtp_mtu = 1400;
  public $intra_cycle = 1.5;
  public $roi1_area = "";
  public $roi1_quality = 1;
  public $roi2_area = "";
  public $roi2_quality = 1;
  public $roi3_area = "";
  public $roi3_quality = 1;
  public $storage_file = "off";
  public $storage_path = "";
  function __construct($id = null)
  {
    if (!empty($id)) {
      $rtn = readSettingData("id", $id);
      parent::__construct($id,$rtn);
      if($this->v_codec === ""){
        return;
      }
      if (isset($rtn["two_way_audio"])) {
        if ($rtn["two_way_audio"] === "on") {
          $this->two_way_audio = true;
        } else {
          $this->two_way_audio = false;
        }
      }
      if (isset($rtn["format"])) $this->format = $rtn["format"];
      if (isset($rtn["two_way_ip_multi"])) $this->two_way_ip_multi = $rtn["two_way_ip_multi"];
      if (isset($rtn["two_way_ip"])) $this->two_way_ip = $rtn["two_way_ip"];
      if (isset($rtn["two_way_port"])) $this->two_way_port = (int)$rtn["two_way_port"];
      if (isset($rtn["two_way_latency"])) $this->two_way_latency = (int)$rtn["two_way_latency"];
      if (isset($rtn["two_way_volume"])) $this->two_way_volume = (int)$rtn["two_way_volume"];
      if (isset($rtn["multiple_delivery"])) $this->multiple_delivery = (bool)$rtn["multiple_delivery"];
      if (isset($rtn["ip1_ipaddress"])) $this->address1 = $rtn["ip1_ipaddress"];
      if (isset($rtn["ip1_dport"])) $this->dport1 = (int)$rtn["ip1_dport"];
      if (isset($rtn["ip1_sport"])) {
        if(isIntegerLike($rtn["ip1_sport"])){
          $this->sport = (int)$rtn["ip1_sport"];
        }
      }
      if (isset($rtn["ip2_ipaddress"])) $this->address2 = $rtn["ip2_ipaddress"];
      if (isset($rtn["ip2_dport"])){
        if(isIntegerLike($rtn["ip2_dport"])){
          $this->dport2 = (int)$rtn["ip2_dport"];
        }
      } 
      if (isset($rtn["ip3_ipaddress"])) $this->address3 = $rtn["ip3_ipaddress"];
      if (isset($rtn["ip3_dport"])){
        if(isIntegerLike($rtn["ip3_dport"])){
          $this->dport3 = (int)$rtn["ip3_dport"];
        }
      } 
      if (isset($rtn["ip4_ipaddress"])) $this->address4 = $rtn["ip4_ipaddress"];
      if (isset($rtn["ip4_dport"])){
        if(isIntegerLike($rtn["ip4_dport"])){
          $this->dport4 = (int)$rtn["ip4_dport"];
        }
      } 
      if (isset($rtn["function"])) $this->function = (int)$rtn["function"];
      if (isset($rtn["cngc"])) $this->cngc = $rtn["cngc"];
      if (isset($rtn["encryption"])) {
        if ($rtn["encryption"] == "on") {
          $this->encryption = true;
        } else {
          $this->encryption = false;
        }
      }
      if (isset($rtn["ip_dscp"])) $this->ip_dscp = (int)$rtn["ip_dscp"];
      if (isset($rtn["rtp_mtu"])) $this->rtp_mtu = (int)$rtn["rtp_mtu"];
      if (isset($rtn["ttl"])) $this->ttl = (int)$rtn["ttl"];
      if (isset($rtn["intra_cycle"])) $this->intra_cycle = $rtn["intra_cycle"];
      if (isset($rtn["roi1_area"])) $this->roi1_area = $rtn["roi1_area"];
      if (isset($rtn["roi2_area"])) $this->roi2_area = $rtn["roi2_area"];
      if (isset($rtn["roi3_area"])) $this->roi3_area = $rtn["roi3_area"];
      if (isset($rtn["roi1_quality"])) $this->roi1_quality = (int)$rtn["roi1_quality"];
      if (isset($rtn["roi2_quality"])) $this->roi2_quality = (int)$rtn["roi2_quality"];
      if (isset($rtn["roi3_quality"])) $this->roi3_quality = (int)$rtn["roi3_quality"];
      if (isset($rtn["storage_file"])) $this->storage_file = $rtn["storage_file"];
      if (isset($rtn["storage_path"])) $this->storage_path = $rtn["storage_path"];
      if ($this->storage_file == "off") {
        unset($this->storage_path);
      }
      if ($this->multiple_delivery === false) {
        if($this->sport === ""){
          unset($this->sport);
        }
        unset($this->address2, $this->dport2, $this->address3, $this->dport3, $this->address4, $this->dport4);
      } else {
        unset($this->sport);
        if ($this->dport2 !== "") {
          $this->dport2 = (int)$this->dport2;
        } else {
          unset($this->dport2, $this->address2);
        }
        if ($this->dport3 !== "") {
          $this->dport3 = (int)$this->dport3;
        } else {
          unset($this->dport3, $this->address3);
        }
        if ($this->dport4 !== "") {
          $this->dport4 = (int)$this->dport4;
        } else {
          unset($this->dport4, $this->address4);
        }
      }
      if ($this->intra_type == "slice") {
        unset($this->intra_cycle);
      }
      if ($this->roi1_area === "") {
        unset($this->roi1_area);
        unset($this->roi1_quality);
      }
      if ($this->roi2_area === "") {
        unset($this->roi2_area);
        unset($this->roi2_quality);
      }
      if ($this->roi3_area === "") {
        unset($this->roi3_area);
        unset($this->roi3_quality);
      }
      if (!$this->two_way_ip_multi) {
        unset($this->two_way_ip);
      }
      if ($this->two_way_audio === false) {
        unset($this->two_way_ip, $this->two_way_ip_multi, $this->two_way_port, $this->two_way_latency, $this->two_way_volume);
      }
      if (!($this->intra_type == "cframe" || $this->intra_type == "vframe")) {
        unset($this->intra_cycle);
      }
      if($this->a_codec == "none"){
        unset($this->two_way_audio);
      }
    }
  }
  public function getVariable(){
    $common = $this->getCommonVariable();
    $common2 = $this->getCommonVariable2();
    $member = array();
    $member["id"] = $this->id;
    $member["label"] = $this->label;
    $member["format"] = $this->format;
    $member = array_merge($member, $common);
    if(isset($this->two_way_audio)){$member["two_way_audio"] = $this->two_way_audio;}
    if(isset($this->two_way_ip_multi)){$member["two_way_ip_multi"] = $this->two_way_ip_multi;}
    if(isset($this->two_way_ip)){$member["two_way_ip"] = $this->two_way_ip;}
    if(isset($this->two_way_port)){$member["two_way_port"] = $this->two_way_port;}
    if(isset($this->two_way_latency)){$member["two_way_latency"] = $this->two_way_latency;}
    if(isset($this->two_way_volume)){$member["two_way_volume"] = $this->two_way_volume;}
    $member["multiple_delivery"] = $this->multiple_delivery;
    $member["address1"] = $this->address1;
    $member["dport1"] = $this->dport1;
    if(isset($this->sport))$member["sport"] = $this->sport;
    if(isset($this->address2)){$member["address2"] = $this->address2;}
    if(isset($this->dport2)){$member["dport2"] = $this->dport2;}
    if(isset($this->address3)){$member["address3"] = $this->address3;}
    if(isset($this->dport3)){$member["dport3"] = $this->dport3;}
    if(isset($this->address4)){$member["address4"] = $this->address4;}
    if(isset($this->dport4)){$member["dport4"] = $this->dport4;}
    $member["function"] = $this->function;
    if($this->cngc === false){
      $this->cngc = "off";
    }else if($this->cngc === true){
      $this->cngc = "on4";
    }
    $member["cngc"] = $this->cngc;
    $member["encryption"] = $this->encryption;
    $member["ip_dscp"] = $this->ip_dscp;
    $member["ttl"] = $this->ttl;
    $member = array_merge($member, $common2);
    $member["rtp_mtu"] = $this->rtp_mtu;
    if(isset($this->intra_cycle))$member["intra_cycle"] = $this->intra_cycle;
    if(isset($this->roi1_area))$member["roi1_area"] = $this->roi1_area;
    if(isset($this->roi1_quality))$member["roi1_quality"] = $this->roi1_quality;
    if(isset($this->roi2_area))$member["roi2_area"] = $this->roi2_area;
    if(isset($this->roi2_quality))$member["roi2_quality"] = $this->roi2_quality;
    if(isset($this->roi3_area))$member["roi3_area"] = $this->roi3_area;
    if(isset($this->roi3_quality))$member["roi3_quality"] = $this->roi3_quality;
    $member["storage_file"] = $this->storage_file;
    if(isset($this->storage_path)){$member["storage_path"] = $this->storage_path;}
    return $member;
  }
  function set_two_way_audio($two_way_audio)
  {
    if($this->a_codec == "none"){
      $this->two_way_audio = "off";
      return;
    }
    if ($two_way_audio === true) {
      $this->two_way_audio = "on";
    } else if ($two_way_audio === false) {
      $this->two_way_audio = "off";
    } else {
      return array("two_way_audio", "must be true or false.");
    }
  }
  function set_two_way_ip_multi($two_way_ip_multi)
  {
    if($this->a_codec == "none"){
      return;
    }
    if($this->two_way_audio != "on"){
      return;
    }
    if ($two_way_ip_multi === true || $two_way_ip_multi === false) {
      $this->two_way_ip_multi = $two_way_ip_multi;
    } else {
      return array("two_way_ip_multi", "must be true or false.");
    }
  }
  function set_two_way_ip($two_way_ip)
  {
    if($this->a_codec == "none"){
      return;
    }
    if($this->two_way_audio != "on"){
      return;
    }
    if ($this->two_way_ip_multi === false) {
      return;
    }
    if (filter_var($two_way_ip, FILTER_VALIDATE_IP)) {
      $this->two_way_ip = $two_way_ip;
    } else {
      return array("two_way_ip", "must be ipv4 format.");
    }
  }
  function set_two_way_port($two_way_port)
  {
    if($this->a_codec == "none"){
      return;
    }
    if($this->two_way_audio != "on"){
      return;
    }
    global $arrLang_en;
    if (!is_int($two_way_port) || !portValueCheck($two_way_port, true)) {
      return array("two_way_port", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
    }
    $this->two_way_port = (int)$two_way_port;
  }
  function set_two_way_latency($two_way_latency)
  {
    if($this->a_codec == "none"){
      return;
    }
    if($this->two_way_audio != "on"){
      return;
    }
    global $arrLatencyP2P;
    if (!is_int($two_way_latency) || !in_array($two_way_latency, $arrLatencyP2P,true)) {
      return array("two_way_latency", "The following strings can be specified:" . implode(",", $arrLatencyP2P));
    }
    $this->two_way_latency = (int)$two_way_latency;
  }
  function set_two_way_volume($two_way_volume)
  {
    if($this->a_codec == "none"){
      return;
    }
    if($this->two_way_audio != "on"){
      return;
    }
    global $arrvol;
    if (in_array($two_way_volume, $arrvol,true)) {
      $this->two_way_volume = (int)$two_way_volume;
    } else {
      return array("two_way_volume", "The following strings can be specified:" . implode(",", $arrvol));
    }
  } 
  function set_sport($sport,$child)
  {
    global $arrLang_en;
    if ($child->multiple_delivery === false) {
      if($child->function == 1 || $child->function == 2 || $child->function == 6 || $child->function == 7 || $child->function == 8){
        if (!is_int($sport) || !portValueCheck($sport, true)) {
          return array("sport", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
        }
        $child->sport = $sport;
      }
      if($child->function == 0 || $child->function == 3 || $child->function == 4 || $child->function == 5){
        if ($sport === "") {
          $child->sport = "";
        } else if (is_int($sport) && portValueCheck($sport, true)) {
          $child->sport = $sport;
        } else {
          return array("sport", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
        }
      }
    } else {
      $child->sport = "";
    }
  }
  function set_function($function)
  {
    global $arrFps_under1;
    if (!is_int($function) || !numberCheck($function, 0, 8)) {
      return array("function", "must be between 0 and 8.");
    }
    if ($this->multiple_delivery === true) {
      if ($function != 0 && $function != 3 && $function != 4 && $function != 5) {
        return array("function", "must be 0,3,4 or 5 when multiple_delivery is 'true'.");
      }
    }
    if(in_array($this->v_framerate,$arrFps_under1,true)){
      if($function >= 2){
        return array("RTP/RTCP+AVPF(re-sending) and FEC","can not use when v_framerate is less than or equal to 1.");
      }
    }
    $this->function = (int)$function;
  }
  function set_cngc($cngc){
    global $arr_cngc,$arrFps_under1;
    if(!in_array($cngc, $arr_cngc,true)){
      return array("cngc","The following strings can be specified:" . implode(",", $arr_cngc));
    }
    if(!in_array($this->v_framerate,$arrFps_under1,true)){
      if($this->function === 1 ||$this->function === 2 || $this->function > 5){
        $this->cngc = $cngc;
      }else if($cngc != "off"){
        return array("cngc","must be 'off' when function is 'rtp' or 'rtp + fec'.");
      }
    }else{
      $this->cngc = "off";
      if($cngc != "off"){
        return array("cngc","must be 'off' when v_framerate is less than or equal to 1.");
      }
    }
  }
  function set_encryption($encryption)
  {
    if (!($encryption === true || $encryption === false)) {
      return array("encryption", "must be 'true' or 'false'.");
    }
    if ($encryption === true) {
      if($this->function == 1 || $this->function == 6 || $this->function == 7 || $this->function == 8){
        $this->encryption = "on";
      }else{
        return array("encryption", "must be false when function is 'fec' or 'rtp' or 'avpf'.");
      }
    } else if ($encryption === false) {
      $this->encryption = "off";
    }
  }
  function set_intra_type($intra_type)
  {
    global $arrIntra;
    if (!in_array($intra_type, $arrIntra,true)) {
      return array("intra_type", "The following strings can be specified:" . implode(",", $arrIntra));
    }
    if ($this->function >= 3 && $intra_type == "vframe") {
      return array("intra_type", "must not be vframe when function is 'fec'.");
    }
    $this->intra_type = $intra_type;
  }
  function set_rtp_mtu($rtp_mtu)
  {
    global $arrLang_en;
    if (!is_int($rtp_mtu) || !numberCheck($rtp_mtu, 600, 1400)) {
      return array("rtp_mtu", $arrLang_en["validation"]["rtp_mtu"]);
    }
    $this->rtp_mtu = (int)$rtp_mtu;
  }
  function set_intra_cycle($intra_cycle)
  {
    global $arrLang_en;
    if (!($this->intra_type == "cframe" || $this->intra_type == "vframe")) {
      return;
    }
    if ($intra_cycle != "0.5" && $intra_cycle != "1.5" && !numberCheck($intra_cycle, 1, 5)) {
      return array("intra_cycle", $arrLang_en["validation"]["intra_cycle"]);
    }
    $this->intra_cycle = (string)$intra_cycle;
  }
  function set_format($format)
  {
    if ($format != "rtp") {
      return array("format", "The following strings can be specified: 'rtp'.");
    }
    $this->format = $format;
  }
  function set_roi($key, $area,$quality){
    global $arrFps_under1;
    $errors = [];
    if($area === "" && $quality === ""){
      return;
    }
    if(in_array($this->v_framerate,$arrFps_under1,true)){ 
      return;
    }
    if (!is_int($area) || !numberCheck($area, 0, 8)) {
      $errors[] = array("roi" . $key . "_area", "roi" . $key . "_area is required and it must be 0-8.");
    }
    if (!is_int($quality) || !numberCheck($quality, 1, 3)) {
      $errors[] = array("roi" . $key . "_quality", "roi" . $key . "_quality is required and it must be 1-3.");
    }
    
    // エラーがあれば返す
    if (!empty($errors)) {
      return $errors;
    }
    if($key === 2 && $this->roi1_area === ""){
      $key = 1;
    }
    if($key === 3 && $this->roi2_area === ""){
      $key = 2;
    }
    if($key === 3 && $this->roi1_area === ""){
      $key = 1;
    }
    
    if ($key == 1) {
      $this->roi1_area = (int)$area;
      $this->roi1_quality = (int)$quality;
    } else if ($key == 2) {
      $this->roi2_area = (int)$area;
      $this->roi2_quality = (int)$quality;
    } else if ($key == 3) {
      $this->roi3_area = (int)$area;
      $this->roi3_quality = (int)$quality;
    }
  }
  function set_roi_area($key, $area)
  {
    if($area === ""){
      return;
    }
    if (!is_int($area) || !numberCheck($area, 0, 8)) {
      return array("roi" . $key . "_area", "must be 0-8.");
    }
    if ($key == 1) {
      $this->roi1_area = (int)$area;
    } else if ($key == 2) {
      $this->roi2_area = (int)$area;
    } else if ($key == 3) {
      $this->roi3_area = (int)$area;
    }
  }
  function set_roi_quality($key, $quality)
  {
    $search_area = "";
    if($key === 1){
      $search_area = $this->roi1_area;
    }else if($key === 2){
      $search_area = $this->roi2_area;
    }else{
      $search_area = $this->roi3_area;
    }
    if($search_area === "")return;
    if (!is_int($quality) || !numberCheck($quality, 1, 3)) {
      return array("roi" . $key . "_quality", "roi".$key."_quality is required and it must be 1-3.");
    }
    if($search_area === ""){
      return;
    }
    if($key === 2){
      if($this->roi1_area === ""){
        return array("roi2_area", "When setting roi2_area, please also set roi1_area.");
      }
      if($this->roi1_area === $this->roi2_area){
        return array("roi_area2", "This value is duplicate");
      }
    }
    if($key === 3){
      if($this->roi1_area === "" || $this->roi2_area === ""){
        return array("roi3_area", "When setting roi3_area, please also set roi1_area and roi2_area.");
      }
      if($this->roi1_area === $this->roi3_area){
        return array("roi_area3", "This value is duplicate");
      }
      if($this->roi2_area === $this->roi3_area){
        return array("roi_area3", "This value is duplicate");
      }
    }
    if ($key === 1) {
      $this->roi1_quality = (int)$quality;
    } else if ($key === 2) {
      $this->roi2_quality = (int)$quality;
    } else if ($key === 3) {
      $this->roi3_quality = (int)$quality;
    }
  }
  public function check_roi($roi1,$roi2,$roi3){
    global $arrFps_under1;
    if($roi1 !== "" || $roi2 !== "" || $roi3 !== ""){
      if(in_array($this->v_framerate,$arrFps_under1,true)){ 
        return array("roi","can not use when v_framerate is less than or equal to 1.");
      }
    }
  }
  public function set_coding_mode($coding_mode)
  {
    global $arr_coding_mode_p2p;
    if($this->v_codec == "none"){
      return;
    }
    if (!in_array($coding_mode, $arr_coding_mode_p2p,true)) {
      return array("coding_mode", "The following strings can be specified:" . implode(",", $arr_coding_mode_p2p));
    }
    $this->coding_mode = $coding_mode;
  }
  public function checkParam($put){
    global $arrFps_under1;
    //$this->paramcheckrtn[] = $this->set_id_p2p($put["id"] ?? "");
    parent::checkParam($put);
    $this->paramcheckrtn[] = $this->set_two_way_audio($put["two_way_audio"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_ip_multi($put["two_way_ip_multi"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_ip($put["two_way_ip"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_port($put["two_way_port"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_latency($put["two_way_latency"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_volume($put["two_way_volume"] ?? "");
    $this->paramcheckrtn[] = $this->set_multiple_delivery($put["multiple_delivery"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_function($put["function"] ?? "");
    $this->paramcheckrtn[] = $this->set_sport($put["sport"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_address1($put["address1"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_dport1($put["dport1"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_address2($put["address2"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_dport2($put["dport2"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_address_port3($put["address3"] ?? "",$put["dport3"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_address_port4($put["address4"] ?? "",$put["dport4"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_cngc($put["cngc"] ?? "");
    $this->paramcheckrtn[] = $this->set_encryption($put["encryption"] ?? "");
    $this->paramcheckrtn[] = $this->set_ip_dscp($put["ip_dscp"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_ttl($put["ttl"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_intra_type($put["intra_type"]?? "");
    $this->paramcheckrtn[] = $this->set_intra_cycle($put["intra_cycle"] ?? "");
    $this->paramcheckrtn[] = $this->set_rtp_mtu($put["rtp_mtu"] ?? "");
    if(!in_array($this->v_framerate,$arrFps_under1,true)){
      $this->paramcheckrtn[] = $this->set_roi_area(1, $put["roi1_area"] ?? "");
      $this->paramcheckrtn[] = $this->set_roi_quality(1, $put["roi1_quality"] ?? "");
      $this->paramcheckrtn[] = $this->set_roi_area(2, $put["roi2_area"] ?? "");
      $this->paramcheckrtn[] = $this->set_roi_quality(2, $put["roi2_quality"] ?? "");
      $this->paramcheckrtn[] = $this->set_roi_area(3, $put["roi3_area"] ?? "");
      $this->paramcheckrtn[] = $this->set_roi_quality(3, $put["roi3_quality"] ?? "");
    }
    $this->paramcheckrtn[] = $this->check_roi($put["roi1_area"] ?? "",$put["roi2_area"] ?? "",$put["roi3_area"] ?? "");
    $this->paramcheckrtn[] = $this->set_storage_file($put["storage_file"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_storage_path($put["storage_path"] ?? "",$this);
    $rtn = array_filter($this->paramcheckrtn, function ($value) {
      return $value !== null;
    });
    return $rtn;
  }
  public function writeSettings($key,&$obj)
  {
    parent::writeSettings($key,$obj);
    $obj["Enc"]["data"][$key]["format"] = $this->format;
    if ($this->a_codec != "none") {
      $obj["Enc"]["data"][$key]["two_way_audio"] = $this->two_way_audio;
      if ($this->two_way_audio == "on") {
        $obj["Enc"]["data"][$key]["two_way_ip_multi"] = $this->two_way_ip_multi;
        if ($this->two_way_ip_multi) {
          $obj["Enc"]["data"][$key]["two_way_ip"] = $this->two_way_ip;
        }
        $obj["Enc"]["data"][$key]["two_way_port"] = (int)$this->two_way_port;
        $obj["Enc"]["data"][$key]["two_way_latency"] = (int)$this->two_way_latency;
        $obj["Enc"]["data"][$key]["two_way_volume"] = (int)$this->two_way_volume;
      }
    }else{
      $obj["Enc"]["data"][$key]["two_way_audio"] = "off";
    }
    $obj["Enc"]["data"][$key]["multiple_delivery"] = $this->multiple_delivery;
    $obj["Enc"]["data"][$key]["ip1_ipaddress"] = $this->address1;
    $obj["Enc"]["data"][$key]["ip1_dport"] = $this->dport1;
    $obj["Enc"]["data"][$key]["ip1_sport"] = $this->sport;
    if ($this->multiple_delivery) {
      $obj["Enc"]["data"][$key]["ip2_ipaddress"] = $this->address2;
      $obj["Enc"]["data"][$key]["ip3_ipaddress"] = $this->address3;
      $obj["Enc"]["data"][$key]["ip4_ipaddress"] = $this->address4;
      $obj["Enc"]["data"][$key]["ip2_dport"] = $this->dport2;
      $obj["Enc"]["data"][$key]["ip3_dport"] = $this->dport3;
      $obj["Enc"]["data"][$key]["ip4_dport"] = $this->dport4;
    }
    $obj["Enc"]["data"][$key]["function"] = $this->function;
    $obj["Enc"]["data"][$key]["cngc"] = $this->cngc;
    $obj["Enc"]["data"][$key]["encryption"] = $this->encryption;
    $obj["Enc"]["data"][$key]["ip_dscp"] = $this->ip_dscp;
    $obj["Enc"]["data"][$key]["ttl"] = $this->ttl;
    $obj["Enc"]["data"][$key]["rtp_mtu"] = $this->rtp_mtu;
    if ($this->intra_type == "cframe" || $this->intra_type == "vframe") {
      $obj["Enc"]["data"][$key]["intra_cycle"] = $this->intra_cycle;
    }
    if ($this->roi1_area !== "") {
      $obj["Enc"]["data"][$key]["roi1_area"] = $this->roi1_area;
      $obj["Enc"]["data"][$key]["roi1_quality"] = $this->roi1_quality;
    }
    if ($this->roi2_area !== "") {
      $obj["Enc"]["data"][$key]["roi2_area"] = $this->roi2_area;
      $obj["Enc"]["data"][$key]["roi2_quality"] = $this->roi2_quality;
    }
    if ($this->roi3_area !== "") {
      $obj["Enc"]["data"][$key]["roi3_area"] = $this->roi3_area;
      $obj["Enc"]["data"][$key]["roi3_quality"] = $this->roi3_quality;
    }

    $obj["Enc"]["data"][$key]["storage_file"] = $this->storage_file;
    if ($this->storage_file != "off") {
      $obj["Enc"]["data"][$key]["storage_path"] = $this->storage_path;
    }
    writeSettingData($obj);
  }
}
