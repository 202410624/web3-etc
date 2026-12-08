<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<main class="Services_sec ServiceDetail AccountPage">
    <div class="Center">
        <h1><?= esc(lang('Site.signIn')) ?></h1>
        <?php if ($error = session()->getFlashdata('error')): ?>
            <p role="alert"><?= esc(lang($error)) ?></p>
        <?php endif ?>
        <form class="AccountForm" method="post" action="<?= esc(base_url('connexion')) ?>">
            <?= csrf_field() ?>
            <label for="nom_utilisateur"><?= esc(lang('Site.username')) ?></label>
            <input id="nom_utilisateur" name="nom_utilisateur" autocomplete="username" maxlength="100" required>
            <label for="mot_de_passe"><?= esc(lang('Site.password')) ?></label>
            <input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" maxlength="255" required>
            <button type="submit"><?= esc(lang('Site.signIn')) ?></button>
        </form>
    </div>
</main>
<?= $this->include('partials/footer') ?>
<?= $this->endSection() ?>
