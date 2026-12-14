## LISTA DE EXERCÍCIOS DE FIXAÇÃO E PRÁTICA - CONEXÃO BANCO DE DADOS PDO
# PARTE A

**1 - Abstração de Dados:**
R_ O PDO (PHP Data Objects) é uma camada de abstração nativa do PHP que dá uma interface única e orientada a objetos para conversar com vários bancos (PostgreSQL, MySQL, Oracle...). Ele é melhor que extensões procedurais como a antiga pgsql porque o código fica portável, se mudar o banco é só trocar a DSN, e ainda tem suporte nativo a prepared statements e lança exceções (PDOException) em vez de só retornar false.

**2 - Ciclo do DSN:**
R_ DSN (Data Source Name) é a string que diz pro PDO onde o banco está. Ex: `pgsql:host=127.0.0.1;port=5432;dbname=escola_biblioteca`. O `pgsql` é o driver do SGBD, o `host` é o IP ou nome do servidor, o `port` é a porta onde o banco escuta e o `dbname` é o nome da base de dados que vamos usar.

**3 - Padrão de Portas:**
R_ A porta padrão do PostgreSQL é a 5432. Na string de conexão ela entra no parâmetro `port`, ficando `port=5432` dentro da DSN.

**4 - Flags de Integridade:**
R_ Com `PDO::ERRMODE_EXCEPTION` qualquer erro de SQL ou conexão lança uma PDOException na hora, e conseguimos tratar no try-catch. Sem essa flag o PDO falha em silêncio e só retorna false, então o erro pode passar batido sem ninguém perceber. (No PHP 8 o padrão já virou exception, mas o professor ensinou a sempre deixar explícito.)

**5 - Fetch Mode:**
R_ Por padrão o fetch retorna cada linha duplicada, com índice numérico [0,1] e associativo ["id","nome"]. Com `FETCH_ASSOC` vem só o associativo, o que corta o consumo de memória RAM mais ou menos pela metade e deixa o array mais limpo de usar.

**6 - Padrão Singleton:**
R_ No PostgreSQL cada conexão aberta vira um processo no sistema operacional. Se cada consulta fizer `new PDO()`, com muitos usuários ao mesmo tempo o banco chega rápido no limite do `max_connections` e começa a dar o erro "too many clients already", derrubando o sistema.

**7 - Encapsulamento do Singleton:**
R_ O construtor é private para que ninguém consiga fazer `new ConexaoBanco()` de fora da classe, só pelo método `obterConexao()`. Também precisamos bloquear o `__clone()` (para não duplicar o objeto) e o `__wakeup()` (para não recriar o objeto por desserialização), garantindo que exista só uma instância.

**8 - Segurança de Credenciais:**
R_ Porque se o arquivo for para o GitHub a senha do banco fica pública, e tem robôs que varrem os repositórios atrás de credenciais para invadir bancos e sequestrar dados. O certo é deixar usuário e senha num arquivo separado (`config/database.ini` ou `.env`) que fica no `.gitignore`.

**9 - Tratamento de Exceções & LGPD:**
R_ O `$e->getMessage()` pode mostrar host, nome do banco, usuário, nome de tabelas e até parte do SQL, entregando de graça informações da estrutura interna pro atacante (Information Disclosure). Para o usuário mostramos só uma mensagem genérica e o erro técnico vai para o arquivo de log da equipe de dev.
