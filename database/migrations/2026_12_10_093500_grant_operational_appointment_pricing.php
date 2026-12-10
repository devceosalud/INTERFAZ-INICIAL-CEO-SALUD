<?php

use App\Support\Scheduling\SchedulingCapability as C;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\{Permission,Role};
use Spatie\Permission\PermissionRegistrar;

/** Grant only existing operational roles the existing pricing capability. No schema or payment changes. */
return new class extends Migration {
    public function up():void
    {
        DB::transaction(function(){
            $permission=Permission::findByName(C::EDIT_PRICING,'web');
            foreach(Role::where('guard_name','web')->whereIn('name',['COMERCIAL','ADMISION'])->get() as $role){
                $role->givePermissionTo($permission);
            }
        });
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down():void
    {
        // Do not remove grants that may have existed before this migration.
        // Roll back the authorization code and review/revoke role grants separately if required.
    }
};
