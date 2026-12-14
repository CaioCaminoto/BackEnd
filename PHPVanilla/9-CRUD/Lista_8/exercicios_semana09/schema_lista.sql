-- Lista Semana 9 - tabelas usadas nos exercicios
-- rodar depois do schema.sql da aula (que cria a pecas_industriais)

-- ex01: ferramentas
CREATE TABLE IF NOT EXISTS ferramentas (
    id SERIAL PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL,
    setor VARCHAR(40) NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    data_cadastro TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO ferramentas (codigo, nome, setor)
VALUES
('FER-001', 'Torquímetro de Estalo 40-200Nm', 'Manutencao'),
('FER-002', 'Paquímetro Digital 150mm', 'Qualidade')
ON CONFLICT (codigo) DO NOTHING;

-- ex04: historico de movimentações de estoque
CREATE TABLE IF NOT EXISTS movimentacoes_estoque (
    id SERIAL PRIMARY KEY,
    peca_id INT NOT NULL REFERENCES pecas_industriais(id),
    tipo VARCHAR(10) NOT NULL CHECK (tipo IN ('ENTRADA', 'SAIDA')),
    quantidade INT NOT NULL CHECK (quantidade > 0),
    data_movimentacao TIMESTAMP WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- ex05: soft delete
ALTER TABLE pecas_industriais ADD COLUMN IF NOT EXISTS ativo BOOLEAN DEFAULT TRUE;
