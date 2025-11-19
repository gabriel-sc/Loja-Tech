function addCarrinho(id){
    fetch('php/add_carrinho.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'produto_id='+id})
    .then(r=>r.text()).then(t=>alert(t));
}
