<?php
include_once '../header.php';
$tnlsts = getTNLsts();
$tnlch = $tnlsts["ch"];
$tnl_data = $obj["tnludp"];
if ($tnlch == 0) {
  echo "<script>top.location.href='/';</script>";
  die();
}
$tnlrun_sts = $tnlsts["runsts"];
$tnldev_sts = $tnlsts["devsts"];
$tnldev_name = $tnlsts["devname"];
$tnl_start = $tnlsts["start"];
$tnl_active = $tnlsts["active"];
$ip ="192.168.25.90";
if($obj["mode"] == "Enc"){
  $ip ="192.168.25.89";
}
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_udptunneling.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_udptunneling.js').$obj["version"]; ?>"></script>
<script>
  var tnlch = <?php echo $tnlch; ?>;
  var tnl_data = <?php echo json_encode($tnl_data); ?>;
  var tnlsts = <?php echo json_encode($tnlrun_sts); ?>;
  var tnldevname = <?php echo json_encode($tnldev_name); ?>;
  var tnl_start = <?php echo json_encode($tnl_start); ?>;
  var tnl_active = <?php echo json_encode($tnl_active); ?>;
  var settingUrl = '<?php echo $root; ?>/function/ajaxUdpTunnelingSetting.php';
  const ip = "<?php echo $ip; ?>"
  $(function() {
    parent.removeLoading();
    ChangeSts(tnlsts, tnldevname, tnl_start, tnl_active);

    $(document).on("click", "i[name='status']", function() {
      getAjax("updatebtn", false);
    });
    $('div.tabbable ul li').on('click', function() {
      ChangeTab(this);
    });

    for (value of tnl_iface["value"]) {
      $("#iface").append('<option value="' + value + '">' + value + "</option>");
    }
    $("#iface option[value=" + tnl_iface["default"] + "]").attr('selected', 'selected').change();
    for (value of tnl_speed["value"]) {
      $("#speed").append('<option value="' + value + '">' + value + "</option>");
    }
    $("#speed option[value=" + tnl_speed["default"] + "]").attr('selected', 'selected').change();
    for (value of tnl_flow["value"]) {
      $("#flow").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
    $("#flow option[value=" + tnl_flow["default"]["cd"] + "]").attr('selected', 'selected').change();
    for (value of tnl_parity["value"]) {
      $("#parity").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
    $("#parity option[value=" + tnl_parity["default"]["cd"] + "]").attr('selected', 'selected').change();

    //$("div.tabbable ul li#ope").trigger("click");
    $(".tnl").on('click', function() {
      var flg = true;
      if (this.id.indexOf("log") >= 0) {
        flg = false;
      }
      getAjax(this.id, flg);
    });
  });
</script>
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/css/style_tab.css?ver=<?php echo filemtime($webdirectrypath . '/css/style_tab.css').$obj["version"]; ?>">

</head>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["udptunneling"]["tnl_setting"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <div class="container" style="margin-top:0;">
          <div class="row">
            <div class="col-lg-13" style="max-width:834px;">
              <div class="tabbable">
                <ul class="nav tab-group"><!--nav-tabs nav-justified-->
                  <li name="ope" id="ope" class="active"><i name="ope" class="fa-solid fa-bars-progress" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["udptunneling"]["operation"]; ?></li>
                  <?php for ($i = 1; $i <= $tnlch; $i++) { ?>
                    <li name="ch" id="ch<?php echo $i; ?>"><i name="ch" class="fa-regular fa-pen-to-square" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["udptunneling"]["channel"] . $i; ?></li>
                  <?php }; ?>
                  <li name="log" id="log"><i name="log" class="fa-regular fa-file-lines" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["udptunneling"]["log"]; ?></li>
                </ul>
                <div class="tab-content" id="ope_html" style="display: block;min-height:550px;"><?php include_once("tnl_ope.php"); ?></div>
                <div class="tab-content" id="ch_html" style="display: none;min-height:550px;"><?php include_once("tnl_ch.php"); ?></div>
                <div class="tab-content" id="log_html" style="display: none;min-height:550px;"><?php include_once("tnl_log.php"); ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>