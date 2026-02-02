<!doctype html>
<html lang="ru">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
        <meta http-equiv="content-language" content="ru" />
        <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1" />
				<?php wp_head(); ?>
    </head>
    <body>
        <header class="header">
            <div class="wrapper header__container">
                <div class="header__logo-face"><?php the_custom_logo(); ?></div>
                <div class="header__content">
                    <div class="header__top-row">
											
                        <a href="<?php echo esc_url(home_url('/')) ?>" class="header__logo-text">
													<?php
													$image_object = get_field("header_name_image", "option");
													if( !empty($image_object) ): ?>
															<img src="<?php echo esc_url($image_object['url']); ?>" alt="<?php echo esc_attr($image_object['alt']); ?>" />
													<?php endif; ?>

												</a>
                        <div class="header__partners desktop-only">
														<!-- TODO: Add links to a tag by type "Link" -->
                            <a href="#" class="partner-link">
															<?php $image_object = get_field("header_partner_1", "option");
																if( !empty($image_object) ): ?>
																<img src="<?php echo esc_url($image_object['url']); ?>" alt="<?php echo esc_attr($image_object['alt']); ?>" class="placeholder-svg"/>
															<?php endif; ?></a>
															<a href="#" class="partner-link">
																<?php $image_object = get_field("header_partner_2", "option");
																if( !empty($image_object) ): ?>
																<img src="<?php echo esc_url($image_object['url']); ?>" alt="<?php echo esc_attr($image_object['alt']); ?>" class="placeholder-svg"/>
															<?php endif; ?></a>
                        </div>
                        <button class="header__burger" aria-label="Открыть меню">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="36"
                                height="36"
                                viewBox="0 0 36 36"
                                fill="none"
                            >
                                <path
                                    d="M4.5 7.5H31.5M4.5 18H31.5M4.5 28.5H31.5"
                                    stroke="#801539"
                                    stroke-width="2.25"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </button>
                    </div>
                    <?php 
											wp_nav_menu([
													'menu'            => 'Main', // Название меню в админке
													'container'       => 'nav',  // Тег обертки
													'container_class' => 'header__nav desktop-only', // Классы обертки <nav>
													'menu_class'      => 'nav-list', // Класс для <ul>
													'echo'            => true,
													'depth'           => 1, // Если у тебя нет выпадающих списков
													'walker'          => new Reshetov_BEM_Walker(), // Подключаем наш класс
													'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>', // Чистый UL без лишнего ID
											]); 
										?>
                </div>
            </div>
            <div class="mobile-menu">
                <div class="mobile-menu__header">
                    <div class="mobile-menu__logo-group">
											<?php $logo = get_field('header_mobile_logo_1');
											if (!empty($logo)): ?>
											<img src="<?php echo esc_url($logo["url"]) ?>" />
											<?php endif ?>
										</div>
                    <button class="mobile-menu__close" aria-label="Закрыть меню">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M22.1236 1.125L1.125 22.125M22.1263 22.125L1.12626 1.125"
                                stroke="#801539"
                                stroke-width="2.25"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </button>
                </div>
                <div class="mobile-menu__body">
                    <?php 
											wp_nav_menu([
													'menu'            => 'Main', // Используем ТО ЖЕ САМОЕ меню
													'container'       => 'nav',  // Обертка <nav>
													'container_class' => 'mobile-menu__nav', // Класс обертки
													'menu_class'      => 'mobile-nav-list',    // Класс для <ul>
													'echo'            => true,
													'depth'           => 1, // Мобильное меню обычно плоское
													'walker'          => new Reshetov_Mobile_Walker(), // Подключаем наш мобильный волкер
													'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>', 
											]); 
											?>
                </div>
                <div class="mobile-menu__footer">
                    <div class="header__partners header__partners--mobile">
                        <?php $image_object = get_field("header_partner_1", "option");
																if( !empty($image_object) ): ?>
																<img src="<?php echo esc_url($image_object['url']); ?>" alt="<?php echo esc_attr($image_object['alt']); ?>" class="placeholder-svg"/>
															<?php endif; ?> <?php $image_object = get_field("header_partner_2", "option");
																if( !empty($image_object) ): ?>
																<img src="<?php echo esc_url($image_object['url']); ?>" alt="<?php echo esc_attr($image_object['alt']); ?>" class="placeholder-svg"/>
															<?php endif; ?>
                    </div>
                </div>
            </div>
        </header>