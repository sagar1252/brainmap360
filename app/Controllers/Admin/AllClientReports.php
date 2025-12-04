<?php

namespace App\Controllers;

use App\Models\AdminReportsModel;
use CodeIgniter\Controller;
use ZipArchive;

class AllClientReports extends BaseController
{
    public function index()
    {
        $search = $this->request->getGet('search');

        $model = new AdminReportsModel();

        // Fetch clients with their reports
        if ($search) {
            $clients = $model->like('full_name', $search)
                             ->orLike('email', $search)
                             ->findAll();
        } else {
            $clients = $model->findAll();
        }

        // Attach report details for each client
        foreach ($clients as &$c) {
            $c['reports'] = $model->where('client_id', $c['id'])->findAll();
        }

        return view('admin/view_clients', [
            'clients' => $clients,
            'search'  => $search
        ]);
    }

    // VIEW REPORT
    public function viewClient($id)
    {
        $model = new AdminReportsModel();
        $report = $model->where('client_id', $id)->first();

        if (!$report || empty($report['report_file'])) {
            return "No report found for this client.";
        }

        $file = FCPATH . "uploads/reports/" . $report['report_file'];

        if (!file_exists($file)) {
            return "Report file missing.";
        }

        return $this->response->download($file, null)->setFileName($report['report_file']);
    }

    // DOWNLOAD REPORT
    public function downloadClientReports($id)
    {
        $model = new AdminReportsModel();
        $reports = $model->where('client_id', $id)->findAll();

        foreach ($reports as $r) {
            if (!empty($r['report_file'])) {
                $file = FCPATH . "uploads/reports/" . $r['report_file'];
                return $this->response->download($file, null);
            }
        }

        return "No report found.";
    }

    // DOWNLOAD ALL REPORTS AS ZIP
    public function downloadAllReports()
    {
        $path = FCPATH . "uploads/reports/";

        $zipName = "All-Reports.zip";
        $zip = new ZipArchive;

        if ($zip->open(FCPATH . $zipName, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $files = glob($path . "*.*");

            foreach ($files as $file) {
                $zip->addFile($file, basename($file));
            }

            $zip->close();
        }

        return $this->response->download(FCPATH . $zipName, null);
    }
}
