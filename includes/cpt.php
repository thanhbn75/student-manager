<?php
if (!defined('ABSPATH')) exit;
function sm_change_title_placeholder($title) {
    $screen = get_current_screen();

    if ($screen->post_type == 'student') {
        $title = 'Nhập tên sinh viên';
    }

    return $title;
}
add_filter('enter_title_here', 'sm_change_title_placeholder');
function sm_register_student_cpt() {
    $labels = array(
        'name' => 'Sinh viên',
        'singular_name' => 'Sinh viên',
        'add_new' => 'Thêm sinh viên',
        'add_new_item' => 'Thêm sinh viên',
        'edit_item' => 'Chỉnh sửa sinh viên',
        'new_item' => 'Sinh viên mới',
        'view_item' => 'Xem sinh viên',
        'search_items' => 'Tìm sinh viên',
        'not_found' => 'Không có sinh viên nào',
        'menu_name' => 'Sinh viên',
    );

    register_post_type('student', array(
        'labels' => $labels,
        'public' => true,
        'menu_icon' => 'dashicons-id',
        'supports' => array('title', 'editor'),
        'has_archive' => true
    ));
}
add_action('init', 'sm_register_student_cpt');