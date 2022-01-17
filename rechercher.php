<!DOCTYPE html>
<html>
<head>
	<!--Links-->
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="css/stylerecherche.css">
	<link rel="stylesheet" type="text/css" href="css/header.css">
	<link rel="stylesheet" type="text/css" href="css/aside.css">
	<link rel="stylesheet" type="text/css" href="css/footer.css">
	<link rel="stylesheet" type="text/css" href="css/responsive.css">
	<link href="https://fonts.googleapis.com/css2?family=Bungee+Hairline&family=Roboto+Mono&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
	<link rel="icon" href="resources/icon/icon.ico">
	
	<!--Metas-->
	<meta name="title" content="Alma Stones - Recherche<?php if(isset($_GET['recherche']) && !empty($_GET['recherche'])){ echo " - "+$_GET['recherche']; }?>">
	<meta name="description" content="Tous nos bracelets sont faits en pierres naturelles par nos soins et sont 100% personnalisables ! Aussi Palo Santo, Sauge Blanche, Encens, Pendules...">
	<meta name="keywords" content="Bracelet,Bracelets,Bracelet pierre,Bracelets pierre,Bracelet pierres,Bracelets pierres,Bracelet piere,Bracelets piere,Bracelet pieres,Bracelets pieres,Bracelet personnalisable,Bracelet personnalisables,Bracelets personnalisable,Bracelets personnalisables,Bracelet personalisable,Bracelet personalisables,Bracelets personalisable,Bracelets personalisables,Bracelet sur-mesure,Bracelet sur-mesures,Bracelets sur-mesure,Bracelets sur-mesures,Bracelet sur mesure,Bracelet sur mesures,Bracelets sur mesure,Bracelets sur mesures,Pierre naturelle,Pierre naturelles,Pierres naturelle,Pierres naturelles,Piere naturelle,Piere naturelles,Pieres naturelle,Pieres naturelles,Piere naturele,Piere natureles,Pieres naturele,Pieres natureles,Pierre nature,Pierre natures,Pierres nature,Pierres natures,Piere nature,Piere natures,Pieres nature,Pieres natures,Bracelet pierre naturelle,Bracelet pierre naturelles,Bracelet pierres naturelle,Bracelet pierres naturelles,Bracelet piere naturelle,Bracelet piere naturelles,Bracelet pieres naturelle,Bracelet pieres naturelles,Bracelet piere naturele,Bracelet piere natureles,Bracelet pieres naturele,Bracelet pieres natureles,Bracelet pierre nature,Bracelet pierre natures,Bracelet pierres nature,Bracelet pierres natures,Bracelet piere nature,Bracelet piere natures,Bracelet pieres nature,Bracelet pieres natures,Bracelets pierre naturelle,Bracelets pierre naturelles,Bracelets pierres naturelle,Bracelets pierres naturelles,Bracelets piere naturelle,Bracelets piere naturelles,Bracelets pieres naturelle,Bracelets pieres naturelles,Bracelets piere naturele,Bracelets piere natureles,Bracelets pieres naturele,Bracelets pieres natureles,Bracelets pierre nature,Bracelets pierre natures,Bracelets pierres nature,Bracelets pierres natures,Bracelets piere nature,Bracelets piere natures,Bracelets pieres nature,Bracelets pieres natures,Collier pierre naturelle,Collier pierre naturelles,Collier pierres naturelle,Collier pierres naturelles,Collier piere naturelle,Collier piere naturelles,Collier pieres naturelle,Collier pieres naturelles,Collier piere naturele,Collier piere natureles,Collier pieres naturele,Collier pieres natureles,Collier pierre nature,Collier pierre natures,Collier pierres nature,Collier pierres natures,Collier piere nature,Collier piere natures,Collier pieres nature,Collier pieres natures,Colliers pierre naturelle,Colliers pierre naturelles,Colliers pierres naturelle,Colliers pierres naturelles,Colliers piere naturelle,Colliers piere naturelles,Colliers pieres naturelle,Colliers pieres naturelles,Colliers piere naturele,Colliers piere natureles,Colliers pieres naturele,Colliers pieres natureles,Colliers pierre nature,Colliers pierre natures,Colliers pierres nature,Colliers pierres natures,Colliers piere nature,Colliers piere natures,Colliers pieres nature,Colliers pieres natures,Colier pierre naturelle,Colier pierre naturelles,Colier pierres naturelle,Colier pierres naturelles,Colier piere naturelle,Colier piere naturelles,Colier pieres naturelle,Colier pieres naturelles,Colier piere naturele,Colier piere natureles,Colier pieres naturele,Colier pieres natureles,Colier pierre nature,Colier pierre natures,Colier pierres nature,Colier pierres natures,Colier piere nature,Colier piere natures,Colier pieres nature,Colier pieres natures,Coliers pierre naturelle,Coliers pierre naturelles,Coliers pierres naturelle,Coliers pierres naturelles,Coliers piere naturelle,Coliers piere naturelles,Coliers pieres naturelle,Coliers pieres naturelles,Coliers piere naturele,Coliers piere natureles,Coliers pieres naturele,Coliers pieres natureles,Coliers pierre nature,Coliers pierre natures,Coliers pierres nature,Coliers pierres natures,Coliers piere nature,Coliers piere natures,Coliers pieres nature,Coliers pieres natures">
	<meta name="robots" content="index, follow">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="language" content="French">
	<meta name="copyright" content="©Alma Stones - 2020-<?php echo date("Y"); ?>" />
	<meta http-equiv="Content-Language" content="fr">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />

	<!--Scripts-->
	<script type="text/javascript" src="js/stickynav.js" async></script>
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-QCEZS2W11S%22%3E"></script>
	<script async src="js/ga.js"></script>

	<!--Autres-->
	<title>Alma Stones - Rechercher un produit<?php if(isset($_GET['recherche']) && !empty($_GET['recherche'])){ echo " - "+$_GET['recherche']; }?></title>
</head>
<body>
	<?php 
		require("includes/header.php");
		require("config/db.php");
		
		global $pages;
		global $produit;
		$produit = $_GET['type_produit'];

		if(isset($_GET['page']) && !empty($_GET['page'])){
			$currentPage = (int) strip_tags($_GET['page']);
		}else{
			$currentPage = 1;
		}
		
		if(isset($_GET['recherche']) && !empty($_GET['recherche'])){
		
			if($produit!=-1){
				$query = mysqli_real_escape_string($conn, $_GET['recherche']);
				$query = htmlspecialchars($query); 

				$paginationsql = "SELECT COUNT(*) AS cnt FROM `produits` WHERE (LOWER(`produits`.`nom`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`description`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`type`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`prix`) LIKE LOWER('%$query%'))
				AND `produits`.`cacher` = 0 
				AND `produits`.`type_produit` = ".$produit;
			}else{
				$query = mysqli_real_escape_string($conn, $_GET['recherche']);
				$query = htmlspecialchars($query); 

				$paginationsql = "SELECT COUNT(*) AS cnt FROM `produits` WHERE (LOWER(`produits`.`nom`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`description`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`type`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`prix`) LIKE LOWER('%$query%'))
				AND `produits`.`cacher` = 0";
			}			
		}
		else{
			if($produit!=-1){
				$paginationsql = "SELECT COUNT(*) AS cnt FROM `produits` WHERE `produits`.`cacher` = 0 
				AND `produits`.`type_produit` = ".$produit;
			}else{
				$paginationsql = "SELECT COUNT(*) AS cnt FROM `produits` WHERE `produits`.`cacher` = 0";
			}			
		}
		
		$paginationResult = mysqli_query($conn,$paginationsql);
		//fetch data
		$paginationSearch = mysqli_fetch_assoc($paginationResult);
		
		$nbArticles = (int)$paginationSearch['cnt'];
		
		//free result from memory
		mysqli_free_result($paginationResult);
	
		// Number of particles per page
		$articlesPerPage = 24;
		// On calcule le nombre de pages total
		$pages = ceil($nbArticles / $articlesPerPage);
		// Calcul du 1er article de la page
		$premier = ($currentPage * $articlesPerPage) - $articlesPerPage;
		

		if($produit >= 0){
			if(isset($_GET['recherche']) && !empty($_GET['recherche'])){
				
				$query = mysqli_real_escape_string($conn, $_GET['recherche']);
				$query = htmlspecialchars($query); 
				

				$raw_results = "SELECT *
				FROM `produits`
				WHERE (LOWER(`produits`.`nom`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`description`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`type`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`prix`) = LOWER('%$query%')) 
				AND `produits`.`cacher` = 0  
				AND ".$produit." = `produits`.`type_produit`
				ORDER BY `produits`.`nom`
				LIMIT ".$articlesPerPage." OFFSET ".$premier ;
			}
			else{
				$raw_results = "SELECT `produits`.`nom`, `produits`.`description`, `produits`.`prix`, `produits`.`img`, `produits`.`html-code`, `produits`.`cacher`, `produits`.`type_produit`
				FROM `produits`
				WHERE `produits`.`cacher` = 0 AND ".$produit." = `produits`.`type_produit`
				ORDER BY `produits`.`nom`
				LIMIT ".$articlesPerPage." OFFSET ".$premier;
			}
		}else{
			if(isset($_GET['recherche']) && !empty($_GET['recherche'])){
		
			$query = mysqli_real_escape_string($conn, $_GET['recherche']);
			$query = htmlspecialchars($query); 

			$raw_results = "SELECT `produits`.`id`,`produits`.`nom`, `produits`.`description`, `produits`.`prix`, `produits`.`img`, `produits`.`html-code`, `produits`.`cacher`, `produits`.`type_produit`
			FROM `produits`
			WHERE (LOWER(`produits`.`nom`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`description`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`type`) LIKE LOWER('%$query%')) OR (LOWER(`produits`.`prix`) = LOWER('%$query%')) AND `produits`.`cacher` = 0  
			ORDER BY `produits`.`nom`
			LIMIT ".$articlesPerPage." OFFSET ".$premier ;
			}
			else{
				$raw_results = "SELECT `produits`.`nom`, `produits`.`description`, `produits`.`prix`, `produits`.`img`, `produits`.`html-code`, `produits`.`cacher`, `produits`.`type_produit`
				FROM `produits`
				WHERE `produits`.`cacher` = 0 
				ORDER BY `produits`.`nom`
				LIMIT ".$articlesPerPage." OFFSET ".$premier;
			}
		}

		
		$result = mysqli_query($conn,$raw_results);

		//fetch data
		$search = mysqli_fetch_all($result, MYSQLI_ASSOC);
		// On récupère les valeurs dans un tableau associatif
		$articles = mysqli_fetch_all($result, MYSQLI_ASSOC);;
		//free result from memory
		mysqli_free_result($result);
		//close connection
		mysqli_close($conn);
	?>

	<section class="main">
		
		<?php 
		if($produit == 0) 
			echo "<h1 class='titre-boutique'>BRACELETS</h1>";
		elseif($produit == 1)
			echo "<h1 class='titre-boutique'>PIERRES ROULEES & GALETS</h1>";
		elseif($produit == 2)
			echo "<h1 class='titre-boutique'>ENCENS</h1>";
		elseif($produit == 3)
			echo "<h1 class='titre-boutique'>Porte-clés</h1>";
		else
			echo "<h1 class='titre-boutique'>NOS PRODUITS</h1>";
		require("includes/aside.php");
		?>
		
		<section class="articles">
			<article>
				<h4 class="resultat-recherche">
				<?php 
					if(!empty($_GET['recherche'])){
						if(strpos($_GET['recherche'], "Boris johnson") !== false || strpos($_GET['recherche'], "Boris") !== false) {
				?>

					<script type="text/javascript">
						document.getElementById("banner").style.backgroundImage = "url('https://images.radio-canada.ca/q_auto,w_1250/v1/ici-info/16x9/boris-johnson-6.jpg')";
					</script>
				<?php 
						}
					} 
	
					if(empty($search)){
						echo "Aucun résultat pour votre recherche ! 😢";
					}else{
						echo $nbArticles; echo " résultat(s) pour votre recherche ! 😃";
					}
				?>
				</h4>
				<div class="clear-25"></div>
				<div class="product-list">
					<?php foreach($search as $emp): ?>
					<div class="product-item">
						<center>
							<img src="resources/bracelets/images/<?php echo htmlentities($emp['img'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);?>.jpg" class="item-img" width="252px" height="252px"/>
							<h3 class="product-title"><?php echo  htmlentities($emp['nom'], ENT_COMPAT|ENT_HTML5,'UTF-8', true); ?></h3>
							<div class="item-description">
								<p><?php $text = $emp['description'];
									$maxPos = 100;
									if (strlen($text) > $maxPos)
									{
										$lastPos = ($maxPos - 3) - strlen($text);
										$text = substr($text, 0, strrpos($text, ' ', $lastPos)) . '...';
									}
									echo nl2br(htmlentities($text, ENT_COMPAT|ENT_HTML5,'UTF-8', true)); ?></p>
							</div> 
						
							<p class="item-price"><?php echo $emp['prix'];?>&euro;</p>
							<a href="produit.php?nom=<?php echo $emp['html-code'];?>" target="new"><span class="full-link"></span></a>
						</center>
					</div>
					<?php endforeach;?>
				</div>
			</article>
			<nav class="nav-pagination">
				<ul class="pagination-list">
					<!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
					<li class="page-item" style="<?= ($currentPage == 1) ? "display: none;" : "dispaly: inline" ?>">
						<a href="rechercher.php?type_produit=<?=$_GET['type_produit'];?>&page=<?= $currentPage - 1 ?>&recherche=<?=$_GET['recherche']?>" class="page-link">Précédente</a>
					</li>
					
					<?php for($page = 1; $page <= $pages; $page++): ?>
						<!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
						 <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
							<a href="rechercher.php?type_produit=<?=$_GET['type_produit'];?>&page=<?= $page ?>&recherche=<?=$_GET['recherche']?>" class="page-link"><?php echo $page; ?></a>
						</li>
					<?php endfor ?>
					<!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
					<li class="page-item" style="<?= (($currentPage == $pages) or ($pages == 0)) ? "display: none;" : "display: inline;" ?>">
						<a href="rechercher.php?type_produit=<?=$_GET['type_produit'];?>&page=<?= $currentPage + 1 ?>&recherche=<?=$_GET['recherche']?>" class="page-link">Suivante</a>
					</li>
				</ul>
			</nav>
		</section>
	</section>

	<?php require("includes/footer.php"); ?>
</body>
</html>