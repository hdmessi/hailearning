<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table User
 */

class Domain_Entities_Permission extends Domain_Entities_Entity {

    protected $name;
    protected $description;
    protected $controller_id;
    protected $back_url;

    protected $__controller;


    protected $_permissioncontroller;

    protected $_grouppermission;
    protected $_group;

    protected $_userpermission;
    protected $_user;
}

?>
