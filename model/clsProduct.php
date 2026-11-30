<?php
    require_once('../controller/clsConexao.php');
    require_once('clsComum.php');

    class clsProduct extends clsComum {
        private $descricao;
        private $preco;
        private $categoria;
        private $estoque;
        private $precoPromocional;
        private $promocaoCartao;
        private $maxParcelas;

        public function getDescricao() {
            return $this->descricao;
        }

        public function setDescricao($valor) {
            $this->descricao = $valor;
        }

        public function getPreco() {
            return $this->preco;
        }

        public function setPreco($valor) {
            $this->preco = $valor;
        }
    
        public function getCategoria() {
            return $this->categoria;
        }

        public function setCategoria($valor) {
            $this->categoria = $valor;
        }
    
        public function getEstoque() {
            return $this->estoque;
        }

        public function setEstoque($valor) {
            $this->estoque = $valor;
        }

        public function getPrecoPromocional() {
            return $this->precoPromocional;
        }

        public function setPrecoPromocional($valor) {
            $this->precoPromocional = $valor;
        }

        public function getPromocaoCartao() {
            return $this->promocaoCartao;
        }

        public function setPromocaoCartao($valor) {
            $this->promocaoCartao = $valor;
        }

        public function getMaxParcelas() {
            return $this->maxParcelas;
        }

        public function setMaxParcelas($valor) {
            $this->maxParcelas = $valor;
        }

        public function salvar($caminhoImagem) {
            $conexao = new clsConexao();
            $mysqli = $conexao->getConexao();

            $mysqli->begin_transaction();

            try {
                $sqlProduto = "INSERT INTO tb_produto
                            (nome_produto, 
                            descricao_produto,
                            preco_produto,
                            categoria_produto,
                            estoque_produto,
                            preco_promocional_produto,
                            promocao_cartao,
                            max_parcelas)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?);";
                
                $stmtProduto = $mysqli->prepare($sqlProduto);

                $preco = (float) $this->preco;
                $estoque = (int) $this->estoque;
                $precoPromocional = ($this->precoPromocional === null ||
                                    $this->precoPromocional === '') ? null
                                    : (float) $this->precoPromocional;
                $promocaoCartao = (int) $this->promocaoCartao;
                $maxParcelas = (int) $this->maxParcelas;

                $stmtProduto->bind_param(
                    "ssdsidii",
                    $this->nome,
                    $this->descricao,
                    $preco,
                    $this->categoria,
                    $estoque,
                    $precoPromocional,
                    $promocaoCartao,
                    $maxParcelas
                );

                $stmtProduto->execute();

                // ID gerado automaticamente para o produto
                $idProduto = $mysqli->insert_id;

                $sqlImagem = "INSERT INTO imagem_produto
                            (id_produto, 
                            caminho_imagem)
                            VALUES (?, ?)";
                
                $stmtImagem = $mysqli->prepare($sqlImagem);

                $stmtImagem->bind_param(
                    "is",
                    $idProduto,
                    $caminhoImagem
                );

                $stmtImagem->execute();
                $mysqli->commit(); // confirma as alteracoes e grava no banco
                return true;
            }   catch (Throwable $erro) {
                $mysqli->rollback(); // desfaz as alteracoes feitas desde do inicio

                return false;
            }
        }

        public function buscarPorId($idProduto) {
            $conexao = new clsConexao();
            $mysqli = $conexao->getConexao();

            $sql = "SELECT
                        p.id_produto,
                        p.nome_produto,
                        p.descricao_produto,
                        p.preco_produto,
                        p.categoria_produto,
                        p.estoque_produto,
                        p.preco_promocional_produto,
                        i.caminho_imagem,
                        p.promocao_cartao,
                        p.max_parcelas
                    FROM tb_produto p
                    LEFT JOIN imagem_produto i
                        ON p.id_produto = i.id_produto
                    WHERE p.id_produto = ?";

            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("i", $idProduto);
            $stmt->execute();

            $resultado = $stmt->get_result();

            if ($resultado->num_rows === 0) {
                return false;
            }

            return $resultado->fetch_assoc();
        }

        public function atualizar() {
            $conexao = new clsConexao();
            $mysqli = $conexao->getConexao();

            $sql = "UPDATE tb_produto
                    SET nome_produto = ?,
                        descricao_produto = ?,
                        preco_produto = ?,
                        categoria_produto = ?,
                        estoque_produto = ?,
                        preco_promocional_produto = ?,
                        promocao_cartao = ?,
                        max_parcelas = ?
                    WHERE id_produto = ?";

            $stmt = $mysqli->prepare($sql);

            $preco = (float) $this->preco;
            $estoque = (int) $this->estoque;
            $precoPromocional = ($this->precoPromocional === null ||
                                $this->precoPromocional === '')
                ? null
                : (float) $this->precoPromocional;
            $idProduto = (int) $this->id;
            $promocaoCartao = (int) $this->promocaoCartao;
            $maxParcelas = (int) $this->maxParcelas;

            $stmt->bind_param(
                "ssdsidiii",
                $this->nome,
                $this->descricao,
                $preco,
                $this->categoria,
                $estoque,
                $precoPromocional,
                $promocaoCartao,
                $maxParcelas,
                $idProduto
            );

            return $stmt->execute();
        }

        public function atualizarImagem($idProduto, $caminhoImagem) {
            $conexao = new clsConexao();
            $mysqli = $conexao->getConexao();

            $sql = "SELECT id_produto
                    FROM imagem_produto
                    WHERE id_produto = ?";

            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("i", $idProduto);
            $stmt->execute();

            $resultado = $stmt->get_result();

            if ($resultado->num_rows > 0) {
                $sql = "UPDATE imagem_produto
                        SET caminho_imagem = ?
                        WHERE id_produto = ?";
            } else {
                $sql = "INSERT INTO imagem_produto
                        (caminho_imagem, id_produto)
                        VALUES (?, ?)";
            }

            $stmtImagem = $mysqli->prepare($sql);
            $stmtImagem->bind_param("si", $caminhoImagem, $idProduto);

            return $stmtImagem->execute();
        }
    }
?>