let questoes = [];
let indiceAtual = 0;
let acertos = 0;
let erros = 0;
let tempoRestanteSegundos = 10 * 60; // 10 minutos
let tempoGastoSegundos = 0;
let intervaloTimer = null;
let disciplinaAtual = '';
let quizConcluido = false;
let etapaResumo = true;
let resumoDados = null;

const mapaAssuntos = {
    matematica: { prog: '#prog-mat', perc: '#perc-mat' },
    'lingua portuguesa': { prog: '#prog-port', perc: '#perc-port' },
    portugues: { prog: '#prog-port', perc: '#perc-port' },
    ciencias: { prog: '#prog-cien', perc: '#perc-cien' },
    historia: { prog: '#prog-hist', perc: '#perc-hist' }
};

const rotulosResumo = {
    titulo: 'Tema',
    disciplina: 'Disciplina',
    dificuldade: 'Nível',
    resumo: 'Resumo do conteúdo'
};

function normalizarTexto(texto) {
    return String(texto || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim()
        .toLowerCase();
}

function formatarRotulo(chave) {
    const limpa = normalizarTexto(chave);
    if (rotulosResumo[limpa]) return rotulosResumo[limpa];
    return String(chave)
        .replace(/[_-]+/g, ' ')
        .replace(/\b\w/g, letra => letra.toUpperCase());
}

function carregar() {
    fetch('retorno.json')
        .then(res => res.json())
        .then(dados => {
            const lista = Array.isArray(dados) ? dados : [];
            resumoDados = lista.find(item => !item.enunciado && !item.alternativa) || lista[0] || {};
            questoes = lista.filter(item => item.enunciado && item.alternativa);

            indiceAtual = 0;
            acertos = 0;
            erros = 0;
            tempoRestanteSegundos = 10 * 60;
            tempoGastoSegundos = 0;
            disciplinaAtual = resumoDados.disciplina || '';
            quizConcluido = false;
            etapaResumo = true;

            atualizarCabecalhoTema(resumoDados);
            atualizarProgresso();
            mostrarResumo();
            preencherResultado();
            iniciarTimer();
        });
}

function atualizarCabecalhoTema(infoTema) {
    const tituloEl = document.querySelector('#titulo-quiz');
    const subtituloEl = document.querySelector('#subtitulo-quiz');

    const disciplina = infoTema.disciplina ? ` de ${infoTema.disciplina}` : '';
    const assunto = infoTema.titulo ? ` — ${infoTema.titulo}` : '';

    if (tituloEl) {
        tituloEl.textContent = `Desafio${disciplina}${assunto}`;
    }
    if (subtituloEl) {
        subtituloEl.textContent = etapaResumo
            ? 'Leia o resumo abaixo antes de iniciar as questões'
            : (infoTema.disciplina
                ? `Resolva as questões de ${infoTema.disciplina} e escolha a alternativa correta`
                : 'Resolva as questões e escolha a alternativa correta');
    }
}

function atualizarProgresso() {
    const total = questoes.length;
    const etapaAtual = etapaResumo ? 0 : (total > 0 ? Math.min(indiceAtual + 1, total) : 0);
    const textoProgresso = document.querySelector('#texto-progresso');
    const barraProgresso = document.querySelector('#progresso-quiz');

    if (textoProgresso) {
        textoProgresso.textContent = `${etapaAtual} de ${total}`;
    }
    if (barraProgresso) {
        barraProgresso.max = total || 1;
        barraProgresso.value = etapaAtual;
        barraProgresso.textContent = total ? `${Math.round((etapaAtual / total) * 100)}%` : '0%';
    }
}

function mostrarResumo() {
    etapaResumo = true;
    atualizarCabecalhoTema(resumoDados || {});
    atualizarProgresso();

    const container = document.querySelector('#quizQuestoes');
    const btnProxima = document.querySelector('#btn-proxima');
    const info = resumoDados || {};

    container.innerHTML = '';

    const blocoResumo = document.createElement('div');
    blocoResumo.classList.add('resumo-box');

    const tituloResumo = document.createElement('h2');
    tituloResumo.classList.add('resumo-titulo');
    tituloResumo.id = 'texto-pergunta';
    tituloResumo.textContent = info.titulo || 'Resumo do Conteúdo';
    blocoResumo.appendChild(tituloResumo);

    const metaResumo = document.createElement('div');
    metaResumo.classList.add('resumo-meta');

    Object.entries(info).forEach(([chave, valor]) => {
        if (valor === null || valor === undefined || valor === '') return;

        const chaveNormalizada = normalizarTexto(chave);
        const textoValor = Array.isArray(valor)
            ? valor.join(', ')
            : (typeof valor === 'object' ? JSON.stringify(valor) : String(valor));

        if (chaveNormalizada === 'titulo') return;

        if (chaveNormalizada === 'resumo') {
            const blocoTexto = document.createElement('div');
            blocoTexto.classList.add('resumo-secao');

            const rotulo = document.createElement('span');
            rotulo.classList.add('resumo-rotulo');
            rotulo.textContent = formatarRotulo(chave);

            const paragrafo = document.createElement('p');
            paragrafo.classList.add('resumo-texto');
            paragrafo.textContent = textoValor;

            blocoTexto.appendChild(rotulo);
            blocoTexto.appendChild(paragrafo);
            blocoResumo.appendChild(blocoTexto);
            return;
        }

        const tag = document.createElement('span');
        tag.classList.add('resumo-tag');
        tag.textContent = `${formatarRotulo(chave)}: ${textoValor}`;
        metaResumo.appendChild(tag);
    });

    if (metaResumo.children.length > 0) {
        blocoResumo.insertBefore(metaResumo, blocoResumo.children[1] || null);
    }

    container.appendChild(blocoResumo);

    if (btnProxima) {
        btnProxima.textContent = 'Iniciar questões';
        btnProxima.onclick = iniciarQuestoes;
        btnProxima.disabled = questoes.length === 0;
    }
}

function iniciarQuestoes() {
    if (questoes.length === 0) return;

    etapaResumo = false;
    indiceAtual = 0;

    const btnProxima = document.querySelector('#btn-proxima');
    if (btnProxima) {
        btnProxima.textContent = 'Proxima pergunta';
        btnProxima.onclick = proximaQuestao;
        btnProxima.disabled = false;
    }

    atualizarCabecalhoTema(resumoDados || {});
    mostrarQuestao();
}

function mostrarQuestao() {
    const container = document.querySelector('#quizQuestoes');
    const questao = questoes[indiceAtual];
    const num = questao.numero_questao || (indiceAtual + 1);

    container.innerHTML = '';

    const form = document.createElement('form');
    form.id = 'form-quiz';

    const enunciado = document.createElement('h2');
    enunciado.classList.add('pergunta');
    enunciado.id = 'texto-pergunta';
    enunciado.textContent = `${num}. ${questao.enunciado}`;
    form.appendChild(enunciado);

    questao.alternativa.forEach((textoAlt, i) => {
        const divOpcao = document.createElement('div');
        divOpcao.classList.add('opcao');

        const label = document.createElement('label');
        label.classList.add('label');

        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'alternativaAtual';
        radio.value = String(i + 1);
        radio.classList.add('radio');
        radio.id = `alt-${num}-${i + 1}`;
        if (i === 0) radio.checked = true;

        const span = document.createElement('span');
        span.classList.add('resposta');
        span.textContent = textoAlt;

        label.appendChild(radio);
        label.appendChild(span);
        divOpcao.appendChild(label);
        form.appendChild(divOpcao);
    });

    container.appendChild(form);
    atualizarProgresso();
}

function verificarResposta() {
    const selecionada = document.querySelector('input[name="alternativaAtual"]:checked');
    const questaoAtual = questoes[indiceAtual];

    if (selecionada && selecionada.value === String(questaoAtual.indice_correta)) {
        acertos++;
    } else {
        erros++;
    }
}

function formatarTempo(segundos) {
    const min = Math.floor(segundos / 60);
    const seg = segundos % 60;
    return `${String(min).padStart(2, '0')}:${String(seg).padStart(2, '0')}`;
}

function formatarTempoGasto(segundos) {
    const min = Math.floor(segundos / 60);
    const seg = segundos % 60;
    if (min === 0) return `${seg} seg`;
    return seg === 0 ? `${min} min` : `${min}m ${seg}s`;
}

function atualizarDesempenhoAssuntos(porcentagemAtual) {
    Object.values(mapaAssuntos).forEach(par => {
        const progEl = document.querySelector(par.prog);
        const percEl = document.querySelector(par.perc);
        if (progEl) {
            progEl.value = 0;
            progEl.textContent = '0%';
        }
        if (percEl) {
            percEl.textContent = '0%';
        }
    });

    if (!quizConcluido) return;

    const chaveAssunto = normalizarTexto(disciplinaAtual);
    const alvo = mapaAssuntos[chaveAssunto];

    if (alvo) {
        const progEl = document.querySelector(alvo.prog);
        const percEl = document.querySelector(alvo.perc);
        if (progEl) {
            progEl.value = porcentagemAtual;
            progEl.textContent = `${porcentagemAtual}%`;
        }
        if (percEl) {
            percEl.textContent = `${porcentagemAtual}%`;
        }
    }
}

function preencherResultado() {
    const total = questoes.length;
    const porcentagem = total > 0 ? Math.round((acertos / total) * 100) : 0;

    const notaFinal = document.querySelector('#nota-final');
    const mensagemFinal = document.querySelector('#mensagem-final');
    const subtituloFinal = document.querySelector('#subtitulo-final');
    const totalAcertos = document.querySelector('#total-acertos');
    const totalErros = document.querySelector('#total-erros');
    const tempoTotal = document.querySelector('#tempo-total');

    if (notaFinal) notaFinal.textContent = `${acertos}/${total}`;

    if (!quizConcluido) {
        if (mensagemFinal) mensagemFinal.textContent = 'Quiz ainda não concluído!';
        if (subtituloFinal) subtituloFinal.textContent = 'Responda e finalize o quiz para gerar seu desempenho.';
    } else {
        if (mensagemFinal) {
            mensagemFinal.textContent = porcentagem >= 70
                ? 'Ótimo desempenho no desafio!'
                : 'Desafio concluído! Continue praticando.';
        }
        if (subtituloFinal) {
            subtituloFinal.textContent = 'Seu esforço está trazendo ótimos resultados.';
        }
    }

    if (totalAcertos) totalAcertos.textContent = String(acertos);
    if (totalErros) totalErros.textContent = String(erros);
    if (tempoTotal) tempoTotal.textContent = formatarTempoGasto(tempoGastoSegundos);

    atualizarDesempenhoAssuntos(porcentagem);
}

function irParaResultado() {
    preencherResultado();
    if (typeof mostrarContent === 'function') {
        mostrarContent('resultado');
    }
}

function finalizarQuiz(tempoEsgotado = false) {
    clearInterval(intervaloTimer);
    quizConcluido = true;

    const total = questoes.length;
    const container = document.querySelector('#quizQuestoes');
    const btnProxima = document.querySelector('#btn-proxima');
    const textoProgresso = document.querySelector('#texto-progresso');
    const barraProgresso = document.querySelector('#progresso-quiz');
    const msgTempo = tempoEsgotado ? 'Tempo esgotado! ' : '';

    if (textoProgresso) {
        textoProgresso.textContent = `${total} de ${total}`;
    }
    if (barraProgresso) {
        barraProgresso.max = total || 1;
        barraProgresso.value = total;
        barraProgresso.textContent = '100%';
    }

    container.innerHTML = `
        <h2 class="pergunta">${msgTempo}Quiz concluído!</h2>
        <p class="resposta">Suas respostas foram registradas. Clique no botão abaixo para ver o resumo completo do seu desempenho.</p>
    `;

    if (btnProxima) {
        btnProxima.textContent = 'Ver resultado';
        btnProxima.onclick = irParaResultado;
        btnProxima.disabled = false;
    }

    preencherResultado();
}

function proximaQuestao() {
    if (etapaResumo) {
        iniciarQuestoes();
        return;
    }

    if (questoes.length === 0) return;

    verificarResposta();

    if (indiceAtual < questoes.length - 1) {
        indiceAtual++;
        mostrarQuestao();
    } else {
        finalizarQuiz(false);
    }
}

function iniciarTimer() {
    const elTempo = document.querySelector('#tempo-restante');
    clearInterval(intervaloTimer);

    if (elTempo) {
        elTempo.textContent = formatarTempo(tempoRestanteSegundos);
    }

    intervaloTimer = setInterval(() => {
        if (tempoRestanteSegundos > 0) {
            tempoRestanteSegundos--;
            tempoGastoSegundos++;
        }

        if (elTempo) {
            elTempo.textContent = formatarTempo(Math.max(0, tempoRestanteSegundos));
        }

        if (tempoRestanteSegundos <= 0) {
            finalizarQuiz(true);
        }
    }, 1000);
}