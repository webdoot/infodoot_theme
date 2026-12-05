<?php
/**
 * @package DOOT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Remove WordPress version meta tag for security.
remove_action( 'wp_head', 'wp_generator' );

// Remove WordPress emoji scripts/styles to reduce extra HTTP requests and inline JS.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

/**
 * Add preconnect resource hints for external CDNs.
 */
function doot_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
		$urls[] = array( 'href' => 'https://cdnjs.cloudflare.com', 'crossorigin' => 'anonymous' );
		$urls[] = array( 'href' => 'https://stackpath.bootstrapcdn.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'doot_resource_hints', 10, 2 );

if ( ! function_exists( 'doot_setup' ) ) {
	/**
	 * This function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. 
	 */
	function doot_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 */
		load_theme_textdomain( 'doot', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * This theme does not use a hard-coded <title> tag in the document head,
		 * WordPress will provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/**
		 * Add post-formats support.
		 */
		// add_theme_support(
		// 	'post-formats',
		// 	array(
		// 		'link',
		// 		'aside',
		// 		'gallery',
		// 		'image',
		// 		'quote',
		// 		'status',
		// 		'video',
		// 		'audio',
		// 		'chat',
		// 	)
		// );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 800, 500 );

		/*
		 * Register menu
		 * Add navwalker for bootstrap menu
		 * @link https://github.com/wp-bootstrap/wp-bootstrap-navwalker
		 */
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary menu', 'doot' ),
				'footer'  => esc_html__( 'Secondary menu', 'doot' ),
			)
		);
		require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'navigation-widgets',
			)
		);

		/*
		 * Add support for core custom logo.
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support('custom-logo', array(
						        'size' => 'desktop-logo',
						        'mobile_size' => 'mobile-logo',
						 ));

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for Block Styles.
		// add_theme_support( 'wp-block-styles' );

		// Add support for full and wide align images.
		add_theme_support( 'align-wide' );

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );

		// Remove feed icon link from legacy RSS widget.
		add_filter( 'rss_widget_feed_link', '__return_empty_string' );
	}
}
add_action( 'after_setup_theme', 'doot_setup' );

/**
 * Custom logo: separate for desktop & mobile 
 */
function doot_customize_register($wp_customize) {
	// Add mobile logo
    $wp_customize->add_setting('mobile_logo', array(
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'mobile_logo', array(
        'label' => 'Mobile Logo',
        'section' => 'title_tagline',
        'settings' => 'mobile_logo',
    )));

    // Remove Homepage Settings: as it not required.
    $wp_customize->remove_section( 'static_front_page' );
}
add_action('customize_register', 'doot_customize_register');



/**
 * Register widget area. 
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
// function doot_widgets_init() {

// 	register_sidebar(
// 		array(
// 			'name'          => esc_html__( 'Footer Area-1', 'doot' ),
// 			'id'            => 'footer-area-1',
// 			'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'doot' ),
// 			'before_widget' => '<section id="%1$s" class="widget %2$s">',
// 			'after_widget'  => '</section>',
// 			'before_title'  => '<h2 class="widget-title">',
// 			'after_title'   => '</h2>',
// 		)
// 	);

// 	register_sidebar( array(
//         'name'          => __( 'Header Banner Ad', 'text-domain' ),
//         'id'            => 'header-banner-ad',
//         'description'   => __( 'Ad area in top header', 'text-domain' ),
//         'before_widget' => '',
//         'after_widget'  => '',
//         'before_title'  => '',
//         'after_title'   => '',
//         'before_sidebar'=> '',
//         'after_sidebar' => '',
//     ) );
// }
// add_action( 'widgets_init', 'doot_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
if ( ! function_exists( 'doot_scripts' ) ) {
	function doot_scripts() {
		$theme_version = wp_get_theme()->get( 'Version' );

		// Styles
		wp_enqueue_style( 'google-font', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap', array(), null );	
		wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css', array(), '5.15.0' );	
		wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '4.4.1' );	
		wp_enqueue_style( 'owl-carousel', get_template_directory_uri() . '/assets/lib/owlcarousel/assets/owl.carousel.min.css', array(), '2.2.1' );
		wp_enqueue_style( 'custom', get_template_directory_uri() . '/assets/css/custom.css', array( 'bootstrap', 'owl-carousel' ), $theme_version );			
		
		// Scripts (deferred in footer for faster page rendering)
		$defer_footer = array(
			'in_footer' => true,
			'strategy'  => 'defer',
		);
		wp_enqueue_script( 'bootstrap', 'https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js', array( 'jquery' ), '4.4.1', $defer_footer );
		wp_enqueue_script( 'easing', get_template_directory_uri() . '/assets/lib/easing/easing.min.js', array( 'jquery' ), '1.4.1', $defer_footer );
		wp_enqueue_script( 'owl-carousel', get_template_directory_uri() . '/assets/lib/owlcarousel/owl.carousel.min.js', array( 'jquery' ), '2.2.1', $defer_footer );
		wp_enqueue_script( 'main', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery', 'easing', 'owl-carousel' ), $theme_version, $defer_footer );	

		// contact form (load only on contact page)
		if ( is_page( 'contact' ) || is_page_template( 'page-contact.php' ) ) {
			wp_enqueue_script( 'contact-form-script', get_template_directory_uri() . '/assets/js/contact-form.js', array( 'jquery', 'jquery-form' ), $theme_version, $defer_footer );

			// Pass the admin-ajax.php URL and nonce to the JavaScript file
			wp_localize_script( 'contact-form-script', 'contact_form_params', array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'contact_form_submit' )
			));
		}		
	}
}
add_action( 'wp_enqueue_scripts', 'doot_scripts' );

/**
 * Control the post excerpt length
 */
function doot_post_excerpt_length() {
	return 35;
}
add_filter( 'excerpt_length', 'doot_post_excerpt_length', 999 );


/**
 * Custom comment display area: Here a separate function were made to use in comment section
 */
function doot_comment ( $comment_obj, $level = 0, $grouped_comments = null ) {
	$max_level = 2;
	// Parent comment
	if ($level == 0) {
		echo '<div class="media mb-4">';  // avoide lower margine
	}
	else {
		echo '<div class="media">';
	}    
    echo '<img src="' . esc_url( get_avatar_url( $comment_obj ) ) . '" alt="' . esc_attr( $comment_obj->comment_author ) . '" class="img-fluid mr-3 mt-1" style="width: 45px;" loading="lazy">';
    echo '<div class="media-body">';
    echo '<h6><a class="text-secondary font-weight-bold" href="">' . esc_html( $comment_obj->comment_author ) . '</a> <small><i>' . esc_html( mysql2date( get_option( 'date_format' ), $comment_obj->comment_date ) ) . '</i></small></h6>';
    echo '<p>' . wp_kses_post( $comment_obj->comment_content ) . '</p>';
    if ($level != $max_level) {
		// echo '<button class="btn btn-sm btn-outline-secondary">Reply</button>';
	}

    // Child comment
    if ( is_array( $grouped_comments ) ) {
		$children = isset( $grouped_comments[ (int) $comment_obj->comment_ID ] ) ? $grouped_comments[ (int) $comment_obj->comment_ID ] : array();
	} else {
		$children = get_comments( array(
			'post_id' => $comment_obj->comment_post_ID,
			'parent'  => $comment_obj->comment_ID,
			'status'  => 'approve',
			'orderby' => array( 'comment_date_gmt' => 'ASC', 'comment_ID' => 'ASC' ),
		) );
	}
	if ( $level < $max_level ) {
		foreach ( $children as $comment ) {
			doot_comment( $comment, $level + 1, $grouped_comments );
		}
		echo '</div>';
		echo '</div>';
	} else {
		// At max indentation level, close this comment first and render any deeper replies at the same level.
		echo '</div>';
		echo '</div>';
		foreach ( $children as $comment ) {
			doot_comment( $comment, $max_level, $grouped_comments );
		}
	}
}

/**
 * Custom comment form: Here a separate function were made to use in comment section
 */
function doot_comment_form () {
	if ( is_user_logged_in() ){
		// Comment form: Logged in user
		$comment_form_args = array(
			'class_container' 	 => 'bg-white border border-top-0 p-4',
			'title_reply' 		 => '',
			'title_reply_before' => '',
			'title_reply_after'  => '',
			'class_form' 		 => '',
		    'comment_field' 	 => '<div class="form-group"> <label for="comment">' . esc_html_x( 'Comment*', 'noun', 'doot' ) . '</label><textarea id="comment" name="comment" cols="30" rows="8" maxlength="1200" class="form-control" required="required"></textarea></div>',
		    'logged_in_as' 		 => '<div class="form-group"><label>' . sprintf( __( 'Logged in as <a href="%1$s" class="text-secondary font-weight-bold">%2$s</a>. <a href="%3$s" title="Log out of this account" class="text-reset font-italic">Log out?</a>', 'doot' ), esc_url( admin_url( 'profile.php' ) ), esc_html( wp_get_current_user()->display_name ), esc_url( wp_logout_url( apply_filters( 'the_permalink', get_permalink() ) ) ) ) . '</label></div>',
		    'class_submit' 		 => 'btn btn-primary font-weight-semi-bold py-2 px-3',
		    'submit_field' 		 => '<div class="form-group mb-0">%1$s %2$s</div>',
		    'label_submit' 		 => 'Leave a comment',	

		    // 'must_log_in' => '<p class="must-log-in">' . sprintf( __( 'You must be <a href="%s">logged in</a> to post a comment.' ), wp_login_url( apply_filters( 'the_permalink', get_permalink() ) ) ) . '</p>',		    
		);
		comment_form($comment_form_args);
	}
	else {
		// Comment instruction: Logged out user
		echo '<div class="bg-white border border-top-0 p-5">';
		echo '<p class="text-secondary font-weight-semi-bold">You must be logged in to post a comment.</p>';
		$redirect_uri = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : home_url( '/' );
		echo '<p> <a href="' . esc_url( wp_login_url( $redirect_uri ) ) . '" class="text-secondary font-italic">Log in</a> or ';
		echo '<a href="' . esc_url( wp_registration_url() ) . '" class="text-secondary font-italic">Register</a> to comment. </p>';
		echo '</div>';
	}
}

/**
 * Show all categories
 */
function doot_show_catagories($taxonomy_key='category'){	
	$categories = get_categories( array(
		'taxonomy' => $taxonomy_key,
        'orderby' => 'name',
        'order'   => 'ASC'
    ) );
			
    foreach( $categories as $category ) {
        $category_link = sprintf( 
            '<a href="%1$s" alt="%2$s" class="btn btn-sm btn-outline-secondary m-1">%3$s</a>',
            // if in footer use <a class="btn-secondary" .
            esc_url( get_category_link( $category->term_id ) ),
            esc_attr( sprintf( __( 'View all posts in %s', 'doot' ), $category->name ) ),
            esc_html( $category->name )
        );
        
        echo $category_link;
    } 
}

/**
 * Show all tags
 */
function doot_show_tags(){
	$tags = get_tags( array(
        'orderby' => 'name',
        'order'   => 'ASC'
    ) );

    foreach( $tags as $tag ) {
        $tag_link = sprintf( 
            '<a href="%1$s" alt="%2$s" class="btn btn-sm btn-outline-secondary m-1">%3$s</a>',
            esc_url( get_tag_link( $tag->term_id ) ),
            esc_attr( sprintf( __( 'View all posts in %s', 'doot' ), $tag->name ) ),
            esc_html( $tag->name )
        );
        
        echo $tag_link;
    } 
}

/**
 * Process ajax contact form
 */
function doot_contact_form() {
    // Check the nonce for security
    if ( ! isset( $_POST['contact_form_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['contact_form_nonce'] ) ), 'contact_form_submit' ) ) {
        wp_send_json_error( 'Invalid nonce.' );
    }

    // Retrieve and sanitize form data
    $name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
    $email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

    if ( '' === $name || '' === $message || ! is_email( $email ) ) {
        wp_send_json_error( 'Please provide a valid name, email, and message.' );
    }

    // Send an email using wp_mail()
    $to      = 'mail@infodoot.com';
    $subject = 'Contact Form Submission: ' . $name;
    $body    = 'Name: ' . esc_html( $name ) . '<br>Email: ' . esc_html( $email ) . '<br><br>Message:<br>' . nl2br( esc_html( $message ) );
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );
    $sent = wp_mail( $to, $subject, $body, $headers );

    if ( ! $sent ) {
        wp_send_json_error( 'Unable to send message. Please try again later.' );
    }

    // Return success message
    wp_send_json_success( 'Message sent successfully.' );
}
add_action( 'wp_ajax_nopriv_contact_form', 'doot_contact_form' );
add_action( 'wp_ajax_contact_form', 'doot_contact_form' );

/**
 * Restrict the string length
 */
if ( ! function_exists( 'max_len' ) ) {
	function max_len( $str, $str_len = null ) {
		if ( null === $str || '' === $str ) {
			return '';
		}
		$str = (string) $str;
		if ( $str_len ) {
			if ( function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' ) ) {
				if ( mb_strlen( $str ) > $str_len ) {
					return mb_substr( $str, 0, $str_len ) . '...';
				}
			} elseif ( strlen( $str ) > $str_len ) {
				return substr( $str, 0, $str_len ) . '...';
			}
		}
		return $str;
	}
}

/**
 * Safely retrieve the latest software version entry from ACF 'versions' repeater.
 *
 * @param int|false $post_id Optional post ID.
 * @return array{text: string, url: string}
 */
if ( ! function_exists( 'doot_get_latest_version' ) ) {
	function doot_get_latest_version( $post_id = false ) {
		$result = array(
			'text' => '',
			'url'  => '',
		);
		if ( ! function_exists( 'get_field' ) ) {
			return $result;
		}
		$versions = get_field( 'versions', $post_id );
		if ( is_array( $versions ) && ! empty( $versions ) ) {
			$latest = end( $versions );
			if ( is_array( $latest ) ) {
				$result['text'] = isset( $latest['text'] ) ? (string) $latest['text'] : '';
				$result['url']  = isset( $latest['url'] ) ? (string) $latest['url'] : '';
			}
		}
		return $result;
	}
}

/**
 * Disable auto-linking of URLs in comments and reject comments with links or promotional content.
 */
remove_filter( 'comment_text', 'make_clickable', 9 );

if ( ! function_exists( 'doot_reject_links_and_promo_comments' ) ) {
	function doot_reject_links_and_promo_comments( $commentdata ) {
		// Allow site moderators/admins to post links if needed.
		if ( current_user_can( 'moderate_comments' ) ) {
			return $commentdata;
		}

		$content    = isset( $commentdata['comment_content'] ) ? (string) $commentdata['comment_content'] : '';
		$author_url = isset( $commentdata['comment_author_url'] ) ? trim( (string) $commentdata['comment_author_url'] ) : '';

		// Block author website URL field if supplied.
		if ( '' !== $author_url ) {
			$commentdata['comment_author_url'] = '';
		}

		// Detect HTML links, URLs, or common domain patterns.
		$link_pattern = '/(<a\b|href\s*=|https?:\/\/|www\.|\b[a-z0-9-]+\.(com|net|org|info|biz|io|co|in|xyz|top|click|link|shop|online|site|store|vip|tk|ml|ga|cf)\b)/i';
		if ( preg_match( $link_pattern, $content ) ) {
			wp_die(
				esc_html__( 'Links and URLs are not allowed in comments.', 'doot' ),
				esc_html__( 'Comment Rejected', 'doot' ),
				array(
					'response'  => 403,
					'back_link' => true,
				)
			);
		}

		// Detect common promotional / spam phrases (customize as needed).
		$promo_terms = array(
			'buy now',
			'click here',
			'promo code',
			'coupon code',
			'discount code',
			'earn money',
			'make money',
			'whatsapp',
			'telegram',
			'casino',
			'betting',
			'seo service',
			'backlinks',
		);

		foreach ( $promo_terms as $term ) {
			if ( false !== stripos( $content, $term ) ) {
				wp_die(
					esc_html__( 'Promotional content is not allowed in comments.', 'doot' ),
					esc_html__( 'Comment Rejected', 'doot' ),
					array(
						'response'  => 403,
						'back_link' => true,
					)
				);
			}
		}

		return $commentdata;
	}
}
add_filter( 'preprocess_comment', 'doot_reject_links_and_promo_comments' );





