<html lang="en">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
	rel="stylesheet">

		<?php
			// Read values from the form
			$game_name = $_POST['GameName'];
			$game_description = $_POST['GameDescription'];
			$game_release_date = $_POST['DateReleased'];
			$game_rating = $_POST['GameRating'];
			
			// Connect to database
			include("db.php");
			
			// Build SQL statement
			if (empty($game_name) || empty($game_description) || empty($game_release_date) || empty($game_rating)) {
			echo("Please fill out all fields before adding a game.");
			exit;}
			
			$sql = "INSERT INTO videogames(game_name, game_description, released_date, rating)
			VALUE('{$game_name}', '{$game_description}', '{$game_release_date}', '{$game_rating}')";
			
			// Run SQL statement and report errors
			if(!$mysqli -> query($sql)) {
			echo("<h4>SQL error description: " . $mysqli -> error . "</h4>");
			}
			
			// Redirect to list
			header("location: list-games.php");
		?>
		<a href="add-game-form.php" class="btn btn-primary">Add a game</a>
</html>