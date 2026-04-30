<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");

class Network_snmp
{
  public $snmp = false;
  public $address = "";
  public $trap = array();

  function __construct($flg = false)
  {
    if ($flg) {
      $rtn = readSettingData("network");
      if (isset($rtn["snmp"])) $this->snmp = $rtn["snmp"];
      if ($this->snmp == "on") {
        $this->snmp = true;
      } else {
        $this->snmp = false;
      }
      if (isset($rtn["snmp_address"])) $this->address = $rtn["snmp_address"];
      if (isset($rtn["snmp_trap_item"])) $this->trap = $rtn["snmp_trap_item"];
      if (!$this->snmp) {
        unset($this->address, $this->trap);
      }
    }
  }

  public function set_snmp($snmp)
  {
    if ($snmp === true || $snmp === false) {
      $this->snmp = $snmp;
    } else {
      return array("snmp",  "must be 'true' or 'false'.");
    }
  }
  public function set_address($address)
  {
    global $arrLang_en;
    if ($this->snmp) {
      if (strlen($address) > 32) {
        return array( "address",  $arrLang_en["validation"]["string32"]);
      }
      if (!validateIPorDomain($address)) {
        return array( "address",  $arrLang_en["validation"]["ip_domain"]);
      }
      $this->address = $address;
    }
  }
  public function set_trap($trap)
  {
    if ($this->snmp) {
      if (!is_array($trap)) {
        return array( "trap",  "invalid fomat");
      }
      foreach ($trap as $item) {
        if ($item != 1 && $item != 2 && $item != 3) {
          return array( "trap",  "must be 1,2 or 3.");
          break;
        }
      }
      $uniqueValues = array_unique($trap);
      $isDuplicate = count($trap) !== count($uniqueValues);
      if ($isDuplicate) {
        return array( "trap",  "Duplicate values.");
      }
      $this->trap = $trap;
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
  function setSNMP_param($network)
  {
    if($network->snmp){
      $param = "--ctl=on";
    }else{
      $param = "--ctl=off";
    }
    $val = array_reduce($network->trap, function ($carry, $item) {
      if($item == 3){
        $itemval = 4;
      }else{
        $itemval = $item;
      }
      return $carry | $itemval;
    });
    if ($val > 0) {
      $param .= " --sel=" . $val;
    }else{
      $param .= " --sel=0";
    }
    $param .= " " . $network->address;
    $cmd = "SNMP-ctl";
    $result = doCommand($cmd, $param);
    return $result;
  }
}
