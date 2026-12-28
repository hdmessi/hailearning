<?php

defined('SYSPATH') or die('No direct script access.');

class Domain_Repositories_RepositoryManager {

    public function getUserRepository() {
        return Model_User::get_instance();
    }

    public function getGroupRepository() {
        return Model_Group::get_instance();
    }

    public function getPermissionRepository() {
        return Model_Permission::get_instance();
    }

    public function getPermissionControllerRepository() {
        return Model_Permission_Controller::get_instance();
    }

    public function getGroupPermissionRepository() {
        return Model_Group_Permission::get_instance();
    }

    public function getUserPermissionRepository() {
        return Model_User_Permission::get_instance();
    }

    public function getUserGroupRepository() {
        return Model_User_Group::get_instance();
    }

    public function getSessionUserRepository() {
        return Model_Session_User::get_instance();
    }

}
