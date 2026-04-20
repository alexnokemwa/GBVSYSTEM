<?php

namespace app\models;

// deny access to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Model;
use app\models\Session;
use app\models\Image;
use app\models\Caseupdatemodel;
use app\models\Email;
use app\models\User;

/**
 * User class
 */
class Reportcasemodel
{
  use Model;

  protected $table = 'cases';
  protected $primaryKey = 'caseid';

  protected $allowedColumns = [
    'incident_type',
    'incident_date',
    'description',
    'county',
    'ward',
    'village',
    'evidence_file_path',
    'reporting_mode',
    'userid',
    'latitude',
    'longitude',
    'priority',
    'caseworker_id',
    'orgid',
  ];

  protected $validationRules = [
    'incident_type' => ['required'],
    'incident_date' => ['required'],
    'description' => ['required'],
    'county' => ['alpha_numeric_symbol_space', 'required'],
    'ward' => ['alpha_numeric_symbol_space', 'required'],
    'village' => ['alpha_numeric_symbol_space', 'required'],
  ];

  /**
   * Create necessary folders if they don't exist
   */
  private function createEvidenceFolders()
  {
    $folders = [
      "uploads/evidence/",
      "uploads/evidence/photos/",
      "uploads/evidence/pdf/",
      "uploads/evidence/audio/",
      "uploads/evidence/documents/",
      "uploads/evidence/videos/",
      "uploads/evidence/other/"
    ];

    foreach ($folders as $folder) {
      if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
        if (!file_exists($folder . 'index.php')) {
          file_put_contents($folder . 'index.php', "<?php\n// Silence is golden");
        }
      }
    }
  }

  /**
   * Get allowed file types with their configurations
   */
  private function getAllowedFileTypes()
  {
    return [
      'images' => [
        'types' => ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'],
        'maxSize' => 10 * 1024 * 1024,
        'folder' => 'photos/',
        'resize' => true,
        'maxWidth' => 800
      ],
      'pdfs' => [
        'types' => ['application/pdf'],
        'maxSize' => 15 * 1024 * 1024,
        'folder' => 'pdf/',
        'resize' => false
      ],
      'audio' => [
        'types' => ['audio/mpeg', 'audio/wav', 'audio/mp3', 'audio/ogg', 'audio/m4a'],
        'maxSize' => 20 * 1024 * 1024,
        'folder' => 'audio/',
        'resize' => false
      ],
      'documents' => [
        'types' => ['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain'],
        'maxSize' => 10 * 1024 * 1024,
        'folder' => 'documents/',
        'resize' => false
      ],
      'videos' => [
        'types' => ['video/mp4', 'video/mpeg', 'video/quicktime', 'video/x-msvideo'],
        'maxSize' => 50 * 1024 * 1024,
        'folder' => 'videos/',
        'resize' => false
      ]
    ];
  }

  public function recordcase($data, $files)
  {
    if ($this->validate($data)) {

      // Set priority based on incident type
      if (stripos($data['incident_type'], 'Sexual') !== false || stripos($data['incident_type'], 'Physical') !== false || $data['incident_type'] == 'Domestic Violence') {
        $data['priority'] = 'Critical';
      } elseif (stripos($data['incident_type'], 'Emotional') !== false || stripos($data['incident_type'], 'Economic') !== false) {
        $data['priority'] = 'Urgent';
      } else {
        $data['priority'] = 'Standard';
      }

      // Create folders
      $this->createEvidenceFolders();

      // Handle multiple file uploads
      $evidencePaths = [];

      // Check if files were uploaded (for multiple file input)
      if (!empty($files['evidence_file_path']['name'][0])) {
        $allowedConfigs = $this->getAllowedFileTypes();
        $fileCount = count($files['evidence_file_path']['name']);

        for ($i = 0; $i < $fileCount; $i++) {
          // Skip if no file
          if ($files['evidence_file_path']['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
          }

          if ($files['evidence_file_path']['error'][$i] === UPLOAD_ERR_OK) {
            $fileType = $files['evidence_file_path']['type'][$i];
            $fileSize = $files['evidence_file_path']['size'][$i];
            $tmpName = $files['evidence_file_path']['tmp_name'][$i];
            $originalName = $files['evidence_file_path']['name'][$i];

            // Find which category this file belongs to
            $config = null;
            foreach ($allowedConfigs as $cfg) {
              if (in_array($fileType, $cfg['types'])) {
                $config = $cfg;
                break;
              }
            }

            if ($config && $fileSize <= $config['maxSize']) {
              // Generate unique filename
              $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $originalName);
              $destination = "uploads/evidence/" . $config['folder'] . $filename;

              // Move uploaded file
              if (move_uploaded_file($tmpName, $destination)) {
                // Resize images if needed
                if ($config['resize']) {
                  try {
                    $image = new Image();
                    $image->resize($destination, $config['maxWidth']);
                  } catch (\Exception $e) {
                    // Silently fail on resize error
                  }
                }
                $evidencePaths[] = $destination;
              }
            }
          }
        }
      }

      // Store evidence paths as JSON
      $data['evidence_file_path'] = !empty($evidencePaths) ? json_encode($evidencePaths) : null;

      // Insert the record
      $insert_id = $this->insert($data);
      if ($insert_id) {
        // Generate Case Number format: GBV-Year-countycaseid
        $year = date('Y');
        $county = strtolower($data['county']);
        $case_number = "GBV-" . $year . "-" . $county . $insert_id;

        // Update the case with the case_number
        $this->query("UPDATE cases SET case_number = :case_number WHERE caseid = :caseid", [
          'case_number' => $case_number,
          'caseid' => $insert_id
        ]);

        // Insert initial case update log
        $update_data = [
          'caseid' => $insert_id,
          'update_description' => 'Case reported successfully and is pending review.',
          'status' => 'Pending',
          'created_at' => date("Y-m-d H:i:s")
        ];
        if (!empty($data['userid'])) {
          $update_data['userid'] = $data['userid'];
        }

        $caseupdate_model = new Caseupdatemodel();
        $caseupdate_model->insert($update_data);

        // Send email notification if user is registered
        if (!empty($data['userid'])) {
          $user_model = new User();
          $user = $user_model->first(['userid' => $data['userid']]);
          if ($user && !empty($user->email)) {
            $email_model = new Email();
            $case_details = [
              'case_number' => $case_number,
              'incident_type' => $data['incident_type']
            ];
            $email_model->sendCaseReportConfirmation($user->email, $user->name, $case_details);
          }
        }

        return [
          'caseid' => $insert_id,
          'case_number' => $case_number
        ];
      }
    }

    return false;
  }
}