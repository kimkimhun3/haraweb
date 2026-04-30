<div style="display: flex;align-items:center;padding:10px 20px 5px 20px;">
  <div class="tnl_item"></div>
  <div style="display: flex;margin-right:20px;max-width:600px;">
    <div class="toggle_button" style="font-size:small;"><?php echo $arrLang["contents"]["udptunneling"]["channel"]; ?><label id="chnum"></label></div>
  </div>
</div>
<div class="tnl_item_top">
  <div class="tnl_item">
    <?php echo $arrLang["contents"]["common"]["run_status"]; ?>
    <i class="fa-solid fa-rotate" name="status"></i>
  </div>
  <div style="display: flex;width:100px;">
    <div id="ch_sts" class="sts_parent" style="margin-right:20px;">
      <div class="sts_child"></div>
    </div>
  </div>
</div>
<hr style="width:100%;margin-inline-start: inherit;">

<div class="setting_area" style="width:100%;">
  <form name="ch_form" id="ch_form" method="post">
    <input type="hidden" name="com" value="ch_save">
    <div class="input_category_title"><?php echo $arrLang["contents"]["udptunneling"]["serial"]; ?></div>
    <div class="input_parent_area">
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["udptunneling"]["iface"]; ?></label>
        <div class="col-sm-2">
          <select name="iface" id="iface"></select>
        </div>
      </div>
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["udptunneling"]["end"]; ?></label>
        <div class="col-sm-2.5">
          <select name="end" id="end">
            <option value="code"><?php echo $arrLang["contents"]["udptunneling"]["code"]; ?></option>
            <option value="time"><?php echo $arrLang["contents"]["udptunneling"]["time"]; ?></option>
          </select>
        </div>
        <div>
          <div>
            <input id="endtxt_code" name="endtxt_code" type="text" class="form-control-sm inText ttip" style="width:100px;" value="0D">
            <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["tnl_code"]; ?></div>
          </div>
          <div>
            <input id="endtxt_time" name="endtxt_time" type="text" class="form-control-sm inText ttip is-hidden" style="width:100px;" value="10" placeholder="10-1000ms">
            <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["tnl_time"]; ?></div>
          </div>
        </div>
      </div>
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["udptunneling"]["speed"]; ?></label>
        <div class="col-sm-2">
          <select name="speed" id="speed"></select>
        </div>
      </div>
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["udptunneling"]["data"]; ?></label>
        <div class="col-sm-2">
          <select name="data" id="data">
            <option value="7">7</option>
            <option value="8" selected>8</option>
          </select>
        </div>
      </div>
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["udptunneling"]["parity"]; ?></label>
        <div class="col-sm-2">
          <select name="parity" id="parity"></select>
        </div>
      </div>
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["udptunneling"]["stop"]; ?></label>
        <div class="col-sm-2">
          <select name="stop" id="stop">
            <option value="1" selected>1</option>
            <option value="2">2</option>
          </select>
        </div>
      </div>
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["udptunneling"]["flow"]; ?></label>
        <div class="col-sm-2">
          <select name="flow" id="flow"></select>
        </div>
      </div>
    </div>
    <div class="input_category_title"><?php echo $arrLang["contents"]["udptunneling"]["udp"]; ?></div>
    <div class="input_parent_area">
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["udptunneling"]["remote_ip"]; ?></label>
        <div class="col-sm">
          <input type="text" class="form-control-sm inText widIpDomain ttip" name="ip" id="ip" maxlength="32" oninput="ipdomainInput(this);">
          <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
        </div>
      </div>
      <div class="form-group form-row">
        <label class="col-sm-3 control-label"><?php echo $arrLang["contents"]["common"]["port"]; ?></label>
        <div class="col-sm">
          <input type="text" class="form-control-sm inText ttip" name="port" id="port" value="60000" oninput="value = onlyNumber(value)">
          <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port"]; ?></div>
        </div>
      </div>
    </div>
    <div style="width:100%;text-align:center;margin-top:20px;"><button type="button" class="btn btn300 btn-primary" name="ch_save" id="ch_save" style="width: 300px;" onclick="onClickCHSaveButton()"><?php echo $arrLang["contents"]["common"]["save"]; ?></button></div>
  </form>
</div>