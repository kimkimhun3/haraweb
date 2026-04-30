
const regex_fps = /^\d+\/\d+$/;
$(function () {
  let elms = document.querySelectorAll('form input[type=text].ttip,form input[type=password].ttip,textarea.desc');
  for (let i = 0; i < elms.length; i++) {
    elms[i].onfocus = function () {
      if(this.type == "textarea" && this.id == "desc"){
        if($(this).next("div").length === 0){
          var newDiv = $("<div class='tooltip4kllc'>").text(arrLang.tooltip.label);
          $(this).after(newDiv);
          $(this).addClass("ttip");
        }
      }
      let = tooltip = this.parentNode.querySelector('.tooltip4kllc');
      if (tooltip == null) {
        tooltip = $(this).parent().next(".tooltip4kllc")[0];
      }
      if (this.id == "a_bitrate_custom") {
        let minValue = 320;
        let maxValue = 0;
        $("#a_bitrate option").each(function () {
          var value = parseInt($(this).val());
          if (!isNaN(value)) {
            if (value < minValue) {
              minValue = value;
            }
            if (value > maxValue) {
              maxValue = value;
            }
          }
        });
        $(tooltip).html(minValue + "-" + maxValue);
      } else if (this.id == "v_bitrate_custom") {
        let minValue = 25000;
        let maxValue = 0;
        $("#v_bitrate option").each(function () {
          var value = parseInt($(this).val());
          if (!isNaN(value)) {
            if (value < minValue) {
              minValue = value;
            }
            if (value > maxValue) {
              maxValue = value;
            }
          }
        });
        minValue = 20;
        /*if(this.baseURI.indexOf("delivery-p2p") > 0){
          minValue = 20;
        }*/
        $(tooltip).html(minValue + "-" + maxValue);
      } else if (this.id == "resolution_w") {
        let minValue = 128;
        let maxValue = 0;
        $("#resolution option").each(function () {
          if (this.value.indexOf("x") >= 0) {
            value = parseInt(this.value.split("x")[0]);
            if (!isNaN(value)) {
              /*if (value < minValue) {
                minValue = value;
              }*/
              if (value > maxValue) {
                maxValue = value;
              }
            }
          }
        });
        $(tooltip).html(minValue + "-" + maxValue);
      } else if (this.id == "resolution_h") {
        let minValue = 2160;
        let maxValue = 0;
        $("#resolution option").each(function () {
          if (this.value.indexOf("x") >= 0) {
            value = parseInt(this.value.split("x")[1]);
            if (!isNaN(value)) {
              if (value < minValue) {
                minValue = value;
              }
              if (value > maxValue) {
                maxValue = value;
              }
            }
          }
        });
        $(tooltip).html(minValue + "-" + maxValue);
      } else if (this.id == "new_password" || this.id == "confirm_password" || this.id == "old_password") {
        tooltip = $(this).parent().parent().children(".tooltip4kllc")[0];
        var offsetvalue = $(this).offset();
        $(tooltip).css({ "left": "430px", "top": "-2px" })
      } else if (this.id == "ddns_password") {
        tooltip = $(this).parent().siblings(".tooltip4kllc")[0];
        var offsetvalue = $(this).offset();
        $(tooltip).css({ "left": "220px", "top": "-2px" })
      } else if(this.id == "delay_time_custom"){
        $(tooltip).html("100-10000 "+arrLangCommon.msecond);
      } else if(this.id == "storage_path"){
        $(tooltip).css({ "bottom": "0"});
        tooltip.style.setProperty("--tooltip-arrow-top", "auto");
        tooltip.style.setProperty("--tooltip-arrow-bottom", "3px");
      }
      var errorElement = this.parentNode.querySelector("div.error");
      if (errorElement) {
        $(tooltip).insertBefore($(errorElement));
      }
      tooltip.style.display = 'inline-block';
    };
    elms[i].onblur = function () {
      let = tooltip = this.parentNode.querySelector('.tooltip4kllc');
      if (this.id == "new_password" || this.id == "confirm_password" || this.id == "old_password") {
        tooltip = $(this).parent().parent().children(".tooltip4kllc")[0];
      } else if (this.id == "ddns_password") {
        tooltip = $(this).parent().siblings(".tooltip4kllc")[0];
      }
      tooltip.style.display = 'none';
    }
  }
  $('.desc').mouseout(function(){
    $('.desc_tooltip').text("");
    $('.desc_tooltip').hide();
  });
  $('.desc').mouseover(function(){
    var tdwidth = $(this).width();
    if($(this).children("span").length == 0){
      return;
    }
    var spanwidth = $(this).children("span").width();
    $(".desc_tooltip").width(spanwidth*0.9);
    if(tdwidth > spanwidth){
      return false;
    }
    $(".desc_tooltip").text($(this).children("span").text());
    var labelwidth = $(".desc_tooltip").width();
    var newTop = $(this).offset().top + 25;
    var newLeft = $(this).offset().left;
    if($(this).attr("name")== "status_txt" || $(this).attr("name")== "cncturi" || $(this).attr("name")== "ip"){   
      if(tdwidth < labelwidth){
        newLeft = newLeft -(labelwidth-tdwidth);
      }else{
        newLeft = newLeft + (tdwidth-labelwidth);
      }
    }else{
      newLeft+=20;
    }
    $(".desc_tooltip").css({'top': newTop,'left':newLeft,'z-index':1}).show();
  });
  $('#removal').on('click', function () {
    if (typeof settingData !== "undefined") {//streamin delivery page
      if (settingData.active_id > 0 && settingData.active_id <= 4) {
        if (isRun) {
          var active_data = $.grep(settingData.data, function (e) { return e.id == settingData.active_id; })
          if (switchtype == "enc") {//Enc
            if (active_data[0].storage_file != "off") {
              alert(arrLangMessage.enc_ope_error);
              return false;
            }
          }else{
            if(active_data[0].show_pattern == 1 && active_data[0].layer[0].storage_file != "off"){
              alert(arrLangMessage.dec_ope_error);
              return false;
            }
          }
        }
      }
    } else {//restart page
      if(storage){
        alert(arrLangMessage[mode+"_ope_error"]);
        return false;
      }
    }
    
    if (confirm(arrLangMessage["remove"])) {
      dispLoading("");
      $.ajax({
        type: "POST",
        url: removalUrl,
        data: { removal: "removal" }
      }).done(function (data) {
        if (data == "OK") {
          alert(arrLangMessage["remove_done"]);
        } else {
          alert(data);
        }
      }).fail(function (XMLHttpRequest, textStatus, error) {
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

  $(".tooltip1").mouseover(function(){
    var desc = $(this).find(".description1");
    var byte = getByteCount($(desc).text().trim());
    var addval = 4.3;
    if(parent.parent.$("#language").val() == "en"){
      addval = 5.3;
    }
    var mybyte = byte *addval;
    $(desc).width(mybyte);
    if(mybyte > 550){
      $(desc).css("white-space","pre-wrap");
      $(desc).css("white-space","normal");
    }
    var width = $(desc).width();
    var height = $(desc).height();
    if(height == 36 && width < 550){//2 Line
      $(desc).width(width+30);
    }
  })
  $(document).on("change", "#language", function () {
    if($("#rightContent").contents().find("#selectView_dialog").is(":visible")){
      return false;
    }
    $(this.form).submit();
  });

  $(document).on('click', 'ul[name=menu] li', function () {
    if($("#rightContent").contents().find("#selectView_dialog").is(":visible")){
      return false;
    }
    var mine = this.children[0];
    var myli = mine.parentElement;
    var id = this.parentElement.id;
    $("li.selected").removeClass("selected");
    dispLoading("");
    $(myli).addClass("selected");
    if(mine.id == "delivery"){
      //mine.id = "test";
    }
    $("iframe[name='content']").attr("src", "." + root + "/" + id + "/" + mine.id + ".php");
  });
  
  $(".btn,li,.loginck").not(".inline_close").not(".login").click(function (e) {
    loginKeep(this);
  });
  $(".loginck").change(function (e) {
    loginKeep(this);
  });

  $(document).on("change", "#v_codec", function () {
    var str = $(this).val();
    //const wrap_a_codec_none = $('#a_codec option[value="none"]').parent().attr("class");
    if (str === "none") {
      changeDoWrap($('select#a_codec option[value="none"]'));
       /*20241127 span wrap使用不可のため変更
      if (wrap_a_codec_none !== "wrap") {
        $('select#a_codec option[value="none"]').wrap("<span class='wrap'>");
      }*/
      $("#a_codec").attr('selected', 'selected').change();
      $("select#resolution").addClass("is-readonly");
      $("select#v_bitrate").addClass("is-readonly");
      $("input#v_bitrate_custom").addClass("is-readonly");
      autocomcsschange($("#v_bitrate_custom"), 1);
      autocomcsschange($("#resolution_w"), 1);
      autocomcsschange($("#resolution_h"), 1);
      $("select#v_framerate").addClass("is-readonly");
      $("select#coding_mode").addClass("is-readonly");
    } else {
      changeDoUnWrap($('select#a_codec option[value="none"]'));
      /*20241127 span wrap使用不可のため変更
      if (wrap_a_codec_none == "wrap") {
        var select = $('select#a_codec').val();
        $('select#a_codec option[value="none"]').unwrap();
        $('select#a_codec').val(select);
      }*/
      $("select#resolution").removeClass("is-readonly");
      $("select#v_bitrate").removeClass("is-readonly");
      $("input#v_bitrate_custom").removeClass("is-readonly");
      $("select#v_framerate").removeClass("is-readonly");
      if(!isOneUner()){
        $("select#coding_mode").removeClass("is-readonly");
      }
      
      autocomcsschange($("#v_bitrate_custom"), 0);
      autocomcsschange($("#resolution_w"), 0);
      autocomcsschange($("#resolution_h"), 0);
    }
  });

  $(document).on("change", "#v_bitrate", function () {
    if ($("#v_bitrate").val() == "custom") {
      $("#vbit_custom").removeClass("is-hidden");
    } else {
      $("#vbit_custom").addClass("is-hidden");
      $("#v_bitrate_custom").val("");
      $("#v_bitrate_custom-error").remove();
    }
  });

  $(document).on("change", "#a_bitrate", function () {
    if ($("#a_bitrate").val() == "custom") {
      $("#abit_custom").removeClass("is-hidden");
    } else {
      if (!$("#abit_custom").hasClass("is-hidden")) {
        $("#abit_custom").addClass("is-hidden");
      }
      $("#a_bitrate_custom").val("");
      $("#a_bitrate_custom-error").remove();
    }
  });

  $(document).on("change", "#resolution", function () {
    if ($("#resolution").val() == "custom") {
      $("#reso_custom").removeClass("is-hidden");
    } else {
      $("#reso_custom").addClass("is-hidden");
      $("#resolution_h").val("");
      $("#resolution_w").val("");
      $("#resolution_w-error").remove();
      $("#resolution_h-error").remove();
    }
  });

  $(document).on("change", "#aes_select", function () {
    if (this.value != "none") {
      $("div.aes_select").removeClass("is-hidden");
      if (this.value == "aes128") {
        $("#passinfo").text(arrLangValidation.aes128);
      } else if (this.value == "aes256") {
        $("#passinfo").text(arrLangValidation.aes256);
      }
      if ($("#password").val() != "") {
        $("#password").valid();
      }
    } else {
      $("div.aes_select").addClass("is-hidden");
      if ($("#password-error").length > 0) {
        $("#password").valid();
        $("#password-error").remove();
      }
      $("#passinfo").text("");
    }
  });

  $(document).on("change", "#cnct_mode", function () {
    if (this.value == "caller") {
      $("div.caller").removeClass("is-hidden");
      /*$("input[id='ip']").removeClass("is-readonly");
      autocomcsschange($("input[id='ip']"),0);
      if($("input[id='ip']").val() != ""){
        $("input[id='ip']").valid();
      }*/
    } else {
      $("div.caller").addClass("is-hidden");
      /*
        $("input[id='ip']").addClass("is-readonly");
        autocomcsschange($("input[id='ip']"),1);
        if($("#ip-error").length > 0){
          $("input[id='ip']").valid();
        }*/
    }
  });

  $('.inline_close').click(function () {
    var com = $(this);
    window.parent.modalclose(com.data("iframe"));
  });

  $('#detailBtn_go').on('click', function () {
    if (!$("#basic").valid()) {
      return;
    }
    $(this).hide();
    $('#detailBtn_back').show();
    $("#detailArea").show();
    windowHeightChange();
    parent.$("div.modaal-iframe").scrollTop($('#detailBtn_back').position().top + 120);
  });
  $('#detailBtn_back').on('click', function () {
    $(this).hide();
    $('#detailBtn_go').show();
    $("#detailArea").hide();
    $(window).scrollTop($('#detailArea').position().top);
    windowHeightChange();
  });

  $('.toggle-pass').on('click', function () {
    $(this).toggleClass('fa-eye fa-eye-slash');
    var input;
    if ($(this).parents('form').attr("id") == "user") {
      input = $(this).prev('input');
    } else {
      input = $(this).prevAll("[id$='password']");
    }
    if (input.attr('type') == 'text') {
      input.attr('type', 'password');
    } else {
      input.attr('type', 'text');
    }
  });
  //ラベル入力時の改行禁止
  // ラベル入力時の改行禁止（desc がある場合のみ）
  const descElement = document.getElementById("desc");
  if (descElement) {
      descElement.addEventListener("keydown", function(event) {
          if (event.key === "Enter") {
              event.preventDefault(); // 改行を防ぐ
          }
      });
  }
});
function focusOnButton() {
  $(".wkBtnOk.ui-button.ui-corner-all.ui-widget").focus();
}
function countBytes(str) {
  var count = 0;
  for (var i = 0; i < str.length; i++) {
      var charCode = str.charCodeAt(i);
      if (charCode <= 0x7F) {
          count += 1;
      } else if (charCode <= 0x7FF) {
          count += 2;
      } else if (charCode <= 0xFFFF) {
          count += 2;
      } else {
          count += 4;
      }
  }
  return count;
}
function getByteCount(str) {
  // 文字列をUTF-8エンコードしてバイト数を取得
  return new TextEncoder().encode(str).length;
}

async function start() {
  parent.dispLoading("");
  await sleep(100000);
  top.location.href = "/login";
  parent.removeLoading();
}

function sleep(msec) {
  return new Promise(function (resolve) {
    setTimeout(function () { resolve() }, msec);
  })
}

function Show_Progress_Text_update(plusnum, progress) {
  num = percent + plusnum;
  if (num <= 100) {
    $('#pv2').html(num + '%');
    $('#prog2').val(num);
  }
  percent = num;
  if (percent >= 100) {
    clearInterval(progress);
    $('#pv2').html('100%');
    $('#prog2').val(100);
    /*
    setTimeout(function(){
        alert(arrLangMessage.update_done);
        $('#upload').prop("disabled", false);
    },1000);*/
  }
}

function Show_Progress_Text(com, num) {
  if (num < 0) {
    $('#pv' + com).html(0 + '%');
    $('#prog' + com).val(0);
    eval("percent" + com + "=0");
    return;
  }
  eval("num = percent" + com + "+num");
  if (num <= 100) {
    $('#pv' + com).html(num + '%');
    $('#prog' + com).val(num);
  }
  var mypercent;
  if (com == "") {
    percent = num;
    mypercent = percent;
  } else {
    percent_jitter = num;
    mypercent = percent_jitter;
  }
  if (mypercent >= 100) {
    clearInterval(eval("progress" + com));
    $('#pv' + com).html('100%');
    $('#prog' + com).val(100);
    setTimeout(function () {
      $('#measurebtn' + com).prop("disabled", false);
    }, 1000);
    eval("percent" + com + "=0");
  }
}

function getData(category, id) {
  $.ajax({
    type: "POST",
    async: false,
    url: getjsonUrl,
    data: {
      "id": id,
      "category": category
    },
    dataType: "json"
  }).done(function (data) {
    settingData = data;
    setData(data);
  }).fail(function (XMLHttpRequest, textStatus, error) {
    console.log(error);
    removeLoading();
  });
}

function ajaxCheckStatus(id) {
  return $.ajax({
    type: "POST",
    url: ajaxCheckStatusUrl,
    data: { id: id }
  })
}
//言語切り替え
async function setLang() {
  var mypage = window.location.href.split('/').pop().substring(0, (window.location.href.split('/').pop()).indexOf('.'));
  var arrCommon = arrLang.contents.common;
  var arrOther = arrLang.contents[mypage];
  if (arrOther == "delivery") {
    return;
  }
  $('.replace').each(function (index, element) {
    var myname = $(this).attr("name");
    var result = arrCommon[myname];
    if (typeof result === 'undefined') {
      result = arrOther[myname];
      if (typeof result === 'undefined') {
        if (mypage.indexOf('-') > 0) {
          var myparentpage = mypage.substring(0, mypage.indexOf('-'));
          var parent = arrLang.contents[myparentpage];
          result = parent[myname];
        }
      }
    }
    if (typeof result != 'undefined') {
      $(element).text(result);
    }
  });
}
/* ------------------------------
Loading イメージ表示関数
引数： msg 画面に表示する文言
------------------------------ */
function dispLoading(msg) {
  // 引数なし（メッセージなし）を許容
  if (msg == "undefined") {
    msg = "";
  }
  // 画面表示メッセージ
  var dispMsg = "<div class='loadingMsg'>" + msg + "<\/div>";
  // ローディング画像が表示されていない場合のみ出力
  if ($("#loading").length == 0) {
    $("body").append("<div id='loading'>" + dispMsg + "<\/div>");
  }
}

/* ------------------------------
Loading イメージ削除関数
------------------------------ */
function removeLoading() {
  $("#loading").remove();
}

//input type="number" maxlength指定用
function sliceMaxLength(elem, maxLength) {
  elem.value = elem.value.slice(0, maxLength);
}
//modal window close
function modalclose(com) {
  if (com == "p2p") {
    $('#iframe').modaal('close');
  } else if (com == "rtsp") {
    $('#iframe_rtsp').modaal('close');
  } else if (com == "srt") {
    $('#iframe_srt').modaal('close');
  } else if (com == "webrtc") {
    $('#iframe_webrtc').modaal('close');
  }
}

function numberMaxMinCheck(value, min, max) {
  if ($.isNumeric(value) === false || Number(value) < min || Number(value) > max) {
    return false;
  }
  return true;
}

function WriteHtml(path) {
  var url = "https://" + document.domain + path;
  var data = "読み込み失敗！";
  var http = new XMLHttpRequest();
  http.open("GET", url, false);
  http.onreadystatechange = function () {
    data = http.responseText;
  }
  http.send(null);
  document.write(data);
}

function getParam(name, url) {
  if (!url) url = window.location.href;
  name = name.replace(/[\[\]]/g, "\\$&");
  var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
    results = regex.exec(url);
  if (!results) return null;
  if (!results[2]) return '';
  return decodeURIComponent(results[2].replace(/\+/g, " "));
}

function btnabled(bool, com) {
  $(com).prop("disabled", bool);
}

function getTime() {
  var dd = new Date();
  var YYYY = dd.getFullYear();
  var MM = dd.getMonth() + 1;
  var DD = dd.getDate();
  var h = dd.getHours();
  var m = dd.getMinutes();
  var s = dd.getSeconds();
  return YYYY + "/" + MM + "/" + DD + "," + h + ":" + m + ":" + s;
}

function isLogin() {
  var com = $(this);
  $.ajax({
    type: "POST",
    url: ajaxIsLoginUrl,
    async: false
    /*data:{"key":sessionStorage.getItem('4kllc')}*/
  }).done(function (data) {
    if (data == "false") {
      top.location.href = loginurl;
      $(com).off();
      $(com).preventDefault();
      $(com).stopPropagation();
      $(com).stopImmediatePropagation();
      return false;
    }
  }).fail(function (XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = loginurl;
      return false;
    }
  });
  return true;
}

//Logout
function logout() {
  $.ajax({
    type: "POST",
    url: ajaxLogoutUrl,
    /*data:{"key":sessionStorage.getItem('4kllc')}*/
  }).done(function (data) {
    /*sessionStorage.removeItem('4kllc');*/
    top.location.href = loginurl;
  }).fail(function (XMLHttpRequest, textStatus, error) {
  });
}

/*to check if Enc or Dec is Active
return true=active, false=not active
*/
function checkDevCtl() {
  return $.Deferred(function () {
    var self = this;
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: {
        type: "check"
      }
    }).done(function (data) {
      if (!data[0]) {
        isHdmiCutFlg = true;
        $("#detection").text(data[2]);
      }
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      console.log(error);
    }).always(() => {
      self.resolve();
    });
  });
}

//half-width digit
const onlyNumber = val => {
  return val.replace(/[０-９]/g, s => String.fromCharCode(s.charCodeAt(0) - 65248)).replace(/\D/g, '');
}
//half-width alphanumeric
const onlyAlphaNumber = value => {
  if (value.match(/[０-９Ａ-Ｚａ-ｚ]/)) {
    return value.replace(/[０-９Ａ-Ｚａ-ｚ]/g, function (s) { 
      return String.fromCharCode(s.charCodeAt(0) - 65248) });
  } else if (value.match(/[^0-9a-zA-Z]/)) {
    return value.replace(/[^0-9a-zA-Z]/, "");
  } else {
    return value;
  }
}
//single-byte numeric hyphen
const onlyNumberHyphen = val => {
  return val.replace(/[^\d-]/g, '');
}
//half-width alphanumeric symbol
const onlyAlphaNumberSymbol = val => {
  return val.replace(/[^\w-]/g, '');
}

function viewWindow(type) {
  var url = "";
  var title = "";
  var width = 920;
  var height = 600;
  if (type == "coding") {
    url = parent.codingurl;
    title = "coding";
    width = 1100;
    height = 800;
  } else if (type == "sync") {
    url = parent.syncurl;
    title = "synchronization";
    width = 1100;
    height = 700;
  } else {
    return false;
  }
  var top = (screen.availHeight - height) / 2;
  var left = (screen.availWidth - width) / 2;
  window.open(url, title, "'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, width=" + width + ', height=' + height + ', top=' + top + ",left=" + left + "'");
}

$('.close_icon').click(function () {
  $('#signup_modal').fadeOut();
  return false;
});

function viewUsbMsg(flg) {
  if (flg) {
    $("#no_usb").remove();
  } else {
    if ($("#no_usb").length == 0) {
      $("#device_usb").append("<label id='no_usb' style='color:red;margin-left:10px;'>" + arrLangCommon["no_device"] + "</label>");
    }
  }
}

function autocomcsschange(com, type) {
  //type 0:white 1:dark
  if (type == 0) {
    if (typeof $(com).css(["-webkit-box-shadow"]) !== "undefined" && typeof $(com).css(["-webkit-box-shadow"])["-webkit-box-shadow"] !== "undefined") {
      $(com).css("-webkit-box-shadow", "0 0 0 1000px #fff inset");
    }

  } else {
    if (typeof $(com).css(["-webkit-box-shadow"]) !== "undefined" && typeof $(com).css(["-webkit-box-shadow"])["-webkit-box-shadow"] !== "undefined") {
      $(com).css("-webkit-box-shadow", "0 0 0 1000px #999 inset");
    }
  }
}
function changeDoWrap(com) {
  /*if ($(com).parent().attr("class") !== "wrap") {
    $(com).wrap('<span class="wrap"></span>');
  }*/
  //$(com).attr("hidden",true);
  $(com).css("display", "none");
  if ($(com).is(":selected")) {
    // 非表示にする前に選択を解除
    $(com).prop("selected", false);
    // 表示されている中で最初の <option> を選択状態にする
    $(com).closest("select").find("option:not([style*='display: none'])").first().prop("selected", true);
  }
}
function changeDoUnWrap(com) {
  /*if ($(com).parent().attr("class") == "wrap") {
    $(com).unwrap();
  }*/
  $(com).css("display", "block");
}
function ChangeTab(com) {
  var id = com.id;
  var ch = 0;
  $(".tab-pane.active").removeClass("active");
  $("li.active").removeClass("active");
  //$("#" + id + "_con").addClass("active");  
  $("#" + id).addClass("active");
  $(".tab-content").hide();
  $("#" + id + "_html").show();
}

function windowHeightChange() {
  var body_height = $("body").height();
  var window_height = $("#basicArea").children("div.setting_area").height();
  var height = body_height - window_height;
  if (height > 150) {
    $($(parent.iframe.parentNode).find(".modaal-container")).height(body_height);
  }
}

function ipdomainInput(inputElement) {
  inputElement.value = inputElement.value.replace(/[^a-zA-Z0-9.-]+/g, '');
}
function ipInput(inputElement) {
  inputElement.value = inputElement.value.replace(/[^0-9.]+/g, '');
}
function toHalfWidth(value) {
  return value.replace(/[Ａ-Ｚａ-ｚ０-９]/g, function(s) {
    return String.fromCharCode(s.charCodeAt(0) - 65248);
  });
}

function loginKeep(com,keepFlg = false){
  var iframeDoc = $('#rightContent').contents();
  var isDialogVisible = iframeDoc.find('#selectView_dialog').is(':visible');
  if(isDialogVisible){
    return false;
  }
  $.ajax({
    type: "POST",
    url: ajaxIsLoginUrl,
    async: true,
    data:{"keep":keepFlg}
  }).done(function (data) {
    if (data == "false") {
      top.location.href = loginurl;
      $(com).off();
      return false;
    }
  }).fail(function (XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = loginurl;
      return false;
    }
    console.log(error);
  });
}

function isDialogOpen(dialogId) {
  // ダイアログ要素を選択
  var dialogElement = $("#" + dialogId);
  // ダイアログが開いているかどうかを確認
  var isOpen = dialogElement.dialog("isOpen");
  return isOpen;
}
function setNullResoFps(data){
  var v_reso_options = $("#resolution option").map(function() {
    return $(this).val();
  }).get();
  if (data.resolution != "" && v_reso_options.indexOf(data.resolution) === -1) {
    if($("#resolution-error").length > 0){
      $("#resolution-error").remove();
    }
    $("#resolution").after('<div id="resolution-error" class="error">' + arrLang.info_message.invalid_value+":"+data.resolution + '</div>');
  }
  if($("#resolution").val()=="custom"){
    $("#resolution_w").valid();
    $("#resolution_h").valid();
  }
  var v_frame_options = $("#v_framerate option").map(function() {
    return $(this).val();
  }).get();
  if (data.v_framerate != "" && v_frame_options.indexOf(data.v_framerate) === -1) {
    if($("#v_framerate-error").length > 0){
      $("#v_framerate-error").remove();
    }
    $("#v_framerate").after('<div id="v_framerate-error" class="error">' + arrLang.info_message.invalid_value+":"+data.v_framerate + '</div>');
  }
}
function changeActiveBtn(){
  if(isRun){
    //$("#active").css("background","green");
    $("#stop").css("background","");
    $("#stop").prop("disabled",false);
  }else{
    //$("#active").css("background","");
    $("#stop").prop("disabled",true);
    $("#active_id option:first").prop("selected", true);
  }
}

function viewDialog2(text, is_need_cancel = false, isUpdate = false, isDone = false, isRestart = false) {
  var dialogButtons = [{
    text: "OK",
    class: "wkBtnOk",
    click: function() {
      loginKeep($("#upload"));
      dispLoading("");
      if (isUpdate) {
        $("#rightContent")[0].contentWindow.goUpdate();
      }
      $(this).dialog("close");
    },
  }];
  if (is_need_cancel) {
    dialogButtons.push({
      text: langData.contents.common.cancel,
      class: "wkBtnNg",
      click: function() {
        $("#rightContent")[0].contentWindow.ngDefualt();
        $(this).dialog("close");
      },
    });
  }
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
    buttons: dialogButtons,
    open: function() {
      removeLoading();
      focusOnButton();
      $("#msg_dialog").css("min-height", "32px");
      $('[aria-describedby="msg_dialog"]').find(".ui-dialog-titlebar").css("display", "none");
      $('[aria-describedby="msg_dialog"]').find(".ui-dialog-buttonpane.ui-widget-content").css("border", "none");
      $('[aria-describedby="msg_dialog"]').find(".ui-dialog-content.ui-widget-content").css({
        "font-size": "12px",
        "padding": "20px 15px 15px 15px"
      });
    },
    close: function() {}
  });
  $("#msg_dialog div").html(text);
  $(dialog).dialog("open");
}
function goRestart() {
  start();
  $.ajax({
    type: "POST",
    url: restartUrl,
    data: {
      restart: "restart"
    }
  });
}
function noOpeParent(flg=true){
  parent.$('div.menu').toggleClass('no-hover');
  parent.$("#language").prop("disabled",flg);
}
function formatBytes(value) {
  // 文字列を数値に変換
  const num = parseFloat(value);
  // 数値として変換できない、または小数点を含む場合、そのまま返す
  if (isNaN(num) || value.includes('.')) {
      return value;
  }
  // 数値をカンマ区切りで返す
  if (num >= 1e12) {
      return (num / 1e12).toFixed(2) + ' T';
  } else if (num >= 1e9) {
      return (num / 1e9).toFixed(2) + ' B';
  } else if (num >= 1e6) {
      return (num / 1e6).toFixed(2) + ' M';
  } else {
      // 3桁ごとにカンマ区切りにして返す
      return num.toLocaleString();
  }
}
function isOneUner(){
  var fps_selected = $("#v_framerate").val();
  if(regex_fps.test(fps_selected)){
    return true;
  }
  return false;
}