<?php require_once("includes/session.php"); ?>
<?php require_once("includes/connection.php"); ?>
<?php require_once("includes/functions.php"); ?>
<?php confirm_logged_in(); ?>
<?php
	if (intval($_GET['subj']) == 0) {
		redirect_to("content.php");
	}
	
	$id = db_prep($_GET['subj']);

	if ($subject = get_subject_by_id($id)) {

		$query = "DELETE FROM subjects WHERE id = :id LIMIT 1";
		$stmt = $connection->prepare($query);
		$stmt->bindParam(':id', $id, PDO::PARAM_INT);
		if ($stmt->execute() && $stmt->rowCount() == 1) {
			redirect_to("content.php");
		} else {
			// Deletion Failed
			echo "<p>Subject deletion failed.</p>";
			$error = $connection->errorInfo();
			echo "<p>" . $error[2] . "</p>";
			echo "<a href=\"content.php\">Return to Main Page</a>";
		}
	} else {
		// subject didn't exist in database
		redirect_to("content.php");
	}
?>