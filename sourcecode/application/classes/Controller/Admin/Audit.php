<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_Audit extends Controller_Admin {
    public function action_preview() {
        $this->action_list();
    }

    public function action_list() {
        if ((int) $this->_user->getIs_superuser() !== 1) {
            throw new Controller_Helper_BlogHttpException(403, 'Bạn chưa được cấp quyền xem nhật ký.');
        }
        if ($this->request->method() !== 'GET') {
            throw new Controller_Helper_BlogHttpException(405, 'Nhật ký chỉ cho phép xem.');
        }

        $db = Database::instance('slave');
        $db->set_charset('utf8mb4');
        $filters = array();
        foreach (array('module', 'actor', 'target', 'from', 'to') as $key) {
            $value = $this->request->query($key);
            $filters[$key] = is_string($value) ? mb_substr(trim($value), 0, 250) : '';
        }

        $table = Model_AdminAudit::TABLE;
        $query = DB::select()->from($table);
        if (isset(Model_AdminAudit::MODULES[$filters['module']])) {
            $query->where('module', '=', $filters['module']);
        }
        if (ctype_digit($filters['actor'])) $query->where('actor_id', '=', $filters['actor']);
        if ($filters['target'] !== '') {
            if (ctype_digit($filters['target'])) {
                $query->where('target_id', '=', $filters['target']);
            } else {
                $target = str_replace(array('!', '%', '_'), array('!!', '!%', '!_'), $filters['target']);
                $query->where(DB::expr('target LIKE ' . $db->quote('%' . $target . '%') . " ESCAPE '!'"), '=', 1);
            }
        }
        $timezone = new DateTimeZone('Asia/Ho_Chi_Minh');
        $utc = new DateTimeZone('UTC');
        foreach (array('from', 'to') as $key) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $filters[$key])) continue;
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $filters[$key], $timezone);
            if (!$date || $date->format('Y-m-d') !== $filters[$key]) continue;
            if ($key === 'to') $date = $date->modify('+1 day');
            $query->where('occurred_at', $key === 'to' ? '<' : '>=', $date->setTimezone($utc)->format('Y-m-d H:i:s'));
        }

        $size = 20;
        $count = clone $query;
        try {
            $total = (int) $count->select(array(DB::expr('COUNT(*)'), 'total'))->execute($db)->get('total');
            $pages = max(1, (int) ceil($total / $size));
            $requested_page = $this->request->query('page');
            $page = is_string($requested_page) && ctype_digit($requested_page)
                ? max(1, min($pages, (int) $requested_page)) : 1;
            $events = $query->select('id', 'occurred_at', 'actor', 'actor_id', 'module', 'action', 'target_id', 'target')
                ->order_by('occurred_at', 'DESC')->order_by('id', 'DESC')
                ->limit($size)->offset(($page - 1) * $size)->execute($db)->as_array();
            $actor_ids = DB::select('actor_id', array(DB::expr('MAX(id)'), 'latest_id'))
                ->from($table)->group_by('actor_id');
            $actors = DB::select('log.actor_id', 'log.actor')->from(array($table, 'log'))
                ->join(array($actor_ids, 'latest'))->on('log.id', '=', 'latest.latest_id')
                ->order_by('log.actor')->execute($db)->as_array('actor_id', 'actor');

            $detail = null;
            $detail_id = $this->request->query('event');
            if (is_string($detail_id) && ctype_digit($detail_id)) {
                $detail = DB::select()->from($table)->where('id', '=', $detail_id)->execute($db)->current();
                if ($detail) $detail['changes'] = json_decode($detail['changes'], true, 512, JSON_THROW_ON_ERROR);
            }
        } catch (Throwable $error) {
            Log::instance()->add(Log::ERROR, 'Cannot read audit logs (:type).', array(':type' => get_class($error)));
            throw new Controller_Helper_BlogHttpException(500, 'Chưa đọc được nhật ký thay đổi.');
        }

        $this->use_tabler_layout('audit', 'Nhật ký thay đổi');
        $this->template->content = View::factory('admin/audit/list', array(
            'modules' => Model_AdminAudit::MODULES,
            'actions' => Model_AdminAudit::ACTIONS,
            'actors' => $actors,
            'filters' => $filters,
            'events' => $events,
            'detail' => $detail,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
        ));
    }
}
