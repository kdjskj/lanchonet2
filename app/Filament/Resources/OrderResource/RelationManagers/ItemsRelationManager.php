<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use App\Models\Product;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->label('Produto')
                    ->options(Product::all()->pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('quantity')
                    ->label('Quantidade')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('price')
                    ->label('Preço')
                    ->required()
                    ->numeric()
                    ->prefix('R$'),
                Forms\Components\Textarea::make('observations')
                    ->label('Observações')
                    ->rows(2),
                Forms\Components\KeyValue::make('selected_flavors')
                    ->label('Sabores Selecionados'),
                Forms\Components\KeyValue::make('selected_addons')
                    ->label('Adicionais Selecionados'),
                Forms\Components\KeyValue::make('selected_complements')
                    ->label('Complementos Selecionados'),
                Forms\Components\KeyValue::make("selected_drinks")
                    ->label("Bebidas Selecionadas"),
                Forms\Components\KeyValue::make("selected_halves")
                    ->label("Metades Selecionadas"),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product.name')
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produto'),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qtd'),
                Tables\Columns\TextColumn::make('price')
                    ->label('Preço')
                    ->money('BRL'),
                Tables\Columns\TextColumn::make("observations")
                    ->label("Observações")
                    ->limit(30),
                Tables\Columns\TextColumn::make("selected_flavors")
                    ->label("Sabores")
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return "Nenhum";
                        $flavors = \App\Models\ProductVariant::whereIn("id", $state)->pluck("name")->implode(", ");
                        return $flavors;
                    }),
                Tables\Columns\TextColumn::make("selected_addons")
                    ->label("Adicionais")
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return "Nenhum";
                        $addons = \App\Models\ProductVariant::whereIn("id", $state)->pluck("name")->implode(", ");
                        return $addons;
                    }),
                Tables\Columns\TextColumn::make("selected_complements")
                    ->label("Complementos")
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return "Nenhum";
                        $complements = \App\Models\ProductVariant::whereIn("id", $state)->pluck("name")->implode(", ");
                        return $complements;
                    }),
                Tables\Columns\TextColumn::make("selected_drinks")
                    ->label("Bebidas")
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return "Nenhum";
                        $drinks = \App\Models\ProductVariant::whereIn("id", $state)->pluck("name")->implode(", ");
                        return $drinks;
                    }),
                Tables\Columns\TextColumn::make("selected_halves")
                    ->label("Metades")
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return "Nenhum";
                        $halves = [];
                        foreach ($state as $half) {
                            $flavor = \App\Models\ProductVariant::find($half["flavor_id"]);
                            if ($flavor) {
                                $halves[] = "Metade " . $half["half"] . ": " . $flavor->name;
                            }
                        }
                        return implode(", ", $halves);
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
