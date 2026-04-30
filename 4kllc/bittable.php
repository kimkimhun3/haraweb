<?php
include_once "./header.php";
?>
<script>
  $(function() {
    let search = location["search"];
    var data = bit_data;
    if (search.indexOf("fps") >= 0) {
      data = bit_data_fps;
      $("#title").text("<?php echo $arrLang["contents"]["common"]["table_title_fps"]; ?>");
    } else {
      $("#title").text("<?php echo $arrLang["contents"]["common"]["table_title"]; ?>");
    }
    var txt = "";
    $.each(data, function(index, value) {
      txt += "<tr>";
      $.each(value, function(data_index, data_value) {
        txt += "<td>";
        txt += data_value;
        txt += "</td>";
      });
      txt += "</tr>\n";
    });
    $("tbody").html(txt);
    console.log(txt);
  });
</script>
</head>

<body class="annexedtable">
  <div id="title"></div>
  <table style="width:800px;">
    <thead>
      <tr>
        <th style="width:150px;"><?php echo $arrLang["contents"]["common"]["resolution"]; ?>/Fps</th>
        <th>60</th>
        <th>50</th>
        <th>30</th>
        <th>25</th>
        <th>15</th>
        <th>10</th>
        <th>5</th>
        <th>3</th>
        <th>2</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</body>

</html>