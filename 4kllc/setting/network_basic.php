<?php
$result = getNtpStatus();
?>
<script>
  const info_ip = "<?php echo $arrLang["tooltip"]["ipv4"] ?>";
  const info_name = "<?php echo $arrLang["tooltip"]["ip_domain"] ?>";
</script>

<form name="network_basic" id="network_basic" method="post">
  <input type="hidden" name="kind" value="basic">
  <!--<div class="setting_area">-->
  <div class="input_category_title network" style="display: flex;justify-content:space-between;">
    <div>NTP</div>
    <div style="font-size: 1rem;">
      <i class="fa-solid fa-rotate" name="status" data-kind="ntp"></i>
      <label id="ntp_status_txt" style="margin-right:10px;"><?php echo $result["txt"]; ?></label>
    </div>
  </div>
  <div class="input_parent_area">
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["ntp_select"]; ?></label>
      <div class="col-sm-3">
        <select id="ntp_select" name="ntp_select" required>
          <option value="off" selected>OFF</option>
          <option value="on" selected>ON</option>
        </select>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["time_zone"]; ?></label>
      <div class="col-sm-3">
        <select id="time_zone" name="time_zone" required></select>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["server_ip"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText widIpDomain ttip" type="text" name="server_ipaddress" id="server_ipaddress" maxlength="32" oninput="ipdomainInput(this);">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["interval"]; ?></label>
      <div class="col-sm-3">
        <select id="interval" name="interval" required>
          <option value="1">1<?php echo $arrLang["contents"]["network"]["hour"]; ?></option>
          <option value="2">2<?php echo $arrLang["contents"]["network"]["hour"]; ?></option>
          <option value="4">4<?php echo $arrLang["contents"]["network"]["hour"]; ?></option>
          <option value="8">8<?php echo $arrLang["contents"]["network"]["hour"]; ?></option>
          <option value="16">16<?php echo $arrLang["contents"]["network"]["hour"]; ?></option>
          <option value="24">24<?php echo $arrLang["contents"]["network"]["hour"]; ?></option>
        </select>
      </div>
    </div>
  </div>
  <div class="input_category_title network" style="display: flex;">
    <div><?php echo $arrLang["contents"]["network"]["ethernet"]; ?></div>
  </div>
  <div class="input_parent_area">
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["ip_auto_select"]; ?></label>
      <div class="col-sm-3">
        <select id="ip_auto_select" name="ip_auto_select" required>
          <option value="dhcp">DHCP</option>
          <option value="static"><?php echo $arrLang["contents"]["common"]["static"]; ?> IP</option>
        </select>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label" name="my_ip_address"><?php echo $arrLang["contents"]["common"]["ipaddress"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="my_ip" id="my_ip" value="" maxlength="15" oninput="ipInput(this);">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ipv4"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["netmask"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="netmask" id="netmask" value="255.255.255.0" placeholder="255.255.255.0" maxlength="15" oninput="ipInput(this);">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ipv4"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["dgw"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="dgw" id="dgw" value="192.168.25.1" placeholder="192.168.25.1" maxlength="15" oninput="ipInput(this);">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ipv4"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label" name="alias_ip">
        <?php echo $arrLang["contents"]["network"]["alias"]; ?>
        <div class="tooltip1">
          <i class="fa-solid fa-circle-question question"></i>
          <div class="description1"><?php echo $arrLang["info_message"]["alias"]; ?></div>
        </div>
      </label>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label">&emsp;<?php echo $arrLang["contents"]["common"]["ipaddress"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="alias_ip" id="alias_ip" value="" maxlength="15" oninput="ipInput(this);">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ipv4"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label">&emsp;<?php echo $arrLang["contents"]["common"]["netmask"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="alias_snm" id="alias_snm" value="" maxlength="15" oninput="ipInput(this);">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ipv4"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label" name="mtu">MTU</label>
      <div class="col-sm">
        <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="1500" value="1500" id="mtu" name="mtu">
        <div class="tooltip4kllc">600-1500</div>
      </div>
    </div>
  </div>
  <div class="input_category_title network" style="display: flex;">
    <div>DNS</div>
  </div>
  <div class="input_parent_area">
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["ip_auto_select"]; ?></label>
      <div class="col-sm-3">
        <select id="ip_auto_select2" name="ip_auto_select2" required>
          <option value="dhcp">DHCP</option>
          <option value="static"><?php echo $arrLang["contents"]["common"]["static"]; ?> IP</option>
        </select>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["preferred_dns_ip"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="preferred_dns_ip" id="preferred_dns_ip" value="8.8.8.8" placeholder="8.8.8.8" maxlength="15" oninput="ipInput(this);">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ipv4"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["alternate_dns_ip"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText ttip" type="text" name="alternate_dns_ip" id="alternate_dns_ip" value="8.8.4.4" placeholder="8.8.4.4" maxlength="15" oninput="ipInput(this);">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ipv4"]; ?></div>
      </div>
    </div>
  </div>
  <div id="dhcp_op_area" class="is-hidden">
    <div class="input_category_title network" style="display: flex;">
      <div>
        <?php echo $arrLang["contents"]["network"]["wtime_param"]; ?>
      </div>
    </div>
    <div class="input_parent_area">
      <div class="form-group form-row">
        <label class="col-sm-4 control-label">
          <?php echo $arrLang["contents"]["network"]["power_off"]; ?>
          <div class="tooltip1">
            <i class="fa-solid fa-circle-question question"></i>
            <div class="description1" id="info-latency"><?php echo $arrLang["info_message"]["power_off"]; ?></div>
          </div>
        </label>
        <div class="col-sm flex">
          <input type="radio" name="power_off" class="form-check" style="margin-right: 5px;" value=true>
          <label for="power_off" class="form-check-label" name="use" style="margin-right: 15px;">ON</label>
          <input type="radio" name="power_off" class="form-check" style="margin-right: 5px;" value=false checked>
          <label for="power_off" class="form-check-label" name="nouse">OFF</label>
        </div>
      </div>
      <div class="form-group form-row is-hidden" id="wtime_area">
        <label class="col-sm-4 control-label">
          <?php echo $arrLang["contents"]["network"]["wtime"]; ?>
          <div class="tooltip1">
            <i class="fa-solid fa-circle-question question"></i>
            <div class="description1" id="info-latency"><?php echo $arrLang["info_message"]["wtime_param"]; ?></div>
          </div>
        </label>
        <div class="col-sm">
          <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="60" value="" id="wtime" name="wtime">
          <div class="tooltip4kllc">10-180</div>
        </div>
      </div>
    </div>
  </div>
  <!--</div>-->
</form>