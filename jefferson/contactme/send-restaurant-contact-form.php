<?php

// Init the Custom Configs
require_once 'configs.php';

// Custom Configs Overrides
// Put here some configs to override, this is useful if different configs are needed in a page with multiple different forms
// Example: $configs['recaptcha_enabled'] = false;

// Form fields array
// Here there are all the form fields ordered. One field for each line. You can simply add/edit one or more lines to make this definition equal to the html form code.
$fields = array();
$fields[] = array('name' => 'year',			'display_name' => 'Year',               'type' => 'text',           'required' => true);
$fields[] = array('name' => 'make',			'display_name' => 'Make',               'type' => 'text',           'required' => true);
$fields[] = array('name' => 'model',		'display_name' => 'Model',              'type' => 'text',           'required' => true);
$fields[] = array('name' => 'trim',			'display_name' => 'Trim',               'type' => 'text',           'required' => true);
$fields[] = array('name' => 'mileage',		'display_name' => 'Mileage',            'type' => 'text',           'required' => true);
$fields[] = array('name' => 'day',			'display_name' => 'Day',               	'type' => 'text',           'required' => true);
$fields[] = array('name' => 'time',			'display_name' => 'Time',              	'type' => 'text',           'required' => true);
$fields[] = array('name' => 'firstname',	'display_name' => 'FirstName',          'type' => 'text',           'required' => true);
$fields[] = array('name' => 'lastname',	    'display_name' => 'LastName',           'type' => 'text',           'required' => true);
$fields[] = array('name' => 'email',		'display_name' => 'E-mail',            	'type' => 'email',          'required' => true,        'is_user_email' => true);
$fields[] = array('name' => 'phone',		'display_name' => 'Phone',             	'type' => 'tel',            'required' => true);
$fields[] = array('name' => 'phonealt',		'display_name' => 'PhoneAlt',           'type' => 'tel',            'required' => false);
$fields[] = array('name' => 'address',		'display_name' => 'Address',            'type' => 'text',            'required' => false);
$fields[] = array('name' => 'city',		    'display_name' => 'City',               'type' => 'text',            'required' => false);
$fields[] = array('name' => 'state',		'display_name' => 'State',             	'type' => 'text',            'required' => false);
$fields[] = array('name' => 'zip',		    'display_name' => 'Zip',             	'type' => 'tel',            'required' => false);
$fields[] = array('name' => 'message',		'display_name' => 'Message',           	'type' => 'textarea',       'required' => true);

// Init the functions
require_once 'functions.php';

// Custom Overrides before processing request
function beforeProcessing()
{
	global $lang;
	
	// Put here some language messages to override, this is useful if you need different messages only for this form
	// Example: $lang->emails_info->subject = "New subject for this form";
}

// Start processing
require_once 'process-upload.php';

?>