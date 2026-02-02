<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package reshetov
 */

get_header();
?>
    <div class="single-header">
        <div class="wrapper">
            <div class="single-header__content"><a href="#" class="single-header__back">← К СПИСКУ НОВОСТЕЙ</a>
                <h1 class="single-header__title"><?php the_title(); ?></h1>
            </div>
        </div>
    </div>
    <section class="section single-post-body">
        <div class="wrapper single-content-wrapper">
            <div class="single-content">
                <?php the_content() ?>
            </div>
            <div class="single-footer">
                <div class="single-footer__line"></div>
                <div class="single-footer__date"><?php echo get_the_date('j F Y'); ?></div>
            </div>
        </div>
    </section>

<?php
get_footer();
