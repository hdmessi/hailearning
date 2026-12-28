<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table Group
 */

class Domain_Entities_Group extends Domain_Entities_Entity {

    protected $name;
    protected $description;

    protected $_grouppermission;
    protected $_permission;
    protected $_user;
    protected $_usergroup;
}

?>
