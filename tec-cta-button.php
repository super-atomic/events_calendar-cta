<?php
/**
 * Plugin Name: TEC Call to Action Button
 * Description: Adds a customizable CTA button to The Events Calendar events.
 * Version: 1.0.0
 * Author: SuperAtomic
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * ---------------------------------------------------------
 * ADMIN: CTA Metabox
 * ---------------------------------------------------------
 */
add_action( 'add_meta_boxes', function () {
    add_meta_box(
        'tec_cta_meta',
        'Event Call to Action',
        'tec_cta_metabox',
        'tribe_events',
        'normal',
        'default'
    );
});

function tec_cta_metabox( $post ) {
    wp_nonce_field( 'tec_cta_save', 'tec_cta_nonce' );
    $g = fn( $k ) => get_post_meta( $post->ID, '_' . $k, true );
    ?>

    <style>
        .tec-cta-meta .wp-picker-container { max-width: 150px; }
        .tec-cta-meta .wp-picker-input-wrap input { width: 80px !important; }
        .tec-cta-meta input[type="number"] { width: 65px; }
    </style>

    <div class="tec-cta-meta">

        <p>
            <label><strong>Button Text</strong></label><br>
            <input type="text" name="tec_cta_text" value="<?php echo esc_attr( $g('tec_cta_text') ); ?>" style="width:100%;">
        </p>

        <p>
            <label><strong>Button URL</strong></label><br>
            <input type="url" name="tec_cta_link" value="<?php echo esc_url( $g('tec_cta_link') ); ?>" style="width:100%;">
        </p>

        <hr>

        <p>
            <strong>Colors</strong><br>
            BG
            <input type="text"
                   class="tec-color"
                   name="tec_cta_bg"
                   value="<?php echo esc_attr( $g('tec_cta_bg') ?: '#f9c609' ); ?>"
                   data-default-color="#f9c609">

            Text
            <input type="text"
                   class="tec-color"
                   name="tec_cta_color"
                   value="<?php echo esc_attr( $g('tec_cta_color') ?: '#000000' ); ?>"
                   data-default-color="#000000">
        </p>

        <p>
            <strong>Hover Colors</strong><br>
            BG
            <input type="text"
                   class="tec-color"
                   name="tec_cta_bg_hover"
                   value="<?php echo esc_attr( $g('tec_cta_bg_hover') ?: '#e0b700' ); ?>"
                   data-default-color="#e0b700">

            Text
            <input type="text"
                   class="tec-color"
                   name="tec_cta_color_hover"
                   value="<?php echo esc_attr( $g('tec_cta_color_hover') ?: '#000000' ); ?>"
                   data-default-color="#000000">
        </p>

        <p>
            <strong>Padding (px)</strong><br>
            <input type="number" name="tec_pad_t" value="<?php echo esc_attr( $g('tec_pad_t') ); ?>"> T
            <input type="number" name="tec_pad_r" value="<?php echo esc_attr( $g('tec_pad_r') ); ?>"> R
            <input type="number" name="tec_pad_b" value="<?php echo esc_attr( $g('tec_pad_b') ); ?>"> B
            <input type="number" name="tec_pad_l" value="<?php echo esc_attr( $g('tec_pad_l') ); ?>"> L
        </p>

        <p>
            <strong>Border Radius (px)</strong><br>
            <input type="number" name="tec_rad_tl" value="<?php echo esc_attr( $g('tec_rad_tl') ); ?>"> TL
            <input type="number" name="tec_rad_tr" value="<?php echo esc_attr( $g('tec_rad_tr') ); ?>"> TR
            <input type="number" name="tec_rad_br" value="<?php echo esc_attr( $g('tec_rad_br') ); ?>"> BR
            <input type="number" name="tec_rad_bl" value="<?php echo esc_attr( $g('tec_rad_bl') ); ?>"> BL
        </p>

    </div>
<?php
}


/**
 * Color picker
 */
add_action( 'admin_enqueue_scripts', function () {

    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'wp-color-picker' );

    wp_add_inline_script(
        'wp-color-picker',
        'jQuery(function($){
            $(".tec-color").wpColorPicker();
        });'
    );
});


/**
 * Save meta
 */
add_action( 'save_post_tribe_events', function ( $post_id ) {

    if (
        empty( $_POST['tec_cta_nonce'] ) ||
        ! wp_verify_nonce( $_POST['tec_cta_nonce'], 'tec_cta_save' )
    ) return;

    foreach ( $_POST as $key => $val ) {
        if ( str_starts_with( $key, 'tec_' ) ) {
            update_post_meta( $post_id, '_' . $key, sanitize_text_field( $val ) );
        }
    }
});

/**
 * ---------------------------------------------------------
 * FRONT END: FULL STYLE LOCKDOWN
 * ---------------------------------------------------------
 */
add_filter( 'the_content', function ( $content ) {

    if ( ! is_singular( 'tribe_events' ) || ! is_main_query() ) {
        return $content;
    }

    $id = get_the_ID();
    $g  = fn( $k ) => get_post_meta( $id, '_' . $k, true );

    if ( ! $g('tec_cta_text') || ! $g('tec_cta_link') ) {
        return $content;
    }

    $uid = 'tec-cta-' . $id;

    $css = sprintf(
    '#%1$s,
     #%1$s:visited,
     #%1$s:focus,
     #%1$s:active,
     #%1$s:hover {
        background:%2$s!important;
        color:%3$s!important;
        padding:%4$spx %5$spx %6$spx %7$spx!important;
        border-radius:%8$spx %9$spx %10$spx %11$spx!important;
        border:none!important;
        outline:none!important;
        box-shadow:none!important;
        margin:0!important;
        vertical-align:middle;
        display:inline-block;
        text-decoration:none;
        cursor:pointer;
        font-weight: normal!important;
        font-style: normal!important;
        font-size: inherit!important;
        line-height: 1!important;
    }
    #%1$s:hover {
        background:%12$s!important;
        color:%13$s!important;
    }',
    $uid,
    $g('tec_cta_bg'), $g('tec_cta_color'),
    $g('tec_pad_t'), $g('tec_pad_r'), $g('tec_pad_b'), $g('tec_pad_l'),
    $g('tec_rad_tl'), $g('tec_rad_tr'), $g('tec_rad_br'), $g('tec_rad_bl'),
    $g('tec_cta_bg_hover'), $g('tec_cta_color_hover')
);




    return $content . sprintf(
        '<style>%s</style>
         <div class="tec-cta-wrapper">
            <a id="%s" href="%s" target="_blank" rel="noopener noreferrer">%s</a>
         </div>',
        $css,
        esc_attr( $uid ),
        esc_url( $g('tec_cta_link') ),
        esc_html( $g('tec_cta_text') )
    );
});
