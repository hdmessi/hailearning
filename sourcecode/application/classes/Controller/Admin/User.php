<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_User extends Controller_Admin {

    public function before() {
        parent::before();
        $action = $this->request->action();
        if (in_array($action, array('list', 'add', 'edit', 'active', 'deleted', 'changepassword', 'supper'), true)
                && !self::allowed($action)) {
            throw new Controller_Helper_BlogHttpException(403, 'Bạn chưa được cấp quyền quản lý tài khoản.');
        }
    }

    public function action_list() {
        $this->use_tabler_layout('user', 'Tài khoản quản trị');
        $search = $this->request->query('searchtext');
        $search = is_string($search) ? trim($search) : '';
        $size = (int) $this->query_number('size', 10);
        $size = in_array($size, array(10, 25, 50, 100), true) ? $size : 10;
        $sort = $this->request->query('sort_by');
        $sort = in_array($sort, array('id', 'username', 'created'), true) ? $sort : 'username';
        $direction = $this->request->query('sort_dir') === 'desc' ? 'desc' : 'asc';
        $filter = $search === '' ? null : array(
            'username' => array('like' => $search),
            'id' => array('or =' => $search),
            'email' => array('or like' => $search),
        );

        $users = new Model_Service_User();
        $total = $users->load_all(true, null, null, $filter);
        $pages = max(1, (int) ceil($total / $size));
        $page = max(1, min($this->query_number('page', 1), $pages));
        $rows = $users->load_all(false, ($page - 1) * $size, $size, $filter, array($sort => $direction, 'id' => $sort === 'id' ? $direction : 'asc'));
        if ($total === null || $rows === null) {
            throw new Controller_Helper_BlogHttpException(500, 'Không đọc được danh sách tài khoản.');
        }
        $permissions = array();
        foreach (array('add', 'edit', 'active', 'deleted', 'changepassword', 'supper') as $action) {
            $permissions[$action] = self::allowed($action);
        }

        $this->template->content = View::factory('admin/user/list')
            ->set('rows', $rows)->set('total', $total)->set('pages', $pages)->set('page', $page)
            ->set('size', $size)->set('search', $search)->set('sort', $sort)->set('direction', $direction)
            ->set('permissions', $permissions);
    }

    private function query_number($key, $default) {
        $value = $this->request->query($key);
        return is_string($value) && ctype_digit($value) ? (int) $value : $default;
    }

    public static function allowed($action) {
        $user = Controller_Helper_Authentication::get_session();
        if (!$user || (int) $user->getId() < 1) return false;
        if ((int) $user->getIs_superuser() === 1) return true;
        if ($action === 'supper') return false;
        return Controller_Helper_Authentication::check_permission_admin('admin', 'user', $action);
    }

    private function user_record($id) {
        $user = is_string($id) && ctype_digit($id) && (int) $id > 0
            ? (new Model_Service_User())->load($id)?->get_data()
            : null;
        if (!$user || (int) $user->getId() <= 0) {
            throw new Controller_Helper_BlogHttpException(404, 'Không tìm thấy tài khoản.');
        }
        if ($user->getIs_superuser() && !$this->_user->getIs_superuser()) {
            throw new Controller_Helper_BlogHttpException(403, 'Bạn không có quyền quản lý tài khoản toàn quyền.');
        }
        return $user;
    }

    private function password_error($password, $confirmation) {
        if (!is_string($password) || mb_strlen($password) < 8 || strlen($password) > 72) {
            return 'Nhập mật khẩu từ 8 đến 72 ký tự.';
        }
        return $password === $confirmation ? '' : 'Mật khẩu xác nhận chưa khớp.';
    }

    private function user_return_url() {
        $list = URL::site('admin/user/list');
        $redirect = $this->request->post('redirect') ?? $this->request->query('redirect');
        return is_string($redirect) && strpos($redirect, $list . '?') === 0
            && !preg_match('/[\r\n]/', $redirect) ? $redirect : $list;
    }

    private function upload_avatar() {
        $file = $_FILES['avatar_file'] ?? array();
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 1048576 || !is_uploaded_file($file['tmp_name'])) {
            throw new InvalidArgumentException('Ảnh đại diện phải có dung lượng tối đa 1 MB.');
        }
        $extensions = array('image/jpeg' => 'jpg', 'image/png' => 'png');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $image = @getimagesize($file['tmp_name']);
        if (!isset($extensions[$mime]) || !$image || $image['mime'] !== $mime) {
            throw new InvalidArgumentException('Chọn ảnh đại diện JPG hoặc PNG hợp lệ.');
        }
        $directory = DOCROOT . Controller_Helper_Constant::FOLDER_UPLOAD_AVATAR . '/';
        $name = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if ((!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory))
                || !move_uploaded_file($file['tmp_name'], $directory . $name)) {
            throw new InvalidArgumentException('Không lưu được ảnh đại diện.');
        }
        return $name;
    }

    public function action_add() {
        $this->user_form(new Domain_Entities_User());
    }

    public function action_edit() {
        $this->user_form($this->user_record($this->request->query('id')));
    }

    private function user_form(Domain_Entities_User $user) {
        $id = (int) $user->getId();
        $editing = $id > 0;
        $heading = $editing ? 'Sửa tài khoản' : 'Thêm tài khoản';
        $this->use_tabler_layout('user', $heading);
        $users = new Model_Service_User();
        $groups = new Model_Service_User_Group();
        $permissions = new Model_Service_User_Permission();
        $group_ids = array();
        $permission_ids = array();
        if ($editing) {
            foreach ((array) $groups->load_all(false, null, null, array('user_id' => $id)) as $row) {
                $group_ids[] = (int) $row->get_data()->getGroup_Id();
            }
            foreach ((array) $permissions->load_all(false, null, null, array('user_id' => $id)) as $row) {
                $permission_ids[] = (int) $row->get_data()->getPermission_Id();
            }
        }
        $error = '';
        $superuser = (bool) $this->_user->getIs_superuser();
        $avatar_url = $user->getAvatar() ? URL::base()
            . Controller_Helper_Constant::FOLDER_UPLOAD_AVATAR . '/' . rawurlencode($user->getAvatar()) : null;

        if ($this->request->method() !== 'GET') {
            $this->require_post();
            foreach (array('username', 'email', 'fullname', 'role', 'description') as $field) {
                $value = $this->request->post($field);
                $value = is_string($value) ? trim($value) : '';
                $setter = 'set' . ucfirst($field);
                $user->$setter($field === 'username' ? strtolower($value) : $value);
            }
            $active = $this->request->post('is_active') === '1';
            $new_superuser = $superuser && $this->request->post('is_superuser') === '1';
            if ($editing && $id === (int) $this->_user->getId()) {
                $active = (bool) $this->_user->getIs_active();
                $new_superuser = $superuser;
            }
            $user->setIs_active((int) $active);
            $user->setIs_superuser((int) $new_superuser);
            $password = $this->request->post('password');
            if (!$editing) {
                $error = $this->password_error($password, $this->request->post('comfirmpassword'));
                if ($error === '') $user->setPassword($password);
            }
            $old_groups = $group_ids;
            $old_permissions = $permission_ids;
            if ($superuser) {
                $group_ids = $this->posted_ids('group_id');
                $permission_ids = $this->posted_ids('permission_id');
            }
            $messages = $this->getLanguage() . '/admin/user/error';
            if ($error === '') {
                if ($user->getUsername() === '' || mb_strlen($user->getUsername()) > 50) {
                    $error = 'Nhập tên đăng nhập từ 1 đến 50 ký tự.';
                } elseif (mb_strlen($user->getEmail()) > 50 || !Valid::email($user->getEmail())) {
                    $error = 'Nhập email hợp lệ, tối đa 50 ký tự.';
                } elseif (mb_strlen($user->getFullname()) > 250 || mb_strlen($user->getRole()) > 250) {
                    $error = 'Họ tên và chức vụ có độ dài tối đa 250 ký tự.';
                }
            }
            if ($error === '') {
                $error = $editing ? $users->valid_edit($user, $messages) : $users->valid_add($user, $messages);
            }
            if (empty($error)) {
                try {
                    $avatar = $this->upload_avatar();
                } catch (InvalidArgumentException $failure) {
                    $error = $failure->getMessage();
                }
            }
            if (empty($error)) {
                $db = Model_AdminAudit::begin();
                try {
                    $before = Model_AdminAudit::snapshot($db, 'user', $id);
                    if (!$editing) {
                        $user->setCreated(date('Y-m-d'));
                        $user->setPassword(Controller_Helper_Authentication::hash($password));
                    } else {
                        $user->setModified(date('Y-m-d'));
                    }
                    if ($editing) {
                        $fields = array(
                            'username' => $user->getUsername(), 'email' => $user->getEmail(),
                            'fullname' => $user->getFullname(), 'role' => $user->getRole(),
                            'description' => $user->getDescription(), 'is_active' => $user->getIs_active(),
                            'is_superuser' => $user->getIs_superuser(), 'modified' => $user->getModified(),
                        );
                        if ($avatar !== null) $fields['avatar'] = $avatar;
                        DB::update('users')->set($fields)->where('id', '=', $id)->execute($db);
                        $saved_id = $id;
                    } else {
                        if ($avatar !== null) $user->setAvatar($avatar);
                        $saved_id = (int) $users->insert($user)?->get_data()?->getId();
                    }
                    if (!$saved_id) throw new RuntimeException('Cannot save user.');
                    if (array_diff($old_groups, $group_ids) || array_diff($group_ids, $old_groups)) {
                        if ($old_groups && $groups->delete_by_user_ids((string) $saved_id) === null) {
                            throw new RuntimeException('Cannot replace user groups.');
                        }
                        foreach ($group_ids as $group_id) {
                            $link = new Domain_Entities_User_Group();
                            $link->setUser_Id($saved_id);
                            $link->setGroup_Id($group_id);
                            if (!$groups->insert($link)) throw new RuntimeException('Cannot save user group.');
                        }
                    }
                    if (array_diff($old_permissions, $permission_ids) || array_diff($permission_ids, $old_permissions)) {
                        if ($old_permissions && $permissions->delete_by_user_ids((string) $saved_id) === null) {
                            throw new RuntimeException('Cannot replace user permissions.');
                        }
                        foreach ($permission_ids as $permission_id) {
                            $link = new Domain_Entities_User_Permission();
                            $link->setUser_Id($saved_id);
                            $link->setPermission_Id($permission_id);
                            if (!$permissions->insert($link)) throw new RuntimeException('Cannot save user permission.');
                        }
                    }
                    Model_AdminAudit::record($db, 'user', $editing ? 'update' : 'create', $saved_id, $before,
                        Model_AdminAudit::snapshot($db, 'user', $saved_id, false));
                    Model_AdminAudit::commit($db);
                } catch (Throwable $failure) {
                    $db->rollback();
                    if ($avatar !== null) @unlink(DOCROOT . Controller_Helper_Constant::FOLDER_UPLOAD_AVATAR . '/' . $avatar);
                    Log::instance()->add(Log::ERROR, 'Cannot save admin user: :type', array(':type' => get_class($failure)));
                    $error = 'Không lưu được tài khoản. Vui lòng thử lại.';
                }
                if (empty($error)) {
                    if ($editing && $id !== (int) $this->_user->getId()) $this->clear_token_admin($id);
                    Cache::instance()->delete(Controller_Helper_Constant::CACHE_ADMIN_PERMISSION_USER . $saved_id);
                    Controller_Helper_Message::get_instance()->set_success($editing ? 'Đã cập nhật tài khoản.' : 'Đã tạo tài khoản.');
                    $this->redirect($this->user_return_url());
                }
            }
        }

        $this->template->content = View::factory('admin/user/form')
            ->set('user', $user)->set('editing', $editing)->set('heading', $heading)->set('error', $error)
            ->set('superuser', $superuser)->set('avatar_url', $avatar_url)->set('return_url', $this->user_return_url())
            ->set('group_ids', $group_ids)->set('permission_ids', $permission_ids)
            ->set('groups', $superuser ? (new Model_Service_Group())->load_all() : array())
            ->set('permission_controllers', $superuser ? (new Model_Service_Permission_Controller())->load_all() : array())
            ->set('can_password', self::allowed('changepassword'))
            ->set('self', $editing && $id === (int) $this->_user->getId());
    }

    private function posted_ids($field) {
        $ids = $this->request->post($field);
        return is_array($ids) ? array_unique(array_map('intval', array_filter($ids, function ($id) {
            return is_string($id) && ctype_digit($id) && (int) $id > 0;
        }))) : array();
    }

    public function action_deleted() {
        $this->require_post();
        $single = $this->request->post('id');
        $ids = $single === null ? $this->posted_ids('ids') : array($single);
        if (!$ids || count($ids) > 100) {
            throw new Controller_Helper_BlogHttpException(400, 'Chọn ít nhất một tài khoản để xóa.');
        }
        foreach ($ids as $id) {
            $this->require_other_user($this->user_record((string) $id));
        }
        $user_ids = implode(',', array_map('intval', $ids));
        $db = Model_AdminAudit::begin();
        try {
            sort($ids, SORT_NUMERIC);
            $before = array();
            foreach ($ids as $id) {
                $before[$id] = Model_AdminAudit::snapshot($db, 'user', (int) $id);
            }
            DB::delete('session_users')->where('user_id', 'IN', array_map('intval', $ids))->execute($db);
            $associations = array(new Model_Service_User_Permission(), new Model_Service_User_Group());
            foreach ($associations as $links) {
                if ($links->delete_by_user_ids($user_ids) === null) throw new RuntimeException('Cannot delete user associations.');
            }
            if (!(new Model_Service_User())->delete_by_ids($user_ids)) throw new RuntimeException('Cannot delete user.');
            foreach ($before as $id => $snapshot) {
                Model_AdminAudit::record($db, 'user', 'delete', (int) $id, $snapshot, null);
            }
            Model_AdminAudit::commit($db);
        } catch (Throwable $failure) {
            $db->rollback();
            throw new Controller_Helper_BlogHttpException(500, 'Không xóa được tài khoản.');
        }
        foreach ($ids as $id) {
            Cache::instance()->delete(Controller_Helper_Constant::CACHE_ADMIN_PERMISSION_USER . (int) $id);
        }
        $this->finish_user_action('Đã xóa ' . count($ids) . ' tài khoản.');
    }

    public function action_changepassword() {
        $editing = $this->request->method() !== 'GET';
        if ($editing) $this->require_post();
        $user = $this->user_record($editing ? $this->request->post('id') : $this->request->query('id'));
        $error = '';
        if ($editing) {
            $password = $this->request->post('password');
            $error = $this->password_error($password, $this->request->post('comfirmpassword'));
            if ($error === '') {
                $this->save_user_action($user, 'password', Controller_Helper_Authentication::hash($password), 'Đã đổi mật khẩu.');
            }
        }
        $this->use_tabler_layout('user', 'Đổi mật khẩu');
        $this->template->content = View::factory('admin/user/password')
            ->set('user', $user)->set('error', $error)->set('return_url', $this->user_return_url());
    }

    public function action_active() {
        $this->require_post();
        $user = $this->user_record($this->request->post('id'));
        $this->require_other_user($user);
        $active = $this->request->post('active');
        if (!in_array($active, array('0', '1'), true)) {
            throw new Controller_Helper_BlogHttpException(400, 'Trạng thái tài khoản không hợp lệ.');
        }
        $this->save_user_action($user, 'is_active', (int) $active, $active === '1' ? 'Đã kích hoạt tài khoản.' : 'Đã khóa tài khoản.');
    }

    public function action_supper() {
        $this->require_post();
        if (!$this->_user->getIs_superuser()) {
            throw new Controller_Helper_BlogHttpException(403, 'Bạn không có quyền thay đổi quyền quản trị hệ thống.');
        }
        $user = $this->user_record($this->request->post('id'));
        $this->require_other_user($user);
        $super = $this->request->post('super');
        if (!in_array($super, array('0', '1'), true)) {
            throw new Controller_Helper_BlogHttpException(400, 'Quyền quản trị không hợp lệ.');
        }
        $this->save_user_action($user, 'is_superuser', (int) $super, $super === '1' ? 'Đã cấp quyền quản trị hệ thống.' : 'Đã thu hồi quyền quản trị hệ thống.');
    }

    private function require_other_user(Domain_Entities_User $user) {
        if ((int) $user->getId() === (int) $this->_user->getId()) {
            throw new Controller_Helper_BlogHttpException(403, 'Không thể thực hiện thao tác này trên tài khoản đang đăng nhập.');
        }
    }

    private function save_user_action(Domain_Entities_User $user, $field, $value, $message) {
        $repository = (new Model_Service_User())->_rep;
        $update = $repository->db_update($repository->table_name())
            ->set(array($field => $value, 'modified' => date('Y-m-d')))
            ->where('id', '=', $user->getId());
        $id = $user->getId();
        $actions = array('password' => 'password', 'is_active' => 'status', 'is_superuser' => 'permission');
        Model_AdminAudit::write('user', $actions[$field], $id, function () use ($repository, $update, $id) {
            return $repository->db_execute($update) === null ? 0 : $id;
        });
        if ((int) $user->getId() !== (int) $this->_user->getId()) $this->clear_token_admin($user->getId());
        $this->finish_user_action($message);
    }

    private function finish_user_action($message) {
        Controller_Helper_Message::get_instance()->set_success($message);
        $this->redirect($this->user_return_url());
    }

    private function clear_token_admin($user_id) {
        $sessions = new Model_Service_Session_User();
        foreach ((array) $sessions->load_all(false, null, null, array('user_id' => $user_id)) as $session) {
            $session_id = (int) $session->get_data()->getId();
            if ($session_id > 0) $sessions->delete($session_id);
        }
    }

}

?>
