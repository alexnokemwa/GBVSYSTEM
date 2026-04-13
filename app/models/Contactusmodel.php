<?php

namespace app\models;

// deny access to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Model;

/**
 * Contactmessage class
 */
class Contactusmodel
{
  use Model;

  protected $table = 'contact_messages';
  protected $primaryKey = 'messageid';

  protected $allowedColumns = [
    'message_reference',
    'name',
    'subject',
    'email',
    'phone_number',
    'message',
    'userid',
    'is_read',


  ];

  protected $validationRules = [
    'name' =>
      [
        'alpha_space',
        'required',
      ],
    'email' =>
      [
        'email',
      ],
    'subject' =>
      ['required'],
    'message' =>
      ['required'],
    'phone_number' =>
      [
        'numeric',
        'required',
      ],
  ];

  public function recordMessage($data)
  {
    if (isset($data['email']) && trim($data['email']) === '') {
      unset($data['email']);
    }

    if ($this->validate($data)) {
      $data['date_created'] = date("Y-m-d H:i:s");
      $data['is_read'] = $data['is_read'] ?? 0;

      $insert_id = $this->insert($data);
      if ($insert_id) {

        $message_reference = "MSG-" . date('Y') . "-" . $insert_id;
        $this->updatemsg($insert_id, ['message_reference' => $message_reference]);
        return [
          'messageid' => $insert_id,
          'message_reference' => "MSG-" . date('Y') . "-" . $insert_id,
        ];
      }
    }

    return false;
  }
}
