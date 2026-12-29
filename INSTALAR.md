# Instalar

## Num alojamento com cPanel

1. Em **MySQL Databases**, cria uma base de dados vazia e um utilizador com todas as permissões sobre ela.
2. Em **File Manager**, envia os ficheiros para a pasta do site. A pasta `PasteBin V1` não é precisa.
3. Confirma que o `.htaccess` também foi: os ficheiros começados por ponto costumam estar escondidos.
4. Ativa o HTTPS antes de continuar.
5. Abre o site no navegador logo a seguir. Enquanto a instalação não terminar, qualquer visitante vê o formulário.
6. Preenche os dados. Em **Endereço do painel**, escolhe um nome só teu em vez de `admin`.
7. Entra no painel e abre **Segurança** para ver o que falta.

O instalador cria o `app/config.php` e deixa de funcionar a partir daí.

## No computador, com XAMPP

1. Copia a pasta para `htdocs`.
2. No `php.ini`, ativa `extension=gd` e `extension=intl`, e reinicia o Apache.
3. Cria uma base de dados vazia no phpMyAdmin e abre `http://localhost/nome-da-pasta/`.

Em `localhost`, os anúncios aparecem como caixas de teste e os e-mails ficam em `app/storage/correio.log` em vez de serem enviados.

## Mudar um site já feito para outro servidor

1. No painel, abre **Cópias** e descarrega a base de dados.
2. Copia os ficheiros, incluindo `uploads/`.
3. Importa a cópia para a base de dados nova.
4. Copia `app/config.exemplo.php` para `app/config.php` e preenche-o. Em produção, `ambiente` tem de ser `producao`.

## Atualizar

Faz uma cópia, substitui os ficheiros e mantém `app/config.php`, `app/storage/` e `uploads/`. As alterações à base de dados aplicam-se sozinhas na primeira visita.

## Problemas comuns

| Sintoma | Solução |
|---|---|
| Só a página inicial abre | Ativa o `mod_rewrite` e confirma o `.htaccess` |
| "Faltam extensões do PHP" | Ativa-as em **Select PHP Version**, no cPanel |
| "Essa base de dados já tem tabelas" | Usa uma base de dados vazia |
| O Turnstile ou o reCAPTCHA não aparece e não consegues entrar | Junta `'captcha' => 'conta',` ao `app/config.php`, entra e corrige a chave do site |
| Bloqueaste o teu próprio IP | Espera 30 minutos ou apaga a linha na tabela `blocked_ips` |
