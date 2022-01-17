function showfield(name){
	if(name=='Autre')document.getElementById('custom-size').innerHTML='<input type="hidden" name="on1" value="Taille personnalisée (cm)" >Taille personnalisée (cm)<br/></td></tr><tr><td><input id="paypal-numud" type="number" name="os1" maxlength="200" min="10" max="100" required >';
	else document.getElementById('custom-size').innerHTML='';
}