<?php require_once __DIR__ . '/app.php'; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8"> 
        <title><?php echo isset($page_title) ? h($page_title) . ' | InsideLink' : 'InsideLink | Workplace Network'; ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#11241d">
        <link href="<?php echo h(asset_url('css/bootstrap.min.css')); ?>" rel="stylesheet">
		<link href="<?php echo h(asset_url('css/my_style.css')); ?>" type="text/css" rel="stylesheet">
	</head>
