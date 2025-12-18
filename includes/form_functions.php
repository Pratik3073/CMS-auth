<?php
require_once("functions.php");

function check_required_fields($required_array, $post_data = null) {
	global $_POST;
	if ($post_data === null) {
		$post_data = $_POST;
	}
	$field_errors = array();
	foreach($required_array as $fieldname) {
		if (!isset($post_data[$fieldname]) || (empty($post_data[$fieldname]) && $post_data[$fieldname] != 0)) {
			$field_errors[] = $fieldname;
		}
	}
	return $field_errors;
}

function check_max_field_lengths($field_length_array, $post_data = null) {
	global $_POST;
	if ($post_data === null) {
		$post_data = $_POST;
	}
	$field_errors = array();
	foreach($field_length_array as $fieldname => $maxlength ) {
		if (strlen(trim(db_prep($post_data[$fieldname]))) > $maxlength) { $field_errors[] = $fieldname; }
	}
	return $field_errors;
}

function display_errors($error_array) {
	echo "<p class=\"errors\">";
	echo "Please review the following fields:<br />";
	foreach($error_array as $error) {
		echo " - " . $error . "<br />";
	}
	echo "</p>";
}

?>