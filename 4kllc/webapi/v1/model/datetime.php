<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");

class Time
{
  public $time_zone = "+09:00";
  public $current_time = "--";

  function __construct()
  {
    $rtn = readSettingData("time");
    if (isset($rtn["time_zone"])) $this->time_zone = $rtn["time_zone"];
    $result = getTime("api");
    if ($result[0]) {
      $time = $result[1][1] . " " . $result[1][2];
      $this->current_time = $time;
    }
  }

  public function set_time_zone($time_zone)
  {
    global $arrtime_zone;
    if (!in_array($time_zone, $arrtime_zone,true)) {
      return array("time_zone", "The following strings can be specified:" .  implode(",", $arrtime_zone));
    } else {
      $this->time_zone = $time_zone;
    }
  }

  public function set_current_time($current_time)
  {
    $array_currenttime = ex_explode(array('/', ' ', ':'), $current_time);
    if (count($array_currenttime) === 6) {
      if (
        !is_numeric($array_currenttime[0]) ||
        !is_numeric($array_currenttime[1]) ||
        !is_numeric($array_currenttime[2]) ||
        !is_numeric($array_currenttime[3]) ||
        !is_numeric($array_currenttime[4]) ||
        !is_numeric($array_currenttime[5]) ||
        strlen($array_currenttime[0]) !== 4 ||
        strlen($array_currenttime[1]) !== 2 ||
        strlen($array_currenttime[2]) !== 2 ||
        strlen($array_currenttime[3]) > 2 ||
        strlen($array_currenttime[4]) > 2 ||
        strlen($array_currenttime[5]) > 2
      ) {
        return array("current_time", "must be YYYY/MM/DD h:m:s");
      }
    } else {
      return array("current_time", "must be YYYY/MM/DD h:m:s");
    }
    $this->current_time = str_replace(" ",",",$current_time);
  }
}
