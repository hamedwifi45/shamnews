<?php
/**
 * SHAMNEWS functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package SHAMNEWS
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function shamnews_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on SHAMNEWS, use a find and replace
		* to change 'shamnews' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'shamnews', get_template_directory() . '/languages' );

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
			'menu-1' => esc_html__( 'Primary', 'shamnews' ),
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
			'shamnews_custom_background_args',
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
add_action( 'after_setup_theme', 'shamnews_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function shamnews_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'shamnews_content_width', 640 );
}
add_action( 'after_setup_theme', 'shamnews_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function shamnews_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'shamnews' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'shamnews' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'shamnews_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function shamnews_scripts() {
	wp_enqueue_style( 'shamnews-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'shamnews-style', 'rtl', 'replace' );

	wp_enqueue_script( 'shamnews-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'shamnews_scripts' );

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

// .........................................................................................-->

function shamnews_enqueue_styles() {
	wp_enqueue_style( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css', array(), '8.0.0' );
	wp_enqueue_style( 'bootstrap_style', 'https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.rtl.min.css', array(), '5.2.3' );
	wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css', array(), '6.2.1' );
	wp_enqueue_style( 'font-awesome-5', 'https://use.fontawesome.com/releases/v5.15.4/css/all.css', array(), '6.2.1' );
	wp_enqueue_style( 'style', get_template_directory_uri(). '/css/style.css', array(),rand(10 , 9999),'all' );
	wp_enqueue_style( 'article-style', get_template_directory_uri(). '/css/article.css', array(),rand(10 , 9999),'all' );
	wp_enqueue_style( 'search-style', get_template_directory_uri(). '/css/search.css', array(),rand(10 , 9999),'all' );
}
add_action('wp_enqueue_scripts', 'shamnews_enqueue_styles');

function shamnews_enqueue_scripts() {
	wp_enqueue_script( 'JQuery', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js', array(), '3.0.0', true );
	wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', array(), '8.0.0', true );
	wp_enqueue_script( 'popper-js', 'https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js', array(), '2.11.6', true );
	wp_enqueue_script( 'bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js', array(), '5.2.3', true );
	wp_enqueue_script( 'script', get_template_directory_uri() . '/js/index.js', array(), rand(10 , 9999), true );
};

add_action('wp_enqueue_scripts', 'shamnews_enqueue_scripts');

function insert_category(){
	$categories = array('رياضة', 'تكنولوجيا', 'اقتصاد', 'سياسة', 'صحة', 'ثقافة', 'منوعات');
	$slug = array('sports', 'technology', 'economy', 'politics', 'health', 'culture', 'varieties');
	for($i=0; $i < count($categories); $i++){
		
			wp_insert_term(
				$categories[$i],
				'category',
				array(
					'description' => '',
					'slug' => $slug[$i]
				)
			);
		
	}
}
add_action('after_setup_theme', 'insert_category');


function set_default_category($post_id , $post) {
	if('publish' === $post->post_status) {
		$default = array('category' => array('sports'));
		$taxonomy = get_object_taxonomies( $post->post_type );
		foreach ( $taxonomy as $tax ) {
			$terms = wp_get_post_terms( $post_id, $tax );
			if ( empty( $terms ) && array_key_exists( $tax, $default ) ) {
				wp_set_post_terms( $post_id, $default[ $tax ], $tax );
			}
		}
	}
}
add_action( 'save_post', 'set_default_category', 10, 2 );

function wpnews_register_front_position(){
	$labels = array(
		'name'                  => _x( 'موقع العرض', 'taxononmy general name' ),
		'singular_name'         => _x( 'موقع العرض', 'taxononmy singular name'),
		'search_items'          => __( 'بحث في موقع العرض' ),
		'all_items'             => __( 'جميع مواقع العرض' ),
		'parent_item'           => __( 'موقع العرض الأصل' ),
		'parent_item_colon'     => __( 'موقع العرض الأصل:' ),
		'edit_item'             => __( 'تعديل موقع العرض' ),
		'update_item'           => __( 'تحديث موقع العرض' ),
		'add_new_item'          => __( 'إضافة موقع عرض جديد' ),
		'new_item_name'         => __( 'اسم موقع العرض الجديد' ),
		'menu_name'             => __( 'موقع العرض' ),
	);
	$args = array(
		'hierarchical'          => true,
		'labels'                => $labels,
		'show_ui'               => true,
		'show_admin_column'     => true,
		'query_var'             => true,
		'rewrite'               => array( 'slug' => 'front_position' ),
		'show_in_rest'          => true,
	);
	register_taxonomy( 'front_position', array( 'post' ), $args );
	
}
add_action( 'init', 'wpnews_register_front_position' );

function wpnews_insert_taxonomy_front_position(){

	wp_insert_term(
		'الاخبار الامامية',
		'front_position',
		array(
			'description' => 'المقالات التي ستظهر في الصفحة الرئيسية',
			'slug' => 'front_news'
		)
	);
	wp_insert_term(
		'اخبار الرأس',
		'front_position',
		array(
			'description' => 'المقالات التي ستظهر في الرأس',
			'slug' => 'head_news'
		)
	);
	wp_insert_term(
	'اخبار الدوار',
	'front_position',
	array(
		'description' => 'المقالات التي ستظهر في الدوار',
		'slug' => 'image_slider'
	)
);
}
add_action( 'init', 'wpnews_insert_taxonomy_front_position' );


function set_default_position($post_id , $post) {
	if('publish' === $post->post_status) {
		$default = array('front_position' => array('front_news'));
		$taxonomy = get_object_taxonomies( $post->post_type );
		foreach ( $taxonomy as $tax ) {
			$terms = wp_get_post_terms( $post_id, $tax );
			if ( empty( $terms ) && array_key_exists( $tax, $default ) ) {
				$term = get_term_by( 'slug', 'front_news', 'front_position' );
				if ( $term ) {
    				wp_set_post_terms( $post_id, array( $term->term_id ), 'front_position' );
				}
			}
		}
	}
}
add_action( 'save_post', 'set_default_position', 10, 2 );


function my_custom_menu(){
	register_nav_menu('my-custom-menu',__( 'My Custom Menu' ));
}
add_action('init', 'my_custom_menu');

function shamnews_search_form( $form ) {
	$form = '<form class="d-flex" mrthod="get" action="'. home_url() .'" role="search">
                  <input name="s" class="form-control me-2"  value="'. get_search_query().'" type="search" 
				  placeholder="أبحث .. " 
				  aria-label="Search">
				  <button type="submit" class="search-icon border-0 bg-white">
				  	<span class="icon"><i class="fa-solid fa-magnifying-glass"></i></span>
				  </button>
                </form>';

	return $form;
}
add_filter( 'get_search_form', 'shamnews_search_form' );

function custom_search_pagination($query) {
    if ($query->is_search && $query->is_main_query()) {
        $query->set('posts_per_page', 4); // عدد النتائج في كل صفحة
    }
}
add_action('pre_get_posts', 'custom_search_pagination');

function setPostViews($postID) {
	$count_key = 'post_v_count';
	$count = get_post_meta($postID, $count_key, true);
	if($count==''){
		$count = 0;
		add_post_meta($postID, $count_key, '1');
	}else{
		$count++;
		update_post_meta($postID, $count_key, $count);
	}
}
function getPostViews($postID) {
	$count_key = 'post_v_count';
	$count = get_post_meta($postID, $count_key, true);
	if($count==''){
		// $count = 0;
		add_post_meta($postID, $count_key, '1');
		return "0 View";
	}
	return $count;
}

function init_widget($id){
	register_sidebar(array(
		'name' => 'من نحن',
		'id' => 'who_we_are',
		'before_widget' => '',
		'after_widget' => '',
		'before_title' => '<h3 class="footer_title widget-title mb-3">',
		'after_title' => '</h3>',
	));
	register_sidebar(array(
		'name' => 'تواصل معنا',
		'id' => 'connect',
		'before_widget' => '',
		'after_widget' => '',
		'before_title' => '<h3 class="footer_title widget-title mb-3">',
		'after_title' => '</h3>',
	));
	register_sidebar(array(
		'name' => 'وسائل التواصل الاجتماعي',
		'id' => 'communication',
		'before_widget' => '',
		'after_widget' => '',
		'before_title' => '<h3 class="footer_title widget-title mb-3">',
		'after_title' => '</h3>',
	));
	register_sidebar(array(
		'name' => 'تابعنا على',
		'id' => 'social_media',
		'before_widget' => '',
		'after_widget' => '',
		'before_title' => '<h3 class="footer_title widget-title mb-3">',
		'after_title' => '</h3>',
	));
}
add_action('widgets_init', 'init_widget');

add_filter('comment_form_logged_in','__return_empty_string');

require get_template_directory() . '/includes/sham_video.php';
require get_template_directory() . '/includes/comment_helper.php';
require get_template_directory() . '/includes/shamN.php';
add_action( 'register_form', function () { ?>
	<div class="user-pass1-wrap">
				<p>
					<label for="pass1"><?php _e( 'Password' ); ?></label>
				</p>

				<div class="wp-pwd">
					<input type="password" name="pass1" id="pass1" class="input password-input" size="24" value="" autocomplete="new-password" spellcheck="false" data-reveal="1" data-pw="<?php echo esc_attr( wp_generate_password( 16 ) ); ?>" aria-describedby="pass-strength-result" />

					<button type="button" class="button button-secondary wp-hide-pw hide-if-no-js" data-toggle="0" aria-label="<?php esc_attr_e( 'Hide password' ); ?>">
						<span class="dashicons dashicons-hidden" aria-hidden="true"></span>
					</button>
					<div id="pass-strength-result" class="hide-if-no-js" aria-live="polite"><?php _e( 'Strength indicator' ); ?></div>
				</div>
				<div class="pw-weak">
					<input type="checkbox" name="pw_weak" id="pw-weak" class="pw-checkbox" />
					<label for="pw-weak"><?php _e( 'Confirm use of weak password' ); ?></label>
				</div>
			</div>
<?php } );

function is_on_registration_page() {
	return $GLOBALS['pagenow'] === 'wp-login.php' && isset( $_REQUEST ['action'] ) && $_REQUEST['action'] === 'register';	
}
add_action( 'login_enqueue_scripts', function() {
	if ( is_on_registration_page() && !wp_script_is('user-profile')  ) {
		wp_enqueue_script( 'user-profile' );
	}
} );
add_filter('random_password', function($password) {
	if ( is_on_registration_page() && !empty( $_POST['pass1'] ) ) {
		$password = $_POST['pass1'];
	}
	return $password;
} );

function auto_login_new_user( $user_id ) {
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id );
	wp_redirect( home_url() );
	exit();
}
add_action( 'user_register', 'auto_login_new_user' );


function remove_admin_bar() {
	if ( ! current_user_can( 'administrator' ) && ! is_admin() ) {
		show_admin_bar( false );
	}
}
add_action( 'after_setup_theme', 'remove_admin_bar' );


function custom_posts_per_page($query){
	if( !is_admin() && $query->is_post_type_archive('shamN') && $query->is_main_query() ){
		// set_query_var('post_type' , 'shamN');
		set_query_var('posts_per_page' , 8);
	}

}
add_action('pre_get_posts' , 'custom_posts_per_page');
function custom_videos_per_page($query){
	if( !is_admin() && $query->is_post_type_archive('sham_video') && $query->is_main_query() ){
		set_query_var('posts_per_page' , 8);
	}

}