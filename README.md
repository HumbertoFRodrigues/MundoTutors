# Mundo Tutors

Blog pessoal em PHP e MySQL, com painel próprio, sem WordPress, sem framework e sem dependências para instalar. É o código do site [mundotutors.com](https://www.mundotutors.com), feito para correr num alojamento partilhado simples.

## O que faz

- **Site:** artigos, páginas, categorias, etiquetas, pesquisa, loja em modo catálogo, comentários moderados, contacto e subscrição.
- **Página inicial viva:** destaque rotativo, separadores por língua, filtros e "Carregar mais" sem mudar de página, pesquisa com sugestões e lista dos mais lidos. Respeita quem pede menos movimento no sistema.
- **Painel:** editor de artigos, biblioteca de ficheiros, comentários, mensagens, anúncios, definições, lixeira e cópia da base de dados. Funciona no telemóvel e em tema claro ou escuro.
- **Imagens mais leves:** cada imagem enviada é reduzida para 1600 px no máximo e convertida para WebP. Um ficheiro repetido não é guardado duas vezes.
- **Anúncios sem estragos:** nove espaços com altura reservada, para o texto não saltar quando o anúncio carrega.
- **Motores de busca:** endereços limpos, `sitemap.xml`, feed RSS e redirecionamento automático quando mudas o endereço de um artigo.
- **Segurança:** ver [docs/SEGURANCA.md](docs/SEGURANCA.md).

## Requisitos

- PHP 8.1 ou mais recente, com `pdo_mysql`, `gd` (com WebP), `mbstring`, `dom`, `fileinfo` e `intl`
- MySQL ou MariaDB
- Apache com `mod_rewrite`

## Instalar

1. Copia os ficheiros para o servidor.
2. Cria uma base de dados vazia.
3. Abre o site no navegador e preenche o formulário.

O passo a passo para cPanel e XAMPP está em [INSTALAR.md](INSTALAR.md).

## Organização

| Caminho | Conteúdo |
|---|---|
| `index.php` | Entrada única do site |
| `app/core.php` | Funções base, anúncios, menus e miniaturas |
| `app/seguranca.php` | Bloqueios, cabeçalhos, anti-robô e limpeza de HTML |
| `app/captcha.php` | Verificação anti-robô da entrada |
| `app/ficheiros.php` | Envio, compressão e lixeira |
| `app/admin/` | Painel |
| `app/views/` | Páginas do site |
| `app/migrations/` | Alterações à base de dados, aplicadas sozinhas |
| `assets/` | Estilos, scripts, letras e ícones |
| `uploads/` | Ficheiros enviados (fora do repositório) |
| `PasteBin V1/` | Projeto anterior e independente, guardado aqui |

A página inicial configura-se em Definições → Página inicial. A única exceção é o bloco "Tutorial & Guias" da coluna lateral, que usa o número da categoria em `app/views/_cartao.php`.

## Licença e créditos

O código está sob a [licença MIT](LICENSE). O nome, o logótipo e os textos do Mundo Tutors não estão incluídos nessa licença.

- Letras: Poppins e Roboto Slab (SIL Open Font License 1.1)
- Ícones: Font Awesome Free (CC BY 4.0)

Feito por [Humberto Rodrigues](https://github.com/HumbertoFRodrigues). As versões estão no [CHANGELOG](CHANGELOG.md).
