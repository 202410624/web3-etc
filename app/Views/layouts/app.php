<!DOCTYPE html>
<html lang="<?= esc(service('request')->getLocale()) ?>">

<head>
    <meta charset="utf-8" />

    <!-- Title Tag -->
    <title><?= esc($pageTitle ?? 'November Digital Agency') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- <<Attched Stylesheets>> -->
    <link rel="stylesheet" href="<?= esc(base_url('css/theme.css')) ?>" type="text/css" />
    <link rel="stylesheet" href="<?= esc(base_url('css/media.css')) ?>" type="text/css" />
    <link rel="stylesheet" href="<?= esc(base_url('css/font-awesome.min.css')) ?>" type="text/css" />
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,600italic,400italic,800,700' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Oswald:400,700,300' rel='stylesheet' type='text/css'>

</head>
<body>

<!-- \\ Begin Holder \\ -->
<div class="DesignHolder">
	<!-- \\ Begin Frame \\ -->
	<div class="LayoutFrame">
        <?= $this->include('partials/header') ?>
        <?= $this->include('partials/language') ?>
        <?= $this->renderSection('content') ?>
	</div>
	<!-- // End Layout Frame // -->
</div>
<!-- // End Design Holder // -->
<div id="loader-wrapper">
<div id="loader"></div>

    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>

</div>

<!-- <<Attched Javascripts>> -->
<script type="text/javascript" src="<?= esc(base_url('js/jquery-1.11.0.min.js')) ?>"></script>
<script type="text/javascript" src="<?= esc(base_url('js/jquery.sudoSlider.min.js')) ?>"></script>
<script type="text/javascript" src="<?= esc(base_url('js/global.js')) ?>"></script>
<script type="text/javascript" src="<?= esc(base_url('js/modernizr.js')) ?>"></script>

</body>
</html>
