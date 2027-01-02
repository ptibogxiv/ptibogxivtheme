<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

use Anyape\UpdatePulse\Updater\v2_0\UpdatePulse_Updater;
require_once get_stylesheet_directory() . '/lib/updatepulse-updater/class-updatepulse-updater.php';

/** Enable plugin updates**/
$ptibogxivtheme_updater = new UpdatePulse_Updater(
	wp_normalize_path( __FILE__ ),
	0 === strpos( __DIR__, WP_PLUGIN_DIR ) ? wp_normalize_path( __DIR__ ) : get_stylesheet_directory()
);

add_action( 'after_setup_theme', 'ptibogxivtheme_init' );

function ptibogxivtheme_init() {
	/*
	All the functions are in the PHP pages in the `functions/` folder.
	*/
	require_once get_stylesheet_directory() . '/functions/cleanup.php';
	require_once get_stylesheet_directory() . '/functions/setup.php';
	require_once get_stylesheet_directory() . '/functions/enqueues.php';
	require_once get_stylesheet_directory() . '/functions/navbar.php';
	require_once get_stylesheet_directory() . '/functions/widgets.php';
	require_once get_stylesheet_directory() . '/functions/search-widget.php';
	require_once get_stylesheet_directory() . '/functions/index-pagination.php';
	require_once get_stylesheet_directory() . '/functions/split-post-pagination.php';
	require_once get_stylesheet_directory() . '/functions/feedback.php';
	require_once get_stylesheet_directory() . '/functions/remove-query-string.php';

	load_theme_textdomain( 'ptibogxivtheme', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	) );

	add_theme_support( 'custom-background', array(
		'default-color'          => '',
		'default-image'          => '',
		'default-repeat'         => '',
		'default-position-x'     => '',
		'default-attachment'     => '',
		'wp-head-callback'       => '_custom_background_cb',
		'admin-head-callback'    => '',
		'admin-preview-callback' => '',
	) );

	add_theme_support( 'custom-header', array(
		'default-image'          => '',
		'random-default'         => false,
		'width'                  => 0,
		'height'                 => 0,
		'flex-height'            => false,
		'flex-width'             => false,
		'default-text-color'    => '',
		'header-text'            => true,
		'uploads'                => true,
		'wp-head-callback'       => '',
		'admin-head-callback'    => '',
		'admin-preview-callback' => '',
		'video'                  => true,
		'video-active-callback'  => 'is_front_page',
	) );

	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 200,
		'flex-width'  => true,
		'header-text' => array( 'site-title', 'site-description' ),
	) );

	add_filter( 'superpwa_add_theme_color', '__return_false' );

	add_filter('login_display_language_dropdown', '__return_false');

	// outils de personnalisation et utilisation du module
	function ptibogxivtheme_login_logo_url() {
	return get_bloginfo( 'url' );
	}
	add_filter( 'login_headerurl', 'ptibogxivtheme_login_logo_url' );

	function ptibogxivtheme_login_logo_url_title() {
		return get_bloginfo( 'name' );
	}
	add_filter( 'login_headertext', 'ptibogxivtheme_login_logo_url_title' );

	function ptibogxivtheme_login_enqueue_scripts() {
		$custom_logo_id = get_theme_mod( 'custom_logo' );
		$logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
		if ( isset( $logo[0] ) && ! empty( $logo[0] ) ) {
			?>
			<style type="text/css" media="screen">
			#login h1 a{ background-image:url( <?php echo esc_url( $logo[0] ); ?> ); }
			</style>
			<?php 
		}
	}
	add_action( 'login_enqueue_scripts', 'ptibogxivtheme_login_enqueue_scripts' );

	// Hide Author EVERYWHERE
	add_filter( 'generate_post_author','ptibogxivtheme_generate_modify_author_display' );
	function ptibogxivtheme_generate_modify_author_display()
	{
		//if ( is_single() )
		//    return true;
	return false;
	}

	function custom_excerpt_length( $length ) {
		return 25;
	}
	add_filter( 'excerpt_length', 'custom_excerpt_length', 999 );

	function ptibogxivtheme_show_admin_bar( $show ) {
		if ( ! is_user_logged_in() ) {
			return false;
		} elseif ( is_user_logged_in() && ! get_theme_mod( 'ptibogxivtheme_adminbar', false ) ) {
			return false;
		} else {
			return $show;
		}
	}
	add_filter( 'show_admin_bar', 'ptibogxivtheme_show_admin_bar' );

	function ptibogxivtheme_social() {
		if ( ! is_singular() ) {
			return '';
		}

		$post_id      = get_the_ID();
		$post_title   = get_the_title( $post_id );
		$permalink    = get_permalink( $post_id );
		$site_name    = get_bloginfo( 'name' );
		$twitter_via  = ltrim( get_option( 'doliconnect_social_twitter', '' ), '@' );
		$linkedin_src = get_option( 'doliconnect_social_linkedin', '' );

		$mailto_subject = rawurlencode( sprintf( '[%s] Informations intéressante', $site_name ) );
		$mailto_body    = rawurlencode( sprintf( 'Bonjour, %s', $permalink ) );

		$facebook_url = add_query_arg(
			array(
				'u' => $permalink,
				't' => $post_title,
			),
			'https://www.facebook.com/sharer/sharer.php'
		);

		$twitter_url = add_query_arg(
			array(
				'text' => $post_title,
				'url'  => $permalink,
				'via'  => $twitter_via,
			),
			'https://x.com/intent/tweet'
		);

		$linkedin_url = add_query_arg(
			array(
				'mini'   => 'true',
				'url'    => $permalink,
				'title'  => $post_title,
				'source' => $linkedin_src,
			),
			'https://www.linkedin.com/shareArticle'
		);

		$pinterest_url = add_query_arg(
			array(
				'url'         => $permalink,
				'description' => $post_title,
			),
			'https://pinterest.com/pin/create/button/'
		);

		$html  = '<div class="btn-group d-flex" role="group" aria-label="' . esc_attr__( 'Social sharing', 'ptibogxivtheme' ) . '">';
		$html .= '<span class="btn-text theme-secondary disabled w-100" aria-hidden="true"><i class="fas fa-share-alt fa-fw"></i></span>';
		$html .= '<a href="' . esc_url( 'mailto:?subject=' . $mailto_subject . '&body=' . $mailto_body ) . '" class="btn-solid theme-inverse w-100" aria-label="' . esc_attr__( 'Share by email', 'ptibogxivtheme' ) . '"><i class="fas fa-envelope fa-fw" aria-hidden="true"></i></a>';
		$html .= '<a href="' . esc_url( $facebook_url ) . '" class="btn-solid theme-primary btn-facebook w-100" aria-label="' . esc_attr__( 'Share on Facebook', 'ptibogxivtheme' ) . '" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-f fa-fw" aria-hidden="true"></i></a>';
		$html .= '<a href="' . esc_url( $twitter_url ) . '" class="btn-solid theme-info btn-twitter w-100" aria-label="' . esc_attr__( 'Share on X', 'ptibogxivtheme' ) . '" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-x-twitter fa-fw" aria-hidden="true"></i></a>';
		$html .= '<a href="' . esc_url( $linkedin_url ) . '" class="btn-solid theme-primary btn-linkedin w-100" aria-label="' . esc_attr__( 'Share on LinkedIn', 'ptibogxivtheme' ) . '" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin-in fa-fw" aria-hidden="true"></i></a>';
		$html .= '<a href="' . esc_url( $pinterest_url ) . '" class="btn-solid theme-danger btn-pinterest w-100" aria-label="' . esc_attr__( 'Share on Pinterest', 'ptibogxivtheme' ) . '" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-pinterest fa-fw" aria-hidden="true"></i></a>';
		$html .= '</div>';

		return $html;
	}

	function ptibogxivtheme_gradient() {
		return 'backdrop-filter: blur(18px) saturate(170%); -webkit-backdrop-filter: blur(18px) saturate(170%); background-color: rgba(255,255,255,.12);';
	}

	function ptibogxivtheme_LoginMenu($redirect_to) {
		global $current_user, $wpdb;
		if ( !is_user_logged_in() ) {
            $html = '<li class="nav-item"><a class="nav-link ' . ptibogxivtheme_NavbarTopFg() . '" href="' . esc_url( wp_login_url( $redirect_to ) ) . '" aria-label="' . esc_attr__( 'My account', 'ptibogxivtheme' ) . '"><i class="fa-regular fa-circle-user fa-2x fa-fw" aria-hidden="true"></i></a></li>';
        } else {
            $account_menu_id = wp_unique_id( 'account-menu-' );
            $html = '<li class="nav-item">
            <button class="nav-link ' . ptibogxivtheme_NavbarTopFg() . '" type="button" data-bs-toggle="menu" data-bs-placement="bottom-end" aria-controls="' . esc_attr( $account_menu_id ) . '" aria-expanded="false" aria-label="' . esc_attr__( 'My account menu', 'ptibogxivtheme' ) . '">';
			$entity = get_current_blog_id();
        	$table_prefix = $wpdb->get_blog_prefix( $entity );
        	$nam = $table_prefix . 'member_photo';
			if ( isset( $current_user->$nam ) && null !== $current_user->$nam ) {
				$html .= '<span class="avatar avatar-sm">'.get_avatar( $current_user->ID, '', '', '', array( 'class' => 'avatar-img' ) ) . '</span>';
			} else {
				$html .= '<span class="avatar avatar-sm theme-primary">';
				$html .= strtoupper($current_user->user_firstname ? substr(esc_html($current_user->user_firstname), 0, 1) : substr(esc_html($current_user->user_login), 0, 1));
				$html .= strtoupper($current_user->user_lastname ? substr(esc_html($current_user->user_lastname), 0, 1) : substr(esc_html($current_user->user_login), 1, 1));
				$html .= '</span>';
			}
			$html .= '</button>
            <div class="menu" id="' . esc_attr( $account_menu_id ) . '">
			<h6 class="menu-header">' . __( 'Welcome', 'ptibogxivtheme' ) . ' ' . ucwords(esc_html($current_user->user_firstname)) . '!</h6>
            <a class="menu-item" href="' . esc_url( doliconnecturl('doliaccount') ) . '"><i class="fa-solid fa-circle-user fa-fw" aria-hidden="true"></i> ' . esc_html__( 'My account', 'ptibogxivtheme' ) . '</a>';
            $dolibarr_user = doliConnect( 'user', wp_get_current_user() );
            if ( isset( $dolibarr_user->id, $dolibarr_user->dolibarr_url ) && $dolibarr_user->id > 0 ) {
            	$html .= '<hr class="menu-divider">
                <a class="menu-item" href="' . esc_url( $dolibarr_user->dolibarr_url ) . '" rel="noopener" title="' . esc_attr__( 'Dolibarr', 'ptibogxivtheme' ) . '" target="_dolibarr"><i class="fa-brands fa-dolibarr fa-fw"></i> ' . esc_html__( 'Dolibarr', 'ptibogxivtheme' ) . '</a>';
            }
            if ( ( empty(get_theme_mod( 'ptibogxivtheme_adminbar')) && current_user_can( 'edit_posts' )) || ( !empty(get_theme_mod( 'ptibogxivtheme_adminbar')) && current_user_can( 'edit_posts') && wp_get_current_user()->show_admin_bar_front == 'false' ) ) {
                $html .= '<hr class="menu-divider">
                <a class="menu-item" href="' . esc_url( admin_url('index.php') ) . '"><i class="fa-solid fa-cogs fa-fw" aria-hidden="true"></i> ' . esc_html__( 'Administration', 'ptibogxivtheme' ) . '</a>';
            }
            $html .= '<hr class="menu-divider">';
            $html .= '<a class="menu-item" href="' . esc_url( wp_logout_url( $redirect_to ) ) . '"><i class="fa-solid fa-right-from-bracket fa-fw" aria-hidden="true"></i> ' . esc_html__( 'Logout', 'ptibogxivtheme' ) . '</a>';
            $html .= '</div></li>';
     	}
	return $html;
	}

	function ptibogxivtheme_NavbarTopBg() {
		$navbar_color = get_theme_mod( 'ptibogxivtheme_navbar_color', 'bg-1' );
		$allowed_colors = array( 'bg-1', 'bg-black', 'bg-primary', 'bg-secondary', 'bg-info', 'bg-success', 'bg-warning', 'bg-danger' );

		return in_array( $navbar_color, $allowed_colors, true ) ? $navbar_color : 'bg-1';
	}

	function ptibogxivtheme_NavbarTopFg() {
		$foregrounds = array(
			'bg-1'         => 'fg-body',
			'bg-black'     => 'fg-body',
			'bg-primary'   => 'fg-contrast-primary',
			'bg-secondary' => 'fg-contrast-secondary',
			'bg-info'      => 'fg-contrast-info',
			'bg-success'   => 'fg-contrast-success',
			'bg-warning'   => 'fg-contrast-warning',
			'bg-danger'    => 'fg-contrast-danger',
		);

		return $foregrounds[ ptibogxivtheme_NavbarTopBg() ];
	}

	function ptibogxivtheme_NavbarTopTheme() {
		return 'bg-black' === ptibogxivtheme_NavbarTopBg() ? 'dark' : 'light';
	}

	function ptibogxivtheme_time_ago( $time, $format = '' ) {
		$post_id = get_the_ID();

		if ( ! $post_id || get_post_type( $post_id ) !== 'post' ) {
			return $time;
		}

		$post_time    = get_post_time( 'U', true, $post_id );
		$current_time = current_time( 'timestamp', true );
		$since        = $current_time - $post_time;

		if ( $since < 0 ) {
			return esc_html__( 'sometime', 'ptibogxivtheme' );
		}

		$duration = human_time_diff( $post_time, $current_time );
		return sprintf( esc_html__( '%s ago', 'ptibogxivtheme' ), $duration );
	}
	add_filter( 'the_time', 'ptibogxivtheme_time_ago', 10, 2 );
}