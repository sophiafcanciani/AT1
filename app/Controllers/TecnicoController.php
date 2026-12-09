<?php

namespace App\Controllers;

class TecnicoController
{
    public function index(): void
    {
        $tecnicos = [
            ['id' => 1, 'nome' => 'Carlos Silva', 'especialidade' => 'Redes e Infraestrutura'],
            ['id' => 2, 'nome' => 'Mariana Costa', 'especialidade' => 'Sistemas e Banco de Dados'],
            ['id' => 3, 'nome' => 'Rafael Oliveira', 'especialidade' => 'Suporte Nível 1']
        ];

        echo "<h2>Lista de Técnicos de Suporte</h2><ul>";
        foreach ($tecnicos as $tecnico) {
            echo "<li><strong>#{$tecnico['id']}</strong> - {$tecnico['nome']} ({$tecnico['especialidade']})</li>";
        }
        echo "</ul>";
    }

    public function perfil(string $id): void
    {
        $codigoSeguro = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
        echo "<h2>Perfil do Técnico</h2>";
        echo "<p>Exibindo dados do técnico com código: <strong>{$codigoSeguro}</strong></p>";
    }
}