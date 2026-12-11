<?php

class Model
{
    protected function conectar()
    {
        return new PDO('pgsql:host=localhost;port=5434;dbname=lumire', 'lumire', '7fdf102a81f92cf7545171f2');
    }
}
