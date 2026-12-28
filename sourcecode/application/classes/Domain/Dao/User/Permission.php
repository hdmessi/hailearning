<?php

defined('SYSPATH') or die('No direct access allowed.');

class Domain_Dao_User_Permission implements Domain_Dao_Interface_User_Permission {

     /**
     *
     * @param <Domain_Entities_User_Permission> $o_entity
     */
    public function load($o_entity){}

    /**
     *
     * @param <Integer> $offset
     * @param <Integer> $limit
     */
    public function load_all($is_count = false,$offset=null,$limit=null,$filter = null, $sort = null){}

    /**
     *
     * @param <Domain_Entities_User_Permission> $o_entity
     */
    public function insert($o_entity){}

    /**
     *
     * @param <Domain_Entities_User_Permission> $o_entity
     */
    public function update($o_entity){}

    /**
     *
     * @param <Domain_Entities_User_Permission> $o_entity
     */
    public function delete($o_entity){}
}

?>
