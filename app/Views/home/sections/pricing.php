        <!-- \\ Begin Pricing Section \\ -->
        <div class="Pricing_sec" id="pricing">
            <div class="Center">
                <h2><?= esc(lang('Site.pricing')) ?></h2>
                <p><?= esc(lang('Site.pricingIntro')) ?><br><?= esc(lang('Site.pricingBody')) ?></p>
                <div class="Line"></div>
                <!-- \\ Begin Pricing Side \\ -->
                <div class="Pricingside">
                    <?php if ($forfaits === []): ?>
                        <p><?= esc(lang('Site.noPlans')) ?></p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($forfaits as $forfait) : ?>
                                <li>
                                    <div class="Basic">
                                        <h5><?= esc($forfait['nom']) ?></h5>
                                    </div>
                                    <div class="Dollar">
                                        <h2><?= $forfait['prix'] === null ? '—' : esc(lang('Site.priceFormat', [(float) $forfait['prix']])) ?></h2>
                                    </div>
                                    <?php foreach ($forfait['caracteristiques'] as $index => [$texte, $detail]) : ?>
                                        <div class="Band<?= $index === count($forfait['caracteristiques']) - 1 ? ' last' : '' ?>">
                                            <p><?= esc($texte) ?><?php if ($detail !== ''): ?><span><?= esc($detail) ?></span><?php endif ?></p>
                                        </div>
                                    <?php endforeach ?>
                                    <form class="Order" method="post" action="<?= esc(base_url('panier/ajouter')) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="forfait_id" value="<?= esc($forfait['id']) ?>">
                                        <button type="submit" aria-label="<?= esc(lang('Site.orderPlan', [$forfait['nom']])) ?>"><?= esc(lang('Site.order')) ?></button>
                                    </form>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    <?php endif ?>
                    <a class="CartLink" href="<?= esc(base_url('panier')) ?>"><?= esc(lang('Site.viewCart')) ?></a>
                </div>
                <!-- // End Pricing Side // -->
            </div>
        </div>
        <!-- // End Pricing Section // -->
