<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
        <?= $this->include('home/sections/banner') ?>
        <div id="Container">
            <?= $this->include('home/sections/about') ?>
            <?= $this->include('home/sections/services') ?>
            <?= $this->include('home/sections/pricing') ?>
            <?= $this->include('home/sections/contact') ?>
        </div>
<?= $this->endSection() ?>
