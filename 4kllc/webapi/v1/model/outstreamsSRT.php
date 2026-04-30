<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");
require_once(dirname(__FILE__) . "/../model/outstreams.php");

class OutstreamsSRT extends Outstreams
{
  public $cnct_mode = "listener";
  public $address = "";
  public $port = "";
  public $aes_select = "";
  public $password = "";
  public $latency = 30;
  public $ts_alignment = 7;

  function __construct($id = null)
  {
    if (!empty($id)) {
      $rtn = readSettingData("id", $id);
      parent::__construct($id,$rtn);
      if($this->v_codec === ""){
        return;
      }
      $rtn = readSettingData("id", $id);
      if (isset($rtn["cnct_mode"])) $this->cnct_mode = $rtn["cnct_mode"];
      if (isset($rtn["ip"])) $this->address = $rtn["ip"];
      if (isset($rtn["port"])) $this->port = (int)$rtn["port"];
      if (isset($rtn["aes_select"])) $this->aes_select = $rtn["aes_select"];
      if (isset($rtn["password"])) $this->password = $rtn["password"];
      if (isset($rtn["latency"])) $this->latency = (int)$rtn["latency"];
      if (isset($rtn["ts_alignment"])) $this->ts_alignment = (int)$rtn["ts_alignment"];
      if ($this->cnct_mode == "listener") {
        unset($this->address);
      }
      if ($this->aes_select == "none") {
        unset($this->password);
      }
    }
  }
  public function getVariable(){
    $common = $this->getCommonVariable();
    $common2 = $this->getCommonVariable2();
    $member = array();
    $member["id"] = $this->id;
    $member["label"] = $this->label;
    $member["cnct_mode"] = $this->cnct_mode;
    if (isset($this->address))$member["address"] = $this->address;
    $member["port"] = $this->port;
    $member["aes_select"] = $this->aes_select;
    if (isset($this->password))$member["password"] = $this->password;
    $member = array_merge($member, $common);
    $member["latency"] = $this->latency;
    $member["ts_alignment"] = $this->ts_alignment;
    $member = array_merge($member, $common2);
    return $member;
  }
  public function set_cnct_mode($cnct_mode)
  {
    global $connection_mode;
    if (in_array($cnct_mode, $connection_mode,true)) {
      $this->cnct_mode = $cnct_mode;
    } else {
      return array("cnct_mode", "The following strings can be specified:" . implode(",", $connection_mode));
    }
  }
  public function set_address($address)
  {
    global $arrLang_en;
    if ($this->cnct_mode == "caller") {
      if(strlen($address) > 32){
        return array("address", $arrLang_en["validation"]["string32"]);
      }
      if (validateIPorDomain($address)) {
        $this->address = $address;
      } else {
        return array("address", $arrLang_en["validation"]["ip_domain"]);
      }
    }
  }
  public function set_port($port)
  {
    global $arrLang_en;
    if (!is_int($port) || !portValueCheck($port)) {
      return array("port", $arrLang_en["validation"]["port"]);
    }
    $this->port = (int)$port;
  }
  public function set_aes_select($aes_select)
  {
    global $arrAesSelect;
    if (!in_array($aes_select, $arrAesSelect,true)) {
      return array("aes_select", "The following strings can be specified:" . implode(",", $arrAesSelect));
    }
    $this->aes_select = $aes_select;
  }
  public function set_password($password)
  {
    global $arrLang_en;
    if($this->aes_select == "none"){
      return;
    }
    $string_max = 32;
    $string_min = 17;
    $err_msg = $arrLang_en["validation"]["aes256"];
    if ($this->aes_select == "aes128") {
      $string_max = 16;
      $string_min = 10;
      $err_msg = $arrLang_en["validation"]["aes128"];
    }
    if (checkPatternMatch("symbol", $password) && numberCheck(mb_strlen($password), $string_min, $string_max)) {
      $this->password = $password;
    } else {
      return array("password", $err_msg);
    }
  }
  public function set_latency($latency)
  {
    global $arrLatencySrt;
    if (!is_int($latency) || !in_array($latency, $arrLatencySrt,true)) {
      return array("latency", "The following strings can be specified:" . implode(",", $arrLatencySrt));
    }
    $this->latency = (int)$latency;
  }
  public function checkParam($put){
    //$this->paramcheckrtn[] = $this->set_id_srt($put["id"] ?? "");
    parent::checkParam($put);
    $this->paramcheckrtn[] = $this->set_cnct_mode($put["cnct_mode"] ?? "");
    $this->paramcheckrtn[] = $this->set_address($put["address"] ?? "");
    $this->paramcheckrtn[] = $this->set_port($put["port"] ?? "");
    $this->paramcheckrtn[] = $this->set_aes_select($put["aes_select"] ?? "");
    $this->paramcheckrtn[] = $this->set_password($put["password"] ?? "");
    $this->paramcheckrtn[] = $this->set_latency($put["latency"] ?? "");
    $this->paramcheckrtn[] = $this->set_intra_type($put["intra_type"]?? "");
    $this->paramcheckrtn[] = $this->set_ts_alignment($put["ts_alignment"] ?? "",$this);
    $rtn = array_filter($this->paramcheckrtn, function ($value) {
      return $value !== null;
    });
    return $rtn;
  }
  public function writeSettings($key,&$obj){
    parent::writeSettings($key,$obj);
    $obj["Enc"]["data"][$key]["cnct_mode"] = $this->cnct_mode;
    $obj["Enc"]["data"][$key]["ip"] = $this->address;
    $obj["Enc"]["data"][$key]["port"] = $this->port;
    $obj["Enc"]["data"][$key]["aes_select"] = $this->aes_select;
    $obj["Enc"]["data"][$key]["password"] = $this->password;
    $obj["Enc"]["data"][$key]["latency"] = $this->latency;
    $obj["Enc"]["data"][$key]["ts_alignment"] = $this->ts_alignment;
    writeSettingData($obj);
  }
}
