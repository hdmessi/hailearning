<?php

defined('SYSPATH') or die('No direct access allowed.');

class Domain_Dao_Permission_Controller implements Domain_Dao_Interface_Permission_Controller {

    /**
     *
     * @param <type> $id 
     */
    public function load($id){}

    /**
     *
     * @param <Integer> $offset
     * @param <Integer> $limit
     */
    public function load_all($is_count = false,$offset=null,$limit=null,$filter = null, $sort = null){}

    /**
     *
     * @param <Domain_Entities_Permission_Controller> $o_entity
     */
    public function insert($o_entity){}

    /**
     *
     * @param <Domain_Entities_Permission_Controller> $o_entity
     */
    public function update($o_entity){}

    /**
     *
     * @param <type> $id 
     */
    public function delete($id){}


    public function  get_by_name($name){}

    public function  get_by_parent_id($parent_id){}
}

?>
