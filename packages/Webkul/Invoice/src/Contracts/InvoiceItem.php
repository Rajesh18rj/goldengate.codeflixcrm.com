<?php

namespace Webkul\Invoice\Contracts;

interface InvoiceItem
{
    public function getTotal();
    public function getTaxAmount();
}
