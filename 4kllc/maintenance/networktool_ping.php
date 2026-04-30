<?php

?>

<form name="form_measure_jitter" id="form_measure_jitter">
  <input type="hidden" name="com" value="jitter">
  <div class="form-group form-row" style="align-items: center;">
    <label class="col-sm-1"></label>
    <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["common"]["ip_domain"]; ?></label>
    <div class="col-sm">
      <input class="form-control-sm widIpDomain inText ttip" type="text" name="ipaddress" id="ipaddress" oninput="ipdomainInput(this);" maxlength="32">
      <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
    </div>
  </div>
  <div class="form-group form-row" style="align-items: center;">
    <label class="col-sm-1"></label>
    <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["networktool"]["packet_size"]; ?></label>
    <div class="col-sm">
      <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="54-1472" value="" style="width:100px;" id="size" name="size">
      <div class="tooltip4kllc">54-1472</div>
    </div>
  </div>
</form>
<div class="input_parent_area waku dashed" style="margin-top:40px;">
  <div style="text-align: center;">
    <button type="button" class="btn btn300 btn-primary" name="measurebtn_jitter" id="measurebtn_jitter" style="margin:20px;"><?php echo $arrLang["contents"]["networktool"]["measure"]; ?></button>
    <progress value="0" id="prog_jitter" max=100 style="width: 90%;"></progress>(<span id="pv_jitter" style="color:#00b200">0%</span>)
  </div>
  <table class="jitter_result">
    <tr>
      <th style="width:18%;height:15px;"></th>
      <th style="width:calc((100% - 18%)/4);"><?php echo $arrLang["contents"]["networktool"]["lost_jitter"]; ?></th>
      <th style="width:calc((100% - 18%)/4);"><?php echo $arrLang["contents"]["networktool"]["minimum"]; ?></th>
      <th style="width:calc((100% - 18%)/4);"><?php echo $arrLang["contents"]["networktool"]["average_jitter"]; ?></th>
      <th style="width:calc((100% - 18%)/4);"><?php echo $arrLang["contents"]["networktool"]["maximum"]; ?></th>
    </tr>
    <tr>
      <th id="flash_jitter" class="flash"><?php echo $arrLang["contents"]["networktool"]["result"]; ?></th>
      <td><label id="lost_jitter"></label></td>
      <td><label id="min_jitter"></label>ms</td>
      <td><label id="ave_jitter"></label>ms</td>
      <td><label id="max_jitter"></label>ms</td>
    </tr>
  </table>
</div>