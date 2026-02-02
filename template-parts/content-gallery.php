<?php
/**
 * Template part: Gallery Slider (Advanced)
 * @args: 
 * - 'limit' (int): количество слайдов
 * - 'is_random' (bool): перемешать или нет
 */

$slides = get_field('slider'); // Получаем весь массив репитера сразу

if ($slides) {
    // 1. Логика РАНДОМА
    if (isset($args['is_random']) && $args['is_random'] === true) {
        shuffle($slides);
    }

    // 2. Логика ЛИМИТА
    if (isset($args['limit']) && is_numeric($args['limit'])) {
        $slides = array_slice($slides, 0, (int)$args['limit']);
    }
}

$slider_arrow = get_field('slider_arrow');
?>

<?php if ($slides) : ?>
    <div class="gallery__slider-container">
        <div class="swiper gallery__slider">
            <div class="swiper-wrapper">
                
                <?php foreach ($slides as $slide) : 
                    // В массиве ключи соответствуют именам суб-полей
                    $image = $slide['slide_image'];
                    $title = $slide['slide_title'];
                ?>
                    <div class="swiper-slide gallery__slide">
                        <?php if ($image) : ?>
                            <img src="<?php echo esc_url($image['url']); ?>" 
                                 alt="<?php echo esc_attr($image['alt']); ?>" 
                                 class="gallery__img" />
                        <?php endif; ?>
                        
                        <div class="gallery__content">
                            <p class="gallery__text"><?php echo esc_html($title); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="swiper-slide gallery__slide">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/slide1.png" 
                         alt="Церемония вручения" 
                         class="gallery__img" />
                    <div class="gallery__content">
                        <p class="gallery__text">ЦЕРЕМОНИЯ ВРУЧЕНИЯ ПОБЕДИТЕЛЯМ 2024 Г.</p>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
        </div>

        <?php if ($slider_arrow) : ?>
            <div class="gallery-nav gallery-nav--prev">
                <img src="<?php echo esc_url($slider_arrow['url']); ?>" alt="Назад" />
            </div>
            <div class="gallery-nav gallery-nav--next">
                <img src="<?php echo esc_url($slider_arrow['url']); ?>" alt="Вперед" />
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>