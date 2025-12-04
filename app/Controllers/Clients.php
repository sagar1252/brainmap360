<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClientModel;

class Clients extends BaseController
{
    public function index()
    {
        $model = new ClientModel();
        $data['clients'] = $model->orderBy('id', 'DESC')->findAll();
        return view('admin/view_clients', $data);
    }

    public function viewClient($id)
    {
        $model = new ClientModel();
        $data['client'] = $model->find($id);
        return view('admin/view_single_client', $data); // we can create this next
    }

    public function downloadClient($id)
    {
        // Example: generate CSV for client data
        $model = new ClientModel();
        $client = $model->find($id);
        if($client) {
            $filename = "client_".$id.".csv";
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="'.$filename.'"');
            $output = fopen('php://output', 'w');
            fputcsv($output, array_keys($client));
            fputcsv($output, $client);
            fclose($output);
            exit;
        }
    }
}
