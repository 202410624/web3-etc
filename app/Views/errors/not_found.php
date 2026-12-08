<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<main class="Services_sec ServiceDetail">
    <div class="Center">
        <h1>404 · <?= esc(lang('Site.notFound')) ?></h1>
        <p><?= esc(lang('Site.notFoundMessage')) ?></p>
        <a href="<?= esc($homeUrl) ?>"><?= esc(lang('Site.backToHome')) ?></a>
    </div>
</main>
<?= $this->include('partials/footer') ?>
<?= $this->endSection() ?>
