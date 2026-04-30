<?php

?>

<form name="form_packet" id="form_packet">
  <input type="hidden" name="com" value="packet_start">
  <div class="form-group form-row" style="align-items: flex-start;">
    <label class="col-sm-1"></label>
    <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["networktool"]["usb"]; ?></label>
    <div class="col-sm">
      <input class="form-control-sm inText ttip" type="text" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\-_.\/]/g, '')" name="filename" id="filename" placeholder="" value="" maxlength="32" style="width: 200px;">
      <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["filename"]; ?></div>
    </div>
  </div>
  <div class="form-group form-row" style="align-items: flex-start;">
    <label class="col-sm-4"></label>
    <div>
      <button type="button" class="btn btn1 btn-primary btn-sm" style="margin:0 5px;" name="packet_start" id="packet_start"><?php echo $arrLang["contents"]["common"]["start"]; ?></button>
    </div>
    <div>
      <button type="button" class="btn btn1 btn-primary btn-sm" style="margin:0 5px;" name="packet_stop" id="packet_stop" disabled><?php echo $arrLang["contents"]["common"]["stop"]; ?></button>
    </div>
  </div>
</form>
<br>
<div class="form-group form-row" style="align-items: center;">
  <label class="col-sm-1"></label>
  <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["common"]["storage_removal"]; ?></label>
  <div>
    <button type="button" class="btn btn1 btn-primary btn-sm" name="removal" id="removal"><?php echo $arrLang["contents"]["common"]["execut"]; ?></button>
  </div>
</div>