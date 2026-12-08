        <!-- \\ Begin Header \\ -->
        <header>
            <div class="Center">
                <div class="site-logo">
                	<h1><a href="<?= esc($homeUrl ?? '#') ?>">No<span>vem</span>ber</a></h1>
                </div>
               <div id="mobile_sec">
               <button class="mobile" type="button" aria-label="<?= esc(lang('Site.menu')) ?>" aria-expanded="false" aria-controls="site-navigation">
                   <i class="fa fa-bars" aria-hidden="true"></i><i class="fa fa-times" aria-hidden="true"></i>
               </button>
                <div class="menumobile" id="site-navigation">
                    <!-- \\ Begin Navigation \\ -->
                    <nav class="Navigation">
                        <ul>
                            <li<?= isset($homeUrl) ? '' : ' class="active"' ?>>
                                <a href="<?= esc(($homeUrl ?? '') . '#home') ?>"><?= esc(lang('Site.home')) ?></a>
                                <span class="menu-item-bg"></span>
                            </li>
                            <li>
                                <a href="<?= esc(($homeUrl ?? '') . '#about') ?>"><?= esc(lang('Site.about')) ?></a>
                                <span class="menu-item-bg"></span>
                            </li>
                            <li<?= ($activeSection ?? '') === 'services' ? ' class="active"' : '' ?>>
                                <a href="<?= esc(($homeUrl ?? '') . '#services') ?>"><?= esc(lang('Site.services')) ?></a>
                                <span class="menu-item-bg"></span>
                            </li>
                            <li<?= ($activeSection ?? '') === 'pricing' ? ' class="active"' : '' ?>>
                                <a href="<?= esc(($homeUrl ?? '') . '#pricing') ?>"><?= esc(lang('Site.pricing')) ?></a>
                                <span class="menu-item-bg"></span>
                            </li>
                            <li>
                                <a href="<?= esc(($homeUrl ?? '') . '#contact') ?>"><?= esc(lang('Site.contact')) ?></a>
                                <span class="menu-item-bg"></span>
                            </li>
                            <li class="AccountNav">
                                <a href="<?= esc(base_url('panier')) ?>"><?= esc(lang('Site.cart')) ?></a>
                                <span class="menu-item-bg"></span>
                            </li>
                            <li class="AccountNav">
                                <?php if (session()->has('utilisateur_id')): ?>
                                    <form method="post" action="<?= esc(base_url('deconnexion')) ?>">
                                        <?= csrf_field() ?>
                                        <button class="AccountLogout" type="submit"><?= esc(lang('Site.signOut')) ?></button>
                                    </form>
                                <?php else: ?>
                                    <a href="<?= esc(base_url('connexion')) ?>"><?= esc(lang('Site.signIn')) ?></a>
                                <?php endif ?>
                                <span class="menu-item-bg"></span>
                            </li>
                        </ul>
                    </nav>
                    <!-- // End Navigation // -->
				</div>
				</div>
                <div class="clear"></div>
            </div>
        </header>
        <!-- // End Header // -->
