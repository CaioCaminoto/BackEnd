## LISTA DE EXERCÍCIOS: SEGURANÇA E HIGIENIZAÇÃO DE DADOS
# PARTE A

### 1. Conceituação OWASP
**R:** XSS significa Cross-Site Scripting. É uma vulnerabilidade do lado do cliente (Client-Side) porque o código malicioso (geralmente JavaScript) roda diretamente no navegador do usuário. No entanto, o Back-End é o responsável por preveni-la, tratando, validando e limpando os dados antes de enviá-los de volta para a tela.

### 2. Reflected vs Stored
**R:** No XSS Refletido, o script malicioso vem de uma requisição imediata (como um link falso) e só afeta quem clicou nele. No XSS Gravado (Stored), o script é salvo no banco de dados e afeta qualquer pessoa que abrir a página. O XSS Gravado é o mais perigoso, pois pode contaminar milhares de usuários automaticamente sem depender de cliques em links externos.

### 3. Mecanismo de Escapamento
**R:** A função transforma o caractere < em &lt; e o > em &gt;. O navegador não executa o código porque entende essas sequências como entidades de texto comum para serem mostradas na tela, e não como abertura e fechamento de tags HTML.

### 4. Flags de Proteção
**R:** A flag ENT_QUOTES força a conversão de aspas duplas (") e aspas simples ('). Se ela for omitida, um atacante pode injetar scripts em campos delimitados por aspas simples (ex: <input value='...'>), fechando o atributo e executando código malicioso.

### 5. Anti-Alucinação PHP
**R:** Porque o filtro FILTER_SANITIZE_STRING foi depreciado no PHP 8.1, então no PHP 8.3 ele gera aviso de E_DEPRECATED e pode deixar de existir a qualquer momento. O certo é usar trim/strip_tags na entrada e htmlspecialchars na saída.

### 6. Validação de E-mail
**R:** O empty($email) apenas verifica se a variável foi preenchida ou está vazia. Já o filter_var($email, FILTER_VALIDATE_EMAIL) valida se o texto digitado realmente possui o formato correto de um e-mail (ex: usuario@dominio.com).

### 7. Roubo de Sessão
**R:** O atacante injeta um script JavaScript que lê a propriedade document.cookie do navegador. Depois, o script envia esse token de sessão para um servidor controlado pelo invasor, permitindo que ele se passe pela vítima.

### 8. Segurança em Camadas
**R:** Porque limpar os dados na entrada pode falhar, ser burlado ou não servir para todos os cenários de exibição. Codificar na saída é a última linha de defesa que garante que qualquer informação exibida na tela seja tratada como texto seguro, independentemente da origem do dado.
