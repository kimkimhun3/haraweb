<?php
include_once '../header.php';
?>
<script>
  $(function() {
    const sizeLimit = 1024 * 1024 * 350; // 制限サイズ
    const fileInput = document.getElementById('selectfile'); // input要素
    const handleFileSelect = () => {
      const files = fileInput.files;
      var allsize = 0;
      var isOverSize = false;
      for (let i = 0; i < files.length; i++) {
        allsize += files[i].size;
        if (allsize > sizeLimit) {
          isOverSize = true;
        }
        if (files[i].size > sizeLimit) {
          isOverSize = true;
        }
        if (isOverSize) {
          // ファイルサイズが制限以上
          alert(arrLangMessage["file_size_over"]);
          fileInput.value = null; // inputの中身をリセット
          $("button#import").prop("disabled", true);
          return; // この時点で処理を終了する
        } else {
          $("button#import").prop("disabled", false);
        }
      }
    }
    $(document).ready(function() {
      fileInput.addEventListener('change', handleFileSelect);
    });
    $(document).on('change', ':file', function() {
      var input = $(this);
      var label = "";
      $.each(input.get(0).files, function(index, value) {
        if (index > 0) {
          label += ",";
        }
        label += value.name.replace(/\\/g, '/').replace(/.*\//, '');
      });
      input.parent().next(':text').val(label);
    });
    $('#selectfile').click(function() {
      this.value = null;
      $('#filetext').val("");
      $("button#import").prop("disabled", true);
    });
    $("#filetext").click(function() {
      $("#selectfile").trigger('click');
    });

    $("#export").click(function() {
      if (!confirm("<?php echo $arrLang["message"]["exportfile"]; ?>")) {
        return false;
      }
    })

    $("#default").click(function() {
      if (!confirm("<?php echo $arrLang["message"]["defaultfile"]; ?>")) {
        return false;
      }
      dispLoading("");
      btnabled(true, ".btn");
      $.ajax({
        url: '<?php echo $root; ?>/function/ajaxSettingFile.php',
        type: 'POST',
        data: "default",
      }).done(function(data) {
        if (data[0]) {
          alert("<?php echo $arrLang["message"]["default_done"] . '\n' . $arrLang["message"]["restarting"]; ?>");
          start();
        } else {
          alert(data[2]);
        }
        btnabled(false, ".btn");
        removeLoading();
      }).fail(function(XMLHttpRequest, textStatus, errorThrown) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        console.log("XMLHttpRequest : " + XMLHttpRequest.status);
        console.log("textStatus     : " + textStatus);
        console.log("errorThrown    : " + errorThrown.message);
        removeLoading();
      });
    })

    $("#import").click(function() {
      if ($("#selectfile")[0].files.length == 0) {
        return false;
      }
      if (!confirm("<?php echo $arrLang["message"]["importfile"]; ?>")) {
        return false;
      }
      dispLoading("");
      var formData = new FormData(this.form);
      //doSettingAjax(formData);
      btnabled(true, ".btn");
      $.ajax({
        url: '<?php echo $root; ?>/function/ajaxSettingFile.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        async: true,
      }).done(function(data) {
        if (!$.isArray(data)) {
          alert(data);
        } else if (data[0]) {
          alert("<?php echo $arrLang["message"]["import_done"] . '\n' . $arrLang["message"]["restarting"]; ?>");
          start();
        } else {
          alert(data[2]);
        }
        btnabled(false, ".btn");
        removeLoading();
      }).fail(function(XMLHttpRequest, textStatus, errorThrown) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        console.log("XMLHttpRequest : " + XMLHttpRequest.status);
        console.log("textStatus     : " + textStatus);
        console.log("errorThrown    : " + errorThrown.message);
        btnabled(false, ".btn");
        removeLoading();
      });
    });
  });
</script>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["settingfile"]["settingfile"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <table class="table1">
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["settingfile"]["export"]; ?></th>
            <td style="text-align: left;">
              <form method="POST" action="<?php echo $root; ?>/function/ajaxSettingFile.php">
                <button type="submit" class="btn btn1 btn-primary btn-sm" name="export" id="export"><?php echo $arrLang["contents"]["common"]["execut"]; ?></button>
              </form>
            </td>
          </tr>
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["settingfile"]["import"]; ?></th>
            <td style="text-align:left;">
              <form name="importform" id="importform">
                <div class="form-group form-row fileselect" style="margin-left: 0;">
                  <label class="input-group-btn">
                    <span class="btn btn-secondary btn-sm choose" style="width:100px;margin-left:5px;"><?php echo $arrLang["contents"]["common"]["choose"]; ?></span>
                    <input type="file" style="display:none;" name="selectfiles[]" id="selectfile" multiple />
                  </label>
                  <input type="text" class="form-control form-control-sm" readonly="" id="filetext" style="width:70%;">
                </div>
                <button type="button" class="btn btn1 btn-primary btn-sm" name="import" id="import" disabled><?php echo $arrLang["contents"]["common"]["execut"]; ?></button>
              </form>
              <div style="font-size: 12px;text-align:left;"><?php echo $arrLang["contents"]["settingfile"]["after_reboot"]; ?></div>
            </td>
          </tr>
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["settingfile"]["default"]; ?></th>
            <td style="text-align: left;">
              <button type="button" class="btn btn1 btn-primary btn-sm" name="default" id="default"><?php echo $arrLang["contents"]["common"]["execut"]; ?></button>
              <div style="font-size: 12px;"><?php echo $arrLang["contents"]["settingfile"]["after_reboot"]; ?></div>
            </td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</body>

</html>