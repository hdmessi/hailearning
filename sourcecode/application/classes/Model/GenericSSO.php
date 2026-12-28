<?php

class Model_GenericSSO extends Model_GenericMaster {

    protected $_db_group = 'master';
    protected $_db_group_slave = "slave";

    public function __construct($id = NULL) {
        parent::__construct($id);
        $this->_db_group = "master";
        $this->_db_group_slave = "slave";
    }

    /**
     * USAGE: 
     * <pre>
     * array( 
     * &nbsp;&nbsp;[item_0]=>array([column]=>column name or DB::expr,[where]=>where opt,[value]=>value), 
     * &nbsp;&nbsp;[item_1]=>array([column]=>column name or DB::expr,[where]=>where opt,[value]=>value), 
     * &nbsp;&nbsp;...
     * &nbsp;&nbsp;[item_i]=>array( 
     * &nbsp;&nbsp;&nbsp;&nbsp;[item_i_0]=>array([column]=>column name or DB::expr,[where]=>where opt,[value]=>value), 
     * &nbsp;&nbsp;&nbsp;&nbsp;[item_i_1]=>array([column]=>column name or DB::expr,[where]=>where opt,[value]=>value), 
     * &nbsp;&nbsp;&nbsp;&nbsp;... 
     * &nbsp;&nbsp;&nbsp;&nbsp;[item_i_n]=>array([column]=>column name or DB::expr,[where]=>where opt,[value]=>value), 
     * &nbsp;&nbsp;), 
     * &nbsp;&nbsp;...
     * &nbsp;&nbsp;[item_n]=>array([column]=>column name or DB::expr,[where]=>where opt,[value]=>value) 
     * )
     * 
     * WHERE ouput: 
     * item_0 AND item_1 AND ... AND (item_i_0 OR item_i_1 OR ... item_i_n) AND ... AND item_n
     * </pre>
     * @param array $filter
     * @return \Model_Generic
     */
    public function apply_filter($filter) {
        if (empty($filter))
            return $this;
        if (!empty($filter[0])) {
            foreach ($filter as $item) {
                if (!empty($item[0])) {
                    $this->where_open();
                    foreach ($item as $or_item) {
                        $this->builder_select($or_item['column'], array('or where' => $or_item['where']), $or_item['value']);
                    }
                    $this->where_close();
                } else {
                    $this->builder_select($item['column'], array('where' => $item['where']), $item['value']);
                }
            }
        }
        return $this;
    }

}

?>
