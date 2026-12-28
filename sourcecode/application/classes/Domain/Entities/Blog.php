<?php

defined('SYSPATH') or die('No direct access allowed.');

/*
 * Object of table Blog
 */

class Domain_Entities_Blog extends Domain_Entities_Entity {

    protected $title;
    protected $alias;
    protected $short_description;
    protected $description;
    protected $image;
    protected $active;
    protected $author;
    protected $gallery;
    protected $quote;
    protected $description_after;
    protected $published_at;
    protected $order_no;
    protected $user_id;
    protected $created;
    protected $modified;

}

?>
