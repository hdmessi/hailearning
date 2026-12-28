<?php

defined('SYSPATH') or die('No direct access allowed.');

/**
 * Service Group_Permission
 */
class Model_Service_User_Group extends Domain_Dao_User_Group {

    public $_rep;

    /**
     * 
     */
    public function __construct()
    {
        $o_repository_manager = new Domain_Repositories_RepositoryManager;
        $this->_rep = $o_repository_manager->getUserGroupRepository();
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
     * @param Domain_Entities_User_Group $o_entity
     * @return <type> 
     */
    public function insert($o_entity)
    {
        return $this->_rep->insert_by($o_entity);
    }

    /**
     *
     * @param Domain_Entities_User_Group $o_entity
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

    /**
     *
     * @param <type> $user_ids
     * @return <type> 
     */
    public function delete_by_user_ids($user_ids)
    {
        $obj = $this->_rep->db_delete($this->_rep->table_name())
                        ->where('user_id', 'in', DB::expr('(' . $user_ids . ')'));
        return $this->_rep->db_execute($obj);
    }

    /**
     *
     * @param <type> $group_ids
     * @return <type> 
     */
    public function delete_by_group_ids($group_ids)
    {
        $obj = $this->_rep->db_delete($this->_rep->table_name())
                        ->where('group_id', 'in', DB::expr('(' . $group_ids . ')'));
        return $this->_rep->db_execute($obj);
    }

}

?>
