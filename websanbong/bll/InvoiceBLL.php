<?php
require_once __DIR__ . '/../dal/InvoiceDAL.php';

class InvoiceBLL {
    private $invoiceDAL;

    public function __construct() {
        $this->invoiceDAL = new InvoiceDAL();
    }

    public function getAllInvoices() {
        return $this->invoiceDAL->getAllInvoices();
    }

    public function getInvoiceById($maHD) {
        return $this->invoiceDAL->getInvoiceById($maHD);
    }

    public function getInvoiceDetails($maHD) {
        return $this->invoiceDAL->getInvoiceDetails($maHD);
    }
}
?>
