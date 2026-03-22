<?php
/**
 * Кастомные REST эндпоинты для Brandon
 */

add_action('rest_api_init', function () {
    // GET /wp-json/brandon/v1/portfolio — список портфолио
    register_rest_route('brandon/v1', '/portfolio', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'get_portfolio',
        'permission_callback' => '__return_true',
        'args'                => [
            'per_page' => [
                'default'           => 10,
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
            ],
            'page' => [
                'default'           => 1,
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
            ],
            // Новый параметр: массив slug тегов (post_tag) для фильтрации (AND)
            'tag_slugs' => [
                'description'       => 'Массив slug тегов (меток) для фильтрации портфолио (AND)',
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default'           => [],
                // Для Swagger/Postman: выпадающий список возможных значений (динамически генерируем все slug тегов)
                'enum'              => get_all_tag_slugs(), // ← функция ниже
            ],
        ],
    ]);

    // POST /wp-json/brandon/v1/portfolio — тестовый
    register_rest_route('brandon/v1', '/portfolio', [
        'methods'             => WP_REST_Server::CREATABLE,
        'callback'            => function (WP_REST_Request $request) {
            $data = $request->get_json_params();
            return rest_ensure_response([
                'status'   => 'ok',
                'received' => $data,
                'message'  => 'Данные успешно получены',
            ]);
        },
        'permission_callback' => function () {
            return current_user_can('edit_posts');
        },
    ]);

    // GET /wp-json/brandon/v1/categories — список категорий
    register_rest_route('brandon/v1', '/categories', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'brandon_get_categories',
        'permission_callback' => '__return_true',
        'args'                => [
            'per_page' => [
                'default'           => 10,
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
            ],
            'page' => [
                'default'           => 1,
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
            ],
            'search' => [
                'type'              => 'string',
                'default'           => '',
                'sanitize_callback' => 'sanitize_text_field',
            ],
        ],
    ]);

    register_rest_route('brandon/v1', '/works', [
        'methods' => WP_REST_Server::CREATABLE,
        'callback' => function (WP_REST_Request $request) {
            $params = $request->get_body_params();

            // if (empty($params['title'])) {
            //     return new WP_REST_Response([
            //         'code'    => 'missing_title',
            //         'message' => 'Поле title обязательно',
            //     ], 400);
            // }

            $post_data = [
                'post_type'    => 'work',
                'post_title'   => sanitize_text_field($params['title']),
                'post_content' => wp_kses_post($params['content'] ?? ''),
                'post_excerpt' => sanitize_textarea_field($params['excerpt'] ?? ''),
                'post_status'  => in_array($params['status'] ?? 'draft', ['draft', 'publish', 'pending'])
                    ? $params['status']
                    : 'draft',
                'post_author'  => get_current_user_id() ?: 1,  // fallback на admin если никто не авторизован
            ];

            $post_id = wp_insert_post($post_data, true);

            if (is_wp_error($post_id)) {
                return new WP_REST_Response([
                    'code'    => 'creation_failed',
                    'message' => $post_id->get_error_message(),
                ], 500);
            }

            $created = get_post($post_id);

            return rest_ensure_response([
                'id'      => $post_id,
                'title'   => $created->post_title,
                'status'  => $created->post_status,
                'link'    => get_permalink($post_id),
                'edit_link' => get_edit_post_link($post_id, ''),
                'message' => 'Работа успешно создана. ACF-блоки можно заполнить в админке.',
            ]);
        },
        'permission_callback' => function () {
            return current_user_can('edit_posts');  // или 'publish_posts' если хочешь сразу публиковать
        },
        'args'                => [  // ← опционально: валидация самых важных полей
            'title' => [
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
            ],
            'status' => [
                'type'              => 'string',
                'default'           => 'draft',
                'enum'              => ['draft', 'publish', 'pending'],
            ],
            // Можно добавить другие обязательные поля
        ],
    ]);
});

function get_all_tag_slugs() {
    $tags = get_tags([
        'hide_empty' => false,
        'fields'     => 'slugs',
    ]);
    return is_array($tags) ? $tags : [];
}

/**
 * Получение записей CPT portfolio с ACF-полями, блоками и привязанными тегами
 */
function get_portfolio(WP_REST_Request $request) {
    $per_page = (int) ($request->get_param('per_page') ?: 10);
    $page     = (int) ($request->get_param('page') ?: 1);
    $tag_slug  = trim($request->get_param('tag_slug') ?? '');

    $args = [
        'post_type'      => 'portfolio',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    if ($tag_slug !== '') {
        $args['tax_query'] = [
            [
                'taxonomy' => 'post_tag',
                'field'    => 'slug',
                'terms'    => $tag_slug,
            ],
        ];
    }

    $query = new WP_Query($args);

    if (!$query->have_posts()) {
        return rest_ensure_response([
            'items'        => [],
            'total'        => 0,
            'pages'        => 0,
            'current_page' => $page,
        ]);
    }

    $items = [];

    while ($query->have_posts()) {
        $query->the_post();
        $post_id = get_the_ID();

        // Обычные ACF-поля
        $acf_fields = get_fields($post_id) ?: [];

        // ACF-блоки (Flexible Content / Repeater)
        $acf_blocks = [];
        if (have_rows('portfolio', $post_id)) { // ← проверьте имя вашей группы блоков!
            while (have_rows('portfolio', $post_id)) {
                the_row();
                $block_type = get_row_layout();

                $block_data = [
                    'type' => $block_type,
                ];

                if ($block_type === 'portfolio_card') {
                    $block_data['image']       = get_sub_field('image');
                    $block_data['title']       = get_sub_field('title');
                    $block_data['description'] = get_sub_field('description');
                    // Добавьте другие поля вашего блока
                }

                $acf_blocks[] = $block_data;
            }
        }

        // Получаем привязанные теги (метки)
        $tags = [];
        $post_tags = get_the_tags($post_id); // возвращает массив объектов WP_Term

        if ($post_tags && !is_wp_error($post_tags)) {
            foreach ($post_tags as $tag) {
                $tags[] = [
                    'id'          => $tag->term_id,
                    'name'        => $tag->name,
                    'slug'        => $tag->slug,
                    'description' => $tag->description,
                    'count'       => (int) $tag->count,
                    'link'        => get_tag_link($tag->term_id),
                    // Если у тегов есть ACF-поля
                    'color'       => get_term_meta($tag->term_id, 'tag_color', true) ?: '',
                ];
            }
        }

        $items[] = [
            'id'           => $post_id,
            'title'        => get_the_title(),
            'slug'         => get_post_field('post_name', $post_id),
            'excerpt'      => get_the_excerpt(),
            'date'         => get_the_date('c'),
            'permalink'    => get_permalink(),
            'acf_fields'   => $acf_fields,
            'acf_blocks'   => $acf_blocks,
            'thumbnail'    => get_the_post_thumbnail_url($post_id, 'medium'),
            'tags'         => $tags,  // ← вот новые данные с метками
        ];
    }

    wp_reset_postdata();

    return rest_ensure_response([
        'items'        => $items,
        'total'        => (int) $query->found_posts,
        'pages'        => (int) $query->max_num_pages,
        'current_page' => $page,
    ]);
}

/**
 * Получение списка категорий (рубрик) WordPress
 */
function brandon_get_categories(WP_REST_Request $request) {
    $per_page = (int) ($request->get_param('per_page') ?: 10);
    $page     = (int) ($request->get_param('page') ?: 1);
    $search   = sanitize_text_field($request->get_param('search') ?: '');

    $args = [
        'taxonomy'   => 'post_tag',        // встроенные категории постов
        'hide_empty' => false,             // показывать пустые категории
        'number'     => $per_page,
        'offset'     => ($page - 1) * $per_page,
        'orderby'    => 'name',            // можно 'count', 'term_id', 'slug'
        'order'      => 'ASC',
        'search'     => $search,
        'fields'     => 'all',
    ];

    $terms_query = new WP_Term_Query($args);
    $categories  = $terms_query->get_terms();

    if (empty($categories)) {
        return rest_ensure_response([
            'items'        => [],
            'total'        => 0,
            'pages'        => 0,
            'current_page' => $page,
        ]);
    }

    $items = [];

    foreach ($categories as $term) {
        $items[] = [
            'id'          => $term->term_id,
            'name'        => $term->name,
            'slug'        => $term->slug,
            'description' => $term->description,
            'count'       => (int) $term->count,
            'parent'      => (int) $term->parent,
            'link'        => get_term_link($term),
            // Пример ACF-поля для категории
            'color'       => get_term_meta($term->term_id, 'category_color', true) ?: '',
            'image'       => get_term_meta($term->term_id, 'category_image', true) ?: '',
        ];
    }

    // Подсчёт общего количества категорий (для пагинации)
    $total_args = $args;
    unset($total_args['number'], $total_args['offset']);
    $total = wp_count_terms($total_args);

    return rest_ensure_response([
        'items'        => $items,
        'total'        => (int) $total,
        'pages'        => (int) ceil($total / $per_page),
        'current_page' => $page,
    ]);
}
