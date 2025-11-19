<div id="carrinho"></div>
<script>
fetch('php/ver_carrinho.php').then(r=>r.text()).then(t=>document.getElementById('carrinho').innerHTML=t);
</script>
