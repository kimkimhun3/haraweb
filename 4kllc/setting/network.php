<?php
include_once '../header.php';
$isRun = checkStatus("");
?>
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/css/style_tab.css?ver=<?php echo filemtime($webdirectrypath . '/css/style_tab.css') . $obj["version"]; ?>">
<script type='text/javascript' src="<?php echo $root; ?>/js/form_network.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_network.js') . $obj["version"]; ?>"></script>
<script>
  var settingUrl = '<?php echo $root; ?>/function/ajaxNetworkSetting.php';
  var isRun = <?php var_export((bool)$isRun); ?>;
  $(function() {
    $('div.tabbable ul li').on('click', function() {
      ChangeTab(this);
    });
    $.when(
      getData("network", "")
    ).done(function() {
      parent.removeLoading();
    }).fail(function(jqXHR, textStatus, error) {
      console.log(error);
    });
  });
</script>
<style>
  .form-check-input {
    margin-left: 0;
  }
</style>
</head>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["network"]["network_setting"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <div class="container" style="margin-top:0;">
          <div class="row">
            <div class="col-lg-13">
              <div class="tabbable">
                <ul class="nav tab-group" style="display:flex;flex-wrap:nowrap;width:100%;overflow-x:auto;">
                  <li name="basic" id="basic_li" class="active" style="white-space:nowrap;"><i name="basic" class="fa-solid fa-bars-progress" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["network"]["basic_setting"]; ?></li>
                  <li name="ddns" id="ddns_li" style="white-space:nowrap;"><i name="ddns" class="fa-regular fa-file-lines" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["network"]["ddns_setting"]; ?></li>
                  <li name="snmp" id="snmp_li" style="white-space:nowrap;"><i name="snmp" class="fa-regular fa-file-lines" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["network"]["snmp_setting"]; ?></li>
                  <li name="webrtc" id="webrtc_li" style="white-space:nowrap;"><i name="webrtc" class="fa-regular fa-file-lines" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["network"]["webrtc_setting"]; ?></li>
                </ul>
                <div style="display: block;margin-top:20px;min-height:550px;">
                  <div class="tab-content" id="basic_li_html" style="display: block;"><?php include_once("network_basic.php"); ?></div>
                  <div class="tab-content" id="ddns_li_html" style="display: none;"><?php include_once("network_ddns.php"); ?></div>
                  <div class="tab-content" id="snmp_li_html" style="display: none;"><?php include_once("network_snmp.php"); ?></div>
                  <div class="tab-content" id="webrtc_li_html" style="display: none;"><?php include_once("network_webrtc.php"); ?></div>
                  
                  <div style="width:100%;text-align:center;">
                    <button type="button" class="btn btn1 btn-primary" name="save" id="save" style="width: 300px;"><?php echo $arrLang["contents"]["common"]["save"]; ?></button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>