<?php

defined('SYSPATH') or die('No direct script access.');

/** Vá CVE-2019-8979: lõi Kohana ghép thẳng chiều sắp xếp vào câu SQL. Chỉ cho phép ASC hoặc DESC. */
abstract class Database_Query_Builder extends Kohana_Database_Query_Builder {

    protected function _compile_order_by(Database $db, array $columns) {
        foreach ($columns as $group) {
            if ($group[1] && !in_array(strtoupper((string) $group[1]), array('ASC', 'DESC'), true)) {
                throw new Database_Exception('Order direction must be "ASC" or "DESC".');
            }
        }
        return parent::_compile_order_by($db, $columns);
    }
}
