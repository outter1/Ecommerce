<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MovimentoResource\Pages;
use App\Models\Movimento;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MovimentoResource extends Resource
{
    protected static ?string $model = Movimento::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left'; // Ícone mais apropriado

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Campo para selecionar o Produto (Atributo produto_id)
                Forms\Components\Select::make('produto_id')
                    ->relationship('produto', 'nome') // Necessário ter a function produto() no Model Movimento
                    ->required()
                    ->searchable()
                    ->preload(),

                // Campo para a Quantidade
                Forms\Components\TextInput::make('quantidade')
                    ->numeric()
                    ->required()
                    ->minValue(1),

                // Campo para o Tipo de Movimentação
                Forms\Components\Select::make('tipo')
                    ->options([
                        'entrada' => 'Entrada',
                        'saida' => 'Saída',
                    ])
                    ->required()
                    ->native(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Colunas que aparecerão na listagem (image_8ee1a7.png)
                Tables\Columns\TextColumn::make('produto.nome')
                    ->label('Produto')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('quantidade')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('tipo')
                    ->colors([
                        'success' => 'entrada',
                        'danger' => 'saida',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMovimentos::route('/'),
            'create' => Pages\CreateMovimento::route('/create'),
            'edit' => Pages\EditMovimento::route('/{record}/edit'),
        ];
    }
}