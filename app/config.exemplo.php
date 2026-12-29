<?php
// Copia para app/config.php (o instalador cria-o por ti). Nunca publiques o config.php.
return [
  'ambiente' => 'producao',        // 'local' mostra caixas no lugar dos anuncios e nao envia e-mails
  'painel'   => 'admin',           // endereco do painel; troca por um nome so teu
  // 'captcha' => 'conta',      // so em emergencia: ignora o Turnstile/reCAPTCHA se a chave do site estiver errada
  'site_url' => '',                // ex.: 'https://www.exemplo.com'
  'db_host'  => 'localhost',
  'db_nome'  => '',
  'db_user'  => '',
  'db_senha' => '',
  'fuso'     => 'Africa/Maputo',
];
