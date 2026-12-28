<?php

defined('SYSPATH') or die('No direct script access.');

/**
 * Tạo tài khoản quản trị toàn quyền, hoặc đặt lại mật khẩu nếu tài khoản đã có.
 *
 *     php index.php --task=admin:create --username=admin --email=ban@example.com
 *
 * Lệnh sẽ hỏi mật khẩu; có thể truyền sẵn qua biến môi trường ADMIN_PASSWORD.
 */
class Task_Admin_Create extends Minion_Task {
    protected $_options = array('username' => null, 'email' => null);

    protected function _execute(array $params) {
        $username = strtolower(trim((string) $params['username']));
        $email = trim((string) $params['email']);
        if (!preg_match('/^[a-z0-9._-]{3,50}$/D', $username)) return $this->fail('Cần --username= từ 3 đến 50 ký tự (chữ thường, số, . _ -).');
        $password = getenv('ADMIN_PASSWORD') ?: $this->ask_password();
        if (mb_strlen($password) < 8 || strlen($password) > 72) return $this->fail('Mật khẩu cần từ 8 đến 72 ký tự.');
        $values = array('password' => Controller_Helper_Authentication::hash($password), 'is_active' => 1);
        $id = DB::select('id')->from('users')->where('username', '=', $username)->execute('slave')->get('id');
        if ($id) {
            // Giữ nguyên quyền hiện có của tài khoản.
            DB::update('users')->set($values)->where('id', '=', $id)->execute('slave');
            DB::delete('session_users')->where('user_id', '=', $id)->execute('slave');
            // Bộ đếm lưu theo mã băm (tên + IP) nên không tách riêng được: xoá hết để mở khoá đăng nhập ngay.
            DB::delete('throttle_hits')->execute('slave');
            return Minion_CLI::write('Đã đặt lại mật khẩu cho "' . $username . '".');
        }
        if (!Valid::email($email) || strlen($email) > 50) return $this->fail('Cần --email= hợp lệ, tối đa 50 ký tự.');
        $values += array('is_superuser' => 1, 'username' => $username, 'fullname' => $username, 'email' => $email, 'created' => date('Y-m-d H:i:s'));
        DB::insert('users', array_keys($values))->values(array_values($values))->execute('slave');
        Minion_CLI::write('Đã tạo tài khoản "' . $username . '". Đăng nhập tại /admin/auth/login');
    }

    /** Hàm có sẵn của Minion làm mất ký tự "\\" trong mật khẩu nên đọc trực tiếp tại đây. */
    private function ask_password() {
        fwrite(STDOUT, 'Mật khẩu (8-72 ký tự, không hiện khi gõ): ');
        $hide = DIRECTORY_SEPARATOR === '/' && stream_isatty(STDIN);
        if ($hide) shell_exec('stty -echo');
        $password = rtrim((string) fgets(STDIN), "\r\n");
        if ($hide) shell_exec('stty echo');
        Minion_CLI::write();
        return $password;
    }

    private function fail($message) {
        Minion_CLI::write($message);
        exit(1);
    }
}
