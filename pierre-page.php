<!DOCTYPE html>
<html>
<head>
	<!--Links-->
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="css/stylepierresvertus.css">
	<link rel="stylesheet" type="text/css" href="css/header.css">
	<link rel="stylesheet" type="text/css" href="css/aside.css">
	<link rel="stylesheet" type="text/css" href="css/footer.css">
	<link rel="stylesheet" type="text/css" href="css/responsive.css">
	<link href="https://fonts.googleapis.com/css2?family=Bungee+Hairline&family=Roboto+Mono&family=Roboto:wght@300;400;500;700&family=Roboto+Condensed:wght@300&display=swap" rel="stylesheet">
	<link rel="icon" href="resources/icon/icon.ico">
	
	<?php 
		require("config/db.php");

		$query = $_GET['nom'];
		$query = htmlspecialchars($query); 

		$raw_results = "SELECT `nom`, `description`, `img`, `html-code`FROM `pierres_mineraux` WHERE (`html-code` LIKE '%$query%')";

		$results = mysqli_query($conn, $raw_results);
		//fetch data
		$produit = mysqli_fetch_all($results, MYSQLI_ASSOC);
		
		//free result from memory
		mysqli_free_result($results);
		//close connection
		mysqli_close($conn);
	?>

	<!--Metas-->
	<meta name="title" content="Alma Stones - Page pierre - <?php echo htmlentities($produit[0]['nom']);?>">
	<meta name="description" content="<?php echo htmlentities($produit[0]['description']);?>">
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
	<script type="text/javascript" src="js/zoomimg.js" async></script>
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-QCEZS2W11S%22%3E"></script>
	<script async src="js/ga.js"></script>

	<!--Autres-->
	<title>Alma Stones - Page pierre - <?php echo htmlentities($produit[0]['nom']);?></title>
</head>
<body>
	<?php 
		require("includes/header.php");
	?>
	<section class="main">
		<article class="product-wrap" id="wrap">
			<?php foreach($produit as $produit): ?>
				<h1 class="titre-boutique"><?php echo htmlentities($produit['nom'], ENT_COMPAT|ENT_HTML5,'UTF-8', true); ?></h1>
				<div class="pierre_picture">
					<img src="resources/pierres/images/<?php echo htmlentities($produit['img'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);?>.jpg" width="512px" height="512px"/>
				</div>
				<div class="pierre_description-pp">
					<div class="pierre-title-pp">
						<h3><?php echo htmlentities($produit['nom'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);?></h3>
					</div>

					<p class="description-text-pp"><?php echo nl2br(htmlentities($produit['description'], ENT_COMPAT|ENT_HTML5,'UTF-8', true));?></p>
				</div>
			<?php endforeach;?>
		</article>
		<article class="bracelets">
			<h3>Nos bracelets en <?php echo htmlentities($produit['nom'], ENT_COMPAT|ENT_HTML5,'UTF-8', true); ?></h3>
			<?php 
				require("config/db.php");
				$raw_results = "SELECT `produits`.`nom`, `produits`.`description`, `produits`.`prix`, `produits`.`img`, `produits`.`html-code` FROM produits WHERE (`produits`.`html-code` LIKE '%$query%') ORDER BY RAND() LIMIT 4";

				$result = mysqli_query($conn,$raw_results);
				//fetch data
				$search = mysqli_fetch_all($result, MYSQLI_ASSOC);
				//free result from memory
				mysqli_free_result($result);
				//close connection
				mysqli_close($conn);
			?>	
			<?php require("includes/produits.php"); ?>
		</article>
		<article class="provenance">

		</article>
		<article class="vertus">
		</article>
	</section>
	<?php require("includes/footer.php"); ?>
</body>
</html>