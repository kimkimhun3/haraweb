<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");
require_once(dirname(__FILE__) . "/../model/outstreams.php");

class OutstreamsRTSP extends Outstreams
{
  public $port = "";
  public $username = "";
  public $password = "";

  function __construct($id = null)
  {
    if (!empty($id)) {
      $rtn = readSettingData("id", $id);
      parent::__construct($id,$rtn);
      if($this->v_codec === ""){
        return;
      }
      $rtn = readSettingData("id", $id);
      if (isset($rtn["port"])) $this->port = (int)$rtn["port"];
      if (isset($rtn["username"])) $this->username = $rtn["username"];
      if (isset($rtn["password"])) $this->password = $rtn["password"];
    }
  }
  public function getVariable(){
    $common = $this->getCommonVariable();
    $common2 = $this->getCommonVariable2();
    $member = array();
    $member["id"] = $this->id;
    $member["label"] = $this->label;
    $member["port"] = $this->port;
    if (isset($this->username))$member["username"] = $this->username;
    if (isset($this->password))$member["password"] = $this->password;
    $member = array_merge($member, $common);
    $member = array_merge($member, $common2);
    return $member;
  }
  function set_port($port)
  {
    global $arrLang_en;
    if (!is_int($port) || !portValueCheck($port)) {
      return array("port", $arrLang_en["validation"]["port"]);
    }
    $this->port = (int)$port;
  }
  function set_username($username)
  {
    global $arrLang_en;
    if ($username !== "") {
      $err_msg = "";
      if (!checkPatternMatch("symbol", $username)) {
        $err_msg = $arrLang_en["validation"]["alphanumber"];
      } else if (checkPatternMatch("number", substr($username, 0, 1))) {
        $err_msg = $arrLang_en["validation"]["head_numerics_ng"];
      } else if (!numberCheck(mb_strlen($username), 1, 32)) {
        $err_msg = $arrLang_en["validation"]["string32"];
      }
      if ($err_msg === "") {
        $this->username = $username;
      } else {
        return array("username", $err_msg);
      }
    }
  }
  function set_password($password)
  {
    global $arrLang_en;
    if ($password !== "") {
      if (checkPatternMatch("symbol", $password) && numberCheck(mb_strlen($password), 1, 32)) {
        $this->password = $password;
      } else {
        return array("password", $arrLang_en["validation"]["alphanumber"]);
      }
    }
  }
  function set_username_and_password($username, $password)
  {
    global $arrLang_en;
    if($username === "" && $password === ""){
      return;
    }
    if ($username === "" && $password !== "") {
      return array("username", $arrLang_en["validation"]["required"]);
    }
    if ($username !== "" && $password === "") {
      return array("password", $arrLang_en["validation"]["required"]);
    }
    if (!(checkPatternMatch("symbol", $password) && numberCheck(mb_strlen($password), 1, 32))) {
      return array("password", $arrLang_en["validation"]["alphanumber"]); 
    }
    $err_msg = "";
    if (!checkPatternMatch("symbol", $username)) {
      $err_msg = $arrLang_en["validation"]["alphanumber"];
    } else if (checkPatternMatch("number", substr($username, 0, 1))) {
      $err_msg = $arrLang_en["validation"]["head_numerics_ng"];
    } else if (!numberCheck(mb_strlen($username), 1, 32)) {
      $err_msg = $arrLang_en["validation"]["string32"];
    }
    if ($err_msg != "") {
      return array("username", $err_msg);
    } 
    $this->username = $username;
    $this->password = $password;
  }
  public function checkParam($put){
    //$this->paramcheckrtn[] = $this->set_id_rtsp($put["id"] ?? "");
    parent::checkParam($put);
    $this->paramcheckrtn[] = $this->set_port($put["port"] ?? "");
    $this->paramcheckrtn[] = $this->set_username_and_password($put["username"] ?? "",$put["password"] ?? "");
    $this->paramcheckrtn[] = $this->set_intra_type($put["intra_type"]?? "");
    $rtn = array_filter($this->paramcheckrtn, function ($value) {
      return $value !== null;
    });
    return $rtn;
  }
  public function writeSettings($key,&$obj){
    parent::writeSettings($key,$obj);
    $obj["Enc"]["data"][$key]["port"] = $this->port;
    $obj["Enc"]["data"][$key]["username"] = $this->username;
    $obj["Enc"]["data"][$key]["password"] = $this->password;
    writeSettingData($obj);
  }
}
