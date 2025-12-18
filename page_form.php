<?php require_once("includes/session.php"); ?>
<?php confirm_logged_in(); ?>
<?php // this page is included by new_page.php and edit_page.php ?>
<?php if (!isset($new_page)) {$new_page = false;} ?>
			<?php 
				$page_set = get_pages_for_subject($sel_page['subject_id']);
				$page_count = $page_set->rowCount();
				var_dump($page_count);
			?>
<p>Page name: <input type="text" name="menu_name" value="<?php echo $new_page ? '' : $sel_page['menu_name']; ?>" id="menu_name" /></p>

<p>Position: <select name="position">
	<?php
		if (!$new_page) {
			$page_set = get_pages_for_subject($sel_page['subject_id']);
			$page_count = $page_set->rowCount();
			
		} else {
			$page_set = get_pages_for_subject($sel_subject['id']);
			$page_count = $page_set->rowCount() + 1;
		}
		for ($count=0; $count <= $page_count; $count++) {
			$display_count = $count+1;
			echo "<option value=\"{$count}\"";
			if (($new_page && $count == $page_count) || (!$new_page && $sel_page['position'] == $count)) { echo " selected"; }
			echo ">{$display_count}</option>";
			
		}
		
	?>
</select></p>
<p>Visible:
	<input type="radio" name="visible" value="0"<?php
	$visible_value = $new_page ? 0 : $sel_page['visible'];
	if ($visible_value == 0) { echo " checked"; }
	?> /> No
	&nbsp;
	<input type="radio" name="visible" value="1"<?php
	if ($visible_value == 1) { echo " checked"; }
	?> /> Yes
</p>
<p>Content:<br />
	<textarea name="content" rows="20" cols="80"><?php echo $new_page ? '' : $sel_page['content']; ?></textarea>
</p>