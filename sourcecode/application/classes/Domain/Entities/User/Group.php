<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table User_Group
 */

class Domain_Entities_User_Group extends Domain_Entities_EntityObject {

    protected $user_id;
    protected $group_id;

    /**
     * ManyToOne
     */
    protected $_user = array();
    /**
     * ManyToOne
     */
    protected $_group = array();
}

?>
