<?php
/*
Template Name: Award Page
*/
get_header();
?>

<?php
$award_id = get_field('prime_background');
$nonin_id = get_field('bookpage_background');
$relus_id = get_field('bookpage_background_red');

$award_url = $award_id ? wp_get_attachment_image_url($award_id["ID"], 'large') : '';
$nonin_url = $nonin_id ? wp_get_attachment_image_url($nonin_id["ID"], 'full') : '';
$relus_url = $relus_id ? wp_get_attachment_image_url($relus_id["ID"], 'full') : '';

?>

<style>
    :root {
        --award-bg: url('<?php echo esc_url($award_url); ?>');
        --nonin-bg: url('<?php echo esc_url($nonin_url); ?>');
        --relus-bg: url('<?php echo esc_url($relus_url); ?>');
    }
</style>

<section class="section about-award">
    <div class="wrapper">
        <div class="about-award__content">
            <div class="about-award__col">
                <div class="about-award__tag"><?php the_field('award_tag'); ?></div>
                <h2 class="about-award__title"><?php the_field('award_title'); ?></h2>
                <div class="about-award__divider"></div>
            </div>
            <div class="about-award__col">
                <div class="about-award__text-block">
                    <p class="about-award__text about-award__text--bold">
                        <?php echo strip_tags(get_field('award_text_bold')); // strip_tags на всякий, если textarea добавит P ?>
                    </p>
                    <p class="about-award__text">
                        <?php echo strip_tags(get_field('award_text_regular')); ?>
                    </p>
                </div>
                
                <?php if(get_field('award_doc_file')): ?>
                <div class="about-award__separator"></div>
                <a href="<?php echo esc_url(get_field('award_doc_file')['url']); ?>" class="about-award__doc" target="_blank">
                    <div class="about-award__doc-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none"><path d="M20.25 4.5H18H12C9.51472 4.5 7.5 6.51472 7.5 9V27C7.5 29.4853 9.51472 31.5 12 31.5H24C26.4853 31.5 28.5 29.4853 28.5 27V12.9375M20.25 4.5L28.5 12.9375M20.25 4.5V11.4375C20.25 12.2659 20.9216 12.9375 21.75 12.9375H28.5" stroke="#801539" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.5 19.5H22.5" stroke="#801539" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.5 25.5H22.5" stroke="#801539" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div class="about-award__doc-info">
                        <span class="about-award__doc-title"><?php the_field('award_doc_title'); ?></span> 
                        <span class="about-award__doc-desc"><?php the_field('award_doc_desc'); ?></span>
                    </div>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if(have_rows('nomination_list')): ?>
<section class="section nomination">
    <div class="wrapper">
        <h2 class="nomination__title"><?php the_field('nomination_title'); ?></h2>
        <div class="nomination__list">
            
            <?php while(have_rows('nomination_list')): the_row(); ?>
            <div class="nomination__item">
                <div class="nomination__num"><?php the_sub_field('num'); ?></div>
                <h3 class="nomination__card-title"><?php the_sub_field('title'); ?></h3>
                <p class="nomination__card-subtitle"><?php the_sub_field('subtitle'); ?></p>
                <div class="nomination__card-content">
                    <?php the_sub_field('content'); // WYSIWYG для списков или текста ?>
                </div>
            </div>
            <?php endwhile; ?>

        </div>
    </div>
</section>
<?php endif; ?>

<section class="section requirements">
    <div class="wrapper">
        <div class="requirements__grid">
            
            <div class="requirements__left">
                <h2 class="requirements__title"><?php the_field('req_title'); ?></h2>
                <p class="requirements__desc"><?php the_field('req_desc'); ?></p>
                
                <?php if(have_rows('req_rules_list')): ?>
                <div class="requirements__rules-card">
                    <h3 class="requirements__card-title"><?php the_field('req_rules_title'); ?></h3>
                    <ol class="requirements__rules-list">
                        <?php while(have_rows('req_rules_list')): the_row(); ?>
                        <li><span><?php the_sub_field('text'); ?></span></li>
                        <?php endwhile; ?>
                    </ol>
                </div>
                <?php endif; ?>
            </div>

            <div class="requirements__right">
                <div class="requirements__composition-card">
                    <h3 class="requirements__subtitle"><?php the_field('req_comp_title'); ?></h3>
                    <span class="requirements__line"></span>
                    
                    <?php if(have_rows('req_comp_list')): ?>
                    <ul class="requirements__composition-list">
                        <?php while(have_rows('req_comp_list')): the_row(); ?>
                        <li>
                            <div class="requirements__num"><?php the_sub_field('num'); ?></div>
                            <div class="requirements__content">
                                <h4><?php the_sub_field('title'); ?></h4>
                                <p><?php the_sub_field('text'); ?></p>
                            </div>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>