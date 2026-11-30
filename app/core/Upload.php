<?php

class Upload
{
    private const EXTENSOES = ['jpg', 'jpeg', 'png', 'webp'];
    private const TIPOS     = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * Valida e salva a imagem do jogo. Retorna o nome do arquivo salvo.
     * Lanca Exception com a mensagem se der algo errado.
     */
    public static function imagemGame(array $arquivo): string
    {
        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Não foi possível enviar a imagem (erro ' . $arquivo['error'] . ').');
        }

        if ($arquivo['size'] > TAMANHO_MAX_IMAGEM) {
            throw new Exception('A imagem pode ter no máximo 2MB.');
        }

        $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::EXTENSOES)) {
            throw new Exception('Formato inválido. Use JPG, PNG ou WEBP.');
        }

        // nao confia so na extensao: confere o conteudo real do arquivo
        $tipoReal = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
        if (!in_array($tipoReal, self::TIPOS) || @getimagesize($arquivo['tmp_name']) === false) {
            throw new Exception('O arquivo enviado não é uma imagem válida.');
        }

        // nome aleatorio pra nao sobrescrever outra imagem
        $nome = 'game_' . bin2hex(random_bytes(8)) . '.' . $ext;

        if (!move_uploaded_file($arquivo['tmp_name'], PASTA_IMAGENS . $nome)) {
            throw new Exception('Falha ao salvar a imagem no servidor.');
        }
        return $nome;
    }

    public static function apagar(?string $nome): void
    {
        if ($nome && is_file(PASTA_IMAGENS . basename($nome))) {
            unlink(PASTA_IMAGENS . basename($nome));
        }
    }
}
