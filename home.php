<?php
/*



*/

$page_news_id = get_option('page_for_posts');

get_header();
?>
<section class="section faces news">
    <div class="wrapper">
        <h1 class="faces__title"><?php the_field("news_title", $page_news_id) ?></h1>
        <div class="faces__divider"></div>
        <p class="faces__text"><?php the_field('news_description', $page_news_id) ?></p>
    </div>
</section>
<section class="section news">
    <div class="wrapper">
        <?php get_template_part('template-parts/content', 'news', [
          "limit" => -1
        ]) ?>
    </div>
</section>

<?php
get_footer();
?>