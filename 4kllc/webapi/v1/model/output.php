<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");

class Output
{
  public $output_type = "hdmi";
  public $volume = 100;
  public $display = "auto";
  public $backcolor = 1;
  public $resize = true;
  public $max_display = "";
  public $hdmi_info = "--";
  public $configurable_list = [];
  public $detection_list = [];
  public $usb_audio_sts = 0;

  function __construct()
  {
    $rtn = readSettingData("dec");
    if (isset($rtn["output_id"])) {
      if ($rtn["output_id"] == "2") {
        $this->output_type = "usb";
      }
    }
    if (isset($rtn["audio_volume"])) $this->volume = (int)$rtn["audio_volume"];
    if (isset($rtn["display_setup"])) $this->display = $rtn["display_setup"];
    if (isset($rtn["backcolor"])) $this->backcolor = (int)$rtn["backcolor"];
    if (isset($rtn["resize"])) $this->resize = (bool)$rtn["resize"];
    if (isset($rtn["max_display"])) $this->max_display = $rtn["max_display"];
    $monitorstatus = getMonists();
    if ($monitorstatus[0]) {
      if ($monitorstatus[2] == "--") {
        $this->hdmi_info = $monitorstatus[2] . "x" . $monitorstatus[3] . "-" . $monitorstatus[4];
      }
    }
    $moniList = getMonilist();
    if ($moniList[0]) {
      $this->configurable_list = $moniList[1];
    }
    $detection_list = getMoniListAll();
    if($detection_list[0]){
      $this->detection_list = $detection_list[1];
    }
    if(!$this->resize){
      unset($this->max_display);
    }
    $usb_status = getUsbAudio("out");
    if($usb_status){
      $this->usb_audio_sts = 1;
    }
  }

  public function set_output_type($output_type)
  {
    global $arrLang_en;
    if ($output_type != "hdmi" && $output_type != "usb") {
      return array("output_type", "The following strings can be specified: 'usb','hdmi'.");
    } else {
      if ($output_type == "usb") {
        $usb_status = getUsbAudio("out");
        if (!$usb_status) {
          return array("output_type", $arrLang_en["message"]["ng_device"]);
        }
        $this->output_type = 2;
      }else{
        $this->output_type = 1;
      }
    }
  }

  public function set_volume($volume)
  {
    if (!is_int($volume) || !numberCheck($volume, 0, 200)) {
      return array("volume", "must be a value between 0 and 200.");
    }
    $this->volume = (int)$volume;
  }

  public function set_display($display)
  {
    if ($display === "") {
      return array("display", "The following strings can be specified: 'auto' ,'3840x2160-60' etc.");
    } else {
      if ($display === "auto") {
        $this->display = $display;
      } else {
        $monilist = getMonilist();
        if ($monilist[0]) {
          if (array_search($display, $monilist[1]) !== false) {
            $this->display = $display;
          } else {
            return array("display", "Set value is outside the settable range.");
          }
        } else {
          return array("display", "Unable to retrieve the 'connect_display_list'.");
        }
      }
    }
  }
  public function set_backcolor($backcolor){
    if(!is_int($backcolor) || !numberCheck($backcolor,1,2)){
      return array("backcolor","The following strings can be specified: 1 or 2.");
    }
    $this->backcolor = (int)$backcolor;
  }
  public function set_resize($resize){
    if($resize !== true && $resize !== false){
      return array("resize","must be true or false.");
    }
    $this->resize = (bool)$resize;
  }
  public function set_max_display($max_display){
    if(!$this->resize)return;
    global $arrMax_display;
    if (array_search($max_display, $arrMax_display) !== false) {
      $this->max_display = $max_display;
    }else{
      return array("max_display", "Set value is outside the settable range.");
    }
  }
}
