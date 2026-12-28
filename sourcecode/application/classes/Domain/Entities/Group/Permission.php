<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table Group_Permission 
 */

class Domain_Entities_Group_Permission extends Domain_Entities_EntityObject {

    protected $permission_id;
    protected $group_id;

    /**
     * ManyToOne
     */
    protected $_permission = array();
    /**
     * ManyToOne
     */
    protected $_group = array();
}

?>
