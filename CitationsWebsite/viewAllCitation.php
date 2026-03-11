<?php
include("view/header.php");
require("function.php");
?>
		<h1>Liste des citations par auteur</h1>
		<?php echo buildAllAuhtor($conn);
		if ($conn) {
    		$conn = NULL;
			}?>
		</article>
	</main>
</body>
</html>