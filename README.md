# Aprende+ — Plataforma de apoio aos estudos

*Projeto SP20 · Equipe Aprende+ ·Transforme-Se · Entrega final: 03/12/2026*

***Aprende+: conhecimento acessível, aprendizado para todos.***

---

## 1. Sobre o projeto

O **Aprende+** é uma plataforma web de apoio aos estudos, pensada para que estudantes encontrem, organizem e pratiquem conteúdos escolares de forma simples e gratuita. Na plataforma, é possível cadastrar conteúdos, consultá-los por disciplina e testar o que aprendeu por meio de quizzes com resultado imediato.

O projeto foi desenvolvido em equipe, seguindo a metodologia ágil (Scrum), e entrega o **front-end** completo da solução: protótipo no Figma e implementação em HTML, CSS e JavaScript.

## 2. Problema e justificativa

### 2.1 Qual é o problema real?

Muitos estudantes, principalmente de escolas públicas e de regiões com menos recursos, não têm acesso a materiais de estudo organizados, confiáveis e gratuitos. O conteúdo existe, mas está espalhado pela internet, sem curadoria e sem uma forma simples de praticar e medir o próprio aprendizado.

### 2.2 Quem sofre com o problema?

Estudantes do ensino fundamental e médio, em especial os que dependem de materiais gratuitos e não contam com reforço escolar particular.

### 2.3 Por que é relevante hoje?

O acesso à educação de qualidade é um dos principais fatores de redução das desigualdades. Com a rotina de estudo cada vez mais digital, ferramentas acessíveis e organizadas fazem diferença direta no desempenho e na autonomia do estudante.

### 2.4 Há dados que comprovam?

*[Preencher com os dados e as fontes citados no documento da Sprint 2, por exemplo indicadores de educação (IBGE, INEP, Todos Pela Educação), com a referência de cada um.]*

## 3. Objetivo

### 3.1 Objetivo geral

Oferecer uma plataforma acessível de apoio aos estudos, que reúna conteúdos por disciplina e permita ao estudante praticar e acompanhar seu aprendizado.

### 3.2 Objetivos específicos

- Permitir o cadastro de conteúdos de estudo.
- Organizar os conteúdos em uma listagem clara e filtrável por disciplina.
- Oferecer quizzes para a prática do conteúdo.
- Mostrar o resultado do quiz de forma objetiva, para o estudante saber onde melhorar.
- Garantir uma interface simples, intuitiva e acessível.

## 4. Público-alvo e persona

### 4.1 Público-alvo

Estudantes do ensino médio e fundamental que buscam um lugar único para estudar e se testar.

### 4.2 Persona: Ana Clara, 17 anos

Ana Clara cursa o ensino médio em escola pública e se prepara para o vestibular. Estuda pelo celular, em horários variados, e sente dificuldade para encontrar materiais organizados por disciplina e para saber se realmente aprendeu o conteúdo. Ela precisa de uma plataforma rápida, gratuita e fácil de usar.

## 5. Alinhamento com os ODS

| ODS | Como o projeto se conecta |
| :-- | :-- |
| **ODS 4 – Educação de Qualidade** | Facilita o acesso a conteúdos de estudo e promove a aprendizagem contínua e inclusiva. |
| **ODS 10 – Redução das Desigualdades** | Oferece uma ferramenta gratuita e acessível, que diminui a distância entre quem tem e quem não tem acesso a reforço escolar. |

## 6. Funcionalidades

### 6.1 Cadastrar conteúdo

O usuário informa título, disciplina e descrição de um conteúdo de estudo e o adiciona à plataforma.

### 6.2 Listar conteúdos

Todos os conteúdos cadastrados são exibidos em uma lista organizada.

### 6.3 Filtrar por disciplina

O usuário seleciona uma disciplina e vê apenas os conteúdos relacionados a ela.

### 6.4 Responder ao quiz

O estudante responde a perguntas de múltipla escolha sobre um conteúdo, para praticar o que estudou.

### 6.5 Visualizar o resultado

Ao final do quiz, a plataforma apresenta a pontuação e os acertos e erros.

## 7. Escopo

| Dentro do escopo | Fora do escopo |
| :-- | :-- |
| Interface (front-end) em HTML, CSS e JavaScript | Back-end e servidor |
| Protótipo de todas as telas no Figma | Banco de dados persistente |
| As cinco funcionalidades descritas acima | Autenticação e login de usuários |

## 8. Tecnologias utilizadas

| Tecnologia | Uso no projeto |
| :-- | :-- |
| **HTML5** | Estrutura semântica das páginas |
| **CSS3** | Estilização, identidade visual e responsividade |
| **JavaScript** | Interatividade: cadastro, listagem, filtro, quiz e resultado |
| **Figma** | Prototipação e design das telas |
| **Git e GitHub** | Versionamento e colaboração da equipe |
| **Notion** | Organização das sprints e lembretes |

## 9. Identidade visual

A identidade visual do Aprende+ foi definida pela equipe de UI/UX para transmitir confiança, clareza e leveza, organizando e direcionando os estudos do aluno.

### 9.1 Logotipo

O logotipo combina um livro aberto em azul-marinho, que representa o conhecimento, com um sol laranja nascendo sobre as páginas, que simboliza as novas oportunidades. Um sinal de "+" em verde-água reforça a ideia de "mais" presente no nome. Abaixo do símbolo aparece o nome **Aprende+** e o slogan: *Mais conhecimento. Mais possibilidades.*

### 9.2 Paleta de cores

| Cor | Código | Nome | Significado |
| :-- | :-- | :-- | :-- |
| Azul-marinho escuro | `#18265B` | Confiança | Cor principal da marca, usada em títulos e no logotipo |
| Verde-água | `#26B8B2` | Clareza | Cor de destaque, usada em realces e botões |
| Branco | `#FFFFFF` | Pureza | Fundos e áreas de respiro |
| Branco puro | `#EFEFFF` | Leveza | Cor de fundo das telas |
| Cinza médio | `#8C8888` | Equilíbrio | Textos secundários e detalhes |
| Platina | `#D9D9D9` | Suavidade | Bordas, divisórias e elementos de apoio |

### 9.3 Tipografia

A fonte da plataforma é a **Inter**, em dois pesos:

- **Inter Bold / Extra Bold:** títulos principais, saudações e números de destaque.
- **Inter Medium / Semi Bold:** menus, botões, descrições de aulas e parágrafos.

### 9.4 Elementos gráficos

As telas usam formas orgânicas e arredondadas nos cantos, em azul-marinho e verde-água, que trazem movimento e suavidade à interface. Os cantos arredondados também aparecem nos elementos da paleta e nos componentes da plataforma.

## 10. Protótipo (Figma)

O protótipo com todas as telas da plataforma está disponível em:

**[Abrir o protótipo no Figma](https://www.figma.com/design/qAt0JOiS2R4YUviunamIXI/Aprenda-?node-id=0-1&p=f&t=WJ4vL5lnMCjalCI9-0)**

## 11. Como executar o projeto

### 11.1 Pré-requisitos

- Um navegador moderno (Chrome, Firefox, Edge).
- Opcional: Visual Studio Code com a extensão **Live Server**.

### 11.2 Passo a passo

1. Clone o repositório:

   ```bash
   git clone https://github.com/AlaoAlex/AprendeMais---Projeto-Final-Transforma-se.git
   ```

2. Entre na pasta do projeto:

   ```bash
   cd AprendeMais---Projeto-Final-Transforma-se
   ```

3. Abra o arquivo `index.html` no navegador, ou clique com o botão direito nele no VS Code e escolha **Open with Live Server**.

## 12. Estrutura de pastas

```text
aprende-mais/
├── index.html
├── README.md
├── style.css
├── styleOld.css
├── script.js
├── quiz.js
├── img/
│   └── (imagens e logotipo)
├── intranet.php
├── config.php
├── loginCadastro.php
├── loginCadastroPage.php
├── uploads.php
└── retorno.json
```

## 13. Metodologia e organização da equipe

O projeto foi conduzido com **Scrum**, dividido em sprints:

| Sprint | Foco |
| :-- | :-- |
| **Sprint 1** | Definição de papéis e responsabilidades; tema do trabalho e público-alvo |
| **Sprint 2** | Problema real, quem sofre, relevância atual e dados que comprovam |
| **Sprint 3** | Como a plataforma resolve o problema, o que faz, quem usa e qual transformação gera |

## 14. Equipe

| Integrante | Papel |
| :-- | :-- |
| Rogério Honorio | Scrum Master |
| Stefani Queiroz | Product Owner (P.O) e roteiro da apresentação |
| Alex Perciliano | Tech Lead e JavaScript |
| Eukary Franco | UI/UX |
| Dhiemyli Henriques | HTML |
| Nicollas Passeri | CSS |
| Enzo Cainelli | Slides da apresentação |
| Isac Fortunato | Slides da apresentação |

## 15. Possíveis evoluções

- Criação de um back-end com banco de dados para salvar conteúdos e resultados.
- Login e perfil do estudante, com histórico de desempenho.
- Mais tipos de questão e quizzes gerados por disciplina.
- Versão em aplicativo móvel.

---

*Aprende+: conhecimento acessível, aprendizado para todos.*
