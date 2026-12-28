<?php

defined('SYSPATH') or die('No direct script access.');

/*
 * Khai báo các ô nhập của "Nội dung trang" và "Chương trình học".
 * Muốn thêm một ô mới: khai báo ở đây rồi in ra trong application/views/home/...
 */
$text = function ($label, $extra = array()) { return array('type' => 'text', 'label' => $label) + $extra; };
$area = function ($label, $extra = array()) { return array('type' => 'area', 'label' => $label) + $extra; };
$image = function ($label, $extra = array()) { return array('type' => 'image', 'label' => $label) + $extra; };
$url = function ($label, $extra = array()) { return array('type' => 'url', 'label' => $label) + $extra; };
$icon = function ($label = 'Icon', $extra = array()) {
    return array('type' => 'icon', 'label' => $label, 'hint' => 'Tên icon Font Awesome, ví dụ: fa-solid fa-users') + $extra;
};
$bool = function ($label) { return array('type' => 'bool', 'label' => $label); };
$group = function ($label, $fields) { return array('type' => 'group', 'label' => $label, 'fields' => $fields); };
$rows = function ($label, $fields, $title = 'title') { return array('type' => 'list', 'label' => $label, 'fields' => $fields, 'title' => $title); };
$lines = function ($label, $of = null) { return array('type' => 'list', 'label' => $label, 'of' => $of ?: array('type' => 'text', 'label' => 'Dòng', 'max' => 500)); };
$required = array('required' => true);
$button = $group('Nút bấm', array('label' => $text('Chữ trên nút'), 'href' => $url('Đường dẫn')));

$seo = $group('Tìm kiếm & chia sẻ (SEO)', array(
    'title' => $text('Tiêu đề trên Google / tab trình duyệt', $required),
    'description' => $area('Mô tả ngắn', array('max' => 320)),
    'image' => $image('Ảnh khi chia sẻ link'),
));
$hero = $group('Ảnh đầu trang', array(
    'title' => $text('Tiêu đề', $required), 'crumb' => $text('Chữ trên đường dẫn (breadcrumb)'), 'image' => $image('Ảnh nền'),
));

$menu_link = array('title' => $text('Tên menu', $required), 'url' => $url('Đường dẫn', $required));
$menu_level_2 = $menu_link + array('children' => $rows('Menu cấp 3', $menu_link));
$menu = $menu_link + array('children' => $rows('Menu cấp 2', $menu_level_2));
$social = array(
    'label' => $text('Tên mạng xã hội', $required),
    'icon' => $icon('Icon', $required),
    'href' => $url('Đường dẫn', $required),
);
$status = array('open' => 'Đang Mở Đơn', 'coming_soon' => 'Sắp Mở Đơn', 'closed' => 'Đã Đóng Đơn');

return array(
    'program_status' => $status,

    'pages' => array(
        'general' => array('label' => 'Thông tin chung', 'description' => 'Logo, menu, hotline, chân trang và nút liên hệ nổi.', 'url' => '/', 'fields' => array(
            'contact' => $group('Thông tin liên hệ', array(
                'phone' => $text('Hotline', $required), 'email' => $text('Email', $required),
                'address' => $text('Địa chỉ', $required), 'hours' => $text('Giờ làm việc'),
            )),
            'header' => $group('Đầu trang', array(
                'logo' => $image('Logo', $required), 'logo_alt' => $text('Mô tả logo'), 'button' => $button,
            )),
            'menu' => $rows('Menu chính', $menu),
            'social' => $rows('Mạng xã hội', $social, 'label'),
            'footer' => $group('Chân trang', array(
                'image' => $image('Ảnh nền'), 'logo' => $image('Logo'),
                'links' => $rows('Liên kết', $menu_link),
                'copyright' => $text('Chữ trước tên'), 'brand' => $text('Tên thương hiệu'), 'rights' => $text('Chữ sau tên'),
                'policies' => $rows('Liên kết chính sách', $menu_link),
                'certificate_image' => $image('Logo Bộ Công Thương'), 'certificate_url' => $url('Đường dẫn Bộ Công Thương'),
            )),
            'floating' => $group('Nút liên hệ nổi', array(
                'enabled' => $bool('Hiện nút liên hệ nổi'),
                'title' => $text('Câu chào'), 'image' => $image('Ảnh đại diện'), 'image_alt' => $text('Mô tả ảnh'),
                'actions' => $rows('Kênh liên hệ', array(
                    'platform' => array('type' => 'select', 'label' => 'Kênh', 'options' => array('facebook' => 'Facebook', 'zalo' => 'Zalo', 'phone' => 'Điện thoại', 'email' => 'Email', 'other' => 'Khác')),
                    'label' => $text('Tên hiển thị', $required), 'subtitle' => $text('Dòng phụ'),
                    'href' => $url('Đường dẫn', $required), 'image' => $image('Icon'),
                ), 'label'),
            )),
        )),

        'home' => array('label' => 'Trang chủ', 'description' => 'Ảnh trình chiếu và các khối giới thiệu.', 'url' => '/', 'fields' => array(
            'seo' => $seo,
            'slides' => $rows('Ảnh trình chiếu', array('image' => $image('Ảnh', $required), 'alt' => $text('Mô tả ảnh')), 'alt'),
            'why' => $group('Giá trị khác biệt', array(
                'enabled' => $bool('Hiện khối này'),
                'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'),
                'highlight' => $text('Phần chữ tô màu trong tiêu đề'), 'text' => $area('Mô tả'),
                'image' => $image('Ảnh chính'), 'image_2' => $image('Ảnh phụ'),
                'items' => $rows('Điểm nổi bật', array('icon' => $image('Icon'), 'title' => $text('Tiêu đề', $required), 'text' => $area('Mô tả'))),
                'features' => $lines('Danh sách gạch đầu dòng'),
            )),
            'solutions' => $group('Dịch vụ (dùng chung với trang Dịch vụ)', array(
                'enabled' => $bool('Hiện khối này'),
                'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'),
                'items' => $rows('Dịch vụ', array('title' => $text('Tên dịch vụ', $required), 'text' => $area('Mô tả'))),
            )),
            'reasons' => $group('Lý do chọn H.A.I', array(
                'enabled' => $bool('Hiện khối này'),
                'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'), 'text' => $area('Mô tả'),
                'items' => $lines('Danh sách'), 'button' => $text('Chữ trên nút tư vấn'), 'image' => $image('Ảnh'),
            )),
            'testimonials' => $group('Cảm nhận học viên', array(
                'enabled' => $bool('Hiện khối này'),
                'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'),
                'image' => $image('Ảnh video'), 'video' => $url('Link YouTube'), 'caption' => $text('Chữ trên ảnh video'),
                'items' => $rows('Học viên', array(
                    'name' => $text('Họ tên', $required), 'place' => $text('Nơi ở'),
                    'rating' => array('type' => 'select', 'label' => 'Số sao', 'options' => array('5' => '5 sao', '4' => '4 sao', '3' => '3 sao', '2' => '2 sao', '1' => '1 sao')),
                    'text' => $area('Cảm nhận', $required), 'image' => $image('Ảnh đại diện'),
                ), 'name'),
            )),
            'video' => $group('Video nền', array(
                'enabled' => $bool('Hiện khối này'), 'heading' => $text('Tiêu đề'),
                'video' => array('type' => 'video', 'label' => 'Video MP4'),
            )),
            'faq' => $group('Câu hỏi thường gặp', array(
                'enabled' => $bool('Hiện khối này'),
                'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'), 'text' => $area('Mô tả'),
                'button' => $text('Chữ trên nút tư vấn'),
                'items' => $rows('Câu hỏi', array('title' => $text('Câu hỏi', $required), 'text' => $area('Trả lời', $required))),
            )),
            'partners' => $group('Lợi ích & đối tác', array(
                'enabled' => $bool('Hiện khối này'),
                'items' => $rows('Lợi ích', array('icon' => $image('Icon'), 'title' => $text('Tiêu đề', $required), 'text' => $area('Mô tả'))),
                'brands' => $lines('Logo đối tác', $image('Logo', $required)),
            )),
            'news' => $group('Tin tức mới (tự lấy 3 bài mới nhất)', array(
                'enabled' => $bool('Hiện khối này'),
                'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'),
                'label' => $text('Nhãn trên ảnh'), 'button' => $button,
            )),
        )),

        'about' => array('label' => 'Giới thiệu', 'description' => 'Trang Giới thiệu về H.A.I.', 'url' => '/about', 'fields' => array(
            'seo' => $seo, 'hero' => $hero,
            'intro' => $group('Giới thiệu', array(
                'badge' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề dòng 1'), 'highlight' => $text('Tiêu đề dòng 2'),
                'text' => $area('Nội dung'), 'image' => $image('Ảnh'),
                'number' => $text('Con số nổi bật'), 'number_label' => $text('Chú thích con số'), 'button' => $button,
            )),
            'mission' => $rows('Tầm nhìn & sứ mệnh', array('title' => $text('Tiêu đề', $required), 'text' => $area('Nội dung'))),
            'values' => $group('Giá trị cốt lõi', array(
                'heading' => $text('Tiêu đề'), 'text' => $area('Mô tả'),
                'items' => $rows('Giá trị', array('title' => $text('Tiêu đề', $required), 'text' => $area('Mô tả'))),
            )),
            'why' => $group('Tại sao chọn H.A.I', array(
                'heading' => $text('Tiêu đề dòng 1'), 'highlight' => $text('Tiêu đề dòng 2'), 'text' => $area('Mô tả'),
                'items' => $rows('Lợi ích', array('title' => $text('Tiêu đề', $required), 'points' => $lines('Gạch đầu dòng'))),
            )),
            'quote' => $group('Thông điệp', array('text' => $area('Nội dung'), 'name' => $text('Người nói'), 'role' => $text('Chức danh'), 'image' => $image('Ảnh'))),
            'news' => $group('Tin tức mới (tự lấy 3 bài mới nhất)', array(
                'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'), 'label' => $text('Nhãn trên ảnh'), 'button' => $button,
            )),
        )),

        'service' => array('label' => 'Dịch vụ', 'description' => 'Khối dịch vụ lấy từ Trang chủ, danh sách chương trình lấy từ trang Chương trình.', 'url' => '/services', 'fields' => array(
            'seo' => $seo, 'hero' => $hero,
            'form' => $group('Form nhận tư vấn', array('heading' => $text('Tiêu đề'), 'text' => $area('Mô tả'), 'button' => $text('Chữ trên nút'))),
        )),

        'program' => array('label' => 'Chương trình', 'description' => 'Trang Chương trình và các bậc học (Đại học, Thạc sĩ…).', 'url' => '/program', 'fields' => array(
            'seo' => $seo, 'hero' => $hero,
            'subheading' => $text('Dòng nhỏ trên danh sách'), 'heading' => $text('Tiêu đề danh sách'),
            'categories' => $rows('Bậc học', array(
                'label' => $text('Tên bậc học', $required),
                'slug' => array('type' => 'slug', 'label' => 'Đường dẫn', 'required' => true, 'hint' => 'Đổi đường dẫn thì chương trình thuộc bậc học này cần chọn lại bậc học.'),
                'text' => $area('Mô tả ngắn'), 'image' => $image('Ảnh'),
            ), 'label'),
            'category_hero' => $group('Đầu trang của từng bậc học', array(
                'badge' => $text('Dòng nhỏ phía trên'),
                'title' => $text('Tiêu đề', array('hint' => 'Viết {ten} ở vị trí muốn chèn tên bậc học.')), 'text' => $area('Mô tả'), 'button' => $button,
            )),
            'why' => $group('Tại sao chọn H.A.I Learning', array(
                'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'), 'text' => $area('Mô tả'),
                'items' => $rows('Lý do', array('icon' => $icon(), 'title' => $text('Tiêu đề', $required), 'text' => $area('Mô tả'))),
            )),
        )),

        'blog' => array('label' => 'Tin tức', 'description' => 'Ảnh đầu trang Tin tức và đám mây thẻ. Bài viết nằm ở mục Tin tức.', 'url' => '/blog', 'fields' => array(
            'seo' => $seo, 'hero' => $hero,
            'tags' => $rows('Đám mây thẻ ở cột phải', $menu_link),
        )),

        'contact' => array('label' => 'Liên hệ', 'description' => 'Địa chỉ, form nhận tư vấn và bản đồ.', 'url' => '/contact', 'fields' => array(
            'seo' => $seo, 'hero' => $hero,
            'cards' => $rows('Thẻ thông tin', array(
                'title' => $text('Tiêu đề', $required), 'icon' => $icon(),
                'kind' => array('type' => 'select', 'label' => 'Loại', 'options' => array('text' => 'Chữ thường', 'email' => 'Email (bấm để gửi)', 'phone' => 'Điện thoại (bấm để gọi)')),
                'lines' => $lines('Các dòng'),
            )),
            'form' => $group('Form nhận tư vấn', array('heading' => $text('Tiêu đề'), 'text' => $area('Mô tả'), 'button' => $text('Chữ trên nút'))),
            'map' => $url('Link nhúng Google Maps', array('hint' => 'Google Maps → Chia sẻ → Nhúng bản đồ, chép phần nằm trong src="…"')),
        )),

        'appointment' => array('label' => 'Đặt lịch hẹn', 'description' => 'Trang đặt lịch hẹn tư vấn.', 'url' => '/appointment', 'fields' => array(
            'seo' => $seo, 'hero' => $hero,
            'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'), 'text' => $area('Mô tả'),
            'options' => $lines('Chủ đề khách có thể chọn'), 'button' => $text('Chữ trên nút'),
        )),

        'legal' => array('label' => 'Chính sách & điều khoản', 'description' => 'Thông tin pháp lý và các chính sách.', 'url' => '/legal', 'fields' => array(
            'seo' => $seo, 'hero' => $hero,
            'subheading' => $text('Dòng nhỏ phía trên'), 'heading' => $text('Tiêu đề'), 'text' => array('type' => 'html', 'label' => 'Mô tả'),
            'company' => $group('Thông tin công ty', array(
                'name' => $text('Tên đơn vị'), 'tax' => $text('Mã số thuế'), 'address' => $text('Địa chỉ'),
                'phone' => $text('Điện thoại'), 'email' => $text('Email'), 'website' => $text('Website'),
            )),
            'items' => $rows('Chính sách', array(
                'title' => $text('Tiêu đề', $required),
                'slug' => array('type' => 'slug', 'label' => 'Mã liên kết', 'required' => true, 'hint' => 'Dùng cho link dạng /legal#ma-lien-ket'),
                'updated' => $text('Cập nhật lần cuối'), 'html' => array('type' => 'html', 'label' => 'Nội dung'),
            )),
        )),
    ),

    // Các ô nằm ở cột riêng của bảng programs / blogs; 'aside' là ô hiện ở cột phải của form.
    'program_columns' => array(
        'title' => $text('Tên chương trình', $required + array('max' => 250)),
        'university' => $text('Trường / đơn vị cấp bằng', array('max' => 250)),
        'alias' => array('type' => 'slug', 'label' => 'Đường dẫn', 'required' => true, 'from' => 'title', 'aside' => true),
        'category' => array('type' => 'select', 'label' => 'Bậc học', 'options' => array(), 'aside' => true),
        'status' => array('type' => 'select', 'label' => 'Tình trạng tuyển sinh', 'options' => $status, 'aside' => true),
        'active' => $bool('Hiện trên website') + array('aside' => true),
        'order_no' => array('type' => 'number', 'label' => 'Thứ tự', 'hint' => 'Số lớn hiện trước.', 'aside' => true),
        'image' => $image('Ảnh đại diện', array('aside' => true)),
        'logo' => $image('Logo trường', array('aside' => true)),
    ),
    'blog' => array(
        'title' => $text('Tiêu đề', $required + array('max' => 150)),
        'short_description' => $area('Mô tả ngắn', array('max' => 250)),
        'description' => array('type' => 'html', 'label' => 'Nội dung', 'required' => true),
        'gallery' => $lines('Ảnh trong bài', $image('Ảnh', $required)),
        'quote' => $area('Trích dẫn nổi bật'),
        'description_after' => array('type' => 'html', 'label' => 'Nội dung sau trích dẫn'),
        'alias' => array('type' => 'slug', 'label' => 'Đường dẫn', 'required' => true, 'max' => 250, 'from' => 'title', 'aside' => true),
        'active' => $bool('Xuất bản') + array('default' => false, 'aside' => true),
        'published_at' => array('type' => 'date', 'label' => 'Ngày đăng', 'required' => true, 'hint' => 'Chọn ngày tương lai để hẹn ngày đăng.', 'aside' => true),
        'author' => $text('Tác giả', $required + array('max' => 100, 'aside' => true)),
        'image' => $image('Ảnh đại diện', $required + array('aside' => true)),
        'tags' => array('type' => 'checks', 'label' => 'Thẻ', 'options' => array(), 'aside' => true),
        'order_no' => array('type' => 'number', 'label' => 'Ưu tiên', 'hint' => 'Số lớn hiện trước; để 0 thì xếp theo ngày đăng.', 'aside' => true),
    ),

    // Phần nội dung chi tiết của một chương trình (các ô chính nằm trong bảng programs).
    'program' => array(
        'description' => $area('Mô tả ngắn'),
        'country' => $text('Quốc gia'), 'tuition' => $text('Học phí gốc'), 'discounted' => $text('Học phí sau học bổng'),
        'fee' => $text('Phí đăng ký'), 'duration' => $text('Thời gian'), 'format' => $text('Phương thức học tập'),
        'brochure' => $url('Link tải chương trình học', array('hint' => 'Link Google Drive hoặc file PDF')),
        'overview' => $area('Tổng quan chương trình'),
        'highlights' => $rows('Điểm nổi bật', array('icon' => $icon(), 'title' => $text('Tiêu đề', $required), 'text' => $area('Mô tả'))),
        'blocks' => $rows('Khối điều kiện / đầu ra', array(
            'title' => $text('Tiêu đề', $required), 'icon' => $icon(),
            'theme' => array('type' => 'select', 'label' => 'Màu nền', 'options' => array('light' => 'Sáng', 'dark' => 'Tối')),
            'items' => $lines('Gạch đầu dòng', $area('Dòng')),
        )),
        'curriculum' => $group('Lộ trình học', array(
            'heading' => $text('Tiêu đề'), 'text' => $area('Mô tả'),
            'semesters' => $text('Tổng học kỳ'), 'credits' => $text('Tổng số tín chỉ'), 'subjects' => $text('Tổng môn học'),
            'items' => $rows('Học kỳ / học phần', array(
                'title' => $text('Tên học kỳ / học phần', $required), 'subtitle' => $text('Dòng phụ'),
                'subjects' => $rows('Môn học', array(
                    'name' => $text('Tên môn', $required), 'credits' => $text('Số tín chỉ'),
                    'highlight' => $bool('Làm nổi bật'), 'badge' => $text('Nhãn'),
                ), 'name'),
            )),
        )),
        'advisors' => $rows('Đội ngũ tư vấn', array(
            'name' => $text('Họ tên', $required), 'title' => $text('Chức danh'), 'image' => $image('Ảnh'),
            'phone' => $text('Điện thoại'), 'email' => $text('Email'),
        ), 'name'),
        'faq' => $rows('Câu hỏi thường gặp', array('title' => $text('Câu hỏi', $required), 'text' => $area('Trả lời', $required))),
        'seo_title' => $text('Tiêu đề SEO', array('hint' => 'Để trống thì tự lấy tên chương trình.')),
        'seo_description' => $area('Mô tả SEO', array('max' => 320, 'hint' => 'Để trống thì tự lấy mô tả ngắn.')),
    ),
);
