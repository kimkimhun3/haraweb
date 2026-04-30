<form name="form_measure" id="form_measure">
  <input type="hidden" name="com" value="bandwidth">
  <?php if ($mode == "Enc") { ?>
    <div class="form-group form-row">
      <div class="col-sm-1"></div>
      <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["common"]["ip_domain"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText widIpDomain ttip" type="text" name="ipaddress" id="ipaddress" placeholder="<?php echo $arrLang["contents"]["common"]["ipaddress"]; ?>" oninput="ipdomainInput(this);" value="192.168.25.89" maxlength="32">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <div class="col-sm-1"></div>
      <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["common"]["port"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="port" id="port" oninput="value = onlyNumber(value)" placeholder="<?php echo $arrLang["contents"]["common"]["port"]; ?>" value="6000" style="width: 120px;">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <div class="col-sm-1"></div>
      <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["networktool"]["data"]; ?></label>
      <div class="col-sm">
        <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="600-1472" value="1472" style="width:120px;" id="data" name="data">
        <div class="tooltip4kllc">600-1472</div>
      </div>
    </div>
    <div class="form-group form-row">
      <div class="col-sm-1"></div>
      <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["networktool"]["bandwidth"]; ?></label>
      <div class="col-sm">
        <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="10-25000 " value="" style="width:120px;" id="bandwidth" name="bandwidth">
        <div class="tooltip4kllc">10-25000</div>
      </div>
    </div>
  <?php } else { ?>
    <div class="form-group form-row">
      <label class="col-sm-1"></label>
      <label class=" col-sm-3 control-label"><?php echo $arrLang["contents"]["common"]["port"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="port" id="port" oninput="value = onlyNumber(value)" placeholder="<?php echo $arrLang["contents"]["common"]["port"]; ?>" value="6000" style="width: 120px;">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port"]; ?></div>
      </div>
    </div>
  <?php }; ?>
  
  <div style="margin:0 auto;margin-top:20px;">
    <div class="input_parent_area waku dashed">
      <div style="font-size:0.8em;text-align:center;">
        <?php echo $arrLang["contents"]["networktool"]["process"]; ?>
      </div>
      <div style="text-align: center;">
        <button type="button" class="btn btn300 btn-primary" name="measurebtn" id="measurebtn" style="margin:10px;"><?php echo $arrLang["contents"]["networktool"]["measure"]; ?></button>
        <button type="button" class="btn btn300 btn-primary" name="cancelbtn" id="cancelbtn" style="margin:10px;" disabled><?php echo $arrLang["contents"]["common"]["cancel"]; ?></button>
        <progress value="0" id="prog" max=100 style="width: 90%;"></progress>(<span id="pv" style="color:#00b200">0%</span>)
      </div>
      <table class="networktool_result">
        <tr>
          <th style="width:18%;height:15px;"></th>
          <th style="width:calc((100% - 18%)/3);"><?php echo $arrLang["contents"]["networktool"]["average"]; ?></th>
          <th style="width:calc((100% - 18%)/3);"><?php echo $arrLang["contents"]["networktool"]["lastjitter"]; ?></th>
          <th style="width:calc((100% - 18%)/3);"><?php echo $arrLang["contents"]["networktool"]["lost"]; ?></th>
        </tr>
        <tr>
          <th id="flash" class="flash"><?php echo $arrLang["contents"]["networktool"]["result"]; ?></th>
          <td><label id="ave"></label>kbps</td>
          <td><label id="jitter"></label>ms</td>
          <td><label id="lost">%</label></td>
        </tr>
      </table>
      <div style="margin:0 auto;width:97%;">
        <textarea id="detailarea" style="height:140px;width:100%;" readonly></textarea>
      </div>
    </div>
  </div>
  <div style="width:95%;margin:0 auto;margin-top:10px;font-size:0.8em;">
    <p>
      <div style="margin-bottom:10px;font-weight: bold;"><?php echo $arrLang["contents"]["common"]["notes"]; ?></div>
      <span><?php echo $arrLang["contents"]["networktool"]["notes_1"]; ?></span>
    </p>
    <p>
      <div><?php echo $arrLang["contents"]["networktool"]["notes_2_title"]; ?></div>
      <span><?php echo $arrLang["contents"]["networktool"]["notes_2"]; ?></span>
    </p>
  </div>
</form>