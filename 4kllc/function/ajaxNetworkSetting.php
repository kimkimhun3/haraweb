<?php
include_once 'function.php';
//Log Write
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}
$rtn = array("result" => false, "msg" => "Invalid Access!");
header("Content-type: application/json; charset=UTF-8");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo json_encode($rtn);
  exit;
}
if (!isset($_POST["kind"]) && !isset($_POST["status"]) || (isset($_POST["kind"]) && ($_POST["kind"] != "basic" && $_POST["kind"] != "ddns" && $_POST["kind"] != "snmp" && $_POST["kind"] != "webrtc"))) {
  echo json_encode($rtn);
  exit;
}
if (isset($_POST["status"])) {
  $kind = $_POST["status"];
  if ($kind == "ddns") {
    $result = getDDNSStatus();
  } else {
    $result = getNtpStatus();
  }
  echo json_encode($result);
  exit;
}
$kind = $_POST["kind"];
switch ($kind) {
  case "basic":
    if (
      !isset($_POST['ntp_select']) || !isset($_POST['time_zone'])
      || !isset($_POST['server_ipaddress']) || !isset($_POST['interval'])
      || !isset($_POST['ip_auto_select']) || !isset($_POST['my_ip'])
      || !isset($_POST['netmask']) || !isset($_POST['dgw'])
      || !isset($_POST["alias_ip"]) || !isset($_POST["alias_snm"])
      || !isset($_POST['mtu']) || !isset($_POST['ip_auto_select2'])
      || !isset($_POST['preferred_dns_ip']) || !isset($_POST['alternate_dns_ip'])
      || ($_POST['ntp_select'] != "off" && $_POST['ntp_select'] != "on")
      || ($_POST["ip_auto_select"] != "dhcp" && $_POST["ip_auto_select"] != "static")
      || ($_POST["ip_auto_select2"] != "dhcp" && $_POST["ip_auto_select2"] != "static")
      || !numberCheck($_POST["interval"], 1, 24)
      || !numberCheck($_POST["mtu"], 600, 1500)
      || ($_POST["ntp_select"] == "on" && !validateIPorDomain($_POST["server_ipaddress"]))
      || ($_POST["ip_auto_select"] == "static" && (!filter_var($_POST['my_ip'], FILTER_VALIDATE_IP) || !filter_var($_POST['netmask'], FILTER_VALIDATE_IP) || !filter_var($_POST['dgw'], FILTER_VALIDATE_IP)))
      || ($_POST["ip_auto_select"] == "static" && (!filter_var($_POST['preferred_dns_ip'], FILTER_VALIDATE_IP) || !filter_var($_POST['alternate_dns_ip'], FILTER_VALIDATE_IP)))
      || ($_POST["ip_auto_select"] == "static" && !isValidSubnetMask($_POST["netmask"]))
      || !isset($_POST["power_off"])
      || !isset($_POST["wtime"])
      || ($_POST["power_off"] != "true" && $_POST["power_off"] != "false")
      || ($_POST["power_off"] == "true" && !numberCheck($_POST["wtime"], 10, 180))
      || ($_POST["alias_ip"] !== "" && !filter_var($_POST["alias_ip"], FILTER_VALIDATE_IP))
      || ($_POST["alias_snm"] !== "" && !filter_var($_POST["alias_snm"], FILTER_VALIDATE_IP))
      || ($_POST["alias_ip"] !== "" && $_POST["alias_snm"] === "")
      || ($_POST["alias_ip"] === "" && $_POST["alias_snm"] !== "")
    ) {
      echo json_encode($rtn);
      exit;
    }
    if ($_POST["ip_auto_select"] == "static") {
      if (!checkIPandDgw($_POST['my_ip'], $_POST['dgw'], $_POST['netmask'])) {
        echo json_encode($rtn);
        exit;
      }
    }
    if($_POST["ip_auto_select"] == "static" && $_POST["ip_auto_select2"] == "static"){
      $_POST["power_off"] = "false";
    }
    $_POST["power_off"] = ($_POST["power_off"] === "true");
    $_POST["power_off"] = boolval($_POST["power_off"]);
    if(!numberCheck($_POST["wtime"],10,180)){
      $_POST["wtime"] = 60;
    }
    break;
  case "ddns":
    if (
      !isset($_POST["ddns"]) || !numberCheck($_POST["ddns"], 0, 3)
      || ($_POST["ddns"] != "0" && (!isset($_POST["ddns_username"]) || !isset($_POST["ddns_password"]) || !isset($_POST["ddns_cycle"])))
      || ($_POST["ddns"] != "1" && !isset($_POST["ddns_address"]))
      || ($_POST["ddns"] != "0" && (strlen($_POST["ddns_username"]) > 16 || strlen($_POST["ddns_username"]) < 1))
      || ($_POST["ddns"] != "0" && (strlen($_POST["ddns_password"]) > 16 || strlen($_POST["ddns_password"]) < 1))
      || ($_POST["ddns"] == "1" && (strlen($_POST["ddns_address"]) > 32 || strlen($_POST["ddns_address"]) < 1 || !validateIPorDomain($_POST["ddns_address"])))
      || ($_POST["ddns"] != "0" && !numberCheck($_POST["ddns_cycle"], 1, 60))
    ) {
      echo json_encode($rtn);
      exit;
    }
    break;
  case "snmp":
    if (
      !isset($_POST["snmp"])
      || ($_POST["snmp"] != "true" && $_POST["snmp"] != "false")
      || ($_POST["snmp"] == "true" && (!isset($_POST["snmp_address"]) || strlen($_POST["snmp_address"]) > 32 || strlen($_POST["snmp_address"]) < 1  || !validateIPorDomain($_POST["snmp_address"])))
      || (isset($_POST["snmp_trap_item"]) && !empty(array_diff($_POST["snmp_trap_item"], array("1", "2", "3"))))
    ) {
      echo json_encode($rtn);
      exit;
    }
    if (isset($_POST['snmp_trap_item'])) {
      $snmp_trap_item = array_map('intval', $_POST['snmp_trap_item']);
    }else{
      $snmp_trap_item = [];
    }
    $_POST["snmp"] = ($_POST["snmp"] === "true");
    break;
  case "webrtc":
    if (
      !isset($_POST["webserver_port"]) 
      || !isset($_POST["server_port"])
      || !isset($_POST["turn_url"]) 
      || !isset($_POST["stun_url"])
      || !numberCheck($_POST["webserver_port"], 1024, 65535)
      || !numberCheck($_POST["server_port"], 1024, 65535)
      || (strlen($_POST["turn_url"]) > 0 && strlen($_POST["turn_url"]) > 200)
      || (strlen($_POST["stun_url"]) > 0 && strlen($_POST["stun_url"]) > 200)
    ) {
      echo json_encode($rtn);
      exit;
    }
    break;
}
$isRun = checkStatus("");
if ($isRun) {
  $rtn["msg"] = $arrLang["message"]["enc_error"];
  if ($obj["mode"] == "Dec") {
    $rtn["msg"] = $arrLang["message"]["dec_error"];
  }
  echo json_encode($rtn);
  exit;
}

//Log Write
LogOut("INFO", "Network " . $_POST["kind"] . " Setting Start");

//Set a Data for object
switch ($kind) {
  case "basic":
    //network parameters check
    $result = chkNWparam(
      $_POST['ntp_select'],
      $_POST['time_zone'],
      (int)$_POST['interval'],
      $_POST['server_ipaddress'],
      $_POST['ip_auto_select'],
      $_POST['my_ip'],
      $_POST['netmask'],
      $_POST['dgw'],
      (int)$_POST['mtu'],
      $_POST['ip_auto_select2'],
      $_POST['preferred_dns_ip'],
      $_POST['alternate_dns_ip'],
      (bool)$_POST["power_off"],
      (int)$_POST['wtime'],
      $_POST['alias_ip'],
      $_POST['alias_snm']
    );
    if ($result[0]) {
      $result = setNetwork_new($result["param"]);
      $obj[$obj["mode"]]['network']["ntp_select"] = $_POST['ntp_select'];
      $obj[$obj["mode"]]['network']["time_zone"] = $_POST['time_zone'];
      $obj[$obj["mode"]]['network']["server_ipaddress"] = $_POST['server_ipaddress'];
      $obj[$obj["mode"]]['network']["interval"] = (int)$_POST['interval'];
      $obj[$obj["mode"]]['network']["ip_auto_select"] = $_POST['ip_auto_select'];
      $obj[$obj["mode"]]['network']["my_ip"] = $_POST['my_ip'];
      $obj[$obj["mode"]]['network']["netmask"] = $_POST['netmask'];
      $obj[$obj["mode"]]['network']["dgw"] = $_POST['dgw'];
      $obj[$obj["mode"]]['network']["mtu"] = (int)$_POST['mtu'];
      $obj[$obj["mode"]]['network']["ip_auto_select2"] = $_POST['ip_auto_select2'];
      $obj[$obj["mode"]]['network']["preferred_dns_ip"] = $_POST['preferred_dns_ip'];
      $obj[$obj["mode"]]['network']["alternate_dns_ip"] = $_POST['alternate_dns_ip'];
      $obj[$obj["mode"]]['network']["power_off"] = (bool)$_POST['power_off'];
      $obj[$obj["mode"]]['network']["wtime"] = (int)$_POST['wtime'];
      $obj[$obj["mode"]]['network']["alias_ip"] = $_POST['alias_ip'];
      $obj[$obj["mode"]]['network']["alias_snm"] = $_POST['alias_snm'];
      writeSettingData($obj);
    }
    break;
  case "ddns":
    $result = setDDNS2((int)$_POST['ddns'],$_POST['ddns_username'],$_POST['ddns_password'],$_POST['ddns_cycle'],$_POST['ddns_address']);
    if($result[0]){
      $obj[$obj["mode"]]['network']["ddns"] = (int)$_POST['ddns'];
      if ($_POST['ddns'] != "0") {
        $obj[$obj["mode"]]['network']["ddns_username"] = $_POST['ddns_username'];
        $obj[$obj["mode"]]['network']["ddns_password"] = $_POST['ddns_password'];
        $obj[$obj["mode"]]['network']["ddns_cycle"] = (int)$_POST['ddns_cycle'];
        if ($_POST['ddns'] == "1") {
          $obj[$obj["mode"]]['network']["ddns_address"] = $_POST['ddns_address'];
        }
      }
      writeSettingData($obj);
    }
    break;
  case "snmp":
    $result = setSNMP2($_POST['snmp'],$_POST['snmp_address'],$snmp_trap_item);
    if($result[0]){
      $obj[$obj["mode"]]['network']["snmp"] = $_POST['snmp'];
      if ($_POST['snmp']) {
        $obj[$obj["mode"]]['network']["snmp_community"] = "public";
        $obj[$obj["mode"]]['network']["snmp_address"] = $_POST['snmp_address'];
        $obj[$obj["mode"]]['network']["snmp_trap_item"] = $snmp_trap_item;
      }else{
        $obj[$obj["mode"]]['network']["snmp_trap_item"] = [];
      }
      writeSettingData($obj);
    }
    break;
  case "webrtc":
    $result = setWebRTC($_POST['turn_url'], $_POST['stun_url'], (int)$_POST['webserver_port'], (int)$_POST['server_port']);
    if($result[0]){
      $obj[$obj["mode"]]['network']["webrtc_turn_url"] = $_POST['turn_url'];
      $obj[$obj["mode"]]['network']["webrtc_stun_url"] = $_POST['stun_url'];
      $obj[$obj["mode"]]['network']["webrtc_webserver_port"] = (int)$_POST['webserver_port'];
      $obj[$obj["mode"]]['network']["webrtc_server_port"] = (int)$_POST['server_port'];
      writeSettingData($obj);
    }
    break;
}

if ($result[0]) {
  $rtn["result"] = true;
  $rtn["msg"] = $arrLang["message"]["setting_ok"];
  if ($kind == "basic") {
    $rtn["msg"] = $arrLang["message"]["re_access"];
    $result_ntp = getNtpStatus();
    $rtn["ntp_sts"] = $result_ntp;
  } else if ($kind == "ddns") {
    $result_ddns = getDDNSStatus();
    $rtn["ddns_sts"] = $result_ddns;
  }
} else {
  $rtn["msg"] = $result[2];
}

//Log Write
LogOut("INFO", "Network " . $_POST["kind"] . " Setting End");

echo json_encode($rtn);
exit;