<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClientReportModel;

class Reports extends BaseController
{
    public function upload()
    {
        $client_id = $this->request->getPost('client_id');
        $file = $this->request->getFile('report_file');

        if ($file && $file->isValid()) {

            $newName = $file->getRandomName();
            $file->move('uploads/reports', $newName);

            $model = new ClientReportModel();
            $model->save([
                'client_id' => $client_id,
                'report_file' => $newName
            ]);

            return redirect()->back()->with('msg', 'Report uploaded successfully');
        }

        return redirect()->back()->with('msg', 'File upload failed');
    }
}
