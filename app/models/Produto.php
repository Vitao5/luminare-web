<?php

class Produto extends Model
{
    public function listar()
    {
        $banco = $this->conectar();
        $sql = $banco->query('SELECT * FROM produtos ORDER BY id');
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id)
    {
        $banco = $this->conectar();
        $sql = $banco->prepare('SELECT * FROM produtos WHERE id = ?');
        $sql->execute([$id]);
        return $sql->fetch(PDO::FETCH_ASSOC);
    }
}
