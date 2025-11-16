# Sistema de Cupons (PHP + MySQL/XAMPP)

Implementação dos requisitos descritos no documento **Prática Extensionista V – Escopo** (sistema de cupons com perfis *associado* e *comerciante*).

## Como rodar (XAMPP)
1. Inicie **Apache** e **MySQL** no XAMPP.
2. No **phpMyAdmin**, execute o script [`database/schema.sql`](database/schema.sql) para criar o banco `cupons` e as tabelas.
3. Copie a pasta `public/` para `C:\xampp\htdocs\cupom` (Windows) ou configure um VirtualHost apontando para `public/`.
4. Acesse `http://localhost/cupom`.
5. Cadastre um **comerciante** e um **associado**; faça login e utilize.

> **Recuperação de senha**: no ambiente de testes, a tela *Recuperar senha* redefine a senha e exibe a nova senha na interface (sem envio de e-mail).

## Páginas principais
- `/login.php` – login e link para **recuperar senha** (RF002).
- `/registrar.php`, `/registrar_associado.php`, `/registrar_comerciante.php` – **cadastro** com validações de CPF/CNPJ, e-mail e confirmação de senha (RF001).
- `/comerciante/cadastrar_cupom.php` – geração em lote de cupons (código hash 12 chars), validação de período, emissão automática (RF003).
- `/comerciante/listar_cupons.php` – **consulta** com filtros *ativos / usados / vencidos*, ordenação por data de início e título (RF005).
- `/comerciante/registrar_uso.php` – confirmação de uso do cupom apresentado (RF004).
- `/associado/reservar.php` – **reserva** por categoria do comércio; cupons não reservados e válidos (RF006).
- `/associado/minhas_reservas.php` – consulta de cupons reservados com filtros e ordenação (RF007).

## Estrutura
```
/public               # documentos acessíveis via navegador
/config               # conexão DB e bootstrap
/lib                  # utilitários, validações e autenticação
/assets               # CSS
/database             # schema do MySQL
/docs                 # materiais de apoio
```

## Segurança e notas
- **Senhas**: armazenadas com `password_hash`/`password_verify` (PHP 8+).
- **SQL**: `PDO` com prepared statements.
- **Autorização**: checagens de sessão por perfil (associado/comerciante).
- **Concorrência na reserva**: transação + UNIQUE em `cupom_associado.num_cupom` garante 1 cupom por associado.
- **Validades**: políticas de filtro implementadas conforme requisitos.
- **Limitações**: envio de e-mail real não implementado (ambiente de testes).

## Licença
Uso educacional.
