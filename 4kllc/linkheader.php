<title>
  <?php
  if (file_exists($typefilename) && file_get_contents($typefilename) == 1) {
    echo "LLC-4000 [ " . $obj["mode"] . " ]";
  } else {
    echo "LLC-4000 [ " . $obj["mode"] . " : prot ]";
  }; ?>
</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="robots" content="noindex, nofollow">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="llc-4000 Setting Pages">
<link rel="icon" href="<?php echo $root; ?>/image/favicon.ico" />
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/api/css/bootstrap/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/api/css/bootstrap/bootstrap4-toggle.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/api/css/modaal.css">
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/api/css/fontawesome/css/all.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/css/style.css?ver=<?php echo filemtime($webdirectrypath . '/css/style.css') . $obj["version"]; ?>">
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/api/css/jquery-ui.css">
<script type='text/javascript' src="<?php echo $root; ?>/api/js/jquery-3.2.1.min.js"></script>
<script type='text/javascript' src="<?php echo $root; ?>/api/js/jquery.validate.min.js"></script>
<script type='text/javascript' src="<?php echo $root; ?>/api/js/bootstrap/bootstrap.min.js"></script>
<script type='text/javascript' src="<?php echo $root; ?>/api/js/bootstrap/bootstrap4-toggle.min.js"></script>
<script type='text/javascript' src="<?php echo $root; ?>/api/js/jquery-ui-1.12.1.min.js"></script>
<script type='text/javascript' src="<?php echo $root; ?>/js/function.js?ver=<?php echo filemtime($webdirectrypath . '/js/function.js') . $obj["version"]; ?>"></script>
