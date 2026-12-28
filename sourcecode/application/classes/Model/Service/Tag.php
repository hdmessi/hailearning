<?php

defined('SYSPATH') or die('No direct access allowed.');

/**
 * Service User 
 */
class Model_Service_Tag implements Domain_Dao_Interface_Generic {

    public $_rep;

    /**
     * 
     */
    public function __construct() {
        $this->_rep = Model_Tag::get_instance();
    }

    /**
     *
     * @return <type>
     */
    public function load($id) {
        return $this->_rep->load($id);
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
    public function load_all($is_count = false, $offset = null, $limit = null, $filter = null, $sort = null) {
        return $this->_rep->load_all($offset, $limit, $filter, $sort, $is_count);
    }

    public function listing_options() {
        return DB::select('id', 'name')->from('tags')
            ->order_by('name', 'asc')->order_by('id', 'asc')->execute('master')->as_array();
    }

    /**
     *
     * @param Domain_Entities_Entity $o_entity
     * @return <type> 
     */
    public function insert($o_entity) {
        return $this->_rep->insert_by($o_entity);
    }

    /**
     *
     * @param Domain_Entities_Entity $o_entity
     * @return <type>
     */
    public function update($o_entity) {
        return $this->_rep->update_by($o_entity);
    }

    /**
     *
     * @param <type> $id
     * @return <type> 
     */
    public function delete($id) {
        return $this->_rep->delete_by($id);
    }

    public function delete_by_ids($s_id) {
        $this->_rep->clear();
        $this->_rep->where('id', 'in', DB::expr('(' . $s_id . ')'));
        $obj = $this->_rep->db_delete($this->_rep->table_name())
                ->where('id', 'in', DB::expr('(' . $s_id . ')'));
        return $this->_rep->db_execute($obj);
    }
    public function get_by_alias($alias) {
        $this->_rep->clear();
        $this->_rep->builder_select('alias', array('where' => '='), $alias);
        return $this->_rep->query();
    }
}

?>
