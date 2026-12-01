<?php

// IMPEDE QUE O NAVEGADOR LEIA UM TEXTO COMO CÓDIGO
function e(string|int|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

//CSRF (CROSS-SITE REQUEST FORGERY)
//INCLUIR DENTRO DE TODO <FORM METHOD="POST"

//RETORNA O <INPUT> OCULTO COM O TOKEN CSRF
function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . token_csrf() . '">';
}

//GERAR TOKEN CSRF
function token_csrf(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

//VALIDAR TOKEN CSRF
function validar_csrf(): void 
{
    if (!hash_equals(token_csrf(), post('csrf'))) {
        http_response_code(403);
        exit('Requisição Inválida, Volte, atualize a página e tente novamente');
    }

}