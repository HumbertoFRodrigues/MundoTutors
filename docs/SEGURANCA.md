# Segurança

## O que o sistema faz

- **Entrada:** cinco palavras-passe erradas seguidas bloqueiam o IP durante 30 minutos. Se voltar a acontecer em 24 horas, o bloqueio passa a 24 horas.
- **Verificação anti-robô:** a resposta certa fica só no servidor, serve uma vez e expira em 20 minutos. Vinte falhas em 15 minutos bloqueiam o IP. Em Definições → Entrada podes trocar a pergunta pelo Cloudflare Turnstile ou pelo Google reCAPTCHA.
- **Sessão:** termina após uma hora sem uso ou 12 horas no total, e quando a palavra-passe muda.
- **Palavras-passe:** guardadas com `password_hash`. O código de recuperação só serve uma vez.
- **Formulários:** código CSRF no painel; campo armadilha e tempo mínimo nos formulários públicos.
- **Base de dados:** os valores enviados pelos visitantes seguem em consultas preparadas.
- **Ficheiros:** a extensão e o tipo real são verificados, e a pasta `uploads/` não executa PHP.
- **Textos:** o editor remove scripts, eventos `on*`, `javascript:` e molduras de sites não autorizados.
- **Cabeçalhos:** Content-Security-Policy, proteção contra molduras externas e `nosniff`.
- **Registo:** o painel mostra quem entrou e o que mudou.
- **Lixeira:** o que apagas pode ser reposto durante 90 dias.

## O que depende de ti

- Usa HTTPS e uma palavra-passe longa.
- Muda o endereço do painel na chave `painel` do `app/config.php`.
- Descarrega cópias com regularidade e guarda-as em privado: contêm dados dos leitores.
- Nunca publiques `app/config.php`, `app/storage/`, `uploads/` nem cópias da base de dados. O `.gitignore` já os exclui.

## Comunicar uma falha

Não abras uma issue pública. Usa o formulário de contacto em [mundotutors.com](https://www.mundotutors.com/contacto/).
