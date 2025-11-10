<?php
session_start();

// Destrói todas as variáveis de sessão
session_unset();

// Destrói a sessão
session_destroy();

// Suporta redirect opcional (ex: ?redirect=/projetoo1/index.html)
$redirect = '../index.php';
if (isset($_REQUEST['redirect']) && !empty($_REQUEST['redirect'])) {
	$candidate = str_replace(["\r", "\n"], '', $_REQUEST['redirect']);
	// evita redirecionamento externo simples (não contém http:// ou https://)
	if (strpos($candidate, 'http://') === false && strpos($candidate, 'https://') === false) {
		$redirect = $candidate;
	}
}

header('Location: ' . $redirect);
exit;
?>