<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /** @var array<int, string> */
    private array $names = [
        'ReturnSale',
        'ReceiveCustomerPayment',
        'ApplyDiscount',
        'View:InventoryOverview',
    ];

    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = config('auth.defaults.guard', 'web');

        $permissions = collect($this->names)
            ->map(fn (string $name) => Permission::findOrCreate($name, $guard));

        // Deploy zamanı mövcud iş axını pozulmasın deyə yeni icazələr mövcud bütün rollara verilir.
        // Sonra Rollar bölməsindən kassir kimi rollardan lazım olmayanları götürün.
        Role::query()->where('guard_name', $guard)->get()
            ->each(fn (Role $role) => $role->givePermissionTo($permissions));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::query()->whereIn('name', $this->names)->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
