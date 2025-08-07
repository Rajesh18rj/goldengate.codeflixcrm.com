<?php

namespace Webkul\Admin\Helpers\Reporting;

use Webkul\Invoice\Repositories\InvoiceRepository;

class Invoice extends AbstractReporting
{
    /**
     * Create a helper instance.
     *
     * @return void
     */
    public function __construct(protected InvoiceRepository $invoiceRepository)
    {
        parent::__construct();
    }

    /**
     * Retrieves total invoices and their progress.
     */
    public function getTotalInvoicesProgress(): array
    {
        return [
            'previous' => $previous = $this->getTotalInvoices($this->lastStartDate, $this->lastEndDate),
            'current'  => $current = $this->getTotalInvoices($this->startDate, $this->endDate),
            'progress' => $this->getPercentageChange($previous, $current),
        ];
    }

    /**
     * Retrieves total invoices by date
     *
     * @param  \Carbon\Carbon  $startDate
     * @param  \Carbon\Carbon  $endDate
     */
    public function getTotalInvoices($startDate, $endDate): int
    {
        return $this->invoiceRepository
            ->resetModel()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
    }
}
