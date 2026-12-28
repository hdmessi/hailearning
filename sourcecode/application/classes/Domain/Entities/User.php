<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table User
 */

class Domain_Entities_User extends Domain_Entities_Entity {

    protected $username;
    protected $password;
    protected $fullname;
    protected $avatar;
    protected $role;
    protected $description;
    protected $email;
    protected $is_active;
    protected $is_superuser;
    protected $created;
    protected $modified;
    protected $_group;
    protected $_usergroup;
    protected $_permission;
    protected $_userpermission;
    protected $_sessionuser;

}

?>
