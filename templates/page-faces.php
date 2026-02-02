<?php
/*
Template Name: Faces Page
*/
get_header();
?>

<?php
$faces_id = get_field('faces_background');

$faces_url = $faces_id ? wp_get_attachment_image_url($faces_id["ID"], 'full') : '';
?>

<style>
    :root {
        --faces-bg: url('<?php echo esc_url($faces_url); ?>');
    }
</style>


<section class="section faces">
    <div class="wrapper">
        <h2 class="faces__title"><?php the_field('intro_title'); ?></h2>
        <div class="faces__divider"></div>
        <p class="faces__text"><?php the_field('intro_text'); ?></p>
    </div>
</section>

<section class="section chairman">
    <div class="wrapper">
        <div class="chairman__content">
            <div class="chairman__frame">
                <?php 
                // Выводим картинку по ID
                $chair_img_id = get_field('chairman_image');
                if($chair_img_id) {
                    echo wp_get_attachment_image($chair_img_id, 'full', false, ['class' => 'chairman__img']); 
                } else {
                    // Фолбэк, если картинки нет (опционально)
                    echo '<img src="' . get_template_directory_uri() . '/img/abashev.png" class="chairman__img" alt="Chairman">';
                }
                ?>
            </div>
            <div class="chairman__info">
                <span class="chairman__label"><?php the_field('chairman_label'); ?></span>
                <h2 class="chairman__name"><?php the_field('chairman_name'); ?></h2>
                <div class="chairman__desc">
                    <p><?php the_field('chairman_desc'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if(have_rows('council_list')): ?>
<section class="section expert-council">
    <div class="wrapper">
        <h2 class="expert-council__title"><?php the_field('council_title'); ?></h2>
        <div class="expert-council__list">
            
            <?php while(have_rows('council_list')): the_row(); ?>
            <div class="expert-council__item">
                <div class="expert-council__img-wrap">
                    <?php 
                    $mem_img_id = get_sub_field('member_image');
                    if($mem_img_id) {
                        echo wp_get_attachment_image($mem_img_id, 'medium', false, ['class' => 'expert-council__img']); 
                    } else {
                        echo '<img src="' . get_template_directory_uri() . '/img/face1.png" class="expert-council__img" alt="Member">';
                    }
                    ?>
                </div>
                <div class="expert-council__info">
                    <h3 class="expert-council__name"><?php the_sub_field('member_name'); ?></h3>
                    <p class="expert-council__desc"><?php the_sub_field('member_desc'); ?></p>
                </div>
            </div>
            <?php endwhile; ?>

        </div>
    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>