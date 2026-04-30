<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");

class InstreamsSRT extends Instreams
{

  public $cnct_mode = "";
  public $address = "";
  public $port = 7010;
  public $aes_select = "";
  public $password = "";
  public $jitter = 100;
  public $audio_sync = "on";

  function __construct($id = null, $view = 0)
  {
    if (!empty($id)) {
      $rtn = readSettingData("id", $id)["layer"][$view];
      parent::__construct($id,$rtn);
      if($this->v_codec === ""){
        return;
      }
      if (isset($rtn["cnct_mode"])) $this->cnct_mode = $rtn["cnct_mode"];
      if (isset($rtn["ip"])) $this->address = $rtn["ip"];
      if (isset($rtn["port"])) $this->port = (int)$rtn["port"];
      if (isset($rtn["aes_select"])) $this->aes_select = $rtn["aes_select"];
      if (isset($rtn["password"])) $this->password = $rtn["password"];
      if (isset($rtn["audio_sync"])) {
        if ($rtn["audio_sync"] == "on") {
          $this->audio_sync = true;
        } else {
          $this->audio_sync = false;
        }
      }
      if (isset($rtn["jitter"])) $this->jitter = (int)$rtn["jitter"];
      if($this->cnct_mode != "caller"){
        unset($this->address);
      }
      if($this->a_codec == "none"){
        unset($this->audio_sync);
      }
      if($this->aes_select == "none"){
        unset($this->password);
      }
    }
  }
  public function set_id($id)
  {
    if (!is_int($id) || ($id != 21 && $id != 22)) {
      return array("id", "must be 21-22.");
    } else {
      $this->id = $id;
    }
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
    if (in_array($aes_select, $arrAesSelect,true)) {
      $this->aes_select = $aes_select;
    } else {
      return array("aes_select", "The following strings can be specified:" . implode(",", $arrAesSelect));
    }
  }
  public function set_password($password)
  {
    global $arrLang_en;
    if ($this->aes_select == "aes128" || $this->aes_select == "aes256") {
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
  }
  public function set_jitter($jitter)
  {
    global $arrJitter;
    if (!in_array($jitter, $arrJitter,true)) {
      return array("jitter", "The following strings can be specified:" . implode(",", $arrJitter));
    }
    $this->jitter = (int)$jitter;
  }
  public function set_audio_sync($audio_sync)
  {
    if($this->a_codec == "none"){
      $this->audio_sync = "off";
      return;
    }
    if ($this->view == 0 || $this->view == 1) {
      if($this->a_codec == "none"){
        return;
      }
      if ($audio_sync === true) {
        if ($this->a_codec == "aac" || $this->a_codec == "opus") {
          $this->audio_sync = "on";
        } else if ($this->a_codec == "none") {
          return array("audio_sync", "must be off when a_codec is none.");
        }
      } else if ($audio_sync === false) {
        $this->audio_sync = "off";
      } else {
        return array("audio_sync", "must be true or false.");
      }
    } else {
      if($audio_sync === true){
        return array("audio_sync", "must be false when view is " . $this->view . ".");
      }
      $this->audio_sync = "off";
    }
  }
  public function getVariable(){
    $common = $this->getCommonVariable();
    $member = array();
    $member["id"] = $this->id;
    $member["view"] = $this->view;
    $member["label"] = $this->label;
    $member["cnct_mode"] = $this->cnct_mode;
    if(isset($this->address))$member["address"] = $this->address;
    $member["port"] = $this->port;
    $member["aes_select"] = $this->aes_select;
    if(isset($this->password))$member["password"] = $this->password;
    $member["jitter"] = $this->jitter;
    $member = array_merge($member, $common);
    if(isset($this->audio_sync))$member["audio_sync"] = $this->audio_sync;
    return $member;
  }
  public function checkParam($put){
    //$this->paramcheckrtn[] = $this->set_id($put["id"] ?? "");
    parent::checkParam($put);
    $this->paramcheckrtn[] = $this->set_cnct_mode($put["cnct_mode"] ?? "");
    $this->paramcheckrtn[] = $this->set_address($put["address"] ?? "");
    $this->paramcheckrtn[] = $this->set_port($put["port"] ?? "");
    $this->paramcheckrtn[] = $this->set_aes_select($put["aes_select"] ?? "");
    $this->paramcheckrtn[] = $this->set_password($put["password"] ?? "");
    $this->paramcheckrtn[] = $this->set_jitter($put["jitter"] ?? "");
    $this->paramcheckrtn[] = $this->set_audio_sync($put["audio_sync"] ?? "");
    $rtn = array_filter($this->paramcheckrtn, function ($value) {
      return $value !== null;
    });
    return $rtn;
  }

  public function writeSettings($id,$view,&$obj){
    parent::writeSettings($id,$view,$obj);
    $obj["Dec"]["data"][$id]['layer'][$view]["cnct_mode"]=$this->cnct_mode;
    if($this->cnct_mode == "caller"){
      $obj["Dec"]["data"][$id]['layer'][$view]["ip"]=$this->address;
    }
    $obj["Dec"]["data"][$id]['layer'][$view]["port"]=$this->port;
    $obj["Dec"]["data"][$id]['layer'][$view]["aes_select"]=$this->aes_select;
    if($this->aes_select != "none"){
      $obj["Dec"]["data"][$id]['layer'][$view]["password"]=$this->password;
    }
    $obj["Dec"]["data"][$id]['layer'][$view]["jitter"]=$this->jitter;
    if($this->a_codec != "none"){
      $obj["Dec"]["data"][$id]['layer'][$view]["audio_sync"]=$this->audio_sync;
    }
    writeSettingData($obj);
  }
}
