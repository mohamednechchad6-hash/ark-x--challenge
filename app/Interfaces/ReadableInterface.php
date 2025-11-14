<?php

namespace App\Interfaces;

interface ReadableInterface
{
    public function getAll();

    public function getById($id);
}
