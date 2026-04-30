<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
require_once(dirname(__FILE__) . "/../../config/paramlist.php");


class Instreams
{
  public $id = 1;
  public $view = 0;
  public $label = "";
  public $v_codec = "";
  public $a_codec = "";
  public $paramcheckrtn =array();
  public $switchtxt = "";

  function __construct($id=null,$rtn = null)
  {
    if (!empty($id)) {
      $this->id = (int)$id;
      $this->view = (int)$rtn["id"];
      if (!isset($rtn["v_codec"]) || $rtn["v_codec"] === "") {
        return;
      }
      if (isset($rtn["desc"])) $this->label = $rtn["desc"];
      if (isset($rtn["v_codec"])) $this->v_codec = $rtn["v_codec"];
      if (isset($rtn["a_codec"])) $this->a_codec = $rtn["a_codec"];
      //unset($this->switchtxt);
    }
  }
  public function check_start_id($id){
    if (!is_int($id) || (!numberCheck($id, 0, 4) && !numberCheck($id,21,22))) {
      return array("start_id", "must be 0,1,2,3,4,21,22.");
    } else {
      $this->id = $id;
    }
  }
  public function set_id($id)
  {
    if (!is_int($id) || !numberCheck($id, 1, 4)) {
      return array("id", "must be 1-4.");
    } else {
      $this->id = $id;
    }
  }
  public function set_view($view)
  {
    if (!is_int($view) || !numberCheck($view, 0, 4)) {
      return array("view", "must be 0-4.");
    } else {
      $this->view = $view;
    }
  }
  public function set_label($label){
    global $arrLang_en;
    if(mb_strlen($label, 'UTF-8') > 16){
      return array("label", $arrLang_en["validation"]["string16"]);
    }
    $this->label = $label;
  }
  public function set_v_codec($v_codec)
  {
    global $arrDecVCodec;
    if (in_array($v_codec, $arrDecVCodec,true)) {
      $this->v_codec = $v_codec;
    } else {
      return array("v_codec", "The following strings can be specified:" . implode(",", $arrDecVCodec));
    }
  }

  public function set_a_codec($a_codec)
  {
    global $arrACodec;
    if (!in_array($a_codec, $arrACodec,true)) {
      return array("a_codec", "The following strings can be specified:" . implode(",", $arrACodec));
    }
    if ($this->view === 0 || $this->view === 1) {
      if ($this->v_codec == "none" && $a_codec == "none") {
        return array("a_codec", "must not be none when v_codec is none.");
      }
      $this->a_codec = $a_codec;
    } else {
      $this->a_codec = "none";
      if ($a_codec != "none") {
        return array("a_codec", "must be none when the view number is above 1.");
      }
    }
  }
  function P2P_Switch($put,$obj){
    global $arrLang_en;
    //EncDec Status check
    $active_id=(int)$obj["Dec"]["active_id"];
    if($active_id === 0){
      throw new llcException(400,"Setting Error",$arrLang_en["message"]["active_id0"]);
    }
    //get active_id's id data
    $filteredData = array_filter($obj['Dec']['data'], function($item) use ($active_id) {
      return $item['id'] == $active_id;
    });
    $mydata = reset($filteredData);
    $active_show_pattern = (int)$mydata["show_pattern"];
    $invalid_params = [];
    for ($i = 1; $i <= $active_show_pattern; $i++) {
      if (!isset($put["switch" . $i])) {
        $invalid_params[] = array("switch" . $i, "required");
        continue;
      }
      if (!numberCheck($put["switch" . $i], 1, 4)) {
        $invalid_params[] = array("switch" . $i, "must be between 1 and 4.");
        continue;
      }
    }
    if(count($invalid_params) > 0){
      throw new InvalidParamException($invalid_params);
    }
    if (!IsActiveEncDec("PD")) {
      throw new llcException(400,"Setting Error",$arrLang_en["message"]["dec_not_run"]);
    }
    
    $switchtxt="";
    for ($i = 1; $i <= $active_show_pattern; $i++) {
      $num = $i;
      $name = $put["switch".$i];
      if($put["switch".$i] === 1){
        $name = "";
      }
      if ($active_show_pattern === 1) {
        $num = 0;
      }
      $myviewdata = $mydata["layer"][$num];
      if (isset($myviewdata["switch"]) && $myviewdata["switch"] > 0 ){
        if(isset($myviewdata["recv_port".$name]) && $myviewdata["recv_port" . $name] !== "") {
          $switchtxt .= "--layer" . $i . "=" . $put["switch" . $i];
        }else{
          $invalid_params[] = array("switch" . $i, "value[".$put["switch".$i]."] is invalid because recv_port".$name." is no set.");
        }
      }else{
        $invalid_params[] = array("switch" . $i, "value[".$put["switch".$i]."] is invalid because there is no incoming switching setting.");
      }
      if ($active_show_pattern === 1) {
        break;
      }
    }
    if(count($invalid_params) > 0){
      throw new InvalidParamException($invalid_params);
    }
    if($switchtxt === ""){
      throw new llcException(400,"Setting Error","ID[".$active_id."] There is no incoming switching setting.");
    }
    $this->switchtxt = $switchtxt;
  }
  public function checkParam($put){
    //$this->paramcheckrtn[] = $this->set_view($put["view"] ?? "");
    $this->paramcheckrtn[] = $this->set_label($put["label"] ?? "");
    $this->paramcheckrtn[] = $this->set_v_codec($put["v_codec"] ?? "");
    $this->paramcheckrtn[] = $this->set_a_codec($put["a_codec"] ?? "");
  }
  public function getCommonVariable(){
    if(isset($this->label)){$member["label"] = $this->label;}
    $member["v_codec"] = $this->v_codec;
    $member["a_codec"] = $this->a_codec;
    return $member;
  }
  public function writeSettings($id,$view,&$obj){
    $obj["Dec"]["data"][$id]['layer'][$view]["desc"]=$this->label;
    $obj["Dec"]["data"][$id]['layer'][$view]["v_codec"] = $this->v_codec;
    $obj["Dec"]["data"][$id]['layer'][$view]["a_codec"] = $this->a_codec;
  }
}
