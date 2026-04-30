$(function() {
  $("#resize").change(function(index,value){
    if(this.value == "true"){
      $("#max_display_area").removeClass("is-hidden");
    }else{
      $("#max_display_area").addClass("is-hidden");
    }
  })
  for (value of arrResolution_1920["value"]) {
    if(value["cd"] != "auto" && value["cd"] != "custom"){
      $("#max_display").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
  }
  $("#max_display option[value=" + arrResolution_1920["value"][arrResolution_1920["value"].length-2]["cd"] + "]").attr('selected', 'selected').change();

  $('#monilist_dialog').dialog({
    autoOpen: false,
    title: $("#displistbtn").text(),
    modal: false,
    maxHeight: 600,
    buttons: {
      "OK": function() {
        $(this).dialog('close');
      }
    }
  });
  $(document).on("change", "#monilist", function() {
    var value = $('#monilist option:selected').val()
    var text = $('#monilist option:selected').text()
    if (value == "") {
      return;
    }
    $('#display_setup > option').remove();
    $('#display_setup').append($('<option>').html(text).val(value));
  });

  $("#displistbtn").on("click",function(){
    dispLoading("");
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: {type:"monilist"}
    }).done(function(result) {
      if(!$.isPlainObject(result)){
        alert(result);
      }else{
        if(result[0]){
          //alert(result.monilist);
          var txt = "";
          $.each(result.monilist,function(index,value){
            txt += value+"<br>";
          })
          $("#monilist_dialog p").html(txt);
          $('#monilist_dialog').dialog('open');
        }else{
          alert(result.msg);
        }
      }
      removeLoading();
    }).fail(function(XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      removeLoading();
    });
  });
  $("#save").on('click', function() {
    if (isRun) {
      alert(arrLangMessage.dec_error);
      return false;
    }
    if (!confirm(arrLangMessage.save)) {
      return false;
    } else {
      dispLoading("");
      var obj = $('#output').serialize();
      $.ajax({
          type: "POST",
          url: settingUrl,
          data: obj
      }).done(function(data) {
          removeLoading();
          if(!$.isArray(data)){
            alert(data);
            return;
          }
          if (data[0]) {
            alert(data[2]);
            if(!$("#detectionArea").hasClass("is-hidden")){
              $("#detectionArea").addClass("is-hidden");
            }
            viewUsbMsg(true);
          } else {
            if(typeof data.isRun !== "undefined"){
              alert(data.msg);
              return false;
            }
            if (data[1] == "090") {
              if (!confirm(data[2])) {
                return false;
              }
              parent.dispLoading("");
              //Go to Reboot
              $.ajax({
                type: "POST",
                url: restartUrl,
                data: {
                  restart: "restart"
                }
              }).done(function(data) {
                if (data == "OK") {
                  alert(arrLangMessage.restarting);
                  start();
                } else {
                  alert(data);
                }
              }).fail(function(XMLHttpRequest, textStatus, error) {
                if (XMLHttpRequest.status == 401) {
                  top.location.href = "/";
                  return;
                }
                if (error == "timeout") {}
              });
            } else {
              if(data[1] == "097" || data[1]==-1){//HDMI ERROR
                if($("#detectionArea").hasClass("is-hidden")){
                  $("#detectionArea").removeClass("is-hidden");
                }
                viewUsbMsg(true);
              }else if(data[1]==-3){//USB & HDMI ERROR
                if($("#detectionArea").hasClass("is-hidden")){
                  $("#detectionArea").removeClass("is-hidden");
                }
                viewUsbMsg(false);
              }else if(data[1]==-2){//USB ERROR
                if(!$("#detectionArea").hasClass("is-hidden")){
                  $("#detectionArea").addClass("is-hidden");
                }
                viewUsbMsg(false);
              }else{
                if(!$("#detectionArea").hasClass("is-hidden")){
                  $("#detectionArea").addClass("is-hidden");
                }
                viewUsbMsg(true);
              }
              alert(data[2]);
            }
          }
      }).fail(function(XMLHttpRequest, textStatus, error) {
          if (XMLHttpRequest.status == 401) {
            top.location.href = "/";
            return;
          }
          removeLoading();
      });
    }
  });
});

