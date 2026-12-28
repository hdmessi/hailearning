<?php

defined('SYSPATH') or die('No direct script access.');

/** Audit snapshots and inserts use the same write connection as the admin mutation. */
class Model_AdminAudit extends Model {
    const TABLE = 'admin_audit_logs';

    const MODULES = array(
        'page' => 'Nội dung trang', 'program' => 'Chương trình học', 'blog' => 'Tin tức', 'tag' => 'Thẻ bài viết',
        'contact' => 'Liên hệ', 'comment' => 'Bình luận', 'user' => 'Tài khoản quản trị',
    );

    const ACTIONS = array(
        'create' => array('Tạo mới', 'green'), 'update' => array('Cập nhật', 'blue'),
        'delete' => array('Xóa', 'red'), 'status' => array('Đổi trạng thái', 'blue'),
        'password' => array('Đổi mật khẩu', 'yellow'), 'permission' => array('Đổi quyền', 'yellow'),
    );

    private const RECORDS = array(
        'page' => array('page_contents', 'title', array('data' => 'Nội dung')),
        'program' => array('programs', 'title', array(
            'title' => 'Tên chương trình', 'category' => 'Bậc học', 'alias' => 'Đường dẫn', 'university' => 'Trường',
            'logo' => 'Logo', 'image' => 'Ảnh đại diện', 'status' => 'Tình trạng tuyển sinh', 'active' => 'Trạng thái',
            'order_no' => 'Thứ tự', 'data' => 'Nội dung chi tiết',
        )),
        'blog' => array('blogs', 'title', array(
            'title' => 'Tiêu đề', 'alias' => 'Đường dẫn', 'short_description' => 'Mô tả ngắn',
            'description' => 'Nội dung', 'quote' => 'Trích dẫn', 'description_after' => 'Nội dung sau trích dẫn',
            'image' => 'Ảnh đại diện', 'gallery' => 'Ảnh trong bài', 'author' => 'Tác giả', 'published_at' => 'Ngày đăng',
            'active' => 'Trạng thái', 'order_no' => 'Thứ tự',
        )),
        'comment' => array('blog_comments', 'fullname', array('active' => 'Trạng thái')),
        'tag' => array('tags', 'name', array('name' => 'Tên thẻ', 'alias' => 'Đường dẫn')),
        'contact' => array('contacts', 'code', array('code' => 'Mã liên hệ', 'process' => 'Trạng thái')),
        'user' => array('users', 'username', array(
            'username' => 'Tên đăng nhập', 'fullname' => 'Họ tên', 'role' => 'Chức vụ',
            'description' => 'Ghi chú', 'email' => 'Email', 'avatar' => 'Ảnh đại diện',
            'is_active' => 'Trạng thái', 'is_superuser' => 'Toàn quyền',
        )),
    );

    private const SUMMARY_FIELDS = array('description', 'description_after', 'quote', 'gallery', 'data', 'email');

    public static function begin() {
        $db = Database::instance('slave');
        $db->set_charset('utf8mb4');
        if (!$db->begin()) throw new RuntimeException('Cannot start audited transaction.');
        return $db;
    }

    public static function commit(Database $db) {
        if (!$db->commit()) throw new RuntimeException('Cannot commit audited transaction.');
    }

    public static function snapshot(Database $db, $module, $id, $lock = true, $required = true) {
        if (!$id) return null;
        [$table, $name, $fields] = self::RECORDS[$module];
        $columns = isset($fields[$name]) ? array() : array($name);
        foreach ($fields as $key => $label) {
            $columns[] = in_array($key, self::SUMMARY_FIELDS, true)
                ? array(DB::expr("SHA2(NULLIF(" . $db->quote_column($key) . ", ''), 256)"), $key)
                : $key;
        }
        $query = DB::select_array($columns)->from($table)->where('id', '=', $id);
        $record = $lock
            ? DB::query(Database::SELECT, $query->compile($db) . ' FOR UPDATE')->execute($db)->current()
            : $query->execute($db)->current();
        if (!$record) {
            if ($lock && $required) throw new RuntimeException('Audit target no longer exists.');
            return null;
        }

        $values = array();
        foreach ($fields as $key => $label) {
            $values[$label] = $record[$key];
            if (in_array($key, self::SUMMARY_FIELDS, true) && $record[$key] !== null) {
                $values[$label] = array('digest' => $record[$key]);
            }
        }
        if ($module === 'blog') {
            $values['Thẻ'] = self::related_ids($db, 'blog_tags', 'blog_id', $id, 'tag_id');
        } elseif ($module === 'tag') {
            $values['Số bài viết gắn thẻ'] = DB::select(array(DB::expr('COUNT(*)'), 'total'))
                ->from('blog_tags')->where('tag_id', '=', $id)->execute($db)->get('total');
        } elseif ($module === 'user') {
            $values['Nhóm tài khoản'] = self::related_ids($db, 'user_groups', 'user_id', $id, 'group_id');
            $values['Quyền riêng'] = self::related_ids($db, 'user_permissions', 'user_id', $id, 'permission_id');
        }
        return array('target' => $record[$name] ?: '#' . $id, 'values' => $values);
    }

    private static function related_ids(Database $db, $table, $foreign, $id, $column) {
        $ids = DB::select($column)->from($table)->where($foreign, '=', $id)->order_by($column)->execute($db)->as_array(null, $column);
        return implode(', ', $ids);
    }

    /** Use inside an existing transaction, after the mutation succeeds. */
    public static function record(Database $db, $module, $action, $id, ?array $before, ?array $after) {
        if (($action === 'delete' && (!$before || $after)) || ($action !== 'delete' && !$after)) {
            throw new RuntimeException('Audit snapshot does not match the write.');
        }
        $old = $before['values'] ?? array();
        $new = $after['values'] ?? array();
        $changes = array();
        foreach ($old + $new as $label => $value) {
            $previous = $old[$label] ?? null;
            $current = $new[$label] ?? null;
            if ($previous !== $current) {
                if (is_array($previous) || is_array($current)) {
                    $changes[] = array($label, $previous ? 'Đã có dữ liệu' : null,
                        $current ? ($previous ? 'Đã thay đổi' : 'Đã thêm dữ liệu') : null);
                } else {
                    $changes[] = array($label, $previous, $current);
                }
            }
        }
        if (!$changes && in_array($action, array('update', 'status', 'permission'), true)) return;

        $user = Controller_Helper_Authentication::get_session();
        if (!$user || !(int) $user->getId()) throw new RuntimeException('Missing audit actor.');
        DB::insert(self::TABLE, array('occurred_at', 'actor_id', 'actor', 'module', 'action', 'target_id', 'target', 'changes'))
            ->values(array(gmdate('Y-m-d H:i:s'), $user->getId(), $user->getUsername(), $module, $action, $id,
                $after['target'] ?? $before['target'], self::encode($changes)))
            ->execute($db);
    }

    /** Run a mutation that does not already own a transaction. The callback returns the saved ID. */
    public static function write($module, $action, $id, callable $save) {
        $db = null;
        try {
            $db = self::begin();
            $before = self::snapshot($db, $module, $id);
            $saved_id = (int) $save($before);
            if (!$saved_id || ($id && (int) $id !== $saved_id)) throw new RuntimeException('Audited write failed.');
            $after = $action === 'delete' ? null : self::snapshot($db, $module, $saved_id, false);
            self::record($db, $module, $action, $saved_id, $before, $after);
            self::commit($db);
            return $saved_id;
        } catch (Throwable $error) {
            if ($db) $db->rollback();
            Log::instance()->add(Log::ERROR, 'Audited write failed for :module/:action (:type).',
                array(':module' => $module, ':action' => $action, ':type' => get_class($error)));
            throw new Controller_Helper_BlogHttpException(500, 'Không lưu được thay đổi và nhật ký. Vui lòng thử lại.');
        }
    }

    private static function encode(array $value) {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }
}
