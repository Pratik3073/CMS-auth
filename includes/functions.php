<?php
	// This file is the place to store all basic functions

	function db_prep( $value ) {
		// With PDO, we don't need manual escaping - use prepared statements instead
		// This function now just trims and returns the value
		return trim($value);
	}

	function redirect_to( $location = NULL ) {
		if ($location != NULL) {
			header("Location: {$location}");
			exit;
		}
	}

	function confirm_query($result_set) {
		global $connection;
		if (!$result_set) {
			$error = $connection->errorInfo();
			die("Database query failed: " . $error[2]);
		}
	}
	
	function get_all_subjects($public = true) {
		global $connection;
		$query = "SELECT *
				FROM subjects ";
		if ($public) {
			$query .= "WHERE visible = 1 ";
		}
		$query .= "ORDER BY position ASC";
		$stmt = $connection->prepare($query);
		$stmt->execute();
		confirm_query($stmt);
		return $stmt;
	}
	
	function get_pages_for_subject($subject_id, $public = true) {
		global $connection;
		$query = "SELECT *
				FROM pages ";
		$query .= "WHERE subject_id = :subject_id ";
		if ($public) {
			$query .= "AND visible = 1 ";
		}
		$query .= "ORDER BY position ASC";
		$stmt = $connection->prepare($query);
		$stmt->bindParam(':subject_id', $subject_id, PDO::PARAM_INT);
		$stmt->execute();
		confirm_query($stmt);
		return $stmt;
	}
	
	function get_subject_by_id($subject_id) {
		global $connection;
		$query = "SELECT * ";
		$query .= "FROM subjects ";
		$query .= "WHERE id = :subject_id ";
		$query .= "LIMIT 1";
		$stmt = $connection->prepare($query);
		$stmt->bindParam(':subject_id', $subject_id, PDO::PARAM_INT);
		$stmt->execute();
		confirm_query($stmt);
		// REMEMBER:
		// if no rows are returned, fetch will return false
		if ($subject = $stmt->fetch()) {
			return $subject;
		} else {
			return NULL;
		}
	}

	function get_page_by_id($page_id) {
		global $connection;
		$query = "SELECT * ";
		$query .= "FROM pages ";
		$query .= "WHERE id = :page_id ";
		$query .= "LIMIT 1";
		$stmt = $connection->prepare($query);
		$stmt->bindParam(':page_id', $page_id, PDO::PARAM_INT);
		$stmt->execute();
		confirm_query($stmt);
		// REMEMBER:
		// if no rows are returned, fetch will return false
		if ($page = $stmt->fetch()) {
			return $page;
		} else {
			return NULL;
		}
	}
	
	function get_default_page($subject_id) {
		// Get all visible pages
		$page_set = get_pages_for_subject($subject_id, true);
		if ($first_page = $page_set->fetch()) {
			return $first_page;
		} else {
			return NULL;
		}
	}
	
	function find_selected_page() {
		global $sel_subject;
		global $sel_page;
		if (isset($_GET['subj'])) {
			$sel_subject = get_subject_by_id($_GET['subj']);
			$sel_page = get_default_page($sel_subject['id']);
		} elseif (isset($_GET['page'])) {
			$sel_subject = NULL;
			$sel_page = get_page_by_id($_GET['page']);
		} else {
			$sel_subject = NULL;
			$sel_page = NULL;
		}
	}

	function navigation($sel_subject, $sel_page, $public = false) {
		$output = "<ul class=\"subjects\">";
		$subject_set = get_all_subjects($public);
		while ($subject = $subject_set->fetch()) {
			$output .= "<li";
			if ($sel_subject && $subject["id"] == $sel_subject['id']) { $output .= " class=\"selected\""; }
			$output .= "><a href=\"edit_subject.php?subj=" . urlencode($subject["id"]) .
				"\">{$subject["menu_name"]}</a></li>";
			$page_set = get_pages_for_subject($subject["id"], $public);
			$output .= "<ul class=\"pages\">";
			while ($page = $page_set->fetch()) {
				$output .= "<li";
				if ($sel_page && $page["id"] == $sel_page['id']) { $output .= " class=\"selected\""; }
				$output .= "><a href=\"content.php?page=" . urlencode($page["id"]) .
					"\">{$page["menu_name"]}</a></li>";
			}
			$output .= "</ul>";
		}
		$output .= "</ul>";
		return $output;
	}

	function public_navigation($sel_subject, $sel_page, $public = true) {
		$output = "<ul class=\"subjects\">";
		$subject_set = get_all_subjects($public);
		while ($subject = $subject_set->fetch()) {
			$output .= "<li";
			if ($sel_subject && $subject["id"] == $sel_subject['id']) { $output .= " class=\"selected\""; }
			$output .= "><a href=\"index.php?subj=" . urlencode($subject["id"]) .
				"\">{$subject["menu_name"]}</a></li>";
			if ($sel_subject && $subject["id"] == $sel_subject['id']) {
				$page_set = get_pages_for_subject($subject["id"], $public);
				$output .= "<ul class=\"pages\">";
				while ($page = $page_set->fetch()) {
					$output .= "<li";
					if ($sel_page && $page["id"] == $sel_page['id']) { $output .= " class=\"selected\""; }
					$output .= "><a href=\"index.php?page=" . urlencode($page["id"]) .
						"\">{$page["menu_name"]}</a></li>";
				}
				$output .= "</ul>";
			}
		}
		$output .= "</ul>";
		return $output;
	}
?>