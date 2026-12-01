<?php

use portalium\db\Migration;

class m261101_000001_menu_item_clone_rbac extends Migration
{
    private const PERMISSIONS = [
        'menuWebItemClone',
        'menuWebItemMove',
        'menuWebParentList',
    ];

    public function up()
    {
        $auth = Yii::$app->authManager;
        $role = Yii::$app->setting->getValue('site::admin_role');
        $admin = (isset($role) && $role != '') ? $auth->getRole($role) : $auth->getRole('admin');

        foreach (self::PERMISSIONS as $permissionName) {
            if ($auth->getPermission($permissionName) !== null) {
                continue;
            }
            $permission = $auth->createPermission($permissionName);
            $permission->description = ucfirst(str_replace('menu', '', $permissionName));
            $auth->add($permission);
            $auth->addChild($admin, $permission);
        }
    }

    public function down()
    {
        return true;
    }
}
