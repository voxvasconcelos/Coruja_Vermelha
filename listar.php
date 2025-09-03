<?php
require 'config.php';

$stmt = $pdo->query("SELECT canal, titulo_video, data_publicacao, thumb, video_id FROM videos ORDER BY data_publicacao DESC");
$videos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Vídeos do Canal</title>
    <style>
        body { font-family: sans-serif; }
        .video-list { display: flex; flex-wrap: wrap; gap: 20px; }
        .video-item { border: 1px solid #ccc; border-radius: 8px; padding: 10px; width: 300px; }
        .video-item img { max-width: 100%; border-radius: 4px; }
        .video-item h3 { font-size: 16px; margin-top: 0; }
        .video-item p { font-size: 14px; color: #555; }
    </style>
</head>
<body>
    <h1>Vídeos Sincronizados</h1>
    <p><a href="index.html">Sincronizar outro canal</a></p>

    <div class="video-list">
        <?php foreach ($videos as $video): ?>
            <div class="video-item">
                <a href="https://www.youtube.com/watch?v=<?= htmlspecialchars($video['video_id']) ?>" target="_blank">
                    <img src="<?= htmlspecialchars($video['thumb']) ?>" alt="Thumbnail do vídeo">
                </a>
                <h3><?= htmlspecialchars($video['titulo_video']) ?></h3>
                <p><strong>Canal:</strong> <?= htmlspecialchars($video['canal']) ?></p>
                <p><strong>Publicado em:</strong> <?= (new DateTime($video['data_publicacao']))->format('d/m/Y H:i') ?></p>
            </div>
        <?php endforeach; ?>

        <?php if (empty($videos)): ?>
            <p>Nenhum vídeo encontrado no banco de dados. Tente sincronizar um canal primeiro.</p>
        <?php endif; ?>
    </div>
</body>
</html>