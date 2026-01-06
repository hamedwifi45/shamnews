<?php
function create_shamN(){
    $labels = array(
        'name' => _x('مقالات الرأي','Sham News Settings', 'shamnews'),
        'singular_name' => _x('مقالة رأي','Sham News Setting', 'shamnews'),
        'menu_name' => _x('مقالات الرأي','Admin Menu Text','shamnews'),
        'name_admin_bar' => _x('مقالات الرأي','Add New on Toolbar','shamnews'),
        'archives' => __('أرشيف مقالات الرأي','shamnews'),
        'attributes' => __('سمات مقالات الرأي','shamnews'),
        'add_new' => __('إضافة جديد','shamnews'),
        'parent_item_colon' => __('مقالة رأي أصلية:','shamnews'),
        'all_items' => __('جميع مقالات الرأي','shamnews'),
        'add_new_item' => __('إضافة مقالة رأي جديدة','shamnews'),
        'edit_item' => __('تعديل مقالة الرأي','shamnews'),
        'update_item' => __('تحديث مقالة الرأي','shamnews'),
        'view_item' => __('عرض مقالة الرأي','shamnews'),
        'view_items' => __('عرض مقالات الرأي','shamnews'),
        'search_items' => __('بحث في مقالات الرأي','shamnews'),
        'not_found' => __('لم يتم العثور على مقالات رأي','shamnews'),
        'new_item' => __('مقالة رأي جديدة','shamnews'),
        'not_found_in_trash' => __('لم يتم العثور على مقالات رأي في سلة المهملات','shamnews'),
        'featured_image' => __('الصورة المميزة','shamnews'),
        'set_featured_image' => __('تعيين الصورة المميزة','shamnews'),
        'remove_featured_image' => __('إزالة الصورة المميزة','shamnews'),
        'use_featured_image' => __('استخدام كصورة مميزة','shamnews'),
        'insert_into_item' => __('إدراج في مقالة الرأي','shamnews'),
        'uploaded_to_this_item' => __('تم التحميل إلى مقالة الرأي هذه','shamnews'),
        'items_list' => __('قائمة مقالات الرأي','shamnews'),
        'items_list_navigation' => __('تنقل قائمة مقالات الرأي','shamnews'),
        'filter_items_list' => __('تصفية قائمة مقالات الرأي','shamnews'),
        'item_published' => __('تم نشر مقالة الرأي','shamnews'),
        'item_published_privately' => __('تم نشر مقالة الرأي بشكل خاص','shamnews'),
        'item_reverted_to_draft' => __('تم إرجاع مقالة الرأي إلى المسودة','shamnews'),
        'item_scheduled' => __('تم جدولة مقالة الرأي','shamnews'),
        'item_updated' => __('تم تحديث مقالة الرأي','shamnews'),
    );
    $args = array(
        'lable' => 'مقالات الرأي',
        'labels' => $labels,
        'description' => 'منشورات مقالات الرأي لموقع شام نيوز',
        'menu_icon' => 'dashicons-book-alt',
        // 'supports' => array('title','editor','author','thumbnail','comments'),
        'public' => true,
        'publicly_queryable' => true, 
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'query_var' => true,
        'rewrite' => array('slug' => 'shamN'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
       'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'exclude_from_search' => false,
    
        'supports' => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments'),
        // 'taxonomies' => array('category'),
        'show_in_rest' => true,
    );
    register_post_type('shamN',$args);


}
add_action('init','create_shamN');















?>