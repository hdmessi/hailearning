<?php

defined('SYSPATH') or die('No direct script access.');

/** Lớp nền của trang quản trị: kiểm tra đăng nhập, phân quyền và dựng khung giao diện. */
class Controller_Admin extends Controller_WebInterface {

    /** @var Domain_Entities_User */
    protected $_user;
    protected $_admin_ui = array();

    public function before()
    {
        $this->setTemplate('admin');
        parent::before();
        $controller = strtolower($this->request->controller());
        $action = strtolower($this->request->action());
        if ($controller !== 'auth') {
            $permission = Controller_Helper_Authentication::permission_admin('admin', $controller, $action);
            if (!$permission['permission']) {
                if ($permission['logined']) {
                    Controller_Helper_Message::get_instance()->set_warning('permission_denied', $this->getLanguage() . '/admin/warning');
                }
                $this->redirect($permission['redirect']);
            }
        }
        $this->_user = Controller_Helper_Authentication::get_session();
        View::set_global('_user', $this->_user);
        $this->response->headers('Cache-Control', 'no-store');
        $this->response->headers('X-Frame-Options', 'SAMEORIGIN');
        $this->response->headers('X-Content-Type-Options', 'nosniff');
        $this->response->headers('Referrer-Policy', 'same-origin');
    }

    /** Khung giao diện chung (menu trái, thanh trên, chân trang). */
    protected function use_tabler_layout($active_menu, $page_title)
    {
        $assets = Kohana::$config->load('template')->get('admin_shell');
        $this->_array_css = $assets['array_css'];
        $this->_array_script = $assets['array_script'];
        $navigation = array();
        foreach (Kohana::$config->load('admin_navigation')->get('items') as $item) {
            if ($item['key'] === 'audit' && (int) $this->_user->getIs_superuser() !== 1) continue;
            if ($item['permission'] !== null
                && !Controller_Helper_Authentication::check_permission_admin('admin', $item['permission'][0], $item['permission'][1])) continue;
            $item['url'] = URL::site($item['path']);
            $navigation[] = $item;
        }
        $this->_admin_ui = array(
            'brand' => Kohana::$config->load('admin_theme')->as_array(),
            'navigation' => $navigation,
            'active' => $active_menu,
            'heading' => $page_title,
            'username' => $this->_user->getUsername(),
            'role' => $this->_user->getIs_superuser() == 1 ? 'Quản trị viên hệ thống' : 'Thành viên quản trị',
            'create_url' => Controller_Helper_Authentication::check_permission_admin('admin', 'blog', 'add') ? URL::site('admin/blog/add') : null,
            'icon' => include APPPATH . 'template/admin/default/icons.php',
        );
        View::set_global('admin_ui', $this->_admin_ui);
        $this->setTitle($page_title . ' · ' . $this->_admin_ui['brand']['name']);
        $this->template = View::factory('../template/admin/default/document');
    }

    protected function require_post()
    {
        if ($this->request->method() !== HTTP_Request::POST) {
            throw new Controller_Helper_BlogHttpException(405, 'Thao tác này cần gửi bằng POST.');
        }
        $token = $this->request->post('csrf');
        if (!is_string($token) || !Security::check($token)) {
            throw new Controller_Helper_BlogHttpException(403, 'Phiên bảo mật không hợp lệ. Vui lòng tải lại trang.');
        }
    }

    protected function permissions($controller, array $actions)
    {
        $result = array();
        foreach ($actions as $action) {
            $result[$action] = Controller_Helper_Authentication::check_permission_admin('admin', $controller, $action);
        }
        return $result;
    }

    /** Chỉ nhận URL quay lại nằm trong đúng danh sách của module. */
    protected function list_return_url($path, array $allowed)
    {
        $base = URL::site($path);
        $candidate = $this->request->post('redirect') ?: $this->request->query('redirect');
        if (!is_string($candidate) || parse_url($candidate, PHP_URL_PATH) !== parse_url($base, PHP_URL_PATH)) return $base;
        parse_str((string) parse_url($candidate, PHP_URL_QUERY), $query);
        $query = array_filter(array_intersect_key($query, array_flip($allowed)), 'is_string');
        return $base . ($query ? '?' . http_build_query($query) : '');
    }

    /** Dữ liệu form nội dung gửi lên dạng JSON trong ô "data". */
    protected function posted_content(array $fields, array &$errors)
    {
        $data = $this->request->post('data');
        $data = is_string($data) && strlen($data) <= 4000000 ? json_decode($data, true) : null;
        if (!is_array($data)) throw new Controller_Helper_BlogHttpException(400, 'Dữ liệu gửi lên không hợp lệ.');
        return Content_Schema::clean($fields, $data, $errors);
    }

    /**
     * Form soạn nội dung dùng chung: các ô nhập do admin-content.js dựng theo khai báo trong config/content.php.
     * @param array $options action, folder, back_url, back_label, id, preview_url
     */
    protected function show_content_form($heading, array $fields, array $data, array $errors, array $options)
    {
        $assets = Kohana::$config->load('template')->get('admin_content');
        $this->add_css($assets['array_css']);
        $this->add_js($assets['array_script']);
        $this->setTitle($heading . ' · ' . $this->_admin_ui['brand']['name']);
        $this->template->content = View::factory('admin/common/content_form', $options + array(
            'heading' => $heading, 'fields' => $fields, 'data' => Content_Schema::fill($fields, $data), 'errors' => $errors,
            'id' => 0, 'preview_url' => '',
        ));
    }
}
