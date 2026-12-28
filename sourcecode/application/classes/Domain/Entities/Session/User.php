<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table User
 */

class Domain_Entities_Session_User extends Domain_Entities_Entity {

    protected $session_key;
    protected $expired;
    protected $user_id;
    protected $created;
    protected $modified;
}

?>
