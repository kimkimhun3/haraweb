$(function() {
  $("#save").on('click', function() {
    if (isRun) {
      alert(arrLangMessage.enc_error);
      return false;
    }
    if (!confirm(arrLangMessage.save)) {
      return false;
    }
    dispLoading("");
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: {id: $("input[name='input_id']:checked").val(),volume:$("#audio_volume").val()}
    }).done(function(data) {
      if(!typeof data === 'object'){
        alert(data);
        return false;
      }
      if(typeof data.isRun !== "undefined"){
        alert(data.msg);
        return false;
      }
      if(data.hdmi){
        if(!$("#detectionArea").hasClass("is-hidden")){
          $("#detectionArea").addClass("is-hidden");
        }
      }else{
        $("#detectionArea").removeClass("is-hidden");
      }
      if(data.usb){
        viewUsbMsg(true);
      }else{
        viewUsbMsg(false);
      }
      alert(data.msg);
    }).fail(function(XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
    }).always(() => {
      removeLoading();
    });
  });
});