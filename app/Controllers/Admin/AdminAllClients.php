<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminAllReportsModel;
use ZipArchive;

class AdminAllClients extends BaseController
{
    public function index()
    {
        $model = new AdminAllReportsModel();

        // GET SEARCH TEXT
        $search = $this->request->getGet('search');

        // FETCH CLIENTS + REPORTS
        $clients = $model->getClients($search);

        return view('admin/admin_ViewAll_clients', [
            'clients' => $clients,
            'search'  => $search
        ]);
    }

    // VIEW SINGLE CLIENT DETAILS + REPORTS
    public function viewClient($id)
    {
        $model = new AdminAllReportsModel();
        $client = $model->getClientById($id);

        if (!$client) {
            return redirect()->back()->with('error', 'Client not found');
        }

        return view('admin/admin_view_single_client', [
            'client'  => $client,
            'reports' => $client['reports']
        ]);
    }

    // DOWNLOAD SINGLE REPORT FILE DIRECTLY
    public function downloadReportFile($fileName)
    {
        $filePath = FCPATH . 'uploads/reports/' . $fileName;

        if (!is_file($filePath)) {
            return redirect()->back()->with('error', 'File not found');
        }

        return $this->response->download($filePath, null)
            ->setFileName($fileName);
    }

    // DOWNLOAD ALL REPORTS FOR ONE CLIENT AS ZIP
    public function downloadClientReports($clientId)
    {
        $model = new AdminAllReportsModel();
        $reports = $model->getClientReports($clientId);

        if (empty($reports)) {
            return redirect()->back()->with('error', 'No reports found for this client');
        }

        $zip = new ZipArchive();
        $zipFile = WRITEPATH . "client_{$clientId}_reports.zip";

        if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($reports as $r) {
                $filePath = FCPATH . 'uploads/reports/' . $r['report_file'];
                if (is_file($filePath)) {
                    $zip->addFile($filePath, basename($filePath));
                }
            }
            $zip->close();
        }

        return $this->response->download($zipFile, null)
            ->setFileName("Client_{$clientId}_Reports.zip");
    }

    // DOWNLOAD ALL CLIENTS’ REPORTS IN ONE ZIP
    public function downloadAllReports()
    {
        $model = new AdminAllReportsModel();
        $reports = $model->getAllReports();

        if (empty($reports)) {
            return redirect()->back()->with('error', 'No reports available');
        }

        $zip = new ZipArchive();
        $zipFile = WRITEPATH . "all_reports.zip";

        if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($reports as $r) {
                $filePath = FCPATH . 'uploads/reports/' . $r['report_file'];
                if (is_file($filePath)) {
                    $zip->addFile(
                        $filePath,
                        "client_{$r['client_id']}_" . basename($filePath)
                    );
                }
            }
            $zip->close();
        }

        return $this->response->download($zipFile, null)
            ->setFileName("All_Clients_Reports.zip");
    }


}
