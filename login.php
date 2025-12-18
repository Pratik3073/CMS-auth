<?php require_once("includes/session.php"); ?>
<?php require_once("includes/connection.php"); ?>
<?php require_once("includes/functions.php"); ?>
<?php
	
	if (logged_in()) {
		redirect_to("staff.php");
	}

	include_once("includes/form_functions.php");
	
	// START FORM PROCESSING
	if (isset($_POST['submit'])) { // Form has been submitted.
		$errors = array();

		// perform validations on the form data
		$required_fields = array('username', 'password');
		$errors = array_merge($errors, check_required_fields($required_fields, $_POST));

		$fields_with_lengths = array('username' => 30, 'password' => 30);
		$errors = array_merge($errors, check_max_field_lengths($fields_with_lengths, $_POST));

		$username = isset($_POST['username']) ? trim(db_prep($_POST['username'])) : '';
		$password = isset($_POST['password']) ? trim(db_prep($_POST['password'])) : '';

		if ( empty($errors) ) {
			// Check database to see if username and password exist there.
			$query = "SELECT id, username, hashed_password ";
			$query .= "FROM users ";
			$query .= "WHERE username = :username ";
			$query .= "LIMIT 1";
			$stmt = $connection->prepare($query);
			$stmt->bindParam(':username', $username, PDO::PARAM_STR);
			$stmt->execute();

			if ($stmt->rowCount() == 1) {
				$found_user = $stmt->fetch();
				$authenticated = false;

				// Check if stored password is bcrypt hashed
				if (password_verify($password, $found_user['hashed_password'])) {
					$authenticated = true;
				}
				// Check if stored password is plain text (for backward compatibility)
				elseif ($password === $found_user['hashed_password']) {
					$authenticated = true;
				}
				// Check if stored password matches sha1 hash (legacy)
				elseif (sha1($password) === $found_user['hashed_password']) {
					$authenticated = true;
				}

				if ($authenticated) {
					// username/password authenticated
					// and only 1 match
					$_SESSION['user_id'] = $found_user['id'];
					$_SESSION['username'] = $found_user['username'];

					redirect_to("staff.php");
				} else {
					// Password verification failed
					$message = "Username/password combination incorrect.<br />
						Please make sure your caps lock key is off and try again.";
				}
			} else {
				// username/password combo was not found in the database
				$message = "Username/password combination incorrect.<br />
					Please make sure your caps lock key is off and try again.";
			}
		} else {
			if (count($errors) == 1) {
				$message = "There was 1 error in the form.";
			} else {
				$message = "There were " . count($errors) . " errors in the form.";
			}
		}
		
	} else { // Form has not been submitted.
		if (isset($_GET['logout']) && $_GET['logout'] == 1) {
			$message = "You are now logged out.";
		} 
		$username = "";
		$password = "";
	}
?>
<?php include("includes/header.php"); ?>
<table id="structure">
	<tr>
		<td id="navigation">
			<a href="index.php">Return to public site</a>
		</td>
		<td id="page">
			<h2>Staff Login</h2>
			<?php if (!empty($message)) {echo "<p class=\"message\">" . $message . "</p>";} ?>
			<?php if (!empty($errors)) { display_errors($errors); } ?>
			<form action="login.php" method="post">
			<table>
				<tr>
					<td>Username:</td>
					<td><input type="text" name="username" maxlength="30" value="<?php echo htmlentities($username); ?>" /></td>
				</tr>
				<tr>
					<td>Password:</td>
					<td><input type="password" name="password" maxlength="30" value="<?php echo htmlentities($password); ?>" /></td>
				</tr>
				<tr>
					<td colspan="2"><input type="submit" name="submit" value="Login" /></td>
				</tr>
			</table>
			</form>
		</td>
	</tr>
</table>
<?php include("includes/footer.php"); ?>