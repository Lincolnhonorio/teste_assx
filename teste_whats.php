<?php
// FORMATO CORRETO: DDI (55) + DDD (2 dígitos) + NÚMERO (9 dígitos)
// TOTALMENTE LIMPO: SEM ESPAÇOS, SEM PARENTESES, SEM TRAÇOS.
$numero_teste = "5532999999999"; 

$servico_escolhido = "Agentes de IA";
$valor = "R$ 1.000";

// A mensagem deve ser codificada para URL para o WhatsApp entender espaços e acentos
$mensagem = "Olá! Gostaria de saber mais sobre o serviço: $servico_escolhido no valor de $valor.";
$mensagem_url = urlencode($mensagem);

$link_final = "https://wa.me/{$numero_teste}?text={$mensagem_url}";

// Em vez de redirecionar, vamos imprimir para você validar o link
echo "<h1>Teste de Integração WhatsApp</h1>";
echo "<p><strong>Número configurado:</strong> $numero_teste</p>";
echo "<p><strong>Mensagem original:</strong> $mensagem</p>";
echo "<p><strong>Link Gerado:</strong> <a href='$link_final'>$link_final</a></p>";
echo "<br><small>Dica: Se o número não for reconhecido, verifique se ele existe no WhatsApp ou se o DDI (55) está presente.</small>";
?>