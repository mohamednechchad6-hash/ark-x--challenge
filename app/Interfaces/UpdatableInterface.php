<?php

namespace App\Interfaces;

interface UpdatableInterface
{
    public function update(array $data, $id);
}
