<?php

defined('SYSPATH') or die('No direct access allowed.');

/**
 * Service User 
 */
class Model_Service_User extends Domain_Dao_User {

    /** @var Model_User */
    public $_rep;

    /**
     * 
     */
    public function __construct()
    {
        $o_repository_manager = new Domain_Repositories_RepositoryManager;
        $this->_rep = $o_repository_manager->getUserRepository();
    }

    /**
     *
     * @return Model_User|null
     */
    public function load($id)
    {
        return $this->_rep->load($id);
    }

    /**
     *
     * @param <type> $offset
     * @param <type> $limit
     * @param <type> $filter
     * @param <type> $sort
     * @param <type> $count
     * @return <type>
     */
    public function load_all($is_count = false, $offset=null, $limit=null, $filter = null, $sort = null)
    {
        return $this->_rep->load_all($offset, $limit, $filter, $sort, $is_count);
    }

    /**
     *
     * @param Domain_Entities_Entity $o_entity
     * @return <type> 
     */
    public function insert($o_entity)
    {
        return $this->_rep->insert_by($o_entity);
    }

    /**
     *
     * @param Domain_Entities_Entity $o_entity
     * @return <type>
     */
    public function update($o_entity)
    {
        return $this->_rep->update_by($o_entity);
    }

    /**
     *
     * @param <type> $id
     * @return <type> 
     */
    public function delete($id)
    {
        return $this->_rep->delete_by($id);
    }

    /**
     *
     * @param <type> $o_user
     * @return <type> 
     */
    public static function username_available($o_user)
    {
        $row = DB::select('password')->from('users')
            ->where('username', '=', trim(strtolower($o_user->getUsername())))
            ->where('is_active', '=', 1)->limit(1)->execute('master')->current();
        // Luôn chạy password_verify để thời gian phản hồi không lộ tên đăng nhập.
        $hash = $row ? (string) $row['password'] : '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        return password_verify((string) $o_user->getPassword(), $hash) && $row;
    }

    /**
     *
     * @param <type> $username
     * @param <type> $password
     * @param <type> $file
     * @return <type> 
     */
    public function validate_login($username, $password, $file)
    {
        $this->_rep->clear();
        $this->_rep->values(Arr::map('trim', array('username' => $username, 'password' => $password), array('username')));
        $o_valid = $this->_rep->validation();
        $o_valid->rule('username', 'not_empty');
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['username'];
        }
        $o_valid->rule('password', 'not_empty');
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['password'];
        }
        $o_user = new Domain_Entities_User();
        $o_user->setUsername($username);
        $o_user->setPassword($password);
        $o_valid->bind(':model', $o_user);
        $o_valid->rule('username', 'Model_Service_User::username_available', array(':model'));
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['username'];
        }

        return "";
    }

    /**
     *
     * @param <type> $o_user
     * @return <type> 
     */
    public static function username_add_available($o_user)
    {
        $s_category = new Model_Service_User;
        $s_category->_rep->clear();
        $s_category->_rep->builder_select('username', array('where' => '='), trim($o_user->getUsername()));
        $n_count = $s_category->_rep->get_count();
        return $n_count > 0 ? false : true;
    }

    /**
     *
     * @param <type> $o_user
     * @return <type>
     */
    public static function email_add_available($o_user)
    {
        $s_category = new Model_Service_User;
        $s_category->_rep->clear();
        $s_category->_rep->builder_select('email', array('where' => '='), trim($o_user->getEmail()));
        $n_count = $s_category->_rep->get_count();
        return $n_count > 0 ? false : true;
    }

    /**
     *
     * @param <type> $o_user
     * @param <type> $file
     * @return <type> 
     */
    public function valid_add($o_user, $file)
    {
        $this->_rep->clear();
        $this->_rep->values(Arr::map('trim', array('username' => $o_user->getUsername(), 'password' => $o_user->getPassword(), 'email' => $o_user->getEmail(), 'fullname' => $o_user->getFullname()), array('username','email')));
        $o_valid = $this->_rep->validation();
        $o_valid->rule('username', 'not_empty');
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['username'];
        }
        $o_valid->rule('password', 'not_empty');
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['password'];
        }
        $o_valid->bind(':model', $o_user);
        $o_valid->rule('username', 'Model_Service_User::username_add_available', array(':model'));
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['username'];
        }
       
        $o_valid->bind(':model1', $o_user);
        $o_valid->rule('email', 'Model_Service_User::email_add_available', array(':model1'));

        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['email'];
        }
        $o_valid->rule('fullname', 'not_empty');
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['fullname'];
        }
        return "";
    }

    /**
     *
     * @param <type> $o_user
     * @return <type> 
     */
    public static function username_edit_available($o_user)
    {
        $s_category = new Model_Service_User;
        $s_category->_rep->clear();
        $s_category->_rep->builder_select('username', array('where' => '='), trim($o_user->getUsername()));
        $s_category->_rep->builder_select('id', array('where' => '!='), trim($o_user->getId()));
        $n_count = $s_category->_rep->get_count();
        return $n_count > 0 ? false : true;
    }

    /**
     *
     * @param <type> $o_user
     * @return <type>
     */
    public static function email_edit_available($o_user)
    {
        $s_category = new Model_Service_User;
        $s_category->_rep->clear();
        $s_category->_rep->builder_select('email', array('where' => '='), trim($o_user->getEmail()));
        $s_category->_rep->builder_select('id', array('where' => '!='), trim($o_user->getId()));
        $n_count = $s_category->_rep->get_count();
        return $n_count > 0 ? false : true;
    }

    /**
     *
     * @param <type> $o_user
     * @param <type> $file
     * @return <type>
     */
    public function valid_edit($o_user, $file)
    {
        $this->_rep->clear();
        $this->_rep->values(Arr::map('trim', array('username' => $o_user->getUsername(), 'password' => $o_user->getPassword(), 'email' => $o_user->getEmail()), array('username','email')));
        
        $o_valid = $this->_rep->validation();
        $o_valid->rule('username', 'not_empty');
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['username'];
        }
        $o_valid->rule('password', 'not_empty');
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['password'];
        }
        $o_valid->bind(':model', $o_user);
        $o_valid->rule('username', 'Model_Service_User::username_edit_available', array(':model'));
        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['username'];
        }

        $o_valid->bind(':model1', $o_user);
        $o_valid->rule('email', 'Model_Service_User::email_edit_available', array(':model1'));

        if (!$o_valid->check())
        {
            $errors = $o_valid->errors($file);
            return $errors['email'];
        }
        
        return "";
    }

    /**
     *
     * @param <type> $s_id
     * @return <type>
     */
    public function delete_by_ids($s_id)
    {
        $obj = $this->_rep->db_delete($this->_rep->table_name())
                ->where('id', 'in', DB::expr('(' . $s_id . ')'));
        return $this->_rep->db_execute($obj);
    }

    /**
     *
     * @param <type> $s_username
     * @return <type> 
     */
    public function get_by_username($s_username)
    {
        $this->_rep->clear();
        $s_username = strtolower(trim($s_username));
        $this->_rep->select();
        $this->_rep->builder_select('username', array('where' => '='), $s_username);
        return $this->_rep->query();
    }

    /** @return string[] "controller/action" được cấp trực tiếp hoặc qua nhóm. */
    public function granted_permissions($user_id)
    {
        $direct = DB::select('permission_id')->from('user_permissions')->where('user_id', '=', (int) $user_id);
        $by_group = DB::select('group_permissions.permission_id')->from('group_permissions')
            ->join('user_groups')->on('user_groups.group_id', '=', 'group_permissions.group_id')
            ->where('user_groups.user_id', '=', (int) $user_id);
        $rows = DB::select(array('permission_controllers.name', 'controller'), array('permissions.name', 'action'))
            ->from('permissions')->join('permission_controllers')->on('permission_controllers.id', '=', 'permissions.controller_id')
            ->where('permissions.id', 'IN', $direct)->or_where('permissions.id', 'IN', $by_group)->execute('master');
        $granted = array();
        foreach ($rows as $row) $granted[] = $row['controller'] . '/' . $row['action'];
        return $granted;
    }

}
