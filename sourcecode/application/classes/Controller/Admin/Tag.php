<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_Tag extends Controller_Admin {

    public function before() {
        parent::before();
        $this->use_tabler_layout('tag', 'Thẻ nội dung');
        $this->add_js(array('admin-tag'));
    }

    private function list_url() {
        return URL::site('admin/tag/list');
    }

    private function list_params(array $query) {
        return array(
            'q' => is_string($query['q'] ?? null) ? mb_substr(trim($query['q']), 0, 100) : '',
            'size' => in_array($query['size'] ?? null, array('10', '20', '50'), true) ? (int) $query['size'] : 10,
            'page' => is_string($query['page'] ?? null) ? max(1, (int) $query['page']) : 1,
        );
    }

    private function return_url() {
        $params = $this->list_params($this->request->method() === 'POST' ? $this->request->post() : $this->request->query());
        return $this->list_url() . '?' . http_build_query($params);
    }

    public function action_list() {
        $params = $this->list_params($this->request->query());
        $filter = $params['q'] === '' ? null : array(
            'where open' => '',
            'name' => array('like' => $params['q']),
            'alias' => array('or like' => $params['q']),
            'where close' => '',
        );
        $service = new Model_Service_Tag();
        $total = $service->load_all(true, null, null, $filter);
        if ($total === null) throw new Controller_Helper_BlogHttpException(500, 'Không tải được danh sách thẻ.');
        $size = $params['size'];
        $pages = max(1, (int) ceil($total / $size));
        $params['page'] = min($params['page'], $pages);
        $tags = $service->load_all(false, ($params['page'] - 1) * $size, $size, $filter, array('name' => 'asc', 'id' => 'asc'));
        if ($tags === null) throw new Controller_Helper_BlogHttpException(500, 'Không tải được danh sách thẻ.');
        $permissions = array();
        foreach (array('add', 'edit', 'deleted') as $action) {
            $permissions[$action] = Controller_Helper_Authentication::check_permission_admin('admin', 'tag', $action);
        }
        $this->template->content = View::factory('admin/tag/list')
            ->set('tags', $tags)->set('params', $params)->set('permissions', $permissions)
            ->set('total', (int) $total)->set('pages', $pages);
    }

    public function action_add() { $this->form(false); }
    public function action_edit() { $this->form(true); }

    private function form($editing) {
        $service = new Model_Service_Tag();
        $tag = new Domain_Entities_Tag();
        $submitted = $this->request->method() === 'POST';
        if ($submitted) $this->require_post();
        if ($editing) {
            $id = $submitted ? $this->request->post('id') : $this->request->query('id');
            $model = is_string($id) && ctype_digit($id) ? $service->load((int) $id) : null;
            $tag = $model ? $model->get_data() : null;
            if (!$tag || !$tag->getId()) $this->redirect($this->return_url());
        }
        $errors = array();
        if ($submitted) {
            $values = $this->request->post();
            $name = is_string($values['name'] ?? null) ? trim($values['name']) : '';
            $alias = is_string($values['alias'] ?? null) ? trim($values['alias']) : '';
            $tag->setName($name);
            $tag->setAlias($alias);
            if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Tên thẻ cần có nội dung và tối đa 100 ký tự.';
            if ($alias === '' || mb_strlen($alias) > 100) $errors[] = 'Đường dẫn cần có nội dung và tối đa 100 ký tự.';
            if (!$errors) {
                $filter = array('alias' => $alias);
                if ($editing) $filter['id'] = array('!=' => $tag->getId());
                $duplicates = $service->load_all(true, null, null, $filter);
                if ($duplicates === null) {
                    $errors[] = 'Không kiểm tra được đường dẫn. Vui lòng thử lại.';
                } elseif ($duplicates) {
                    $errors[] = 'Đường dẫn đã tồn tại.';
                } else {
                    $now = date('Y-m-d H:i:s');
                    $id = (int) $tag->getId();
                    try {
                        Model_AdminAudit::write('tag', $editing ? 'update' : 'create', $id, function () use ($editing, $tag, $service, $now) {
                            if ($editing) {
                                $tag->setModified($now);
                                $saved = $service->update($tag);
                            } else {
                                $tag->setImage('');
                                $tag->setOrder_By(0);
                                $tag->setCreated($now);
                                $saved = $service->insert($tag);
                            }
                            return $saved?->get_data()?->getId();
                        });
                    } catch (Controller_Helper_BlogHttpException $error) {
                        $errors[] = 'Chưa lưu được thẻ. Vui lòng thử lại.';
                    }
                    if (!$errors) {
                        Controller_Helper_Message::get_instance()->set_success($editing ? 'Đã cập nhật thẻ.' : 'Đã tạo thẻ.');
                        $this->redirect($this->return_url());
                    }
                }
            }
        }
        $this->template->content = View::factory('admin/tag/form')->set('tag', $tag)
            ->set('editing', $editing)->set('errors', $errors)
            ->set('params', $this->list_params($submitted ? $this->request->post() : $this->request->query()))
            ->set('return_url', $this->return_url());
    }

    public function action_deleted() {
        $this->require_post();
        $single = $this->request->post('single_id');
        $ids = $single !== null ? array($single) : $this->request->post('id');
        if (!is_array($ids) || !$ids || count($ids) > 50) {
            Controller_Helper_Message::get_instance()->set_error('Vui lòng chọn thẻ cần xóa.');
            $this->redirect($this->return_url());
        }
        foreach ($ids as $id) {
            if (!is_string($id) || !ctype_digit($id) || (int) $id < 1 || (int) $id > 4294967295) {
                throw new Controller_Helper_BlogHttpException(400, 'Mã thẻ không hợp lệ.');
            }
        }
        $ids = array_unique(array_map('intval', $ids));
        $db = Model_AdminAudit::begin();
        try {
            sort($ids);
            $before = array();
            foreach ($ids as $id) {
                $snapshot = Model_AdminAudit::snapshot($db, 'tag', $id, true, false);
                if ($snapshot) $before[$id] = $snapshot;
            }
            $deleted = DB::delete('tags')->where('id', 'IN', $ids)->execute($db);
            DB::delete('blog_tags')->where('tag_id', 'IN', $ids)->execute($db);
            foreach ($before as $id => $snapshot) {
                Model_AdminAudit::record($db, 'tag', 'delete', $id, $snapshot, null);
            }
            Model_AdminAudit::commit($db);
        } catch (Exception $error) {
            $db->rollback();
            Kohana_Exception::log($error);
            throw new Controller_Helper_BlogHttpException(500, 'Chưa xóa được thẻ. Vui lòng thử lại.');
        }
        $message = Controller_Helper_Message::get_instance();
        if ($deleted) $message->set_success('Đã xóa ' . $deleted . ' thẻ.');
        else $message->set_error('Không tìm thấy thẻ cần xóa.');
        $this->redirect($this->return_url());
    }
}
