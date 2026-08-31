<?php
if( function_exists('acf_register_block_type') ):

    
    acf_register_block_type(array(
        'name' => 'property-cards',
        'title' => 'Block - Property Cards',
        'description' => 'Display property listing cards',
        'category' => 'boilerlane',
        'keywords' => array(
            0 => 'property',
            1 => 'woning',
            2 => 'cards',
        ),
        'post_types' => array(
            0 => 'post',
            1 => 'page',
        ),
        'mode' => 'preview',
        'align' => 'full',
        'align_content' => NULL,
        'render_template' => '/acf/property-cards/property-cards.php',
        'render_callback' => '',
        'enqueue_style' => '/wp-content/themes/boilerlane/acf/property-cards/property-cards.css',
        'enqueue_script' => '',
        'enqueue_assets' => '',
        'icon' => 'admin-home',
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
