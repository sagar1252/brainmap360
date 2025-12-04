<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClientListModel;
use App\Models\ClientReportFilesModel;

class AllClientReports extends BaseController
{
    public function index()
    {
        // Get search term
        $search = $this->request->getGet('search');

        $clientModel = new ClientListModel();
        $reportModel = new ClientReportFilesModel();

        // Fetch clients
        if ($search) {
            $clients = $clientModel
                ->like('full_name', $search)
                ->orLike('email', $search)
                ->findAll();
        } else {
            $clients = $clientModel->orderBy('id', 'DESC')->findAll();
        }

        // Attach reports for each client
        foreach ($clients as &$client) {
            $reports = $reportModel->where('client_id', $client['id'])->findAll();

            // Only keep reports that actually exist in folder
            foreach ($reports as $key => $report) {
                $filePath = FCPATH . 'uploads/reports/' . $report['report_file'];
                if (!file_exists($filePath) || empty($report['report_file'])) {
                    unset($reports[$key]);
                }
            }

            $client['reports'] = $reports;
        }

        return view('admin/view_clients', [
            'clients' => $clients,
            'search'  => $search ?? ''
        ]);
    }

    // Download a report file
    public function download($file)
    {
        $filePath = FCPATH . 'uploads/reports/' . $file;

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found');
        }

        return $this->response->download($filePath, null);
    }
}
