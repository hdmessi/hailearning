<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_Auth extends Controller_Admin {

    public function before() {
        $assets = Kohana::$config->load('template')->get('admin_login');
        $this->_array_css = $assets['array_css'];
        $this->_array_script = $assets['array_script'];
        parent::before();
        $this->template = View::factory('../template/admin/default/login')
            ->set('brand', Kohana::$config->load('admin_theme')->as_array());
    }

    public function action_login() {
        $user = Controller_Helper_Authentication::get_session();
        if ($this->request->query('logout') === '1' && $user instanceof Domain_Entities_User) {
            DB::delete('session_users')->where('user_id', '=', (int) $user->getId())->execute('slave');
            Cache::instance()->delete(Controller_Helper_Constant::CACHE_ADMIN_PERMISSION_USER . $user->getId());
            Controller_Helper_Authentication::clear_session();
        }
        $message = Controller_Helper_Message::get_instance();
        $errors = $message->get_error();
        $success = $message->get_success();
        $message->reset();
        $this->template->content = View::factory('admin/auth/login')
            ->set('a_error', $errors)->set('a_success', $success)->set('csrf', Security::token());
    }

    public function action_logined() {
        $login = URL::site('admin/auth/login');
        if ($this->request->method() !== HTTP_Request::POST) $this->redirect($login);
        $message = Controller_Helper_Message::get_instance();
        $message->reset();
        $token = $this->request->post('csrf');
        if (!is_string($token) || !Security::check($token)) {
            $message->set_error('Phiên đăng nhập đã hết hạn. Vui lòng thử lại.');
            $this->redirect($login);
        }
        $username = $this->request->post('username');
        $password = $this->request->post('password');
        $username = is_string($username) ? strtolower(trim($username)) : '';
        $password = is_string($password) ? $password : '';

        // Sai 5 lần với một tài khoản hoặc 20 lần từ một địa chỉ thì khoá 15 phút.
        $by_user = 'login-user|' . $username . '|' . Request::$client_ip;
        $by_address = 'login-ip|' . Request::$client_ip;
        if (Model_Service_Throttle::exceeded($by_user, 5) || Model_Service_Throttle::exceeded($by_address, 20)) {
            $message->set_error('Đăng nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.');
            $this->redirect($login);
        }
        $service = new Model_Service_User();
        $error = $service->validate_login($username, $password, $this->getLanguage() . '/admin/login/error');
        if (!empty($error)) {
            Model_Service_Throttle::hit($by_user);
            Model_Service_Throttle::hit($by_address);
            $message->set_error($error);
            $this->redirect($login);
        }
        Model_Service_Throttle::clear($by_user);

        $entity = $service->get_by_username($username)->get_data();
        $user_id = (int) $entity->getId();
        Session::instance()->regenerate();
        $session_user = new Domain_Entities_User();
        $session_user->setId($user_id);
        $session_user->setUsername($entity->getUsername());
        $session_user->setEmail($entity->getEmail());
        $session_user->setIs_active($entity->getIs_active());
        $session_user->setIs_superuser($entity->getIs_superuser());
        Controller_Helper_Authentication::set_session($session_user);

        $minutes = (int) Kohana::$config->load('config')->expired_time;
        $now = date('Y-m-d H:i:s');
        $db = Database::instance('slave');
        DB::delete('session_users')->where('user_id', '=', $user_id)->execute($db);
        DB::insert('session_users', array('session_key', 'expired', 'user_id', 'created'))
            ->values(array(Security::token(true), date('Y-m-d H:i:s', time() + $minutes * 60), $user_id, $now))->execute($db);
        Controller_Helper_Authentication::cache_permissions($user_id);
        $this->redirect(URL::site('admin/home/index'));
    }
}
