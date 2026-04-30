<?php
if (file_exists("C:/xampp/htdocs/debug.txt")) { //FOR DEBUG
  include_once 'C:/xampp/htdocs/4kllc/function/function.php';
} else {
  include_once dirname(__FILE__) . "/../../../../function/function.php";
}
if (!function_exists('sem_get')) {
  function sem_get($key)
  {
    return fopen(__FILE__ . '.sem.' . $key, 'w+');
  }
  function sem_acquire($sem_id)
  {
    return flock($sem_id, LOCK_EX);
  }
  function sem_release($sem_id)
  {
    return flock($sem_id, LOCK_UN);
  }
}

try {
  LogOut("INFO", "***Run***" . $argv[1] . " Start");
  if (count($argv) < 2) {
    throw new Exception();
  }
  switch ($argv[1]) {
    case "network":
      if (count($argv) < 17) {
        LogOut("DEBUG", "***Run***///////////Error argv/////////// ");
        return;
      }
      $ntp_select = explode(':', $argv[2]);
      $time_zone = explode(':', $argv[3]);
      $server_ipaddress = explode(':', $argv[4]);
      $interval = explode(':', $argv[5]);
      $ip_auto_select = explode(':', $argv[6]);
      $my_ip = explode(':', $argv[7]);
      $netmask = explode(':', $argv[8]);
      $dgw = explode(':', $argv[9]);
      $mtu = explode(':', $argv[10]);
      $ip_auto_select2 = explode(':', $argv[11]);
      $preferred_dns_ip = explode(':', $argv[12]);
      $alternate_dns_ip = explode(':', $argv[13]);
      $wtime = explode(':', $argv[14]);
      $alias_ip = explode(':', $argv[15]);
      $alias_snm = explode(':', $argv[16]);
      LogOut("DEBUG", "***Run***" . $argv[2]);
      LogOut("DEBUG", "***Run***" . $argv[3]);
      LogOut("DEBUG", "***Run***" . $argv[4]);
      LogOut("DEBUG", "***Run***" . $argv[5]);
      LogOut("DEBUG", "***Run***" . $argv[6]);
      LogOut("DEBUG", "***Run***" . $argv[7]);
      LogOut("DEBUG", "***Run***" . $argv[8]);
      LogOut("DEBUG", "***Run***" . $argv[9]);
      LogOut("DEBUG", "***Run***" . $argv[10]);
      LogOut("DEBUG", "***Run***" . $argv[11]);
      LogOut("DEBUG", "***Run***" . $argv[12]);
      LogOut("DEBUG", "***Run***" . $argv[13]);
      LogOut("DEBUG", "***Run***" . $argv[14]);
      LogOut("DEBUG", "***Run***" . $argv[15]);
      LogOut("DEBUG", "***Run***" . $argv[16]);
      sleep(2);

      $res = sem_get(ftok(__FILE__, 'n'), 1);
      // セマフォを得る
      if (!sem_acquire($res)) {
        throw new Exception('sem_acquire failed', 500);
      }
      $result = setNetwork_new(
        $ntp_select[1],
        $time_zone[1],
        $server_ipaddress[1],
        $interval[1],
        $ip_auto_select[1],
        $my_ip[1],
        $netmask[1],
        $dgw[1],
        $mtu[1],
        $ip_auto_select2[1],
        $preferred_dns_ip[1],
        $alternate_dns_ip[1],
        $wtime[1],
        $alias_ip[1],
        $alias_snm[1]
      );
      LogOut("INFO", "*** Run***SUCCESS Done Network Setting");
      // セマフォを解放
      if (!sem_release($res)) {
        throw new Exception('sem_release failed', 500);
      }
      break;
    case "ddns":
      break;
    case "snmp":
      break;
  }
} catch (Exception $e) {
  $this->code = $e->getCode();
  $msg = $e->getMessage();
  if ($msg != "") {
    LogOut("FATAL", $msg);
  }
  if ($this->code != 500) {
    LogOut("FATAL", $e->getFile());
    LogOut("FATAL", $e->getLine());
  }
} finally {
  LogOut("INFO", "***Run*** End");
}
