var boot = false;
var filedelFlg = false;
var isDefault = false;
var progress;
var interval = 2500;
var isUpdateStart = false;

$(function () {
  percent = 0;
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
        $("button#upload").prop("disabled", true);
        return; // この時点で処理を終了する
      } else {
        $("button#upload").prop("disabled", false);
      }
    }
  }
  $(document).ready(function () {
    fileInput.addEventListener('change', handleFileSelect);
  });
  $('#selectfile').click(function () {
    if(isUpdateStart){return false;}
    this.value = null;
    $('#filetext').val("");
    $("button#upload").prop("disabled", true);
  });
  $('#filetext').click(function () {
    $('#selectfile').trigger('click');
  });
  $(document).on('change', ':file', function () {
    var input = $(this);
    var label = "";
    $.each(input.get(0).files, function (index, value) {
      if (index > 0) {
        label += ",";
      }
      label += value.name.replace(/\\/g, '/').replace(/.*\//, '');
    });
    input.parent().next(':text').val(label);
  });

  $('#upload').on('click', function (evt) {
    boot = false;
    filedelFlg = false;
    isDefault = false;
    interval = 2500;
    if ($("#selectfile")[0].files.length == 0) {
      return false;
    }
    $('#pv').html('0%');
    $('#prog').val(0);
    $('#pv2').html('0%');
    $('#prog2').val(0);
    if (!confirm(arrLangMessage["upload"])) {
      return false;
    }
    btnabled(true, "#upload");
    boot = false;
    if ($(this.form).attr("name") == "bootupdate") {
      boot = true;
    }
    isUpdateStart = true;
    var formData = new FormData(this.form);
    var progressBar = document.getElementById('prog');
    var progressValue = document.getElementById('pv');
    var XHR;
    $.ajax({
      url: ajaxUploadUrl,
      type: 'POST',
      processData: false,
      contentType: false,
      caches: false,
      data: formData,
      //timeout: 180000, //ms
      xhr: function () {
        XHR = $.ajaxSettings.xhr();
        if (XHR.upload) {
          XHR.upload.addEventListener('progress', function (e) {
            var progVal = parseInt(e.loaded / e.total * 10000) / 100;
            progressBar.value = progVal;
            progressValue.innerHTML = Math.floor(progVal) + '%';
          }, false);
        }
        return XHR;
      }
    }).done(function (rtn) {
      if (rtn.msg != "") {
        parent.viewDialog2(rtn.msg);
        btnabled(false, "#upload");
        return false;
      }
      if (rtn.filests[0] == 1) {
        interval = 7500;
      }
      if (rtn.filests[1] == 1) {
        isDefault = true;
        $('#pv').html('100%');
        $('#prog').val(100);
        parent.viewDialog2(arrLangMessage.update_defaultfile, true, true, false, false);
      } else {
        goUpdate();
      }
    }).fail(function (XMLHttpRequest, textStatus, errorThrown) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      alert(arrLangMessage["result_error"]);
      btnabled(false, "#upload");
      isUpdateStart = false;
    });
  });
});
function goUpdate() {
  parent.dispLoading("");
  if (!filedelFlg) {
    Show_Progress_Text_update(5, progress);
    progress = setInterval(function () {
      Show_Progress_Text_update(5, progress)
    }, interval);
  }
  $.ajax({
    type: "POST",
    url: ajaxUploadUrl,
    data: { boot: boot, delFlg: filedelFlg, isDefault: isDefault }
  }).done(function (data) {
    if (!filedelFlg) {
      clearInterval(progress);
      if (data.msg != "") {
        alert(data.msg);
        ngDefualt();
      } else {
        Show_Progress_Text_update(100, progress);
        alert(arrLangMessage.update_done);
        if (isDefault) {
          alert(arrLangMessage["default_restart"]);
          goRestart();
        }else{
          parent.removeLoading();
        }
      }
    }
    btnabled(false, "#upload");
    isUpdateStart = false;
    percent = 0;
  }).fail(function (XMLHttpRequest, textStatus, errorThrown) {
    clearInterval(progress);
    btnabled(false, "#upload");
    isUpdateStart = false;
  });
}
function ngDefualt() {
  var progressBar = document.getElementById('prog');
  var progressValue = document.getElementById('pv');
  progressBar.value = 0;
  progressValue.innerHTML = 0 + '%';
  var progressBar2 = document.getElementById('prog2');
  var progressValue2 = document.getElementById('pv2');
  progressBar2.value = 0;
  progressValue2.innerHTML = 0 + '%';
  btnabled(false, "#upload");
  isUpdateStart = false;
  parent.removeLoading();
}
