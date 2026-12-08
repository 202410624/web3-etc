        <!-- \\ Begin Services Section \\ -->
        <div class="Services_sec" id="services">
            <div class="Center">
                <h2><?= esc(lang('Site.servicesTitle')) ?></h2>
                <p><?= esc(lang('Site.servicesIntro')) ?><br><?= esc(lang('Site.servicesBody')) ?></p>
                <div class="Line"></div>
                <!-- \\ Begin Services Side  \\ -->
                <div class="Serviceside">
                    <ul>
                        <?php foreach ($services as $slug => $service) : ?>
                            <li class="<?= esc($service['class']) ?>">
                                <a href="<?= esc(base_url('services/' . $slug)) ?>"><h4><?= esc(lang('Site.' . $slug)) ?></h4></a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
                <!-- // End Services Side // -->
            </div>
        </div>
        <!-- // End Services Section // -->
