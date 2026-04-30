<?php
include_once '../header.php';
include_once '../function/can_functions.php';

// Encoder-only guard
if ($obj["mode"] != "Enc") {
  echo "<script>top.location.href='/';</script>";
  die();
}

$cansts      = getCANsts();
$can_enabled = $cansts["enabled"];
$can_data    = $obj["tnlcan"];
$canrun_sts  = $cansts["runsts"];
$candev_sts  = $cansts["devsts"];
$candev_name = $cansts["devname"];
$can_start   = $cansts["start"];
$can_active  = $cansts["active"];

if ($can_enabled == 0) {
  echo "<script>top.location.href='/';</script>";
  die();
}
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_cantunneling.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_cantunneling.js').$obj["version"]; ?>"></script>
<script>
  var can_data   = <?php echo json_encode($can_data); ?>;
  var cansts     = <?php echo json_encode($canrun_sts); ?>;
  var candevname = <?php echo json_encode($candev_name); ?>;
  var can_start  = <?php echo json_encode($can_start); ?>;
  var can_active = <?php echo json_encode($can_active); ?>;
  var settingUrl = '<?php echo $root; ?>/function/ajaxCanTunnelingSetting.php';

  $(function() {
    parent.removeLoading();
    ChangeSts(cansts, candevname, can_start, can_active);

    $(document).on("click", "i[name='status']", function() {
      getAjax("updatebtn", false);
    });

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
          <div class="sub_category"><?php echo $arrLang["contents"]["cantunneling"]["can_setting"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <div class="container" style="margin-top:0;">
          <div class="row">
            <div class="col-lg-13" style="max-width:834px;">
              <div class="tab-content" id="ope_html" style="display: block;min-height:550px;">
                <?php include_once("can_ope.php"); ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>