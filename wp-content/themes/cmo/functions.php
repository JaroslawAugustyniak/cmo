<?php
/**
 * cmo functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package cmo
 */
add_filter('show_admin_bar', '__return_false');
if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.7' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */

function get_post_by_slug_and_type($slug, $post_type = 'post') {
    $post = get_page_by_path($slug, OBJECT, $post_type);

    if ($post instanceof WP_Post) {
        return $post;
    }

    return null;
}


function displayAcfSvg($name, $postId = false){
	
	$field = get_field($name, $postId);

	if($field){
		$fileArr = explode('uploads', $field['url']); 
		$file = isset($fileArr[1]) ? $fileArr[1] : false;


		if($file){
			include (wp_upload_dir()['basedir'].$file);
		}
	}
}


function displayImage($path, $class=''){
	// echo $path;
	$dir = wp_upload_dir()['basedir'];
	
	$pathArr = explode('wp-content/uploads', $path);
	$dir .= $pathArr[1];
	
	$pathinfo = pathinfo($dir);

	$dir .= '.webp';

	// die();
	// if(file_exists($dir)){
	// 	echo '<picture>
	// 			<source srcset="'.$path.'.webp" type="image/webp">
	// 			<source srcset="'.$path.'" type="image/jpeg"> 
	// 			<img src="'.$path.'" class="'.$class.'" loading="lazy" />
	//   		</picture>';
	// }else{
		echo '<img src="'.$path.'" class="'.$class.'" loading="lazy"/>';
	// }
}

function displayAcfSvgFromPath($path){
	
	if($path){
		$fileArr = explode('uploads', $path); 
		$file = isset($fileArr[1]) ? $fileArr[1] : false;


		if($file){
			include (wp_upload_dir()['basedir'].$file);
		}
	}
}

function getParent(){
	$current_language = pll_current_language();
	$parent_id = 0;
	global $post;
	
	if ( $post->post_type == 'badania_diag' ) {
		$parent_id = $current_language=='pl' ? 36 : 530;
    }

	if ( $post->post_type == 'poz' ) {
		$parent_id = $current_language=='pl' ? 30 : 424;
    }

	if ( $post->post_type == 'stom' ) {
		$parent_id = $current_language=='pl' ? 32 : 514;
    }

	if ( $post->post_type == 'specialist' ) {
		$parent_id = $current_language=='pl' ? 28 : 409;
    }
	if ( $post->post_type == 'team' ) {
		$parent_id = $current_language=='pl' ? 438 : 440;
    }
	if ( $post->post_type == 'ginecologia' ) {
		$parent_id = $current_language=='pl' ? 446 : 640;
    }	
	if ( $post->post_type == 'gin_badanie' ) {
		$parent_id = $current_language=='pl' ? 446 : 640;
    }	


	if ( $post->ID == 682 || $post->ID == 4071 ) {
		$parent_id = $current_language=='pl' ? 446 : 640;
    }	
	
	$parent = [];
	if($parent_id)
		$parent = get_post($parent_id);



	return $parent;

}

add_filter( 'wpseo_breadcrumb_links', 'wpse_100012_override_yoast_breadcrumb_trail' );
function wpse_100012_override_yoast_breadcrumb_trail( $links ) {
    global $post;
	// pr($post); die;
	$current_language = pll_current_language();

	$parent = getParent();

	if($parent){
    
		$breadcrumb[] = array(
			'url' => get_permalink( $parent->ID ),
			'text' => $parent->post_title,
		);

		array_splice( $links, 1, -2, $breadcrumb );
	}

    return $links;
}

function pr($data){
	echo '<pre>';
	print_r($data);
	echo '</pre>';
}


function cmo_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on cmo, use a find and replace
		* to change 'cmo' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'cmo', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'cmo' ),
			'footer-1' => esc_html__( 'Footer', 'cmo' ),			
		)
	);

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
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'cmo_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'cmo_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function cmo_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'cmo_content_width', 640 );
}
add_action( 'after_setup_theme', 'cmo_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function cmo_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'cmo' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'cmo' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'cmo_widgets_init' );

add_post_type_support( 'page', 'excerpt' );

function mytheme_custom_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'mytheme_custom_excerpt_length', 999 );

// define the wpcf7_is_tel callback 
function custom_filter_wpcf7_is_tel( $result, $tel ) { 
	$result = preg_match( '/^(?:0)\d{9}+$/', $tel );
	return $result; 
  }
  add_filter( 'wpcf7_is_tel', 'custom_filter_wpcf7_is_tel', 10, 2 );

/**
 * Enqueue scripts and styles.
 */
function maxString($str, $max){
	if(strlen($str) > $max){
		return substr($str, 0, $max) . '...';	
	}
	return $str;
}

function cmo_scripts() {
	wp_enqueue_style( 'cmo-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'cmo-style', 'rtl', 'replace' );

	wp_enqueue_script( 'cmo-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	if($_SERVER['HTTP_HOST'] == 'cmo.localhost'){
		wp_enqueue_script('cmo-main-js', 'http://cmo.localhost:8080/js/main.min.js', array(), _S_VERSION, true);
	}else{
		wp_enqueue_style('cmo-main-style', get_template_directory_uri() . '/assets/styles/main.min.css', array(), _S_VERSION);
		wp_enqueue_script('cmo-main-js', get_template_directory_uri() . '/assets/js/main.min.js', array(), _S_VERSION, true);
	}
}
add_action( 'wp_enqueue_scripts', 'cmo_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Dokleja formy przyjęć (NFZ / Prywatnie) do tytułu strony poradni,
 * np. "Ginekologia – NFZ i Prywatnie - Nazwa strony".
 */
function cmo_specialist_title_admission_types( $title ) {
	if ( ! is_singular( 'specialist' ) ) {
		return $title;
	}

	$post_id = get_queried_object_id();
	$is_en   = function_exists( 'pll_current_language' ) && pll_current_language() === 'en';
	$types   = array();

	if ( get_field( 'is_nfz', $post_id ) ) {
		$types[] = 'NFZ';
	}
	if ( get_field( 'is_pln', $post_id ) ) {
		$types[] = $is_en ? 'Private' : 'Prywatnie';
	}
	if ( ! $types ) {
		return $title;
	}

	$info = ' – ' . implode( $is_en ? ' and ' : ' i ', $types );

	// Wstawia przed ostatnim separatorem (czyli przed nazwą strony).
	if ( preg_match( '/^(.*)(\s[-–—|•·]\s.*)$/u', $title, $m ) ) {
		return $m[1] . $info . $m[2];
	}

	return $title . $info;
}
add_filter( 'wpseo_title', 'cmo_specialist_title_admission_types' );
add_filter( 'wpseo_opengraph_title', 'cmo_specialist_title_admission_types' );

/**
 * Dane strukturalne schema.org (SEO).
 */
require get_template_directory() . '/inc/schema.php';





/*******artykuły blogowe - filtrowanie stron w celu możliwośći dodania artykułu do Stomatologii lub Rehabilitacji */
// Pole "Dotyczy" w artykule: poradnie + strony Stomatologia i Rehabilitacja.
add_filter( 'acf/fields/post_object/query/name=kategoria_artykulu__specjalistyka', function ( $args ) {
	$specialists = get_posts( array(
		'post_type'   => 'specialist',
		'numberposts' => -1,
		'fields'      => 'ids',
	) );

	// 32 - Stomatologia, 514 - Dentistry, 34 - Rehabilitacja
	$args['post__in'] = array_merge( $specialists, array( 32, 34 ) );

	return $args;
} );


/*********Przekierowanie en na PL */

// Wersja angielska wyłączona - stare adresy /en/ prowadzą na stronę główną.
add_action( 'template_redirect', function () {
	$path = wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
	if ( preg_match( '#^/en(/|$)#', $path ) ) {
		// get_option zamiast home_url(): Polylang na /en/ zwraca z home_url() adres /en/ (pętla).
		wp_safe_redirect( trailingslashit( get_option( 'home' ) ), 301 );
		exit;
	}
}, 0 );

/**
 * Okruszki artykułu: Strona główna > Strefa wiedzy > tytuł.
 */
add_filter( 'wpseo_breadcrumb_links', function ( $links ) {
	$hub = is_singular( 'article' ) ? get_page_by_path( 'strefa-wiedzy' ) : null;
	if ( ! $hub ) {
		return $links;
	}

	array_splice(
		$links,
		-1,
		0,
		array(
			array(
				'url'  => get_permalink( $hub ),
				'text' => get_the_title( $hub ),
			),
		)
	);

	return $links;
} );

/**
 * Przekierowania 301 starych adresów.
 */
require get_template_directory() . '/inc/redirects.php';
