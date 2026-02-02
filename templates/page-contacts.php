<?php
/*
Template Name: Contacts Page
*/
get_header();

// 1. Background Logic
$bg_image = get_field('contacts_background');
$bg_url = $bg_image ? esc_url($bg_image['url']) : '';
?>

<style>
    :root {
        --contacts-bg: url('<?php echo $bg_url; ?>');
    }
</style>

<section class="section faces contacts" style="background-image: var(--contacts-bg);">
    <div class="wrapper">
        <h2 class="faces__title"><?php the_field('intro_title'); ?></h2>
        <div class="faces__divider"></div>
        <p class="faces__text"><?php the_field('intro_text'); ?></p>
    </div>
</section>

<section class="section contacts">
    <div class="wrapper">
        
        <div class="contacts__top-card">
            <div class="contacts__top-info">
                <h2 class="contacts__title"><?php the_field('min_title'); ?></h2>
                <div class="contacts__list">
                    <div class="contacts__item">
                        <div class="contacts__icon-circle"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M21 10.8889C21 15.7981 15.375 22 12 22C8.625 22 3 15.7981 3 10.8889C3 5.97969 7.02944 2 12 2C16.9706 2 21 5.97969 21 10.8889Z" stroke="#801539" stroke-width="1.5"/><path d="M15 11C15 12.6569 13.6569 14 12 14C10.3431 14 9 12.6569 9 11C9 9.34315 10.3431 8 12 8C13.6569 8 15 9.34315 15 11Z" stroke="#801539" stroke-width="1.5"/></svg></div>
                        <div class="contacts__text-group">
                            <span class="contacts__label">АДРЕС</span> 
                            <span class="contacts__value"><?php the_field('address_1', 'options'); ?></span>
                        </div>
                    </div>
                    <div class="contacts__item">
                        <div class="contacts__icon-circle"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M21 19V17.3541C21 16.5363 20.5021 15.8008 19.7428 15.4971L17.7086 14.6835C16.7429 14.2971 15.6422 14.7156 15.177 15.646L15 16C15 16 12.5 15.5 10.5 13.5C8.5 11.5 8 9 8 9L8.35402 8.82299C9.28438 8.35781 9.70285 7.25714 9.31654 6.29136L8.50289 4.25722C8.19916 3.4979 7.46374 3 6.64593 3H5C3.89543 3 3 3.89543 3 5C3 13.8366 10.1634 21 19 21C20.1046 21 21 20.1046 21 19Z" stroke="#801539" stroke-width="1.5" stroke-linejoin="round"/></svg></div>
                        <div class="contacts__text-group">
                            <span class="contacts__label">ТЕЛЕФОН</span> 
                            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', get_field('phone_1', 'options')); ?>" class="contacts__value">
                                <?php the_field('phone_1', 'options'); ?>
                            </a>
                        </div>
                    </div>
                    <div class="contacts__item">
                        <div class="contacts__icon-circle"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M8 10H16M8 14H12M11 3H13C17.9706 3 22 7.02944 22 12C22 16.9706 17.9706 21 13 21H6C3.79086 21 2 19.2091 2 17V12C2 7.02944 6.02944 3 11 3Z" stroke="#801539" stroke-width="1.5" stroke-linecap="round"/></svg></div>
                        <div class="contacts__text-group">
                            <span class="contacts__label">ЭЛ. ПОЧТА</span> 
                            <a href="mailto:<?php the_field('email_1', 'options'); ?>" class="contacts__value contacts__value--underline">
                                <?php the_field('email_1', 'options'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
             <div class="contacts__map-wrapper"><iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Af21a109efa979c386e8e81c790c7c10fef01f2356e7f1478667f1a3027f13dfb&amp;source=constructor" frameborder="0"></iframe></div>
        </div>

        <div class="contacts__bottom-grid">
            
            <div class="contacts__card contacts__card--light">
                <h2 class="contacts__title contacts__title--library"><?php the_field('lib_title'); ?></h2>
                <div class="contacts__subtitle-box">
                    <div class="contacts__subtitle-line"></div>
                    <p class="contacts__subtitle"><?php the_field('lib_subtitle'); ?></p>
                </div>
                <div class="contacts__list">
                    <div class="contacts__text-group">
                        <span class="contacts__label">АДРЕС</span> 
                        <span class="contacts__value"><?php the_field('address_2', 'options'); ?></span>
                    </div>
                    <div class="contacts__text-group">
                        <span class="contacts__label">ТЕЛЕФОН/ФАКС</span> 
                        <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', get_field('phone_2', 'options')); ?>" class="contacts__value">
                            <?php the_field('phone_2', 'options'); ?>
                        </a>
                    </div>
                    <div class="contacts__text-group">
                        <span class="contacts__label">ЭЛ. ПОЧТА</span> 
                        <a href="mailto:<?php the_field('email_2', 'options'); ?>" class="contacts__value contacts__value--underline">
                            <?php the_field('email_2', 'options'); ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="contacts__card contacts__card--dark">
                <div class="contacts__vk-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none"><mask id="mask0_2002_18845" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="32" height="32"><path d="M32 0H0V32H32V0Z" fill="#E2C58A"/></mask><g mask="url(#mask0_2002_18845)"><path d="M0 15.36C0 8.11923 0 4.49885 2.24942 2.24942C4.49885 0 8.11923 0 15.36 0H16.64C23.8808 0 27.5012 0 29.7506 2.24942C32 4.49885 32 8.11923 32 15.36V16.64C32 23.8808 32 27.5012 29.7506 29.7506C27.5012 32 23.8808 32 16.64 32H15.36C8.11923 32 4.49885 32 2.24942 29.7506C0 27.5012 0 23.8808 0 16.64V15.36Z" fill="#801539"/><path d="M17.0251 23.0534C9.73175 23.0534 5.57178 18.0534 5.39844 9.7334H9.05178C9.17178 15.8401 11.8651 18.4267 13.9984 18.9601V9.7334H17.4385V15C19.5452 14.7734 21.7582 12.3734 22.5049 9.7334H25.945C25.3717 12.9867 22.9717 15.3867 21.265 16.3734C22.9717 17.1734 25.7051 19.2667 26.7451 23.0534H22.9583C22.145 20.5201 20.1185 18.5601 17.4385 18.2934V23.0534H17.0251Z" fill="#FAF5E1"/></g></svg>
                </div>
                <h2 class="contacts__vk-title"><?php the_field('vk_title'); ?></h2>
                <p class="contacts__vk-text"><?php the_field('vk_text'); ?></p>
                <a href="<?php echo esc_url(get_field('vk_link')); ?>" class="contacts__vk-btn" target="_blank"><?php the_field('vk_btn_text'); ?></a>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>