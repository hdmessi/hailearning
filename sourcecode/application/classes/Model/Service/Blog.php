<?php

defined('SYSPATH') or die('No direct access allowed.');

class Model_Service_Blog implements Domain_Dao_Interface_Generic {

    /** @var Model_Blog */
    public $_rep;

    public function __construct() {
        $this->_rep = Model_Blog::get_instance();
    }

    /** @return Model_Blog|null */
    public function load($id) {
        return $this->_rep->load($id);
    }

    public function load_all($is_count = false, $offset = null, $limit = null, $filter = null, $sort = null) {
        return $this->_rep->load_all($offset, $limit, $filter, $sort, $is_count);
    }

    public function insert($o_entity) {
        $o_entity->setCreated(date('Y-m-d H:i:s'));
        return $this->_rep->insert_by($o_entity);
    }

    public function update($o_entity) {
        $o_entity->setModified(date('Y-m-d H:i:s'));
        return $this->_rep->update_by($o_entity);
    }

    public function delete($id) {
        return $this->_rep->delete_by($id);
    }

    /** Bài đã xuất bản và đã tới ngày đăng; kèm số bình luận đã duyệt. */
    private function published(array $columns) {
        $comments = DB::expr('(SELECT COUNT(*) FROM blog_comments WHERE blog_comments.blog_id = blogs.id AND blog_comments.active = 1)');
        return DB::select_array($columns)->select(array($comments, 'comments'))->from('blogs')
            ->where('blogs.active', '=', 1)->where('blogs.published_at', '<=', date('Y-m-d H:i:s'))
            ->order_by('blogs.order_no', 'desc')->order_by('blogs.published_at', 'desc')->order_by('blogs.id', 'desc');
    }

    const LIST_COLUMNS = array('blogs.id', 'blogs.title', 'blogs.alias', 'blogs.short_description', 'blogs.image', 'blogs.author', 'blogs.published_at');

    public function published_all() {
        return $this->published(self::LIST_COLUMNS)->execute('master')->as_array();
    }

    public function published_page($page, $size, $tag_id = 0) {
        $counter = DB::select(array(DB::expr('COUNT(*)'), 'total'))->from('blogs')
            ->where('active', '=', 1)->where('published_at', '<=', date('Y-m-d H:i:s'));
        $query = $this->published(self::LIST_COLUMNS);
        if ($tag_id) {
            $tagged = DB::select('blog_id')->from('blog_tags')->where('tag_id', '=', $tag_id);
            $counter->where('id', 'IN', $tagged);
            $query->where('blogs.id', 'IN', $tagged);
        }
        $total = (int) $counter->execute('master')->get('total');
        return array(
            'rows' => $query->limit($size)->offset(($page - 1) * $size)->execute('master')->as_array(),
            'pages' => max(1, (int) ceil($total / $size)), 'page' => $page, 'total' => $total,
        );
    }

    public function published_latest($limit) {
        return $this->published(self::LIST_COLUMNS)->limit($limit)->execute('master')->as_array();
    }

    public function published_by_alias($alias) {
        $row = $this->published(array('blogs.*'))->where('blogs.alias', '=', $alias)->limit(1)->execute('master')->current();
        if (!$row) return null;
        $row['gallery'] = array_filter((array) json_decode((string) $row['gallery'], true), 'is_string');
        $row['tags'] = DB::select('tags.name', 'tags.alias')->from('tags')->join('blog_tags')->on('blog_tags.tag_id', '=', 'tags.id')
            ->where('blog_tags.blog_id', '=', $row['id'])->order_by('tags.order_by')->order_by('tags.id')->execute('master')->as_array();
        return $row;
    }

    public function tag_by_alias($alias) {
        return DB::select('id', 'name', 'alias')->from('tags')->where('alias', '=', $alias)->execute('master')->current();
    }
}
