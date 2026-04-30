var isCancel = false;
let timersMap = new Map(); 
$(function () {
  $('#packet_stop,#packet_start').on('click', function () {
    var msg = arrLangMessage.stop_confirm;
    var type = this.id;
    if (type.indexOf("_start") >= 0) {
      if (!$("#form_packet").validate().form()) {
        return false;
      }
      msg = arrLangMessage.packet_confirm;
      $("form[name='form_packet'] input[name='com']").val("packet_start");
    } else {
      $("form[name='form_packet'] input[name='com']").val("packet_stop");
    }
    var obj = $("#form_packet").serialize();
    if (!confirm(msg)) {
      return false;
    }
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: obj,
    }).done(function (result) {
      if (!$.isPlainObject(result)) {
        alert(result);
      } else {
        alert(result.msg);
        if (result[0]) {
          if (type.indexOf("_start") >= 0) {
            ChangeStsCapture(1);
          } else {
            ChangeStsCapture(0);
          }
        }
      }
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
    });
  });
  $("#cancelbtn").on('click',function(){
    if (confirm(arrLangMessage.cancel_confirm)) {
      clearTimer("");
      dispLoading("");
      isCancel = true;
      $.ajax({
        type: "POST",
        url: settingUrl,
        data: {"com":"cancel_measure"},
      }).done(function (result) {
        Show_Progress_Text("", -1);
        alert(arrLangMessage.result_cancel);
        initializeMeasure();
        removeLoading();
      }).fail(XMLHttpRequest => {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
      })
    }
  });
  
  $("#measurebtn").on('click', function () {
    handleMeasure("", 1);
  });
  
  $("#measurebtn_jitter").on('click', function () {
    handleMeasure("_jitter", 8);
  });
  
  $('#form_measure').validate({
    rules: {
      ipaddress: {
        required: true,
        ip_domain: true,
        maxlength: 32
      },
      port: {
        required: true,
        digits: true,
        portnumber: true
      },
      data: {
        required: true,
        digits: true,
        range: [600, 1472]
      },
      bandwidth: {
        required: true,
        digits: true,
        range: [10, 25000]
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      if(element.next(".tooltip4kllc").length > 0){
        element = element.next(".tooltip4kllc");
      }
      error.insertAfter(element);
    }
  });
  $('#form_measure_jitter').validate({
    rules: {
      ipaddress: {
        required: true,
        ip_domain: true,
        maxlength: 32
      },
      size: {
        required: true,
        digits: true,
        range: [54, 1472]
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      error.insertAfter(element);
      // data-error_placementで指定された要素に追加
      //error.appendTo(element.data('error_placement'));
    }
  });
  $('#form_packet').validate({
    rules: {
      filename: {
        required: true,
        filename:true
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      error.insertAfter(element);
      // data-error_placementで指定された要素に追加
      //error.appendTo(element.data('error_placement'));
    }
  });
});
function handleMeasure(com, interval) {
  $('#pv' + com).html('0%');
  $('#prog' + com).val(0);
  
  if (!$("#form_measure" + com).validate().form()) {
    return false;
  }
  
  if (confirm(arrLangMessage.jitter_measure)) {
    btnabled(true, "#measurebtn" + com);
    btnabled(false, "#cancelbtn");
    $("#lost_jitter, #min_jitter, #ave_jitter, #max_jitter, #lost, #jitter, #ave").text("");
    $("#detailarea").val("");
    
    var obj = $("#form_measure" + com).serialize();
    let progressVar = "progress" + com;
    startTimer(com, interval); // タイマーを開始
    Show_Progress_Text(com, interval);
    $("#flash" + com).text(arrLangMessage.measuring).addClass('pikapika');
    
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: obj,
      async: true
    }).done(response => {
      if (!response.result) {
        initializeMeasure(com);
        alert(response.msg);
        Show_Progress_Text(com, -1);
        resetUI(com);
        return false;
      }
      if (com === "_jitter") {
        Show_Progress_Text(com, 100);
        updateJitterResults(response.data);
      } else {
        getMeasureSts();
      }
    }).fail(XMLHttpRequest => {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
    }).always(() => {
      if (com === "_jitter") {
        clearTimer(com);
        resetUI(com);
      }
    });
  }
}

function resetUI(com) {
  $("#flash" + com).removeClass('pikapika').stop(false, true).text(arrLangMessage.measure_result);
  btnabled(false, "#measurebtn" + com);
  btnabled(true, "#cancelbtn");
}

function updateJitterResults(data) {
  $("#lost_jitter").text(data[0]);
  $("#min_jitter").text(data[1]);
  $("#ave_jitter").text(data[2]);
  $("#max_jitter").text(data[3]);
}
function getMeasureSts(){
  if (isCancel) {
    return;
  }
  $.ajax({
    type: "POST",
    url: settingUrl,
    data: {"com":"sts_measure"},
  }).done(function (result) {
    if(!result.rtn){
      initializeMeasure("");
      alert(result.msg);
      return false;
    }
    if(isCancel){
      initializeMeasure("");
      return false;
    }
    if(result.sts == 1){//1=RUNNING
      setTimeout(function() {
        getMeasureSts();
      }, 3000);
    }else if(result.sts == 2){//2=DONE
      initializeMeasure("",100);
      Show_Progress_Text("", 100);
      $("#ave").text(result.data[0]);
      $("#jitter").text(result.data[1]);
      $("#lost").text(result.data[2]);
      var detailtxt = "";
      $.each(result.detail, function (index, value) {
        detailtxt += value + "\n";
      });
      $("#detailarea").val(detailtxt);
    }else{//0=STOP
      initializeMeasure("");
      alert(arrLangMessage.result_stop);
      return false;
    }
  }).fail(XMLHttpRequest => {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
    initializeMeasure("");
  });
}
function initializeMeasure(com,cnt = 0){
  let progressVar = "progress" + com;
  clearTimer(com);
  isCancel = false;
  $('#pv').html(cnt+'%');
  $('#prog').val(cnt);
  $("#flash").removeClass('pikapika');
  $("#flash").stop(false, true);
  $("#flash").text(arrLangMessage.measure_result);
  btnabled(false, "#measurebtn");
  btnabled(true, "#cancelbtn");
}
function ChangeStsCapture(sts) {
  if (sts == 0) {
    btnabled(false, "#packet_start");
    btnabled(true, "#packet_stop");
    btnabled(false, "#removal");
  } else {
    btnabled(true, "#packet_start");
    btnabled(false, "#packet_stop");
    btnabled(true, "#removal");
  }
}
function startTimer(com, interval) {
  let progressVar = "progress" + com;
  let timerId = setInterval(() => Show_Progress_Text(com, interval), 1500);
  timersMap.set(progressVar, timerId);
}

function clearTimer(com) {
  let progressVar = "progress" + com;
  let timerId = timersMap.get(progressVar);
  if (timerId) {
      clearInterval(timerId); // タイマーをクリア
      timersMap.delete(progressVar); // マップから削除
  }
}