# Quarto-Bimestre---Atividade-2---Manipulando-Strings-com-PHP

EXPLICAÇÂO:

O programa começa guardando um nome e o link do livro. Com file_get_contents, ele lê o texto completo e cria também uma cópia em minúsculas, para as buscas não dependerem de maiúsculas.

Nas questões 1 a 5, ele trabalha com o nome: conta os caracteres sem os espaços, converte para maiúsculas e minúsculas, separa o primeiro nome e troca a letra "a" por "@".

Nas questões 6 a 11, mede o tamanho do livro em bytes e caracteres e usa substr_count para contar linhas, o nome "Alice" e o trecho "mente".

Na questão 12, compara duas formas de busca: substr_count encontra o trecho até dentro de outras palavras, e preg_match_all com \b conta só a palavra inteira.

Na questão 13, um foreach conta cada personagem, arsort ordena do mais citado para o menos citado e outro foreach mostra a tabela.

Na questão 14, o programa compara as palavras uma por uma e guarda a maior. Na questão 15, conta os pontos ! e ? e usa if para dizer se o livro é mais exclamativo ou interrogativo.
