<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table Contact
 */

class Domain_Entities_Contact extends Domain_Entities_Entity {

    protected $fullname;
    protected $code;
    protected $phone;
    protected $email;
    protected $message;
    protected $source;
    protected $address;
    protected $appointment_date;
    protected $program;
    protected $topics;
    protected $process;
    protected $created;
    protected $modified;
}

?>
