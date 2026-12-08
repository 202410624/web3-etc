<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<main class="Services_sec ServiceDetail AccountPage">
    <div class="Center">
        <h1><?= esc(lang('Site.yourCart')) ?></h1>
        <?php if ($error = session()->getFlashdata('error')): ?>
            <p role="alert"><?= esc(lang($error)) ?></p>
        <?php elseif ($success = session()->getFlashdata('success')): ?>
            <p role="status"><?= esc(lang($success)) ?></p>
        <?php endif ?>

        <?php if ($lignes === []): ?>
            <p><?= esc(lang('Site.emptyCart')) ?></p>
        <?php else: ?>
            <table class="CartTable">
                <thead>
                    <tr><th scope="col"><?= esc(lang('Site.plan')) ?></th><th scope="col"><?= esc(lang('Site.price')) ?></th><th scope="col"><?= esc(lang('Site.qty')) ?></th><th scope="col"><?= esc(lang('Site.subtotal')) ?></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($lignes as $ligne) : ?>
                        <tr>
                            <th scope="row"><?= esc($ligne['nom']) ?></th>
                            <td><?= esc(lang('Site.priceFormat', [$ligne['prix'] / 100])) ?></td>
                            <td><?= $ligne['quantite'] ?></td>
                            <td><?= esc(lang('Site.priceFormat', [$ligne['sousTotal'] / 100])) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
                <tfoot>
                    <tr><th scope="row" colspan="3"><?= esc(lang('Site.total')) ?></th><td><?= esc(lang('Site.priceFormat', [$total / 100])) ?></td></tr>
                </tfoot>
            </table>
        <?php endif ?>
        .

        <div class="CartActions">
            <a class="CartPurchase" href="<?= esc($homeUrl . '#pricing') ?>"><?= esc(lang('Site.backToPricing')) ?></a>
            <a class="CartPurchase" id="cart-purchase" href="https://youtu.be/dQw4w9WgXcQ?list=RDdQw4w9WgXcQ&amp;t=2"><?= esc(lang('Site.buyNow')) ?></a>
        </div>
        <dialog class="CartVideo" id="cart-video" aria-label="<?= esc(lang('Site.cartVideo')) ?>">
            <form method="dialog">
                <button type="submit"><?= esc(lang('Site.closeVideo')) ?></button>
            </form>
            <iframe title="<?= esc(lang('Site.cartVideo')) ?>"
                    data-src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&amp;playsinline=1&amp;start=2"
                    allow="autoplay; encrypted-media; picture-in-picture; fullscreen"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </dialog>
    </div>
</main>
<?= $this->include('partials/footer') ?>
<?= $this->endSection() ?>
