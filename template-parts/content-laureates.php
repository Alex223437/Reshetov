<?php
/**
 * Template part: Laureates List Universal
 * @args:
 * - 'items' (array): Массив репитера ACF
 * - 'limit' (int): Ограничение количества (default: all)
 * - 'order' (string): 'DESC' | 'ASC' | 'RAND' (default: original order)
 */

$items = $args['items'] ?? [];

if (!empty($items)) {
    
    // 1. СОРТИРОВКА
    $order = $args['order'] ?? '';
    
    if ($order === 'DESC') {
        usort($items, function($a, $b) {
            return (int)$b['year'] - (int)$a['year']; // От новых к старым
        });
    } elseif ($order === 'ASC') {
        usort($items, function($a, $b) {
            return (int)$a['year'] - (int)$b['year']; // От старых к новым
        });
    } elseif ($order === 'RAND') {
        shuffle($items);
    }

    // 2. ЛИМИТ
    if (isset($args['limit']) && is_numeric($args['limit']) && $args['limit'] > 0) {
        $items = array_slice($items, 0, (int)$args['limit']);
    }
}
?>

<?php if ($items) : ?>
    <div class="laureates__list">
        <?php foreach ($items as $item) : 
            // Достаем данные из элемента массива
            $year = $item['year'];
            $label = $item['label'];
            $name = $item['author_name'];
            $book_title = $item['book_title'];
            $image_id = $item['book_image'];
        ?>
            <div class="laureates__item">
                <div class="laureates__year"><?php echo esc_html($year); ?></div>
                
                <div class="laureates__timeline">
                    <div class="laureates__dot"></div>
                    <div class="laureates__line"></div>
                </div>
                
                <div class="laureates__card">
                    <div class="laureates__year laureates__year-mobile"><?php echo esc_html($year); ?></div>
                    
                    <div class="laureates__book-wrap">
                        <?php if($image_id): ?>
                            <?php echo wp_get_attachment_image($image_id, 'medium', false, ['class' => 'laureates__book']); ?>
                        <?php else: ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/img/book.png" alt="Book" class="laureates__book">
                        <?php endif; ?>
                    </div>
                    
                    <div class="laureates__info">
                        <span class="laureates__label"><?php echo esc_html($label); ?></span>
                        <h3 class="laureates__name"><?php echo esc_html($name); ?></h3>
                        <p class="laureates__book-title"><?php echo esc_html($book_title); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>