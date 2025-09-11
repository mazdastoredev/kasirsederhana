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

    public function monthly()
    {
        // Ambil input bulan & tahun (default: bulan & tahun ini)
        $month = $this->request->getGet('month') ?? date('F'); // contoh: September
        $year  = $this->request->getGet('year') ?? date('Y');  // contoh: 2025

        // Convert ke angka bulan
        $monthNum = date('m', strtotime($month));

        // Ambil transaksi bulan ini
        $transactions = $this->transactionModel
            ->where('MONTH(created_at)', $monthNum)
            ->where('YEAR(created_at)', $year)
            ->findAll();

        // Ambil detail transaksi
        $transactionsWithDetails = [];
        $totalAll = 0;
        $bestDayData = [];

        foreach ($transactions as $trx) {
            $details = $this->transactionDetailModel
                ->select('transaction_details.*, products.name as product_name, products.price as product_price')
                ->join('products', 'products.id = transaction_details.product_id')
                ->where('transaction_details.transaction_id', $trx['id'])
                ->findAll();

            $subtotalTrx = 0;
            foreach ($details as $d) {
                $subtotalTrx += $d['subtotal'];
            }

            $transactionsWithDetails[] = [
                'transaction' => $trx,
                'details'     => $details,
            ];

            // Hitung total pendapatan
            $totalAll += $subtotalTrx;

            // Hitung best day
            $date = date('Y-m-d', strtotime($trx['created_at']));
            if (!isset($bestDayData[$date])) {
                $bestDayData[$date] = 0;
            }
            $bestDayData[$date] += $subtotalTrx;
        }

        // Cari best day
        $bestDay = null;
        if (!empty($bestDayData)) {
            arsort($bestDayData); // urutkan desc
            $bestDayKey = array_key_first($bestDayData);
            $bestDay = [
                'date'  => date('d M Y', strtotime($bestDayKey)),
                'total' => $bestDayData[$bestDayKey],
            ];
        }

        // Hitung growth rate dibanding bulan sebelumnya
        $prevMonthDate = date('Y-m-d', strtotime("$year-$monthNum-01 -1 month"));
        $prevMonth = date('F', strtotime($prevMonthDate));
        $prevYear  = date('Y', strtotime($prevMonthDate));
        $prevMonthNum = date('m', strtotime($prevMonthDate));

        $prevTotal = $this->transactionModel
            ->select('SUM(d.subtotal) as total')
            ->join('transaction_details d', 'd.transaction_id = transactions.id')
            ->where('MONTH(transactions.created_at)', $prevMonthNum)
            ->where('YEAR(transactions.created_at)', $prevYear)
            ->first();

        $prevTotalAmount = $prevTotal['total'] ?? 0;

        $growthRate = 0;
        if ($prevTotalAmount > 0) {
            $growthRate = (($totalAll - $prevTotalAmount) / $prevTotalAmount) * 100;
        }

        // Kirim ke view
        return view('reports/monthly', [
            'transactions' => $transactionsWithDetails,
            'totalAll'     => $totalAll,
            'month'        => $month,
            'year'         => $year,
            'bestDay'      => $bestDay,
            'growthRate'   => $growthRate,
            'prevMonth'    => $prevMonth,
        ]);
    }
}
