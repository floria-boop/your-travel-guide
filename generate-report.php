<?php

require_once __DIR__ . '/Dompdf/vendor/autoload.php';
require_once 'classes/Database.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class ReportManager {
    private $conn;

    public function __construct($dbConn) {
        $this->conn = $dbConn;
    }

    public function generateReport() {
        // Accurate queries
        $totalPlaces = $this->conn->query("SELECT COUNT(*) AS total FROM travel_blogs")->fetch_assoc()['total'];
        $totalCities = $this->conn->query("SELECT COUNT(DISTINCT city_name) AS total FROM travel_blogs")->fetch_assoc()['total'];
        $newPlaces = $this->conn->query("SELECT COUNT(*) AS total FROM travel_blogs WHERE WEEK(created_at) = WEEK(CURDATE())")->fetch_assoc()['total'];
        $totalUsers = $this->conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];

        // Generate report HTML with enhanced styling
        $html = '
        <html>
          <head>
            <style>
              @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap");
              body {
                font-family: "Poppins", sans-serif;
                padding: 40px;
                color: #2c3e50;
                background-color: #f4f6f8;
              }
              .report-box {
                background: #ffffff;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                padding: 30px 40px;
              }
              h2 {
                text-align: center;
                color: #004e89;
                margin-bottom: 30px;
                font-weight: 600;
              }
              .info {
                font-size: 16px;
                line-height: 1.8;
                margin-top: 20px;
              }
              .info p {
                margin: 10px 0;
                border-bottom: 1px solid #ecf0f1;
                padding-bottom: 8px;
              }
              .info strong {
                color: #2980b9;
              }
              .footer {
                text-align: center;
                margin-top: 50px;
                font-size: 13px;
                color: #7f8c8d;
              }
            </style>
          </head>
          <body>
            <div class="report-box">
              <h2>Your Travel Guide - Admin Report</h2>
              <p><strong>Date:</strong> ' . date("F j, Y, g:i a") . '</p>
              <div class="info">
                <p><strong>Total Places Listed:</strong> ' . $totalPlaces . '</p>
                <p><strong>Total Cities Covered:</strong> ' . $totalCities . '</p>
                <p><strong>New Places Added This Week:</strong> ' . $newPlaces . '</p>
                <p><strong>Total Number of Users:</strong> ' . $totalUsers . '</p>
              </div>
              <div class="footer">Generated via Admin Panel | Your Travel Guide</div>
            </div>
          </body>
        </html>
        ';

        // Create PDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("travel_guide_report.pdf", array("Attachment" => true));
        exit;
    }
}

$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reportManager = new ReportManager($db->getConnection());
    $reportManager->generateReport();
} else {
    // If accessed without POST, redirect back or show a message
    header('Location: quick-stats.php');
    exit;
}
?>
