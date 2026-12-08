<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<main class="Services_sec ServiceDetail">
    <div class="Center">
        <img class="ServiceDetail-icon" src="<?= esc(base_url('img/' . $service['icon'])) ?>" alt="">
        <h1><?= esc(lang('Site.' . $slug)) ?></h1>
        <div class="Line"></div>
        <p><?= esc(lang('Site.' . $slug . 'Description')) ?></p>
        <a href="<?= esc($homeUrl . '#services') ?>"><?= esc(lang('Site.backToServices')) ?></a>
    </div>
</main>
<?= $this->include('partials/footer') ?>
<?= $this->endSection() ?>
