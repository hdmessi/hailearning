<?php

defined('SYSPATH') or die('No direct access allowed.');

/**
 * Service User 
 */
class Model_Service_Contact implements Domain_Dao_Interface_Generic {

    /** @var Model_Contact */
    public $_rep;

    /**
     * 
     */
    public function __construct() {
        $this->_rep = Model_Contact::get_instance();
    }

    /**
     *
     * @return Model_Contact|null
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

    /**
     *
     * @param Domain_Entities_Entity $o_entity
     * @return Model_Contact|null
     */
    public function insert($o_entity) {
        $o_entity->setCreated(date("Y-m-d H:i:s", strtotime('now')));
        return $this->_rep->insert_by($o_entity);
    }

    /**
     *
     * @param Domain_Entities_Entity $o_entity
     * @return <type>
     */
    public function update($o_entity) {
        $o_entity->setModified(date("Y-m-d H:i:s", strtotime('now')));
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

    public function get_contact($is_count = false, $offset = null, $limit = null, $filter = null, $sort = null,$from_date = null, $to_date= null)
    {
        
        $this->_rep->clear();
        
        $this->_rep->builder_select('', array('limit' => $limit, 'offset' => $offset));
        // filter date 
        if (!empty($from_date))
        {
            $this->_rep->builder_select('created', array('where' => '>='),$from_date);
        }
        if (!empty($to_date))
        {
            $this->_rep->builder_select('created', array('where' => '<='),$to_date);
        }
        $this->_rep->build_filter($this->_rep,$filter);
        if($is_count){
            return $this->_rep->get_count();
        }
        else{
            $this->_rep->build_sort($this->_rep,$sort);
            return $this->_rep->query_all();
        }
        
    }

}

?>
