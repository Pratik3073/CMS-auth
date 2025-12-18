<?php require_once("includes/session.php"); ?>
<?php require_once("includes/connection.php"); ?>
<?php require_once("includes/functions.php"); ?>
<?php confirm_logged_in(); ?>
<?php
	// make sure the subject id sent is an integer
	if (intval($_GET['page']) == 0) {
		redirect_to('content.php');
	}
	
	$id = db_prep($_GET['page']);
	// make sure the page exists (not strictly necessary)
	// it gives some extra security and allows use of
	// the page's subject_id for the redirect
	if ($page = get_page_by_id($id)) {
		// LIMIT 1 isn't necessary but is a good fail safe
		$query = "DELETE FROM pages WHERE id = :id LIMIT 1";
		$stmt = $connection->prepare($query);
		$stmt->bindParam(':id', $page['id'], PDO::PARAM_INT);
		if ($stmt->execute() && $stmt->rowCount() == 1) {
			// Successfully deleted
			redirect_to("edit_subject.php?subj={$page['subject_id']}");
		} else {
			// Deletion failed
			echo "<p>Page deletion failed.</p>";
			$error = $connection->errorInfo();
			echo "<p>" . $error[2] . "</p>";
			echo "<a href=\"content.php\">Return to Main Site</a>";
		}
	} else {
		// page didn't exist, deletion was not attempted
		redirect_to('content.php');
	}
?>
<?php
// because this file didn't include footer.php we need to add this manually
// PDO handles connection closing automatically
?>
