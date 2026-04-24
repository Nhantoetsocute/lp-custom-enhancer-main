<?php


// Ngăn chặn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

/**
 * YÊU CẦU 1: Hiển thị thông báo "Học viên mới" (Sử dụng the_content để chống lỗi Theme)
 */
function lp_custom_notification_bar_content( $content ) {
    // Chỉ chèn vào trang chi tiết khóa học
    if ( is_singular( 'lp_course' ) ) {
        if ( is_user_logged_in() ) {
            $current_user = wp_get_current_user();
            $name = esc_html( $current_user->display_name );
            $message = "Chào {$name}, bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?";
            $bg_color = "#4CAF50"; // Màu xanh lá
        } else {
            $message = "Đăng nhập để lưu tiến độ học tập!";
            $bg_color = "#f44336"; // Màu đỏ
        }

        // Tạo cục HTML thanh thông báo
        $bar_html = '<div style="background-color: ' . $bg_color . '; color: #fff; text-align: center; padding: 12px; font-weight: bold; width: 100%; margin-bottom: 25px; border-radius: 5px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">' . $message . '</div>';
        
        // Nhét thanh thông báo lên TRƯỚC nội dung khóa học
        return $bar_html . $content;
    }
    
    return $content;
}
add_filter( 'the_content', 'lp_custom_notification_bar_content' );


/**
 * YÊU CẦU 2: Viết hàm thống kê chi tiết cho từng Khóa học (Shortcode)
 */
function lp_custom_course_info_shortcode( $atts ) {
    // Lấy ID từ shortcode
    $atts = shortcode_atts( array(
        'id' => 0,
    ), $atts );

    $course_id = intval( $atts['id'] );
    if ( ! $course_id ) {
        return '<p style="color:red;">Vui lòng nhập ID khóa học. Ví dụ: [lp_course_info id="123"]</p>';
    }

    $course = learn_press_get_course( $course_id );
    if ( ! $course ) {
        return '<p style="color:red;">Không tìm thấy khóa học.</p>';
    }

    // 1. Số lượng bài học
    $lesson_count = $course->count_items( 'lp_lesson' );
    
    // 2. Tổng thời gian
    $duration = get_post_meta( $course_id, '_lp_duration', true );
    $duration_text = $duration ? $duration : 'Không giới hạn';

    // 3. Trạng thái người dùng
    $user = learn_press_get_current_user();
    $status_text = 'Chưa đăng ký';
    
    if ( $user && ! $user->is_guest() ) {
        if ( $user->has_finished_course( $course_id ) ) {
            $status_text = '<span style="color: green;">Đã hoàn thành</span>';
        } elseif ( $user->has_enrolled_course( $course_id ) ) {
            $status_text = '<span style="color: orange;">Đã đăng ký (Đang học)</span>';
        }
    }

    ob_start();
    ?>
    <div style="border: 2px dashed #ff5722; padding: 15px; border-radius: 8px; margin: 20px 0; max-width: 400px; background-color: #fff9f5;">
        <h4 style="margin-top: 0; color: #ff5722;">Thông tin khóa học</h4>
        <ul style="list-style: none; padding: 0; margin: 0; line-height: 1.8;">
            <li>📚 <strong>Số bài học:</strong> <?php echo esc_html( $lesson_count ); ?></li>
            <li>⏱ <strong>Thời lượng:</strong> <?php echo esc_html( $duration_text ); ?></li>
            <li>🎯 <strong>Trạng thái của bạn:</strong> <?php echo $status_text; ?></li>
        </ul>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'lp_course_info', 'lp_custom_course_info_shortcode' );


/**
 * YÊU CẦU 3: Tùy biến Style (Custom CSS đổi màu nút)
 */
function lp_custom_button_styles() {
    ?>
    <style>
        /* Đổi màu nút Enroll và Finish Course sang màu Cam */
        .learn-press .lp-button.button-enroll-course,
        .learn-press .lp-button.button-finish-course,
        .learn-press form[name="course-enroll"] button,
        .learn-press form[name="course-finish"] button {
            background-color: #ff5722 !important; /* Màu cam đặc trưng */
            color: #ffffff !important;
            border-color: #e64a19 !important;
            border-radius: 5px !important;
            font-weight: bold !important;
        }
        
        .learn-press .lp-button.button-enroll-course:hover,
        .learn-press .lp-button.button-finish-course:hover {
            background-color: #e64a19 !important; /* Đậm hơn khi hover chuột */
        }
    </style>
    <?php
}
add_action( 'wp_head', 'lp_custom_button_styles' );