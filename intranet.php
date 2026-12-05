<?php
    session_start();


$errors=[
    "sizeError" => $_SESSION['filesize_error'] ?? "",
    "uploadError" => $_SESSION['upload_error'] ?? "",
    "typeError" => $_SESSION['filetype_error'] ?? "",
    "readError" => $_SESSION['upload_error'] ?? "",
    "apiError" => $_SESSION['api_error'] ?? ""
];

session_unset();

function showError($error){
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

?>



<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aprenda+ - Conteudos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <!------------------------------------------------------------------------------------------------------>
        <!-- MENU LATERAL -->
        <section class="nav-lateral" id="menu">
            <img src="img/logo-lateral.png" alt="livro-com-sol" class="logo">
            <nav class="nav">
                <a href="#" class="link" id="link-inicio" onclick="mostrarContent('inicio')">Inicio</a>
                <a href="#" class="link" id="link-trilhas" onclick="mostrarContent('trilhas')">Minhas Trilhas</a>
                <a href="#" class="link" id="link-quizzes" onclick="mostrarContent('quizzes')">Resumo e Questões</a>
                <a href="#" class="link" id="link-quizzes" onclick="mostrarContent('resultado')">Resultado</a>
                <a href="#" class="link" id="link-notas" onclick="mostrarContent('notas')">Notas</a>
            </nav>
        </section>
        <!------------------------------------------------------------------------------------------------------>
        <!-- INÍCIO -->
        <section class="content-box active" id="inicio">
            <div class="upload-box">
                <h2>Escolha o conteúdo que quer estudar!</h2>
                <span>Lembre-se que somentes arquivos .pdf são aceitos!</span>
                <form action="uploads.php" method="post" enctype="multipart/form-data">
                    <input type="file" name="file"> <br>
                    <button type="submit" name="submit">Upload</button> <br>
                </form> <br>
                <?= showError($errors["sizeError"]); ?> <br>
                <?= showError($errors["uploadError"]); ?> <br>
                <?= showError($errors["typeError"]); ?> <br>
                <?= showError($errors["readError"]); ?> <br>
                <?= showError($errors["apiError"]); ?> <br>
                <span class="span-volta">Trocou de ideia? Volte a página inicial clicando <a
                        href="index.html">aqui</a></span>
            </div>
        </section>
        <!------------------------------------------------------------------------------------------------------>
        <!-- MINHA TRILHA -->
        <section class="content-box" id="trilhas">
            <div class="trilhas">
                <div class="trilha-superior">
                    <h2 class="titulo">Minha Trilha</h2>
                    <p class="subtitulo">Explore as matérias e encontre o que precisa.</p>
                    <input type="search" list="lista-materias" class="btn-pesquisa" id="campo-busca"
                        placeholder="Buscar aula ou assunto..." />
                </div>
                <div class="trilha-inferior">
                    <div class="box-trilha">
                        <img src="img/logo-portugues.jpg" alt="livro" class="trilha-icone">
                        <h2 class="box-texto">Português</h2>
                        <h3>interpretação de texto</h3>
                        <p>Leia, compreenda e intreperte.</p>
                        <span class="tag-aulas">5 Aulas</span>
                        <span class="tag-nivel">Todos os niveis</span>
                    </div>
                    <div class="box-trilha">
                        <img src="img/logo-matematica.jpg" alt="calculadora" class="trilha-icone">
                        <h2 class="box-texto">Matemática</h2>
                        <h3>Funções de 1 e 2 grau</h3>
                        <p>Conceitos, gráficos e aplicações.</p>
                        <span class="tag-aulas">6 Aulas</span>
                        <span class="tag-nivel">Intermediário</span>
                    </div>
                    <div class="box-trilha">
                        <img src="img/logo-ciencias.jpg" alt="folhas" class="trilha-icone">
                        <h2 class="box-texto">Ciências</h2>
                        <h3>Ecossistemas e biodiversidade</h3>
                        <p>Relações entre seres vivos e meio ambiente.</p>
                        <span class="tag-aulas">4 Aulas</span>
                        <span class="tag-nivel">Intermediário</span>
                    </div>
                    <div class="box-trilha">
                        <img src="img/logo-historia.jpg" alt="livro" class="trilha-icone">
                        <h2 class="box-texto">História</h2>
                        <h3>Brasil República</h3>
                        <p>Da proclamação à redemocratização</p>
                        <span class="tag-aulas">5 Aulas</span>
                        <span class="tag-nivel">Todos os niveis</span>
                    </div>
                </div>
            </div>
        </section>
        <!------------------------------------------------------------------------------------------------------>
        <!-- QUIZZES -->
        <section class="content-box" id="quizzes">
            <div class="quiz">
                <div class="header-quiz">
                    <div class="progresso">
                        <label for="progresso-quiz" class="texto" id="texto-progresso">0 de 5</label>
                        <progress id="progresso-quiz" class="barra" value="0" max="5">0%</progress>
                    </div>
                </div>
                <div class="quiz-superior">
                    <h2 class="titulo" id="titulo-quiz">Desafio</h2>
                    <p class="subtitulo" id="subtitulo-quiz">Leia o resumo abaixo antes de iniciar as questões</p>
                </div>
                <div class="quiz-inferior">
                    <div class="box-quiz" id="quizQuestoes"></div>
                </div>
            </div>
            <div class="footer-quiz">
                <span class="texto"><time id="tempo-restante">10:00</time> restantes</span>
                <button type="button" class="botao" id="btn-proxima" onclick="proximaQuestao()">Iniciar
                    questões</button>
            </div>

            <script src="quiz.js"></script>
            <script>
                carregar();
            </script>
        </section>
        <!------------------------------------------------------------------------------------------------------>
        <!-- RESULTADO DO QUIZ -->
        <section class="content-box" id="resultado">
            <div class="resultado-superior">
                <img src="img/confeti.png" alt="confeti" class="confeti">
                <img src="img/trofeu-1.png" alt="trofeu" class="trofeu">
                <img src="img/confeti.png" alt="confeti" class="confeti">
                <h2 class="pontuacao" id="nota-final">0/5</h2>
                <h3 class="titulo" id="mensagem-final">Quiz ainda não concluído!</h3>
                <p class="subtitulo" id="subtitulo-final">Responda e finalize o quiz para gerar seu desempenho.</p>
            </div>
            <div class="resultado-centro">
                <div class="card-resumo">
                    <span class="texto">Acertos</span>
                    <p id="total-acertos">0</p>
                </div>
                <div class="card-resumo">
                    <span class="texto">Erros</span>
                    <p id="total-erros">0</p>
                </div>
                <div class="card-resumo">
                    <span class="texto">Tempo</span>
                    <p id="tempo-total">0 seg</p>
                </div>
            </div>
            <div class="resultado-inferior">
                <div class="estatisticas">
                    <h3 class="titulo">Seu desempenho por assunto</h3>
                    <div class="item">
                        <label for="prog-mat" class="texto">Matemática</label>
                        <progress id="prog-mat" class="barra" value="0" max="100">0%</progress>
                        <span class="porcentagem" id="perc-mat">0%</span>
                    </div>

                    <div class="item">
                        <label for="prog-port" class="texto">Português</label>
                        <progress id="prog-port" class="barra" value="0" max="100">0%</progress>
                        <span class="porcentagem" id="perc-port">0%</span>
                    </div>

                    <div class="item">
                        <label for="prog-cien" class="texto">Ciências</label>
                        <progress id="prog-cien" class="barra" value="0" max="100">0%</progress>
                        <span class="porcentagem" id="perc-cien">0%</span>
                    </div>

                    <div class="item">
                        <label for="prog-hist" class="texto">História</label>
                        <progress id="prog-hist" class="barra" value="0" max="100">0%</progress>
                        <span class="porcentagem" id="perc-hist">0%</span>
                    </div>
                </div>
                <div class="mensagem">
                    <h2>Continue assim!</h2>
                    <p>Você está evoluindo em cada desafio. Que tal avançar para a próxima trilha?</p>
                    <button type="button" class="botao" onclick="mostrarContent('trilhas')">Ver próxima trilha</button>
                </div>
            </div>
        </section>
        <!------------------------------------------------------------------------------------------------------>
        <!-- NOTAS -->
        <section class="content-box" id="notas">
            <div class="header-notas">
                <h2>Minhas notas e atividades</h2>
            </div>
            <div class="container-notas">
                <div class="notas-esquerda">
                    <h3>Notas por disciplina</h3>
                    <div class="box-notas">
                        <img src="img/logo-ciencias.jpg" alt="Ciencias" class="icone">
                        <div class="info">
                            <label for="nota-ciencias" class="texto">Ciências</label>
                            <progress id="nota-ciencias" class="barra" value="8" max="10"></progress>
                            <span class="nota" id="valor-cien">8,0</span>
                        </div>
                    </div>
                    <div class="box-notas">
                        <img src="img/logo-matematica.jpg" alt="Matematica" class="icone">
                        <div class="info">
                            <label for="nota-matematica" class="texto">Matemática</label>
                            <progress id="nota-matematica" class="barra" value="8.5" max="10"></progress>
                            <span class="nota" id="valor-matematica">8,5</span>
                        </div>
                    </div>
                    <div class="box-notas">
                        <img src="img/logo-portugues.jpg" alt="Portugues" class="icone">
                        <div class="info">
                            <label for="nota-portugues" class="texto">Português</label>
                            <progress id="nota-portugues" class="barra" value="9" max="10"></progress>
                            <span class="nota" id="valor-portugues">9,0</span>
                        </div>
                    </div>
                    <div class="box-notas">
                        <img src="img/logo-historia.jpg" alt="Historia" class="icone">
                        <div class="info">
                            <label for="nota-historia" class="texto">História</label>
                            <progress id="nota-historia" class="barra" value="10" max="10"></progress>
                            <span class="nota" id="valor-historia">10,0</span>
                        </div>
                    </div>
                </div>
                <div class="notas-direita">
                    <h3>Atividades pendentes</h3>
                    <ul class="lista" id="lista-atividades">
                        <li class="item" id="atividade-1">
                            <img src="img/atividade-1.jpg" alt="Prova" class="icone">
                            <div class="info">
                                <strong class="titulo-atividade">Prova de Matemática</strong>
                                <span class="prazo">Vence em 2 dias</span>
                            </div>
                            <span class="status" id="status-1">Pendente</span>
                        </li>

                        <li class="item" id="atividade-2">
                            <img src="img/atividade-2.jpg" alt="Redação" class="icone">
                            <div class="info">
                                <strong class="titulo-atividade">Redação de Português</strong>
                                <span class="prazo">Vence em 7 dias</span>
                            </div>
                            <span class="status" id="status-2">Pendente</span>
                        </li>

                        <li class="item" id="atividade-3">
                            <img src="img/ativadida-3.jpg" alt="Trabalho" class="icone">
                            <div class="info">
                                <strong class="titulo-atividade">Trabalho de Ciências</strong>
                                <span class="prazo">Vence em 4 dias</span>
                            </div>
                            <span class="status" id="status-3">Pendente</span>
                        </li>

                        <li class="item" id="atividade-4">
                            <img src="img/atividade-4.jpg" alt="Leitura" class="icone">
                            <div class="info">
                                <strong class="titulo-atividade">Leitura de História</strong>
                                <span class="prazo">Vence em 5 dias</span>
                            </div>
                            <span class="status" id="status-4">Pendente</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <!------------------------------------------------------------------------------------------------------>
    </main>
    <script src="script.js"></script>
</body>

</html>