<?php
/*

Template Name: Home Page

*/

get_header();
?>


<?php $hero_bg = get_field('hero_background'); 
      $bg_id = $hero_bg['ID'] ?? $hero_bg['id'] ?? null;
      $bg_url = wp_get_attachment_image_url($bg_id, 'large');
?>
<section class="hero" style="--hero-bg: url('<?php echo esc_url($bg_url); ?>');">
            <div class="wrapper hero__container">
                <div class="hero__content">
                    <h1 class="hero__title">
                        <?php the_field('hero_title_red') ?><br /><span><?php the_field('hero_title_black'); ?></span>
                    </h1>
                    <?php $image_object = get_field('hero_image'); 
                          if( !empty($image_object) ): ?>
                            <img src="<?php echo esc_url($image_object['url']); ?>" alt="<?php echo esc_attr($image_object['alt']); ?>" class="hero__bird" />
                          <?php endif; ?>
                </div>
            </div>
        </section>
        <?php $about_bg = get_field('about_background'); 
              $bg_id = $about_bg['ID'] ?? $about_bg['id'] ?? null;
              $bg_url = wp_get_attachment_image_url($bg_id, 'large');
        ?>
        <section class="section about" style="--about-bg: url('<?php echo esc_url($bg_url); ?>');">
            <div class="wrapper">
                <div class="about__inner">
                    <div class="about__image"><?php the_custom_logo(); ?></div>
                    <div class="about__content">
                        <h2 class="about__title"><?php the_field("about_title") ?></h2>
                        <div class="about__text">
                            <p>
                                <span><?php the_field("about_text_red") ?></span> <?php the_field("about_text_black") ?>
                            </p>
                        </div>
                          <!-- TODO: implement as Link type in wordpress -->
                           <?php $about_btn = get_field('about_button');?>
                        <a href="<?php echo esc_url($about_btn['url']) ?>" class="btn"
                            ><?php echo esc_attr($about_btn['title'])?>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                            >
                                <path
                                    d="M14 16L18 12M18 12L14 8M18 12L6 12"
                                    stroke="white"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"/></svg>
                                  </a>
                    </div>
                </div>
            </div>
        </section>
        <section class="section gallery">
            <div class="wrapper">
                <h2 class="gallery__title"><?php the_field('gallery_title'); ?></h2>
                <?php get_template_part('template-parts/content', 'gallery'); ?>
            </div>
        </section>
        <?php $bg = get_field('stages_background'); 
              $bg_id = $bg['ID'] ?? $bg['id'] ?? null;
              $bg_url = wp_get_attachment_image_url($bg_id, 'large');
        ?>
        <section class="section stages" style="--about-bg: url('<?php echo esc_url($bg_url); ?>');">
            <div class="wrapper">
                <h2 class="stages__title"><?php the_field("stages_title") ?></h2>
                <div class="stages__list">
                    <?php while (have_rows("stages")) : the_row();?>
                    <div class="stages__item">
                        <div class="stages__date">
                            <div class="stages__date-top">
                                <span class="stages__pre">до</span> <span class="stages__num"><?php echo get_sub_field("stage_day") ?></span>
                            </div>
                            <div class="stages__month"><?php echo get_sub_field("stage_date") ?></div>
                        </div>
                        <div class="stages__desc"><?php echo get_sub_field("stage_text") ?></div>
                    </div>
                    <?php endwhile ?>
                </div>
            </div>
        </section>
         <?php $bg = get_field('reshetov_background'); 
              $bg_id = $bg['ID'] ?? $bg['id'] ?? null;
              $bg_url = wp_get_attachment_image_url($bg_id, 'large');
        ?>
        <section class="section reshetov" style="--reshetov-bg: url('<?php echo esc_url($bg_url) ?>')">
            <div class="wrapper">
                <div class="reshetov__inner">
                    <div class="reshetov__image">
                      <?php $reshetov = get_field("reshetov_image");
                        if (!empty($reshetov)) : ?>
                          <img src="<?php echo esc_url($reshetov["url"]) ?>" alt="<?php echo esc_attr($reshetov["alt"]) ?>" />
                        <?php endif ?>
                    </div>
                    <div class="reshetov__content">
                        <h2 class="reshetov__title"><?php the_field("reshetov_name") ?></h2>
                        <div class="reshetov__text">
                          <p> 
                              <?php the_field('reshetov_description') ?>
                          </p>
                        </div>
                        <p class="reshetov__sign"><?php the_field('reshetov_sign') ?></p>
                        <?php $btn = get_field('reshetov_button'); ?>
                        <a href="<?php echo esc_url($btn["url"]) ?>" class="btn reshetov__btn"
                            ><?php echo esc_attr($btn["title"]) ?>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                            >
                                <path
                                    d="M14 16L18 12M18 12L14 8M18 12L6 12"
                                    stroke="white"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                /></svg></a>
                    </div>
                </div>
            </div>
        </section>
        <section class="section laureates">
            <div class="wrapper">
                <div class="laureates__header">
                    <h2 class="laureates__title"><?php the_field('laureates_title') ?></h2>
                    <?php $btn = get_field("laureates_button"); ?>
                    <a href="<?php echo esc_url($btn['url']) ?>" class="btn laureates__btn"
                        ><?php echo esc_attr($btn['title']) ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M14 16L18 12M18 12L14 8M18 12L6 12"
                                stroke="#801539"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"/></svg></a>
                </div>
                <?php
                  $results_page_id = 248;

                  $laureates_data = get_field('laureates_list', $results_page_id);

                  get_template_part('template-parts/content', 'laureates', [
                      'items' => $laureates_data,
                      'limit' => 3,     
                      'order' => 'DESC' 
                  ]);
                  ?>
            </div>
        </section>
        <section class="section news">
            <div class="wrapper">
                <div class="news__header">
                    <h2 class="news__title">НОВОСТИ</h2>
                    <a href="#" class="news__link"
                        >ВСЕ НОВОСТИ
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M14 16L18 12M18 12L14 8M18 12L6 12"
                                stroke="#801539"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            /></svg></a>
                </div>
                <?php get_template_part('template-parts/content', 'news'); ?>
            </div>
        </section>

<?php get_footer(); ?>