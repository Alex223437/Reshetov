<?php
/**
 * Template part: Universal News Grid
 * @args:
 * - 'limit'      (int)  - количество постов (по дефолту 3)
 * - 'is_random'   (bool) - рандомный порядок
 * - 'category'    (str)  - слаг категории (например, 'events')
 * - 'tag'         (str)  - слаг тега
 * - 'exclude'     (int)  - ID поста, который надо исключить
 */

// Собираем аргументы для WP_Query
$query_args = [
    'post_type'      => 'post',
    'posts_per_page' => $args['limit'] ?? 3,
    'post_status'    => 'publish',
];

// Рандом
if (isset($args['is_random']) && $args['is_random'] === true) {
    $query_args['orderby'] = 'rand';
}

// Фильтр по категории (слаг)
if (!empty($args['category'])) {
    $query_args['category_name'] = $args['category'];
}

// Фильтр по тегам (слаг)
if (!empty($args['tag'])) {
    $query_args['tag'] = $args['tag'];
}

// Исключение текущего поста (полезно для блока "Похожие новости")
if (!empty($args['exclude'])) {
    $query_args['post__not_in'] = (array)$args['exclude'];
}

$news_query = new WP_Query($query_args);
?>

<?php if ($news_query->have_rows() || $news_query->have_posts()) : ?>
    <div class="news__grid">
        <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
            
            <a href="<?php the_permalink(); ?>" class="news__item">
                <div class="news__image">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('full', ['alt' => get_the_title()]); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/news-placeholder.png" alt="<?php the_title(); ?>" />
                    <?php endif; ?>
                </div>
                
                <div class="news__content">
                    <div class="news__date">
                        <?php echo mb_strtoupper(get_the_date('j F Y')); ?>
                    </div>
                    <h3 class="news__name"><?php the_title(); ?></h3>
                </div>
            </a>

        <?php endwhile; wp_reset_postdata(); ?>
    </div>
<?php endif; ?>