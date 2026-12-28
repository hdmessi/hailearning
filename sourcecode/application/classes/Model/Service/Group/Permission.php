<?php

defined('SYSPATH') or die('No direct access allowed.');

/**
 * Service Group_Permission
 */
class Model_Service_Group_Permission implements Domain_Dao_Interface_Generic {

    public $_rep;

    /**
     * 
     */
    public function __construct()
    {
        $this->_rep = Model_Group_Permission::get_instance();
    }

    /**
     *
     * @return <type>
     */
    public function load($o_entity)
    {
        return $this->_rep->load($o_entity);
    }

    /**
     *
     * @param <type> $offset
     * @param <type> $limit
     * @param <type> $filter
     * @param <type> $sort
     * @param <type> $count
     * @return <type>
     */
    public function load_all($is_count = false, $offset=null, $limit=null, $filter = null, $sort = null)
    {
        return $this->_rep->load_all($offset, $limit, $filter, $sort, $is_count);
    }

    /**
     *
     * @param Domain_Entities_Group_Permission $o_entity
     * @return <type> 
     */
    public function insert($o_entity)
    {
        return $this->_rep->insert_by($o_entity);
    }

    /**
     *
     * @param Domain_Entities_Group_Permission $o_entity
     * @return <type>
     */
    public function update($o_entity)
    {
        return $this->_rep->update_by($o_entity);
    }

    /**
     *
     * @param <type> $id
     * @return <type> 
     */
    public function delete($o_entity)
    {
        return $this->_rep->delete_by($o_entity);
    }

    public function delete_by_groupids($group_ids)
    {
        $obj = $this->_rep->db_delete($this->_rep->table_name())
                ->where('group_id','in', DB::expr('(' . $group_ids . ')'));
        return $this->_rep->db_execute($obj);
    }

}

?>
