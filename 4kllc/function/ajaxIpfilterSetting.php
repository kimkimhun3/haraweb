<?php
include_once 'function.php';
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

if(isset($_POST["status"])){
  echo json_encode(getIPfilterStatus());
  exit;
}
if (
  !isset($_POST['filter']) || !isset($_POST['ipaddress1']) || !isset($_POST['ipaddress2']) || !isset($_POST['ipaddress3'])
  || !isset($_POST['ipaddress4']) || !isset($_POST['ipaddress5'])
  || ($_POST["filter"] != "on" && $_POST["filter"] != "off")
  || ($_POST["filter"] == "on" && $_POST['ipaddress1'] !== "" && !validateIPorDomain($_POST['ipaddress1']))
  || ($_POST["filter"] == "on" && $_POST['ipaddress2'] !== "" && !validateIPorDomain($_POST['ipaddress2']))
  || ($_POST["filter"] == "on" && $_POST['ipaddress3'] !== "" && !validateIPorDomain($_POST['ipaddress3']))
  || ($_POST["filter"] == "on" && $_POST['ipaddress4'] !== "" && !validateIPorDomain($_POST['ipaddress4']))
  || ($_POST["filter"] == "on" && $_POST['ipaddress5'] !== "" && !validateIPorDomain($_POST['ipaddress5']))
) {
  echo json_encode($rtn);
  exit;
}
//EncDec Status check
$snmp_sts = $obj[$obj["mode"]]["network"]["snmp"]?? false;
$tnl_run = false;
$tnlsts = getTNLsts();
if(in_array(1, $tnlsts["runsts"])){
  $tnl_run = true;
}
if (checkStatus("") || $snmp_sts || $tnl_run) {
  $txt = "udp_snmp_run_error_".strtolower($obj['mode']);
  echo json_encode(array("result"=>false,"msg"=>$arrLang["message"][$txt]));
  exit;
}
//Log Write
LogOut("INFO", "Ipfilter Setting Start");
$rtn["msg"] = $arrLang["message"]["result_ok"];
//Set a Data for object
$obj['ipfilter']["use_flag"] = $_POST['filter'];
$obj['ipfilter']["data"][0]["ipaddress"] = $_POST['ipaddress1'];
$obj['ipfilter']["data"][1]["ipaddress"] = $_POST['ipaddress2'];
$obj['ipfilter']["data"][2]["ipaddress"] = $_POST['ipaddress3'];
$obj['ipfilter']["data"][3]["ipaddress"] = $_POST['ipaddress4'];
$obj['ipfilter']["data"][4]["ipaddress"] = $_POST['ipaddress5'];
$param = "";
if (isset($_POST['ch_ip']) && is_array($_POST["ch_ip"])) {
  for ($i = 0; $i < 5; $i++) {
    if (array_search($i + 1, $_POST["ch_ip"]) === false) {
      $obj['ipfilter']["data"][$i]["use_flag"] = false;
    } else {
      $obj['ipfilter']["data"][$i]["use_flag"] = true;
      $obj['ipfilter']["data"][$i]["ipaddress"] = $_POST["ipaddress" . ($i + 1)];
    }
  }
}

//Write a object in Setting File
writeSettingData($obj);

//Command Go
$result = setIpfilter();
if ($result[0]) {
  $rtn["msg"] = $arrLang['message']['result_ok'];
} else {
  $rtn["msg"] = $result[2];
}
//$rtn["sts"] = getIPfilterStatus();
//Log Write
LogOut("INFO", "Ipfilter Setting End");
echo json_encode($rtn);
exit;
