<?php
namespace Database\Seeders;

use App\Enums\PermissionEnum;
use App\Enums\RoleEnum;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RolePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Create Role
        $roleSlugs = RoleEnum::Slugs->getAll();
        foreach ($roleSlugs as $roleSlug) {
            Role::firstOrCreate([
                'name' => $roleSlug,
            ]);
        }

        //Get and Create Permission
        $permissionSlugs = PermissionEnum::Slugs->getAll();
        foreach ($permissionSlugs as $moduleName => $subModuleData) {
            $moduleName = ucwords(str_replace("-", " ", $moduleName));
            foreach ($subModuleData as $subModuleName => $subModuleKey) {
                $subModuleName = ucwords(str_replace("-", " ", $subModuleName));
                $permissonsArr = [
                    'module_name' => $moduleName, 'sub_module_name' => $subModuleName, 'uuid' => Str::uuid(),
                ];
                Permission::firstOrCreate(['slug' => $subModuleKey], $permissonsArr);
            }
        }
        $this->assignPermissonToRoles();

    }

    /**
     * Function to Assign Permisson To Roles
     */
    public function assignPermissonToRoles()
    {
        //assign Permission To Role
        $rolePermissionArr = [
            'Admin' => [
                "admin-users"   => ["all"], "roles"        => ["all"], "enquiries"     => ["all"],
                "users"         => ["all"], "subscriptions" => ["all"],
                "subscription-plans" => ["all"],
                "cms"           => ["all"], "reviews"       => ["all"],
                "countries"     => ["all"], "states"        => ["all"],
                "cities"        => ["all"], "audits"       => ["all"],
                "specialities"  => ["all"],
                "workshops"     => ["all"],
                "workplaces"    => ["all"],
                "coaches"       => ["all"],
                "affirmations"  => ["all"],
                "affirmation-slots" => ["all"],
                "resource-category" => ["all"],
                "resource-section" => ["all"],
                "resources" => ["all"],
                "front-users" => ["all"],
                "mood-history" => ["all"],
                "templates" => ["all"],
            ],
        ];
        foreach ($rolePermissionArr as $roleName => $rolePermissions) {
            //check Role exists with role name.
            $role = Role::where("name", $roleName)->first();
            if (! empty($role)) {
                foreach ($rolePermissions as $moduleKey => $modulePermArr) {
                    $this->getModulePermission($role, $moduleKey, $modulePermArr);
                }
            }
        }
    }

    /**
     * Function to Get Module's Permission
     * @param object $role
     * @param string $moduleKey
     * @param array $modulePermArr
     */
    public function getModulePermission($role, $moduleKey, $modulePermArr)
    {
        $permissionSlugs = PermissionEnum::Slugs->getAll();
        foreach ($modulePermArr as $modulePermKey) {
            if ($modulePermKey == "all") {
                if (! empty($permissionSlugs[$moduleKey])) {
                    foreach ($permissionSlugs[$moduleKey] as $allModuleKey) {
                        $this->checkAndAddRolePermisson($role, $allModuleKey);
                    }
                }
            } else {
                $this->checkAndAddRolePermisson($role, $modulePermKey);
            }
        }
    }

    /**
     * Function to check and Add Permisson to Role
     * @param object $role
     * @param string $perModuleKey
     */
    public function checkAndAddRolePermisson($role, $permModuleKey)
    {
        //check module keys in permisson table.
        $modulePerm = Permission::where('slug', $permModuleKey)->first();
        if (! empty($modulePerm)) {
            $modulePermId = $modulePerm->id;
            //check role and permission is exists
            $role->permissions()->syncWithoutDetaching([$modulePermId]);
        }
    }
}
