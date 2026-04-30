<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");
require_once(dirname(__FILE__) . "/../model/instreams.php");

class InstreamsP2P extends Instreams
{
  public $id = 1;
  public $view = 0;
  public $switch = 0;
  public $switch_time = 30;
  public $ip_multi = false;
  public $recv_ip = "";
  public $recv_port = 5004;
  public $ip_multi2 = false;
  public $recv_ip2 = "";
  public $recv_port2 = "";
  public $ip_multi3 = false;
  public $recv_ip3 = "";
  public $recv_port3 = "";
  public $ip_multi4 = false;
  public $recv_ip4 = "";
  public $recv_port4 = "";
  public $two_way_audio = false;
  public $two_way_address = "";
  public $two_way_port = "";
  public $two_way_bit = "160";
  public $two_way_bit_custom = "";
  public $two_way_volume = 100;
  public $sync = "";
  public $dlyrc = true;
  public $novideo = 0;
  public $function = 0;
  public $jitter = 100;
  public $delay_time = "";
  public $delay_time_custom = "";
  public $cngc = false;
  public $encoder_address = "";
  public $encoder_port = 50004;
  public $encryption = false;
  public $ttl = 1;
  public $storage_file = "off";
  public $storage_path = "";
  public $storage_bit = 1000;

  function __construct($id = null, $view = 0)
  {
    if (!empty($id)) {      
      $rtn = readSettingData("id", (int)$id)["layer"][(int)$view];
      parent::__construct($id,$rtn);
      if($this->v_codec === ""){
        return;
      }
      if (isset($rtn["switch"])) $this->switch = (int)$rtn["switch"];
      if (isset($rtn["switch_time"])) $this->switch_time = (int)$rtn["switch_time"];
      if (isset($rtn["ip_multi"])) $this->ip_multi = $rtn["ip_multi"];
      if (isset($rtn["recv_ip"])) $this->recv_ip = $rtn["recv_ip"];
      if (isset($rtn["recv_port"])) $this->recv_port = (int)$rtn["recv_port"];
      if (isset($rtn["ip_multi2"])) $this->ip_multi2 = $rtn["ip_multi2"];
      if (isset($rtn["ip_multi3"])) $this->ip_multi3 = $rtn["ip_multi3"];
      if (isset($rtn["ip_multi4"])) $this->ip_multi4 = $rtn["ip_multi4"];
      if (isset($rtn["recv_ip2"])) $this->recv_ip2 = $rtn["recv_ip2"];
      if (isset($rtn["recv_ip3"])) $this->recv_ip3 = $rtn["recv_ip3"];
      if (isset($rtn["recv_ip4"])) $this->recv_ip4 = $rtn["recv_ip4"];
      if (isset($rtn["recv_port2"])) $this->recv_port2 = $rtn["recv_port2"];
      if (isset($rtn["recv_port3"])) $this->recv_port3 = $rtn["recv_port3"];
      if (isset($rtn["recv_port4"])) $this->recv_port4 = $rtn["recv_port4"];
      if (isset($rtn["two_way_audio"])) {
        if ($rtn["two_way_audio"] == "on") {
          $this->two_way_audio = true;
        } else {
          $this->two_way_audio = false;
        }
      }
      if (isset($rtn["two_way_ip"])) $this->two_way_address = $rtn["two_way_ip"];
      if (isset($rtn["two_way_port"])) $this->two_way_port = $rtn["two_way_port"];
      if (isset($rtn["a_bitrate"])) $this->two_way_bit = $rtn["a_bitrate"];
      if (isset($rtn["a_bitrate_custom"])) $this->two_way_bit_custom = $rtn["a_bitrate_custom"];
      if (isset($rtn["two_way_volume"])) $this->two_way_volume = $rtn["two_way_volume"];
      if (isset($rtn["sync"])) $this->sync = (int)$rtn["sync"];
      if (isset($rtn["dlyrc"])){
        if($rtn["dlyrc"] == "on"){
          $this->dlyrc = true;
        }else{
          $this->dlyrc = false;
        }
      }
      if (isset($rtn["novideo"])) $this->novideo = (int)$rtn["novideo"];
      if (isset($rtn["function"])) $this->function = (int)$rtn["function"];
      if (isset($rtn["jitter"])) $this->jitter = (int)$rtn["jitter"];
      if (isset($rtn["delay_time"])) $this->delay_time = $rtn["delay_time"];
      if (isset($rtn["delay_time_custom"])) $this->delay_time_custom = (int)$rtn["delay_time_custom"];
      if (isset($rtn["cngc"])) $this->cngc = (bool)$rtn["cngc"];
      if (isset($rtn["encoder_ip"])) $this->encoder_address = $rtn["encoder_ip"];
      if (isset($rtn["encoder_port"])) $this->encoder_port = $rtn["encoder_port"];
      if (isset($rtn["encryption"])) {
        if ($rtn["encryption"] == "on") {
          $this->encryption = true;
        } else {
          $this->encryption = false;
        }
      }
      if (isset($rtn["ttl"])) $this->ttl = (int)$rtn["ttl"];
      if (isset($rtn["storage_file"])) $this->storage_file = $rtn["storage_file"];
      if (isset($rtn["storage_path"])) $this->storage_path = $rtn["storage_path"];
      if (isset($rtn["storage_bit"])) $this->storage_bit = $rtn["storage_bit"];
      if ($this->ip_multi === false) {
        unset($this->recv_ip);
      }
      if (!isset($this->two_way_audio) || !$this->two_way_audio) {
        unset($this->two_way_address, $this->two_way_port, $this->two_way_bit, $this->two_way_bit_custom,$this->two_way_volume);
      }
      if (!isset($this->two_way_bit) || $this->two_way_bit != "custom") {
        unset($this->two_way_bit_custom);
      }
      if ($this->sync != 2) {
        unset($this->dlyrc, $this->novideo);
      }
      if ($this->function != 1 && $this->function != 2 && $this->function != 4) {
        unset($this->encoder_address, $this->encoder_port);
      } else {
        $this->encoder_port = (int)$this->encoder_port;
      }
      if($this->delay_time != "custom"){
        $this->delay_time = (string)($this->delay_time / 1000);
        unset($this->delay_time_custom);
      }
      if($this->function === 2){
        unset($this->jitter);
      }else{
        unset($this->delay_time);
        unset($this->delay_time_custom);
      }
      if (!$this->ip_multi2) {
        unset($this->recv_ip2);
      }
      if (!$this->ip_multi3) {
        unset($this->recv_ip3);
      }
      if (!$this->ip_multi4) {
        unset($this->recv_ip4);
      }
      if ($this->recv_port2 === "") {
        unset($this->ip_multi2);
        unset($this->recv_port2);
      } else {
        $this->recv_port2 = (int)$this->recv_port2;
      }
      if ($this->recv_port3 === "") {
        unset($this->ip_multi3);
        unset($this->recv_port3);
      } else {
        $this->recv_port3 = (int)$this->recv_port3;
      }
      if ($this->recv_port4 === "") {
        unset($this->ip_multi4);
        unset($this->recv_port4);
      } else {
        $this->recv_port4 = (int)$this->recv_port4;
      }
      unset($this->ip_multi,$this->ip_multi2,$this->ip_multi3,$this->ip_multi4);
      if (!isset($this->switch) || $this->switch === 0) {
        unset($this->switch_time, $this->ip_multi2, $this->ip_multi3, $this->ip_multi4, $this->recv_ip2, $this->recv_ip3, $this->recv_ip4, $this->recv_port2, $this->recv_port3, $this->recv_port4);
      } else if ($this->switch === 2) {
        unset($this->switch_time);
      }
      if ($this->view > 0) {
        unset($this->storage_file, $this->storage_path, $this->storage_bit);
      } else {
        if ($this->storage_file == "off") {
          unset($this->storage_path, $this->storage_bit);
        }
      }
      if ($this->a_codec == "none") {
        unset($this->two_way_audio);
      }
      
    }
  }

  public function set_id($id)
  {
    if (!is_int($id) || !numberCheck($id, 1, 4)) {
      return array("id", "must be 1-4.");
    } else {
      $this->id = $id;
    }
  }
  public function set_label($label){
    global $arrLang_en;
    if(mb_strlen($label, 'UTF-8') > 16){
      return array("label", $arrLang_en["validation"]["string16"]);
    }
    $this->label = $label;
  }
  public function set_recv_stream($key,$ip,$port){
    if($key > 1 && $this->switch == 0){
      return;
    }
    global $arrLang_en;
    $name_ip = "recv_ip";
    $name_port = "recv_port";
    if ($key > 1) {
      $name_ip .= $key;
      $name_port .= $key;
    }
    if($ip !== "" && $port === ""){
      return array($name_port,"When setting ".$name_ip.", you must also set ".$name_port);
    }
    if($ip !== ""){
      if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return array($name_ip, "must be ipv4 format.");
      }
    }
    if($key === 1 || $port !== ""){
      if (!is_int($port) || !portValueCheck($port, true)) {
        return array($name_port, $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
      }
    }
    $propertySuffix = "";
    if($key > 1){
      $propertySuffix = $key;
    }
    if ($port !== "") {
      $propertyPort = "recv_port" . $propertySuffix;
      $this->$propertyPort = $port;
      if ($key === 3 && empty($this->recv_port2)) {
        return array($propertyPort, "When setting $propertyPort, please also set recv_port2.");
      }
      if ($key === 4 && (empty($this->recv_port2) || empty($this->recv_port3))) {
        return array($propertyPort, "When setting $propertyPort, please also set recv_port2 and recv_port3.");
      }
    }
    $propertyIp = "ip_multi" . $propertySuffix;
    $propertyRecvIp = "recv_ip" . $propertySuffix;
    if ($ip !== "") {
      $this->$propertyIp = true;
      $this->$propertyRecvIp = $ip;
    } else {
      $this->$propertyIp = false;
      $this->$propertyRecvIp = "";
    }
  }
  public function set_v_codec($v_codec)
  {
    global $arrDecVCodec;
    if (in_array($v_codec, $arrDecVCodec,true)) {
      $this->v_codec = $v_codec;
    } else {
      return array("v_codec", "The following strings can be specified:" . implode(",", $arrDecVCodec));
    }
  }

  public function set_a_codec($a_codec)
  {
    global $arrACodec;
    if ($this->view === 0 || $this->view === 1) {
      if ($this->v_codec == "none" && $a_codec == "none") {
        return array("a_codec", "must not be none when v_codec is none.");
      }
      if (in_array($a_codec, $arrACodec,true)) {
        $this->a_codec = $a_codec;
      } else {
        return array("a_codec", "The following strings can be specified:" . implode(",", $arrACodec));
      }
    } else {
      if ($a_codec != "none") {
        return array("a_codec", "must be none.");
      }
      $this->a_codec = "none";
    }
  }

  public function set_two_way_audio($two_way_audio)
  {
    if ($this->a_codec === "aac" || $this->a_codec === "opus") {
      if ($two_way_audio === true) {
        $this->two_way_audio = "on";
      } else if ($two_way_audio === false) {
        $this->two_way_audio = "off";
      } else {
        return array("two_way_audio", "must be true or false.");
      }
    }else{
      $this->two_way_audio = "off";
    }
  }
  public function set_two_way_address($two_way_address)
  {
    global $arrLang_en;
    if ($this->two_way_audio === "on") {
      if (strlen($two_way_address) > 32) {
        return array("two_way_address", $arrLang_en["validation"]["string32"]);
      }
      if (!validateIPorDomain($two_way_address)) {
        return array("two_way_address", $arrLang_en["validation"]["ip_domain"]);
      }
      $this->two_way_address = $two_way_address;
    }
  }
  public function set_two_way_port($two_way_port)
  {
    global $arrLang_en;
    if ($this->two_way_audio === "on") {
      if (!is_int($two_way_port) || !portValueCheck($two_way_port, true)) {
        return array("two_way_port", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
      } 
      $this->two_way_port = (int)$two_way_port;
    }
  }
  public function set_two_way_bit($two_way_bit)
  {
    global $arrABit_Opus, $arrABit_AAC;
    if ($this->two_way_audio === "on") {
      $arrAbit = $arrABit_Opus;
      if ($this->a_codec === "aac") {
        $arrAbit = $arrABit_AAC;
      }else{
        if($this->id < 5){
          array_unshift($arrAbit,8);
        }
      }
      if (in_array($two_way_bit, $arrAbit)) {
        if ($two_way_bit == "custom") {
          $this->two_way_bit = "custom";
        } else {
          $this->two_way_bit = (int)$two_way_bit;
          $this->two_way_bit = (string)$this->two_way_bit;
        }
      } else {
        return array("two_way_bit", "The following strings can be specified:" . implode(",", $arrAbit));
      }
    }
  }
  public function set_two_way_bit_custom($two_way_bit_custom)
  {
    global $arrLang_en;
    if ($this->two_way_audio == "on") {
      if ($this->two_way_bit == "custom") {
        if (!is_int($two_way_bit_custom) || !abitValueCheck($two_way_bit_custom, $this->a_codec, true)) {
          return array("two_way_bit_custom", $arrLang_en["validation"]["avit"]);
        } 
        $this->two_way_bit_custom = (int)$two_way_bit_custom;
      }
    }
  }
  public function set_two_way_volume($two_way_volume){
    global $arrvol;
    if ($this->two_way_audio == "on") {
      if(!is_int($two_way_volume) || !in_array($two_way_volume, $arrvol,true)){
        return array("two_way_volume","Required fields and the following strings can be specified:" . implode(",", $arrvol));
      }
      $this->two_way_volume = (int)$two_way_volume;
    }
  }
  public function set_sync($sync)
  {
    if (!is_int($sync) || !numberCheck($sync, 0, 2)) {
      return array("sync", "must be between 0 and 2.");
    }
    if ($this->view > 0 && $sync === 0) {
      return array("sync", "must be 1 or 2 when the view number is above 0.");
    }
    $this->sync = (int)$sync;
  }
  public function set_jitter($jitter)
  {
    global $arrJitter;
    $arrJItter = $arrJitter;
    if($this->sync === 2 && $this->function === 2)return;
    if ($this->sync === 2) {
      array_unshift($arrJItter, 0);
    }
    if (!is_int($jitter) || !in_array($jitter, $arrJItter,true)) {
      return array("jitter", "The following strings can be specified:" . implode(",", $arrJItter));
    } 
    $this->jitter = (int)$jitter;
  }
  public function set_delay_time($delay_time){
    if(!($this->sync === 2 && $this->function === 2)){
      return;
    }
    global $arrJitter_avpf;
    if($delay_time == "custom"){
      $this->delay_time = $delay_time;
    }else if (in_array((int)$delay_time, $arrJitter_avpf,true)) {
      $this->delay_time = (int)$delay_time*1000;
    } else {
      return array("delay_time", "The following strings can be specified:" . implode(",", $arrJitter_avpf)." and custom");
    }
  }
  public function set_delay_time_custom($delay_time_custom){
    if(!($this->sync === 2 && $this->function === 2)){
      return;
    }
    if($this->delay_time == "custom"){
      if(!is_int($delay_time_custom) || !numberCheck($delay_time_custom,100,10000)){
        return array("delay_time_custom", "must be 100 or 10000.");
      }
    }
    $this->delay_time_custom = (int)$delay_time_custom;
  }
  public function set_function($function)
  {
    if (!is_int($function) || !numberCheck($function, 0, 4)) {
      return array("function", "must be between 0 and 4.");
    }
    if($function === 2){
      if($this->sync !== 2){
        return array("function", "value '2' is invalid when sync is '" . $this->sync . "'.");
      }
    }
    if($function === 3 || $function === 4){
      if($this->sync !== 1){
        return array("function", "value '3' or '4' is invalid when sync is '" . $this->sync . "'.");
      }
    }
    $this->function = (int)$function;
  }
  public function set_cngc($cngc){
    if(!($cngc === true || $cngc === false)){
      return array("cngc","must be true or false.");
    }
    if($this->function !== ""){
      if($this->function === 0 || $this->function === 3){
        if($cngc){
          return array("cngc","must be false when function is not rtcp.");
        }
      }
    }
    $this->cngc = (bool)$cngc;
  }
  public function set_encryption($encryption)
  {
    if(!($encryption === true || $encryption === false)){
      return array("encryption","must be true or false.");
    }
    if ($this->function === 0 || $this->function === 2 || $this->function === 3) {
      if ($encryption === true) {
        return array("encryption", "must be false when function is fec or rtp or avpf.");
      }
    }
    if ($encryption === true) {
      $this->encryption = "on";
    } else if ($encryption === false) {
      $this->encryption = "off";
    }
  }

  public function set_encoder_address($encoder_address)
  {
    if ($this->function === 1 || $this->function === 2 || $this->function === 4) {
      global $arrLang_en;
      if (strlen($encoder_address) > 32) {
        return array("encoder_address", "input using characters less than 32.");
      }
      if (validateIPorDomain($encoder_address)) {
        $this->encoder_address = $encoder_address;
      } else {
        return array("encoder_address", $arrLang_en["validation"]["ip_domain"]);
      }
    }
  }

  public function set_encoder_port($encoder_port)
  {
    if ($this->function === 1 || $this->function === 2 || $this->function === 4) {
      global $arrLang_en;
      if (!is_int($encoder_port) || !portValueCheck($encoder_port, true)) {
        return array("encoder_port", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
      } 
      $this->encoder_port = (int)$encoder_port;
    }
  }

  public function set_ttl($ttl)
  {
    global $arrLang_en;
    if (!is_int($ttl) || !numberCheck($ttl, 1, 255)) {
      return array("ttl", $arrLang_en["validation"]["ttl"]);
    } 
    $this->ttl = (int)$ttl;
  }
  public function set_storage_file($storage_file)
  {
    global $arrStorage;
    if ($this->view !== 0){
      $this->storage_file = "off";
      return;
    }
    if (!in_array($storage_file, $arrStorage)) {
      return array("storage_file", "The following strings can be specified:" . implode(",", $arrStorage));
    }
    if (($this->sync !== 1 && $this->sync !== 2) && $storage_file != "off") {
      return array("storage_file", "You can only set a numerical value if sync is 1 or 2");
    }
    $this->storage_file = $storage_file;
  }
  public function set_storage_path($storage_path)
  {
    if($this->storage_file === "off" || $this->view !== 0){
      return;
    }
    if ($storage_path === "") {
      return array("storage_path", "need a path.");
    }
    $this->storage_path = $storage_path;
  }
  public function set_storage_bit($storage_bit)
  {
    global $arrStorageBit;
    if($this->storage_file === "off" || $this->view !== 0){
      return;
    }
    if (!is_int($storage_bit) || !in_array($storage_bit, $arrStorageBit,true)) {
      return array("storage_bit", "The following strings can be specified:" . implode(",", $arrStorageBit));
    }
    $this->storage_bit = (int)$storage_bit;
  }
  public function set_switch($switch)
  {
    if ($this->sync === 2 && $this->function === 0) {
      if (!is_int($switch) || !numberCheck($switch, 0, 2)) {
        return array("switch", "must be between 0 and 2.");
      }
      $this->switch = (int)$switch;
    }else{
      if($switch !== 0){
        return array("switch", "switch 1 or 2 can be specified when sync=2 and function=0.");
      }
    }
  }
  public function set_switch_time($switch_time)
  {
    if ($this->sync === 2 && $this->function === 0 && $this->switch === 1) {
      if (!is_int($switch_time) || !numberCheck($switch_time, 5, 30)) {
        return array("switch_time", "must be between 5 and 30.");
      }
      $this->switch_time = (int)$switch_time;
    }
  }
  public function set_dlyrc($dlyrc)
  {
    if ($this->sync === 2) {
      if ($dlyrc === true ) {
        $this->dlyrc = "on";
      }else if($dlyrc === false){
        $this->dlyrc = "off";
      } else {
        return array("dlyrc", "must be true or false.");
      }
    }
  }
  public function set_novideo($novideo)
  {
    if ($this->sync === 2) {
      if (!is_int($novideo) || !numberCheck($novideo, 0, 1)) {
        return array("novideo", "must be 0 or 1.");
      }
      $this->novideo = (int)$novideo;
    }
  }
  public function getVariable(){
    $common = $this->getCommonVariable();
    $member = array();
    $member["id"] = $this->id;
    $member["view"] = $this->view;
    $member["label"] = $this->label;
    if(isset($this->switch))$member["switch"] = $this->switch;
    if(isset($this->switch_time))$member["switch_time"] = $this->switch_time;
    if(isset($this->recv_ip))$member["recv_ip"] = $this->recv_ip;
    if(isset($this->recv_port))$member["recv_port"] = $this->recv_port;
    if(isset($this->recv_ip2))$member["recv_ip2"] = $this->recv_ip2;
    if(isset($this->recv_port2))$member["recv_port2"] = $this->recv_port2;
    if(isset($this->recv_ip3))$member["recv_ip3"] = $this->recv_ip3;
    if(isset($this->recv_port3))$member["recv_port3"] = $this->recv_port3;
    if(isset($this->recv_ip4))$member["recv_ip4"] = $this->recv_ip4;
    if(isset($this->recv_port4))$member["recv_port4"] = $this->recv_port4;
    $member = array_merge($member, $common);
    if(isset($this->two_way_audio))$member["two_way_audio"] = $this->two_way_audio;
    if(isset($this->two_way_address))$member["two_way_address"] = $this->two_way_address;
    if(isset($this->two_way_port))$member["two_way_port"] = $this->two_way_port;
    if(isset($this->two_way_bit))$member["two_way_bit"] = $this->two_way_bit;
    if(isset($this->two_way_bit_custom))$member["two_way_bit_custom"] = $this->two_way_bit_custom;
    if(isset($this->two_way_volume))$member["two_way_volume"] = $this->two_way_volume;
    if(isset($this->sync))$member["sync"] = $this->sync;
    if(isset($this->dlyrc))$member["dlyrc"] = $this->dlyrc;
    if(isset($this->novideo))$member["novideo"] = $this->novideo;
    if(isset($this->function))$member["function"] = $this->function;
    if(isset($this->jitter))$member["jitter"] = $this->jitter;
    if(isset($this->delay_time))$member["delay_time"] = $this->delay_time;
    if(isset($this->delay_time_custom))$member["delay_time_custom"] = $this->delay_time_custom;
    if(isset($this->cngc))$member["cngc"] = $this->cngc;
    if(isset($this->encoder_address))$member["encoder_address"] = $this->encoder_address;
    if(isset($this->encoder_port))$member["encoder_port"] = $this->encoder_port;
    if(isset($this->encryption))$member["encryption"] = $this->encryption;
    if(isset($this->ttl))$member["ttl"] = $this->ttl;
    if(isset($this->storage_file))$member["storage_file"] = $this->storage_file;
    if(isset($this->storage_path))$member["storage_path"] = $this->storage_path;
    if(isset($this->storage_bit))$member["storage_bit"] = $this->storage_bit;
    return $member;
  }
  public function checkParam($put){
    //$this->paramcheckrtn[] = $this->set_id($put["id"] ?? "");
    parent::checkParam($put);
    $this->paramcheckrtn[] = $this->set_sync($put["sync"] ?? "");
    $this->paramcheckrtn[] = $this->set_function($put["function"] ?? "");
    $this->paramcheckrtn[] = $this->set_switch($put["switch"] ?? "");
    $this->paramcheckrtn[] = $this->set_switch_time($put["switch_time"] ?? "");
    $this->paramcheckrtn[] = $this->set_recv_stream(1,$put["recv_ip"] ?? "",$put["recv_port"] ?? "");
    $this->paramcheckrtn[] = $this->set_recv_stream(2,$put["recv_ip2"] ?? "",$put["recv_port2"] ?? "");
    $this->paramcheckrtn[] = $this->set_recv_stream(3,$put["recv_ip3"] ?? "",$put["recv_port3"] ?? "");
    $this->paramcheckrtn[] = $this->set_recv_stream(4,$put["recv_ip4"] ?? "",$put["recv_port4"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_audio($put["two_way_audio"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_address($put["two_way_address"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_port($put["two_way_port"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_bit($put["two_way_bit"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_bit_custom($put["two_way_bit_custom"] ?? "");
    $this->paramcheckrtn[] = $this->set_two_way_volume($put["two_way_volume"] ?? "");
    $this->paramcheckrtn[] = $this->set_dlyrc($put["dlyrc"] ?? "");
    $this->paramcheckrtn[] = $this->set_novideo($put["novideo"] ?? "");
    $this->paramcheckrtn[] = $this->set_jitter($put["jitter"] ?? "");
    $this->paramcheckrtn[] = $this->set_delay_time($put["delay_time"] ?? "");
    $this->paramcheckrtn[] = $this->set_delay_time_custom($put["delay_time_custom"] ?? "");
    $this->paramcheckrtn[] = $this->set_cngc($put["cngc"] ?? "");
    $this->paramcheckrtn[] = $this->set_encoder_address($put["encoder_address"] ?? "");
    $this->paramcheckrtn[] = $this->set_encoder_port($put["encoder_port"] ?? "");
    $this->paramcheckrtn[] = $this->set_encryption($put["encryption"] ?? "");
    $this->paramcheckrtn[] = $this->set_ttl($put["ttl"] ?? "");
    $this->paramcheckrtn[] = $this->set_storage_file($put["storage_file"] ?? "");
    $this->paramcheckrtn[] = $this->set_storage_path($put["storage_path"] ?? "");
    $this->paramcheckrtn[] = $this->set_storage_bit($put["storage_bit"] ?? "");
    $rtn = array_filter($this->paramcheckrtn, function ($value) {
      return $value !== null;
    });
    return $rtn;
  }
  public function writeSettings($id,$view,&$obj)
  {
    parent::writeSettings($id,$view,$obj);
    $obj["Dec"]["data"][$id]['layer'][$view]["switch"] = $this->switch;
    if ($this->switch == 1) {
      $obj["Dec"]["data"][$id]['layer'][$view]["switch_time"] = $this->switch_time;
    }
    $obj["Dec"]["data"][$id]['layer'][$view]["ip_multi"] = $this->ip_multi;
    $obj["Dec"]["data"][$id]['layer'][$view]["recv_ip"] = $this->recv_ip;
    $obj["Dec"]["data"][$id]['layer'][$view]["recv_port"] = $this->recv_port;
    if ($this->switch > 0) {
      $obj["Dec"]["data"][$id]['layer'][$view]["ip_multi2"] = $this->ip_multi2;
      $obj["Dec"]["data"][$id]['layer'][$view]["ip_multi3"] = $this->ip_multi3;
      $obj["Dec"]["data"][$id]['layer'][$view]["ip_multi4"] = $this->ip_multi4;  
      $obj["Dec"]["data"][$id]['layer'][$view]["recv_ip2"] = $this->recv_ip2;
      $obj["Dec"]["data"][$id]['layer'][$view]["recv_ip3"] = $this->recv_ip3;
      $obj["Dec"]["data"][$id]['layer'][$view]["recv_ip4"] = $this->recv_ip4;
      $obj["Dec"]["data"][$id]['layer'][$view]["recv_port2"] = $this->recv_port2;
      $obj["Dec"]["data"][$id]['layer'][$view]["recv_port3"] = $this->recv_port3;
      $obj["Dec"]["data"][$id]['layer'][$view]["recv_port4"] = $this->recv_port4;
    }
    if($this->a_codec == "none"){
      $obj["Dec"]["data"][$id]['layer'][$view]["two_way_audio"] = "off";
    }else{
      $obj["Dec"]["data"][$id]['layer'][$view]["two_way_audio"] = $this->two_way_audio;
    }
    if ($this->a_codec != "none" && $this->two_way_audio == "on") {
      $obj["Dec"]["data"][$id]['layer'][$view]["two_way_ip"] = $this->two_way_address;
      $obj["Dec"]["data"][$id]['layer'][$view]["two_way_port"] = $this->two_way_port;
      $obj["Dec"]["data"][$id]['layer'][$view]["a_bitrate"] = $this->two_way_bit;
      if ($this->two_way_bit == "custom") {
        $obj["Dec"]["data"][$id]['layer'][$view]["a_bitrate_custom"] = $this->two_way_bit_custom;
      }
      $obj["Dec"]["data"][$id]['layer'][$view]["two_way_volume"] = $this->two_way_volume;
    }
    $obj["Dec"]["data"][$id]['layer'][$view]["sync"] = $this->sync;
    if ($this->sync == 2) {
      $obj["Dec"]["data"][$id]['layer'][$view]["dlyrc"] = $this->dlyrc;
      $obj["Dec"]["data"][$id]['layer'][$view]["novideo"] = $this->novideo;
    }
    $obj["Dec"]["data"][$id]['layer'][$view]["function"] = $this->function;
    if($this->sync === 2 && $this->function === 2){
      $obj["Dec"]["data"][$id]['layer'][$view]["delay_time"] = $this->delay_time;
      $obj["Dec"]["data"][$id]['layer'][$view]["delay_time_custom"] = $this->delay_time_custom;
    }else{
      $obj["Dec"]["data"][$id]['layer'][$view]["jitter"] = $this->jitter;
    }
    $obj["Dec"]["data"][$id]['layer'][$view]["cngc"] = $this->cngc;
    if ($this->function == 1 || $this->function == 2 || $this->function == 4) {
      $obj["Dec"]["data"][$id]['layer'][$view]["encoder_ip"] = $this->encoder_address;
      $obj["Dec"]["data"][$id]['layer'][$view]["encoder_port"] = $this->encoder_port;
    }
    $obj["Dec"]["data"][$id]['layer'][$view]["encryption"] = $this->encryption;
    $obj["Dec"]["data"][$id]['layer'][$view]["ttl"] = $this->ttl;
    if ($this->view == 0) {
      $obj["Dec"]["data"][$id]['layer'][$view]["storage_file"] = $this->storage_file;
      if ($this->storage_file != "off") {
        $obj["Dec"]["data"][$id]['layer'][$view]["storage_path"] = $this->storage_path;
        $obj["Dec"]["data"][$id]['layer'][$view]["storage_bit"] = $this->storage_bit;
      }
    }
    writeSettingData($obj);
  }
}
