<?php

defined('SYSPATH') or die('No direct access allowed.');

/** Bình luận bài viết. Bình luận mới luôn ở trạng thái chờ duyệt. */
class Model_Service_Comment {
    public function add($blog_id, array $values) {
        return DB::insert('blog_comments', array_merge(array('blog_id', 'created'), array_keys($values)))
            ->values(array_merge(array((int) $blog_id, date('Y-m-d H:i:s')), array_values($values)))->execute('slave')[0];
    }

    public function approved($blog_id) {
        return DB::select('fullname', 'content', 'created')->from('blog_comments')
            ->where('blog_id', '=', (int) $blog_id)->where('active', '=', 1)
            ->order_by('created')->order_by('id')->execute('master')->as_array();
    }

    public function find($id) {
        return is_string($id) && ctype_digit($id)
            ? DB::select()->from('blog_comments')->where('id', '=', $id)->execute('slave')->current() : null;
    }

    public function page($status, $search, $page, $size) {
        $query = DB::select()->from('blog_comments')->join('blogs', 'LEFT')->on('blogs.id', '=', 'blog_comments.blog_id');
        if ($status !== '') $query->where('blog_comments.active', '=', $status);
        if ($search !== '') {
            $like = '%' . addcslashes($search, '\\%_') . '%';
            $query->where_open();
            foreach (array('fullname', 'email', 'phone', 'content') as $column) $query->or_where('blog_comments.' . $column, 'LIKE', $like);
            $query->where_close();
        }
        $count = clone $query;
        $total = (int) $count->select(array(DB::expr('COUNT(*)'), 'total'))->execute('master')->get('total');
        $pages = max(1, (int) ceil($total / $size));
        $page = min($page, $pages);
        $rows = $query->select('blog_comments.*', array('blogs.title', 'blog_title'), array('blogs.alias', 'blog_alias'))
            ->order_by('blog_comments.id', 'desc')->limit($size)->offset(($page - 1) * $size)->execute('master')->as_array();
        return compact('rows', 'total', 'page', 'pages');
    }

    public function set_active($id, $active) {
        Model_AdminAudit::write('comment', 'status', $id, function () use ($id, $active) {
            DB::update('blog_comments')->set(array('active' => $active, 'modified' => date('Y-m-d H:i:s')))->where('id', '=', $id)->execute('slave');
            return $id;
        });
    }

    public function delete($id) {
        Model_AdminAudit::write('comment', 'delete', $id, function () use ($id) {
            return DB::delete('blog_comments')->where('id', '=', $id)->execute('slave') ? $id : 0;
        });
    }
}
