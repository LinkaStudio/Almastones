<!DOCTYPE html>
<html>
<head>
	<!--Links-->
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="css/styleproduit.css">
	<link rel="stylesheet" type="text/css" href="css/header.css">
	<link rel="stylesheet" type="text/css" href="css/aside.css">
	<link rel="stylesheet" type="text/css" href="css/footer.css">
	<link rel="stylesheet" type="text/css" href="css/responsive.css">
	<link href="https://fonts.googleapis.com/css2?family=Bungee+Hairline&family=Roboto+Mono:wght@300;400&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
	<link rel="icon" href="resources/icon/icon.ico">
	
	<?php
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		require("config/db.php");

		$query = mysqli_real_escape_string($conn, $_GET['nom']);
		$query = htmlspecialchars($query); 
		

		$raw_results = "SELECT `produits`.`id_paypal`, `produits`.`html-code`,  `produits`.`type_produit`, `produits`.`id_taille`, `produits`.`nom`, `produits`.`description`, `produits`.`prix`, `produits`.`img`, `produits`.`img_2`, `produits`.`type`, `produits`.`breloque`, `produits`.`cacher`,`produits`.`breloque`,
		`pierre_theme`.`html-code`, `pierre_theme`.`pierre`, `pierre_theme`.`theme1`, `pierre_theme`.`theme2`, `pierre_theme`.`theme3`, `pierre_theme`.`theme4`, `pierre_theme`.`theme5`, `pierre_theme`.`theme6`, `pierre_theme`.`theme7`, 
		`tailles`.`id_taille`, `tailles`.`taille1`, `tailles`.`taille2`, `tailles`.`taille3`, `tailles`.`taille4`, `tailles`.`taille5`, `tailles`.`taille6`, `tailles`.`cacher_autre` 
		FROM `produits` 
		LEFT JOIN `pierre_theme` ON  `produits`.`html-code` = `pierre_theme`.`html-code`
		LEFT JOIN `tailles` ON `tailles`.`id_taille` = `produits`.`id_taille`  
		WHERE (`produits`.`html-code` = '".$query."')";

		$results = mysqli_query($conn, $raw_results);
		//fetch data
		$produits = mysqli_fetch_all($results, MYSQLI_ASSOC);
		//free result from memory
		mysqli_free_result($results);
		//close connection
		mysqli_close($conn);
	?>

	<!--Metas-->
	<meta name="title" content="Alma Stones - Produit - <?php echo htmlentities($produits[0]['nom']);?>">
	<meta name="description" content="<?php echo $produits[0]['description'];?>">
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
	<title>Alma Stones - Produit - <?php echo $produits[0]['nom'];?></title>
</head>
<body>
	<?php 
		require("includes/header.php");
	?>
	<section class="main">
		<article class="product-wrap" id="wrap">
			<?php foreach($produits as $produit): ?>
				<h1 class="titre-boutique"><?php echo htmlentities($produit['type'], ENT_COMPAT|ENT_HTML5,'UTF-8', true); ?></h1>
				<div class="product_picture-pp">
					<?php if($produit['img_2'] != NULL): ?>
					<div class="picture-small"> 
						<a href="javascript:void(0);" class="pciture-choose-btn">
						<img src="resources/bracelets/images/<?php echo htmlentities($produit['img'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);?>.jpg" width="64px" height="64px" onclick="getElementById('ImgToZoom').src=this.src;"/>
						</a>
						<a href="javascript:void(0);" class="pciture-choose-btn">
						<img src="resources/bracelets/images/<?php echo htmlentities($produit['img_2'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);?>.jpg" width="64px" height="64px" onclick="getElementById('ImgToZoom').src=this.src;"/>
						</a>
					</div>
					<?php endif; ?>
					<div class="picture-big">
						<div class="img-zoom-container" onmouseenter="document.getElementById('ResultToShow').style.display = 'inline'; imageZoom('ImgToZoom', 'ResultToShow', 'wrap');" onmouseleave="document.getElementById('ResultToShow').style.display = 'none'; document.getElementById('lens-zoom').remove();" >
							<img id="ImgToZoom" src="resources/bracelets/images/<?php echo htmlentities($produit['img'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);?>.jpg" />
							<div id="ResultToShow" class="img-zoom-result" onmouseenter="document.getElementById('ResultToShow').style.display = 'none'; document.getElementById('lens-zoom').remove();"></div>
						</div>
					</div>
					<div class="picture-big picture-big-mobile">
						<img id="ImgToZoom" src="resources/bracelets/images/<?php echo htmlentities($produit['img'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);?>.jpg" />
					</div>
				</div>
				<div class="product_description-pp">
					<div class="product-title-pp">
						<h1><?php echo htmlentities($produit['breloque'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);?>
						<?php
							// if ($produit['breloque'] != NULL) {
								// echo "| ";
								// echo htmlentities($produit['breloque'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);
							// }				
						// ?>
						</h1>
					</div>
					<div class="theme">
						<hr />
						<h4>
							<?php 
								echo $produit['theme1'];

								if ($produit['theme2'] != NULL) {
									echo "| ";
									echo htmlentities($produit['theme2'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);
								}
								if ($produit['theme3'] != NULL) {
									echo "| ";
									echo htmlentities($produit['theme3'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);
								}
								if ($produit['theme4'] != NULL) {
									echo "| ";
									echo htmlentities($produit['theme4'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);
								}
								if ($produit['theme5'] != NULL) {
									echo "| ";
									echo htmlentities($produit['theme5'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);
								}
								if ($produit['theme6'] != NULL) {
									echo "| ";
									echo htmlentities($produit['theme6'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);
								}
								if ($produit['theme7'] != NULL) {
									echo "| ";
									echo htmlentities($produit['theme7'], ENT_COMPAT|ENT_HTML5,'UTF-8', true);
								}
							?> 
						</h4>
						<hr />
					</div>
					<p class="description-text-pp"><?php echo nl2br(htmlentities($produit['description'], ENT_COMPAT|ENT_HTML5,'UTF-8', true));?></p>
					<p class="item-price-pp"><?php echo $produit['prix'];?>&euro;</p>
					<div class="clear-10"></div>
					<?php if($produit['cacher'] == 0):
						if($produit['html-code']=='palo'):?>
							<form target="paypal" action="https://www.paypal.com/cgi-bin/webscr" method="post">
								<input type="hidden" name="cmd" value="_s-xclick">
								<input type="hidden" name="hosted_button_id" value="55QBTA3KFXLFE">
								<table style="float: left">
								<tr><td style="font-size: 22px"><input type="hidden" name="on0" value="Modèle">Modèle</td></tr><tr><td><select id="paypal-options" name="os0" required >
									<option value="" selected disabled hidden>Veuillez choisir un modèle</option>
									<option value="6g">6g €1,50 EUR</option>
									<option value="7g">7g €1,75 EUR</option>
									<option value="8g">8g €2,00 EUR</option>
									<option value="10g">10g €2,50 EUR</option>
									<option value="28g">28g €7,00 EUR</option>
								</select> </td></tr>
								</table>
								<div id="buy">
									<input type="hidden" name="currency_code" value="EUR">
									<input type="image" src="resources/icon/addtocart.png" border="0" name="submit" alt="PayPal, le réflexe sécurité pour payer en ligne">
									<img alt="" border="0" src="https://www.paypalobjects.com/fr_FR/i/scr/pixel.gif" width="1" height="1">
								</div>
							</form>
						<?php else: ?>
							<form target="paypal" action="https://www.paypal.com/cgi-bin/webscr" method="post">
								<input type="hidden" name="cmd" value="_s-xclick">
								<input type="hidden" name="hosted_button_id" value="<?php echo $produit['id_paypal'];?>">
								<script type="text/javascript" src="js/dropdown.js" async></script>
								<?php 
									if(isset($produit['id_taille']) && !empty($produit['id_taille'])):							
								?>
								<table style="float: left">
								<tr><td style="font-size: 22px"><input type="hidden" name="on0" value="Taille" >Modèle</td></tr><tr><td><select required  id="paypal-options" name="os0" onchange="showfield(this.options[this.selectedIndex].value)">
								<option value="" selected disabled hidden>Veuillez choisir une taille</option>
									<option value=" <?php echo $produit['taille1'];?>"><?php echo $produit['taille1'];?></option>
									<?php if($produit['taille2']!=NULL): ?>
									<option value="<?php echo $produit['taille2'];?> "><?php echo $produit['taille2'];?></option>
									<?php endif;
									if($produit['taille3']!=NULL):?>
									<option value="<?php echo $produit['taille3'];?> "><?php echo $produit['taille3'];?></option>
									<?php endif; 
									if($produit['taille4']!=NULL):?>
									<option value="<?php echo $produit['taille4'];?> "><?php echo $produit['taille4'];?></option>
									<?php endif; 
									if($produit['taille5']!=NULL):?>
									<option value="<?php echo $produit['taille5'];?> "><?php echo $produit['taille5'];?></option>
									<?php endif; 
									if($produit['taille6']!=NULL):?>
									<option value="<?php echo $produit['taille6'];?> "><?php echo $produit['taille6'];?></option>
									<?php endif; 
									if(($produit['type_produit'] == 0) and ($produit['cacher_autre']==0)): ?>
									<option value="Autre">Autre</option>
									<?php endif; ?>
								</select> </td></tr>
								<tr><td id="custom-size" style="font-size: 22px"></td></tr>
								</table>
								<?php endif; ?>
								<div id="buy">
									<input type="hidden" name="currency_code" value="EUR">
									<input id="add-to-cart" type="image" src="resources/icon/addtocart.png" border="0" name="submit" value="Ajouter au panier" onmouseover="this.src = 'resources/icon/addtocart-hov.png'" onmouseout="this.src = 'resources/icon/addtocart.png'">
									<img alt="" border="0" src="https://www.paypalobjects.com/fr_FR/i/scr/pixel.gif" width="1" height="1">
								</div>
							</form>
					<?php endif;
					else:?>
						<div class="clear-10"></div>
						<h2>Réapprovisionnement prochainement!</h2>
					<?php 
					endif;?>
				</div>
			<?php endforeach;?>

		</article>
		<article class="nos-produits">
			<h2>Recommandations</h2>
			<?php 
				require("config/db.php");
				$raw_results = "SELECT `produits`.`nom`, `produits`.`description`, `produits`.`prix`, `produits`.`img`, `produits`.`html-code`, `produits`.`cacher`  FROM produits WHERE (`produits`.`html-code` NOT LIKE '%$query%')  AND `produits`.`cacher` = 0 ORDER BY RAND() LIMIT 4";
	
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
	</section>
	<?php require("includes/footer.php"); ?>
	<!--Zoom effect on main image script-->
	<script type="text/javascript" src="js/zoomimg.js" async></script>
</body>
</html>