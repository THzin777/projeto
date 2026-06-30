
CREATE DATABASE IF NOT EXISTS bdcrud
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bdcrud;


CREATE TABLE IF NOT EXISTS usuarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL UNIQUE,
    senha       VARCHAR(255)  NOT NULL,         
    foto_perfil VARCHAR(255)  DEFAULT 'default.png',
    bio         TEXT          DEFAULT NULL,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS noticias (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titulo      VARCHAR(200)  NOT NULL,
    subtitulo   VARCHAR(300)  DEFAULT NULL,
    conteudo    LONGTEXT      NOT NULL,
    imagem      VARCHAR(255)  DEFAULT 'default_news.jpg',
    categoria   ENUM('Acadêmico','Eventos','Esportes','Cultura','Tecnologia','Geral') DEFAULT 'Geral',
    autor_id    INT           NOT NULL,
    views       INT           DEFAULT 0,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS comentarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    noticia_id  INT           NOT NULL,
    usuario_id  INT           NOT NULL,
    texto       TEXT          NOT NULL,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)  ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS likes_noticia (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    noticia_id  INT           NOT NULL,
    usuario_id  INT           NOT NULL,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unico_like (noticia_id, usuario_id),   -- impede likes duplicados
    FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)  ON DELETE CASCADE
) ENGINE=InnoDB;


-- Usuário admin (senha: Admin@123)
INSERT INTO usuarios (nome, email, senha, bio) VALUES
('Administrador', 'admin@portal.com',
 '$2y$10$6qSqAbj4ZjBgtB7A6P1upeud8gsULdPqZTIBZWwcfnJKFzIZJ.1oi',
 'Administrador do Portal de Notícias Estudantil.');

-- Usuário aluno (senha: Aluno@123)
INSERT INTO usuarios (nome, email, senha, bio) VALUES
('Ana Souza', 'ana@aluno.com',
 '$2y$10$6n9zMkijh8MkLzi6HaYBD.HQYSK7sf/tpCLsxPutHHebBhgLcuhAS',
 'Estudante de Jornalismo, 3º período.');


INSERT INTO noticias (titulo, subtitulo, conteudo, categoria, autor_id) VALUES
(
  'Semana Acadêmica 2025 abre inscrições para minicursos gratuitos',
  'Evento ocorre entre os dias 14 e 18 de julho com mais de 30 atividades',
  '<p>A coordenação acadêmica da instituição abriu nesta segunda-feira as inscrições para a <strong>Semana Acadêmica 2025</strong>. O evento, que acontece entre os dias 14 e 18 de julho, contará com mais de 30 minicursos gratuitos voltados a estudantes de todos os cursos.</p><p>As inscrições podem ser feitas pelo portal do aluno até o dia 10 de julho. As vagas são limitadas e a distribuição ocorre por ordem de inscrição.</p><p>"O objetivo é complementar a formação dos alunos com temas atuais do mercado de trabalho", explicou a coordenadora pedagógica.</p>',
  'Acadêmico', 1
),
(
  'Time de robótica da faculdade conquista 1º lugar em competição nacional',
  'Equipe venceu nas categorias autônomo e seguidor de linha',
  '<p>O time de robótica da instituição voltou consagrado da <strong>Olimpíada Nacional de Robótica</strong>, realizada em São Paulo no último fim de semana. A equipe, formada por 6 alunos do curso de Engenharia da Computação, conquistou o 1º lugar nas categorias autônomo e seguidor de linha.</p><p>Os alunos treinaram por quatro meses para a competição, desenvolvendo um robô capaz de se orientar sem intervenção humana em um labirinto cronometrado.</p>',
  'Tecnologia', 2
),
(
  'Biblioteca amplia acervo digital com mais de 5.000 títulos novos',
  'Acesso gratuito disponível para todos os alunos matriculados',
  '<p>A biblioteca da instituição anunciou a expansão do seu acervo digital. Foram adicionados mais de <strong>5.000 novos títulos</strong> em formato e-book, disponíveis gratuitamente para todos os alunos com matrícula ativa.</p><p>Para acessar, basta entrar no portal do aluno, clicar em "Biblioteca Digital" e realizar login com os dados acadêmicos. Os e-books ficam disponíveis por 14 dias após o empréstimo e podem ser renovados.</p>',
  'Acadêmico', 1
),
(
  'Festival Cultural reúne mais de 500 alunos no pátio central',
  'Apresentações de dança, música e exposições de artes plásticas marcaram o evento',
  '<p>O <strong>Festival Cultural de Inverno</strong> realizado na última sexta-feira reuniu mais de 500 alunos, professores e familiares no pátio central da instituição. O evento contou com apresentações de grupos de dança folclórica, bandas formadas por alunos e uma exposição de artes plásticas com trabalhos do semestre.</p><p>A próxima edição está prevista para novembro e as inscrições para grupos participantes já estão abertas na coordenação de extensão.</p>',
  'Cultura', 2
),
(
  'Processo Seletivo de Estágio: empresa de tecnologia visita o campus',
  'Vagas abertas para alunos de TI, Sistemas e Engenharia',
  '<p>Uma das maiores empresas de tecnologia do estado visitará o campus na próxima quinta-feira para realizar um <strong>processo seletivo de estágio</strong> diretamente com os alunos. As vagas são para as áreas de desenvolvimento web, análise de dados e suporte técnico.</p><p>Para participar, os alunos devem se inscrever até quarta-feira na secretaria do curso, levando currículo impresso. Não é necessário ter experiência anterior.</p>',
  'Acadêmico', 1
);

INSERT INTO comentarios (noticia_id, usuario_id, texto) VALUES
(1, 2, 'Adorei a iniciativa! Já me inscrevi no minicurso de Python.'),
(1, 1, 'Ótima notícia, os cursos do ano passado foram excelentes.'),
(2, 2, 'Parabéns ao time! Orgulho da instituição!'),
(5, 2, 'Vou me inscrever com certeza, excelente oportunidade.');


INSERT INTO likes_noticia (noticia_id, usuario_id) VALUES
(1, 1),(1, 2),(2, 1),(2, 2),(3, 2),(4, 1),(5, 1),(5, 2);

