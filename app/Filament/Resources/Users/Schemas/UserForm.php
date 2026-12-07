<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserForm
{

    protected static function superAdminRole(): string
    {
        return (string) config('filament-shield.super_admin.name', 'super_admin');
    }

    protected static function actingUserIsSuperAdmin(): bool
    {
        return (bool) auth()->user()?->hasRole(self::superAdminRole());
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('resource.users.name'))
                    ->required(),


                TextInput::make('email')
                    ->label(__('resource.users.email'))
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                TextInput::make('password')
                    ->label(__('resource.users.password'))
                    ->password()
                    ->rule(Password::min(3))
                    ->dehydrateStateUsing(fn($state) => Hash::make($state))
                    ->dehydrated(fn($state) => filled($state))
                    ->required(fn($livewire) => $livewire instanceof CreateRecord),

                Select::make('roles')
                    ->label(__('resource.users.role'))
                    ->relationship(
                        'roles',
                        'name',
                        // super_admin rolunu yalnız super admin görə bilər
                        modifyQueryUsing: fn(Builder $query) => self::actingUserIsSuperAdmin()
                            ? $query
                            : $query->where('name', '!=', self::superAdminRole())
                    )
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->saveRelationshipsUsing(function (User $record, $state): void {
                        $ids = collect($state ?? [])->map(fn($id) => (int) $id);

                        if (! self::actingUserIsSuperAdmin()) {
                            $superId = (int) Role::where('name', self::superAdminRole())->value('id');
                            $ids = $ids->reject(fn($id) => $id === $superId);

                            if ($superId && $record->hasRole(self::superAdminRole())) {
                                $ids->push($superId);
                            }
                        }

                        $record->syncRoles($ids->unique()->values()->all());
                    }),

                Toggle::make('is_active')
                    ->label(__('resource.active'))
                    ->default(true)
                    ->disabled(fn(?User $record) => $record !== null && $record->is(auth()->user())),

            ]);
    }
}
