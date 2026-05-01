<?php

namespace App\Controllers;

use App\Models\ApkModel;
use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;

class Download extends BaseController
{
  public function __construct()
  {
    $this->apkModel = new ApkModel();
  }

  public function image($filename)
  {
    $orderId = $this->request->getGet("order_id");
    $newFileName = "qr-code-" . $orderId . ".png";

    $urls = [
      "https://assets.tokopay.id/" . date("Y/m/") . $filename,
      "https://tripay.co.id/qr/" . $filename,
      "https://sakurupiah.id/qr-codeIMG/" . $filename,
    ];

    $imageContent = false;

    foreach ($urls as $url) {
      $imageContent = @file_get_contents($url);
      if ($imageContent !== false) {
        break;
      }
    }

    if ($imageContent === false) {
      throw new PageNotFoundException(
        "Gambar tidak ditemukan dari semua provider."
      );
    }

    return $this->response
      ->setHeader("Content-Type", "image/png")
      ->setHeader(
        "Content-Disposition",
        'attachment; filename="' . $newFileName . '"'
      )
      ->setBody($imageContent);
  }

  public function apk($id)
  {
    $apk = $this->apkModel->find($id);

    if (!$apk) {
      return $this->response->setStatusCode(404)->setBody("File not found");
    }

    $filePath = FCPATH . "uploads/" . $apk["filename"];
    $fileName = $apk["name"] . ".apk";

    if (!file_exists($filePath)) {
      return $this->response->setStatusCode(404)->setBody("File not found");
    }

    return $this->response->download($filePath, null)->setFileName($fileName);
  }
}
