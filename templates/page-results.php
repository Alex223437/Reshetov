<?php
/*
Template Name: Results Page
*/
get_header();

// 1. CSS BACKGROUND LOGIC
$bg_image = get_field('results_background');
// Проверка: если картинка есть, берем URL, иначе пустая строка
$bg_url = $bg_image ? esc_url($bg_image['url']) : '';
?>

<style>
    :root {
        --results-bg: url('<?php echo $bg_url; ?>');
    }
</style>

<section class="section faces summary">
    <div class="wrapper">
        <h2 class="faces__title"><?php the_field('results_title'); ?></h2>
        <div class="faces__divider"></div>
        <p class="faces__text"><?php the_field('results_text'); ?></p>
    </div>
</section>

<section class="section laureates">
    <div class="wrapper">
        <?php 
        // Получаем массив репитера
        $laureates_data = get_field('laureates_list');

        // Вызываем универсальный шаблон
        // Можно передать 'limit' => 3 или 'order' => 'RAND' если нужно
        get_template_part('template-parts/content', 'laureates', [
            'items' => $laureates_data,
            'order' => 'DESC' // Гарантируем сортировку по годам (от новых)
        ]); 
        ?>
    </div>
</section>

<?php get_footer(); ?>