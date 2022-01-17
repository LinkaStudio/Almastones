<?php 
	require("config/db.php");

	$aside_raw_results = "SELECT * FROM `pierre_theme`";
		
	$aside_result = mysqli_query($conn,$aside_raw_results);
	//fetch data
	$aside_search = mysqli_fetch_all($aside_result, MYSQLI_ASSOC);
	// On récupère les valeurs dans un tableau associatif
	$aside_articles = mysqli_fetch_all($aside_result, MYSQLI_ASSOC);
	//free result from memory
	mysqli_free_result($aside_result);
	//close connection
	mysqli_close($conn);
?>

<!--C'est une usine à gaz! -->
<aside class="aside">
	<h3>Pierres par thèmes</h3>
	<div class="sidenav">
	<button class="dropdown-btn" >Amour
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Amour";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme) == 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Ancrage
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Ancrage";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";					
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Angoisse
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Angoisse";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Apaisant
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
	<?php
		$theme = "Apaisant";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Argent
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Argent";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Bouffées de Chaleur
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Bouffées de Chaleur";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Chance
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Chance";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Concentration
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Concentration";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Créativité
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Créativité";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Douleurs
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Douleurs";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Imagination
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Imagination";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Intuition
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Intuition";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Joie
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Joie";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Maux de tête
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Maux de tête";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Méditation
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Méditation";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Médiumnité
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Médiumnité";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Optimisme
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Optimisme";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Peur
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Peur";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Prise de décisions
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Prise de décisions";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Protection
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Protection";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Rhumatismes
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
	<?php
		$theme = "Rhumatismes";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Stress
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Stress";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Timidité
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Timidité";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Tranquillité
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Tranquillité";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Tristesse
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
	<?php
		$theme = "Tristesse";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	<button class="dropdown-btn">Vitalité
		<i class="fa fa-caret-down"></i>
	</button>
	<div class="dropdown-container">
		<?php
		$theme = "Vitalité";
		foreach($aside_search as $themes):	
			if((strcasecmp($themes['theme1'], $theme)== 0) or (strcasecmp($themes['theme2'], $theme)== 0) or (strcasecmp($themes['theme3'], $theme)== 0) or (strcasecmp($themes['theme4'], $theme)== 0) or (strcasecmp($themes['theme5'], $theme)== 0) or (strcasecmp($themes['theme6'], $theme)== 0) or (strcasecmp($themes['theme7'], $theme)== 0)){
				echo "<a href='rechercher.php?page=1&type_produit=-1&recherche=".$themes['pierre']."'>".htmlentities($themes['pierre'], ENT_COMPAT|ENT_HTML5,'UTF-8', true)."</a>";
				
			}
			
		endforeach;
		?>
	</div>
	</div>
</aside>
<script type="text/javascript" src="js/aside-window.js" async></script>