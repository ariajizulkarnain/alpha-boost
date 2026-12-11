
<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/AdminReport.php';

class AdminReportController extends BaseController
{
    private function checkAdmin()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
            exit;
        }
    }

    private function getDateFilter()
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        $start = DateTime::createFromFormat('Y-m-d', $startDate);
        $end = DateTime::createFromFormat('Y-m-d', $endDate);

        if (
            !$start || $start->format('Y-m-d') !== $startDate ||
            !$end || $end->format('Y-m-d') !== $endDate ||
            $startDate > $endDate
        ) {
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-d');
        }

        return [$startDate, $endDate];
    }

    public function index()
    {
        $this->checkAdmin();

        [$startDate, $endDate] = $this->getDateFilter();

        $reportModel = new AdminReport();

        $this->view('admin/reports', [
            'title' => 'Laporan Penjualan - Alpha Boost',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'summary' => $reportModel->getSummary($startDate, $endDate),
            'transactions' => $reportModel->getTransactions($startDate, $endDate),
            'dailyRevenue' => $reportModel->getDailyRevenue($startDate, $endDate)
        ]);
    }

    public function exportPdf()
    {
        $this->checkAdmin();

        require_once __DIR__ . '/../../vendor/autoload.php';

        [$startDate, $endDate] = $this->getDateFilter();

        $reportModel = new AdminReport();

        $summary = $reportModel->getSummary($startDate, $endDate);
        $transactions = $reportModel->getTransactions($startDate, $endDate);
        $dailyRevenue = $reportModel->getDailyRevenue($startDate, $endDate);

        ob_start();

        require __DIR__ . '/../Views/admin/report_pdf.php';

        $html = ob_get_clean();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $dompdf->stream(
            'Laporan_Penjualan_Alpha_Boost.pdf',
            ['Attachment' => true]
        );
    }
}
