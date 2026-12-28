<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of clsLoginMgt
 *
 * @author Rose Epinglee™
 */
defined('SYSPATH') or die('No direct script access.');

Class Controller_Helper_Authentication {

    public static $_key = "user";

    public function __construct()
    {
        $config = Kohana::$config->load('config');
        $this->_key = $config->admin_session_key;
    }

    /**
     *
     * @param <type> $oUser
     * @param <type> $key 
     */
    public static function set_session($oUser, $key = null)
    {
        if ($key === null)
        {
            $config = Kohana::$config->load('config');
            $key = $config->admin_session_key;
        }
        $session = Session::instance();
        $session->set($key, $oUser);
    }

    //--------------------------------------------------
    public static function check_session($key = null)
    {
        if ($key === null)
        {
            $config = Kohana::$config->load('config');
            $key = $config->admin_session_key;
        }
        $session = Session::instance();
        $login = $session->get($key);
        if (empty($login))
        {
            return false;
        }
        return true;
    }

    //--------------------------------------------------
    public static function clear_session($key = null)
    {
        if ($key === null)
        {
            $config = Kohana::$config->load('config');
            $key = $config->admin_session_key;
        }
        $session = Session::instance();
        $session->delete($key);
    }

    //--------------------------------------------------
    public static function get_session($key = null)
    {
        if ($key === null)
        {
            $config = Kohana::$config->load('config');
            $key = $config->admin_session_key;
        }
        $session = Session::instance();
        return $session->get($key);
    }

    /** Băm mật khẩu bằng thuật toán mặc định của PHP (salt riêng cho từng tài khoản). */
    public static function hash($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /** Các thao tác không cần cấp quyền riêng; controller tự kiểm tra thêm nếu cần. */
    const OPEN_ACTIONS = array('home/index', 'upload/image', 'upload/video', 'audit/list', 'audit/preview');

    public static function permission_admin($directory, $controller, $action)
    {
        $result = array('permission' => false, 'logined' => false, 'redirect' => URL::site($directory . '/auth/login') . '?logout=1');
        $user = self::current_user();
        if (!$user) return $result;
        $result['logined'] = true;
        $result['redirect'] = URL::site($directory . '/home/index');
        if ((int) $user['is_superuser'] === 1 || in_array($controller . '/' . $action, self::OPEN_ACTIONS, true)) {
            $result['permission'] = true;
            return $result;
        }
        $granted = Cache::instance()->get(Controller_Helper_Constant::CACHE_ADMIN_PERMISSION_USER . $user['id']);
        if (!is_array($granted)) $granted = self::cache_permissions((int) $user['id']);
        // Mặc định là từ chối: chỉ thao tác được cấp trong bảng quyền mới được đi tiếp.
        $result['permission'] = in_array($controller . '/' . $action, $granted, true);
        if (!$result['permission'] && $action !== 'list' && in_array($controller . '/list', $granted, true)) {
            $result['redirect'] = URL::site($directory . '/' . $controller . '/list');
        }
        return $result;
    }

    /** Tài khoản đang đăng nhập, đọc lại từ CSDL mỗi request để khoá/thu hồi quyền có hiệu lực ngay. */
    private static function current_user()
    {
        static $checked = null;
        if ($checked !== null) return $checked;
        $checked = false;
        $session_user = self::get_session();
        if (!$session_user instanceof Domain_Entities_User || (int) $session_user->getId() <= 0) return $checked;
        $row = DB::select('users.id', 'users.is_active', 'users.is_superuser', 'session_users.expired', array('session_users.id', 'session_id'))
            ->from('users')->join('session_users')->on('session_users.user_id', '=', 'users.id')
            ->where('users.id', '=', (int) $session_user->getId())->execute('slave')->current();
        if (!$row || (int) $row['is_active'] !== 1 || strtotime($row['expired']) <= time()) return $checked;
        $minutes = (int) Kohana::$config->load('config')->expired_time;
        DB::update('session_users')->set(array('expired' => date('Y-m-d H:i:s', time() + $minutes * 60)))
            ->where('id', '=', $row['session_id'])->execute('slave');
        $session_user->setIs_active((int) $row['is_active']);
        $session_user->setIs_superuser((int) $row['is_superuser']);
        return $checked = $row;
    }

    /** @return string[] Danh sách "controller/action" được cấp trực tiếp hoặc qua nhóm. */
    public static function cache_permissions($user_id)
    {
        $granted = (new Model_Service_User())->granted_permissions($user_id);
        Cache::instance()->set(Controller_Helper_Constant::CACHE_ADMIN_PERMISSION_USER . $user_id, $granted);
        return $granted;
    }

    public static function check_permission_admin($directory, $controller, $action)
    {
        $result = self::permission_admin($directory, $controller, $action);
        return $result['permission'];
    }

}
