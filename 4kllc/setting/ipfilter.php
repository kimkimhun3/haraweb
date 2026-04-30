<?php
include_once '../header.php';
$isRun = checkStatus("");
$ipfilter_sts = getIPfilterStatus();
$tnlsts = getTNLsts();
$tnl_run = false;
if(in_array(1, $tnlsts["runsts"])){
  $tnl_run = true;
}
$snmp_sts = $obj[$obj["mode"]]["network"]["snmp"]?? false;
$allsts = false;
if($isRun || $tnl_run || $snmp_sts){
  $allsts = true;
}
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_ipfilter.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_ipfilter.js') . $obj["version"]; ?>"></script>
<script>
  var settingUrl = '<?php echo $root; ?>/function/ajaxIpfilterSetting.php';
  var allsts = <?php var_export((bool)$allsts); ?>;
  var sts = <?php echo json_encode($ipfilter_sts); ?>;
  const sts1 = "<?php echo $arrLang["contents"]["ipfilter"]["sts1"]; ?>";
  const sts2 = "<?php echo $arrLang["contents"]["ipfilter"]["sts2"]; ?>";
  const sts3 = "<?php echo $arrLang["contents"]["ipfilter"]["sts3"]; ?>";
  $(function() {
    $.when(
      getData("ipfilter", "")
    ).done(function() {
      if(sts["use_flag"] != "off"){
        setStatus(sts);
      }
      parent.removeLoading();
    }).fail(function(jqXHR, textStatus, error) {
      console.log(error);
    });
  });
</script>
</head>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["ipfilter"]["ipfilter"]; ?></div>
          <div class="sub_category"><?php echo $arrLang["contents"]["common"]["setting"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader" disabled>
      <div class="contentArea">
        <div style="margin-left:20px;">
          <i class="fa-solid fa-rotate" name="status"></i>
          <label><?php echo $arrLang["contents"]["common"]["settings_renew"]; ?></label>
        </div>
        <form name="ipfilter" id="ipfilter" method="post">
          <table class="table1">
            <tr>
              <th style="width:200px;"><?php echo $arrLang["contents"]["ipfilter"]["filter_select"]; ?></th>
              <td style="text-align: left;">
                <select name="filter" id="filter" style="width: 100px;">
                  <option value="off">OFF</option>
                  <option value="on">ON</option>
                </select>
              </td>
            </tr>
            <?php for ($i = 1; $i <= 5; $i++) { ?>
              <tr>
                <th style="width:200px;"><?php echo $arrLang["contents"]["common"]["ip_domain"]; ?></th>
                <td>
                  <div class="col-sm" style="padding-left:0;">
                    <div class="is-hidden" style="text-align: left;margin-left:25px;font-size:small;" id="sts_area<?php echo $i; ?>">
                      <label><?php echo $arrLang["contents"]["common"]["status"]; ?>:</label>
                      <label id="status<?php echo $i; ?>"></label>
                    </div>
                    <div class="flex">
                      <input type="checkbox" name="ch_ip[]" id="ch_ip<?php echo $i; ?>" value="<?php echo $i; ?>">
                      <div style="text-align: left;">
                        <input class="form-control-sm widIpDomain inText ttip" style="margin-left:5px;" type="text" name="ipaddress<?php echo $i; ?>" id="ipaddress<?php echo $i; ?>" value="" oninput="ipdomainInput(this);" data-error_placement="#ipaddress<?php echo $i; ?>_error" maxlength="32">
                        <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
                      </div>
                    </div>
                    <div class="flex">
                      <label style="margin-left:18px;" id="ipaddress<?php echo $i; ?>_error" class="error_label"></label>
                    </div>
                  </div>
                </td>
              </tr>
            <?php }; ?>
          </table>
          <div style="width:100%;text-align:center;">
            <button type="submit" class="btn btn300 btn-primary" name="save" id="save" style="width: 300px;"><?php echo $arrLang["contents"]["common"]["save"]; ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>