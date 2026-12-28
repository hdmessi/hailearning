<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_Contact extends Controller_Admin {

    public function before()
    {
        parent::before();
        $this->use_tabler_layout('contact', 'Liên hệ');
    }

    public function action_list()
    {
        $query = $this->request->query();
        $params = array(
            'searchtext' => is_string($query['searchtext'] ?? null) ? trim($query['searchtext']) : '',
            'from_date' => $this->date_filter($query['from_date'] ?? null),
            'to_date' => $this->date_filter($query['to_date'] ?? null),
        );
        $size = is_string($query['size'] ?? null) ? (int) $query['size'] : 10;
        $params['size'] = in_array($size, array(10, 25, 50, 100), true) ? $size : 10;
        $page = is_string($query['page'] ?? null) ? max(1, (int) $query['page']) : 1;

        $filter = array();
        if ($params['searchtext'] !== '') {
            $term = $params['searchtext'];
            $filter = array(
                'where open' => '',
                'fullname' => array('like' => $term),
                'phone' => array('or like' => $term),
                'email' => array('or like' => $term),
                'message' => array('or like' => $term),
                'where close' => '',
            );
        }
        $from = $params['from_date'] === '' ? null : $params['from_date'] . ' 00:00:00';
        $to = $params['to_date'] === '' ? null : $params['to_date'] . ' 23:59:59';
        $service = new Model_Service_Contact();
        $total = (int) $service->get_contact(true, null, null, $filter, null, $from, $to);
        $pages = max(1, (int) ceil($total / $params['size']));
        $page = min($page, $pages);
        $offset = ($page - 1) * $params['size'];
        $contacts = $total ? $service->get_contact(false, $offset, $params['size'], $filter, array('id' => 'desc'), $from, $to) : array();

        $permissions = array();
        foreach (array('edit', 'active', 'process', 'deleted') as $action) {
            $permissions[$action] = Controller_Helper_Authentication::check_permission_admin('admin', 'contact', $action);
        }

        $this->template->content = View::factory('admin/contact/list')
            ->set('contacts', $contacts ?: array())
            ->set('params', $params)
            ->set('page', $page)
            ->set('pages', $pages)
            ->set('total', $total)
            ->set('permissions', $permissions);
    }

    public function action_edit()
    {
        $is_post = $this->request->method() === HTTP_Request::POST;
        if ($is_post) {
            $this->require_post();
        }
        $service = new Model_Service_Contact();
        $contact = $this->find_contact($service, $is_post ? $this->request->post('id') : $this->request->query('id'));
        if ($is_post) {
            $this->save_process($contact);
        }

        $this->template->content = View::factory('admin/contact/edit')
            ->set('contact', $contact)
            ->set('return_url', $this->list_url());
    }

    public function action_active()
    {
        $this->require_post();
        if (!Controller_Helper_Authentication::check_permission_admin('admin', 'contact', 'process')) {
            throw new Controller_Helper_BlogHttpException(403, 'Bạn chưa được cấp quyền xử lý liên hệ.');
        }
        $service = new Model_Service_Contact();
        $contact = $this->find_contact($service, $this->request->post('id'));
        $this->save_process($contact);
    }

    private function save_process(Domain_Entities_Contact $contact)
    {
        $process = $this->request->post('process');
        if (!in_array($process, array('0', '1'), true)) {
            throw new Controller_Helper_BlogHttpException(400, 'Trạng thái liên hệ không hợp lệ.');
        }
        $id = $contact->getId();
        Model_AdminAudit::write('contact', 'status', $id, function () use ($id, $process) {
            DB::update('contacts')->set(array('process' => (int) $process, 'modified' => date('Y-m-d H:i:s')))
                ->where('id', '=', $id)->execute('slave');
            return $id;
        });
        $this->finish(true, 'Đã cập nhật trạng thái liên hệ.');
    }

    public function action_deleted()
    {
        $this->require_post();
        $service = new Model_Service_Contact();
        $contact = $this->find_contact($service, $this->request->post('id'));
        $id = $contact->getId();
        Model_AdminAudit::write('contact', 'delete', $id, function () use ($id) {
            return DB::delete('contacts')->where('id', '=', $id)->execute('slave') ? $id : 0;
        });
        $this->finish(true, 'Đã xóa liên hệ.');
    }

    private function date_filter($value)
    {
        if (!is_string($value)) {
            return '';
        }
        foreach (array('Y-m-d', 'd/m/Y') as $format) {
            $date = DateTime::createFromFormat('!' . $format, $value);
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }
        return '';
    }

    private function find_contact(Model_Service_Contact $service, $id)
    {
        $contact = is_string($id) && ctype_digit($id) && (int) $id > 0 ? $service->load($id)?->get_data() : null;
        if (!$contact) {
            throw new Controller_Helper_BlogHttpException(404, 'Không tìm thấy liên hệ.');
        }
        return $contact;
    }

    private function list_url()
    {
        return $this->list_return_url('admin/contact/list', array('searchtext', 'from_date', 'to_date', 'size', 'page'));
    }

    private function finish($result, $success)
    {
        $message = Controller_Helper_Message::get_instance();
        if ($result) {
            $message->set_success($success);
        } else {
            $message->set_error('Không thực hiện được thao tác. Vui lòng thử lại.');
        }
        $this->redirect($this->list_url());
    }
}
