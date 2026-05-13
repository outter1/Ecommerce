<?php

namespace App\Filament\Resources\MovimentoResource\Pages;

use App\Filament\Resources\MovimentoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Produto;

class CreateMovimento extends CreateRecord
{
    protected static string $resource = MovimentoResource::class;
    //hook - Verificar se há estoque suficiente

    protected function beforeCreate(): void
    {
        $data = $this->data;
        $produto = Produto::find($data['produto_id']);
        $quantidade = (int)$data['quantidade'];
        $tipo = $data['tipo'];

        if ($tipo === 'saida' && $quantidade> $produto->estoque){
            Notification::make()//make: Cria uma notificação aparecendo em vermelho no topo
                ->title('Estoque insuficiente')
                ->body("Estoque de '{$produto->nome}' é de apenas {$produto->$estoque} unidades.")
                ->danger() //estilo vermelho
                ->send();   // Enviar a notificação para o usuário no painel admin
            throw new Halt(); //execute imediatamente
            
        }
    }
    
    //Criar hook para diminuir o estoque do produto se der certo.
    
    protected function afterCreate(): void
    {
        // Runs after the form fields are saved to the database.
    }
}
