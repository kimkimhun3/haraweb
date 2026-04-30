<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");

class Input
{
  public $input_type = "hdmi";
  public $volume = 100;
  public $hdmi_info = "--";
  public $usb_audio_sts = 0;

  function __construct()
  {
    global $isVH4;
    $rtn = readSettingData("enc");
    if ($rtn["input_id"] == "2") {
      $this->input_type = "usb";
    }
    if (isset($rtn["audio_volume"])) {
      $this->volume = (int)$rtn["audio_volume"];
    }
    $inputstatus = getDevCtl();
    if ($inputstatus["status"]) {
      if($isVH4){
        $input_array = array();
        for($i = 0;$i < count($inputstatus)-1; $i++){
          if($inputstatus[$i]["status"]){
            $input_array[]= $inputstatus[$i]["txt"];
          }else{
            $input_array[]= "--";
          }
        }
        $commaSeparatedString = implode(",", $input_array);
        $this->hdmi_info = $commaSeparatedString;
      }else{
        $this->hdmi_info = $inputstatus["width"]."x".$inputstatus["height"]."-".$inputstatus["fps"];
      }
    }
    $usb_status = getUsbAudio("in");
    if($usb_status){
      $this->usb_audio_sts = 1;
    }
  }

  public function set_input_type($input_type)
  {
    if ($input_type == "hdmi")  {
      $this->input_type = 1;
    }else if($input_type == "usb"){
      $this->input_type = 2;
    } else {
      return array("input_type", "The following strings can be specified: hdmi, usb");
    }
  }
  public function set_volume($volume){
    if(!is_int($volume) || !numberCheck($volume,0,200)){
      return array("volume", "must be a value between 0 and 200.");
    }
    $this->volume = (int)$volume;
  }
}
