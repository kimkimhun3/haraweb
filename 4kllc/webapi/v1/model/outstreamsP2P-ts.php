<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");
require_once(dirname(__FILE__) . "/../model/outstreams.php");

class OutstreamsP2P_ts extends Outstreams
{
  public $format = "ts";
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
  public $ip_dscp = 0;
  public $ttl = 1;
  public $ts_alignment = 7;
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
      $rtn = readSettingData("id", $id);
      if (isset($rtn["multiple_delivery"])) $this->multiple_delivery = $rtn["multiple_delivery"];
      if (isset($rtn["ip1_ipaddress"])) $this->address1 = $rtn["ip1_ipaddress"];
      if (isset($rtn["ip1_dport"])) $this->dport1 = (int)$rtn["ip1_dport"];
      if (isset($rtn["ip1_sport"])) {
        if(isIntegerLike($rtn["ip1_sport"])){
          $this->sport = (int)$rtn["ip1_sport"];
        }
      }
      if (isset($rtn["ip2_ipaddress"])) $this->address2 = $rtn["ip2_ipaddress"];
      if (isset($rtn["ip2_dport"])) $this->dport2 = $rtn["ip2_dport"];
      if (isset($rtn["ip3_ipaddress"])) $this->address3 = $rtn["ip3_ipaddress"];
      if (isset($rtn["ip3_dport"])) $this->dport3 = $rtn["ip3_dport"];
      if (isset($rtn["ip4_ipaddress"])) $this->address4 = $rtn["ip4_ipaddress"];
      if (isset($rtn["ip4_dport"])) $this->dport4 = $rtn["ip4_dport"];
      if (isset($rtn["storage_file"])) $this->storage_file = $rtn["storage_file"];
      if (isset($rtn["storage_path"])) $this->storage_path = $rtn["storage_path"];
      if (isset($rtn["ip_dscp"])) $this->ip_dscp = (int)$rtn["ip_dscp"];
      if (isset($rtn["ttl"])) $this->ttl = (int)$rtn["ttl"];
      if (isset($rtn["ts_alignment"])) $this->ts_alignment = (int)$rtn["ts_alignment"];
      if ($this->storage_file == "off") {
        unset($this->storage_path);
      }
      if ($this->multiple_delivery === false) {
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
    $member["ip_dscp"] = $this->ip_dscp;
    $member["ttl"] = $this->ttl;
    $member = array_merge($member, $common2);
    $member["ts_alignment"] = $this->ts_alignment;
    $member["storage_file"] = $this->storage_file;
    if(isset($this->storage_path)){$member["storage_path"] = $this->storage_path;}
    return $member;
  }
  function set_format($format)
  {
    if ($format != "ts") {
      return array("format", "The following strings can be specified: 'ts'.");
    }
    $this->format = $format;
  }
  function set_sport($sport,$param = ""){
    global $arrLang_en;
    if ($this->multiple_delivery === false) {
      if (!is_int($sport) || !portValueCheck($sport, true)) {
        return array("sport", $arrLang_en["validation"]["port_p2p"] . $arrLang_en["validation"]["even"]);
      }
      $this->sport = $sport;
    }else{
      $this->sport = "";
    }
  }
  /*
  function set_v_framerate($fps, $v_framerate,$coding_mode)
  {
    global $obj,$arrEncVCodec,$arrFps_25, $arrFps_30, $arrFps_50, $arrFps_60;
    if (in_array($this->v_codec, $arrEncVCodec) && $this->v_codec != "none") {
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
      if ($this->a_codec == "none" && $obj["submode"]=="ME") {
        array_push($arrFps, "1/2", "1/3", "1/4", "1/5");
      }
      if (in_array($v_framerate, $arrFps)) {
        $this->v_framerate = $v_framerate;
      } else {
        return array("v_framerate", "The following strings can be specified:" . implode(",", $arrFps));
      }
    }
  }  */

  public function checkParam($put){
    //$this->paramcheckrtn[] = $this->set_id_p2p($put["id"] ?? "");
    parent::checkParam($put);
    $this->paramcheckrtn[] = $this->set_multiple_delivery($put["multiple_delivery"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_sport($put["sport"] ?? "",$this,"sport");
    $this->paramcheckrtn[] = $this->set_address1($put["address1"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_dport1($put["dport1"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_address2($put["address2"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_dport2($put["dport2"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_address_port3($put["address3"] ?? "",$put["dport3"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_address_port4($put["address4"] ?? "",$put["dport4"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_intra_type($put["intra_type"]?? "");
    $this->paramcheckrtn[] = $this->set_ip_dscp($put["ip_dscp"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_ttl($put["ttl"] ?? "",$this);
    $this->paramcheckrtn[] = $this->set_ts_alignment($put["ts_alignment"] ?? "",$this);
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
    $obj["Enc"]["data"][$key]["format"] = "ts";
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
    $obj["Enc"]["data"][$key]["ip_dscp"] = $this->ip_dscp;
    $obj["Enc"]["data"][$key]["ttl"] = $this->ttl;
    $obj["Enc"]["data"][$key]["ts_alignment"] = $this->ts_alignment;
    $obj["Enc"]["data"][$key]["storage_file"] = $this->storage_file;
    if ($this->storage_file != "off") {
      $obj["Enc"]["data"][$key]["storage_path"] = $this->storage_path;
    }
    writeSettingData($obj);
  }
}
