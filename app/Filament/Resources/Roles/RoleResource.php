<?php

namespace App\Filament\Resources\Roles;

use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\Schemas\RoleForm;
use App\Filament\Resources\Roles\Tables\RolesTable;
use Spatie\Permission\Models\Role;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Schemas\Components\Form;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Role';

    public static function form(Schema $schema): Schema

    {
        return $schema
        ->schema([

      TextInput::make('name')
      ->minLength(2)
      ->maxLength(255)  
        ])
        ->filters([

        ])
    //    ->actions([
    //       Tables\Actions\EditAction::make(),
    //       Tables\Actions\DeleteAction::make(),
          
    //         ])
       ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);

        }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            Card::make()->$table([
                        TextColumn::make('name')
                    ->label('Role') 
                    ->sortable()    
                    ->searchable(), 
            ])

            ]);
        
    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoles::route('/'),
            'create' => CreateRole::route('/create'),
            'edit' => EditRole::route('/{record}/edit'),
        ];
    }
}
