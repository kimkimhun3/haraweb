<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");

class Ipfilter
{
  public $use_flag = false;
  public $address_list =[];

  function __construct($flg = false)
  {
    if ($flg) {
      $rtn = readSettingData("ipfilter");
      if (isset($rtn["use_flag"])) {
        if ($rtn["use_flag"] == "on") {
          $status = getIPfilterStatus();
          $this->use_flag = true;
          if (isset($rtn["data"])) {
            $index = 0;
            foreach ($rtn["data"] as $ipdata) {
              if (isset($ipdata["use_flag"]) && isset($ipdata["ipaddress"]) && $ipdata["use_flag"]) {
                $tmp = array("address"=>$ipdata["ipaddress"],"status"=>$status[$index]["sts"]);
                if(array_key_exists("ip",$status[$index])){
                  $tmp["ip"] = $status[$index]["ip"];
                }else{
                  $tmp["ip"] = "";
                }
                $this->address_list[] = $tmp;
              }
              $index++;
            }
          }
        }
      }
    }
  }

  public function set_use_flag($use_flag)
  {
    if ($use_flag === true || $use_flag === false) {
      $this->use_flag = $use_flag;
    } else {
      return array("use_flag", "must be true or false.");
    }
  }
  public function set_address_list($address_list)
  {
    global $arrLang_en;
    if ($this->use_flag === true) {
      $addresses = [];
      if (!is_array($address_list) || count($address_list) == 0) {
        return array("address_list", "required");
      }
      if(count($address_list) > 5){
        return array("address_list", "Up to 5 settings are allowed");
      }
      foreach ($address_list as $address) {
        if(strlen($address) > 32){
          return array("address of address_list", $arrLang_en["validation"]["string32"]);
        }
        if (validateIPorDomain($address)) {
          $addresses[] = $address;
        } else {
          return array("address of address_list", $arrLang_en["validation"]["ip_domain"]);
        }
      }
      $ipNumericValues = array_map('ip2long',$address_list);
      $uniqueIpNumericValue = array_unique($ipNumericValues);
      if(count($ipNumericValues) !== count($uniqueIpNumericValue)){
        return array("address_list", "Duplicate settings are not allowed.");
      }
      $this->address_list = $addresses;
    }
  }
}
