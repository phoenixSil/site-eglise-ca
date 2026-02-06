<?php
/**
 * Plugin Name: Cité de l'Amour Core
 * Description: Types de contenu personnalisés et métadonnées pour l'église Cité de l'Amour.
 * Version: 1.0.0
 * Author: Équipe Cité de l'Amour
 * Text Domain: cite-amour
 */

if (!defined('ABSPATH')) {
    exit;
}

function cite_amour_register_cpts() {
    register_post_type(
        'predication',
        array(
            'labels' => array(
                'name' => 'Prédications',
                'singular_name' => 'Prédication',
                'add_new_item' => 'Ajouter une prédication',
                'edit_item' => 'Modifier la prédication',
            ),
            'public' => true,
            'menu_icon' => 'dashicons-video-alt3',
            'supports' => array('title', 'editor', 'thumbnail'),
            'has_archive' => true,
            'rewrite' => array('slug' => 'predications'),
            'show_in_rest' => true,
        )
    );

    register_post_type(
        'evenement',
        array(
            'labels' => array(
                'name' => 'Événements',
                'singular_name' => 'Événement',
                'add_new_item' => 'Ajouter un événement',
                'edit_item' => 'Modifier l\'événement',
            ),
            'public' => true,
            'menu_icon' => 'dashicons-calendar-alt',
            'supports' => array('title', 'editor', 'thumbnail'),
            'has_archive' => true,
            'rewrite' => array('slug' => 'evenements'),
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'cite_amour_register_cpts');

function cite_amour_register_meta() {
    $predication_fields = array(
        'predication_orateur' => 'string',
        'predication_date' => 'string',
        'predication_video' => 'string',
    );

    foreach ($predication_fields as $key => $type) {
        register_post_meta(
            'predication',
            $key,
            array(
                'type' => $type,
                'single' => true,
                'show_in_rest' => true,
                'sanitize_callback' => 'sanitize_text_field',
                'auth_callback' => function () {
                    return current_user_can('edit_posts');
                },
            )
        );
    }

    $evenement_fields = array(
        'evenement_date' => 'string',
        'evenement_lieu' => 'string',
        'evenement_heure' => 'string',
    );

    foreach ($evenement_fields as $key => $type) {
        register_post_meta(
            'evenement',
            $key,
            array(
                'type' => $type,
                'single' => true,
                'show_in_rest' => true,
                'sanitize_callback' => 'sanitize_text_field',
                'auth_callback' => function () {
                    return current_user_can('edit_posts');
                },
            )
        );
    }
}
add_action('init', 'cite_amour_register_meta');
