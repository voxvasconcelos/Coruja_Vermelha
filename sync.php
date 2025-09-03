<?php
// sync.php
require 'config.php';

// --- ETAPA 1: Validar e receber o ID do Canal via POST ---

// Verifica se a variável 'channelId' foi enviada via POST e não está vazia
if (!isset($_POST['channelId']) || empty(trim($_POST['channelId']))) {
    // Se não foi enviada, interrompe o script com uma mensagem de erro.
    http_response_code(400); // Código de erro "Bad Request"
    die("Erro: O ID do canal não foi fornecido. A requisição deve ser feita via POST.");
}

// Limpa espaços em branco e armazena o ID do canal de forma segura
$channelId = trim($_POST['channelId']);

// --- ETAPA 2: Obter o ID da playlist de "uploads" do canal ---
$urlCanal = "https://www.googleapis.com/youtube/v3/channels?part=contentDetails&id={$channelId}&key=" . API_KEY;
$jsonCanal = @file_get_contents($urlCanal);

if ($jsonCanal === FALSE) {
    die("Erro ao acessar a API do YouTube. Verifique sua chave de API e o ID do canal.");
}

$dadosCanal = json_decode($jsonCanal, true);
$uploadsPlaylistId = $dadosCanal['items'][0]['contentDetails']['relatedPlaylists']['uploads'];

echo "Playlist de Uploads encontrada: {$uploadsPlaylistId}<br>";

// --- ETAPA 2: Buscar vídeos da playlist, lidando com paginação ---
$videos = [];
$nextPageToken = null;

do {
    $urlVideos = "https://www.googleapis.com/youtube/v3/playlistItems?part=snippet&playlistId={$uploadsPlaylistId}&maxResults=50&key=" . API_KEY;
    if ($nextPageToken) {
        $urlVideos .= "&pageToken={$nextPageToken}";
    }

    $jsonVideos = json_decode(file_get_contents($urlVideos), true);

    foreach ($jsonVideos['items'] as $item) {
        $videos[] = $item['snippet'];
    }

    $nextPageToken = isset($jsonVideos['nextPageToken']) ? $jsonVideos['nextPageToken'] : null;

} while ($nextPageToken);

echo "Total de vídeos encontrados: " . count($videos) . "<br>";

// --- ETAPA 3: Inserir ou atualizar no banco de dados ---
$videosInseridos = 0;
$videosAtualizados = 0;

// Prepara a query uma vez para ser mais eficiente
$sql = "INSERT INTO videos (video_id, canal, titulo_video, data_publicacao, thumb)
        VALUES (:video_id, :canal, :titulo_video, :data_publicacao, :thumb)
        ON DUPLICATE KEY UPDATE
        titulo_video = VALUES(titulo_video),
        data_publicacao = VALUES(data_publicacao),
        thumb = VALUES(thumb)";

$stmt = $pdo->prepare($sql);

foreach ($videos as $video) {
    // Pega a thumbnail de melhor qualidade disponível
    $thumbnail = $video['thumbnails']['maxres']['url'] ?? $video['thumbnails']['high']['url'] ?? $video['thumbnails']['default']['url'];

    $params = [
        ':video_id'        => $video['resourceId']['videoId'],
        ':canal'           => $video['channelTitle'],
        ':titulo_video'    => $video['title'],
        ':data_publicacao' => (new DateTime($video['publishedAt']))->format('Y-m-d H:i:s'),
        ':thumb'           => $thumbnail
    ];

    $stmt->execute($params);

    if ($stmt->rowCount() > 0) {
        // rowCount() retorna 1 para INSERT, 2 para UPDATE, 0 se nada mudou.
        if ($stmt->rowCount() == 1) {
            $videosInseridos++;
        } else {
            $videosAtualizados++;
        }
    }
}

echo "Sincronização concluída! <br>";
echo "Vídeos novos inseridos: {$videosInseridos} <br>";
echo "Vídeos existentes atualizados: {$videosAtualizados} <br>";
?>