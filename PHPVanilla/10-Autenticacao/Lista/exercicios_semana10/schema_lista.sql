-- Lista Semana 10 - rodar no banco peca_senai depois do schema.sql da SA (tabela usuarios)

-- ex05: trilha de auditoria de logins
CREATE TABLE IF NOT EXISTS auditoria_logins (
    id SERIAL PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    user_agent VARCHAR(255),
    sucesso BOOLEAN NOT NULL,
    data_hora TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);
