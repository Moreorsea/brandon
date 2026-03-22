<?php
  define("B_THEME_ROOT", get_template_directory_uri());
  define("B_JS_DIR", B_THEME_ROOT . "/js");
  define("B_CSS_DIR", B_THEME_ROOT . "/css");
  define("B_IMG_DIR", B_THEME_ROOT . "/img");

  add_action('wp_enqueue_scripts', 'up_style');
  add_action('after_setup_theme', 'theme_register_nav_menu');

  function up_style() {
    wp_enqueue_style('bootstrap', B_CSS_DIR . '/bootstrap/bootstrap.min.css');
    wp_enqueue_style('main', B_CSS_DIR . '/style.css', array(), filemtime( get_template_directory() . '/style.css' ));
    wp_enqueue_style('custom', B_CSS_DIR . '/custom.css');
    wp_enqueue_style('mediacss', B_CSS_DIR . '/media.css');
    wp_enqueue_style('fonts', B_CSS_DIR . '/fonts.min.css');
    wp_enqueue_style('animate', B_CSS_DIR . '/animate/animate.css');
    wp_enqueue_style('font-awesome', B_CSS_DIR . '/font-awesome/font-awesome.css');
    wp_enqueue_style('magnific-popup', B_CSS_DIR . '/magnific-popup/magnific-popup.css');
    wp_enqueue_style('owl.carousel', B_CSS_DIR . '/owl.carousel/owl.carousel.min.css');
    wp_enqueue_style('owl.carousel.default', B_CSS_DIR . '/owl.carousel/owl.theme.default.min.css');
// переопределить "родную" версию jquery
    wp_deregister_script("jquery");

    wp_enqueue_script('jquery', B_JS_DIR . '/jquery/jquery.min.js');
    wp_enqueue_script('bootstrap', B_JS_DIR . '/bootstrap/bootstrap.js');
    wp_enqueue_script('magnificPopup', B_JS_DIR . '/magnific-popup/magnific-popup.min.js');
    wp_enqueue_script('parallax', B_JS_DIR . '/parallax/parallax.min.js');
    wp_enqueue_script('pageScrollToId', B_JS_DIR . '/page-scroll-to-id/jquery.malihu.PageScroll2id.js');
    wp_enqueue_script('wow', B_JS_DIR . '/wow/wow.min.js', array(), filemtime( get_template_directory() . '/js/wow/wow.min.js' ), true);
    wp_enqueue_script('isotope', B_JS_DIR . '/isotope/isotope.pkgd.min.js');
    wp_enqueue_script('countUp', B_JS_DIR . '/countUp/jquery.countup.min.js');
    wp_enqueue_script('waypoints', B_JS_DIR . '/waypoints/jquery.waypoints.min.js');
    wp_enqueue_script('html5shiv-master', B_JS_DIR . '/html5shiv-master/html5shiv.js');
    wp_enqueue_script('functions', B_JS_DIR . '/functions.js');
    wp_enqueue_script('custom', B_JS_DIR . '/custom/custom.js', array(), filemtime(get_template_directory() . '/js/custom/custom.js'), true);
    wp_enqueue_script('send', B_JS_DIR . '/send.js');
  }

  function theme_register_nav_menu() {
    register_nav_menu('primary', 'Menu');
  }

  add_theme_support('custom_logo',
    array(
      'height' => 60,
      'width' => 60,
      'flex-height' => false,
      'flex-width' => false,
    )
  );

  add_theme_support( 'custom-header', array(
    'default-image' => get_template_directory_uri() . '/img/first_screen_bg.jpg',
    'uploads' => true
  ));

//   add_action( 'init', 'register_post_types' );

// function register_post_types(){
// 	register_post_type( 'hello', [
// 		'label'  => null,
// 		'labels' => [
// 			'name'               => 'Приветствие', // основное название для типа записи
// 			'singular_name'      => 'Приветствие', // название для одной записи этого типа
// 			'add_new'            => 'Добавить приветствие', // для добавления новой записи
// 			'add_new_item'       => 'Добавление приветствия', // заголовка у вновь создаваемой записи в админ-панели.
// 			'edit_item'          => 'Редактирование приветствия', // для редактирования типа записи
// 			'new_item'           => 'Новое приветствие', // текст новой записи
// 			'view_item'          => 'Смотреть приветствие', // для просмотра записи этого типа.
// 			'search_items'       => 'Искать приветствие', // для поиска по этим типам записи
// 			'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
// 			'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
// 			'parent_item_colon'  => '', // для родителей (у древовидных типов)
// 			'menu_name'          => 'Приветствие в баннере', // название меню
// 		],
// 		'public'                 => false,
// 		'show_ui'             => true, // зависит от public
// 		'menu_icon'           => 'dashicons-format-status',
// 		'supports'            => [ 'title', 'editor' ], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
// 	] );
//   // var_dump(getHello());
//   }

  add_action( 'widgets_init', 'register_my_widgets' );
  function register_my_widgets(){

	  register_sidebar( array(
		  'name'          => 'Right sidebar',
		  'id'            => "sidebar-right",
		  'description'   => 'Description',
      'before_widget' => '<div class="widget %2$s">',
      'after_widget' => '</div><div class="space x-small"></div>',
      'before_title' => '<h5 class="blog-text-uppercase">',
      'after_title' => '</h5>',
	  ) );
  }

  add_filter('get_search_form', 'load_custom_search_form', 999);

function load_custom_search_form($form) {
    // Получаем путь к файлу
    $template_path = locate_template('searchform.php');

    if (!empty($template_path)) {
        ob_start();
        load_template($template_path, false);
        return ob_get_clean();
    }

    return $form;
}

// if( function_exists('acf_add_options_page') ) {

//   acf_add_options_page(array(
//       'page_title'    => 'Основные настройки',
//       'menu_title'    => 'Настройки темы',
//       'menu_slug'     => 'theme-general-settings',
//       'capability'    => 'edit_posts',
//       'redirect'      => false
//   ));

// }

add_action('admin_enqueue_scripts', 'enqueue_bootstrap_in_admin');
function enqueue_bootstrap_in_admin() {
    wp_enqueue_style('bootstrap-admin', B_CSS_DIR . '/bootstrap/bootstrap.min.css');
}

add_action('acf/init', 'my_register_acf_blocks');
function my_register_acf_blocks() {
    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'my_custom_hero', // Уникальное имя (только латиница)
            'title'             => 'Мой крутой баннер', // Название в админке
            'description'       => 'Описание блока.',
            'render_template'   => 'blocks/block-title/template.php', // Путь к файлу верстки
            'category'          => 'formatting', // Категория в списке блоков
            'icon'              => 'admin-comments', // Иконка
            'keywords'          => array( 'banner', 'hero' ),
            'enqueue_style'     => get_template_directory_uri() . '/blocks/block-title/style.css',
            'enqueue_assets'    => function() {
              if ( is_admin() ) {
                  wp_enqueue_style(
                      'my-block-admin-css',
                      get_template_directory_uri() . '/blocks/block-title/admin-style.css'
                  );
              }
          },
        ));
    }
}

add_action('acf/init', 'my_register_acf_blocks1');
function my_register_acf_blocks1() {
    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'my_block-about', // Уникальное имя (только латиница)
            'title'             => 'Мой блок "О нас"', // Название в админке
            'description'       => 'Описание блока.',
            'render_template'   => 'blocks/block-about/template.php', // Путь к файлу верстки
            'category'          => 'formatting', // Категория в списке блоков
            'icon'              => 'admin-comments', // Иконка
            'keywords'          => array( 'banner', 'hero' ),
            'enqueue_style'     => get_template_directory_uri() . '/blocks/block-about/style.css',
            'enqueue_assets'    => function() {
              if ( is_admin() ) {
                  wp_enqueue_style(
                      'my-block-admin-css',
                      get_template_directory_uri() . '/blocks/block-about/style.css'
                  );
              }
          },
        ));
    }
}

add_theme_support( 'html5', array( 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script' ) );
add_theme_support( 'comment-form' );
add_theme_support( 'comment-list' );
add_theme_support( 'avatars' );

require_once get_template_directory() . '/includes/custom-rest-endpoints.php';
?>