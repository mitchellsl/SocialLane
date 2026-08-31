<?php
if( function_exists('acf_register_block_type') ):

    
    acf_register_block_type(array(
        'name' => 'stats',
        'title' => 'Block - Stats',
        'description' => 'Display statistics (e.g., houses sold, reviews)',
        'category' => 'boilerlane',
        'keywords' => array(
            0 => 'stats',
            1 => 'statistics',
            2 => 'numbers',
        ),
        'post_types' => array(
            0 => 'post',
            1 => 'page',
        ),
        'mode' => 'preview',
        'align' => 'full',
        'align_content' => NULL,
        'render_template' => '/acf/stats/stats.php',
        'render_callback' => '',
        'enqueue_style' => '/wp-content/themes/boilerlane/acf/stats/stats.css',
        'enqueue_script' => '',
        'enqueue_assets' => '',
        'icon' => 'chart-bar',
        'supports' => array(
            'align' => true,
            'mode' => true,
            'multiple' => true,
            'jsx' => false,
            'align_content' => false,
            'anchor' => true,
        ),
    ));
endif;
?>
