<?php

defined('SYSPATH') or die('No direct access allowed.');

/**
 * Service User 
 */
class Model_Service_Blog_Tag implements Domain_Dao_Interface_GenericObject {

    public $_rep;

    /**
     * 
     */
    public function __construct() {
        $this->_rep = Model_Blog_Tag::get_instance();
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

    /** Load tag names for the current page in one query. */
    public function names_by_blog_ids(array $blog_ids) {
        if (!$blog_ids) return array();
        $rows = DB::select('blog_tags.blog_id', 'tags.name')->from('blog_tags')
            ->join('tags')->on('tags.id', '=', 'blog_tags.tag_id')
            ->where('blog_tags.blog_id', 'IN', $blog_ids)
            ->order_by('tags.name', 'asc')->order_by('tags.id', 'asc')->execute('master');
        $names = array();
        foreach ($rows as $row) $names[(int) $row['blog_id']][] = $row['name'];
        return $names;
    }

    /** Replace tags on the same write connection used by Blog saves/transactions. */
    public function replace_for_blog($blog_id, array $tag_ids) {
        DB::delete('blog_tags')->where('blog_id', '=', (int) $blog_id)->execute('slave');
        foreach ($tag_ids as $tag_id) {
            DB::insert('blog_tags', array('blog_id', 'tag_id'))->values(array((int) $blog_id, (int) $tag_id))->execute('slave');
        }
    }

    public function delete_by_ids($s_id) {
        $this->_rep->clear();
        $this->_rep->where('id', 'in', DB::expr('(' . $s_id . ')'));
        $obj = $this->_rep->db_delete($this->_rep->table_name())
                ->where('id', 'in', DB::expr('(' . $s_id . ')'));
        return $this->_rep->db_execute($obj);
    }
    public function delete_by_blog_ids($s_id) {
        $this->_rep->clear();
        $this->_rep->where('blog_id', 'in', DB::expr('(' . $s_id . ')'));
        $obj = $this->_rep->db_delete($this->_rep->table_name())
                ->where('blog_id', 'in', DB::expr('(' . $s_id . ')'));
        return $this->_rep->db_execute($obj);
    }

    
}

?>
