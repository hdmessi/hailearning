<?php

defined('SYSPATH') or die('No direct script access.');

/** Điểm tải ảnh/video dùng chung cho mọi form soạn nội dung; trả JSON. */
class Controller_Admin_Upload extends Controller_Admin {
    public $auto_render = false;

    public function action_image() { $this->save('save_image'); }
    public function action_video() { $this->save('save_video'); }

    private function save($method) {
        $this->require_post();
        $folder = $this->request->post('folder');
        $folder = in_array($folder, array('blog', 'page', 'program'), true) ? $folder : 'page';
        $needed = array('blog' => array('add', 'edit'), 'page' => array('edit'), 'program' => array('add', 'edit'));
        if (!array_filter($this->permissions($folder, $needed[$folder]))) {
            throw new Controller_Helper_BlogHttpException(403, 'Bạn chưa được cấp quyền thực hiện thao tác này.');
        }
        $this->response->headers('Content-Type', 'application/json; charset=utf-8');
        try {
            $url = Controller_Helper_Upload::$method($_FILES['file'] ?? null, $folder);
            $this->response->body(json_encode(array('name' => $url, 'url' => $url)));
        } catch (InvalidArgumentException $error) {
            $this->response->status(400)->body(json_encode(array('error' => $error->getMessage())));
        } catch (RuntimeException $error) {
            Kohana::$log->add(Log::ERROR, 'Upload: ' . $error->getMessage());
            $this->response->status(500)->body(json_encode(array('error' => $error->getMessage())));
        }
    }
}
