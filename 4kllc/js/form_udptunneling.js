$(function () {
  var tnlsts;
  $("form[name='ch_form']").validate({
    rules: {
      endtxt_code: {
        required:{
          depends:function(){
            if($('select[name="end"]').val() == "code"){
              return true;
            }else{
              return false;
            }
          }
        },
        tnlend_code: {
          depends:function(){
            if($('select[name="end"]').val() == "code"){
              return true;
            }else{
              return false;
            }
          }
        }
      },
      endtxt_time: {
        required:{
          depends:function(){
            if($('select[name="end"]').val() == "time"){
              return true;
            }else{
              return false;
            }
          }
        },
        tnlend_time: {
          depends:function(){
            if($('select[name="end"]').val() == "time"){
              return true;
            }else{
              return false;
            }
          }
        }
      },
      ip:{
        required: true,
        maxlength: 32,
        ip_domain: true
      },
      port: {
        required: true,
        portnumber: true
      }
    },
      errorElement: "div",
      errorPlacement: function (error, element) {
        error.insertAfter(element);            
      }
  });
});

$(document).on("change", "select[name='iface']", function () {
  if($(this).val() == "RS232"){
    $.each($("#flow option"),function(index,value){
      changeDoUnWrap($(this));
    })
  }else if($(this).val() == "RS485-4W" || $(this).val() == "RS422"){
    changeDoWrap($("#flow option[value='RTS-CTS']"));
    changeDoUnWrap($("#flow option[value='none']"));
    changeDoUnWrap($("#flow option[value='XON-XOFF']"));
  }else{
    changeDoUnWrap($("#flow option[value='none']"));
    changeDoWrap($("#flow option[value='RTS-CTS']"));
    changeDoWrap($("#flow option[value='XON-XOFF']"));
  }
});
$(document).on("change", "select[name='end']", function () {
    if($(this).val() == "code"){
      $("input[name='endtxt_code']").removeClass("is-hidden");
      $("input[name='endtxt_time']").addClass("is-hidden");
    }else{
      $("input[name='endtxt_code']").addClass("is-hidden");
      $("input[name='endtxt_time']").removeClass("is-hidden");
    }
});
$(document).on("change", "input[name='tnl_active']", function () {
  if($("input[name='tnl_active']:checked").length > 0){
    $("#activebtn").prop("disabled", false);
  }else{
    $("#activebtn").prop("disabled", true);
  }
});
function ChangeTab(com){
  var id = com.id;
  var ch = 0;
  $(".tab-pane.active").removeClass("active");
  $("li.active").removeClass("active");
  $("#" + id + "_con").addClass("active");  
  $("#" + id).addClass("active");
  if (id.indexOf("ch") >= 0) {
    ch = Number(id.replace(/ch/g, ""));
    id = "ch";
  }
  $(".tab-content").hide();
  $("#"+id+"_html").show();
  if (id.indexOf("ch") >= 0) {
    $("#chnum").text(ch);
    if (tnlsts[ch - 1] == 0) {
      if ($("#ch_sts").hasClass("sts1")) {
        $("#ch_sts").removeClass("sts1");
      }
      if (!$("#ch_sts").hasClass("sts0")) {
        $("#ch_sts").addClass("sts0");
      }
      $("#ch_sts").children("div").text(arrLangCommon.stop);
    } else {
      if ($("#ch_sts").hasClass("sts0")) {
        $("#ch_sts").removeClass("sts0");
      }
      if (!$("#ch_sts").hasClass("sts1")) {
        $("#ch_sts").addClass("sts1");
      }
      $("#ch_sts").children("div").text(arrLangCommon.active);
    }
    $("#endtxt_time").val(10);
    $("#endtxt_code").val("0D");
    let mychdata = tnl_data["ch"+ch];
    $.each(mychdata,function(index,value){
      if(index == "endtxt"){
        index = index+"_"+mychdata["end"];
      }
      $("#"+index).val(value).change();
      if(index == "ip" && value ==""){
        $("#ip").val(ip);
      }
    });
  }

}

function ChangeSts(sts, devname, start, active) {
  tnlsts = sts;
  var active_element_id = $("li.active").attr("id")
  if (sts.includes(1)) {
    btnabled(false,"#allstopbtn");
    //btnabled(false,"#log_get");
    //btnabled(false,"#log_clear");
    btnabled(false,"#activebtn");
  } else {
    btnabled(true,"#allstopbtn");
    //btnabled(true,"#log_get");
    //btnabled(true,"#log_clear");
    btnabled(true,"#activebtn");
  }
  $.each(devname, function(index, value) {
    $("#devname" + (index + 1)).text(value);
  });
  $.each(sts, function(index, value) {
    if (value == 0) {
      $("div[name^='sts"+(index + 1)+"']").removeClass("sts1");
      $("div[name^='sts"+(index + 1)+"']").children("div").text(arrLangCommon.stop);
    } else {
      $("div[name^='sts"+(index + 1)+"']").removeClass("sts0");
      $("div[name^='sts"+(index + 1)+"']").children("div").text(arrLangCommon.active);
    }
    $("div[name^='sts"+(index + 1)+"']").addClass("sts" + value);
    if(active_element_id.indexOf("ch") >= 0){
      var ch = active_element_id.replace("ch","");
      if((index+1) == ch){
        if(value == 0){
          $("#ch_sts").removeClass("sts1");
          if(!$("#ch_sts").hasClass("sts0")){
            $("#ch_sts").addClass("sts0");
          }
          $("#ch_sts").children("div").text(arrLangCommon.stop);
        }else{
          $("#ch_sts").removeClass("sts0");
          if(!$("#ch_sts").hasClass("sts1")){
            $("#ch_sts").addClass("sts1");
          }
          $("#ch_sts").children("div").text(arrLangCommon.active);
        }
      }
    }
  });
  $.each(start, function(index, value) {
    if(value==0){
      $("#start"+(index+1)).prop("checked",false);
    }else{
      $("#start"+(index+1)).prop("checked",true);
    }
  });
  $.each(active, function(index, value) {
    if(value==0){
      $("#active"+(index+1)).prop("checked",false);
    }else{
      $("#active"+(index+1)).prop("checked",true);
    }
  });
}

function getAjax(com,type=false){
  if(type){
    var msg = arrLangMessage.save;
    if(com == "activebtn"){
      msg = arrLangMessage.execut;
    }else if(com == "allstopbtn"){
      msg = arrLangMessage.stop_confirm;
    }
    if (!confirm(msg)) {
      return;
    }
  }
  dispLoading("");
  var obj = null;
  var result_msg = arrLangMessage.result_ok;
  switch (com) {
      case "startbtn":
        obj = [false,false,false,false];
        $("input[name='tnl_start']:checkbox").each(function(index, element) {
          var isChecked = $(element).prop("checked");
          obj[index] = isChecked;
        });
        break;
      case "allstopbtn":
        result_msg = arrLangMessage.stop;
        obj = $('#tnludp_active').serialize();
        break;
      case "activebtn":
        result_msg = arrLangMessage.result_execut;
        obj = [false,false,false,false];
        $("input[name='tnl_active']:checkbox").each(function(index, element) {
          var isChecked = $(element).prop("checked");
          obj[index] = isChecked;
        });
        break;
      case "updatebtn":
        break;
      case "log_get":
        obj = $("#log_ch").val();
        break;
      case "log_clear":
        obj = $("#log_ch").val();
        break;
      default:
        return false;
  }

  $.ajax({
      type: "POST",
      url: settingUrl,
      data: {com:com,obj:obj,ch:tnlch},
  }).done(function(rtn) {
    if(typeof rtn.msg !== "undefined"){
      alert(rtn["msg"]);
    }
    if(com == "log_clear"){
      $("#logarea").val("");
    }
    if(typeof rtn.sts !== "undefined"){
      ChangeSts(rtn.sts["runsts"], rtn.sts["devname"], rtn.sts["start"], rtn.sts["active"]);
    }
    if(typeof rtn.log !== "undefined"){
      var logtext = "";
      $.each(rtn.log, function(index, value) {
        logtext += value+"\n";
      })
      $("#logarea").val(logtext);
    }
    removeLoading();
  }).fail(function(XMLHttpRequest, textStatus, error) {
      if(XMLHttpRequest.status==401){
        top.location.href = "/";
        return;
      }
      removeLoading();
  });
}

function onClickCHSaveButton() {
  if (!$("#ch_form").validate().form()) {
    return;
  }
  var ch = $("li.active").attr("id").replace("ch","");
  $("#ch_form").append('<input type="hidden" name="ch" value="'+ch+'" />');
  var obj = $("#ch_form").serialize();
  if (!confirm(arrLangMessage.save)) {
    return;
  }
  dispLoading("");
  $.ajax({
    type: "POST",
    url: settingUrl,
    data: obj,
  }).done(function(rtn) {
    if(typeof rtn.msg !== "undefined"){
      alert(rtn["msg"]);
    }
    tnl_data = rtn.tnl_data;
    removeLoading();
  }).fail(function(XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
    removeLoading();
  });
}