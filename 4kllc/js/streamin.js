$(function () {
  $('#switch_dialog').dialog({
    autoOpen: false,
    title: "",
    modal: true,
    width: 300,
    maxHeight: 600,
    buttons: [{
      text: arrLangCommon.setting,
      class: "switch_settingBtn_o",
      click: function () {
        dispLoading("");
        //go switching
        var obj = $("form[name='form_switch']").serialize();
        $.ajax({
          type: "POST",
          url: root + "/function/ajaxSwitch.php",
          data: obj
        }).done(function (data) {
          alert(data["msg"]);
        }).fail(function (XMLHttpRequest, textStatus, error) {
          if (XMLHttpRequest.status == 401) {
            top.location.href = "/";
            return;
          }
        }).always(() => {
          removeLoading();
        });
      }
    },
    {
      text: arrLangCommon.cancel,
      class: "switch_settingBtn_c",
      click: function () {
        $(this).dialog("close");
      }
    }
    ],
    open: function () {
      $('div[id^="switchview"]').addClass("is-hidden");
      $("label[name^='switch_sts']").addClass("is-hidden");
      $("select[name^='switch_num']").addClass("is-hidden");
      $('div[aria-describedby="switch_dialog"] .ui-dialog-buttonpane.ui-widget-content.ui-helper-clearfix').css("padding", "0.3em 0 0 0.4em");
      $("select[name^='switch_num']").prop("disabled", false);
      let start = 0;
      let end = 1;
      let id = settingData.active_id;
      let switchFlg = false;
      if ($("tr[id=" + id + "-1]").find("input[name='splitchange']").prop("checked")) {
        start = 1;
        end = 5;
      }
      $("#switch_dialog").prev().text($("#switch_dialog").data("title") + " [ ID:" + id + " ]");
      for (var i = start; i < end; i++) {
        var switchIDdata = settingData.data[id - 1].layer[i];
        $('div[id="switchview' + i + '"]').removeClass("is-hidden");
        if (typeof switchIDdata.switch === "undefined") {
          switchIDdata.switch = 0;
        }
        if (switchIDdata.v_codec == "" || switchIDdata.switch == 0) {
          $("#switch_num" + i).addClass("is-hidden");
          if (switchIDdata.v_codec == "") {
            $("label[name='switch_sts" + i + "']").text(arrLangCommon.no_setting);
          } else {
            $("label[name='switch_sts" + i + "']").text(arrLang.contents.streamin.streaming_switch + ":" + arrLangCommon.none);
          }
          $("label[name='switch_sts" + i + "']").removeClass("is-hidden");
        } else {
          switchFlg = true;
          $("select[name='switch_num" + i + "']").removeClass("is-hidden");
          if (switchIDdata.recv_port2 == "") {
            $("#switch_num" + i + " option[value='2']").remove();
          } else {
            if ($("#switch_num" + i + " option[value='2']").length == 0) {
              $("#switch_num" + i).append('<option value="2">2</option>');
            }
          }
          if (switchIDdata.recv_port3 == "") {
            $("#switch_num" + i + " option[value='3']").remove();
          } else {
            if ($("#switch_num" + i + " option[value='3']").length == 0) {
              $("#switch_num" + i).append('<option value="3">3</option>');
            }
          }
          if (switchIDdata.recv_port4 == "") {
            $("#switch_num" + i + " option[value='4']").remove();
          } else {
            if ($("#switch_num" + i + " option[value='4']").length == 0) {
              $("#switch_num" + i).append('<option value="4">4</option>');
            }
          }
        }
      }
      if (!switchFlg) {
        $(".ui-dialog-buttonpane button:contains('" + arrLangCommon.setting + "')").button("disable");
      } else {
        $(".ui-dialog-buttonpane button:contains('" + arrLangCommon.setting + "')").button("enable");
      }
      $("span.ui-dialog-title").append($("span.ui-dialog-title").text() + " [ ID : " + id + " ]");
    }
  });
  $('#selectView_dialog').dialog({
    autoOpen: false,
    title: "",
    modal: true,
    width: 350,
    height:250,
    maxHeight: 600,
    buttons: [{
      width:300,
      text: arrLang.contents.streamin.back4view,
      class: "selectView_4rtn",
      click: function () {
        screenReturn();
      }
    },
    {
      text: arrLangCommon.cancel,
      class: "switch_settingBtn_c",
      click: function () {
        $(this).dialog("close");
      }
    }],
    create:function(){
      $(".ui-dialog-titlebar-close").css("display","none");
      $(".ui-dialog-title").text($("#selectView_dialog").data("title"));
    },
    open: function () {
      noOpeParent();
      var status = statusData["active_status"];
      if(selectViewNum == 0){//正しい状態
        $(".selectView_4rtn").prop("disabled",true);
      }else{//４画面選択中に画面操作したいレギュラー
        $(".switch_settingBtn_c").prop("disabled",true);
        let singleStatus = status[0];
        status[0] = status[selectViewNum-1];
        status[selectViewNum-1] = singleStatus;
        if(singleStatus == "RN"){
          $(".box[data-val="+selectViewNum+"]").addClass("selectedOK");
        }else{
          $(".box[data-val="+selectViewNum+"]").addClass("selectedNG");
        }
      }
    },
    close:function(){
      noOpeParent(false);
      //LoginKeepする
      loginKeep(this,true);
      //getStatus();
    }
  });
  $("button[name^='selectView']").on('click', function () {
    if(this.name.indexOf("srt") !== -1){
      if(settingData.active_id != 21 && settingData.active_id != 22){
        return false;
      }
    }else{
      if(settingData.active_id < 1 || settingData.active_id > 4){
        return false;
      }
    }
    if (!isRun) {
      alert(arrLangMessage.dec_not_run);
      return false;
    }
    if($("tr[id="+settingData.active_id+"-0]").css('display') !== 'none'){
      alert(arrLangMessage.dec_active_single);
      return false;
    }
    $('#selectView_dialog').dialog('open');
  });

  $("#switch").on('click', function () {
    if (!isRun) {
      alert(arrLangMessage.dec_not_run);
      return false;
    }
    $('#switch_dialog').dialog('open');
  });

  $("input[name='splitchange']").on('change', function () {
    var id = $.trim($(this).parent().prev().text());
    var show_pattern = "1";
    if ($(this).is(':checked')) {
      show_pattern = "4";
    }
    showPatternChange(id, show_pattern);
    $.ajax({
      type: "POST",
      url: root + "/function/ajaxShowPattern.php",
      data: {
        "id": id,
        "show_pattern": show_pattern
      }
    }).done(function (data) {
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
    });
  });
  $("#stop").on('click', function () {
    if (!confirm(arrLangMessage.stop_confirm)) {
      return false;
    }
    dispLoading("");
    $.ajax({
      type: "POST",
      url: root + "/function/ajaxEncDec.php",
      data: {
        "id": 0,
        "type": "stop"
      },
      datatype: "json"
    }).done(function (data) {
      if (data.errnum < 0) {
        alert(data.msg);
        removeLoading();
        return false;
      }
      getStatus();
      alert(data.msg);
      removeLoading();
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      alert(arrLangMessage["result_error"]);
      removeLoading();
    });
  });

  /////////////////////start_id save///////////////////////
  /////////////////////active_id save//////////////////////
  $("#active,#start").on('click', function () {
    var myid = this.id;
    var id = $("[name=" + myid + "_id]").val();
    if(id == "")return false;
    if (id != 0) {
      var result = settingData.data.find(function (u) {
        return u.id == id;
      });
      if (!$("tr[id=" + id + "-0] input[name='splitchange']").is(':checked')) {
        var layer_data = result.layer.find(function (u) {
          return u.id == "0" && u.v_codec != ""
        })
      } else {
        var layer_data = result.layer.find(function (u) {
          return (u.id == "1" || u.id == "2" || u.id == "3" || u.id == "4") && u.v_codec != ""
        })
      }
      if (typeof layer_data === 'undefined') {
        alert(arrLangMessage.ng_id);
        return false;
      }
    }
    var confirm_msg = "";
    if (myid == "start") {
      confirm_msg = arrLangMessage.save;
    } else {
      confirm_msg = arrLangMessage.execut;
    }
    if (!confirm(confirm_msg)) {
      return false;
    } else {
      dispLoading("");
      var id = $("[name=" + myid + "_id]").val();
      $.ajax({
        type: "POST",
        url: root + "/function/ajaxEncDec.php",
        data: {
          "id": id,
          "type": myid
        }
      }).done(function (data) {
        if (typeof data.start !== "undefined") {
          settingData.start_id = data.start;
          $("#start_id").val(data.start);
        }
        if (myid == "start") {
          alert(data.msg);
          removeLoading();
          return false;
        }
        if (typeof data.active !== "undefined") {
          settingData.active_id = data.active;
          $("#active_id").val(data.active);
          $("input[name='splitchange']").prop("disabled", false);
          if (data.active == 0) { //stop
            $("input[name='switchchange']").prop('disabled', true);
          } else { //encording
            $("#" + data.active + "-0" + " input[name='splitchange']").prop('disabled', true);
            $("#" + data.active + "-1" + " input[name='splitchange']").prop('disabled', true);
          }
        }
        $.when(
          getStatus()
        ).done(function () {
          if (data.result) {
            alert(data.msg);
          } else {
            viewDialog(data.msg);
            focusOnButton();
          }
          removeLoading();
        }).fail(function (jqXHR, textStatus, error) {
          if (XMLHttpRequest.status == 401) {
            top.location.href = "/";
            return;
          }
          removeLoading();
        });
      }).fail(function (XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        alert(arrLangMessage.result_error);
        removeLoading();
      });
    }
  });
  $("a").on('keydown', function (e) {
    return false;
  });
  $("#iframe").modaal({
    type: 'iframe',
    width: 750,
    height: 750,
    before_close: function (modal_wrapper) {
      isLogin();
    },
    after_close: function (modal_wrapper) {
      modalFlg = false;
    }
  });
  $("#iframe_srt").modaal({
    type: 'iframe',
    width: 750,
    height: 750,
    before_close: function (modal_wrapper) {
      isLogin();
    },
    after_close: function (modal_wrapper) {
      modalFlg = false;
    }
  });
});

function setData(jsondata) {
  settingData = jsondata;
  $("#start_id").val(jsondata.start_id);
  if(isRun){
    $("#active_id").val(jsondata.active_id);
  }
  $.each(jsondata["data"], function (index, value) {
    var show_pattern = 1;
    if (typeof value.show_pattern === "undefined") {
      show_pattern = 1;
    } else {
      show_pattern = value.show_pattern;
    }
    showPatternChange(value.id, show_pattern);
    $("tr:not([id^='" + jsondata.active_id + "-']) td[name='status_txt']").text("");
    if (Number(value.id) < 5) {
      $.each(value["layer"], function (index, layervalue) {
        if (typeof layervalue.desc !== "undefined") {
          $("#" + value.id + "-" + layervalue.id + " td[name='desc']").html("<span>" + layervalue.desc + "</span>");
        }
        if (show_pattern == 4) {
          $("#" + value.id + "-" + layervalue.id + " input[name='splitchange']").prop('checked', true);
        } else {
          $("#" + value.id + "-" + layervalue.id + " input[name='splitchange']").prop('checked', false);
        }
        if(isRun){
          if (jsondata["active_id"] == value.id) {
            $("#" + value.id + "-" + layervalue.id + " input[name='splitchange']").prop('disabled', true);
          }
        }
        if (layervalue.v_codec != "") {
          if (value.id == 1 && (layervalue.id == 0 || layervalue.id == 1)) {
            $("#" + value.id + "-" + layervalue.id + " td[name='delete']").html('<i class="fa-solid fa-xmark"></i>');
          } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='delete'] i").removeClass("visibility-hidden");
          }
          if (layervalue.v_codec == "none") {
            $("#" + value.id + "-" + layervalue.id + " td[name='vcodec']").html('<i class = "fa-regular fa-eye-slash" ></i>');
          } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='vcodec']").html(arrDecVCodec.value.filter(function (d) {
              return d.cd == layervalue.v_codec;
            })[0].label);
          }
          $("#" + value.id + "-" + layervalue.id + " td[name='recv_port']").html(layervalue.recv_port);
          if (layervalue.a_codec == "none") {
            $("#" + value.id + "-" + layervalue.id + " td[name='acodec']").html('<i class = "fa-regular fa-bell-slash"></i>');
          } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='acodec']").html(arrACodec.value.filter(function (d) {
              return d.cd == layervalue.a_codec;
            })[0].label);
          }
          $("#" + value.id + "-" + layervalue.id + " td[name='recv_port2']").html((Number(layervalue.recv_port) + 2));
          if (layervalue.ip_multi) {
            $("#" + value.id + "-" + layervalue.id + " td[name='recv_ip']").html(layervalue.recv_ip);
          } else {
            if (ip_auto_select == "static") {
              $("#" + value.id + "-" + layervalue.id + " td[name='recv_ip']").html(my_ip);
            } else {
              $("#" + value.id + "-" + layervalue.id + " td[name='recv_ip']").html(arrLangCommon.auto);
            }
          }

          if (layervalue.function === "") {
            $("#" + value.id + "-" + layervalue.id + " td[name='function']").html(arrLangCommon.no_setting);
          } else if (arrDecFunction.value.find((d) => d.cd == layervalue.function) != undefined) {
            $("#" + value.id + "-" + layervalue.id + " td[name='function']").html("<span>" + arrDecFunction.value.find((d) => d.cd == layervalue.function).label + "</span>");
          } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='function']").html("");
          }
        } else {
          if (value.id == 1 && (layervalue.id == 0 || layervalue.id == 1)) { } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='delete'] i").addClass("visibility-hidden");
            $("#" + value.id + "-" + layervalue.id + " td[name='status_txt']").text("");
          }
        }
      });
    } else {
      $.each(value["layer"], function (index, layervalue) {
        if (typeof layervalue.desc !== "undefined") {
          $("#" + value.id + "-" + layervalue.id + " td[name='desc']").html("<span>" + layervalue.desc + "</span>");
        }
        if (show_pattern == 4) {
          $("#" + value.id + "-" + layervalue.id + " input[name='splitchange']").prop('checked', true);
        } else {
          $("#" + value.id + "-" + layervalue.id + " input[name='splitchange']").prop('checked', false);
        }
        if(isRun){
          if (jsondata["active_id"] == value.id) {
            $("#" + value.id + "-" + layervalue.id + " input[name='splitchange']").prop('disabled', true);
          }
        }
        if (layervalue.v_codec != "") {
          if (value.id == 21 && (layervalue.id == 0 || layervalue.id == 1)) {
            $("#" + value.id + "-" + layervalue.id + " td[name='delete']").html('<i class="fa-solid fa-xmark"></i>');
          } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='delete'] i").removeClass("visibility-hidden");
          }
          if (layervalue.v_codec == "none") {
            $("#" + value.id + "-" + layervalue.id + " td[name='vcodec']").html('<i class = "fa-regular fa-eye-slash" ></i>');
          } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='vcodec']").html(arrDecVCodec.value.filter(function (d) {
              return d.cd == layervalue.v_codec;
            })[0].label);
          }
          if (layervalue.a_codec == "none") {
            $("#" + value.id + "-" + layervalue.id + " td[name='acodec']").html('<i class = "fa-regular fa-bell-slash"></i>');
          } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='acodec']").html(arrACodec.value.filter(function (d) {
              return d.cd == layervalue.a_codec;
            })[0].label);
          }

          if (layervalue.cnct_mode == "caller") {
            $("#" + value.id + "-" + layervalue.id + " td[name='cncturi']").html("<span>" + layervalue.ip + " : " + layervalue.port + "</span>");
          } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='cncturi']").html(":" + layervalue.port);
          }
        } else {
          if (value.id == 21 && (layervalue.id == 0 || layervalue.id == 1)) { } else {
            $("#" + value.id + "-" + layervalue.id + " td[name='delete'] i").addClass("visibility-hidden");
          }
          $("#" + value.id + "-" + layervalue.id + " td[name='status_txt']").text("");
        }
      });
    }
  });
}
function showPatternChange(id, show_pattern) {
  if (show_pattern == "1") {
    $("#" + id + "-0" + " input[name='splitchange']").prop('checked', false);
    $("#" + id + "-0").show('normal');
    $("#" + id + "-1").hide();
    $("#" + id + "-2").hide();
    $("#" + id + "-3").hide();
    $("#" + id + "-4").hide();
  } else {
    $("#" + id + "-1" + " input[name='splitchange']").prop('checked', true);
    $("#" + id + "-0").hide();
    $("#" + id + "-1").show('normal');
    $("#" + id + "-2").show('normal');
    $("#" + id + "-3").show('normal');
    $("#" + id + "-4").show('normal');
  }
}
function goDelete(id, layer) {
  if (id == 1 && (layer == 0 || layer == 1)) return;
  if (id == 21 && (layer == 0 || layer == 1)) return;
  if (id == settingData.start_id || (isRun && id == settingData.active_id)) {
    alert(arrLangMessage.ng_id_delete);
    return false;
  }
  if (!confirm(arrLangMessage.delete)) {
    return false;
  } else {
    dispLoading("");
    ajaxCheckStatus(id).done(function (result) {
      if (result) {
        isRun = true;
        alert(arrLangMessage.dec_ope_error);
        removeLoading();
        return false;
      } else {
        isRun = false;
      }
      $.ajax({
        type: "POST",
        url: root + "/function/ajaxEncDec.php",
        data: {
          "id": id,
          "layer": layer,
          "type": "delete",
        }
      }).done(function (data) {
        if (data.result) {
          var slicenum = 5;
          $("#" + id + "-" + layer).children("td").slice(slicenum).text("");
          $("#" + id + "-" + layer + " td[name='delete'] i").addClass("visibility-hidden");
          $("#" + id + "-" + layer + " input[name='switchchange']").prop('disabled', true);
          var targetObject = settingData.data.find(function (item) {
            return item.id == id;
          });
          if (targetObject) {
            var index = settingData.data.indexOf(targetObject);
            settingData.data[index].layer[layer].v_codec = "";
          }
        }
        if(settingData.active_id == id){
          settingData.active_id = 0;
          getStatus();
        }
        alert(data.msg);
        removeLoading();
      }).fail(function (XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        alert(error);
        removeLoading();
      });
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
    });
  }
}

function goSetting(id, layer) {
  if (modalFlg) return;
  modalFlg = true;
  dispLoading("");
  ajaxCheckStatus(id).done(function (result) {
    if (result) {
      isRun_settingid = true;
    } else {
      isRun_settingid = false;
    }
    selectid = String(id);
    selectlayer = layer;
    if (selectid < 10) {
      $("#iframe").click();
    } else {
      $("#iframe_srt").click();
    }
  }).fail(function (XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
  }).always(() => {
    removeLoading();
  });
}

function getStatus() {
  return $.Deferred(function () {
    var self = this;
    $.ajax({
      type: "POST",
      url: ajaxGetStatusUrl,
      datatype: "json"
    }).done(function (arrStatus) {
      statusData = arrStatus;
      settingData.active_id = arrStatus.active_id;
      isRun = arrStatus.isRun;
      $("#active_id").val(settingData.active_id);
      $("tr").removeClass();
      $("td[name='status_txt']").text("");
      $("input[name='splitchange']").prop("disabled", false);
      $("button[name^=selectView]").prop("disabled",true);
      $("#switch").prop("disabled",true);
      if (isRun) { //encording
        $("#" + settingData.active_id + "-0" + " input[name='splitchange']").prop('disabled', true);
        $("#" + settingData.active_id + "-1" + " input[name='splitchange']").prop('disabled', true);
        if(settingData.active_id > 20){
          $("button[name=selectView_srt]").prop("disabled",false);
        }else{
          $("button[name=selectView_p2p]").prop("disabled",false);
          $("#switch").prop("disabled",false);
        }
        $('.box').each(function(index) {
          let viewData = settingData.data.find(item => item.id === settingData.active_id).layer.find(layer => layer.id === (index+1));
          if (viewData && viewData.v_codec != "") {
            $(this).addClass("boxbtn");
            $(this).html($(this).data("val"));
          }else{
            $(this).html("");
          }
        });
      } else { //stop
        $("input[name='switchchange']").prop('disabled', true);
      }
      changeActiveBtn();
      if (arrStatus.active_id == 0) {
        self.resolve();
        return;
      }
      var status_arr = arrStatus["active_status"];
      if(settingData.active_view > 0){
        if (status_arr[0] == "RN") {
          $("#" + arrStatus.active_id + "-" + (settingData.active_view)).addClass("active_tr");
        } else if (status_arr[0].indexOf("E") >= 0 || status_arr[0] == "DI") {
          $("#" + arrStatus.active_id + "-" + (settingData.active_view)).addClass("active_error_tr");
        }
      }else{
        for (var i = 0; i < arrStatus.active_sp; i++) {
          if (status_arr[i] == "EC") {
            status_arr[i] == "EC_Dec";
          }
          if(arrStatus["active_sp"] == 1){
            $("#" + arrStatus.active_id + "-0" + " td[name='status_txt']").html("<span>" + arrLangStatus[status_arr[i]] + "</span>");
            if (status_arr[i] == "RN") {
              $("#" + arrStatus.active_id + "-0").addClass("active_tr");
            } else if (status_arr[i].indexOf("E") >= 0 || status_arr[i] == "DI") {
              $("#" + arrStatus.active_id + "-0").addClass("active_error_tr");
            }
          }else{
            $("#" + arrStatus.active_id + "-" + (i + 1) + " td[name='status_txt']").html("<span>" + arrLangStatus[status_arr[i]] + "</span>");
            if (status_arr[i] == "RN") {
              $("#" + arrStatus.active_id + "-" + (i + 1)).addClass("active_tr");
            } else if (status_arr[i].indexOf("E") >= 0 || status_arr[i] == "DI") {
              $("#" + arrStatus.active_id + "-" + (i + 1)).addClass("active_error_tr");
            }
          }
        }
      }
      
      //////two-way-audio status//////
      let viewid = 0;
      if ($("#" + arrStatus.active_id + "-0").css("display") === "none") {
        viewid = 1;
      }
      if (arrStatus["active_id"] > 0 && arrStatus["active_id"] <= 4) {
        if (arrStatus["twoway"] != "RN" && arrStatus["twoway"] != "IS") {
          let twowaymsg = arrLangStatus[arrStatus.twoway]
          if (arrStatus["twoway"] == "EC") {
            twowaymsg = arrLangStatus[arrStatus.twoway + "_Dec"];
          } else {
            twowaymsg = arrLangStatus[arrStatus.twoway + "2"];
          }
          $("#" + arrStatus["active_id"] + "-" + viewid).addClass("active_error_tr");
          $("#" + arrStatus["active_id"] + "-" + viewid + " td[name='status_txt']").html("<div class='desc_'></div><span>" + $("#" + arrStatus["active_id"] + "-" + viewid + " td[name='status_txt']").text() + " (" + arrLangCommon["two_way_audio"] + ":" + twowaymsg + ")" + "</span>");
        }
      }
      ////////////////////////////////
      if (typeof settingData !== "undefined") {
        for (var i = 0; i < 5; i++) {
          if ($("#" + arrStatus["active_id"] + "-" + i + " td[name='vcodec']").text() == "" && $("#" + arrStatus["active_id"] + "-" + i + " td[name='vcodec']").children().length == 0) {
            $("#" + arrStatus["active_id"] + "-" + i + " td[name='status_txt']").text("");
            $("#" + arrStatus["active_id"] + "-" + i).removeClass();
          }
        }
      }
      self.resolve();
    }).fail(function (jqXHR, textStatus, error) {
      self.resolve();
    });
  });
}
function viewDialog(text) {
  $("#msg_dialog div").html(text);
  var left = ($(parent.window).width() - $(this.window).width()) / 2;
  var dialog = $("#msg_dialog").dialog({
    position: {
      my: "center-" + left + "px top",
      at: "center top",
      of: window
    },
    autoOpen: false,
    draggable: false,
    dialogClass: 'dialogWithDropShadow',
    modal: true,
    width: 450,
    heigh: 130,
    title: "",
    buttons: [{
      text: "OK",
      class: "wkBtnOk",
      click: function () {
        $(this).dialog("close");
      }
    }
    ],
    open: function () {
      $('[aria-describedby="msg_dialog"]').find(".ui-dialog-titlebar").css("display", "none");
      $('[aria-describedby="msg_dialog"]').find(".ui-dialog-buttonpane.ui-widget-content").css("border", "none");
      $('[aria-describedby="msg_dialog"]').find(".ui-dialog-content.ui-widget-content").css({ "font-size": "12px", "padding": "20px 15px 15px 15px" });
    }
  });
  $(dialog).dialog("open");
}
$(document).on("click", "div.boxbtn", function () {
  var view = Number(this.innerText);
  if(view < 1 || view > 4){
    return false;
  }
  dispLoading("");
  $.ajax({
    type: "POST",
    url: root + "/function/ajaxEncDec.php",
    data: {
      "id": settingData.active_id,
      "view":view,
      "type": "selectView",
      "loginkeep":"true"
    }
  }).done(function (data) {
    $(".switch_settingBtn_c").prop("disabled",true);
    alert(data.msg);
    if(data.errnum >= 0){
      $(".selectView_4rtn").prop("disabled", false);
      $("div.box").removeClass("selectedOK");
      $("div.box").removeClass("selectedNG");
      settingData.active_view = view;
      if(data.result){
        $("div.boxbtn[data-val='"+view+"']").addClass("selectedOK");
      }else{
        $("div.boxbtn[data-val='"+view+"']").addClass("selectedNG");
      }
      getStatus();
    }
  }).fail(function (XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
    alert(error);
  }).always(function(){
    removeLoading();
  });
});

function screenReturn(){
  dispLoading("");
  var id = settingData.active_id;
  var type= "active";
  $.ajax({
    type: "POST",
    url: root + "/function/ajaxEncDec.php",
    data: {
      "id": id,
      "type": type,
      "loginkeep":true
    }
  }).done(function (data) {
    $("div.box").removeClass("selectedOK");
    $("div.box").removeClass("selectedNG");
    $(".selectView_4rtn").prop("disabled", true);
    $(".switch_settingBtn_c").prop("disabled",false);
    if(data.result){
      alert(arrLangMessage.return4screen);
    }else{
      viewDialog(data.msg);
      focusOnButton();
    }
    settingData.active_view = 0;
    getStatus();
  }).fail(function (XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
    alert(arrLangMessage.result_error);
  }).always(function(){
    removeLoading();
  });
}