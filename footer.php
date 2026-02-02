<?php 
$bg = get_field('footer_background', 'option');
$bg_id = $bg["ID"]??$bg["id"]??null;
$bg_url = wp_get_attachment_image_url($bg_id, "large");
?>
<footer class="footer" style="--footer-bg: url('<?php echo esc_url($bg_url) ?>')">
            <div class="wrapper">
                <div class="footer__main">
                    <div class="footer__col footer__col--logo">
                        <a href="/" class="footer__logo-link">
													<?php $image = get_field("footer_logo", "option");
													if (!empty('footer_logo')) : ?>
														<img src="<?php echo esc_url($image["url"]) ?>" alt="<?php echo esc_attr($image["alt"]) ?>"/>
													<?php endif ?>
												</a>
                    </div>
                    <div class="footer__col footer__col--contacts">
                        <h3 class="footer__title"><?php the_field('footer_title_1', "option") ?></h3>
                        <div class="footer__block">
                            <h4 class="footer__subtitle"><?php the_field('footer_subtitle_1', "option") ?></h4>
                            <p class="footer__text"><?php the_field('address_1', "option") ?></p>
                            <a href="tel:<?php the_field('phone_1', "option") ?>" class="footer__link"><?php the_field('phone_1', "option") ?></a>
                            <a href="mailto:<?php the_field('email_1', "option") ?>" class="footer__link footer__link--email"
                                ><?php the_field('email_1', "option") ?></a
                            >
                        </div>
                        <div class="footer__block">
                            <h4 class="footer__subtitle"><?php the_field('footer_subtitle_2', "option") ?></h4>
                            <p class="footer__text"><?php the_field('address_2', "option") ?></p>
                            <a href="tel:<?php the_field('fphone_2', "option") ?>" class="footer__link"><?php the_field('phone_2', "option") ?></a>
                            <a href="mailto:<?php the_field('email_2', "option") ?>" class="footer__link footer__link--email"
                                ><?php the_field('email_2', "option") ?></a
                            >
                        </div>
                    </div>
                    <div class="footer__col footer__col--links">
                        <h3 class="footer__title"><?php the_field('footer_title_2', "option") ?></h3>
                        <?php 
												wp_nav_menu([
														'menu'            => 'Footer',       // Точное название меню в админке
														'container'       => false,          // Убираем обертку div/nav, оставляем только чистый ul
														'menu_class'      => 'footer__list', // Вешаем твой класс прямо на тег <ul>
														'echo'            => true,
														'depth'           => 1,              // Глубина 1 уровень (без выпадашек)
														'fallback_cb'     => '__return_empty_string', // Если меню удалят, ничего не выведется (чтобы не сломать верстку)
												]); 
												?>
                    </div>
                </div>
                <div class="footer__line"></div>
                <div class="footer__bottom">
                    <div class="footer__left-group">
                        <nav class="footer__nav">
													<?php 
													wp_nav_menu([
															'menu'            => 'Main', // Используем ТО ЖЕ САМОЕ меню, что и в шапке
															'container'       => false,  // Убираем контейнер, так как <nav> у нас уже есть в верстке
															'items_wrap'      => '%3$s', // ВАЖНО: Убираем обертку <ul>, оставляем только нутро
															'depth'           => 1,      // В футере вложенность нахрен не нужна
															'walker'          => new Reshetov_Footer_Walker(),
													]); 
													?>
											</nav>
                        <a href="<?php the_field('footer_vk', 'option') ?>" class="footer__vk"
                            ><svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="32"
                                height="32"
                                viewBox="0 0 32 32"
                                fill="none"
                            >
                                <mask
                                    id="mask0_2002_46442"
                                    style="mask-type: luminance"
                                    maskUnits="userSpaceOnUse"
                                    x="0"
                                    y="0"
                                    width="32"
                                    height="32"
                                >
                                    <path d="M32 0H0V32H32V0Z" fill="white" />
                                </mask>
                                <g mask="url(#mask0_2002_46442)">
                                    <path
                                        d="M0 15.36C0 8.11923 0 4.49885 2.24942 2.24942C4.49885 0 8.11923 0 15.36 0H16.64C23.8808 0 27.5012 0 29.7506 2.24942C32 4.49885 32 8.11923 32 15.36V16.64C32 23.8808 32 27.5012 29.7506 29.7506C27.5012 32 23.8808 32 16.64 32H15.36C8.11923 32 4.49885 32 2.24942 29.7506C0 27.5012 0 23.8808 0 16.64V15.36Z"
                                        fill="#801539"
                                    />
                                    <path
                                        d="M17.0231 23.0534C9.7298 23.0534 5.56983 18.0534 5.39648 9.7334H9.04983C9.16983 15.8401 11.8631 18.4267 13.9964 18.9601V9.7334H17.4365V15C19.5432 14.7734 21.7563 12.3734 22.503 9.7334H25.943C25.3697 12.9867 22.9697 15.3867 21.263 16.3734C22.9697 17.1734 25.7032 19.2667 26.7432 23.0534H22.9564C22.143 20.5201 20.1165 18.5601 17.4365 18.2934V23.0534H17.0231Z"
                                        fill="#FAF5E1"
                                    />
                                </g></svg></a>
                    </div>
                    <div class="footer__copyright"><?php the_field('footer_rights', "option") ?></div>
                </div>
            </div>
        </footer>

<?php wp_footer(); ?>

</body>
</html>
