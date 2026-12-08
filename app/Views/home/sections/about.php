            <!-- \\ Begin About Section \\ -->
            <div class="About_sec" id="about">
                <div class="Center">
                    <h2><?= esc(lang('Site.aboutTitle')) ?></h2>
                    <p><?= esc(lang('Site.aboutIntro')) ?></p>
                    <div class="Line"></div>
                    <!-- \\ Begin Tab side \\ -->
                    <div class="Tabside">
                        <ul>
                            <li><a href="javascript:;" class="tabLink activeLink" id="cont-1"><?= esc(lang('Site.missionTab')) ?></a></li>
                            <li><a href="javascript:;" class="tabLink" id="cont-2"><?= esc(lang('Site.visionTab')) ?></a></li>
                            <li><a href="javascript:;" class="tabLink" id="cont-3"><?= esc(lang('Site.sponsorsTab')) ?></a></li>
                        </ul>
                      <div class="clear"></div>
                        <div class="tabcontent" id="cont-1-1">
                            <div class="TabImage">
                                <div class="img1">
                                    <figure><img src="<?= esc(base_url('img/about-img2.jpg')) ?>" alt=""></figure>
                                </div>
                                <div class="img2">
                                    <figure><img src="<?= esc(base_url('img/about-img1.jpg')) ?>" alt=""></figure>
                                </div>
                            </div>
                            <div class="Description">
                                <h3><?= esc(lang('Site.missionTitle')) ?><span><?= esc(lang('Site.missionSubtitle')) ?></span></h3>
                                <p><?= esc(lang('Site.missionIntro')) ?></p>
                                <p><?= esc(lang('Site.missionBody')) ?></p>
                            </div>
                        </div>
                        <div class="tabcontent hide" id="cont-2-1">
                            <div class="TabImage">
                                <div class="img1">
                                    <figure><img src="<?= esc(base_url('img/about-img2.jpg')) ?>" alt=""></figure>
                                </div>
                                <div class="img2">
                                    <figure><img src="<?= esc(base_url('img/about-img1.jpg')) ?>" alt=""></figure>
                                </div>
                            </div>
                            <div class="Description">
                                <h3><?= esc(lang('Site.visionTitle')) ?><span><?= esc(lang('Site.visionSubtitle')) ?></span></h3>
                                <p><?= esc(lang('Site.visionIntro')) ?></p>
                                <p><?= esc(lang('Site.visionBody')) ?></p>
                            </div>
                        </div>
                        <div class="tabcontent hide" id="cont-3-1">
                            <div class="TabImage">
                                <div class="img1">
                                    <figure><img src="<?= esc(base_url('img/about-img2.jpg')) ?>" alt=""></figure>
                                </div>
                                <div class="img2">
                                    <figure><img src="<?= esc(base_url('img/about-img1.jpg')) ?>" alt=""></figure>
                                </div>
                            </div>
                            <div class="Description">
                                <h3><?= esc(lang('Site.partnersTitle')) ?><span><?= esc(lang('Site.partnersSubtitle')) ?></span></h3>
                                <p><?= esc(lang('Site.partnersIntro')) ?></p>
                                <p><?= esc(lang('Site.partnersBody')) ?></p>
                            </div>
                        </div>
	                    <div class="clear"></div>
                    </div>
                    <!-- // End Tab Side // -->
                </div>
            </div>
            <!-- // End About Section // -->
