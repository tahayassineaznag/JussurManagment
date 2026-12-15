USE jussur_management;

INSERT INTO users (name, email, password, role) VALUES
('Administrador Jussur', 'admin@jussur.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin');

INSERT INTO projects (title, description, budget, start_date, status, public) VALUES
('Apoio à Comunidade', 'Projeto de apoio social e integração comunitária.', 5000.00, CURDATE(), 'in_progress', TRUE);

INSERT INTO activities (title, description, location, starts_at, status, public) VALUES
('Encontro Comunitário', 'Atividade aberta à comunidade para partilha de iniciativas.', 'Sede da Jussur', DATE_ADD(NOW(), INTERVAL 7 DAY), 'scheduled', TRUE);

INSERT INTO news (title, excerpt, content, published_at, status) VALUES
('Bem-vindo à Jussur', 'Conheça a nova plataforma de gestão da associação.', 'A plataforma Jussur Management centraliza a gestão de membros, voluntários, projetos e atividades.', NOW(), 'published');
