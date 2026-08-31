<?php
// Register Custom Post Type
function logos_post_type() {

	$labels = array(
		'name'                  => _x( 'Logos', 'Post Type General Name', 'boilerlane' ),
		'singular_name'         => _x( 'Logos', 'Post Type Singular Name', 'boilerlane' ),
		'menu_name'             => __( 'Logos', 'boilerlane' ),
		'name_admin_bar'        => __( 'Logos', 'boilerlane' ),
		'archives'              => __( 'Logos Archives', 'boilerlane' ),
		'attributes'            => __( 'Logos Attributes', 'boilerlane' ),
		'parent_item_colon'     => __( 'Parent Logos :', 'boilerlane' ),
		'all_items'             => __( 'All Logos', 'boilerlane' ),
		'add_new_item'          => __( 'Add New Logos', 'boilerlane' ),
		'add_new'               => __( 'Add New Logos', 'boilerlane' ),
		'new_item'              => __( 'New Logos', 'boilerlane' ),
		'edit_item'             => __( 'Edit Logos', 'boilerlane' ),
		'update_item'           => __( 'Update Logos', 'boilerlane' ),
		'view_item'             => __( 'View Logos', 'boilerlane' ),
		'view_items'            => __( 'View Logos', 'boilerlane' ),
		'search_items'          => __( 'Search Logos', 'boilerlane' ),
		'not_found'             => __( 'Not found', 'boilerlane' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'boilerlane' ),
		'featured_image'        => __( 'Featured Image', 'boilerlane' ),
		'set_featured_image'    => __( 'Set featured image', 'boilerlane' ),
		'remove_featured_image' => __( 'Remove featured image', 'boilerlane' ),
		'use_featured_image'    => __( 'Use as featured image', 'boilerlane' ),
		'insert_into_item'      => __( 'Insert into Logos', 'boilerlane' ),
		'uploaded_to_this_item' => __( 'Uploaded to this Logos', 'boilerlane' ),
		'items_list'            => __( 'Logos list', 'boilerlane' ),
		'items_list_navigation' => __( 'Logos list navigation', 'boilerlane' ),
		'filter_items_list'     => __( 'Filter Logos list', 'boilerlane' ),
	);
	$args = array(
		'label'                 => __( 'Logos', 'boilerlane' ),
		'description'           => __( 'Logos', 'boilerlane' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'custom-fields', 'thumbnail'),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-archive',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
		'show_in_rest'          => true,
	);
	register_post_type( 'logos', $args );

}
add_action( 'init', 'logos_post_type', 0 );

// Register Woning CPT for RM Wonen properties
function woning_post_type() {

	$labels = array(
		'name'                  => _x( 'Woningen', 'Post Type General Name', 'boilerlane' ),
		'singular_name'         => _x( 'Woning', 'Post Type Singular Name', 'boilerlane' ),
		'menu_name'             => __( 'Woningen', 'boilerlane' ),
		'name_admin_bar'        => __( 'Woning', 'boilerlane' ),
		'archives'              => __( 'Woningen Archief', 'boilerlane' ),
		'attributes'            => __( 'Woning Attributen', 'boilerlane' ),
		'parent_item_colon'     => __( 'Parent Woning:', 'boilerlane' ),
		'all_items'             => __( 'Alle Woningen', 'boilerlane' ),
		'add_new_item'          => __( 'Nieuwe Woning Toevoegen', 'boilerlane' ),
		'add_new'               => __( 'Nieuwe Toevoegen', 'boilerlane' ),
		'new_item'              => __( 'Nieuwe Woning', 'boilerlane' ),
		'edit_item'             => __( 'Woning Bewerken', 'boilerlane' ),
		'update_item'           => __( 'Woning Updaten', 'boilerlane' ),
		'view_item'             => __( 'Woning Bekijken', 'boilerlane' ),
		'view_items'            => __( 'Woningen Bekijken', 'boilerlane' ),
		'search_items'          => __( 'Zoek Woningen', 'boilerlane' ),
		'not_found'             => __( 'Niet gevonden', 'boilerlane' ),
		'not_found_in_trash'    => __( 'Niet gevonden in prullenbak', 'boilerlane' ),
		'featured_image'        => __( 'Hoofdafbeelding', 'boilerlane' ),
		'set_featured_image'    => __( 'Hoofdafbeelding instellen', 'boilerlane' ),
		'remove_featured_image' => __( 'Hoofdafbeelding verwijderen', 'boilerlane' ),
		'use_featured_image'    => __( 'Gebruiken als hoofdafbeelding', 'boilerlane' ),
		'insert_into_item'      => __( 'Invoegen in woning', 'boilerlane' ),
		'uploaded_to_this_item' => __( 'Geüpload naar deze woning', 'boilerlane' ),
		'items_list'            => __( 'Woningen lijst', 'boilerlane' ),
		'items_list_navigation' => __( 'Woningen lijst navigatie', 'boilerlane' ),
		'filter_items_list'     => __( 'Filter woningen lijst', 'boilerlane' ),
	);
	$args = array(
		'label'                 => __( 'Woning', 'boilerlane' ),
		'description'           => __( 'Woningen / Properties', 'boilerlane' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'custom-fields', 'thumbnail'),
		'taxonomies'            => array(),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-admin-home',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => 'aanbod',
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
		'show_in_rest'          => true,
		'rewrite'               => array(
			'slug'       => 'aanbod',
			'with_front' => false,
		),
	);
	register_post_type( 'woning', $args );

}
add_action( 'init', 'woning_post_type', 0 );

?>
