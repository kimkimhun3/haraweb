<?php
require_once(dirname(__FILE__) . "/../../model/network.php");
require_once(dirname(__FILE__) . "/../../model/network_ddns.php");
require_once(dirname(__FILE__) . "/../../model/network_snmp.php");
require_once(dirname(__FILE__) . "/../../../config/paramlist.php");
require_once(dirname(__FILE__) . "/../../../../function/function.php");
require_once(dirname(__FILE__) ."/../../../vendor/autoload.php");
use Spatie\Async\Pool;

class NetworkController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function get($type = "basic"): array
  {
    LogOut("INFO", "[$type]Network Getting Data Start");
    switch ($type) {
      case "basic":
        $network = new Network(true);
        break;
      case "ddns":
        $network = new Network_ddns(true);
        break;
      case "snmp":
        $network = new Network_snmp(true);
        break;
      default:
        throw new Exception("", 404);
        break;
    }
    LogOut("INFO", json_encode($network));
    LogOut("INFO", "[$type]Network Getting Data End");
    return array("result" => 0, "data" => $network);
  }

  public function put($type = "basic")
  {
    global $obj,$arrLang_en;
    LogOut("INFO", "[$type]Network Setting Start");
    $put = $this->request_body;
    if (empty($put) || !is_array($put)) {
      $put = array();
    }
    LogOut("INFO", "body:" . json_encode($put));
    switch ($type) {
      case "basic":
        $network = new Network(false);
        $paramcheckrtn[] = $network->set_ntp_select($put["ntp_select"] ?? "");
        $paramcheckrtn[] = $network->set_time_zone($put["time_zone"] ?? "");
        $paramcheckrtn[] = $network->set_ntp_address($put["ntp_address"] ?? "");
        $paramcheckrtn[] = $network->set_interval($put["interval"] ?? "");
        $paramcheckrtn[] = $network->set_ip_auto_select($put["ip_auto_select"] ?? "");
        $paramcheckrtn[] = $network->set_my_ip($put["my_ip"] ?? "");
        $paramcheckrtn[] = $network->set_netmask($put["netmask"] ?? "");
        $paramcheckrtn[] = $network->set_dgw($put["dgw"] ?? "");
        $paramcheckrtn[] = $network->set_mtu($put["mtu"] ?? "");
        $paramcheckrtn[] = $network->set_alias_ip($put["alias_ip"] ?? "");
        $paramcheckrtn[] = $network->set_alias_snm($put["alias_snm"] ?? "");
        $paramcheckrtn[] = $network->set_ip_auto_select2($put["ip_auto_select2"] ?? "");
        $paramcheckrtn[] = $network->set_preferred_dns_ip($put["preferred_dns_ip"] ?? "");
        $paramcheckrtn[] = $network->set_alternate_dns_ip($put["alternate_dns_ip"] ?? "");
        $paramcheckrtn[] = $network->set_power_off($put["power_off"] ?? "");
        $paramcheckrtn[] = $network->set_wtime($put["wtime"] ?? "");
        $paramcheckrtn[] = $network->checksubnet();
        break;
      case "ddns":
        $network = new Network_ddns(false);
        $paramcheckrtn[] = $network->set_ddns($put["ddns"] ?? "");
        $paramcheckrtn[] = $network->set_username($put["username"] ?? "");
        $paramcheckrtn[] = $network->set_password($put["password"] ?? "");
        $paramcheckrtn[] = $network->set_cycle($put["cycle"] ?? "");
        $paramcheckrtn[] = $network->set_address($put["address"] ?? "");
        break;
      case "snmp":
        $network = new Network_snmp(false);
        $paramcheckrtn[] = $network->set_snmp($put["snmp"] ?? "");
        $paramcheckrtn[] = $network->set_address($put["address"] ?? "");
        $paramcheckrtn[] = $network->set_trap($put["trap"] ?? "");
        break;
      default:
        throw new Exception("", 404);
    }

    $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
      return $value !== null;
    });
    if (count($paramcheckrtn) > 0) {
      throw new InvalidParamException(array_values($paramcheckrtn));
    }

    //EncDec Status check
    if (checkStatus("")) {
      throw new llcException(400,"Setting Error",$arrLang_en["message"]["protocol_active"]);
    }

    $obj = getSettingData();
    switch ($type) {
      case "basic":
        $chkprm = chkNWparam(
          $network->ntp_select,
          $network->time_zone,
          $network->interval,
          $network->ntp_address,
          $network->ip_auto_select,
          $network->my_ip,
          $network->netmask,
          $network->dgw,
          $network->mtu,
          $network->ip_auto_select2,
          $network->preferred_dns_ip,
          $network->alternate_dns_ip,
          $network->power_off,
          $network->wtime,
          $network->alias_ip,
          $network->alias_snm);
        if(!$chkprm[0]){
          $rtn = array("result"=>$chkprm[1],"type"=>"Network Setting Error","title"=>$chkprm[2]);
          return $rtn;
        }
        
        $obj[$obj["mode"]]["network"]["ntp_select"] = $network->ntp_select;
        if($network->ntp_select == "on"){
          $obj[$obj["mode"]]["network"]["time_zone"] = $network->time_zone;
          $obj[$obj["mode"]]["network"]["server_ipaddress"] = $network->ntp_address;
          $obj[$obj["mode"]]["network"]["interval"] = $network->interval;
        }
        $obj[$obj["mode"]]["network"]["ip_auto_select"] = $network->ip_auto_select;
        if($network->ip_auto_select == "static"){
          $obj[$obj["mode"]]["network"]["my_ip"] = $network->my_ip;
          $obj[$obj["mode"]]["network"]["netmask"] = $network->netmask;
          $obj[$obj["mode"]]["network"]["dgw"] = $network->dgw;
        }
        $obj[$obj["mode"]]["network"]["mtu"] = $network->mtu;
        $obj[$obj["mode"]]["network"]["alias_ip"] = $network->alias_ip;
        $obj[$obj["mode"]]["network"]["alias_snm"] = $network->alias_snm;
        $obj[$obj["mode"]]["network"]["ip_auto_select2"] = $network->ip_auto_select2;
        if($network->ip_auto_select2 == "static"){
          $obj[$obj["mode"]]["network"]["preferred_dns_ip"] = $network->preferred_dns_ip;
          $obj[$obj["mode"]]["network"]["alternate_dns_ip"] = $network->alternate_dns_ip;
        }
        if($network->ip_auto_select == "static" || $network->ip_auto_select2 == "static"){
          $obj[$obj["mode"]]["network"]["power_off"] = $network->power_off;
        }
        if($network->power_off){
          $obj[$obj["mode"]]["network"]["wtime"] = $network->wtime;
        }

        $networkConfig = $chkprm["param"];
        writeSettingData($obj);
        if (!file_exists("C:/xampp/htdocs/debug.txt")) { //debug
          $pool = Pool::create();
          $pool[] = async(function () use ($networkConfig) {
            return setNetwork_new($networkConfig);
          })->then(function () {
            LogOut("INFO", "Network Setting Success");
          })->catch(function (Throwable $exception) {
            LogOut("FATAL", "Network Setting Failed:".$exception->getMessage());
          });
          $pool->wait();
        }
        
        $rtn = array("result" => 0);
        break;
      case "ddns":
        $result = $network->setDDNS_param($network);
        if (!$result[0]) {
          throw new llcException($result[1], "Setting Error", $result[2]);
        } else {
          $obj[$obj["mode"]]["network"]["ddns"] = $network->ddns;
          if($network->ddns != 0){
            $obj[$obj["mode"]]["network"]["ddns_username"] = $network->username;
            $obj[$obj["mode"]]["network"]["ddns_password"] = $network->password;  
            $obj[$obj["mode"]]["network"]["ddns_cycle"] = $network->cycle;
          }
          if($network->ddns == 1){
            $obj[$obj["mode"]]["network"]["ddns_address"] = $network->address;
          }
          writeSettingData($obj);
          $rtn = array("result" => 0);
        }
        break;
      case "snmp":
        $result = $network->setSNMP_param($network);
        if (!$result[0]) {
          throw new llcException($result[1], "Setting Error", $result[2]);
        } else {
          $obj[$obj["mode"]]["network"]["snmp"] = $network->snmp;
          if($network->snmp){
            $obj[$obj["mode"]]["network"]["snmp_address"] = $network->address;
            $obj[$obj["mode"]]["network"]["snmp_trap_item"] = $network->trap;
          }
          writeSettingData($obj);
          $rtn = array("result" => 0);
        }
        break;
    }
    //////////////////////////////////////////
    LogOut("INFO", "[$type]Network Setting End");
    if (isset($rtn)) {
      return $rtn;
    }
  }

  public function options(): array
  {
    header("Access-Control-Allow-Methods: OPTIONS,GET,PUT");
    header("Access-Control-Allow-Headers: Content-Type");
    return [];
  }

  private function is_set($value): bool
  {
    return !(is_null($value) || $value === "");
  }
}
