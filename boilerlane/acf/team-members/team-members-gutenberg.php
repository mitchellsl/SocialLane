<?php
if( function_exists('acf_register_block_type') ):

    
    acf_register_block_type(array(
        'name' => 'team-members',
        'title' => 'Block - Team Members',
        'description' => 'Display team members',
        'category' => 'boilerlane',
        'keywords' => array(
            0 => 'team',
            1 => 'members',
            2 => 'medewerkers',
        ),
        'post_types' => array(
            0 => 'post',
            1 => 'page',
        ),
        'mode' => 'preview',
        'align' => 'full',
        'align_content' => NULL,
        'render_template' => '/acf/team-members/team-members.php',
        'render_callback' => '',
        'enqueue_style' => '/wp-content/themes/boilerlane/acf/team-members/team-members.css',
        'enqueue_script' => '',
        'enqueue_assets' => '',
        'icon' => 'groups',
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
