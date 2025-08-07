<?php

namespace Webkul\Invoice\Contracts;

interface Invoice
{
    // Define required methods here
    public function create(array $data);
    public function find($id);
}