<form name="network_snmp" id="network_snmp" method="post">
  <input type="hidden" name="kind" value="snmp">
  <div class="input_category_title network" style="display: flex;">
    <div>SNMP</div>
  </div>
  <div class="input_parent_area">
    <div class="form-group form-row">
      <label class="col-sm-4 control-label">SNMP</label>
      <div class="col-sm-3">
        <select id="snmp" name="snmp" required>
          <option value=true>ON</option>
          <option value=false selected>OFF</option>
        </select>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["snmp_community"]; ?></label>
      <div class="col-sm-3"><input class="form-control-sm inText is-readonly" type="text" name="snmp_community" id="snmp_community" value="public" placeholder="" maxlength="15" disabled></div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["snmp_address"]; ?></label>
      <div class="col-sm">
        <input class="form-control-sm inText widIpDomain ttip" type="text" name="snmp_address" id="snmp_address" value="" placeholder="" maxlength="32">
        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
      </div>
    </div>
    <div class="form-group form-row">
      <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["network"]["snmp_trap_items"]; ?></label>
      <div class="col-sm">
        <div>
          <input class="form-check-input" type="checkbox" name="snmp_trap_item[]" id="trap_item1" value=1>
          <label class="form-check-label" for="trap_item1" name="trap_item_label">
            <?php echo $arrLang["contents"]["network"]["trap1"]; ?>
          </label>
        </div>
        <div>
          <input class="form-check-input" type="checkbox" name="snmp_trap_item[]" id="trap_item2" value=2>
          <label class="form-check-label" for="trap_item2" name="trap_item_label">
            <?php echo $arrLang["contents"]["network"]["trap2"]; ?>
          </label>
        </div>
        <div>
          <input class="form-check-input" type="checkbox" name="snmp_trap_item[]" id="trap_item3" value=3>
          <label class="form-check-label" for="trap_item3" name="trap_item_label">
            <?php echo $arrLang["contents"]["network"]["trap3"]; ?>
          </label>
        </div>
      </div>
    </div>
  </div>
</form>