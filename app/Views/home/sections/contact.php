        <!-- \\ Begin Contact Section \\ -->
        <div class="Contact_sec" id="contact">
            <div class="Contactside">
                <div class="Center">
                    <h2><?= esc(lang('Site.contactTitle')) ?></h2>
                    <p><?= esc(lang('Site.contactIntro')) ?><br><?= esc(lang('Site.contactBody')) ?></p>
                    <div class="Line"></div>
                </div>

            </div>

                <div class="Map">

                    <div id="GoogleMap"></div>

                </div>

                <!-- \\ Begin Get Section \\ -->
                <div class="Get_sec">
                    <div class="Mid">
                        <!-- \\ Begin Left Side \\ -->
                        <div class="Leftside">
                            <?php
                            $ancienneValeur = static function (string $champ): string {
                                $valeur = old($champ, '');

                                return is_string($valeur) ? $valeur : '';
                            };
                            ?>
                            <?php if ($confirmation = session()->getFlashdata('contact_success')): ?>
                                <p class="ContactFeedback" role="status"><?= esc(lang($confirmation)) ?></p>
                            <?php endif ?>
                            <?php if ($erreur = session()->getFlashdata('contact_error')): ?>
                                <p class="ContactFeedback" role="alert"><?= esc(lang($erreur)) ?></p>
                            <?php endif ?>
                            <?php if ($erreurs = validation_list_errors()): ?>
                                <div class="ContactFeedback" role="alert"><?= $erreurs ?></div>
                            <?php endif ?>
                            <form method="post" action="<?= esc(base_url('contact')) ?>">
                                <?= csrf_field() ?>
                                <fieldset>
                                    <p><input type="text" name="nom" value="<?= $ancienneValeur('nom') ?>" placeholder="<?= esc(lang('Site.name')) ?>" aria-label="<?= esc(lang('Site.name')) ?>" class="field" autocomplete="name" required minlength="2" maxlength="120"></p>
                                    <p><input type="email" name="courriel" value="<?= $ancienneValeur('courriel') ?>" placeholder="<?= esc(lang('Site.email')) ?>" aria-label="<?= esc(lang('Site.email')) ?>" class="field" autocomplete="email" required maxlength="254"></p>
                                    <p><input type="text" name="sujet" value="<?= $ancienneValeur('sujet') ?>" placeholder="<?= esc(lang('Site.subject')) ?>" aria-label="<?= esc(lang('Site.subject')) ?>" class="field" required minlength="3" maxlength="150"></p>
                                    <p><textarea name="message" cols="2" rows="2" placeholder="<?= esc(lang('Site.message')) ?>" aria-label="<?= esc(lang('Site.message')) ?>" required minlength="10" maxlength="500"><?= $ancienneValeur('message') ?></textarea></p>
                                    <p><input type="submit" value="<?= esc(lang('Site.send')) ?>" class="button"></p>
                                </fieldset>
                            </form>
                        </div>
                        <!-- // End Left Side // -->
                        <!-- \\ Begin Right Side \\ -->
                        <div class="Rightside">
                            <h3><?= esc(lang('Site.getInTouch')) ?></h3>
                                <address>
                                    1024 Digital Avenue, Suite 42,<br>San Francisco, California 94102.
                                </address>
                                <address class="Number">
                                    (+1) 415 555 0192, (+1) 415 555 0847
                                </address>
                                <address class="Email">
                                    <a href="mailto:hello@november.agency">hello@november.agency</a>
                                </address>
                                <div class="clear"></div>
                                <ul>
                                    <li><a href="<?= esc(base_url()) ?>" aria-label="<?= esc(lang('Site.home')) ?>"><img src="<?= esc(base_url('img/facebook-icn.png')) ?>" alt=""></a></li>
                                    <li><a href="<?= esc(base_url()) ?>" aria-label="<?= esc(lang('Site.home')) ?>"><img src="<?= esc(base_url('img/twitter-icn.png')) ?>" alt=""></a></li>
                                    <li><a href="<?= esc(base_url()) ?>" aria-label="<?= esc(lang('Site.home')) ?>"><img src="<?= esc(base_url('img/google-plus-icn.png')) ?>" alt=""></a></li>
                                </ul>
                        </div>
                        <!-- // End Right Side // -->
                    </div>
                     <?= $this->include('partials/footer') ?>
                </div>
                <!-- // End Get Section // -->

            </div>
            <!-- // End Contact Section // -->
