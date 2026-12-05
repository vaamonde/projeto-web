# projeto-web
Teste de projeto de Sistema Web + HTML + CSS + JavaScript + PHP e Banco de Dados MySQL


# Instalação no Ubuntu Server
```bash
cd /var/www/html
sudo git clone https://github.com/vaamonde/projeto-web
```

## Criando a Base de Dados no MySQL Server
```bash
sudo mysql -u root -p
CREATE DATABASE biblioteca_social;
CREATE USER 'biblioteca_social' IDENTIFIED WITH caching_sha2_password BY 'biblioteca_social';
GRANT USAGE ON *.* TO 'biblioteca_social';
GRANT ALL PRIVILEGES ON biblioteca_social.* TO 'biblioteca_social';
FLUSH PRIVILEGES;
SELECT user,host,authentication_string FROM mysql.user WHERE user='biblioteca_social';
SHOW DATABASES;
USE biblioteca_social;
exit
```

## Importando a Base de Dados do Projeto no MySQL
```bash
cd projeto-web
sudo mysql -u biblioteca_social -p biblioteca_social < biblioteca_social.sql
```
