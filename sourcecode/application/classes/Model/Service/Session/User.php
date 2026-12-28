<?php

defined('SYSPATH') or die('No direct access allowed.');

/**
 * Service Session_User
 */
class Model_Service_Session_User implements Domain_Dao_Interface_Generic {

    public $_rep;

    /**
     * 
     */
    public function __construct() {
        $this->_rep = Model_Session_User::get_instance();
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

    /**
     *
     * @param <type> $user_id
     * @return <type> 
     */
    public function get_by_user_id($user_id) {
        $this->_rep->clear();
        $this->_rep->builder_select('user_id', array('where' => '='), $user_id);
        return $this->_rep->query();
    }

    /**
     *
     * @param <type> $user_id
     * @return <type> 
     */
    public function delete_by_user($user_id) {
        $o_su = $this->get_by_user_id($user_id);
        if (empty($o_su)) {
            return false;
        }
        $o_entity_us = $o_su->get_data();
        if ($o_entity_us->getId() <= 0) {
            return false;
        }
        return $this->delete($o_entity_us->getId());
    }
    

    public function get_by_sso_session_key($sso_session_key) {
        $this->_rep->clear();
        $this->_rep->builder_select('sso_session_key', array('where' => '='), $sso_session_key);

        return $this->_rep->query();
    }

}

?>
