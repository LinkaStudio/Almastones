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
<div class="voir-plus-index">
	<a  class="btn" href="rechercher.php?type_produit=-1&page=1&recherche=">Voir tout</a>
</div>