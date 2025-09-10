<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class ReportController extends BaseController
{
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
    }

    // Laporan harian
    public function daily($date = null)
    {
        $date = $date ?? date('Y-m-d');

        // Ambil transaksi pada tanggal tertentu
        $transactions = $this->transactionModel
            ->where('DATE(created_at)', $date)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Ambil detail untuk tiap transaksi
        $data = [];
        $totalAll = 0;
        foreach ($transactions as $trx) {
            $details = $this->transactionDetailModel
                ->select('transaction_details.*, products.name')
                ->join('products', 'products.id = transaction_details.product_id')
                ->where('transaction_id', $trx['id'])
                ->findAll();

            $totalAll += $trx['total'];
            $data[] = [
                'transaction' => $trx,
                'details' => $details
            ];
        }

        return view('reports/daily', [
            'date' => $date,
            'transactions' => $data,
            'totalAll' => $totalAll
        ]);
    }

    // Laporan mingguan
    public function weekly()
    {
        $startDate = date('Y-m-d', strtotime('-7 days'));
        $endDate = date('Y-m-d');

        $transactions = $this->transactionModel
            ->where('DATE(created_at) >=', $startDate)
            ->where('DATE(created_at) <=', $endDate)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data = [];
        $totalAll = 0;
        foreach ($transactions as $trx) {
            $details = $this->transactionDetailModel
                ->select('transaction_details.*, products.name')
                ->join('products', 'products.id = transaction_details.product_id')
                ->where('transaction_id', $trx['id'])
                ->findAll();

            $totalAll += $trx['total'];
            $data[] = [
                'transaction' => $trx,
                'details' => $details
            ];
        }

        return view('reports/weekly', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'transactions' => $data,
            'totalAll' => $totalAll
        ]);
    }
}
