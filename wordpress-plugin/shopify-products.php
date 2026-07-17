<?php
/**
 * Plugin Name: Nexora Shopify Products
 * Plugin URI: https://example.com/nexora-shopify-products
 * Description: Adds a Shopify-style products CPT, shortcode, and JSON import for the Nexora WordPress theme.
 * Version: 1.0.0
 * Author: Nexora
 * Author URI: https://example.com
 * Text Domain: nexora-shopify-products
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function nexora_shopify_products_register_post_type() {
    $labels = array(
        'name'               => __( 'Products', 'nexora-shopify-products' ),
        'singular_name'      => __( 'Product', 'nexora-shopify-products' ),
        'menu_name'          => __( 'Products', 'nexora-shopify-products' ),
        'name_admin_bar'     => __( 'Product', 'nexora-shopify-products' ),
        'add_new'            => __( 'Add New', 'nexora-shopify-products' ),
        'add_new_item'       => __( 'Add New Product', 'nexora-shopify-products' ),
        'new_item'           => __( 'New Product', 'nexora-shopify-products' ),
        'edit_item'          => __( 'Edit Product', 'nexora-shopify-products' ),
        'view_item'          => __( 'View Product', 'nexora-shopify-products' ),
        'all_items'          => __( 'All Products', 'nexora-shopify-products' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => false,
        'show_in_rest'       => true,
        'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
        'rewrite'            => array( 'slug' => 'products' ),
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-products',
    );

    register_post_type( 'nexora_product', $args );
}
add_action( 'init', 'nexora_shopify_products_register_post_type' );

function nexora_shopify_products_register_taxonomies() {
    $category_labels = array(
        'name'              => __( 'Product Categories', 'nexora-shopify-products' ),
        'singular_name'     => __( 'Product Category', 'nexora-shopify-products' ),
        'search_items'      => __( 'Search Product Categories', 'nexora-shopify-products' ),
        'all_items'         => __( 'All Product Categories', 'nexora-shopify-products' ),
        'edit_item'         => __( 'Edit Product Category', 'nexora-shopify-products' ),
        'update_item'       => __( 'Update Product Category', 'nexora-shopify-products' ),
        'add_new_item'      => __( 'Add New Product Category', 'nexora-shopify-products' ),
        'new_item_name'     => __( 'New Product Category Name', 'nexora-shopify-products' ),
    );

    register_taxonomy(
        'nexora_product_category',
        'nexora_product',
        array(
            'labels'       => $category_labels,
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite'      => array( 'slug' => 'product-category' ),
        )
    );

    $tag_labels = array(
        'name'              => __( 'Product Tags', 'nexora-shopify-products' ),
        'singular_name'     => __( 'Product Tag', 'nexora-shopify-products' ),
        'search_items'      => __( 'Search Product Tags', 'nexora-shopify-products' ),
        'all_items'         => __( 'All Product Tags', 'nexora-shopify-products' ),
        'edit_item'         => __( 'Edit Product Tag', 'nexora-shopify-products' ),
        'update_item'       => __( 'Update Product Tag', 'nexora-shopify-products' ),
        'add_new_item'      => __( 'Add New Product Tag', 'nexora-shopify-products' ),
        'new_item_name'     => __( 'New Product Tag Name', 'nexora-shopify-products' ),
    );

    register_taxonomy(
        'nexora_product_tag',
        'nexora_product',
        array(
            'labels'       => $tag_labels,
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite'      => array( 'slug' => 'product-tag' ),
        )
    );
}
add_action( 'init', 'nexora_shopify_products_register_taxonomies' );

function nexora_shopify_products_register_rest_routes() {
    register_rest_route(
        'nexora/v1',
        '/products',
        array(
            'methods'  => WP_REST_Server::READABLE,
            'callback' => 'nexora_shopify_products_rest_products',
            'permission_callback' => '__return_true',
        )
    );
}
add_action( 'rest_api_init', 'nexora_shopify_products_register_rest_routes' );

function nexora_shopify_products_rest_products() {
    $args = array(
        'post_type'      => 'nexora_product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    );

    $products = get_posts( $args );
    $response = array();

    foreach ( $products as $post ) {
        $price = get_post_meta( $post->ID, '_nexora_product_price', true );
        $categories = wp_get_post_terms( $post->ID, 'nexora_product_category', array( 'fields' => 'names' ) );
        $tags = wp_get_post_terms( $post->ID, 'nexora_product_tag', array( 'fields' => 'names' ) );

        $response[] = array(
            'name'        => get_the_title( $post ),
            'category'    => ! empty( $categories ) ? $categories[0] : 'Product',
            'description' => get_the_excerpt( $post ),
            'price'       => $price,
            'tags'        => $tags,
        );
    }

    return rest_ensure_response( $response );
}

function nexora_shopify_products_import_from_json() {
    $json_file = plugin_dir_path( __FILE__ ) . 'data/products.json';
    if ( ! file_exists( $json_file ) ) {
        return;
    }

    $raw_data = file_get_contents( $json_file );
    $items = json_decode( $raw_data, true );
    if ( empty( $items ) || ! is_array( $items ) ) {
        return;
    }

    foreach ( $items as $item ) {
        if ( empty( $item['name'] ) ) {
            continue;
        }

        $existing = get_page_by_title( $item['name'], OBJECT, 'nexora_product' );
        $post_data = array(
            'post_title'   => sanitize_text_field( $item['name'] ),
            'post_excerpt' => sanitize_text_field( $item['description'] ?? '' ),
            'post_content' => sanitize_textarea_field( $item['description'] ?? '' ),
            'post_status'  => 'publish',
            'post_type'    => 'nexora_product',
        );

        if ( $existing ) {
            $post_data['ID'] = $existing->ID;
            $product_id = wp_update_post( $post_data );
        } else {
            $product_id = wp_insert_post( $post_data );
        }

        if ( is_wp_error( $product_id ) ) {
            continue;
        }

        if ( isset( $item['price'] ) ) {
            update_post_meta( $product_id, '_nexora_product_price', sanitize_text_field( $item['price'] ) );
        }

        if ( ! empty( $item['category'] ) ) {
            wp_set_object_terms( $product_id, sanitize_text_field( $item['category'] ), 'nexora_product_category', false );
        }

        if ( ! empty( $item['tags'] ) && is_array( $item['tags'] ) ) {
            $tags = array_map( 'sanitize_text_field', $item['tags'] );
            wp_set_object_terms( $product_id, $tags, 'nexora_product_tag', false );
        }
    }
}

function nexora_shopify_products_activate() {
    nexora_shopify_products_import_from_json();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'nexora_shopify_products_activate' );

function nexora_shopify_products_render_product_grid() {
    $args = array(
        'post_type'      => 'nexora_product',
        'posts_per_page' => 12,
    );

    $products = new WP_Query( $args );
    ob_start();

    if ( $products->have_posts() ) {
        echo '<div class="product-grid">';

        while ( $products->have_posts() ) {
            $products->the_post();
            $price = get_post_meta( get_the_ID(), '_nexora_product_price', true );
            $categories = wp_get_post_terms( get_the_ID(), 'nexora_product_category', array( 'fields' => 'names' ) );
            $category_name = ! empty( $categories ) ? esc_html( $categories[0] ) : 'Product';
            $tags = wp_get_post_terms( get_the_ID(), 'nexora_product_tag', array( 'fields' => 'names' ) );
            $tag_string = implode( ', ', $tags );

            echo '<article class="product-card" data-category="' . esc_attr( $category_name ) . '" data-description="' . esc_attr( get_the_excerpt() ) . '" data-price="' . esc_attr( $price ) . '" data-tags="' . esc_attr( $tag_string ) . '">';
            echo '<h3>' . get_the_title() . '</h3>';
            echo '<div class="tag">' . $category_name . '</div>';
            echo '<p>' . get_the_excerpt() . '</p>';
            if ( $price ) {
                echo '<p class="product-price"><strong>Price:</strong> ' . esc_html( $price ) . '</p>';
            }
            echo '</article>';
        }

        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p>No products found.</p>';
    }

    return ob_get_clean();
}
add_shortcode( 'shopify_products', 'nexora_shopify_products_render_product_grid' );

function nexora_shopify_products_add_meta_boxes() {
    add_meta_box(
        'nexora_product_details',
        __( 'Product Details', 'nexora-shopify-products' ),
        'nexora_shopify_products_product_details_callback',
        'nexora_product',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'nexora_shopify_products_add_meta_boxes' );

function nexora_shopify_products_product_details_callback( $post ) {
    wp_nonce_field( 'nexora_product_details_save', 'nexora_product_details_nonce' );
    $price = get_post_meta( $post->ID, '_nexora_product_price', true );
    echo '<label for="nexora_product_price">' . esc_html__( 'Price', 'nexora-shopify-products' ) . '</label><br />';
    echo '<input type="text" id="nexora_product_price" name="nexora_product_price" value="' . esc_attr( $price ) . '" style="width:100%; max-width:400px;" />';
}

function nexora_shopify_products_save_product_details( $post_id ) {
    if ( ! isset( $_POST['nexora_product_details_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( $_POST['nexora_product_details_nonce'], 'nexora_product_details_save' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( isset( $_POST['nexora_product_price'] ) ) {
        update_post_meta( $post_id, '_nexora_product_price', sanitize_text_field( wp_unslash( $_POST['nexora_product_price'] ) ) );
    }
}
add_action( 'save_post', 'nexora_shopify_products_save_product_details' );
