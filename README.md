# Coruja_Vermelha
Biblioteca de canais do Youtube.

## Objetivo
Criar um sistema que será uma biblioteca de canais (de bom conteúdo) do Youtube. Gosto de alguns canais que tem excelentes conteudos que podem ser referenciados em artigos e outros projetos pessoais. 

## Passos da criação do sistema
1. Obter API do Youtube
2. Criar e configuar o BD
3. Scritp para receber ID do canal do Youtube
4. Salvar as informações no BD
5. Página Front-end

### 1. Obter a API do Youtube
- Acesse o Google Cloud Console: https://console.cloud.google.com/
- Crie um novo projeto (ou selecione um existente).
- No menu de navegação, vá para "APIs e serviços" > "Biblioteca".
- Procure por "YouTube Data API v3" e clique em "Ativar".
- Depois de ativar, vá para "APIs e serviços" > "Credenciais".
- Clique em "+ CRIAR CREDENCIAIS" e escolha "Chave de API".
- Copie a chave gerada. Mantenha essa chave segura! Não a exponha no seu código JavaScript do lado do cliente.

### Criar e configurar o BD
- Criei um banco de dados com o nome `youtube_videos`
- Criei a tabela com o seguinte script
``` SQL
CREATE TABLE videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    video_id VARCHAR(20) NOT NULL UNIQUE, -- ID do vídeo no YouTube para evitar duplicatas
    canal VARCHAR(255) NOT NULL,
    titulo_video VARCHAR(255) NOT NULL,
    data_publicacao DATETIME NOT NULL,
    thumb VARCHAR(500) NOT NULL
);
```
Observações importantes sobre o script
`id`: Uma chave primária simples para a sua tabela.

`video_id`: Essencial! É o identificador único de cada vídeo no YouTube (ex: dQw4w9WgXcQ). Usar a cláusula UNIQUE impede que você insira o mesmo vídeo várias vezes.

### Script para receber o ID do canal no Youtube
Lorem