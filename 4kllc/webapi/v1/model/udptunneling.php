<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");

class Udptunneling
{
  public $ch = 0;
  public $iface = "";
  public $end = "";
  public $endtxt = "";
  public $speed = 9600;
  public $data = 8;
  public $parity = "";
  public $stop = 1;
  public $flow = "";
  public $address = "";
  public $port = 6000;

  function __construct($ch)
  {
    global $obj;
    $rtn = readSettingData("tnludp");
    if ($ch > 0) {
      $ch_data = $rtn["ch" . $ch];
      $this->ch = (int)$ch;
      if (isset($ch_data["iface"])) {
        $this->iface = $ch_data["iface"];
      }
      if (isset($ch_data["end"])) {
        $this->end = $ch_data["end"];
      }
      if (isset($ch_data["endtxt"])) {
        $this->endtxt = $ch_data["endtxt"];
      }
      if (isset($ch_data["speed"])) {
        $this->speed = (int)$ch_data["speed"];
      }
      if (isset($ch_data["data"])) {
        $this->data = (int)$ch_data["data"];
      }
      if (isset($ch_data["parity"])) {
        $this->parity = $ch_data["parity"];
      }
      if (isset($ch_data["stop"])) {
        $this->stop = (int)$ch_data["stop"];
      }
      if (isset($ch_data["flow"])) {
        $this->flow = $ch_data["flow"];
      }
      if (isset($ch_data["ip"]) && $ch_data["ip"] !== "") {
        $this->address = $ch_data["ip"];
      }else{
        if($obj["mode"] == "Enc"){
          $this->address = "192.168.25.89";
        }else{
          $this->address = "192.168.25.90";
        }
      }
      if (isset($ch_data["port"])) {
        $this->port = (int)$ch_data["port"];
      }
    }
  }
  public function set_ch($ch,$tnl_ch)
  {
    if (!numberCheck($ch, 1, 4)) {
      return array("ch", "must be between 1 and 4.");
    }
    if($tnl_ch < $ch){
      return array("ch","[ch".$ch."] exceeds the number of configurable channels(".$tnl_ch.")");
    }
    $this->ch = (int)$ch;
  }
  public function set_iface($iface)
  {
    global $arrTnlIface;
    if (in_array($iface, $arrTnlIface,true)) {
      $this->iface = $iface;
    } else {
      return array("iface", "The following strings can be specified:" . implode(",", $arrTnlIface));
    }
  }
  public function set_end($end)
  {
    if ($end == "code" || $end == "time") {
      $this->end = $end;
    } else {
      return array("end", "The following strings can be specified: 'code' , 'time'.");
    }
  }
  public function set_endtxt($endtxt)
  {
    global $arrLang_en;
    if ($this->end == "code") {
      $isInRange = isHexInRange($endtxt);
      if (!$isInRange) {
        return array("endtxt", $arrLang_en["validation"]["tnl_end_code"]);
      }
    } else if ($this->end == "time") {
      if (!numberCheck($endtxt, 10, 1000)) {
        return array("endtxt", "must be between 10 and 1000.");
      }
    }
    $this->endtxt = (string)$endtxt;
  }
  public function set_speed($speed)
  {
    global $arrTnlSpeed;
    if (!is_int($speed) || !in_array($speed, $arrTnlSpeed,true)) {
      return array("speed", "The following strings can be specified:" . implode(",", $arrTnlSpeed));
    }
    $this->speed = (int)$speed;
  }
  public function set_data($data)
  {
    if (!is_int($data) || !numberCheck($data, 7, 8)) {
      return array("data", "The following strings can be specified: 7 , 8.");
    }
    $this->data = (int)$data;
  }
  public function set_parity($parity)
  {
    global $arrTnlParity;
    if (!in_array($parity, $arrTnlParity,true)) {
      return array("parity", "The following strings can be specified:" . implode(",", $arrTnlParity));
    } 
    $this->parity = $parity;
  }
  public function set_stop($stop)
  {
    if (!is_int($stop) || !numberCheck($stop, 1, 2)) {
      return array("stop", "The following strings can be specified: 1 , 2.");
    }
    $this->stop = (int)$stop;
  }
  public function set_flow($flow)
  {
    global $arrTnlFlow;
    if (!in_array($flow, $arrTnlFlow,true)) {
      return array("flow", "The following strings can be specified:" . implode(",", $arrTnlFlow));
    }
    if($this->iface == "RS232"){
      $this->flow = $flow;
      return;
    }
    if ($this->iface == "RS485-2W" && $flow != "none") {
      return array("flow", "must be 'none' when iface is 'RS485-2W'");
    }
    if (($this->iface == "RS485-4W" || $this->iface == "RS422") && $flow == "RTS-CTS") {
      return array("flow", "must be 'none' or 'XON-XOFF' when iface is 'RS485-4W' or 'RS422'");
    }
    $this->flow = $flow;
  }
  public function set_address($address)
  {
    global $arrLang_en;
    if(strlen($address) > 32){
      return array("address", $arrLang_en["validation"]["string32"]);
    }
    if (validateIPorDomain($address)) {
      $this->address = $address;
    } else {
      return array("address", $arrLang_en["validation"]["ip_domain"]);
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
  public function set_startactivech($activech, $chnum)
  {
    if ($activech === "" || !is_array($activech)) {
      return array("ch", "Array elements must be an array of ".$chnum);
    }
    if (count($activech) < $chnum) {
      return array("ch", "Lack of channel settings.");
    }
    foreach ($activech as $value) {
      if ($value !== 0 && $value !== 1) {
        return array("ch", "must be 0 or 1.");
        break;
      }
    }
  }
}
