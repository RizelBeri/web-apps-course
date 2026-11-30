<?php

namespace App\Exceptions;

use Exception;

class CategoryNotEmpty extends Exception
{
    public function __construct(string $message = 'Категорію не можна видалити, поки в ній є продукти.')
    {
        parent::__construct($message);
    }
}
