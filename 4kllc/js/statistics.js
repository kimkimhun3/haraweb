function clearStatistics(){
  if (!confirm(arrLangMessage.statistics_clear)) {
    return false;
  }
  dispLoading("");
  $.ajax({
    type: "POST",
    url: root + "/function/ajaxStatistics.php",
    data:{type:"clear"},
    datatype: "json"
  }).done(function(response) {
    if(response.result){
      $('td[class]').text('');
    }else{
      alert(response.msg);
    }
  }).fail(function (XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
    alert(error);
  }).always(() => {
    if ($("#loading").length > 0) {
      removeLoading();
    }
  });
}
function getStatistics() {
    return $.Deferred(function() {
      var self = this;
      if (parent.$("#loading").length == 0) {
        dispLoading("");
      }
      $.ajax({
        type: "POST",
        url: root + "/function/ajaxStatistics.php",
        datatype: "json"
      }).done(function(statistics) {
        if (typeof statistics.msg != 'undefined') {
          alert(statistics.msg);
        }
        if(statistics.result && statistics.data.length == 0){
          return false;
        }
        if ((typeof statistics.data.enc !== 'undefined' && statistics.data.enc.length > 0) || (typeof statistics.data.dec !== 'undefined' && statistics.data.dec.length > 0)) {
          var containsP2PEnc = false;
          var containsP2PDec = false;
          // enc配列に "p2p_enc" が存在するか確認
          if(typeof statistics.data.enc !== 'undefined' && statistics.data.enc.length > 0){
            containsP2PEnc = statistics.data.enc.some(function(obj) {
              return obj.type === "p2p_enc";
            });
          }
          // dec配列に "p2p_dec" が存在するか確認
          if(typeof statistics.data.dec !== 'undefined' && statistics.data.dec.length > 0){
            containsP2PDec = statistics.data.dec.some(function(obj) {
              return obj.type === "p2p_dec";
            });
          }
          
          if(containsP2PEnc || containsP2PDec){
            $("#clear").removeClass("is-hidden");
          }
          $.each(statistics.data,function(index,value){
            const type = index;
            $("#protocol-"+index).removeClass("is-hidden");
            $("#datakind-"+index).removeClass("is-hidden");
            $('#data-table-'+index+' tbody').children().remove();
            $('#data-table-'+index+' tbody').addClass("is-hidden");
            var tableBody = $('#data-table-'+index+' tbody');
            let layer = 0;
            let isView = false;
            $.each(value, function(detailindex, detailvalue) {
              var newRow = $('<tr>');
              if (detailindex == 0) {
                newRow.append($('<td name="kind" style="vertical-align:top;" rowspan="' + value.length + '">').text(detailvalue["kind"]));
              }
              if (typeof detailvalue["img"] != "undefined") {
                isView = true;
                if (layer == 0 || layer != detailvalue["layer"]) {
                  newRow.append($('<td name="layer">').html(detailvalue["img"]));
                } else {
                  newRow.append($('<td name="layer">').html(""));
                }
                layer = detailvalue["layer"];
              }
              newRow.append($('<td>').text(detailvalue["datakind"]));
              if (detailindex == 0) {
                $('#data-table-'+type+' tbody th').addClass("is-hidden");
                $.each(detailvalue.data, function(index_key, value_key) {
                  $("#" + index_key+"-"+type).removeClass("is-hidden");
                })
              }
              $.each(detailvalue.data, function(index_data, value_data) {
                let classtxt = "";
                if ($.isNumeric(value_data) && parseFloat(value_data) > 0) {
                  if (index_data == "f") {
                    classtxt = " red";
                  } else if (index_data == "h" || index_data == "b") {
                    classtxt = " blue";
                  }
                  value_data = formatBytes(value_data);
                  //value_data = parseFloat(value_data).toLocaleString();
                }
                newRow.append($('<td class="'+index_data+'_' + index + classtxt + '">').text(value_data));
              });
              newRow.append($('</tr>'));
              tableBody.append(newRow); // 新しい行をテーブルに追加
            });
            if(isView){
              $("#view").removeClass("is-hidden");
            }
            var width = 0;
            $.each($("#data-table-"+type+" th:not(.is-hidden)"),function(index,value){
              width += parseInt(this.style.width, 10);
              if (index === $("#data-table-"+type+" th:not(.is-hidden)").length - 1){
                $(this).css("border-right","1px solid #2A2D8E");
              }
            });
            $("#data-table-"+type).width(width);
            $('#data-table-'+type+' tbody').removeClass("is-hidden");
          });
          $("td[name='layer']").each(function() {
            if ($(this).html().trim() !== "") {
              return;
            }
            var currentTd = $(this);
            var prevTd = currentTd.parent('tr').prev('tr').find("td[name='layer']");
            if (prevTd.length === 0) {
              return;
            }
            prevTd.attr('rowspan', 2);
            currentTd.remove();
          });
          let maxWidth = 0;
          $(".table-statistics").each(function() {
              let width = $(this).outerWidth();
              if (width > maxWidth) {
                  maxWidth = width;
              }
          });
          let actualChildWidth = maxWidth / 0.9;
          if($(".contents").outerWidth() < actualChildWidth){
            $(".contents").css("width", actualChildWidth);
          }
        }
      }).fail(function (XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        alert(error);
      }).always(() => {
        if ($("#loading").length > 0) {
          removeLoading();
        }
        self.resolve();
      });
    });
  }