<?php
include_once '../header.php';
?>
<script>
  var ajaxUrl = "<?php echo $root; ?>/function/ajaxDatetime.php";
  $(function() {
    var now; //タイムスタンプ用変数
    $.each(arrTimeZone["value"], function(index, value) {
      $("#time_zone").append('<option value="' + value + '">' + value + "</option>");
    });
    $("#time_zone option[value='" + encodeURI(arrTimeZone["default"]) + "']").attr('selected', 'selected').change();

    //setInterval(showtime, 1000);
    showtime();
    $('#sync').on('click', function() {
      if (confirm("<?php echo $arrLang["message"]["save"]; ?>")) {
        dispLoading("");
        $.ajax({
          type: "POST",
          url: ajaxUrl,
          data: {
            type: "set",
            now: getTime(),
            time_zone: $("#time_zone").val()
          }
        }).done(function(data) {
          if (data[0]) {
            alert("<?php echo $arrLang["message"]["result_ok"]; ?>");
            $("#now_time").text(data[1]);
            //location.reload();
          } else {
            alert(data);
          }
        }).fail(function(XMLHttpRequest, textStatus, error) {
          if (XMLHttpRequest.status == 401) {
            top.location.href = "/";
            return;
          }
          console.log(error);
        }).always(() => {
          removeLoading();
        });

      } else {
        return false;
      }
    });
    parent.removeLoading();
  });

  function showtime() {
    $.getJSON(ajaxUrl + '?type=get')
      .done(function(json) {
        var test = json;
        $("#now_time").text(json["date"]);
        $("#time_zone").val(json["time_zone"]);
      })
      .fail(function(XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        console.log('json_error');
      });
  }
</script>
</head>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category" name="time_setting"><?php echo $arrLang["contents"]["time"]["time_setting"]; ?></div>
        </div>
      </h5>
    </div>

    <div class="contentHeader">
      <div class="contentArea">
        <table class="table1">
          <tr>
            <div class="form-group">
              <th style="width:200px;"><?php echo $arrLang["contents"]["time"]["time_sync"]; ?></th>
              <td style="text-align: left;">
                <form name="time" id="time" method="post">
                  <div class="flex">
                    <div>
                      <label name="time_zone"><?php echo $arrLang["contents"]["common"]["time_zone"]; ?></label>
                    </div>
                    <div class="col-sm-3">
                      <select id="time_zone" name="time_zone" required></select>
                    </div>
                    <div>
                      <button type="button" class="btn btn1 btn-primary" name="sync" id="sync" style="width: 100px;"><?php echo $arrLang["contents"]["time"]["sync"]; ?></button>
                    </div>
                  </div>
                </form>
              </td>
            </div>
          </tr>
          <tr>
            <div class="form-group">
              <th style="width:200px;"><?php echo $arrLang["contents"]["time"]["now_time"]; ?></th>
              <td style="text-align: left;">
                <div style="margin-right: 50px;" id="now_time"></div>
              </td>
            </div>
          </tr>
        </table>
      </div>
    </div>
  </div>

</body>

</html>