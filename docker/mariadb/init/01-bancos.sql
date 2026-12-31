-- Bancos separados do de trabalho: um para os testes, outro para comparar as telas com o protótipo.
CREATE DATABASE IF NOT EXISTS estrada_teste CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS estrada_visual CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON estrada_teste.* TO 'estrada'@'%';
GRANT ALL PRIVILEGES ON estrada_visual.* TO 'estrada'@'%';
