<header>
	<div id="banner">
		
	</div>
	<nav id="navbar-main">
		<div class="rightpart-nav">
			<a href="index.php" title="Accueil">Accueil</a>
			<a href="pierres-et-vertus.php" title="Les pierres et leurs vertus">Pierres & vertus</a>
			<a href="nettoyer-et-recharger.php" title="Comment nettoyer vos pierres">Nettoyer et recharger les pierres</a>
			<div id="dropdown">
				<a href="rechercher.php?type_produit=-1&page=1&recherche=" class="dropbtn">Produits</a>
				<div id="dropdown-content">
					<a href="rechercher.php?type_produit=0&page=1&recherche=" title="Nos bracelets">Bracelets</a>
					<a href="rechercher.php?type_produit=1&page=1&recherche=" title="Personnalisé votre bracelet">Pierres roulées & galets</a>
					<a href="rechercher.php?type_produit=2&page=1&recherche=" title="Personnalisé votre bracelet">Encens...</a>
				</div>
			</div>
			<a href="faq.php" title="Qui sommes nous?">Qui sommes-nous ?</a>
			<a href="rdv.php" title="Prenez rendez-vous">Prendre rendez-vous</a>
		</div>
		<div id="leftpart">
			<form action="rechercher.php" method="get">
				<input id="submit" type="image" src="resources/icon/searchicon.png">
				<input id="search" type="text" name="recherche" maxlength="255" placeholder="Rechercher un produit">
				<input type="hidden" name="page" value="1">
				<input type="hidden" name="type_produit" value="-1">
			</form>
			<form target="paypal" action="https://www.paypal.com/cgi-bin/webscr" method="post" >
				<input type="hidden" name="cmd" value="_s-xclick">
				<input type="hidden" name="encrypted" value="-----BEGIN PKCS7-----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-----END PKCS7-----">
				<input type="image" src="resources/icon/shopping-cart.png" border="0" name="submit" alt="PayPal, le réflexe sécurité pour payer en ligne" id="shopping-cart">
				<img alt="" border="0" src="https://www.paypalobjects.com/fr_FR/i/scr/pixel.gif" width="1" height="1">
			</form>
			<a href="javascript:void(0)" class="sidenav-open" onclick="openNav()">&#9776;</a>
		</div>	
	</nav>

	<!--BAR DE NAVIGUATION MOBILE -->
	<nav id="Side-nav" class="nav-mobile">
		<a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
		<a href="index.php" title="Accueil">Accueil</a>
		<a href="pierres-et-vertus.php" title="Les pierres et leurs vertus">Pierres & vertus</a>
		<a href="nettoyer-et-recharger.php" title="Comment nettoyer vos pierres">Nettoyer et recharger les pierres</a>
		<div id="dropdown-mobile">
			<a href="javascript:void(0)" class="dropbtn-mobile">Produits</a>
			<div id="dropdown-content-mobile">
				<a href="rechercher.php?type_produit=-1&page=1&recherche=" title="Nos bracelets">Tous nos produits</a>
				<a href="rechercher.php?type_produit=0&page=1&recherche=" title="Nos bracelets">Bracelets</a>
				<a href="rechercher.php?type_produit=1&page=1&recherche=" title="Personnalisé votre bracelet">Pierres roulées & galets</a>
				<a href="rechercher.php?type_produit=2&page=1&recherche=" title="Personnalisé votre bracelet">Encens...</a>
			</div>
		</div>
		<a href="faq.php" title="Qui sommes nous?">Qui sommes-nous ?</a>
		<a href="rdv.php" title="Prenez rendez-vous">Prendre rendez-vous</a>
		<div id="dropdown-mobile">
			<a href="javascript:void(0)" class="dropbtn-mobile">Pierres par thèmes</a>
			<div id="dropdown-content-mobile">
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
				<script type="text/javascript" src="js/aside-window.js" async></script>
				<script type="text/javascript" src="../js/aside-window.js" async></script>
			</div>
		</div>
	</nav>
	<script>
	function openNav() {
	  document.getElementById("Side-nav").style.width = "265px";
	}

	function closeNav() {
	  document.getElementById("Side-nav").style.width = "0";
	}
</script>
</header>