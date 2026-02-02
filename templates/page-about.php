<?php
/*
Template Name: About Page
*/
get_header();
?>

<?php
 $background = get_field('about_background');
 $bg_id = $background["ID"] ?? $background["id"] ?? null;
 $bg_url = wp_get_attachment_image_url($bg_id, "large");
?>

<section class="page-hero" style="--page-hero-bg: url('<?php echo esc_url($bg_url)?>')">
    <div class="wrapper">
        <div class="page-hero__content">
            <h1 class="page-hero__title"><?php the_field('hero_title'); ?></h1>
            <div class="page-hero__divider"></div>
            <p class="page-hero__dates"><?php the_field('hero_dates'); ?></p>
        </div>
        <div></div>
    </div>
</section>

<section class="section poet-about">
    <div class="wrapper">
        <div class="poet-about__inner">
            <div class="poet-about__image">
                <?php 
                // Тут php нужен только чтобы достать картинку по ID
                echo wp_get_attachment_image(get_field('about_image'), 'full', false, ['alt' => 'Алексей Решетов']); 
                ?>
            </div>
            <div class="poet-about__content">
                <h2 class="poet-about__title"><?php the_field('about_title'); ?></h2>
                <div class="poet-about__text">
                    <?php the_field('about_text'); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if(have_rows('poems_list')): ?>
<section class="section poems">
    <div class="wrapper">
        <h2 class="poems__title"><?php the_field('poems_title'); ?></h2>
        <div class="poems__grid">
            
            <?php while(have_rows('poems_list')): the_row(); ?>
                <div class="poems__item">
                    <div class="poems__text">
                        <?php the_sub_field('poem_content'); ?>
                    </div>
                    <span class="poems__dots">...</span>
                </div>
            <?php endwhile; ?>

        </div>
    </div>
</section>
<?php endif; ?>

<?php
get_footer();
?>