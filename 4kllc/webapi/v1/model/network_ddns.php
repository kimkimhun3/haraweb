<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");

class Network_ddns
{
  public $ddns = 0;
  public $username = "";
  public $password = "";
  public $cycle = "";
  public $address = "";
  public $status = 3;

  function __construct($flg = false)
  {
    if ($flg) {
      $rtn = readSettingData("network");
      if (isset($rtn["ddns"])) $this->ddns = $rtn["ddns"];
      if (isset($rtn["ddns_username"])) $this->username = $rtn["ddns_username"];
      if (isset($rtn["ddns_password"])) $this->password = $rtn["ddns_password"];
      if (isset($rtn["ddns_cycle"])) $this->cycle = (int)$rtn["ddns_cycle"];
      if (isset($rtn["ddns_address"])) $this->address = $rtn["ddns_address"];
      $status = getDDNSStatus();
      $this->status = $status["status"];
      if ($this->ddns != 1) {
        unset($this->address);
      }
      if ($this->ddns == 0) {
        unset($this->username, $this->password, $this->cycle, $this->address);
      }
    }
  }

  public function set_ddns($ddns)
  {
    if (!numberCheck($ddns, 0, 3)) {
      return array("ddns", "must be between 0 and 3.");
    }
    $this->ddns = $ddns;
  }
  public function set_username($username)
  {
    if ($this->ddns !== 0) {
      if (!$this->validateString($username, 16)) {
        return array("username", "Alphanumeric symbols (. -) 16 characters or less");
      }
      $this->username = $username;
    }
  }
  public function set_password($password)
  {
    if ($this->ddns !== 0) {
      if (!$this->validateString($password, 16)) {
        return array("password", "Alphanumeric symbols (. -) 16 characters or less");
      }
      $this->password = $password;
    }
  }
  public function set_cycle($cycle)
  {
    global $ddns_cycle;
    if ($this->ddns !== 0) {
      if (!in_array($cycle, $ddns_cycle,true)) {
        return array("cycle", "The following strings can be specified:" . implode(",", $ddns_cycle));
      }
      $this->cycle = (int)$cycle;
    }
  }
  public function set_address($address)
  {
    global $arrLang_en;
    if ($this->ddns == 1) {
      if(strlen($address) > 32){
        return array("ip", $arrLang_en["validation"]["string32"]);
      }
      if (!validateIPorDomain($address)) {
        return array("address", $arrLang_en["validation"]["ip_domain"]);
      }
      $this->address = $address;
    }
  }

  function validateString($input, $maxlen)
  {
    if (preg_match('/^[a-zA-Z0-9.-]{1,' . $maxlen . '}$/', $input)) {
      return true;
    } else {
      return false;
    }
  }
  /**
   * DDNS-run
   * @param [Network_ddns] $network
   * @return [array()] 設定結果配列
   */
  function setDDNS_param($network)
  {
    if($network->ddns == 0){
      $cmd = "DDNS-end";
      $param = "";
      $result = doCommand($cmd, $param);
    }else{
      $cmd = "DDNS-run";
      $param = "--server=" . $network->ddns . " --login=" . $network->username . ":" . $network->password;
      if ($network->ddns == 1) {
        $param .= " --domain=" . $network->address;
      }
      $param .= " --interval=" . $network->cycle;
      $result = doCommand($cmd, $param);
    }
    return $result;
  }
}
