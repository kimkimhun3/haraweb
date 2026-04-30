<?php
include_once '../header.php';
$msg = "";
$active = false;
$authtype = GetAuthType();
if (isset($_POST["save"])) {
  $msg = "";
  if (!isset($_POST["ip_address"]) || !isset($_POST["port"]) || !isset($_POST["fps"]) || ($_POST["fps"] != 3 && $_POST["fps"] != 4 && $_POST["fps"] != 6) || !filter_var($_POST['ip_address'], FILTER_VALIDATE_IP)) {
    $msg = "設定値エラーのため保存できません";
  } else {
    ////////設定値保存/////////
    //起動時ON
    if (isset($_POST["startactive"])) {
      $obj["GM"]["start"] = true;
      //起動時OFF
    } else {
      $obj["GM"]["start"] = false;
    }
    $obj["GM"]["ip_address"] = $_POST["ip_address"];
    $obj["GM"]["fps"] = $_POST["fps"];
    $obj["GM"]["port"] = $_POST["port"];
    writeSettingData($obj);
    //////////////////////////
    $msg = "保存しました";
  }
} else if (isset($_POST["start"])) {
  //実行処理
  $result = goTsEnc();
  if ($result[0]) {
    $msg = "開始しました";
  } else {
    $msg = $result[3];
  }
} else if (isset($_POST["stop"])) {
  $result = setBGDend("PE");
  if ($result[0]) {
    $msg = "停止しました";
  } else {
    $msg = "停止に失敗しました";
  }
}

if ($msg !== "") {
  echo <<<EOM
  <script type="text/javascript">
    alert("$msg");
  </script>
  EOM;
}
$ip_address = "";
$port = "";
$fps = 0;
$start = "";
$start_status = "disabled";
$stop_status = "disabled";
$run_result = doCommand("RUN-sts", "--kind=PE");
$run_status_txt = $arrLang["contents"]["encdec_status"][$run_result[1][2]];
if ($run_result[1][2] == "RN" || $run_result[1][2] == "EC") {
  $active = true;
}
if ($obj["GM"]["ip_address"] != null) {
  $ip_address = $obj["GM"]["ip_address"];
}
if ($obj["GM"]["port"] != null) {
  $port = $obj["GM"]["port"];
}
if ($obj["GM"]["fps"] != null) {
  $fps = $obj["GM"]["fps"];
}
if ($obj["GM"]["start"] != null) {
  if ($obj["GM"]["start"] === true) {
    $start = "checked";
  }
}
if (($ip_address !== "" && $port !== "" && $fps !== "") && !$active) {
  $start_status = "";
}
if ($active) {
  $stop_status = "";
}
?>
<script>
  $(function() {
    if ("<?php echo $authtype; ?>" != "admin") {
      $("#port").addClass("is-readonly");
    }
    $("select[name=fps]").val("<?php echo $fps; ?>");
    $("#save").on('click', function() {
      if (!$("#gps73c").validate().form()) {
        return;
      }
      if (confirm("設定を保存しますか？")) {
        dispLoading("");
      } else {
        return false;
      }
    });

    $('#start').on('click', function() {
      if (confirm("開始しますか？")) {
        dispLoading("");
      } else {
        return false;
      }
    });
    $('#stop').on('click', function() {
      if (confirm("停止しますか？")) {
        dispLoading("");
      } else {
        return false;
      }
    });
    $('#gps73c').validate({
      rules: {
        ip_address: {
          required: true,
          IP4Checker: true
        },
        fps: {
          required: true
        }
      },
      errorElement: "div",
      errorPlacement: function(error, element) {
        error.insertAfter(element);
      }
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
          <div class="sub_category" name="time_setting">ストリーム配信</div>
        </div>
      </h5>
    </div>

    <div class="contentHeader">
      <div class="contentArea">
        <div class="flex" style="align-items:center;margin-bottom:20px;min-width:410px;">
          <form method="POST">
            <div>
              <button type="submit" class="btn btn-primary" name="start" id="start" style="width: 100px;" <?php echo $start_status; ?>>開始</button>
              <button type="submit" class="btn btn-primary" name="stop" id="stop" style="width: 100px;" <?php echo $stop_status; ?>>停止</button>
            </div>
          </form>
          <div class="status_text" style="margin-left:20px;">状態：<?php echo $run_status_txt; ?></div>
        </div>
        <!--<hr style="border:none;border-top:dashed 1px #000;height:1px;width:100%;">-->
        <form name="gps73c" id="gps73c" method="post">
          <table class="table1">
            <tr>
              <th style="width:200px;">起動時開始</th>
              <td style="text-align: left;">
                <input name="startactive" type="checkbox" <?php echo $start; ?> data-toggle="toggle" data-size="small" data-width="80">
              </td>
            </tr>
            <tr>
              <th style="width:200px;">配信先IPアドレス</th>
              <td style="text-align: left;">
                <input class="form-control-sm inText" style="width:200px;" type="text" name="ip_address" id="ip_address" value="<?php echo $ip_address; ?>" maxlength="15">
              </td>
            </tr>
            <tr>
              <th style="width:200px;">配信先ポート</th>
              <td style="text-align: left;" id="porttd"><input class="form-control-sm inText" style="width:200px;" type="text" name="port" id="port" oninput="value = onlyNumber(value)" value="<?php echo $port; ?>"></td>
            </tr>
            <tr>
              <th style="width:200px;">画質</th>
              <td style="text-align: left;">
                <select name="fps" style="width:200px;">
                  <option value="3">低</option>
                  <option value="4">中</option>
                  <option value="6">高</option>
                </select>
              </td>
            </tr>
          </table>
          <div style="width:100%;text-align:center;margin-top:20px;">
            <button type="submit" class="btn btn300 btn-primary" name="save" id="save" style="width: 300px;"><?php echo $arrLang["contents"]["common"]["save"]; ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>