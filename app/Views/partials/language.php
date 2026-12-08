<?php
$request = service('request');
$locale = $request->getLocale();
$page = base_url($request->getUri()->getRoutePath());
?>
<nav class="LanguagePicker" aria-label="<?= esc(lang('Site.language')) ?>">
    <?php foreach (['fr' => 'Français', 'en' => 'English'] as $code => $nom) : ?>
        <?php $query = http_build_query([...$request->getGet(), 'lang' => $code]) ?>
        <a href="<?= esc($page . '?' . $query) ?>" hreflang="<?= $code ?>" lang="<?= $code ?>" aria-label="<?= esc($nom) ?>"<?= $locale === $code ? ' aria-current="true"' : '' ?> data-language-link><?= strtoupper($code) ?></a>
    <?php endforeach ?>
</nav>
