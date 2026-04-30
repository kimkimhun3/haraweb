<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");

class Nwtool
{
  public $status = false;

  function __construct()
  {}

  public function set_address($address){
    global $arrLang_en;
    if (strlen($address) > 32) {
      return array("address", $arrLang_en["validation"]["string32"]);
    }
    if (!validateIPorDomain($address)) {
      return array("address", $arrLang_en["validation"]["ip_domain"]);
    }
  }
  public function set_port($port){
    global $arrLang_en;
    if (!is_int($port) || !portValueCheck($port)) {
      return array("port", $arrLang_en["validation"]["port"]);
    }
  }
  public function set_size($size){
    if (!is_int($size) || !numberCheck($size, 600, 1472)) {
      return array("size", "must be between 600 and 1472.");
    }
  }
  public function set_packetsize($size){
    if (!is_int($size) || !numberCheck($size, 54, 1472)) {
      return array("size", "must be between 54 and 1472.");
    }
  }
  public function set_bandwidth($bandwidth){
    if (!is_int($bandwidth) || !numberCheck($bandwidth, 10, 25000)) {
      return array("bandwidth", "must be 10-25000.");
    }
  }
  public function set_filename($filename){
    if($filename === ""){
      return array("filename","required");
    }
  }
  public function set_status(){
    $sts = false;
    $sts_packet = (int)pktCapture("sts")[1][1];//0:stop,1:capturing
    if($sts_packet === 1){
      $sts = true;
    }
    return $sts;
  }
  public function set_capture($type,$filename = ""){
    if($type == "start"){
      $result = pktCapture("start", $filename);
    }else{
      $result = pktCapture("stop");
    }
    return $result;
  }
}