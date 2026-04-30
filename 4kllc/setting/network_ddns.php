<?php
$result = getDDNSStatus();
?>
<form name="network_ddns" id="network_ddns" method="post">
<input type="hidden" name="kind" value="ddns">
  <div class="input_category_title network" style="display: flex;justify-content:space-between;">
    <div>DDNS</div>
    <div style="font-size: 1rem;">
      <i class="fa-solid fa-rotate" name="status" data-kind="ddns"></i>
      <label id="ddns_status_txt" style="margin-right:10px;"><?php echo $result["txt"]; ?></label>
    </div>
  </div>
  <div class="input_parent_area">
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["ddns_server"]; ?></label>
      <div class="col-sm-3">
        <select id="ddns" name="ddns" required>
          <option value=0><?php echo $arrLang["contents"]["network"]["ddns_item0"]; ?></option>
          <option value=1><?php echo $arrLang["contents"]["network"]["ddns_item1"]; ?></option>
          <option value=2><?php echo $arrLang["contents"]["network"]["ddns_item2"]; ?></option>
          <option value=3><?php echo $arrLang["contents"]["network"]["ddns_item3"]; ?></option>
        </select>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["user_name"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="ddns_username" id="ddns_username" oninput="ipdomainInput(this);" maxlength="16" autocomplete="new-password">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["alphanumeric_symbol_16"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["password"]; ?></label>
      <div class="col-sm">
        <div style="width:200px;padding-left:0;position:relative;">
          <input class="form-control-sm inText ttip" type="password" name="ddns_password" id="ddns_password" oninput="ipdomainInput(this);" maxlength="16" autocomplete="new-password">
          <i class="toggle-pass fa-solid fa-eye-slash" style="right: 5px;"></i>
        </div>
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["alphanumeric_symbol_16"]; ?></div>
        <input type="password" name="dummy1" style="display:none;" disabled autocomplete="new-password">
        <input type="password" name="dummy2" style="display:none;" disabled autocomplete="new-password">
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["ddns_cycle"]; ?></label>
      <div class="col-sm">
        <select name="ddns_cycle" id="ddns_cycle"></select>
      </div>
    </div>
    <div class="form-group form-row" id="ddns_domain_area">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["ddns_address"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText widIpDomain ttip" type="text" name="ddns_address" id="ddns_address" oninput="ipdomainInput(this);" maxlength="32">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
      </div>
    </div>
  </div>
</form>