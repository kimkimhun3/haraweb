<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");

class Network
{
  public $ntp_select = "off";
  public $time_zone = "";
  public $ntp_address = "";
  public $interval = "";
  public $ip_auto_select = "";
  public $my_ip = "";
  public $netmask = "";
  public $dgw = "";
  public $mtu = 1400;
  public $alias_ip = "";
  public $alias_snm = "";
  public $ip_auto_select2 = "";
  public $preferred_dns_ip = "";
  public $alternate_dns_ip = "";
  public $power_off = false;
  public $wtime = 60;
  public $ntp_status = 3;
  public $ip_info = ["-.-.-.-", "-.-.-.-", "-.-.-.-"];
  public $dns_info = ["-.-.-.-", "-.-.-.-"];

  function __construct($flg = false)
  {
    if ($flg) {
      $rtn = readSettingData("network");
      if (isset($rtn["ntp_select"])) $this->ntp_select = $rtn["ntp_select"];
      if (isset($rtn["time_zone"])) $this->time_zone = $rtn["time_zone"];
      if (isset($rtn["server_ipaddress"])) $this->ntp_address = $rtn["server_ipaddress"];
      if (isset($rtn["interval"])) $this->interval = (int)$rtn["interval"];
      if (isset($rtn["ip_auto_select"])) $this->ip_auto_select = $rtn["ip_auto_select"];
      if (isset($rtn["my_ip"])) $this->my_ip = $rtn["my_ip"];
      if (isset($rtn["netmask"])) $this->netmask = $rtn["netmask"];
      if (isset($rtn["dgw"])) $this->dgw = $rtn["dgw"];
      if (isset($rtn["mtu"])) $this->mtu = (int)$rtn["mtu"];
      if (isset($rtn["ip_auto_select2"])) $this->ip_auto_select2 = $rtn["ip_auto_select2"];
      if (isset($rtn["preferred_dns_ip"])) $this->preferred_dns_ip = $rtn["preferred_dns_ip"];
      if (isset($rtn["alternate_dns_ip"])) $this->alternate_dns_ip = $rtn["alternate_dns_ip"];
      if (isset($rtn["power_off"])) $this->power_off = $rtn["power_off"];
      if (isset($rtn["wtime"])) $this->wtime = (int)$rtn["wtime"];
      if (isset($rtn["alias_ip"])) $this->alias_ip = $rtn["alias_ip"];
      if (isset($rtn["alias_snm"])) $this->alias_snm = $rtn["alias_snm"];
      if ($this->ip_auto_select === "dhcp") {
        $this->ip_info = getNW("--ip");
      }
      if ($this->ip_auto_select2 === "dhcp") {
        $dns_info = getNW("--dns");
        $this->dns_info = array($dns_info[0], $dns_info[1]);
      }
      $status = getNtpStatus();
      $this->ntp_status = $status["status"];
      if ($this->ntp_select == "off") {
        unset($this->time_zone, $this->ntp_address, $this->interval);
      }
      if ($this->ip_auto_select == "dhcp") {
        unset($this->my_ip, $this->netmask, $this->dgw);
      } else {
        unset($this->ip_info);
      }
      if ($this->ip_auto_select2 == "dhcp") {
        unset($this->alternate_dns_ip, $this->preferred_dns_ip);
      } else {
        unset($this->dns_info);
      }
      if (!$this->power_off) {
        unset($this->wtime);
      }
      if ($this->ip_auto_select == "static" && $this->ip_auto_select2 == "static") {
        unset($this->power_off);
      }
    }
  }

  public function set_ntp_select($ntp_select)
  {
    if ('string' == gettype($ntp_select) && ($ntp_select === "off" || $ntp_select === "on")) {
      $this->ntp_select = $ntp_select;
    } else {
      return array("ntp_select",  "The following strings can be specified: 'off' or 'on'.");
    }
  }
  public function set_time_zone($time_zone)
  {
    global $arrtime_zone;
    if ($this->ntp_select === "on") {
      if (!in_array($time_zone, $arrtime_zone,true)) {
        return array("time_zone",  "The following strings can be specified:" . implode(",", $arrtime_zone));
      } else {
        $this->time_zone = $time_zone;
      }
    }
  }
  public function set_ntp_address($ntp_address)
  {
    global $arrLang_en;
    if ($this->ntp_select === "on") {
      if (strlen($ntp_address) > 32) {
        return array("ntp_address",  $arrLang_en["validation"]["string32"]);
      }
      if (!validateIPorDomain($ntp_address)) {
        return array("ntp_address",  $arrLang_en["validation"]["ip_domain"]);
      } else {
        $this->ntp_address = $ntp_address;
      }
    }
  }
  public function set_interval($interval)
  {
    global $arrinterval;
    if ($this->ntp_select === "on") {
      if (!is_int($interval) || !in_array($interval, $arrinterval,true)) {
        return array("interval",  "The following strings can be specified:" . implode(",", $arrinterval));
      }
      $this->interval = (int)$interval;
    }
  }
  public function set_ip_auto_select($ip_auto_select)
  {
    if ($ip_auto_select != "dhcp" && $ip_auto_select != "static") {
      return array("ip_auto_select",  "The following strings can be specified: 'static' ,'dhcp'.");
    } else {
      $this->ip_auto_select = $ip_auto_select;
    }
  }
  public function set_my_ip($my_ip)
  {
    if ($this->ip_auto_select === "static") {
      if (!filter_var($my_ip, FILTER_VALIDATE_IP)) {
        return array("my_ip",  "must be ipv4 format.");
      } else {
        $this->my_ip = $my_ip;
      }
    }
  }
  public function set_netmask($netmask)
  {
    if ($this->ip_auto_select === "static") {
      if (!isValidSubnetMask($netmask)) {
        return array("netmask",  "must be ipv4 format.");
      } else {
        $this->netmask = $netmask;
      }
    }
  }
  public function set_dgw($dgw)
  {
    if ($this->ip_auto_select === "static") {
      if (!filter_var($dgw, FILTER_VALIDATE_IP)) {
        return array("dgw",  "must be ipv4 format.");
      } else {
        $this->dgw = $dgw;
      }
    }
  }
  public function set_mtu($mtu)
  {
    if (!is_int($mtu) || !numberCheck($mtu, 600, 1500)) {
      return array("mtu",  "must be between 600 and 1500.");
    }
    $this->mtu = (int)$mtu;
  }
  public function set_ip_auto_select2($ip_auto_select2)
  {
    if ($ip_auto_select2 != "dhcp" && $ip_auto_select2 != "static") {
      return array("set_ip_auto_select2", "following strings can be specified: 'static','dhcp'.");
    } else {
      $this->ip_auto_select2 = $ip_auto_select2;
    }
  }
  public function set_preferred_dns_ip($preferred_dns_ip)
  {
    if ($this->ip_auto_select2 === "static") {
      if (!filter_var($preferred_dns_ip, FILTER_VALIDATE_IP)) {
        return array("preferred_dns_ip",  "must be ipv4 format.");
      } else {
        $this->preferred_dns_ip = $preferred_dns_ip;
      }
    }
  }
  public function set_alternate_dns_ip($alternate_dns_ip)
  {
    if ($this->ip_auto_select2 === "static") {
      if (!filter_var($alternate_dns_ip, FILTER_VALIDATE_IP)) {
        return array("alternate_dns_ip",  "must be ipv4 format.");
      } else {
        $this->alternate_dns_ip = $alternate_dns_ip;
      }
    }
  }
  public function set_power_off($power_off)
  {
    if ($this->ip_auto_select == "dhcp" || $this->ip_auto_select2 == "dhcp") {
      if ($power_off !== true && $power_off !== false) {
        return array("power_off",  "must be true or false.");
      }
      $this->power_off = $power_off;
    }
  }
  public function set_wtime($wtime)
  {
    if ($this->power_off) {
      if (!is_int($wtime) || !numberCheck($wtime, 10, 180)) {
        return array("wtime",  "must be between 10 and 180.");
      }
      $this->wtime = (int)$wtime;
    }
  }
  public function set_alias_ip($alias_ip)
  {
    if ($alias_ip === "") {
      $this->alias_ip = "";
      return;
    }
    if (!filter_var($alias_ip, FILTER_VALIDATE_IP)) {
      return array("alias_ip",  "must be ipv4 format.");
    }
    $this->alias_ip = $alias_ip;
  }
  public function set_alias_snm($alias_snm)
  {
    if ($this->alias_ip === "" && $alias_snm === "") {
      $this->alias_snm = "";
      return;
    }
    if ($alias_snm !== "" && $this->alias_ip === "") {
      return array("alias_ip",  "required.");
    }
    if (!isValidSubnetMask($alias_snm)) {
      return array("alias_snm",  "must be ipv4 format.");
    } else {
      $this->alias_snm = $alias_snm;
    }
  }

  function checksubnet()
  {
    if ($this->ip_auto_select == "static") {
      if (!checkIPandDgw($this->my_ip, $this->dgw, $this->netmask)) {
        return array("network error",  "IP Address and Default Gateway are invalid to the netmask.");
      }
    }
  }
}
