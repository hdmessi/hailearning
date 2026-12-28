<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table User_Permission
 */

class Domain_Entities_User_Permission extends Domain_Entities_EntityObject {

    protected $user_id;
    protected $permission_id;

    /**
     * ManyToOne
     */
    protected $_user = array();
    /**
     * ManyToOne
     */
    protected $_permission = array();
}

?>
